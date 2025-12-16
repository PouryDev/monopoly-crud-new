<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GameTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $originUser = null;
        $targetUser = null;
        if (!is_null($this->originUser)) {
            $originUser = [
                'id' => $this->originUser->id,
                'username' => $this->originUser->username,
            ];
        }
        if (!is_null($this->targetUser)) {
            $targetUser = [
                'id' => $this->targetUser->id,
                'username' => $this->targetUser->username,
            ];
        }

        return [
            'id' => $this->id,
            'originUser' => $originUser,
            'targetUser' => $targetUser,
            'amount' => $this->amount,
            'type' => $this->type,
            'description' => $this->description,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
        ];
    }
}
