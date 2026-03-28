<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Notifications') }}</h2>
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button class="admin-btn-light">{{ __('Mark all as read') }}</button>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>{{ __('Type') }}</th>
                            <th>{{ __('Message') }}</th>
                            <th>{{ __('Time') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($notifications as $notification)
                            @php
                                $data = $notification->data;
                            @endphp
                            <tr class="{{ is_null($notification->read_at) ? 'bg-amber-50/30' : '' }}">
                                <td>{{ $data['title'] ?? class_basename($notification->type) }}</td>
                                <td>{{ $data['message'] ?? '-' }}</td>
                                <td>{{ $notification->created_at?->diffForHumans() }}</td>
                                <td>
                                    <div class="flex flex-wrap gap-2">
                                        @if (isset($data['approve_url']) && isset($data['seller_id']) && auth()->user()->hasRole('admin'))
                                            <form method="POST" action="{{ $data['approve_url'] }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="admin-btn-success">{{ __('Approve Seller') }}</button>
                                            </form>
                                        @endif

                                        @if (isset($data['reject_url']) && isset($data['seller_id']) && auth()->user()->hasRole('admin'))
                                            <form method="POST" action="{{ $data['reject_url'] }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="admin-btn-danger">{{ __('Reject') }}</button>
                                            </form>
                                        @endif

                                        @if (is_null($notification->read_at))
                                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                                @csrf
                                                <button class="admin-btn-light">{{ __('Mark as read') }}</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-slate-500">{{ __('No notifications found.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $notifications->links() }}</div>
        </div>
    </div>
</x-app-layout>