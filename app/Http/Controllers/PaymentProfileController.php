<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('store.payment-profile.edit', [
            'user' => $request->user(),
            'redirectTo' => session('payment_profile_redirect', route('store.cart.index')),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'billing_full_name' => ['required', 'string', 'max:255'],
            'billing_phone' => ['required', 'string', 'max:50'],
            'billing_address' => ['required', 'string', 'max:255'],
            'billing_city' => ['required', 'string', 'max:255'],
            'billing_postal_code' => ['nullable', 'string', 'max:50'],
        ]);

        $request->user()->update($validated);

        $redirectTo = session()->pull('payment_profile_redirect', route('store.cart.index'));

        return redirect($redirectTo)->with('status', __('Payment information saved successfully.'));
    }
}
