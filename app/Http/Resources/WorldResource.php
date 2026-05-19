<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorldResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
           'id'             => $this->id,
           'name'           => $this->name,
           'is_multiplayer' => $this->is_multiplayer,
           'icon_url'       => $this->icon_url,
           'creator'        => new UserResource($this->whenLoaded('creator')),
           'members'        => UserResource::collection($this->whenLoaded('members')),
           'villagers'      => VillagerResource::collection($this->whenLoaded('villagers')),
           'created_at'     => $this->created_at,
        ];
    }
}
