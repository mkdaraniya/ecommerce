<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CurrencyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'symbol' => $this->symbol,
            'exchange_rate' => (float) $this->exchange_rate,
            'is_default' => $this->is_default,
            'is_active' => $this->is_active,
            'decimal_places' => $this->decimal_places ?? 2,
            'thousands_separator' => $this->thousands_separator ?? ',',
            'decimal_separator' => $this->decimal_separator ?? '.',
            'symbol_position' => $this->symbol_position ?? 'before',
        ];
    }
}
