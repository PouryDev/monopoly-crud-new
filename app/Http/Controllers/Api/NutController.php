<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Http\Resources\NutResource;
use App\Models\Nut;
use App\Models\NutUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NutController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $nuts = Nut::orderBy('name')->get();

        return $this->successResponse(
            'nuts fetched',
            NutResource::collection($nuts)->toArray($request),
        );
    }

    public function show(Request $request, Nut $nut): JsonResponse
    {
        return $this->successResponse(
            'nut fetched',
            (new NutResource($nut))->toArray($request),
        );
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = validator($request->all(), [
            'nut_id' => ['required', 'integer', 'exists:nuts,id'],
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $hasBeenPurchased = $user->nuts()->where('id', $request->nutId)->exists();
        if ($hasBeenPurchased) {
            return $this->validationResponse([
                'nutId' => 'User already has purchased the nut.',
            ]);
        }

        $nut = NutUser::create([
            'user_id' => $user->id,
            'nut_id' => $request->nutId,
        ]);
        if (empty($nut)) {
            Log::error('failed to assign nut to user', [
                'nut_id' => $request->nutId,
                'user_id' => $user?->id,
            ]);
            return $this->errorResponse('internal error');
        }

        return $this->successResponse('nut purchased successfully');
    }
}
