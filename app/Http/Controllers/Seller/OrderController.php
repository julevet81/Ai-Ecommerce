<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('seller.orders.index', [
            'orders' => Order::query()
                ->with(['customer', 'store', 'items'])
                ->where('seller_id', $request->user()->id)
                ->latest()
                ->paginate(15),
            'statuses' => Order::statuses(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        abort_unless((int) $order->seller_id === (int) $request->user()->id || $request->user()->hasRole('admin'), 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::statuses())],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('status', __('Order status updated successfully.'));
    }
}