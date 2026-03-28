<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\SellerRequestStatusChangedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->with('roles')->latest()->paginate(20),
            'pendingSellersCount' => User::query()->where('seller_status', 'pending')->count(),
        ]);
    }

    public function approveSeller(Request $request, User $user): RedirectResponse
    {
        if ($user->seller_status !== 'pending' && $user->seller_status !== 'rejected') {
            return back()->with('status', __('This account is already handled.'));
        }

        Role::query()->firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);

        $user->update([
            'account_type' => 'seller',
            'seller_status' => 'approved',
            'seller_approved_at' => now(),
            'seller_approved_by' => $request->user()->id,
        ]);

        if (! $user->hasRole('seller')) {
            $user->assignRole('seller');
        }

        $user->notify(new SellerRequestStatusChangedNotification('approved', $request->user()));

        return back()->with('status', __('Seller request approved successfully.'));
    }

    public function rejectSeller(Request $request, User $user): RedirectResponse
    {
        $user->update([
            'account_type' => 'seller',
            'seller_status' => 'rejected',
            'seller_approved_at' => null,
            'seller_approved_by' => $request->user()->id,
        ]);

        if ($user->hasRole('seller')) {
            $user->removeRole('seller');
        }

        $user->notify(new SellerRequestStatusChangedNotification('rejected', $request->user()));

        return back()->with('status', __('Seller request rejected.'));
    }
}