<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $store->name }}</h2>
            <a href="{{ route('admin.stores.edit', $store) }}" class="admin-btn-warning">{{ __('Edit Store') }}</a>
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="adminlte-card">
            <div class="adminlte-card-body">
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        @if ($store->logo_url)
                            <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="w-full max-w-56 rounded-lg border border-slate-200">
                        @endif
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <p><strong>{{ __('Seller') }}:</strong> {{ $store->owner?->name }} ({{ $store->owner?->email }})</p>
                        <p><strong>{{ __('Status') }}:</strong> {{ $store->is_active ? __('Active') : __('Inactive') }}</p>
                        @if ($store->description)
                            <p>{{ $store->description }}</p>
                        @endif
                        @if ($store->maps_url)
                            <a href="{{ $store->maps_url }}" target="_blank" class="admin-btn-primary">{{ __('Open on Google Maps') }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($store->images->isNotEmpty())
            <div class="adminlte-card">
                <div class="adminlte-card-header">{{ __('Store Gallery') }}</div>
                <div class="adminlte-card-body grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach ($store->images as $image)
                        <img src="{{ $image->image_url }}" alt="{{ $store->name }}" class="w-full h-32 object-cover rounded-md border border-slate-200">
                    @endforeach
                </div>
            </div>
        @endif

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('Category') }}</th>
                        <th>{{ __('Price') }}</th>
                        <th>{{ __('Images') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($store->products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category?->name }}</td>
                            <td>${{ number_format((float) $product->price, 2) }}</td>
                            <td>{{ $product->images->count() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-slate-500">{{ __('No products in this store.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>