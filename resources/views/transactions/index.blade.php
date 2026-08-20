@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
    <h1 class="text-lg font-semibold mb-4">Riwayat Transaksi</h1>

    <x-card>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500 border-b border-slate-200">
                    <th class="py-2">Invoice</th>
                    <th class="py-2">Tanggal</th>
                    <th class="py-2">Kasir</th>
                    <th class="py-2">Total</th>
                    <th class="py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr class="border-b border-slate-100">
                        <td class="py-2">{{ $transaction->invoice_no }}</td>
                        <td class="py-2">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                        <td class="py-2">{{ $transaction->user->name }}</td>
                        <td class="py-2">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                        <td class="py-2 text-right">
                            <a href="{{ route('transactions.show', $transaction) }}" class="text-sm text-slate-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-center text-slate-400">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $transactions->links() }}</div>
    </x-card>
@endsection
