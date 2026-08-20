@php $user = auth()->user(); @endphp
<nav class="bg-slate-900 text-slate-100">
    <div class="max-w-6xl mx-auto px-4 flex items-center justify-between h-14">
        <div class="flex items-center gap-6">
            <span class="font-semibold">POS UMKM</span>
            <a href="{{ route('dashboard') }}" class="text-sm hover:text-emerald-400">Dashboard</a>
            <a href="{{ route('pos.create') }}" class="text-sm hover:text-emerald-400">Kasir</a>
            <a href="{{ route('transactions.index') }}" class="text-sm hover:text-emerald-400">Transaksi</a>
            @if ($user?->isAdmin())
                <a href="{{ route('products.index') }}" class="text-sm hover:text-emerald-400">Produk</a>
                <a href="{{ route('categories.index') }}" class="text-sm hover:text-emerald-400">Kategori</a>
                <a href="{{ route('reports.index') }}" class="text-sm hover:text-emerald-400">Laporan</a>
            @endif
        </div>
        <div class="flex items-center gap-3 text-sm">
            <span>{{ $user?->name }} <span class="text-slate-400">({{ $user?->role }})</span></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-400 hover:text-red-300">Keluar</button>
            </form>
        </div>
    </div>
</nav>
