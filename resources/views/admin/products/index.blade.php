@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    <div class="flex justify-between items-center mb-5">
        <h2 class="font-semibold">Daftar Produk</h2>
        <a href="{{ route('admin.products.create') }}" class="rounded bg-gray-800 text-white text-sm px-4 py-2 hover:bg-gray-700">+ Tambah Produk</a>
    </div>

    <div class="bg-white rounded-lg border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-5 py-3">Produk</th>
                    <th class="px-5 py-3">Brand</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Harga</th>
                    <th class="px-5 py-3">Stok</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-t">
                        <td class="px-5 py-3 font-medium">{{ $product->name }}</td>
                        <td class="px-5 py-3">{{ $product->brand->name }}</td>
                        <td class="px-5 py-3">{{ $product->category->name }}</td>
                        <td class="px-5 py-3">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                        <td class="px-5 py-3">
                            <span class="{{ $product->stock <= 5 ? 'text-red-600 font-medium' : '' }}">{{ $product->stock }}</span>
                        </td>
                        <td class="px-5 py-3 text-right space-x-3">
                            <a href="{{ route('admin.products.show', $product) }}" class="text-gray-600 hover:underline text-xs">Lihat</a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline"
                                  onsubmit="return confirm('Hapus produk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-6 text-center text-gray-500">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $products->links() }}</div>
@endsection