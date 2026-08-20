@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
    <h1 class="text-lg font-semibold mb-4">Struk Transaksi</h1>

    <x-card class="max-w-lg">
        <div class="mb-4 text-sm text-slate-500">
            <p>Invoice: <span class="font-medium text-slate-800">{{ $transaction->invoice_no }}</span></p>
            <p>Tanggal: {{ $transaction->created_at->format('d M Y H:i') }}</p>
            <p>Kasir: {{ $transaction->user->name }}</p>
        </div>

        <table class="w-full text-sm mb-4">
            <thead>
                <tr class="text-left text-slate-500 border-b border-slate-200">
                    <th class="py-2">Produk</th>
                    <th class="py-2">Qty</th>
                    <th class="py-2">Harga</th>
                    <th class="py-2">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->details as $detail)
                    <tr class="border-b border-slate-100">
                        <td class="py-2">{{ $detail->product->name }}</td>
                        <td class="py-2">{{ $detail->qty }}</td>
                        <td class="py-2">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td class="py-2">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-between font-semibold text-base border-t border-slate-200 pt-3">
            <span>Total</span>
            <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
        </div>

        <a href="{{ route('transactions.index') }}" class="inline-block mt-4 text-sm text-slate-600 hover:underline">
            &larr; Kembali ke riwayat
        </a>
    </x-card>
@endsection
