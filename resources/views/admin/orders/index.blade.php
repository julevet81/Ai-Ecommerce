<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Orders Management') }}</h2>
    </x-slot>

    <div class="space-y-4">
        @if (session('status'))
            <div class="admin-alert-success">{{ session('status') }}</div>
        @endif

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('Order #') }}</th>
                        <th>{{ __('Customer') }}</th>
                        <th>{{ __('Seller') }}</th>
                        <th>{{ __('Store') }}</th>
                        <th>{{ __('Items') }}</th>
                        <th>{{ __('Total') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Payment') }}</th>
                        <th>{{ __('Update') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="font-semibold">{{ $order->order_number }}</td>
                            <td>{{ $order->customer?->name }}</td>
                            <td>{{ $order->seller?->name }}</td>
                            <td>{{ $order->store?->name }}</td>
                            <td>{{ $order->items->sum('quantity') }}</td>
                            <td>${{ number_format((float) $order->total_amount, 2) }}</td>
                            <td>{{ $order->status }}</td>
                            <td>{{ $order->payment_status }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="border-gray-300 rounded-md text-sm">
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    <button class="admin-btn-primary">{{ __('Save') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-slate-500">{{ __('No orders found.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $orders->links() }}</div>
    </div>
</x-admin-layout>
