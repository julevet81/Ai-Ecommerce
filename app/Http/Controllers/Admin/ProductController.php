<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()
                ->with(['category', 'seller', 'images', 'variants'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'sellers' => User::role('seller')->orderBy('name')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'seller', 'images', 'variants']);

        return view('admin.products.show', [
            'product' => $product,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $sellerId = $this->resolveSellerId($request, $validated);
        $pricingData = $this->resolvePricingData($validated);

        DB::transaction(function () use ($validated, $sellerId, $request, $pricingData): void {
            $product = Product::query()->create([
                'category_id' => $validated['category_id'],
                'seller_id' => $sellerId,
                'name' => $validated['name'],
                'slug' => $this->generateSlug($validated['name']),
                'sku' => $validated['sku'],
                'price' => $validated['price'],
                'stock_quantity' => (int) ($validated['stock_quantity'] ?? 0),
                'discount_type' => $pricingData['discount_type'],
                'discount_value' => $pricingData['discount_value'],
                'description' => $validated['description'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? true),
            ]);

            $this->syncImages($product, $validated['images'] ?? '', $request->file('images_files', []));
            $this->syncVariants($product, $validated['variants'] ?? '');
        });

        return redirect()->route('admin.products.index')->with('status', 'Product added successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants']);

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'sellers' => User::role('seller')->orderBy('name')->get(),
            'imagesText' => $product->images->pluck('image_url')->implode(PHP_EOL),
            'variantsText' => $product->variants
                ->map(fn ($variant) => implode('|', [
                    $variant->color ?? '',
                    $variant->size ?? '',
                    (string) $variant->stock,
                    $variant->price_override ?? '',
                ]))
                ->implode(PHP_EOL),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);
        $sellerId = $this->resolveSellerId($request, $validated);
        $pricingData = $this->resolvePricingData($validated);

        DB::transaction(function () use ($validated, $product, $sellerId, $request, $pricingData): void {
            $product->update([
                'category_id' => $validated['category_id'],
                'seller_id' => $sellerId,
                'name' => $validated['name'],
                'slug' => $product->name !== $validated['name'] ? $this->generateSlug($validated['name'], $product->id) : $product->slug,
                'sku' => $validated['sku'],
                'price' => $validated['price'],
                'stock_quantity' => (int) ($validated['stock_quantity'] ?? 0),
                'discount_type' => $pricingData['discount_type'],
                'discount_value' => $pricingData['discount_value'],
                'description' => $validated['description'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? false),
            ]);

            $this->syncImages($product, $validated['images'] ?? '', $request->file('images_files', []));
            $this->syncVariants($product, $validated['variants'] ?? '');
        });

        return redirect()->route('admin.products.index')->with('status', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('status', 'Product deleted successfully.');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $sellerRule = $request->user()?->hasRole('seller') ? ['nullable'] : ['required'];

        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'seller_id' => array_merge($sellerRule, ['exists:users,id']),
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'sku')->ignore($product?->id),
            ],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'discount_type' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'images' => ['nullable', 'string'],
            'images_files' => ['nullable', 'array'],
            'images_files.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'variants' => ['nullable', 'string'],
        ]);
    }

    private function resolveSellerId(Request $request, array $validated): int
    {
        if ($request->user()?->hasRole('seller')) {
            return (int) $request->user()->id;
        }

        return (int) $validated['seller_id'];
    }

    private function resolvePricingData(array $validated): array
    {
        $discountType = $validated['discount_type'] ?? null;
        $discountValue = isset($validated['discount_value']) ? (float) $validated['discount_value'] : 0;

        if (! in_array($discountType, ['percentage', 'fixed'], true) || $discountValue <= 0) {
            return [
                'discount_type' => null,
                'discount_value' => null,
            ];
        }

        if ($discountType === 'percentage') {
            $discountValue = min($discountValue, 100);
        }

        if ($discountType === 'fixed') {
            $discountValue = min($discountValue, (float) $validated['price']);
        }

        return [
            'discount_type' => $discountType,
            'discount_value' => $discountValue,
        ];
    }

    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (
            Product::query()
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * @param UploadedFile[] $imageFiles
     */
    private function syncImages(Product $product, string $imagesText, array $imageFiles = []): void
    {
        $imageUrls = collect(preg_split('/\r\n|\r|\n/', $imagesText) ?: [])
            ->map(fn ($line) => trim($line))
            ->filter(fn ($line) => $this->isAllowedImageSource($line))
            ->values();

        $uploadedImageUrls = collect($imageFiles)
            ->filter(fn ($file) => $file instanceof UploadedFile)
            ->map(function (UploadedFile $file): string {
                $path = $file->store('products', 'public');

                return Storage::url($path);
            });

        $images = $uploadedImageUrls->concat($imageUrls)->values();

        $product->images()->delete();

        foreach ($images as $index => $imageUrl) {
            $product->images()->create([
                'image_url' => $imageUrl,
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ]);
        }
    }

    private function isAllowedImageSource(string $value): bool
    {
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return true;
        }

        return Str::startsWith($value, ['/storage/', 'storage/', '/products/', 'products/']);
    }

    private function syncVariants(Product $product, string $variantsText): void
    {
        $rows = collect(preg_split('/\r\n|\r|\n/', $variantsText) ?: [])
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values();

        $product->variants()->delete();

        foreach ($rows as $row) {
            [$color, $size, $stock, $priceOverride] = array_pad(array_map('trim', explode('|', $row)), 4, null);

            if (($color === null || $color === '') && ($size === null || $size === '')) {
                continue;
            }

            $product->variants()->create([
                'color' => $color !== '' ? $color : null,
                'size' => $size !== '' ? $size : null,
                'stock' => max(0, (int) ($stock ?? 0)),
                'price_override' => is_numeric($priceOverride) ? $priceOverride : null,
            ]);
        }
    }
}