<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_name' => $this->company_name,
            'store_name' => $this->store_name,
            'slug' => $this->slug,
            'description' => $this->description,
            'logo' => $this->logo_url,
            'banner' => $this->banner_url,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'website' => $this->website,
            'rating' => (float) $this->rating,
            'rating_count' => $this->rating_count,
            'product_count' => $this->total_products,
            'order_count' => $this->total_orders,
            'revenue' => (float) $this->total_revenue,
            'commission_rate' => (float) $this->commission_rate,
            'commission_type' => $this->commission_type,
            'status' => $this->status,
            'is_verified' => $this->is_verified,
            'is_featured' => $this->is_featured,
            'tax_number' => $this->tax_number,
            'registration_number' => $this->registration_number,
            'verified_at' => $this->verified_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => new UserResource($this->whenLoaded('user')),
            'products' => ProductListResource::collection($this->whenLoaded('products')),
            'bank_details' => new VendorBankDetailResource($this->whenLoaded('bankDetails')),
            'documents' => VendorDocumentResource::collection($this->whenLoaded('documents')),
            'reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
        ];
    }
}
