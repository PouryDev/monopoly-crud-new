<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Http\Resources\DiceResource;
use App\Models\Dice;
use App\Models\DiceUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DiceController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $dices = Dice::orderBy('name')->get();
        return $this->successResponse(
            'dices fetched',
            DiceResource::collection($dices)->toArray($request),
        );
    }

    public function show(Request $request, Dice $dice): JsonResponse
    {
        return $this->successResponse(
            'dice fetched',
            (new DiceResource($dice))->toArray($request),
        );
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = validator($request->all(), [
            'diceId' => ['required', 'integer', 'exists:dices,id'],
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $hasBeenPurchased = $user->dices()->where('id', $request->diceId)->exists();
        if ($hasBeenPurchased) {
            return $this->validationResponse([
                'dice' => 'User already purchased the dice.',
            ]);
        }

        $dice = DiceUser::create([
            'user_id' => $user->id,
            'dice_id' => $request->diceId,
        ]);
        if (empty($dice)) {
            Log::error('could not assign dice to user', [
                'dice' => $request->diceId,
                'user' => $user?->id,
            ]);
            return $this->errorResponse('internal error');
        }

        return $this->successResponse('dice purchased successfully');
    }
}
