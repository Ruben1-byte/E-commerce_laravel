<div class="bg-white rounded-lg border overflow-hidden hover:shadow-md transition flex flex-col">
    <a href="{{ route('products.show', $product) }}" class="block aspect-square bg-gray-100">
        @if ($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
        @endif
    </a>

    <div class="p-4 flex flex-col flex-1">
        <span class="text-xs text-gray-500">{{ $product->brand->name }}</span>
        <a href="{{ route('products.show', $product) }}" class="font-medium hover:text-gray-600 line-clamp-2">
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-3">
            <p class="font-semibold">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
            <p class="text-xs {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ $product->stock > 0 ? 'Stok: '.$product->stock : 'Stok habis' }}
            </p>
        </div>
    </div>
</div>