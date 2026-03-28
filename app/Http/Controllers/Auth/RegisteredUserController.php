<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NewMerchantRegisteredNotification;
use App\Notifications\SellerApprovalRequestNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'account_type' => ['nullable', 'in:user,seller'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $accountType = $validated['account_type'] ?? 'user';
        $isSellerRequest = $accountType === 'seller';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'account_type' => $accountType,
            'seller_status' => $isSellerRequest ? 'pending' : 'not_requested',
            'seller_requested_at' => $isSellerRequest ? now() : null,
        ]);

        Role::query()->firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        Role::query()->firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);

        $user->assignRole('user');

        if ($isSellerRequest) {
            User::role('admin')->get()->each(function (User $admin) use ($user): void {
                $admin->notify(new SellerApprovalRequestNotification($user));
                $admin->notify(new NewMerchantRegisteredNotification($user));
            });
        }

        event(new Registered($user));

        Auth::login($user);

        if ($isSellerRequest) {
            return redirect(route('dashboard', absolute: false))
                ->with('status', __('Your seller request has been sent and is waiting for admin approval.'));
        }

        return redirect(route('dashboard', absolute: false));
    }
}