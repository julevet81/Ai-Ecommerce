<x-store-layout :title="config('app.name').' - '.__('Mock Payment')" :header-title="__('Mock Payment Gateway')" :header-subtitle="$order->order_number" :categories="collect()" :selected-category="null">
    <div class="max-w-3xl space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-3">
            <p class="text-sm font-semibold text-amber-700">{{ __('Mock mode is active for local testing.') }}</p>
            <h2 class="text-2xl font-bold text-slate-900">{{ __('Test the payment flow without Chargily') }}</h2>
            <p class="text-slate-600">{{ __('Order') }}: {{ $order->order_number }}</p>
            <p class="text-slate-600">{{ __('Amount') }}: ${{ number_format((float) $order->total_amount, 2) }}</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-6">
            <h3 class="font-semibold mb-4">{{ __('Choose the payment result') }}</h3>
            <div class="flex flex-wrap gap-3">
                <form method="POST" action="{{ route('payments.mock.process', $order) }}">
                    @csrf
                    <input type="hidden" name="result" value="paid">
                    <button class="store-btn-primary">{{ __('Simulate Successful Payment') }}</button>
                </form>

                <form method="POST" action="{{ route('payments.mock.process', $order) }}">
                    @csrf
                    <input type="hidden" name="result" value="failed">
                    <button class="admin-btn-danger">{{ __('Simulate Failed Payment') }}</button>
                </form>
            </div>
        </div>
    </div>
</x-store-layout>
