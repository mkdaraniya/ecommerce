<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Models\VendorPayout;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CreateVendorPayout
{
    public function handle(OrderStatusChanged $event): void
    {
        if (!in_array($event->newStatus, ['delivered', 'completed'])) {
            return;
        }

        $order = $event->order;
        $earningsByVendor = [];

        foreach ($order->items as $item) {
            if (!$item->vendor_id) continue;
            $vendorId = $item->vendor_id;
            if (!isset($earningsByVendor[$vendorId])) {
                $earningsByVendor[$vendorId] = 0;
            }
            $earningsByVendor[$vendorId] += $item->total ?? ($item->price * $item->quantity);
        }

        foreach ($earningsByVendor as $vendorId => $amount) {
            $pendingAmount = VendorPayout::where('vendor_id', $vendorId)
                ->where('status', 'pending')
                ->sum('amount');

            $existing = VendorPayout::where('vendor_id', $vendorId)
                ->where('status', 'pending')
                ->where('notes', 'Auto: Order #' . $order->order_number)
                ->first();

            if ($existing) continue;

            VendorPayout::create([
                'vendor_id' => $vendorId,
                'amount' => $amount,
                'fee' => 0,
                'total' => $amount,
                'status' => 'pending',
                'notes' => 'Auto: Order #' . $order->order_number,
            ]);
        }
    }
}
