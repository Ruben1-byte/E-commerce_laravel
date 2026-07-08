@php
    // Menyusun ulang pasangan spesifikasi untuk pre-fill (mode edit atau setelah gagal validasi).
    $specs = old('spec_keys')
        ? array_combine(old('spec_keys', []), old('spec_values', []))
        : (($product && ! empty($product->specifications)) ? $product->specifications : []);
@endphp

<div class="grid md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-medium mb-1">Nama Produk</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
               class="w-full rounded border-gray-300 px-3 py-2 border">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Harga (Rp)</label>
        <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" min="0" step="1" required
               class="w-full rounded border-gray-300 px-3 py-2 border">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Brand</label>
        <select name="brand_id" required class="w-full rounded border-gray-300 px-3 py-2 border">
            <option value="">— Pilih Brand —</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->id }}" @selected((int) old('brand_id', $product->brand_id ?? 0) === $brand->id)>
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Kategori</label>
        <select name="category_id" required class="w-full rounded border-gray-300 px-3 py-2 border">
            <option value="">— Pilih Kategori —</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id ?? 0) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required
               class="w-full rounded border-gray-300 px-3 py-2 border">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Garansi (bulan)</label>
        <input type="number" name="warranty_months" value="{{ old('warranty_months', $product->warranty_months ?? 0) }}" min="0" max="120" required
               class="w-full rounded border-gray-300 px-3 py-2 border">
    </div>
</div>

<div>
    <label class="block text-sm font-medium mb-1">Deskripsi</label>
    <textarea name="description" rows="3" class="w-full rounded border-gray-300 px-3 py-2 border">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div>
    <label class="block text-sm font-medium mb-1">Gambar Produk</label>
    @if ($product && $product->image)
        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-24 h-24 object-cover rounded border mb-2">
        <p class="text-xs text-gray-500 mb-1">Unggah gambar baru untuk mengganti gambar saat ini.</p>
    @endif
    <input type="file" name="image" accept="image/*" {{ $product ? '' : 'required' }}
           class="w-full text-sm">
    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WEBP. Maksimal 2 MB.</p>
</div>

<div>
    <label class="block text-sm font-medium mb-2">Spesifikasi Teknis (JSON Dinamis)</label>
    <p class="text-xs text-gray-500 mb-2">Contoh: Kapasitas RAM → 16GB, Tipe Port → USB-C, Daya Tahan Baterai → 70 hari.</p>

    <div id="spec-container" class="space-y-2">
        @forelse ($specs as $key => $value)
            <div class="flex gap-2 spec-row">
                <input type="text" name="spec_keys[]" value="{{ $key }}" placeholder="Nama spesifikasi"
                       class="flex-1 rounded border-gray-300 px-3 py-2 border text-sm">
                <input type="text" name="spec_values[]" value="{{ $value }}" placeholder="Nilai"
                       class="flex-1 rounded border-gray-300 px-3 py-2 border text-sm">
                <button type="button" class="remove-spec rounded border px-3 text-red-600 hover:border-red-400">&times;</button>
            </div>
        @empty
            <div class="flex gap-2 spec-row">
                <input type="text" name="spec_keys[]" placeholder="Nama spesifikasi"
                       class="flex-1 rounded border-gray-300 px-3 py-2 border text-sm">
                <input type="text" name="spec_values[]" placeholder="Nilai"
                       class="flex-1 rounded border-gray-300 px-3 py-2 border text-sm">
                <button type="button" class="remove-spec rounded border px-3 text-red-600 hover:border-red-400">&times;</button>
            </div>
        @endforelse
    </div>

    <button type="button" id="add-spec" class="mt-2 text-sm text-blue-600 hover:underline">+ Tambah baris spesifikasi</button>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var container = document.getElementById('spec-container');
            var addButton = document.getElementById('add-spec');

            function createRow() {
                var row = document.createElement('div');
                row.className = 'flex gap-2 spec-row';
                row.innerHTML =
                    '<input type="text" name="spec_keys[]" placeholder="Nama spesifikasi" class="flex-1 rounded border-gray-300 px-3 py-2 border text-sm">' +
                    '<input type="text" name="spec_values[]" placeholder="Nilai" class="flex-1 rounded border-gray-300 px-3 py-2 border text-sm">' +
                    '<button type="button" class="remove-spec rounded border px-3 text-red-600 hover:border-red-400">&times;</button>';
                return row;
            }

            addButton.addEventListener('click', function () {
                container.appendChild(createRow());
            });

            container.addEventListener('click', function (event) {
                if (event.target.classList.contains('remove-spec')) {
                    var rows = container.querySelectorAll('.spec-row');
                    if (rows.length > 1) {
                        event.target.closest('.spec-row').remove();
                    }
                }
            });
        });
    </script>
@endpush