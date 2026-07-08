@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="bg-graphite text-white rounded p-10 mb-4">
        <p class="tv-eyebrow text-copper mb-3">Katalog Komponen &amp; Peripheral</p>
        <h1 class="font-display font-semibold text-3xl mb-3 max-w-lg">Gadget &amp; Aksesoris Komputer Terbaik</h1>
        <p class="text-steel mb-6 max-w-md">Keyboard, mouse, SSD, monitor, dan lainnya dengan spesifikasi lengkap dan garansi resmi.</p>
        <a href="{{ route('products.index') }}" class="tv-btn tv-btn-primary inline-block px-5 py-2.5 rounded">
            Jelajahi Katalog
        </a>
    </section>

    <div class="tv-divider"><span class="tv-divider__node"></span></div>

    <section class="mb-4">
        <p class="tv-eyebrow mb-3">Kategori</p>
        <div class="flex flex-wrap gap-2">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                   class="tv-mono text-xs rounded-full border border-[#D8DAD3] bg-white px-4 py-1.5 hover:border-copper hover:text-copper">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </section>

    <div class="tv-divider"><span class="tv-divider__node"></span></div>

    <section>
        <p class="tv-eyebrow mb-4">Produk Terbaru</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse ($featured as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <p class="text-steel col-span-full">Belum ada produk.</p>
            @endforelse
        </div>
    </section>
@endsection