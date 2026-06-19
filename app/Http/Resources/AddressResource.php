<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->first_name . ' ' . $this->last_name,
            'company_name' => $this->company_name,
            'address_line1' => $this->address_line1,
            'address_line2' => $this->address_line2,
            'full_address' => implode(', ', array_filter([
                $this->address_line1,
                $this->address_line2,
                $this->city,
                $this->state,
                $this->postal_code,
            ])),
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postal_code,
            'country' => $this->country,
            'country_name' => $this->country ? config("countries.{$this->country}", $this->country) : null,
            'phone' => $this->phone,
            'type' => $this->type,
            'is_default' => $this->is_default,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'created_at' => $this->created_at,
        ];
    }
}
