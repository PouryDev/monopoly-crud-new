<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Http\Resources\GameUserResource;
use App\Models\GameUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameUserController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $users = GameUser::query();
        if (!$request->exists('gameId')) {
            return $this->errorResponse('Game ID is required', 400);
        }

        if ($request->has('gameId')) {
            $users = $users->where('game_id', $request->input('gameId'));
        }
        if ($request->has('userId')) {
            $users = $users->where('user_id', $request->input('userId'));
        }

        $users = $users->orderByDesc('balance')->get();
        return $this->successResponse(
            'Game users retrieved successfully',
            GameUserResource::collection($users)->toArray($request),
        );
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = validator($request->all(), [
            'gameId' => 'required|integer',
            'userId' => 'required|integer',
            'diceId' => 'required|integer',
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $dice = $user->dices()->where('id', $request->diceId)->first();
        if (empty($dice)) {
            return $this->validationResponse([
                'dice' => 'User haven\'t purchased the dice',
            ]);
        }

        $gameUser = GameUser::create([
            'game_id' => $request->gameId,
            'user_id' => $request->userId,
            'dice_id' => $request->diceId,
        ]);
        return $this->successResponse(
            'Game user created successfully',
            (new GameUserResource($gameUser))->toArray($request),
        );
    }

    public function update(Request $request, GameUser $gameUser): JsonResponse
    {
        $validated = validator($request->all(), [
            'balance' => 'nullable|numeric',
            'net_worth' => 'nullable|numeric',
            'position' => 'nullable|integer',
            'in_jail' => 'nullable|boolean',
            'turns_in_jail' => 'nullable|integer',
            'has_get_out_of_jail_card' => 'nullable|boolean',
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $gameUser->update($validated->validated());
        return $this->successResponse(
            'Game user updated successfully',
            (new GameUserResource($gameUser))->toArray($request),
        );
    }
}
