<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GameResource extends JsonResource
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
            'status' => $this->status,
            'user' => [
                'id' => $this->user_id,
                'username' => $this->user->username,
                'email' => $this->user->email,
                'avatar' => $this->user->avatar,
            ],
            'players' => GameUserResource::collection($this->gameUsers),
            'board' => new GameResource($this->board),
            'createdAt' => $this->created_at,
        ];
    }
}
