<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Resources\DiceResource;
use App\Models\Dice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DiceController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $dices = Dice::query();
        if ($request->has('name')) {
            $dices = $dices->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->has('icon')) {
            $dices = $dices->where('icon', 'like', '%' . $request->icon . '%');
        }

        $sort = $request->get('sort', 'updated_at');
        $order = $request->get('order', 'desc');
        $perPage = $request->get('per_page', 10);

        $dices = $dices->orderBy($sort, $order)->paginate($perPage);

        return $this->paginationResponse(
            (new DiceResource($dices))->toArray($request),
            $dices->total(),
            $dices->perPage(),
            $dices->currentPage(),
            $dices->lastPage(),
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = validator($request->all(), [
            'name' => ['required', 'string', 'min:1', 'unique:dices'],
            'icon' => ['required', 'string', 'min:1', 'unique:dices'],
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $dice = Dice::create([
            'name' => $request->name,
            'icon' => $request->icon,
            'user_id' => $request->user()->id,
        ]);
        if (empty($dice)) {
            Log::error('could not create dice', [
                'data' => $request->all(),
            ]);
            return $this->errorResponse('internal error');
        }

        return $this->successResponse(
            'create dice success',
            (new DiceResource($dice))->toArray($request),
        );
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $dice = Dice::find($id);
        if (empty($dice)) {
            return $this->notFoundResponse();
        }

        $validated = validator($request->all(), [
            'name' => ['required', 'string', 'min:1', 'unique:dices,name,' . $id],
            'icon' => ['required', 'string', 'min:1', 'unique:dices,icon,' . $id],
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $flag = $dice->update([
            'name' => $request->name,
            'icon' => $request->icon,
            'user_id' => $request->user()->id,
        ]);
        if (!$flag) {
            Log::error('could not update dice', [
                'data' => $request->all(),
            ]);
            return $this->errorResponse('internal error');
        }

        return $this->successResponse('dice updated');
    }
}
