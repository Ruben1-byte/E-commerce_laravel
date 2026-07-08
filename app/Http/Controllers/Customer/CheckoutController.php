<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreCheckoutRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly MidtransService $midtrans
    ) {
    }

    public function show(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        return view('customer.checkout.show', [
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }

    public function store(StoreCheckoutRequest $request): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        try {
            $order = DB::transaction(function () use ($request): Order {
                $cartItems = $this->cart->items();
                $productIds = $cartItems->pluck('product.id')->all();

                // Kunci baris produk untuk mencegah race condition pada stok.
                $lockedProducts = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'order_number' => $this->generateOrderNumber(),
                    'total_price' => 0,
                    'status' => 'pending',
                    'shipping_address' => $request->validated('shipping_address'),
                ]);

                $total = 0.0;

                foreach ($cartItems as $item) {
                    /** @var Product|null $product */
                    $product = $lockedProducts->get($item['product']->id);

                    if ($product === null) {
                        throw new RuntimeException('Salah satu produk tidak lagi tersedia.');
                    }

                    $quantity = $item['quantity'];

                    if ($product->stock < $quantity) {
                        throw new RuntimeException("Stok produk \"{$product->name}\" tidak mencukupi.");
                    }

                    $product->decrement('stock', $quantity);

                    $order->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $product->price,
                    ]);

                    $total += (float) $product->price * $quantity;
                }

                $order->update(['total_price' => $total]);

                return $order;
            });
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('cart.index')
                ->with('error', $exception->getMessage());
        }

        $snapToken = $this->midtrans->createSnapToken($order);
        $this->cart->clear();

        return view('customer.checkout.pay', [
            'order' => $order,
            'snapToken' => $snapToken,
        ]);
    }

    /**
     * Menghasilkan nomor pesanan unik: TV-YYYYMMDD-XXXXXX.
     */
    private function generateOrderNumber(): string
    {
        do {
            $number = 'TV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}