<?php

namespace App\Events;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockLow implements ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Product $product;
    public ?ProductVariant $variant;
    public int $currentStock;

    public function __construct(Product $product, ?ProductVariant $variant = null, int $currentStock = 0)
    {
        $this->product = $product;
        $this->variant = $variant;
        $this->currentStock = $currentStock;
    }
}
