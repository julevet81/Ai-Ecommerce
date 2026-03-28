<x-store-layout :title="config('app.name').' - '.__('Payment Success')" :header-title="__('Payment Successful')" :header-subtitle="$order->order_number" :categories="collect()" :selected-category="null">
    <div class="bg-white border border-emerald-200 rounded-xl p-6 space-y-4">
        <h2 class="text-2xl font-bold text-emerald-700">{{ __('Your payment was completed successfully.') }}</h2>
        <p class="text-slate-600">{{ __('Order') }}: {{ $order->order_number }}</p>
        <p class="text-slate-600">{{ __('Amount') }}: ${{ number_format((float) $order->total_amount, 2) }}</p>
        <a href="{{ route('store.orders.index') }}" class="store-btn-primary">{{ __('Go to My Orders') }}</a>
    </div>
</x-store-layout>
