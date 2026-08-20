@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h1 class="text-lg font-semibold mb-4">Tambah Produk</h1>

    <x-card class="max-w-lg">
        <form method="POST" action="{{ route('products.store') }}" class="space-y-4">
            @csrf
            @include('products._form')
            <button class="bg-slate-900 text-white rounded-md px-4 py-2 text-sm font-medium hover:bg-slate-800">
                Simpan
            </button>
        </form>
    </x-card>
@endsection
