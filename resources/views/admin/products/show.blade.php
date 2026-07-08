@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')
    <div class="max-w-3xl bg-white rounded-lg border p-6">
        <div class="flex gap-6">
            <div class="w-40 h-40 bg-gray-100 rounded border overflow-hidden shrink-0">
                @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
                @endif
            </div>

            <div class="flex-1">
                <h2 class="text-xl font-bold">{{ $product->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $product->brand->name }} &middot; {{ $product->category->name }}</p>
                <p class="text-lg font-semibold mt-3">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                <p class="text-sm mt-1">Stok: {{ $product->stock }} unit &middot; Garansi: {{ $product->warranty_months }} bulan</p>
                <a href="{{ route('admin.products.edit', $product) }}" class="inline-block mt-4 rounded bg-gray-800 text-white text-sm px-4 py-2 hover:bg-gray-700">Edit Produk</a>
            </div>
        </div>

        @if ($product->description)
            <div class="mt-6">
                <h3 class="font-semibold mb-1">Deskripsi</h3>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $product->description }}</p>
            </div>
        @endif

        @if (! empty($product->specifications))
            <div class="mt-6">
                <h3 class="font-semibold mb-2">Spesifikasi Teknis</h3>
                <table class="w-full text-sm border rounded-lg overflow-hidden">
                    <tbody>
                        @foreach ($product->specifications as $label => $value)
                            <tr class="border-b last:border-0 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                                <td class="px-4 py-2 font-medium text-gray-600 w-1/3">{{ $label }}</td>
                                <td class="px-4 py-2">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection