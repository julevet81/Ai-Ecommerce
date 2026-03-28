@php
    $isEdit = isset($product);
@endphp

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
    <div class="adminlte-card-header">{{ $isEdit ? 'Edit Product Information' : 'Add New Product' }}</div>
    <div class="adminlte-card-body space-y-5">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name" :value="__('Product Name')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $product->name ?? '')" required />
            </div>
            <div>
                <x-input-label for="sku" :value="__('SKU')" />
                <x-text-input id="sku" name="sku" type="text" class="mt-1 block w-full" :value="old('sku', $product->sku ?? '')" required />
            </div>
            <div>
                <x-input-label for="category_id" :value="__('Category')" />
                <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                    <option value="">Select category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id ?? 0) === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="seller_id" :value="__('Seller')" />
                <select id="seller_id" name="seller_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" @disabled(auth()->user()->hasRole('seller'))>
                    <option value="">Select seller</option>
                    @foreach ($sellers as $seller)
                        <option value="{{ $seller->id }}" @selected((int) old('seller_id', $product->seller_id ?? 0) === $seller->id || (auth()->user()->hasRole('seller') && auth()->id() === $seller->id))>{{ $seller->name }} ({{ $seller->email }})</option>
                    @endforeach
                </select>
                @if (auth()->user()->hasRole('seller'))
                    <input type="hidden" name="seller_id" value="{{ auth()->id() }}">
                    <p class="text-xs text-gray-500 mt-1">Seller is fixed to your account.</p>
                @endif
            </div>
            <div>
                <x-input-label for="price" :value="__('Base Price')" />
                <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('price', $product->price ?? '')" required />
            </div>
            <div>
                <x-input-label for="stock_quantity" :value="__('Stock Quantity')" />
                <x-text-input id="stock_quantity" name="stock_quantity" type="number" min="0" class="mt-1 block w-full" :value="old('stock_quantity', $product->stock_quantity ?? 0)" required />
            </div>
            <div>
                <x-input-label for="discount_type" :value="__('Discount Type')" />
                <select id="discount_type" name="discount_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">No discount</option>
                    <option value="percentage" @selected(old('discount_type', $product->discount_type ?? '') === 'percentage')>Percentage %</option>
                    <option value="fixed" @selected(old('discount_type', $product->discount_type ?? '') === 'fixed')>Fixed amount</option>
                </select>
            </div>
            <div>
                <x-input-label for="discount_value" :value="__('Discount Value')" />
                <x-text-input id="discount_value" name="discount_value" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('discount_value', $product->discount_value ?? '')" />
                <p class="text-xs text-gray-500 mt-1">Use percentage value (0-100) or fixed amount based on discount type.</p>
            </div>
            <div class="md:col-span-2">
                <x-input-label for="description" :value="__('Description')" />
                <textarea id="description" name="description" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $product->description ?? '') }}</textarea>
            </div>
            <label class="inline-flex items-center gap-2 md:col-span-2">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked((bool) old('is_active', $product->is_active ?? true))>
                <span class="text-sm text-gray-700">Active product</span>
            </label>
        </div>

        <div class="space-y-3">
            <x-input-label for="images_files" :value="__('Product Images')" />
            <div>
                <input id="images_files" name="images_files[]" type="file" accept="image/*" multiple class="hidden">
                <label for="images_files" class="admin-btn-primary cursor-pointer inline-flex items-center">
                    Choose images from device
                </label>
                <p class="text-xs text-gray-500 mt-2">You can select multiple images at once. The first image will be the primary image.</p>
            </div>

            <div>
                <x-input-label for="images" :value="__('Or add image URLs (one URL per line)')" />
                <textarea id="images" name="images" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="https://example.com/image-1.jpg&#10;https://example.com/image-2.jpg">{{ old('images', $imagesText ?? '') }}</textarea>
            </div>
        </div>

        <div>
            <x-input-label for="variants" :value="__('Variants (one line per variant: color|size|stock|price_override)')" />
            <textarea id="variants" name="variants" rows="5" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Red|M|10|120.00&#10;Blue|L|5|">{{ old('variants', $variantsText ?? '') }}</textarea>
            <p class="text-xs text-gray-500 mt-1">Define colors/sizes/stock and optional price override for each variant.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="admin-btn-primary">{{ $isEdit ? __('Update Product') : __('Add Product') }}</button>
            <a href="{{ route('admin.products.index') }}" class="admin-btn-light">Back</a>
        </div>
    </div>
</div>