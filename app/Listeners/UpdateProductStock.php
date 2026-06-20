<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Models\Inventory;
use App\Models\InventoryMovement;

class UpdateProductStock
{
    public function handle(OrderPlaced $event): void
    {
        $order = $event->order;

        foreach ($order->items as $item) {
            if ($item->product->track_inventory) {
                $inventory = Inventory::firstOrCreate(
                    ['product_id' => $item->product_id, 'variant_id' => $item->variant_id, 'vendor_id' => $item->vendor_id],
                    ['stock_qty' => 0, 'low_stock_threshold' => $item->product->low_stock_threshold ?? 5]
                );

                $beforeQty = $inventory->stock_qty;
                $inventory->decrement('stock_qty', $item->quantity);

                InventoryMovement::create([
                    'inventory_id' => $inventory->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'movement_type' => 'outgoing',
                    'quantity_change' => $item->quantity,
                    'quantity_before' => $beforeQty,
                    'quantity_after' => $inventory->stock_qty,
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'reason' => "Order #{$order->order_number}",
                ]);

                $item->product->decrement('stock_qty', $item->quantity);
                $item->product->increment('total_sales', $item->quantity);
            }
        }
    }
}
