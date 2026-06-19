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
                    ['quantity' => 0, 'low_stock_threshold' => $item->product->low_stock_threshold ?? 5]
                );

                $beforeQty = $inventory->quantity;
                $inventory->decrement('quantity', $item->quantity);
                $inventory->decrement('available_quantity', $item->quantity);

                InventoryMovement::create([
                    'inventory_id' => $inventory->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'type' => 'outgoing',
                    'quantity' => $item->quantity,
                    'before_quantity' => $beforeQty,
                    'after_quantity' => $inventory->quantity,
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'notes' => "Order #{$order->order_number}",
                ]);

                $item->product->decrement('stock_quantity', $item->quantity);
                $item->product->increment('total_sales', $item->quantity);
            }
        }
    }
}
