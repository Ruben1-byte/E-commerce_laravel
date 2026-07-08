<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\CartStoreRequest;
use App\Http\Requests\Shop\CartUpdateRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function index(): View
    {
        return view('cart.index', [
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }

    public function store(CartStoreRequest $request, Product $product): RedirectResponse
    {
        $quantity = (int) ($request->validated('quantity') ?? 1);
        $this->cart->add($product, $quantity);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(CartUpdateRequest $request, Product $product): RedirectResponse
    {
        $this->cart->update($product, (int) $request->validated('quantity'));

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}