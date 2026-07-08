<div class="tv-card rounded overflow-hidden flex flex-col">
    <a href="{{ route('products.show', $product) }}" class="block aspect-square bg-paper relative overflow-hidden">
        <span class="tv-ticket {{ $product->stock > 0 ? '' : 'tv-ticket--out' }}">
            {{ $product->stock > 0 ? 'STOK '.$product->stock : 'HABIS' }}
        </span>
        @if ($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-steel text-sm tv-mono">NO IMAGE</div>
        @endif
    </a>

    <div class="p-4 flex flex-col flex-1">
        <span class="tv-eyebrow">{{ $product->brand->name }}</span>
        <a href="{{ route('products.show', $product) }}" class="font-display font-medium mt-1 hover:text-copper line-clamp-2">
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-3">
            <p class="tv-price text-lg">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
        </div>
    </div>
</div>