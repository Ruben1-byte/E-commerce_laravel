@extends('layouts.admin')

@section('title', 'Dashboard')

@php
    $statusColors = [
        'pending' => 'bg-yellow-100 text-yellow-700',
        'diproses' => 'bg-blue-100 text-blue-700',
        'dikirim' => 'bg-indigo-100 text-indigo-700',
        'selesai' => 'bg-green-100 text-green-700',
        'dibatalkan' => 'bg-red-100 text-red-700',
    ];
    $cards = [
        ['label' => 'Total Produk', 'value' => number_format($stats['total_products'], 0, ',', '.')],
        ['label' => 'Total Pesanan', 'value' => number_format($stats['total_orders'], 0, ',', '.')],
        ['label' => 'Pesanan Pending', 'value' => number_format($stats['pending_orders'], 0, ',', '.')],
        ['label' => 'Stok Menipis (≤5)', 'value' => number_format($stats['low_stock'], 0, ',', '.')],
    ];
@endphp

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        @foreach ($cards as $card)
            <div class="bg-white rounded-lg border p-5">
                <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                <p class="text-2xl font-bold mt-1">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-lg border p-5 mb-6">
        <p class="text-sm text-gray-500">Total Pendapatan (Pesanan Selesai)</p>
        <p class="text-3xl font-bold mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
    </div>

    <div class="bg-white rounded-lg border overflow-hidden">
        <div class="px-5 py-4 border-b">
            <h2 class="font-semibold">Pesanan Terbaru</h2>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-5 py-3">Nomor</th>
                    <th class="px-5 py-3">Pelanggan</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr class="border-t">
                        <td class="px-5 py-3 font-mono">{{ $order->order_number }}</td>
                        <td class="px-5 py-3">{{ $order->user->name }}</td>
                        <td class="px-5 py-3">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                        <td class="px-5 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-gray-800 underline text-xs">Kelola</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-6 text-center text-gray-500">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection