<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Product Images - {{ $product->name }}</h2>
    </x-slot>

    <div class="space-y-6">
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

        <div class="adminlte-card p-6">
            <h3 class="font-semibold mb-3">Add Image</h3>
            <form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" class="grid md:grid-cols-3 gap-3 items-end">
                @csrf
                <div class="md:col-span-2 space-y-3">
                    <div>
                        <x-input-label for="image_file" :value="__('Upload Image File')" />
                        <input id="image_file" name="image_file" type="file" accept="image/*" class="mt-1 block w-full text-sm border border-gray-300 rounded-md px-3 py-2 bg-white">
                    </div>
                    <div>
                        <x-input-label for="image_url" :value="__('Or Image URL')" />
                        <x-text-input id="image_url" name="image_url" type="url" class="mt-1 block w-full" placeholder="https://example.com/image.jpg" />
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_primary" value="1" class="rounded border-gray-300">
                        Set as primary
                    </label>
                    <button class="admin-btn-success">Add Image</button>
                </div>
            </form>
            <p class="text-xs text-gray-500 mt-3">Use file upload from your device, or provide a public image URL.</p>
        </div>

        <div class="admin-table-wrap">
            <div class="adminlte-card-header">Product Images</div>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Image URL</th>
                            <th>Primary</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($images as $image)
                            <tr>
                                <td><img src="{{ $image->image_url }}" alt="image" class="w-24 h-16 object-cover rounded"></td>
                                <td class="break-all">{{ $image->image_url }}</td>
                                <td>{{ $image->is_primary ? 'Yes' : 'No' }}</td>
                                <td class="space-y-2">
                                    <form method="POST" action="{{ route('admin.products.images.update', [$product, $image]) }}" enctype="multipart/form-data" class="space-y-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="file" name="image_file" accept="image/*" class="w-full border-gray-300 rounded-md text-xs">
                                        <input type="url" name="image_url" value="{{ $image->image_url }}" class="w-full border-gray-300 rounded-md text-xs" placeholder="https://example.com/image.jpg">
                                        <label class="inline-flex items-center gap-2 text-xs">
                                            <input type="checkbox" name="is_primary" value="1" class="rounded border-gray-300" @checked($image->is_primary)>
                                            Primary
                                        </label>
                                        <button class="admin-btn-primary !px-3 !py-1.5 !text-xs">Update</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" onsubmit="return confirm('Delete this image?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="admin-btn-danger !px-3 !py-1.5 !text-xs">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-slate-500 py-8">No images yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('admin.products.show', $product) }}" class="admin-btn-light">Back to Product</a>
    </div>
</x-admin-layout>