@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="grid md:grid-cols-2 gap-8">
        <div class="tv-card rounded aspect-square overflow-hidden relative">
            <span class="tv-ticket {{ $product->stock > 0 ? '' : 'tv-ticket--out' }}">
                {{ $product->stock > 0 ? 'STOK '.$product->stock : 'HABIS' }}
            </span>
            @if ($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-steel tv-mono">NO IMAGE</div>
            @endif
        </div>

        <div>
            <span class="tv-eyebrow">{{ $product->brand->name }} · {{ $product->category->name }}</span>
            <h1 class="font-display font-semibold text-2xl mt-2">{{ $product->name }}</h1>
            <p class="tv-price text-2xl mt-3">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>

            <div class="tv-eyebrow mt-2">
                Garansi {{ $product->warranty_months }} bulan
            </div>

            @if ($product->description)
                <p class="mt-4 text-steel leading-relaxed">{{ $product->description }}</p>
            @endif

            @if ($product->stock > 0)
                <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-6 flex items-end gap-3">
                    @csrf
                    <div>
                        <label class="tv-eyebrow block mb-1">Jumlah</label>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                               class="w-24 rounded border-[#D8DAD3] px-3 py-2 border">
                    </div>
                    <button type="submit" class="tv-btn tv-btn-primary px-6 py-2 rounded">
                        Tambah ke Keranjang
                    </button>
                </form>
            @endif

            @if (! empty($product->specifications))
                <div class="mt-8">
                    <p class="tv-eyebrow mb-3">Spesifikasi Teknis</p>
                    <table class="w-full text-sm border border-[#D8DAD3] rounded overflow-hidden">
                        <tbody>
                            @foreach ($product->specifications as $label => $value)
                                <tr class="border-b border-[#D8DAD3] last:border-0 {{ $loop->even ? 'bg-paper' : 'bg-white' }}">
                                    <td class="px-4 py-2 tv-eyebrow w-1/3">{{ $label }}</td>
                                    <td class="px-4 py-2 tv-mono">{{ $value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($related->isNotEmpty())
        <div class="tv-divider"><span class="tv-divider__node"></span></div>
        <section>
            <p class="tv-eyebrow mb-4">Produk Serupa</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($related as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif
@endsection