<x-store-layout :title="config('app.name').' - '.__('Stores')" :header-title="__('Vendor Stores')" :header-subtitle="__('Browse stores and discover their products.')" :categories="collect()" :selected-category="null">
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse ($stores as $store)
            <article class="store-product-card">
                <div class="aspect-[4/3] bg-slate-100">
                    @if ($store->logo_url)
                        <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">No logo</div>
                    @endif
                </div>
                <div class="p-4 space-y-3">
                    <h2 class="font-semibold text-lg">{{ $store->name }}</h2>
                    <p class="text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($store->description ?? __('No description yet.'), 90) }}</p>
                    <p class="text-xs text-slate-500">{{ __('Seller') }}: {{ $store->owner?->name }}</p>
                    <a href="{{ route('store.stores.show', $store->slug) }}" class="store-btn-primary">{{ __('View Store') }}</a>
                </div>
            </article>
        @empty
            <p class="text-slate-500">{{ __('No active stores yet.') }}</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $stores->links() }}</div>
</x-store-layout>