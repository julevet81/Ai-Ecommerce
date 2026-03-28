<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order, public string $oldStatus, public string $newStatus)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Order Status Updated: '.$this->order->order_number)
            ->greeting('Hello '.$notifiable->name)
            ->line('The status of your order has changed.')
            ->line('Order Number: '.$this->order->order_number)
            ->line('From: '.$this->oldStatus)
            ->line('To: '.$this->newStatus);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Order status changed',
            'message' => 'Order '.$this->order->order_number.' changed from '.$this->oldStatus.' to '.$this->newStatus.'.',
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
        ];
    }
}