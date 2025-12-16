<?php

namespace App\Services;

use App\Models\GameTransaction;

class GameTransactionService
{
    public static function payFromBank(
        int $gameID,
        int $destUserID,
        int $amount,
        int $chanceCard,
    ): GameTransaction
    {
        $transaction = GameTransaction::create([
            'amount' => $amount,
            'game_id' => $gameID,
            'origin_user_id' => null,
            'target_user_id' => $destUserID,
            'description' => $chanceCard != 0 ? 'Transaction made from chance card(' . $chanceCard . ')' :
                'Transaction made from bank for mortgage',
            'type' => $chanceCard != 0 ? GameTransaction::TYPES['CHANCE'] : GameTransaction::TYPES['MORTGAGE'],
        ]);
        if (empty($transaction)) {
            throw new \Exception('failed to create game transaction');
        }

        return $transaction;
    }

    public static function payRent(int $originID, int $targetID, int $amount, int $propertyID, int $gameID): GameTransaction
    {
        $transaction = GameTransaction::create([
            'amount' => $amount,
            'game_id' => $gameID,
            'origin_user_id' => $originID,
            'target_user_id' => $targetID,
            'description' => 'Rent paid for property(' . $propertyID . ')',
            'type' => GameTransaction::TYPES['RENT'],
        ]);
        if (empty($transaction)) {
            throw new \Exception('failed to create game transaction');
        }

        return $transaction;
    }
}
