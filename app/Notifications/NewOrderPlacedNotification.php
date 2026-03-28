<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderPlacedNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Order: '.$this->order->order_number)
            ->greeting('Hello '.$notifiable->name)
            ->line('A new order has been placed.')
            ->line('Order Number: '.$this->order->order_number)
            ->line('Amount: $'.number_format((float) $this->order->total_amount, 2))
            ->line('Status: '.$this->order->status);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New order placed',
            'message' => 'New order '.$this->order->order_number.' has been placed.',
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'total_amount' => (string) $this->order->total_amount,
            'status' => $this->order->status,
        ];
    }
}