<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Product Types - {{ $product->name }}</h2>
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
            <h3 class="font-semibold mb-3">Add Type (Variant)</h3>
            <form method="POST" action="{{ route('admin.products.variants.store', $product) }}" class="grid md:grid-cols-5 gap-3 items-end">
                @csrf
                <div>
                    <x-input-label for="color" :value="__('Color')" />
                    <x-text-input id="color" name="color" type="text" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="size" :value="__('Size')" />
                    <x-text-input id="size" name="size" type="text" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="stock" :value="__('Stock')" />
                    <x-text-input id="stock" name="stock" type="number" class="mt-1 block w-full" value="0" min="0" required />
                </div>
                <div>
                    <x-input-label for="price_override" :value="__('Price Override')" />
                    <x-text-input id="price_override" name="price_override" type="number" step="0.01" class="mt-1 block w-full" />
                </div>
                <div>
                    <button class="admin-btn-success">Add Type</button>
                </div>
            </form>
        </div>

        <div class="admin-table-wrap">
            <div class="adminlte-card-header">Product Types</div>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Color</th>
                            <th>Size</th>
                            <th>Stock</th>
                            <th>Price Override</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($variants as $variant)
                            <tr>
                                <td>{{ $variant->color ?: 'N/A' }}</td>
                                <td>{{ $variant->size ?: 'N/A' }}</td>
                                <td>{{ $variant->stock }}</td>
                                <td>{{ $variant->price_override !== null ? '$'.number_format((float) $variant->price_override, 2) : 'N/A' }}</td>
                                <td class="space-y-2">
                                    <form method="POST" action="{{ route('admin.products.variants.update', [$product, $variant]) }}" class="grid md:grid-cols-5 gap-2 items-center">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="color" value="{{ $variant->color }}" class="border-gray-300 rounded-md text-xs" placeholder="Color">
                                        <input type="text" name="size" value="{{ $variant->size }}" class="border-gray-300 rounded-md text-xs" placeholder="Size">
                                        <input type="number" name="stock" value="{{ $variant->stock }}" min="0" class="border-gray-300 rounded-md text-xs" required>
                                        <input type="number" name="price_override" step="0.01" value="{{ $variant->price_override }}" class="border-gray-300 rounded-md text-xs" placeholder="Price">
                                        <button class="admin-btn-primary !px-3 !py-1.5 !text-xs">Update</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}" onsubmit="return confirm('Delete this type?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="admin-btn-danger !px-3 !py-1.5 !text-xs">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-slate-500 py-8">No types yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('admin.products.show', $product) }}" class="admin-btn-light">Back to Product</a>
    </div>
</x-admin-layout>
