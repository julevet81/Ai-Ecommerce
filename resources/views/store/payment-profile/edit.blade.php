<x-store-layout :title="config('app.name').' - '.__('Payment Information')" :header-title="__('Payment Information')" :header-subtitle="__('Complete your billing details before continuing to payment.')" :categories="collect()" :selected-category="null">
    <div class="max-w-3xl space-y-4">
        @if (session('status'))
            <div class="admin-alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="admin-alert-error">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl p-6">
            <form method="POST" action="{{ route('payment-profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="billing_full_name" :value="__('Full Name')" />
                        <x-text-input id="billing_full_name" name="billing_full_name" type="text" class="mt-1 block w-full" :value="old('billing_full_name', $user->billing_full_name ?? $user->name)" required />
                    </div>

                    <div>
                        <x-input-label for="billing_phone" :value="__('Phone Number')" />
                        <x-text-input id="billing_phone" name="billing_phone" type="text" class="mt-1 block w-full" :value="old('billing_phone', $user->billing_phone)" required />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="billing_address" :value="__('Billing Address')" />
                        <x-text-input id="billing_address" name="billing_address" type="text" class="mt-1 block w-full" :value="old('billing_address', $user->billing_address)" required />
                    </div>

                    <div>
                        <x-input-label for="billing_city" :value="__('City')" />
                        <x-text-input id="billing_city" name="billing_city" type="text" class="mt-1 block w-full" :value="old('billing_city', $user->billing_city)" required />
                    </div>

                    <div>
                        <x-input-label for="billing_postal_code" :value="__('Postal Code')" />
                        <x-text-input id="billing_postal_code" name="billing_postal_code" type="text" class="mt-1 block w-full" :value="old('billing_postal_code', $user->billing_postal_code)" />
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button class="store-btn-primary">{{ __('Save And Continue') }}</button>
                    <a href="{{ $redirectTo }}" class="store-btn-light">{{ __('Back') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-store-layout>
