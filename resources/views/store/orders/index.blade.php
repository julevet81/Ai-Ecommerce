<x-store-layout :title="config('app.name').' - '.__('My Orders')" :header-title="__('My Orders')" :header-subtitle="__('Track your order statuses.')" :categories="collect()" :selected-category="null">
    @if (session('status'))
        <div class="admin-alert-success mb-4">{{ session('status') }}</div>
    @endif

    @auth
        @if (! auth()->user()->hasCompletePaymentProfile())
            <div class="admin-alert-error mb-4 flex flex-wrap items-center justify-between gap-3">
                <span>{{ __('Your payment information is incomplete. Complete it before retrying payment.') }}</span>
                <a href="{{ route('payment-profile.edit') }}" class="store-btn-primary">{{ __('Open Payment Information') }}</a>
            </div>
        @endif
    @endauth

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="p-3">{{ __('Order #') }}</th>
                    <th class="p-3">{{ __('Store') }}</th>
                    <th class="p-3">{{ __('Items') }}</th>
                    <th class="p-3">{{ __('Total') }}</th>
                    <th class="p-3">{{ __('Status') }}</th>
                    <th class="p-3">{{ __('Payment') }}</th>
                    <th class="p-3">{{ __('Date') }}</th>
                    <th class="p-3">{{ __('Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-t border-slate-100">
                        <td class="p-3 font-semibold">{{ $order->order_number }}</td>
                        <td class="p-3">{{ $order->store?->name ?? '-' }}</td>
                        <td class="p-3">{{ $order->items->sum('quantity') }}</td>
                        <td class="p-3">${{ number_format((float) $order->total_amount, 2) }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs
                            @if($order->status === 'processing') bg-amber-50 text-amber-700
                            @elseif($order->status === 'shipped') bg-sky-50 text-sky-700
                            @elseif($order->status === 'delivered') bg-emerald-50 text-emerald-700
                            @else bg-rose-50 text-rose-700 @endif">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs
                            @if($order->payment_status === 'paid') bg-emerald-50 text-emerald-700
                            @elseif($order->payment_status === 'failed') bg-rose-50 text-rose-700
                            @else bg-amber-50 text-amber-700 @endif">
                                {{ $order->payment_status }}
                            </span>
                        </td>
                        <td class="p-3">{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                        <td class="p-3">
                            @if ($order->payment_status !== 'paid')
                                <form method="POST" action="{{ route('store.payments.retry', $order) }}">
                                    @csrf
                                    <button class="store-btn-primary">{{ __('Pay Now') }}</button>
                                </form>
                            @else
                                <span class="text-emerald-700 font-semibold">{{ __('Paid') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-6 text-center text-slate-500">{{ __('No orders yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $orders->links() }}</div>
</x-store-layout>
