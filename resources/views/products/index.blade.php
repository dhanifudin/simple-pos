@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-lg font-semibold">Produk</h1>
        <a href="{{ route('products.create') }}"
           class="bg-slate-900 text-white rounded-md px-4 py-2 text-sm font-medium hover:bg-slate-800">
            + Produk Baru
        </a>
    </div>

    <x-card>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500 border-b border-slate-200">
                    <th class="py-2">SKU</th>
                    <th class="py-2">Nama</th>
                    <th class="py-2">Kategori</th>
                    <th class="py-2">Harga</th>
                    <th class="py-2">Stok</th>
                    <th class="py-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr class="border-b border-slate-100">
                        <td class="py-2">{{ $product->sku }}</td>
                        <td class="py-2">{{ $product->name }}</td>
                        <td class="py-2">{{ $product->category->name }}</td>
                        <td class="py-2">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="py-2 {{ $product->stock < 10 ? 'text-amber-600 font-medium' : '' }}">
                            {{ $product->stock }}
                        </td>
                        <td class="py-2 text-right space-x-2">
                            <a href="{{ route('products.edit', $product) }}" class="text-sm text-slate-600 hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="text-sm text-red-500 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $products->links() }}</div>
    </x-card>
@endsection
