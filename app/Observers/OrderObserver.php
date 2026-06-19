<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\ActivityLog;

class OrderObserver
{
    public function creating(Order $order): void
    {
        if (empty($order->order_number)) {
            $order->order_number = 'ORD-' . strtoupper(Str::random(10));
        }
    }

    public function created(Order $order): void
    {
        OrderStatus::create([
            'order_id' => $order->id,
            'status' => $order->status ?? 'pending',
            'previous_status' => null,
            'notes' => 'Order placed',
            'created_by' => $order->user_id,
        ]);

        ActivityLog::create([
            'type' => 'order_created',
            'description' => "Order #{$order->order_number} was placed",
            'data' => ['total' => $order->total, 'status' => $order->status],
            'reference_type' => 'order',
            'reference_id' => $order->id,
            'user_id' => $order->user_id,
        ]);
    }

    public function updated(Order $order): void
    {
        if ($order->isDirty('status')) {
            OrderStatus::create([
                'order_id' => $order->id,
                'status' => $order->status,
                'previous_status' => $order->getOriginal('status'),
                'created_by' => auth()->id(),
            ]);
        }
    }
}
