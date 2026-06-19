<?php

namespace App\Events;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentFailed implements ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Payment $payment;
    public Order $order;
    public ?string $error;

    public function __construct(Payment $payment, Order $order, ?string $error = null)
    {
        $this->payment = $payment;
        $this->order = $order;
        $this->error = $error;
    }
}
