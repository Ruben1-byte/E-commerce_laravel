<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@techvault.test')->first();

        if ($customer === null) {
            return;
        }

        /** @var \Illuminate\Support\Collection<string, Product> $products */
        $products = Product::all()->keyBy('slug');

        $orderBlueprints = [
            [
                'status' => 'selesai',
                'tracking_number' => 'JNE1234567890',
                'shipping_address' => 'Jl. Merdeka No. 10, Bandung, Jawa Barat, 40111',
                'lines' => [
                    ['slug' => 'logitech-mx-master-3s', 'quantity' => 1],
                    ['slug' => 'keychron-k8-pro', 'quantity' => 1],
                ],
            ],
            [
                'status' => 'dikirim',
                'tracking_number' => 'SICEPAT9876543210',
                'shipping_address' => 'Jl. Asia Afrika No. 45, Bandung, Jawa Barat, 40112',
                'lines' => [
                    ['slug' => 'samsung-980-pro-1tb', 'quantity' => 2],
                ],
            ],
            [
                'status' => 'pending',
                'tracking_number' => null,
                'shipping_address' => 'Jl. Dago No. 88, Bandung, Jawa Barat, 40135',
                'lines' => [
                    ['slug' => 'asus-tuf-gaming-vg27aq', 'quantity' => 1],
                    ['slug' => 'razer-blackshark-v2', 'quantity' => 1],
                ],
            ],
        ];

        foreach ($orderBlueprints as $blueprint) {
            $this->createOrder($customer, $products, $blueprint);
        }
    }

    /**
     * @param  \Illuminate\Support\Collection<string, Product>  $products
     * @param  array{status: string, tracking_number: ?string, shipping_address: string, lines: array<int, array{slug: string, quantity: int}>}  $blueprint
     */
    private function createOrder(User $customer, $products, array $blueprint): void
    {
        $orderNumber = 'TV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));

        // Idempotensi sederhana: lewati bila salah satu produk acuan tidak ada.
        $resolvedLines = [];
        $total = 0.0;

        foreach ($blueprint['lines'] as $line) {
            $product = $products->get($line['slug']);

            if ($product === null) {
                return;
            }

            $resolvedLines[] = [
                'product_id' => $product->id,
                'quantity' => $line['quantity'],
                'price' => $product->price,
            ];

            $total += (float) $product->price * $line['quantity'];
        }

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => $orderNumber,
            'total_price' => $total,
            'status' => $blueprint['status'],
            'shipping_address' => $blueprint['shipping_address'],
            'tracking_number' => $blueprint['tracking_number'],
        ]);

        $order->items()->createMany($resolvedLines);
    }
}