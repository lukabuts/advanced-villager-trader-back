<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VillagerResource extends JsonResource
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
            'world_id'          => $this->world_id,
            'name'              => $this->name,
            'profession'        => $this->profession,
            'notes'             => $this->notes,
            'is_cured'          => $this->is_cured,
            'is_dead'           => $this->is_dead,
            'killed_at'         => $this->killed_at,
            'trades'            => TradeResource::collection($this->whenLoaded('trades')),
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
        ];
    }
}
