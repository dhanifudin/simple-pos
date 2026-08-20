@extends('layouts.app')

@section('title', 'Ubah Produk')

@section('content')
    <h1 class="text-lg font-semibold mb-4">Ubah Produk</h1>

    <x-card class="max-w-lg">
        <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-4">
            @csrf @method('PUT')
            @include('products._form')
            <button class="bg-slate-900 text-white rounded-md px-4 py-2 text-sm font-medium hover:bg-slate-800">
                Perbarui
            </button>
        </form>
    </x-card>
@endsection
