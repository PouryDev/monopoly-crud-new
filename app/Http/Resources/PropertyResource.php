<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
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
            'name' => $this->name,
            'colorGroup' => $this->color_group,
            'price' => $this->price,
            'rent' => $this->rent,
            'housePrice' => $this->house_price,
            'hotelPrice' => $this->hotel_price,
            'mortgageValue' => $this->mortgage_value,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
            'monopolyRent' => $this->monopoly_rent,
            'rentPerHouse' => $this->rent_per_house,
            'hotelRent' => $this->hotel_rent,
            'author' => [
                'id' => $this->user->id,
                'username' => $this->user->username,
                'avatar' => $this->user->avatar,
            ],
        ];
    }
}
