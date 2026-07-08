<?php

declare(strict_types=1);

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MidtransWebhookController extends Controller
{
    public function __construct(private readonly MidtransService $midtrans)
    {
    }

    public function handle(Request $request): JsonResponse
    {
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');
        $transactionStatus = (string) $request->input('transaction_status');
        $fraudStatus = (string) $request->input('fraud_status', '');

        // 1. Validasi keaslian request via signature key.
        if (! $this->midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        // 2. Temukan pesanan berdasarkan order_number.
        $order = Order::where('order_number', $orderId)->first();

        if ($order === null) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        // 3. Petakan status Midtrans ke status internal (hanya proses jika masih pending).
        $newStatus = $this->mapTransactionStatus($transactionStatus, $fraudStatus);

        if ($newStatus !== null && $order->status === 'pending') {
            $order->update(['status' => $newStatus]);

            if ($newStatus === 'dibatalkan') {
                $this->restoreStock($order);
            }
        }

        return response()->json(['message' => 'Notification processed.']);
    }

    private function mapTransactionStatus(string $transactionStatus, string $fraudStatus): ?string
    {
        return match ($transactionStatus) {
            'capture' => $fraudStatus === 'accept' ? 'diproses' : null,
            'settlement' => 'diproses',
            'deny', 'cancel', 'expire' => 'dibatalkan',
            default => null, // 'pending' dan status lain: tidak ada perubahan.
        };
    }

    /**
     * Mengembalikan stok bila pesanan dibatalkan/kedaluwarsa.
     */
    private function restoreStock(Order $order): void
    {
        $order->loadMissing('items');

        DB::transaction(function () use ($order): void {
            foreach ($order->items as $item) {
                Product::where('id', $item->product_id)
                    ->increment('stock', $item->quantity);
            }
        });
    }
}