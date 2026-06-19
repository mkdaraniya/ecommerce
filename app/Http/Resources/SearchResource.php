<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SearchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'query' => $this->query ?? $request->get('q'),
            'total_results' => ($this->products->total() ?? 0) + ($this->categories->total() ?? 0) + ($this->vendors->total() ?? 0),
            'products' => [
                'data' => ProductListResource::collection($this->products),
                'total' => $this->products->total(),
            ],
            'categories' => [
                'data' => CategoryResource::collection($this->categories),
                'total' => $this->categories->total(),
            ],
            'vendors' => [
                'data' => VendorResource::collection($this->vendors),
                'total' => $this->vendors->total(),
            ],
            'suggestions' => $this->suggestions ?? [],
        ];
    }
}
