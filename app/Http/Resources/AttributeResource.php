<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'is_global' => $this->is_global,
            'is_filterable' => $this->is_filterable,
            'is_required' => $this->is_required,
            'display_order' => $this->display_order,
            'values' => AttributeValueResource::collection($this->whenLoaded('values')),
            'created_at' => $this->created_at,
        ];
    }
}
