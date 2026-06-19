<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Models\BundleItem;
use App\Models\Bundle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BundleService
{
    public function create(array $data): Bundle
    {
        return DB::transaction(function () use ($data) {
            $data['slug'] = $data['slug'] ?? Str::slug($data['name']);

            $bundle = Bundle::create([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'discount_percent' => $data['discount_percent'] ?? 0,
                'status' => $data['status'] ?? 'draft',
                'valid_from' => $data['valid_from'] ?? null,
                'valid_to' => $data['valid_to'] ?? null,
                'max_quantity' => $data['max_quantity'] ?? null,
            ]);

            if (!empty($data['items'])) {
                foreach ($data['items'] as $item) {
                    $bundle->items()->create([
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'] ?? 1,
                    ]);
                }
            }

            return $bundle->load('items.product');
        });
    }

    public function update(Bundle $bundle, array $data): Bundle
    {
        return DB::transaction(function () use ($bundle, $data) {
            $bundle->update($data);

            if (isset($data['items'])) {
                $bundle->items()->delete();
                foreach ($data['items'] as $item) {
                    $bundle->items()->create([
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'] ?? 1,
                    ]);
                }
            }

            return $bundle->fresh()->load('items.product');
        });
    }

    public function delete(Bundle $bundle): void
    {
        DB::transaction(function () use ($bundle) {
            $bundle->items()->delete();
            $bundle->delete();
        });
    }

    public function validateStock(Bundle $bundle, int $quantity = 1): array
    {
        $errors = [];

        foreach ($bundle->items as $item) {
            $product = $item->product;
            $requiredQty = $item->quantity * $quantity;

            if ($product->is_stock_tracked && $product->stock_qty < $requiredQty) {
                $errors[] = "Insufficient stock for {$product->name}. Required: {$requiredQty}, Available: {$product->stock_qty}";
            }

            if ($product->max_order_qty && $requiredQty > $product->max_order_qty) {
                $errors[] = "{$product->name} has a max order quantity of {$product->max_order_qty}";
            }
        }

        return $errors;
    }

    public function calculateBundlePrice(Bundle $bundle): float
    {
        $total = 0;
        foreach ($bundle->items as $item) {
            $total += $item->product->price * $item->quantity;
        }

        if ($bundle->discount_percent > 0) {
            $total = $total - ($total * $bundle->discount_percent / 100);
        }

        return round($total, 2);
    }

    public function getActiveBundles(): \Illuminate\Database\Eloquent\Collection
    {
        return Bundle::where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
            })
            ->with('items.product.images')
            ->get();
    }
}
