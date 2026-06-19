<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderStatusResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'reason' => $this->reason,
            'notified' => $this->notified,
            'actor_type' => $this->actor_type,
            'actor_name' => $this->actor->name ?? null,
            'created_at' => $this->created_at,
        ];
    }
}
