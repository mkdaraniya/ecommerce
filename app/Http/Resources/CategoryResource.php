<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'icon' => $this->icon,
            'image' => $this->image_url,
            'banner' => $this->banner_url,
            'status' => $this->status,
            'display_order' => $this->display_order,
            'is_featured' => $this->is_featured,
            'is_visible' => $this->is_visible,
            'product_count' => $this->when($this->products_count !== null, $this->products_count),
            'children' => self::collection($this->whenLoaded('children')),
            'parent' => new self($this->whenLoaded('parent')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
