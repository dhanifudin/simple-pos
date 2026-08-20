@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-lg font-semibold">Laporan Penjualan</h1>
        <a href="{{ route('reports.import.form') }}" class="text-sm text-slate-600 hover:underline">Import Produk (CSV)</a>
    </div>

    <x-card class="mb-6">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium mb-1">Dari</label>
                <input type="date" name="from" value="{{ $from->format('Y-m-d') }}"
                       class="border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Sampai</label>
                <input type="date" name="to" value="{{ $to->format('Y-m-d') }}"
                       class="border border-slate-300 rounded-md px-3 py-2 text-sm">
            </div>
            <button class="bg-slate-900 text-white rounded-md px-4 py-2 text-sm font-medium hover:bg-slate-800">
                Filter
            </button>
            <a href="{{ route('reports.export', request()->query()) }}"
               class="bg-emerald-600 text-white rounded-md px-4 py-2 text-sm font-medium hover:bg-emerald-700">
                Export CSV
            </a>
        </form>
    </x-card>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <x-card title="Total Penjualan">
            <p class="text-2xl font-semibold">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
        </x-card>
        <x-card title="Jumlah Transaksi">
            <p class="text-2xl font-semibold">{{ $jumlahTransaksi }}</p>
        </x-card>
    </div>

    <x-card>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500 border-b border-slate-200">
                    <th class="py-2">Invoice</th>
                    <th class="py-2">Tanggal</th>
                    <th class="py-2">Kasir</th>
                    <th class="py-2">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr class="border-b border-slate-100">
                        <td class="py-2">{{ $transaction->invoice_no }}</td>
                        <td class="py-2">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                        <td class="py-2">{{ $transaction->user->name }}</td>
                        <td class="py-2">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-center text-slate-400">Tidak ada transaksi pada rentang ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
@endsection
