@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <h1 class="text-lg font-semibold mb-4">Kategori Produk</h1>

    <x-card class="mb-6">
        <form method="POST" action="{{ route('categories.store') }}" class="flex gap-2">
            @csrf
            <input type="text" name="name" placeholder="Nama kategori baru" required
                   class="flex-1 border border-slate-300 rounded-md px-3 py-2 text-sm">
            <button class="bg-slate-900 text-white rounded-md px-4 py-2 text-sm font-medium hover:bg-slate-800">
                Tambah
            </button>
        </form>
    </x-card>

    <x-card>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500 border-b border-slate-200">
                    <th class="py-2">Nama</th>
                    <th class="py-2">Jumlah Produk</th>
                    <th class="py-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr class="border-b border-slate-100">
                        <td class="py-2">
                            <form method="POST" action="{{ route('categories.update', $category) }}" class="flex gap-2 items-center">
                                @csrf @method('PUT')
                                <input type="text" name="name" value="{{ $category->name }}"
                                       class="border border-slate-300 rounded-md px-2 py-1 text-sm">
                                <button class="text-emerald-600 text-xs hover:underline">Simpan</button>
                            </form>
                        </td>
                        <td class="py-2">{{ $category->products_count }}</td>
                        <td class="py-2 text-right">
                            <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 text-xs hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $categories->links() }}</div>
    </x-card>
@endsection
