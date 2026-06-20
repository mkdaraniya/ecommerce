<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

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
            'new_status' => $order->status ?? 'pending',
            'old_status' => null,
            'reason' => 'Order placed',
            'changed_by' => $order->user_id,
            'created_at' => now(),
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
                'new_status' => $order->status,
                'old_status' => $order->getOriginal('status'),
                'changed_by' => auth()->id(),
                'created_at' => now(),
            ]);
        }
    }
}
