<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Stores') }}</h2>
            <a href="{{ route('admin.stores.create') }}" class="admin-btn-primary">{{ __('Add Store') }}</a>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if (session('status'))
            <div class="admin-alert-success">{{ session('status') }}</div>
        @endif

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('Logo') }}</th>
                        <th>{{ __('Store') }}</th>
                        <th>{{ __('Seller') }}</th>
                        <th>{{ __('Products') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stores as $store)
                        <tr>
                            <td>
                                @if ($store->logo_url)
                                    <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="w-12 h-12 object-cover rounded-md border border-slate-200">
                                @else
                                    <div class="w-12 h-12 rounded-md bg-slate-100 border border-slate-200"></div>
                                @endif
                            </td>
                            <td>
                                <div class="font-semibold">{{ $store->name }}</div>
                                <div class="text-xs text-slate-500">/{{ $store->slug }}</div>
                            </td>
                            <td>{{ $store->owner?->name }}</td>
                            <td>{{ $store->products()->count() }}</td>
                            <td>
                                <span class="px-2 py-1 rounded text-xs {{ $store->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $store->is_active ? __('Active') : __('Inactive') }}
                                </span>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.stores.show', $store) }}" class="admin-btn-light">{{ __('View') }}</a>
                                    <a href="{{ route('admin.stores.edit', $store) }}" class="admin-btn-warning">{{ __('Edit') }}</a>
                                    <form method="POST" action="{{ route('admin.stores.destroy', $store) }}" onsubmit="return confirm('{{ __('Delete this store?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-slate-500">{{ __('No stores found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $stores->links() }}</div>
    </div>
</x-admin-layout>