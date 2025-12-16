<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameUser extends Model
{
    protected $guarded = [];

    /**
     * Returns the user of the game
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Returns the game user is in
     *
     * @return BelongsTo
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function dice(): BelongsTo
    {
        return $this->belongsTo(Dice::class);
    }

    public function nut(): BelongsTo
    {
        return $this->belongsTo(Nut::class);
    }
}
