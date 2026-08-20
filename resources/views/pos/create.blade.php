@extends('layouts.app')

@section('title', 'Kasir')

@section('content')
    <h1 class="text-lg font-semibold mb-4">Transaksi Kasir</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-card class="lg:col-span-2">
            <h2 class="text-sm font-medium text-slate-500 mb-3">Daftar Produk</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3" id="product-grid">
                @foreach ($products as $product)
                    <button type="button"
                            onclick="addItem({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})"
                            class="text-left border border-slate-200 rounded-md p-3 hover:border-slate-400 hover:bg-slate-50">
                        <p class="text-sm font-medium">{{ $product->name }}</p>
                        <p class="text-xs text-slate-500">Rp {{ number_format($product->price, 0, ',', '.') }} · stok {{ $product->stock }}</p>
                    </button>
                @endforeach
            </div>
        </x-card>

        <x-card>
            <h2 class="text-sm font-medium text-slate-500 mb-3">Keranjang</h2>
            <form method="POST" action="{{ route('transactions.store') }}" id="cart-form">
                @csrf
                <div id="cart-items" class="space-y-2 mb-4 text-sm"></div>
                <p class="text-xs text-slate-400" id="cart-empty">Keranjang masih kosong.</p>
                <div class="flex justify-between font-semibold text-base border-t border-slate-200 pt-3 mt-3">
                    <span>Total</span>
                    <span id="cart-total">Rp 0</span>
                </div>
                <button type="submit" id="checkout-btn" disabled
                        class="w-full mt-4 bg-emerald-600 text-white rounded-md py-2 text-sm font-medium hover:bg-emerald-700 disabled:opacity-40 disabled:cursor-not-allowed">
                    Simpan Transaksi
                </button>
            </form>
        </x-card>
    </div>

    <script>
        const cart = {}; // productId -> {name, price, qty, stock}

        function formatRupiah(n) {
            return 'Rp ' + n.toLocaleString('id-ID');
        }

        function addItem(id, name, price, stock) {
            if (!cart[id]) {
                if (stock < 1) return;
                cart[id] = {name, price, qty: 1, stock};
            } else if (cart[id].qty < stock) {
                cart[id].qty++;
            }
            render();
        }

        function changeQty(id, delta) {
            if (!cart[id]) return;
            cart[id].qty += delta;
            if (cart[id].qty <= 0) delete cart[id];
            else if (cart[id].qty > cart[id].stock) cart[id].qty = cart[id].stock;
            render();
        }

        function render() {
            const container = document.getElementById('cart-items');
            const ids = Object.keys(cart);
            document.getElementById('cart-empty').classList.toggle('hidden', ids.length > 0);
            document.getElementById('checkout-btn').disabled = ids.length === 0;

            container.querySelectorAll('input[type=hidden]').forEach(el => el.remove());
            container.innerHTML = '';

            let total = 0;
            ids.forEach(id => {
                const item = cart[id];
                const subtotal = item.price * item.qty;
                total += subtotal;

                const row = document.createElement('div');
                row.className = 'flex items-center justify-between';
                row.innerHTML = `
                    <div>
                        <p class="font-medium">${item.name}</p>
                        <p class="text-xs text-slate-500">${formatRupiah(item.price)} x ${item.qty}</p>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button" onclick="changeQty(${id}, -1)" class="w-6 h-6 border border-slate-300 rounded text-xs">-</button>
                        <span class="w-6 text-center">${item.qty}</span>
                        <button type="button" onclick="changeQty(${id}, 1)" class="w-6 h-6 border border-slate-300 rounded text-xs">+</button>
                    </div>
                    <input type="hidden" name="items[${id}][product_id]" value="${id}">
                    <input type="hidden" name="items[${id}][qty]" value="${item.qty}">
                `;
                container.appendChild(row);
            });

            document.getElementById('cart-total').textContent = formatRupiah(total);
        }
    </script>
@endsection
