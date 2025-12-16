<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameTransaction extends Model
{
    const TYPES = [
        'TRADE' => 'TRADE',
        'BUY' => 'BUY',
        'RENT' => 'RENT',
        'CHANCE' => 'CHANCE',
        'JAIL' => 'JAIL',
        'MORTGAGE' => 'MORTGAGE',
    ];

    protected $guarded = [];

    public function originUser(): ?BelongsTo
    {
        return $this->belongsTo(User::class, 'origin_user_id');
    }

    public function targetUser(): ?BelongsTo
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
