<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SellerRequestStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(public string $status, public ?User $actedBy = null)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Seller request status updated',
            'message' => 'Your seller request is now: '.$this->status,
            'status' => $this->status,
            'acted_by' => $this->actedBy?->name,
        ];
    }
}