<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GamePropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'game' => new GameResource($this->game),
            'property' => new PropertyResource($this->property),
            'user' => new UserResource($this->user),
            'houses' => $this->houses,
            'isHotel' => $this->is_hotel,
            'mortgaged' => $this->mortgaged,
            'createdAt' => $this->created_at,
        ];
    }
}
