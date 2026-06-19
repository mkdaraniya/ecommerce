<?php

namespace App\Listeners;

use App\Events\PaymentCompleted;
use App\Mail\PaymentSuccessMail;
use Illuminate\Support\Facades\Mail;

class SendPaymentReceipt
{
    public function handle(PaymentCompleted $event): void
    {
        Mail::to($event->order->user->email)
            ->send(new PaymentSuccessMail($event->payment, $event->order));
    }
}
