<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the database with enough data to demonstrate pagination at a realistic scale,
     * using bulk inserts (not per-row Eloquent create()) so seeding stays fast:
     * ~300 products and ~2,500 transactions (~6,000+ line items).
     */
    public function run(): void
    {
        $start = microtime(true);

        $admin = User::factory()->create([
            'name' => 'Admin Toko',
            'email' => 'admin@pos.test',
            'role' => 'admin',
        ]);

        $kasir = User::factory()->create([
            'name' => 'Kasir Toko',
            'email' => 'kasir@pos.test',
            'role' => 'kasir',
        ]);

        $categoryNames = ['Makanan', 'Minuman', 'Snack', 'Kebutuhan Rumah', 'Kebersihan', 'Alat Tulis', 'Rokok', 'Frozen Food'];
        $categories = collect($categoryNames)->map(fn (string $name) => Category::create(['name' => $name]));
        $categoryIds = $categories->pluck('id')->all();

        $productIds = $this->seedProducts($categoryIds);
        [$transactionCount, $detailCount] = $this->seedTransactions([$admin->id, $kasir->id], $productIds);

        $elapsed = round(microtime(true) - $start, 2);

        $this->command?->info(sprintf(
            'Seeded: %d categories, %d products, %d transactions, %d line items in %ss.',
            count($categoryIds),
            count($productIds),
            $transactionCount,
            $detailCount,
            $elapsed
        ));
    }

    /**
     * Bulk-insert ~300 products in chunks. A curated set of 12 recognizable UMKM products
     * comes first (used by the seeded sample transactions and manual testing), followed by
     * synthetic products to reach demo scale — chunked at 100 rows/insert to stay well under
     * SQLite's ~999 bound-parameter limit per statement.
     *
     * @return int[] product IDs in insertion order
     */
    private function seedProducts(array $categoryIds): array
    {
        $curated = [
            ['Beras 5kg', 'BRS-001', 65000, 40],
            ['Minyak Goreng 1L', 'MYK-001', 18000, 60],
            ['Gula Pasir 1kg', 'GLA-001', 15000, 50],
            ['Telur 1kg', 'TLR-001', 28000, 35],
            ['Air Mineral 600ml', 'AIR-001', 4000, 120],
            ['Kopi Sachet', 'KPI-001', 2000, 200],
            ['Teh Celup', 'TEH-001', 12000, 80],
            ['Keripik Singkong', 'KRP-001', 8000, 70],
            ['Biskuit Kaleng', 'BSK-001', 25000, 30],
            ['Sabun Mandi', 'SBN-001', 6000, 90],
            ['Deterjen Bubuk 1kg', 'DTR-001', 22000, 45],
            ['Tisu Gulung', 'TIS-001', 9000, 65],
        ];

        $now = now();
        $rows = [];

        foreach ($curated as $i => [$name, $sku, $price, $stock]) {
            $rows[] = [
                'category_id' => $categoryIds[$i % count($categoryIds)],
                'name' => $name,
                'sku' => $sku,
                'price' => $price,
                'stock' => $stock,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Synthetic products up to ~300 total. A fixed portion is deliberately low-stock
        // (< 10) so the dashboard's "stok menipis" widget has something to show.
        $target = 300;
        $syntheticCount = $target - count($curated);
        $adjectives = ['Premium', 'Ekonomis', 'Grosir', 'Spesial', 'Hemat', 'Klasik', 'Pilihan', 'Favorit'];
        $nouns = ['Paket', 'Botol', 'Kemasan', 'Sachet', 'Kotak', 'Renceng', 'Karung', 'Toples'];

        for ($i = 0; $i < $syntheticCount; $i++) {
            $lowStock = $i % 20 === 0; // ~5% of synthetic products are low-stock demo rows

            $rows[] = [
                'category_id' => $categoryIds[$i % count($categoryIds)],
                'name' => $adjectives[$i % count($adjectives)] . ' ' . $nouns[($i + 3) % count($nouns)] . ' #' . ($i + 1),
                'sku' => 'GEN-' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'price' => (($i * 37) % 48 + 2) * 1000, // 2.000 - 50.000
                'stock' => $lowStock ? ($i % 9) + 1 : (($i * 13) % 180) + 15,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('products')->insert($chunk);
        }

        return range(1, count($rows));
    }

    /**
     * Bulk-insert ~2,500 transactions (1-4 items each) with their line items, chunked at
     * 100 rows/insert per table. Dates are spread across the last 120 days so the reports
     * date-range filter has something to filter. Wrapped in one DB transaction so the whole
     * seed either commits atomically or not at all.
     *
     * @return array{0:int,1:int} [transaction count, detail row count]
     */
    private function seedTransactions(array $userIds, array $productIds): array
    {
        // Snapshot product prices once (avoids 2,500+ individual lookups during generation).
        $prices = DB::table('products')->pluck('price', 'id');

        $now = now();
        $transactionRows = [];
        $detailRows = [];
        $transactionCount = 2500;

        DB::transaction(function () use ($userIds, $productIds, $prices, $now, $transactionCount, &$transactionRows, &$detailRows) {
            for ($t = 1; $t <= $transactionCount; $t++) {
                $daysAgo = $t % 120;
                $createdAt = $now->copy()->subDays($daysAgo)->subMinutes(($t * 7) % 1440);

                $itemCount = ($t % 4) + 1; // 1-4 items per transaction
                $offset = ($t * 31) % count($productIds);
                $total = 0;
                $items = [];

                for ($n = 0; $n < $itemCount; $n++) {
                    $productId = $productIds[($offset + $n * 17) % count($productIds)];
                    $qty = (($t + $n) % 5) + 1; // 1-5
                    $price = $prices[$productId];
                    $subtotal = $price * $qty;
                    $total += $subtotal;

                    $items[] = [
                        'product_id' => $productId,
                        'qty' => $qty,
                        'price' => $price,
                        'subtotal' => $subtotal,
                    ];
                }

                $transactionRows[] = [
                    'user_id' => $userIds[$t % count($userIds)],
                    'invoice_no' => 'INV-' . $createdAt->format('Ymd') . '-' . str_pad((string) $t, 6, '0', STR_PAD_LEFT),
                    'total' => $total,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ];

                foreach ($items as $item) {
                    // transaction_id resolved after insert (see below) — placeholder index kept via array position.
                    $detailRows[] = $item + ['__transaction_index' => $t - 1, 'created_at' => $createdAt, 'updated_at' => $createdAt];
                }
            }

            foreach (array_chunk($transactionRows, 100) as $chunk) {
                DB::table('transactions')->insert($chunk);
            }
        });

        // transactions were inserted in order on an empty table, so IDs are sequential from 1.
        $transactionIds = range(1, count($transactionRows));

        foreach ($detailRows as &$row) {
            $row['transaction_id'] = $transactionIds[$row['__transaction_index']];
            unset($row['__transaction_index']);
        }
        unset($row);

        foreach (array_chunk($detailRows, 100) as $chunk) {
            DB::table('transaction_details')->insert($chunk);
        }

        return [count($transactionRows), count($detailRows)];
    }
}
