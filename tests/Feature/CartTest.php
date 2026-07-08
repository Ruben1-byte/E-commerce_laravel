<?php

declare(strict_types=1);

use App\Models\Product;

it('menambahkan produk ke keranjang dan menampilkannya', function (): void {
    $product = Product::factory()->create(['stock' => 10, 'name' => 'Mouse Uji']);

    $this->post(route('cart.store', $product), ['quantity' => 2])
        ->assertRedirect();

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSee('Mouse Uji');
});

it('menghapus produk dari keranjang', function (): void {
    $product = Product::factory()->create(['stock' => 10, 'name' => 'Headset Uji']);

    $this->post(route('cart.store', $product), ['quantity' => 1]);

    $this->delete(route('cart.destroy', $product))->assertRedirect();

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertDontSee('Headset Uji');
});