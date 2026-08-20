@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-lg font-semibold mb-4">Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-card title="Penjualan Hari Ini">
            <p class="text-2xl font-semibold">Rp {{ number_format($todayTotal, 0, ',', '.') }}</p>
        </x-card>
        <x-card title="Transaksi Hari Ini">
            <p class="text-2xl font-semibold">{{ $todayCount }}</p>
        </x-card>
        <x-card title="Produk Stok Menipis">
            <p class="text-2xl font-semibold">{{ $lowStock->count() }}</p>
        </x-card>
    </div>

    <x-card title="Produk dengan Stok Menipis (< 10)">
        @if ($lowStock->isEmpty())
            <p class="text-sm text-slate-500">Tidak ada produk dengan stok menipis.</p>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach ($lowStock as $product)
                    <li class="py-2 flex justify-between text-sm">
                        <span>{{ $product->name }}</span>
                        <span class="font-medium text-amber-600">{{ $product->stock }} unit</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>
@endsection
