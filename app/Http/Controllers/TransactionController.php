<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $transactions = Transaction::with('user')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(15);

        return view('transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();

        return view('pos.create', compact('products'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $items = $request->validated()['items'];

        $transaction = DB::transaction(function () use ($items) {
            $total = 0;
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'invoice_no' => 'INV-' . now()->format('Ymd-His') . '-' . random_int(100, 999),
                'total' => 0,
            ]);

            foreach ($items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
                    throw new \RuntimeException("Stok {$product->name} tidak mencukupi.");
                }

                $subtotal = $product->price * $item['qty'];
                $total += $subtotal;

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock', $item['qty']);
            }

            $transaction->update(['total' => $total]);

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('status', 'Transaksi berhasil disimpan.');
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load('details.product', 'user');

        return view('transactions.show', compact('transaction'));
    }
}
