@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
    <h1 class="text-xl font-semibold mb-6">Keranjang Belanja</h1>

    @if ($items->isEmpty())
        <div class="bg-white border rounded-lg p-8 text-center text-gray-500">
            Keranjang Anda masih kosong.
            <a href="{{ route('products.index') }}" class="text-gray-800 underline">Mulai belanja</a>.
        </div>
    @else
        <div class="bg-white border rounded-lg overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Subtotal</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                <a href="{{ route('products.show', $item['product']) }}" class="font-medium hover:text-gray-600">
                                    {{ $item['product']->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3">Rp {{ number_format((float) $item['product']->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0"
                                           max="{{ $item['product']->stock }}"
                                           class="w-20 rounded border-gray-300 px-2 py-1 border">
                                    <button type="submit" class="text-xs text-gray-600 underline">Ubah</button>
                                </form>
                            </td>
                            <td class="px-4 py-3">Rp {{ number_format((float) $item['subtotal'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('cart.destroy', $item['product']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-500 text-xs">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-end items-center gap-6">
            <div class="text-right">
                <p class="text-sm text-gray-500">Total</p>
                <p class="text-xl font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</p>
            </div>
            @auth
                <a href="{{ route('customer.checkout.show') }}" class="rounded bg-gray-800 text-white px-6 py-3 hover:bg-gray-700">
                    Lanjut ke Checkout
                </a>
            @else
                <a href="{{ route('login') }}" class="rounded bg-gray-800 text-white px-6 py-3 hover:bg-gray-700">
                    Masuk untuk Checkout
                </a>
            @endauth
        </div>
    @endif
@endsection