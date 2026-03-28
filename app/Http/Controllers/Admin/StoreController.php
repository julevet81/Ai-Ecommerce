<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        return view('admin.stores.index', [
            'stores' => Store::query()->with(['owner', 'images'])->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.stores.create', [
            'sellers' => User::role('seller')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStore($request);

        DB::transaction(function () use ($validated, $request): void {
            $store = Store::query()->create([
                'user_id' => $validated['user_id'],
                'name' => $validated['name'],
                'slug' => $this->generateSlug($validated['name']),
                'logo_url' => $this->resolveLogoUrl($request),
                'description' => $validated['description'] ?? null,
                'maps_url' => $validated['maps_url'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? true),
            ]);

            $this->syncImages($store, $validated['gallery_images'] ?? '', $request->file('gallery_files', []));
        });

        return redirect()->route('admin.stores.index')->with('status', 'Store added successfully.');
    }

    public function show(Store $store): View
    {
        $store->load(['owner', 'images', 'products.images', 'products.category']);

        return view('admin.stores.show', [
            'store' => $store,
        ]);
    }

    public function edit(Store $store): View
    {
        $store->load('images');

        return view('admin.stores.edit', [
            'store' => $store,
            'sellers' => User::role('seller')->orderBy('name')->get(),
            'galleryImagesText' => $store->images->pluck('image_url')->implode(PHP_EOL),
        ]);
    }

    public function update(Request $request, Store $store): RedirectResponse
    {
        $validated = $this->validateStore($request, $store);

        DB::transaction(function () use ($validated, $request, $store): void {
            $logoUrl = $this->resolveLogoUrl($request, $store->logo_url);

            $store->update([
                'user_id' => $validated['user_id'],
                'name' => $validated['name'],
                'slug' => $store->name !== $validated['name'] ? $this->generateSlug($validated['name'], $store->id) : $store->slug,
                'logo_url' => $logoUrl,
                'description' => $validated['description'] ?? null,
                'maps_url' => $validated['maps_url'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? false),
            ]);

            $this->syncImages($store, $validated['gallery_images'] ?? '', $request->file('gallery_files', []));
        });

        return redirect()->route('admin.stores.index')->with('status', 'Store updated successfully.');
    }

    public function destroy(Store $store): RedirectResponse
    {
        $store->delete();

        return back()->with('status', 'Store deleted successfully.');
    }

    private function validateStore(Request $request, ?Store $store = null): array
    {
        return $request->validate([
            'user_id' => ['required', Rule::unique('stores', 'user_id')->ignore($store?->id), 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'logo_url' => ['nullable', 'url', 'max:2048'],
            'description' => ['nullable', 'string'],
            'maps_url' => ['nullable', 'url', 'max:2048'],
            'gallery_images' => ['nullable', 'string'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (
            Store::query()
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function resolveLogoUrl(Request $request, ?string $current = null): ?string
    {
        if ($request->hasFile('logo_file')) {
            $path = $request->file('logo_file')->store('stores/logos', 'public');

            return Storage::url($path);
        }

        if (is_string($request->input('logo_url')) && trim($request->input('logo_url')) !== '') {
            return trim((string) $request->input('logo_url'));
        }

        return $current;
    }

    /**
     * @param UploadedFile[] $galleryFiles
     */
    private function syncImages(Store $store, string $imagesText, array $galleryFiles = []): void
    {
        $typedImageUrls = collect(preg_split('/\r\n|\r|\n/', $imagesText) ?: [])
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values();

        $uploadedImageUrls = collect($galleryFiles)
            ->filter(fn ($file) => $file instanceof UploadedFile)
            ->map(function (UploadedFile $file): string {
                $path = $file->store('stores/gallery', 'public');

                return Storage::url($path);
            });

        $images = $uploadedImageUrls->concat($typedImageUrls)->values();

        $store->images()->delete();

        foreach ($images as $index => $imageUrl) {
            $store->images()->create([
                'image_url' => $imageUrl,
                'sort_order' => $index,
            ]);
        }
    }
}