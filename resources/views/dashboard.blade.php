<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="admin-alert-success">{{ session('status') }}</div>
            @endif

            @if (auth()->user()?->account_type === 'seller' && auth()->user()?->seller_status === 'pending')
                <div class="admin-alert-error !bg-amber-50 !border-amber-200 !text-amber-800">
                    {{ __('Your seller account is pending admin approval. You can use the site as a user until approval.') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}

                    @if (auth()->user()?->hasRole('admin'))
                        <div class="mt-4">
                            <a href="{{ route('admin.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Go to Admin Panel</a>
                        </div>
                    @endif

                    @if (auth()->user()?->hasAnyRole(['seller', 'admin']))
                        <div class="mt-2">
                            <a href="{{ route('seller.dashboard') }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Go to Seller Dashboard</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>