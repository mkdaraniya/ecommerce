<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorBankDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'bank_name' => $this->bank_name,
            'account_name' => $this->account_name,
            'account_number' => substr($this->account_number, -4),
            'ifsc_code' => $this->ifsc_code,
            'swift_code' => $this->swift_code,
            'branch' => $this->branch,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
        ];
    }
}
