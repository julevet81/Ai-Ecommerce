<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('My Store') }}</h2>
            @if ($store)
                <a href="{{ route('store.stores.show', $store->slug) }}" class="admin-btn-primary">{{ __('View Public Page') }}</a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="admin-alert-success">{{ session('status') }}</div>
            @endif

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
                <div class="adminlte-card-body">
                    <form method="POST" action="{{ route('seller.store.update') }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="name" :value="__('Store Name')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $store->name ?? '')" required />
                            </div>

                            <div>
                                <x-input-label for="logo_file" :value="__('Store Logo (upload)')" />
                                <input id="logo_file" name="logo_file" type="file" accept="image/*" class="mt-1 block w-full text-sm border border-gray-300 rounded-md px-3 py-2 bg-white">
                            </div>

                            <div class="md:col-span-2">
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

                            <div class="md:col-span-2 space-y-3">
                                <x-input-label for="gallery_files" :value="__('Store Gallery Images')" />
                                <div>
                                    <input id="gallery_files" name="gallery_files[]" type="file" accept="image/*" multiple class="hidden">
                                    <label for="gallery_files" class="admin-btn-primary cursor-pointer inline-flex items-center">{{ __('Choose images from device') }}</label>
                                </div>
                                <div>
                                    <x-input-label for="gallery_images" :value="__('Or add image URLs (one URL per line)')" />
                                    <textarea id="gallery_images" name="gallery_images" rows="4" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('gallery_images', $galleryImagesText) }}</textarea>
                                </div>
                            </div>

                            <label class="inline-flex items-center gap-2 md:col-span-2">
                                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked((bool) old('is_active', $store->is_active ?? true))>
                                <span class="text-sm text-gray-700">{{ __('Active store') }}</span>
                            </label>
                        </div>

                        <button type="submit" class="admin-btn-primary">{{ __('Save Store') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>