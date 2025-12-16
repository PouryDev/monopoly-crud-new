<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiceUser extends Model
{
    protected $guarded = [];

    /**
     * The user that owns the dice.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The dice that user owns
     *
     * @return BelongsTo
     */
    public function dice(): BelongsTo
    {
        return $this->belongsTo(Dice::class);
    }
}
