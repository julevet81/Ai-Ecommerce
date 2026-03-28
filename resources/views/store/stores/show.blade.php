<x-store-layout :title="$store->name.' - '.config('app.name')" :header-title="$store->name" :header-subtitle="$store->owner?->name" :categories="$categories" :selected-category="$selectedCategory">
    <div class="grid lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            @if ($store->logo_url)
                <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="w-full h-72 object-cover">
            @else
                <div class="w-full h-72 bg-slate-100 flex items-center justify-center text-slate-400">No logo</div>
            @endif
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-3">
            <h2 class="text-2xl font-bold">{{ $store->name }}</h2>
            @if ($store->description)
                <p class="text-slate-600 leading-7">{{ $store->description }}</p>
            @endif

            @if ($store->maps_url)
                <a href="{{ $store->maps_url }}" target="_blank" class="store-btn-primary">{{ __('Open Location on Google Maps') }}</a>
            @endif

            <p class="text-sm text-slate-500">{{ __('Products') }}: {{ $store->products->count() }}</p>
        </div>
    </div>

    @if ($store->images->isNotEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-4 mb-6">
            <h3 class="font-semibold mb-3">{{ __('Store Gallery') }}</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach ($store->images as $image)
                    <img src="{{ $image->image_url }}" alt="{{ $store->name }}" class="w-full h-32 object-cover rounded-md border border-slate-200">
                @endforeach
            </div>
        </div>
    @endif

    <h3 class="text-xl font-bold mb-4">{{ __('Store Products') }}</h3>
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse ($store->products as $product)
            <article class="store-product-card">
                <div class="aspect-[4/3] bg-slate-100">
                    @if ($product->images->first())
                        <img src="{{ $product->images->first()->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">No image</div>
                    @endif
                </div>
                <div class="p-4 space-y-2">
                    <h4 class="font-semibold">{{ $product->name }}</h4>
                    <p class="text-sm text-slate-500">{{ $product->category?->name }}</p>
                    <p class="font-bold">${{ number_format((float) $product->price, 2) }}</p>
                    <a href="{{ route('store.products.show', $product) }}" class="store-btn-primary">{{ __('View Product') }}</a>
                </div>
            </article>
        @empty
            <p class="text-slate-500">{{ __('No products in this store yet.') }}</p>
        @endforelse
    </div>
</x-store-layout>