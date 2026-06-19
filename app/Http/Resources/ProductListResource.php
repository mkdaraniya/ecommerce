<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $finalPrice = $this->compare_price && $this->compare_price > $this->price
            ? $this->price
            : $this->price;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'sku' => $this->sku,
            'price' => (float) $this->price,
            'compare_price' => (float) $this->compare_price,
            'final_price' => (float) $finalPrice,
            'discount_percent' => $this->compare_price && $this->compare_price > 0
                ? round((($this->compare_price - $this->price) / $this->compare_price) * 100, 1)
                : 0,
            'stock_qty' => $this->stock_qty,
            'is_featured' => $this->is_featured,
            'is_bestseller' => $this->is_bestseller,
            'is_new' => $this->is_new,
            'status' => $this->status,
            'published_at' => $this->published_at,
            'primary_image' => $this->whenLoaded('images', function () {
                $primary = $this->images->firstWhere('is_primary', true);
                return $primary ? $primary->url : ($this->images->first()->url ?? null);
            }),
            'images' => ProductImageResource::collection($this->whenLoaded('images')),
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'brand' => new BrandResource($this->whenLoaded('brand')),
            'vendor' => new VendorResource($this->whenLoaded('vendor')),
            'rating' => $this->when($this->rating !== null, (float) $this->rating),
            'reviews_count' => $this->when($this->reviews_count !== null, $this->reviews_count),
            'created_at' => $this->created_at,
        ];
    }
}
