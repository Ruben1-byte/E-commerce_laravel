@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <h1 class="text-xl font-semibold mb-6">Checkout</h1>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-2 bg-white border rounded-lg p-6">
            <h2 class="font-semibold mb-4">Alamat Pengiriman</h2>

            @if ($errors->any())
                <div class="mb-4 rounded bg-red-50 p-3 text-sm text-red-600">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('customer.checkout.store') }}">
                @csrf
                <textarea name="shipping_address" rows="4" required
                          placeholder="Nama penerima, alamat lengkap, kota, kode pos, dan nomor telepon"
                          class="w-full rounded border-gray-300 px-3 py-2 border">{{ old('shipping_address') }}</textarea>

                <button type="submit" class="mt-4 rounded bg-gray-800 text-white px-6 py-3 hover:bg-gray-700">
                    Buat Pesanan & Bayar
                </button>
            </form>
        </div>

        <div class="bg-white border rounded-lg p-6 h-fit">
            <h2 class="font-semibold mb-4">Ringkasan Pesanan</h2>
            <ul class="space-y-2 text-sm">
                @foreach ($items as $item)
                    <li class="flex justify-between">
                        <span>{{ $item['product']->name }} &times; {{ $item['quantity'] }}</span>
                        <span>Rp {{ number_format((float) $item['subtotal'], 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="border-t mt-4 pt-4 flex justify-between font-semibold">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
@endsection