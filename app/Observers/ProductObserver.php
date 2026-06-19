<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class ProductObserver
{
    public function creating(Product $product): void
    {
        if (empty($product->slug)) {
            $product->slug = Str::slug($product->name) . '-' . Str::random(6);
        }

        if (auth()->check() && empty($product->created_by)) {
            $product->created_by = auth()->id();
        }
    }

    public function created(Product $product): void
    {
        ActivityLog::create([
            'type' => 'product_created',
            'description' => "Product {$product->name} was created",
            'reference_type' => 'product',
            'reference_id' => $product->id,
            'user_id' => auth()->id(),
        ]);
    }

    public function updated(Product $product): void
    {
        $changes = $product->getChanges();
        if (!empty($changes)) {
            ActivityLog::create([
                'type' => 'product_updated',
                'description' => "Product {$product->name} was updated",
                'data' => $changes,
                'reference_type' => 'product',
                'reference_id' => $product->id,
                'user_id' => auth()->id(),
            ]);
        }
    }

    public function deleting(Product $product): void
    {
        $product->variants()->delete();
        $product->images()->delete();
        $product->attributes()->delete();
        $product->reviews()->delete();
        $product->categories()->detach();
        $product->tags()->detach();

        if ($product->inventory) {
            $product->inventory->delete();
        }

        ActivityLog::create([
            'type' => 'product_deleted',
            'description' => "Product {$product->name} was deleted",
            'reference_type' => 'product',
            'reference_id' => $product->id,
        ]);
    }
}
