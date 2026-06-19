<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorDocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'file_url' => asset('storage/' . $this->file_path),
            'status' => $this->status,
            'verified_at' => $this->verified_at,
            'created_at' => $this->created_at,
        ];
    }
}
