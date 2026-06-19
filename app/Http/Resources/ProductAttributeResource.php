<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductAttributeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'attribute_id' => $this->attribute_id,
            'name' => $this->attribute->name ?? null,
            'slug' => $this->attribute->slug ?? null,
            'type' => $this->attribute->type ?? null,
            'value' => $this->value,
            'value_id' => $this->attribute_value_id,
            'color_code' => $this->attributeValue->color_code ?? null,
        ];
    }
}
