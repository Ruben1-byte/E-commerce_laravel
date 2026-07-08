<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Catalog\ProductController as CatalogProductController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Payment\MidtransWebhookController;
use App\Http\Controllers\Shop\CartController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| GUEST / PUBLIC ROUTES (tanpa autentikasi)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Katalog produk publik + filter kategori/brand (via query string)
Route::controller(CatalogProductController::class)->group(function (): void {
    Route::get('/products', 'index')->name('products.index');
    Route::get('/products/{product:slug}', 'show')->name('products.show');
});

// Keranjang belanja publik (berbasis session)
Route::controller(CartController::class)->prefix('cart')->name('cart.')->group(function (): void {
    Route::get('/', 'index')->name('index');
    Route::post('/{product:slug}', 'store')->name('store');
    Route::patch('/{product:slug}', 'update')->name('update');
    Route::delete('/{product:slug}', 'destroy')->name('destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES  → prefix: /admin  | middleware: auth + role:admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('brands', AdminBrandController::class);
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('products', AdminProductController::class); // termasuk upload gambar & input JSON spesifikasi

        // Manajemen pesanan (lihat + update status/resi)
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    });

/*
|--------------------------------------------------------------------------
| CUSTOMER ROUTES → prefix: /customer  | middleware: auth + role:customer
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function (): void {
        // Checkout
        Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        // Riwayat pesanan (order history)
        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    });

/*
|--------------------------------------------------------------------------
| PAYMENT WEBHOOK (Midtrans) → publik, server-to-server, TANPA auth
|--------------------------------------------------------------------------
| Notifikasi Midtrans datang dari server mereka sehingga tidak boleh berada
| di belakang middleware 'auth'. Verifikasi keamanan dilakukan via signature
| key di dalam controller. Route ini juga perlu dikecualikan dari CSRF.
*/
Route::post('/payment/midtrans/notification', [MidtransWebhookController::class, 'handle'])
    ->name('payment.midtrans.notification');

// Placeholder rute autentikasi (login/register/logout) akan dihubungkan di sini,
// misalnya: require __DIR__.'/auth.php';
// Rute autentikasi (login, register, logout).
require __DIR__.'/auth.php';