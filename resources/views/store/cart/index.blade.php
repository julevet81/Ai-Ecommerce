<x-store-layout :title="config('app.name').' - '.__('Cart')" :header-title="__('Shopping Cart')" :header-subtitle="__('Review your items before creating the order.')" :categories="collect()" :selected-category="null">
    @if (session('status'))
        <div class="admin-alert-success mb-4">{{ session('status') }}</div>
    @endif

    @auth
        @if (! auth()->user()->hasCompletePaymentProfile())
            <div class="admin-alert-error mb-4 flex flex-wrap items-center justify-between gap-3">
                <span>{{ __('Please complete your payment information before checkout.') }}</span>
                <a href="{{ route('payment-profile.edit') }}" class="store-btn-primary">{{ __('Complete Payment Information') }}</a>
            </div>
        @endif
    @endauth

    @if (config('services.chargily.mock'))
        <div class="admin-alert-success mb-4">{{ __('Mock payment mode is enabled. You can test payment locally without Chargily.') }}</div>
    @elseif (empty(config('services.chargily.secret_key')))
        <div class="admin-alert-error mb-4">{{ __('Chargily is not configured yet. Add CHARGILY_SECRET_KEY in your environment settings before using online payment.') }}</div>
    @endif

    @if (empty($items))
        <div class="bg-white border border-slate-200 rounded-xl p-6 text-slate-600">{{ __('Your cart is empty.') }}</div>
    @else
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="p-3">{{ __('Product') }}</th>
                        <th class="p-3">{{ __('Price') }}</th>
                        <th class="p-3">{{ __('Qty') }}</th>
                        <th class="p-3">{{ __('Total') }}</th>
                        <th class="p-3">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr class="border-t border-slate-100">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    @if ($item['product']->images->first())
                                        <img src="{{ $item['product']->images->first()->image_url }}" class="w-14 h-14 rounded-md object-cover" alt="{{ $item['product']->name }}">
                                    @endif
                                    <div>
                                        <p class="font-semibold">{{ $item['product']->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $item['product']->seller?->store?->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3">${{ number_format((float) $item['unit_price'], 2) }}</td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('store.cart.update', $item['product']) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" min="1" max="99" value="{{ $item['quantity'] }}" class="w-20 border-slate-300 rounded-md">
                                    <button class="store-btn-light">{{ __('Update') }}</button>
                                </form>
                            </td>
                            <td class="p-3 font-semibold">${{ number_format((float) $item['line_total'], 2) }}</td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('store.cart.remove', $item['product']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="admin-btn-danger">{{ __('Remove') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 bg-white border border-slate-200 rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <p class="text-lg font-bold">{{ __('Subtotal') }}: ${{ number_format((float) $subtotal, 2) }}</p>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('store.cart.clear') }}">
                    @csrf
                    <button class="admin-btn-light">{{ __('Clear Cart') }}</button>
                </form>
                @auth
                    <form method="POST" action="{{ route('store.orders.store') }}">
                        @csrf
                        <button class="store-btn-primary">{{ __('Create Order And Pay') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="store-btn-primary">{{ __('Login to Checkout') }}</a>
                @endauth
            </div>
        </div>
    @endif
</x-store-layout>
