@extends('layouts.admin')

@section('title', 'Pesanan')

@php
    $statusColors = [
        'pending' => 'bg-yellow-100 text-yellow-700',
        'diproses' => 'bg-blue-100 text-blue-700',
        'dikirim' => 'bg-indigo-100 text-indigo-700',
        'selesai' => 'bg-green-100 text-green-700',
        'dibatalkan' => 'bg-red-100 text-red-700',
    ];
@endphp

@section('content')
    <h2 class="font-semibold mb-5">Daftar Pesanan</h2>

    <div class="bg-white rounded-lg border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-5 py-3">Nomor</th>
                    <th class="px-5 py-3">Pelanggan</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-t">
                        <td class="px-5 py-3 font-mono">{{ $order->order_number }}</td>
                        <td class="px-5 py-3">{{ $order->user->name }}</td>
                        <td class="px-5 py-3">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-3">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                        <td class="px-5 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline text-xs">Kelola</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-6 text-center text-gray-500">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $orders->links() }}</div>
@endsection