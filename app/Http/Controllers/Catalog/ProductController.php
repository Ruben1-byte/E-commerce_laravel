<?php

declare(strict_types=1);

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['brand', 'category'])
            ->when(
                $request->filled('category'),
                fn (Builder $query): Builder => $query->whereHas(
                    'category',
                    fn (Builder $q): Builder => $q->where('slug', $request->string('category'))
                )
            )
            ->when(
                $request->filled('brand'),
                fn (Builder $query): Builder => $query->whereHas(
                    'brand',
                    fn (Builder $q): Builder => $q->where('slug', $request->string('brand'))
                )
            )
            ->when(
                $request->filled('search'),
                fn (Builder $query): Builder => $query->where(
                    'name',
                    'like',
                    '%'.$request->string('search').'%'
                )
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'products' => $products,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        $product->load(['brand', 'category']);

        $related = Product::where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->take(4)
            ->get();

        return view('catalog.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}