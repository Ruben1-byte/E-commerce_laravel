@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@php
    $statuses = ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];
@endphp

@section('content')
    <div class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-lg border overflow-hidden">
                <div class="px-5 py-4 border-b flex justify-between items-center">
                    <h2 class="font-semibold">Pesanan {{ $order->order_number }}</h2>
                    <span class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-5 py-3">Produk</th>
                            <th class="px-5 py-3">Harga</th>
                            <th class="px-5 py-3">Qty</th>
                            <th class="px-5 py-3">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr class="border-t">
                                <td class="px-5 py-3">{{ $item->product?->name ?? 'Produk dihapus' }}</td>
                                <td class="px-5 py-3">Rp {{ number_format((float) $item->price, 0, ',', '.') }}</td>
                                <td class="px-5 py-3">{{ $item->quantity }}</td>
                                <td class="px-5 py-3">Rp {{ number_format((float) $item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t bg-gray-50 font-semibold">
                            <td class="px-5 py-3" colspan="3">Total</td>
                            <td class="px-5 py-3">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="bg-white rounded-lg border p-5 text-sm">
                <h3 class="font-semibold mb-2">Data Pelanggan & Pengiriman</h3>
                <p><span class="text-gray-500">Nama:</span> {{ $order->user->name }}</p>
                <p><span class="text-gray-500">Email:</span> {{ $order->user->email }}</p>
                <p class="mt-2 text-gray-500">Alamat:</p>
                <p class="whitespace-pre-line">{{ $order->shipping_address }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg border p-5 h-fit">
            <h3 class="font-semibold mb-4">Perbarui Status</h3>

            @include('partials.errors')

            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-sm font-medium mb-1">Status Pesanan</label>
                    <select name="status" class="w-full rounded border-gray-300 px-3 py-2 border text-sm">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Nomor Resi</label>
                    <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}"
                           placeholder="Wajib diisi jika status 'dikirim'"
                           class="w-full rounded border-gray-300 px-3 py-2 border text-sm">
                </div>

                <button type="submit" class="w-full rounded bg-gray-800 text-white py-2 hover:bg-gray-700">Simpan Perubahan</button>
            </form>
        </div>
    </div>
@endsection