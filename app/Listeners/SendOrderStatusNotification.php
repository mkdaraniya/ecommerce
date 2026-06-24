<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Mail\OrderStatusMail;
use App\Notifications\OrderStatusNotification;
use Illuminate\Support\Facades\Mail;

class SendOrderStatusNotification
{
    public function handle(OrderStatusChanged $event): void
    {
        // Do not send email because this is demo
        // $order = $event->order;

        // Mail::to($order->user->email)
        //     ->send(new OrderStatusMail($order, $event->newStatus));

        // $order->user->notify(new OrderStatusNotification($order, $event->newStatus, $event->oldStatus));
    }
}
