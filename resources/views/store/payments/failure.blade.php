<x-store-layout :title="config('app.name').' - '.__('Payment Failed')" :header-title="__('Payment Failed')" :header-subtitle="$order->order_number" :categories="collect()" :selected-category="null">
    <div class="bg-white border border-rose-200 rounded-xl p-6 space-y-4">
        <h2 class="text-2xl font-bold text-rose-700">{{ __('The payment was not completed.') }}</h2>
        <p class="text-slate-600">{{ __('Order') }}: {{ $order->order_number }}</p>
        <div class="flex flex-wrap gap-3">
            <form method="POST" action="{{ route('store.payments.retry', $order) }}">
                @csrf
                <button class="store-btn-primary">{{ __('Retry Payment') }}</button>
            </form>
            <a href="{{ route('store.orders.index') }}" class="store-btn-light">{{ __('Back to My Orders') }}</a>
        </div>
    </div>
</x-store-layout>
