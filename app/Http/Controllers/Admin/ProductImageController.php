<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductImageController extends Controller
{
    public function index(Product $product): View
    {
        $product->load('images');

        return view('admin.products.images.index', [
            'product' => $product,
            'images' => $product->images,
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'image_url' => ['nullable', 'url', 'max:2048', 'required_without:image_file'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120', 'required_without:image_url'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $resolvedImageUrl = $this->resolveImageSource($validated['image_url'] ?? null, $request->file('image_file'));

        if (! $resolvedImageUrl) {
            return back()->withErrors(['image_url' => __('Please provide a valid image URL or upload a valid image file.')])->withInput();
        }

        if (($validated['is_primary'] ?? false) || $product->images()->count() === 0) {
            $product->images()->update(['is_primary' => false]);
        }

        $product->images()->create([
            'image_url' => $resolvedImageUrl,
            'is_primary' => (bool) ($validated['is_primary'] ?? $product->images()->count() === 0),
            'sort_order' => (int) $product->images()->count(),
        ]);

        return back()->with('status', 'Image added successfully.');
    }

    public function update(Request $request, Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        $validated = $request->validate([
            'image_url' => ['nullable', 'url', 'max:2048'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $resolvedImageUrl = $this->resolveImageSource($validated['image_url'] ?? null, $request->file('image_file'));

        if (($validated['is_primary'] ?? false)) {
            $product->images()->update(['is_primary' => false]);
        }

        $image->update([
            'image_url' => $resolvedImageUrl ?? $image->image_url,
            'is_primary' => (bool) ($validated['is_primary'] ?? false),
        ]);

        return back()->with('status', 'Image updated successfully.');
    }

    public function destroy(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary) {
            $first = $product->images()->orderBy('sort_order')->first();
            if ($first) {
                $first->update(['is_primary' => true]);
            }
        }

        return back()->with('status', 'Image deleted successfully.');
    }

    private function resolveImageSource(?string $imageUrl, ?UploadedFile $imageFile): ?string
    {
        if ($imageFile instanceof UploadedFile) {
            $path = $imageFile->store('products', 'public');

            return Storage::url($path);
        }

        if (is_string($imageUrl) && $this->isAllowedImageSource($imageUrl)) {
            return trim($imageUrl);
        }

        return null;
    }

    private function isAllowedImageSource(string $value): bool
    {
        $value = trim($value);

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return true;
        }

        return Str::startsWith($value, ['/storage/', 'storage/', '/products/', 'products/']);
    }
}