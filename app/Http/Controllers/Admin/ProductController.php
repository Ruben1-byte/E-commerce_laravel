<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['brand', 'category'])
            ->latest()
            ->paginate(15);

        return view('admin.products.index', ['products' => $products]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = new Product($request->safe()->only([
            'brand_id',
            'category_id',
            'name',
            'price',
            'stock',
            'description',
            'warranty_months',
        ]));

        $product->slug = $this->generateUniqueSlug($request->validated('name'));
        $product->specifications = $this->buildSpecifications($request);
        $product->image = $request->file('image')->store('products', 'public');
        $product->save();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product): View
    {
        $product->load(['brand', 'category']);

        return view('admin.products.show', ['product' => $product]);
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->fill($request->safe()->only([
            'brand_id',
            'category_id',
            'name',
            'price',
            'stock',
            'description',
            'warranty_months',
        ]));

        $product->slug = $this->generateUniqueSlug($request->validated('name'), $product->id);
        $product->specifications = $this->buildSpecifications($request);

        if ($request->hasFile('image')) {
            if ($product->image !== null) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->save();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image !== null) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Menggabungkan input spec_keys[] dan spec_values[] menjadi array asosiatif
     * yang akan disimpan ke kolom JSON `specifications`.
     *
     * @return array<string, string>
     */
    private function buildSpecifications(Request $request): array
    {
        /** @var array<int, string|null> $keys */
        $keys = $request->input('spec_keys', []);
        /** @var array<int, string|null> $values */
        $values = $request->input('spec_values', []);

        $specifications = [];

        foreach ($keys as $index => $key) {
            $key = trim((string) $key);

            if ($key === '') {
                continue;
            }

            $specifications[$key] = trim((string) ($values[$index] ?? ''));
        }

        return $specifications;
    }

    /**
     * Menghasilkan slug unik untuk produk (nama produk boleh berulang antar brand).
     */
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}