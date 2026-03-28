<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductVariantController extends Controller
{
    public function index(Product $product): View
    {
        $product->load('variants');

        return view('admin.products.variants.index', [
            'product' => $product,
            'variants' => $product->variants,
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'color' => ['nullable', 'string', 'max:255'],
            'size' => ['nullable', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'price_override' => ['nullable', 'numeric', 'min:0'],
        ]);

        $product->variants()->create([
            'color' => $validated['color'] ?: null,
            'size' => $validated['size'] ?: null,
            'stock' => $validated['stock'],
            'price_override' => $validated['price_override'] ?? null,
        ]);

        return back()->with('status', 'Variant added successfully.');
    }

    public function update(Request $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_unless($variant->product_id === $product->id, 404);

        $validated = $request->validate([
            'color' => ['nullable', 'string', 'max:255'],
            'size' => ['nullable', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'price_override' => ['nullable', 'numeric', 'min:0'],
        ]);

        $variant->update([
            'color' => $validated['color'] ?: null,
            'size' => $validated['size'] ?: null,
            'stock' => $validated['stock'],
            'price_override' => $validated['price_override'] ?? null,
        ]);

        return back()->with('status', 'Variant updated successfully.');
    }

    public function destroy(Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_unless($variant->product_id === $product->id, 404);

        $variant->delete();

        return back()->with('status', 'Variant deleted successfully.');
    }
}
