<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GameUserResource extends JsonResource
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
            'user' => new UserResource($this->user),
            'balance' => $this->balance,
            'netWorth' => $this->net_worth,
            'position' => $this->position,
            'inJail' => $this->in_jail,
            'turnsInJail' => $this->turns_in_jail,
            'hasGetOutOfJailCard' => $this->has_get_out_of_jail_card,
            'dice' => new DiceResource($this->dice),
            'nut' => new NutResource($this->nut),
        ];
    }
}
