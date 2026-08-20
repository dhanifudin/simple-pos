<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->date('from') ?? today()->startOfMonth();
        $to = $request->date('to') ?? today();

        $transactions = Transaction::with('user')
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->latest()
            ->get();

        $totalPenjualan = $transactions->sum('total');
        $jumlahTransaksi = $transactions->count();

        return view('reports.index', compact('transactions', 'totalPenjualan', 'jumlahTransaksi', 'from', 'to'));
    }

    /**
     * Ekspor laporan penjualan sebagai CSV (pengolahan & export data — minggu 9).
     */
    public function export(Request $request): StreamedResponse
    {
        $from = $request->date('from') ?? today()->startOfMonth();
        $to = $request->date('to') ?? today();

        $transactions = Transaction::with('user')
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->latest()
            ->get();

        $filename = 'laporan-penjualan-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($transactions) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Invoice', 'Tanggal', 'Kasir', 'Total']);

            foreach ($transactions as $t) {
                fputcsv($handle, [$t->invoice_no, $t->created_at->format('Y-m-d H:i'), $t->user->name, $t->total]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Import data produk dari CSV (kolom: category,name,sku,price,stock).
     */
    public function importForm(): View
    {
        return view('reports.import');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $imported = 0;

        DB::transaction(function () use ($handle, &$imported) {
            while (($row = fgetcsv($handle)) !== false) {
                [$categoryName, $name, $sku, $price, $stock] = $row;

                $category = Category::firstOrCreate(['name' => trim($categoryName)]);

                Product::updateOrCreate(
                    ['sku' => trim($sku)],
                    [
                        'category_id' => $category->id,
                        'name' => trim($name),
                        'price' => (int) $price,
                        'stock' => (int) $stock,
                    ]
                );

                $imported++;
            }
        });

        fclose($handle);

        return back()->with('status', "{$imported} produk berhasil diimpor.");
    }
}
