<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\Product;

it('memfilter produk berdasarkan slug kategori', function (): void {
    $keyboard = Category::factory()->create(['slug' => 'keyboard-uji']);
    $mouse = Category::factory()->create(['slug' => 'mouse-uji']);

    Product::factory()->create(['category_id' => $keyboard->id, 'name' => 'Produk Keyboard AAA']);
    Product::factory()->create(['category_id' => $mouse->id, 'name' => 'Produk Mouse BBB']);

    $this->get(route('products.index', ['category' => 'keyboard-uji']))
        ->assertOk()
        ->assertSee('Produk Keyboard AAA')
        ->assertDontSee('Produk Mouse BBB');
});

it('menampilkan halaman detail produk beserta spesifikasi', function (): void {
    $product = Product::factory()->create([
        'name' => 'Produk Detail Uji',
        'specifications' => ['Kapasitas' => '16GB', 'Tipe' => 'DDR4'],
    ]);

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee('Produk Detail Uji')
        ->assertSee('Kapasitas')
        ->assertSee('16GB');
});