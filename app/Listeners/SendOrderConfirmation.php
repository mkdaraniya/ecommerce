<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmation
{
    public function handle(OrderPlaced $event): void
    {
        // $order = $event->order;

        // Mail::to($order->user->email)
        //     ->send(new OrderConfirmationMail($order));

        // if ($order->vendor) {
        //     Mail::to($order->vendor->email)
        //         ->send(new OrderConfirmationMail($order));
        // }
    }
}
