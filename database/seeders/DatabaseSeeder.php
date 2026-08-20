<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with sample data for the POS/kasir UMKM case study.
     */
    public function run(): void
    {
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

        $categories = collect(['Makanan', 'Minuman', 'Snack', 'Kebutuhan Rumah'])
            ->map(fn (string $name) => Category::create(['name' => $name]));

        $products = [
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

        $productModels = collect($products)->map(
            fn (array $p, int $i) => Product::create([
                'category_id' => $categories[$i % $categories->count()]->id,
                'name' => $p[0],
                'sku' => $p[1],
                'price' => $p[2],
                'stock' => $p[3],
            ])
        );

        // Sample transactions so reports/API demos have data on first run.
        foreach (range(1, 3) as $n) {
            $items = $productModels->random(3);
            $total = 0;

            $transaction = Transaction::create([
                'user_id' => $kasir->id,
                'invoice_no' => 'INV-' . now()->format('Ymd') . '-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                'total' => 0,
            ]);

            foreach ($items as $product) {
                $qty = random_int(1, 3);
                $subtotal = $product->price * $qty;
                $total += $subtotal;

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
            }

            $transaction->update(['total' => $total]);
        }
    }
}
