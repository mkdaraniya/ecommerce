<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function addStock(Product $product, int $quantity, string $reason = null, array $reference = []): InventoryMovement
    {
        return DB::transaction(function () use ($product, $quantity, $reason, $reference) {
            $product->increment('stock_qty', $quantity);

            return InventoryMovement::create([
                'product_id' => $product->id,
                'type' => 'addition',
                'quantity' => $quantity,
                'stock_before' => $product->stock_qty - $quantity,
                'stock_after' => $product->stock_qty,
                'reason' => $reason ?? 'Manual addition',
                'reference_type' => $reference['type'] ?? null,
                'reference_id' => $reference['id'] ?? null,
                'created_by' => auth()->id(),
            ]);
        });
    }

    public function removeStock(Product $product, int $quantity, string $reason = null, array $reference = []): InventoryMovement
    {
        return DB::transaction(function () use ($product, $quantity, $reason, $reference) {
            if ($product->is_stock_tracked && $product->stock_qty < $quantity) {
                throw new \RuntimeException("Insufficient stock for {$product->name}. Available: {$product->stock_qty}, Requested: {$quantity}");
            }

            $product->decrement('stock_qty', $quantity);

            return InventoryMovement::create([
                'product_id' => $product->id,
                'type' => 'subtraction',
                'quantity' => $quantity,
                'stock_before' => $product->stock_qty + $quantity,
                'stock_after' => $product->stock_qty,
                'reason' => $reason ?? 'Manual subtraction',
                'reference_type' => $reference['type'] ?? null,
                'reference_id' => $reference['id'] ?? null,
                'created_by' => auth()->id(),
            ]);
        });
    }

    public function correctStock(Product $product, int $newQuantity, string $reason = null): InventoryMovement
    {
        return DB::transaction(function () use ($product, $newQuantity, $reason) {
            $oldQuantity = $product->stock_qty;
            $product->update(['stock_qty' => $newQuantity]);

            return InventoryMovement::create([
                'product_id' => $product->id,
                'type' => 'correction',
                'quantity' => $newQuantity - $oldQuantity,
                'stock_before' => $oldQuantity,
                'stock_after' => $newQuantity,
                'reason' => $reason ?? 'Stock correction',
                'created_by' => auth()->id(),
            ]);
        });
    }

    public function getMovements(Product $product, int $limit = 20): \Illuminate\Pagination\LengthAwarePaginator
    {
        return InventoryMovement::where('product_id', $product->id)
            ->with('createdBy')
            ->latest()
            ->paginate($limit);
    }

    public function getLowStockProducts(int $threshold = null): \Illuminate\Database\Eloquent\Collection
    {
        return Product::where('is_stock_tracked', true)
            ->whereColumn('stock_qty', '<=', 'low_stock_threshold')
            ->orWhere(function ($q) use ($threshold) {
                if ($threshold) {
                    $q->where('is_stock_tracked', true)
                      ->where('stock_qty', '<=', $threshold);
                }
            })
            ->with('vendor')
            ->get();
    }

    public function getOutOfStockProducts(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::where('is_stock_tracked', true)
            ->where('stock_qty', 0)
            ->with('vendor')
            ->get();
    }

    public function reserveStock(Product $product, int $quantity): void
    {
        if ($product->is_stock_tracked && $product->stock_qty < $quantity) {
            throw new \RuntimeException("Insufficient stock for {$product->name}.");
        }

        $product->decrement('stock_qty', $quantity);
    }

    public function releaseStock(Product $product, int $quantity): void
    {
        $product->increment('stock_qty', $quantity);
    }

    public function checkAvailability(Product $product, int $quantity = 1): bool
    {
        if (!$product->is_stock_tracked) {
            return true;
        }

        return $product->stock_qty >= $quantity;
    }

    public function getStockSummary(Product $product): array
    {
        return [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'is_tracked' => $product->is_stock_tracked,
            'current_stock' => $product->stock_qty,
            'low_stock_threshold' => $product->low_stock_threshold,
            'is_low_stock' => $product->is_stock_tracked && $product->stock_qty <= $product->low_stock_threshold,
            'is_out_of_stock' => $product->is_stock_tracked && $product->stock_qty <= 0,
            'status' => $product->is_stock_tracked
                ? ($product->stock_qty <= 0 ? 'out_of_stock' : ($product->stock_qty <= $product->low_stock_threshold ? 'low_stock' : 'in_stock'))
                : 'not_tracked',
        ];
    }
}
