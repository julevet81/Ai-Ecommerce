<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMerchantRegisteredNotification extends Notification
{
    use Queueable;

    public function __construct(public User $seller)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New merchant registered',
            'message' => $this->seller->name.' registered as merchant and awaits approval.',
            'seller_id' => $this->seller->id,
            'approve_url' => route('admin.users.approve-seller', $this->seller),
            'reject_url' => route('admin.users.reject-seller', $this->seller),
        ];
    }
}