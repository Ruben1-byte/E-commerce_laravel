@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
    <div class="grid md:grid-cols-4 gap-6">
        <aside class="md:col-span-1 space-y-6">
            <form method="GET" action="{{ route('products.index') }}" class="space-y-5 tv-card rounded p-4">
                <div>
                    <label class="tv-eyebrow block mb-1">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Nama produk..."
                           class="w-full rounded border-[#D8DAD3] text-sm px-3 py-2 border focus:border-copper">
                </div>

                <div>
                    <label class="tv-eyebrow block mb-1">Kategori</label>
                    <select name="category" class="w-full rounded border-[#D8DAD3] text-sm px-3 py-2 border">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="tv-eyebrow block mb-1">Brand</label>
                    <select name="brand" class="w-full rounded border-[#D8DAD3] text-sm px-3 py-2 border">
                        <option value="">Semua Brand</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->slug }}" @selected(request('brand') === $brand->slug)>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="tv-btn tv-btn-dark flex-1 text-sm py-2 rounded">Terapkan</button>
                    <a href="{{ route('products.index') }}" class="tv-eyebrow border rounded text-center py-2 px-3 hover:border-copper">Reset</a>
                </div>
            </form>
        </aside>

        <div class="md:col-span-3">
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <p class="text-steel col-span-full">Tidak ada produk yang cocok dengan filter.</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $products->links() }}</div>
        </div>
    </div>
@endsection