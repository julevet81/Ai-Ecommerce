<x-store-layout :title="config('app.name').' - '.__('Store')" :header-title="__('Store Products')" :header-subtitle="__('Browse products with multiple images, colors, and sizes.')" :categories="$categories" :selected-category="$selectedCategory">
    @if (session('status'))
        <div class="admin-alert-success mb-4">{{ session('status') }}</div>
    @endif

    <form method="GET" action="{{ route('store.index') }}" class="store-filter-card">
        <div class="w-full md:w-80">
            <label for="category" class="text-sm font-medium text-slate-700">{{ __('Filter by category') }}</label>
            <select id="category" name="category" class="mt-1 block w-full border-slate-300 rounded-md">
                <option value="">{{ __('All categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($selectedCategory === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="store-btn-primary">{{ __('Apply') }}</button>
    </form>

    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse ($products as $product)
            @php
                $mainImage = $product->images->first();
                $colors = $product->variants->pluck('color')->filter()->unique()->values();
                $sizes = $product->variants->pluck('size')->filter()->unique()->values();
                $vendorStore = $product->seller?->store;
            @endphp
            <article class="store-product-card">
                <div class="aspect-[4/3] bg-slate-100">
                    @if ($mainImage)
                        <img src="{{ $mainImage->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">No image</div>
                    @endif
                </div>
                <div class="p-4 space-y-3">
                    <div>
                        <p class="text-xs text-slate-500">{{ $product->category->name }}</p>
                        <h2 class="font-semibold text-lg">{{ $product->name }}</h2>
                        @if ($vendorStore)
                            <a href="{{ route('store.stores.show', $vendorStore->slug) }}" class="text-xs text-teal-700 font-medium hover:underline">{{ __('Store') }}: {{ $vendorStore->name }}</a>
                        @endif
                    </div>
                    <p class="font-bold text-slate-900">${{ number_format((float) $product->final_price, 2) }}</p>

                    <div class="text-xs text-slate-600 space-y-1">
                        <p>Images: {{ $product->images->count() }}</p>
                        <p>Colors: {{ $colors->isNotEmpty() ? $colors->join(', ') : 'N/A' }}</p>
                        <p>Sizes: {{ $sizes->isNotEmpty() ? $sizes->join(', ') : 'N/A' }}</p>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('store.products.show', $product) }}" class="store-btn-light">{{ __('View Product') }}</a>
                        <form method="POST" action="{{ route('store.cart.add', $product) }}">
                            @csrf
                            <button class="store-btn-primary">{{ __('Add to Cart') }}</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <p class="text-slate-500">{{ __('No active products available yet.') }}</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
</x-store-layout>