<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function edit(Request $request): View
    {
        $store = Store::query()->with('images')->firstWhere('user_id', $request->user()->id);

        return view('seller.store.edit', [
            'store' => $store,
            'galleryImagesText' => $store?->images?->pluck('image_url')->implode(PHP_EOL) ?? '',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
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

        $store = Store::query()->firstWhere('user_id', $request->user()->id);

        if (! $store) {
            $store = new Store();
            $store->user_id = $request->user()->id;
            $store->slug = $this->generateSlug($validated['name']);
        }

        if ($request->hasFile('logo_file')) {
            $path = $request->file('logo_file')->store('stores/logos', 'public');
            $store->logo_url = Storage::url($path);
        } elseif (! empty($validated['logo_url'])) {
            $store->logo_url = $validated['logo_url'];
        }

        $store->name = $validated['name'];
        $store->description = $validated['description'] ?? null;
        $store->maps_url = $validated['maps_url'] ?? null;
        $store->is_active = (bool) ($validated['is_active'] ?? true);

        if (! $store->exists || $store->isDirty('name')) {
            $store->slug = $this->generateSlug($validated['name'], $store->id ?: null);
        }

        $store->save();

        $typedImageUrls = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['gallery_images'] ?? '')) ?: [])
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values();

        $uploadedImageUrls = collect($request->file('gallery_files', []))
            ->filter(fn ($file) => $file instanceof UploadedFile)
            ->map(function (UploadedFile $file): string {
                $path = $file->store('stores/gallery', 'public');

                return Storage::url($path);
            });

        $images = $uploadedImageUrls->concat($typedImageUrls)->values();

        $store->images()->delete();

        foreach ($images as $index => $url) {
            $store->images()->create([
                'image_url' => $url,
                'sort_order' => $index,
            ]);
        }

        return back()->with('status', 'Store saved successfully.');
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
}