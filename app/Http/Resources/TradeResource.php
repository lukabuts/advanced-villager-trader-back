<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TradeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'trade_key'         => $this->trade_key,
            'trade_type'        => $this->trade_type,
            'trade_cost'        => $this->trade_cost,
            'trade_quantity'    => $this->trade_quantity,
            'enchantment_level' => $this->enchantment_level,
            'created_at'        => $this->created_at,
        ];

    }
}
