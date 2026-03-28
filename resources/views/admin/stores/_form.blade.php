@php
    $isEdit = isset($store);
@endphp

@if ($errors->any())
    <div class="admin-alert-error">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="adminlte-card">
    <div class="adminlte-card-header">{{ $isEdit ? __('Edit Store') : __('Add New Store') }}</div>
    <div class="adminlte-card-body space-y-5">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="user_id" :value="__('Seller')" />
                <select id="user_id" name="user_id" class="mt-1 block w-full border-gray-300 rounded-md" required>
                    <option value="">{{ __('Select seller') }}</option>
                    @foreach ($sellers as $seller)
                        <option value="{{ $seller->id }}" @selected((int) old('user_id', $store->user_id ?? 0) === $seller->id)>
                            {{ $seller->name }} ({{ $seller->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="name" :value="__('Store Name')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $store->name ?? '')" required />
            </div>

            <div>
                <x-input-label for="logo_file" :value="__('Store Logo (upload)')" />
                <input id="logo_file" name="logo_file" type="file" accept="image/*" class="mt-1 block w-full text-sm border border-gray-300 rounded-md px-3 py-2 bg-white">
            </div>

            <div>
                <x-input-label for="logo_url" :value="__('Store Logo URL (optional)')" />
                <x-text-input id="logo_url" name="logo_url" type="url" class="mt-1 block w-full" :value="old('logo_url', $store->logo_url ?? '')" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="description" :value="__('Description')" />
                <textarea id="description" name="description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('description', $store->description ?? '') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <x-input-label for="maps_url" :value="__('Google Maps Link')" />
                <x-text-input id="maps_url" name="maps_url" type="url" class="mt-1 block w-full" :value="old('maps_url', $store->maps_url ?? '')" placeholder="https://maps.google.com/..." />
            </div>

            <label class="inline-flex items-center gap-2 md:col-span-2">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked((bool) old('is_active', $store->is_active ?? true))>
                <span class="text-sm text-gray-700">{{ __('Active store') }}</span>
            </label>
        </div>

        <div class="space-y-3">
            <x-input-label for="gallery_files" :value="__('Store Gallery Images')" />
            <div>
                <input id="gallery_files" name="gallery_files[]" type="file" accept="image/*" multiple class="hidden">
                <label for="gallery_files" class="admin-btn-primary cursor-pointer inline-flex items-center">{{ __('Choose images from device') }}</label>
                <p class="text-xs text-gray-500 mt-2">{{ __('You can select multiple images at once.') }}</p>
            </div>

            <div>
                <x-input-label for="gallery_images" :value="__('Or add image URLs (one URL per line)')" />
                <textarea id="gallery_images" name="gallery_images" rows="4" class="mt-1 block w-full border-gray-300 rounded-md" placeholder="https://example.com/store-1.jpg&#10;https://example.com/store-2.jpg">{{ old('gallery_images', $galleryImagesText ?? '') }}</textarea>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="admin-btn-primary">{{ $isEdit ? __('Update Store') : __('Add Store') }}</button>
            <a href="{{ route('admin.stores.index') }}" class="admin-btn-light">{{ __('Back') }}</a>
        </div>
    </div>
</div>