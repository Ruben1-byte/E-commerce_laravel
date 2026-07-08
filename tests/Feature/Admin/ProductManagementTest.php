<?php

declare(strict_types=1);

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('mengizinkan admin membuat produk dengan spesifikasi JSON dan gambar', function (): void {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $brand = Brand::factory()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($admin)->post(route('admin.products.store'), [
        'brand_id' => $brand->id,
        'category_id' => $category->id,
        'name' => 'Keyboard Uji Coba',
        'price' => 750000,
        'stock' => 15,
        'description' => 'Deskripsi produk untuk pengujian.',
        'warranty_months' => 12,
        'image' => UploadedFile::fake()->image('keyboard.jpg'),
        'spec_keys' => ['Tipe Switch', 'Layout'],
        'spec_values' => ['Gateron Brown', 'TKL'],
    ]);

    $response->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Keyboard Uji Coba')->first();

    expect($product)->not->toBeNull()
        ->and($product->slug)->toBe('keyboard-uji-coba')
        ->and($product->specifications)->toBe([
            'Tipe Switch' => 'Gateron Brown',
            'Layout' => 'TKL',
        ]);

    Storage::disk('public')->assertExists($product->image);
});

it('menolak customer membuat produk', function (): void {
    $customer = User::factory()->create();
    $brand = Brand::factory()->create();
    $category = Category::factory()->create();

    $this->actingAs($customer)->post(route('admin.products.store'), [
        'brand_id' => $brand->id,
        'category_id' => $category->id,
        'name' => 'Produk Ilegal',
        'price' => 100000,
        'stock' => 5,
        'warranty_months' => 6,
    ])->assertForbidden();

    $this->assertDatabaseMissing('products', ['name' => 'Produk Ilegal']);
});

it('menolak pembuatan produk tanpa data wajib', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.products.store'), [])
        ->assertSessionHasErrors(['brand_id', 'category_id', 'name', 'price', 'stock', 'image']);
});