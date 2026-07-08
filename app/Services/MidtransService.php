<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = (string) config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Membuat Snap Token untuk sebuah pesanan.
     */
    public function createSnapToken(Order $order): string
    {
        $order->loadMissing(['items.product', 'user']);

        $itemDetails = $order->items->map(fn (OrderItem $item): array => [
            'id' => (string) $item->product_id,
            'price' => (int) round((float) $item->price),
            'quantity' => $item->quantity,
            'name' => Str::limit($item->product->name, 50, ''),
        ])->all();

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) round((float) $order->total_price),
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
            ],
        ];

        return Snap::getSnapToken($params);
    }

    /**
     * Memverifikasi keaslian notifikasi Midtrans via SHA-512 signature key.
     */
    public function verifySignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $signatureKey
    ): bool {
        $serverKey = (string) config('services.midtrans.server_key');
        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }
}