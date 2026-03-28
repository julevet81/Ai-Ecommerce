<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\User;
use App\Notifications\NewOrderPlacedNotification;
use App\Notifications\OrderStatusChangedNotification;

class OrderObserver
{
    public function created(Order $order): void
    {
        $order->loadMissing(['customer', 'seller', 'items']);

        User::role('admin')->get()->each(function (User $admin) use ($order): void {
            $admin->notify(new NewOrderPlacedNotification($order));
        });

        if ($order->seller) {
            $order->seller->notify(new NewOrderPlacedNotification($order));

            return;
        }

        $sellerIds = $order->items
            ->pluck('attributes')
            ->filter()
            ->map(fn ($attributes) => $attributes['seller_id'] ?? null)
            ->filter()
            ->unique()
            ->values();

        User::query()->whereIn('id', $sellerIds)->get()->each(function (User $seller) use ($order): void {
            $seller->notify(new NewOrderPlacedNotification($order));
        });
    }

    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }

        $oldStatus = (string) $order->getOriginal('status');
        $newStatus = (string) $order->status;

        $order->loadMissing(['customer', 'seller']);

        if ($order->customer) {
            $order->customer->notify(new OrderStatusChangedNotification($order, $oldStatus, $newStatus));
        }

        if ($order->seller) {
            $order->seller->notify(new OrderStatusChangedNotification($order, $oldStatus, $newStatus));
        }
    }
}
