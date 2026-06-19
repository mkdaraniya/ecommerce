<?php

namespace App\Listeners;

use App\Events\PaymentFailed;
use App\Mail\PaymentFailedMail;
use Illuminate\Support\Facades\Mail;

class SendPaymentFailedNotification
{
    public function handle(PaymentFailed $event): void
    {
        Mail::to($event->order->user->email)
            ->send(new PaymentFailedMail($event->payment, $event->order, $event->error));
    }
}
