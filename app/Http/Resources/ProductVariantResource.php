<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductVariantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sku' => $this->sku,
            'price' => (float) $this->price,
            'compare_price' => (float) $this->compare_price,
            'stock_qty' => $this->stock_qty,
            'weight' => (float) $this->weight,
            'is_active' => $this->is_active,
            'attributes' => ProductAttributeResource::collection($this->whenLoaded('attributes')),
            'image' => $this->when($this->image, asset('storage/' . $this->image)),
        ];
    }
}
