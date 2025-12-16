<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Http\Resources\GamePropertyResource;
use App\Models\GameProperty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GamePropertyController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $properties = GameProperty::query();
        if (!$request->exists('gameId')) {
            return $this->errorResponse('Game ID is required', 400);
        }

        if ($request->has('gameId')) {
            $properties = $properties->where('game_id', $request->input('gameId'));
        }
        if ($request->has('userId')) {
            $properties = $properties->where('user_id', $request->input('userId'));
        }
        if ($request->has('propertyId')) {
            $properties = $properties->where('property_id', $request->input('propertyId'));
        }

        $properties = $properties->get();
        return $this->successResponse(
            'Game properties retrieved successfully',
            GamePropertyResource::collection($properties)->toArray($request),
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = validator($request->all(), [
            'game_id' => 'required|integer',
            'property_id' => 'required|integer',
            'user_id' => 'required|integer',
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $gameProperty = GameProperty::create($validated->validated());
        return $this->successResponse(
            'Game property created successfully',
            (new GamePropertyResource($gameProperty))->toArray($request),
        );
    }

    public function update(Request $request, GameProperty $gameProperty): JsonResponse
    {
        $validated = validator($request->all(), [
            'houses' => 'nullable|integer',
            'is_hotel' => 'nullable|boolean',
            'mortgaged' => 'nullable|boolean',
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $gameProperty->update($validated->validated());
        return $this->successResponse(
            'Game property updated successfully',
            (new GamePropertyResource($gameProperty))->toArray($request),
        );
    }
}
