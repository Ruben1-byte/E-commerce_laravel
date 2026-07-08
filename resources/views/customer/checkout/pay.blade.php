@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="max-w-lg mx-auto bg-white border rounded-lg p-8 text-center">
        <h1 class="text-xl font-semibold mb-2">Selesaikan Pembayaran</h1>
        <p class="text-gray-500 text-sm mb-1">Nomor Pesanan</p>
        <p class="font-mono font-medium mb-4">{{ $order->order_number }}</p>

        <p class="text-sm text-gray-500 mb-1">Total Tagihan</p>
        <p class="text-2xl font-bold mb-6">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</p>

        {{-- Data server dititipkan lewat data-attribute, bukan langsung di dalam JavaScript. --}}
        <button id="pay-button"
                data-snap-token="{{ $snapToken }}"
                data-redirect-url="{{ route('customer.orders.index') }}"
                class="rounded bg-gray-800 text-white px-8 py-3 hover:bg-gray-700">
            Bayar Sekarang
        </button>

        <p class="mt-4 text-xs text-gray-400">
            Anda dapat memeriksa status di <a href="{{ route('customer.orders.index') }}" class="underline">Riwayat Pesanan</a>.
        </p>
    </div>
@endsection

@push('scripts')
    {{-- Untuk PRODUCTION: hapus ".sandbox" dari URL di bawah. --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var payButton = document.getElementById('pay-button');

            if (payButton === null) {
                return;
            }

            var snapToken = payButton.dataset.snapToken;
            var redirectUrl = payButton.dataset.redirectUrl;

            payButton.addEventListener('click', function () {
                window.snap.pay(snapToken, {
                    onSuccess: function () { window.location.href = redirectUrl; },
                    onPending: function () { window.location.href = redirectUrl; },
                    onError: function () { window.location.href = redirectUrl; },
                    onClose: function () { /* Pengguna menutup popup tanpa menyelesaikan pembayaran. */ }
                });
            });
        });
    </script>
@endpush