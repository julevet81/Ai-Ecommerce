<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Product Details') }}: {{ $product->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="grid md:grid-cols-2 gap-4 text-sm">
                    <p><span class="font-semibold">Name:</span> {{ $product->name }}</p>
                    <p><span class="font-semibold">SKU:</span> {{ $product->sku }}</p>
                    <p><span class="font-semibold">Category:</span> {{ $product->category->name }}</p>
                    <p><span class="font-semibold">Seller:</span> {{ $product->seller?->name ?? 'N/A' }}</p>
                    <p><span class="font-semibold">Base Price:</span> ${{ number_format((float) $product->price, 2) }}</p>
                    <p><span class="font-semibold">Final Price:</span> ${{ number_format((float) $product->final_price, 2) }}</p>
                    <p>
                        <span class="font-semibold">Discount:</span>
                        @if ($product->has_discount)
                            @if ($product->discount_type === 'percentage')
                                {{ rtrim(rtrim(number_format((float) $product->discount_value, 2), '0'), '.') }}%
                            @else
                                ${{ number_format((float) $product->discount_value, 2) }}
                            @endif
                        @else
                            None
                        @endif
                    </p>
                    <p><span class="font-semibold">Stock:</span> {{ $product->total_stock }}</p>
                    <p><span class="font-semibold">Status:</span> {{ $product->is_active ? 'Active' : 'Inactive' }}</p>
                </div>
                <p class="mt-3 text-sm"><span class="font-semibold">Description:</span> {{ $product->description ?: 'N/A' }}</p>

                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="px-3 py-2 bg-indigo-600 text-white rounded-md text-xs">Edit Product</a>
                    <a href="{{ route('admin.products.images.index', $product) }}" class="px-3 py-2 bg-emerald-600 text-white rounded-md text-xs">Manage Images</a>
                    <a href="{{ route('admin.products.variants.index', $product) }}" class="px-3 py-2 bg-amber-600 text-white rounded-md text-xs">Manage Types</a>
                    <a href="{{ route('admin.products.index') }}" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-md text-xs">Back</a>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                    <div class="px-4 py-3 border-b font-semibold">Images Table</div>
                    <table class="w-full text-sm text-left text-gray-700">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Preview</th>
                                <th class="px-4 py-3">Primary</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($product->images as $image)
                                <tr class="border-t">
                                    <td class="px-4 py-3"><img src="{{ $image->image_url }}" class="w-20 h-16 object-cover rounded" alt="{{ $product->name }}"></td>
                                    <td class="px-4 py-3">{{ $image->is_primary ? 'Yes' : 'No' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="px-4 py-6 text-center text-gray-500">No images.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                    <div class="px-4 py-3 border-b font-semibold">Types Table (Color/Size)</div>
                    <table class="w-full text-sm text-left text-gray-700">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Color</th>
                                <th class="px-4 py-3">Size</th>
                                <th class="px-4 py-3">Stock</th>
                                <th class="px-4 py-3">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($product->variants as $variant)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $variant->color ?: 'N/A' }}</td>
                                    <td class="px-4 py-3">{{ $variant->size ?: 'N/A' }}</td>
                                    <td class="px-4 py-3">{{ $variant->stock }}</td>
                                    <td class="px-4 py-3">${{ number_format((float) ($variant->price_override ?? $product->final_price), 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No types.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>