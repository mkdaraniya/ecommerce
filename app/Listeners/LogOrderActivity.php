<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Models\ActivityLog;

class LogOrderActivity
{
    public function handle(OrderStatusChanged $event): void
    {
        ActivityLog::create([
            'type' => 'order_status',
            'description' => "Order #{$event->order->order_number} status changed from {$event->oldStatus} to {$event->newStatus}",
            'data' => [
                'old_status' => $event->oldStatus,
                'new_status' => $event->newStatus,
                'order_id' => $event->order->id,
            ],
            'reference_type' => 'order',
            'reference_id' => $event->order->id,
            'user_id' => $event->order->user_id,
        ]);
    }
}
