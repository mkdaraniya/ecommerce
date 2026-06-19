<?php

namespace App\Observers;

use App\Models\Payment;
use App\Models\ActivityLog;

class PaymentObserver
{
    public function created(Payment $payment): void
    {
        ActivityLog::create([
            'type' => 'payment_created',
            'description' => "Payment of {$payment->amount} for order #{$payment->order->order_number}",
            'data' => ['amount' => $payment->amount, 'method' => $payment->payment_method_id],
            'reference_type' => 'payment',
            'reference_id' => $payment->id,
            'user_id' => $payment->order->user_id,
        ]);
    }

    public function updated(Payment $payment): void
    {
        if ($payment->isDirty('status')) {
            $oldStatus = $payment->getOriginal('status');
            ActivityLog::create([
                'type' => 'payment_status_changed',
                'description' => "Payment status changed from {$oldStatus} to {$payment->status}",
                'data' => ['old_status' => $oldStatus, 'new_status' => $payment->status],
                'reference_type' => 'payment',
                'reference_id' => $payment->id,
            ]);
        }
    }
}
