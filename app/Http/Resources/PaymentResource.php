<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'transaction_id' => $this->transaction_id,
            'payment_method' => $this->payment_method,
            'amount' => (float) $this->amount,
            'formatted_amount' => formatPrice($this->amount),
            'currency' => $this->currency,
            'status' => $this->status,
            'gateway_response' => $this->gateway_response,
            'paid_at' => $this->paid_at,
            'created_at' => $this->created_at,
        ];
    }
}
