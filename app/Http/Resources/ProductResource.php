<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'short_description' => $this->short_description,
            'description' => $this->description,
            'sku' => $this->sku,
            'barcode' => $this->barcode,
            'unit' => $this->unit,
            'weight' => (float) $this->weight,
            'dimensions' => [
                'length' => (float) $this->length,
                'width' => (float) $this->width,
                'height' => (float) $this->height,
            ],
            'price' => (float) $this->price,
            'compare_price' => (float) $this->compare_price,
            'cost_price' => (float) $this->cost_price,
            'final_price' => (float) $finalPrice,
            'discount_percent' => $this->compare_price && $this->compare_price > 0
                ? round((($this->compare_price - $this->price) / $this->compare_price) * 100, 1)
                : 0,
            'min_order_qty' => $this->min_order_qty,
            'max_order_qty' => $this->max_order_qty,
            'is_stock_tracked' => $this->is_stock_tracked,
            'stock_qty' => $this->stock_qty,
            'low_stock_threshold' => $this->low_stock_threshold,
            'is_featured' => $this->is_featured,
            'is_bestseller' => $this->is_bestseller,
            'is_new' => $this->is_new,
            'status' => $this->status,
            'visibility' => $this->visibility,
            'published_at' => $this->published_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'images' => ProductImageResource::collection($this->whenLoaded('images')),
            'attributes' => ProductAttributeResource::collection($this->whenLoaded('attributes')),
            'variants' => ProductVariantResource::collection($this->whenLoaded('variants')),
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'brand' => new BrandResource($this->whenLoaded('brand')),
            'vendor' => new VendorResource($this->whenLoaded('vendor')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'reviews_count' => $this->when($this->reviews_count !== null, $this->reviews_count),
            'rating' => $this->when($this->rating !== null, (float) $this->rating),
            'rating_summary' => $this->whenLoaded('reviews', function () {
                return [
                    'average' => (float) $this->reviews->avg('rating'),
                    'count' => $this->reviews->count(),
                    'distribution' => $this->reviews->groupBy('rating')->map->count(),
                ];
            }),
            'seo' => [
                'meta_title' => $this->meta_title,
                'meta_description' => $this->meta_description,
                'og_title' => $this->og_title,
                'og_description' => $this->og_description,
                'canonical_url' => $this->canonical_url,
            ],
        ];
    }
}
