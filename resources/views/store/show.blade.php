<x-store-layout :title="$product->name.' - '.config('app.name')" :header-title="$product->name" :header-subtitle="$product->category->name" :categories="$categories" :selected-category="$selectedCategory">
    @if (session('status'))
        <div class="admin-alert-success mb-4">{{ session('status') }}</div>
    @endif

    <div class="mb-4 flex flex-wrap items-center gap-4">
        <a href="{{ route('store.index') }}" class="text-sm text-indigo-600">&larr; {{ __('Back to store') }}</a>
        @if ($product->seller?->store)
            <a href="{{ route('store.stores.show', $product->seller->store->slug) }}" class="text-sm text-teal-700 font-semibold">{{ __('View Vendor Store') }}: {{ $product->seller->store->name }}</a>
        @endif
    </div>

    <div class="grid lg:grid-cols-2 gap-8">
        <div class="space-y-4">
            @if ($product->images->isEmpty())
                <div class="aspect-[4/3] bg-slate-100 rounded-lg flex items-center justify-center text-slate-400">No images</div>
            @else
                <div class="aspect-[4/3] bg-white rounded-lg overflow-hidden border border-slate-200">
                    <img src="{{ $product->images->first()->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                </div>
                <div class="grid grid-cols-4 gap-3">
                    @foreach ($product->images as $image)
                        <div class="aspect-square overflow-hidden rounded-lg border border-slate-200 bg-white">
                            <img src="{{ $image->image_url }}" alt="{{ $product->name }} image" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <p class="text-sm text-slate-500">{{ $product->category->name }}</p>
            <h2 class="text-3xl font-bold">{{ $product->name }}</h2>
            <p class="text-2xl font-semibold">${{ number_format((float) $product->final_price, 2) }}</p>
            @if ($product->has_discount)
                <p class="text-sm text-slate-500 line-through">${{ number_format((float) $product->price, 2) }}</p>
            @endif

            @if ($product->description)
                <p class="text-slate-600 leading-7">{{ $product->description }}</p>
            @endif

            <form method="POST" action="{{ route('store.cart.add', $product) }}" class="flex items-center gap-2">
                @csrf
                <input type="number" name="quantity" min="1" max="99" value="1" class="w-24 border-slate-300 rounded-md">
                <button class="store-btn-primary">{{ __('Add to Cart') }}</button>
            </form>

            <div class="bg-white border border-slate-200 rounded-lg p-4">
                <h3 class="font-semibold mb-3">{{ __('Available Variants') }}</h3>
                @if ($product->variants->isEmpty())
                    <p class="text-sm text-slate-500">{{ __('No variant records. Base product only.') }}</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-slate-500">
                                <tr>
                                    <th class="py-2">{{ __('Color') }}</th>
                                    <th class="py-2">{{ __('Size') }}</th>
                                    <th class="py-2">{{ __('Stock') }}</th>
                                    <th class="py-2">{{ __('Price') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($product->variants as $variant)
                                    <tr class="border-t border-slate-100">
                                        <td class="py-2">{{ $variant->color ?? 'N/A' }}</td>
                                        <td class="py-2">{{ $variant->size ?? 'N/A' }}</td>
                                        <td class="py-2">{{ $variant->stock }}</td>
                                        <td class="py-2">${{ number_format((float) ($variant->price_override ?? $product->final_price), 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-store-layout>