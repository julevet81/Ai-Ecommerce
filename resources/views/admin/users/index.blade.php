<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Users & Seller Requests') }}</h2>
    </x-slot>

    <div class="space-y-4">
        @if (session('status'))
            <div class="admin-alert-success">{{ session('status') }}</div>
        @endif

        <div class="adminlte-card">
            <div class="adminlte-card-body">
                <p class="text-sm text-slate-600">
                    {{ __('Pending seller requests') }}:
                    <span class="font-bold text-amber-600">{{ $pendingSellersCount }}</span>
                </p>
            </div>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Account Type') }}</th>
                        <th>{{ __('Seller Status') }}</th>
                        <th>{{ __('Roles') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->account_type }}</td>
                            <td>
                                <span class="px-2 py-1 rounded text-xs
                                    @if($user->seller_status === 'approved') bg-emerald-50 text-emerald-700
                                    @elseif($user->seller_status === 'pending') bg-amber-50 text-amber-700
                                    @elseif($user->seller_status === 'rejected') bg-rose-50 text-rose-700
                                    @else bg-slate-100 text-slate-700 @endif">
                                    {{ $user->seller_status }}
                                </span>
                            </td>
                            <td>{{ $user->roles->pluck('name')->join(', ') ?: '-' }}</td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    @if ($user->seller_status !== 'approved' && !$user->hasRole('admin'))
                                        <form method="POST" action="{{ route('admin.users.approve-seller', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="admin-btn-success">{{ __('Approve Seller') }}</button>
                                        </form>
                                    @endif

                                    @if ($user->seller_status === 'pending' && !$user->hasRole('admin'))
                                        <form method="POST" action="{{ route('admin.users.reject-seller', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="admin-btn-danger">{{ __('Reject') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-slate-500">{{ __('No users found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $users->links() }}</div>
    </div>
</x-admin-layout>