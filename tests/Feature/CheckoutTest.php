<?php

declare(strict_types=1);

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\MidtransService;

it('membuat pesanan dan mengurangi stok saat checkout berhasil', function (): void {
    // Mock service Midtrans agar tidak memanggil API asli.
    $this->mock(MidtransService::class, function ($mock): void {
        $mock->shouldReceive('createSnapToken')->once()->andReturn('snap-token-uji');
    });

    $customer = User::factory()->create();
    $product = Product::factory()->create(['stock' => 10, 'price' => 200000]);

    $response = $this->actingAs($customer)
        ->withSession(['cart' => [$product->id => 3]])
        ->post(route('customer.checkout.store'), [
            'shipping_address' => 'Jl. Pengujian No. 1, Bandung, 40111, telp 08123456789',
        ]);

    $response->assertOk(); // Menampilkan halaman pembayaran (pay view).

    $order = Order::first();

    expect($order)->not->toBeNull()
        ->and($order->user_id)->toBe($customer->id)
        ->and($order->status)->toBe('pending')
        ->and((float) $order->total_price)->toBe(600000.0);

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 3,
    ]);

    // Stok berkurang: 10 - 3 = 7.
    expect($product->fresh()->stock)->toBe(7);
});

it('menolak checkout jika stok tidak mencukupi dan membatalkan transaksi', function (): void {
    $customer = User::factory()->create();
    $product = Product::factory()->create(['stock' => 2, 'price' => 100000]);

    $response = $this->actingAs($customer)
        ->withSession(['cart' => [$product->id => 5]])
        ->post(route('customer.checkout.store'), [
            'shipping_address' => 'Alamat pengujian yang cukup panjang, Bandung 40111',
        ]);

    $response->assertRedirect(route('cart.index'));
    $response->assertSessionHas('error');

    // Transaksi di-rollback: tidak ada pesanan & stok tidak berubah.
    $this->assertDatabaseCount('orders', 0);
    expect($product->fresh()->stock)->toBe(2);
});

it('menolak checkout oleh tamu (belum login)', function (): void {
    $product = Product::factory()->create(['stock' => 5]);

    $this->withSession(['cart' => [$product->id => 1]])
        ->post(route('customer.checkout.store'), [
            'shipping_address' => 'Alamat pengujian tamu, Bandung 40111',
        ])->assertRedirect(route('login'));
});