@php $p = $product ?? null; @endphp
<div>
    <label class="block text-sm font-medium mb-1">Kategori</label>
    <select name="category_id" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $p?->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>
<div>
    <label class="block text-sm font-medium mb-1">Nama Produk</label>
    <input type="text" name="name" value="{{ old('name', $p?->name) }}" required
           class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
</div>
<div>
    <label class="block text-sm font-medium mb-1">SKU</label>
    <input type="text" name="sku" value="{{ old('sku', $p?->sku) }}" required
           class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Harga (Rp)</label>
        <input type="number" name="price" value="{{ old('price', $p?->price) }}" required min="0"
               class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $p?->stock) }}" required min="0"
               class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
    </div>
</div>
