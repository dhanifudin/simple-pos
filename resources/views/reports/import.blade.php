@extends('layouts.app')

@section('title', 'Import Produk')

@section('content')
    <h1 class="text-lg font-semibold mb-4">Import Data Produk</h1>

    <x-card class="max-w-lg">
        <p class="text-sm text-slate-500 mb-4">
            Unggah file CSV dengan kolom: <code>category,name,sku,price,stock</code> (tanpa header khusus, baris pertama dianggap header).
        </p>
        <form method="POST" action="{{ route('reports.import') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="file" name="file" accept=".csv,.txt" required class="text-sm">
            <button class="bg-slate-900 text-white rounded-md px-4 py-2 text-sm font-medium hover:bg-slate-800">
                Import
            </button>
        </form>
        <a href="{{ route('reports.index') }}" class="inline-block mt-4 text-sm text-slate-600 hover:underline">
            &larr; Kembali ke laporan
        </a>
    </x-card>
@endsection
