<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Resources\NutResource;
use App\Models\Nut;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NutController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $nuts = Nut::query();
        if ($request->has('name')) {
            $nuts = $nuts->where('name', 'like', '%' . $request->input('name') . '%');
        }
        if ($request->has('icon')) {
            $nuts = $nuts->where('icon', 'like', '%' . $request->input('icon') . '%');
        }

        $sort = $request->query('sort', 'updated_at');
        $order = $request->query('order', 'desc');
        $perPage = $request->query('perPage', 10);

        $nuts = $nuts->orderBy($sort, $order)->paginate($perPage)->withQueryString();

        return $this->paginationResponse(
            NutResource::collection($nuts)->toArray($request),
            $nuts->total(),
            $nuts->perPage(),
            $nuts->currentPage(),
            $nuts->lastPage(),
        );
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $nut = Nut::find($id);
        if (empty($nut)) {
            return $this->notFoundResponse();
        }

        return $this->successResponse(
            'nut fetched',
            (new NutResource($nut))->toArray($request),
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = validator($request->all(), [
            'name' => 'required|string|max:255|unique:nuts',
            'icon' => 'required|string|max:255|unique:nuts',
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $nut = Nut::create([
            'name' => $request->input('name'),
            'icon' => $request->input('icon'),
            'user_id' => $request->user()->id,
        ]);
        if (empty($nut)) {
            Log::error('nut create failed', [
                'user_id' => $request->user()->id,
                'name' => $request->input('name'),
                'icon' => $request->input('icon'),
            ]);
            return $this->errorResponse('internal error');
        }

        return $this->successResponse(
            'nut created',
            (new NutResource($nut))->toArray($request),
        );
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = validator($request->all(), [
            'name' => 'required|string|max:255|unique:nuts,name,' . $id,
            'icon' => 'required|string|max:255|unique:nuts,icon,' . $id,
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $nut = Nut::find($id);
        if (empty($nut)) {
            return $this->notFoundResponse();
        }

        $flag = $nut->update([
            'name' => $request->input('name'),
            'icon' => $request->input('icon'),
        ]);
        if (!$flag) {
            Log::error('nut update failed', [
                'user_id' => $request->user()->id,
                'name' => $request->input('name'),
                'icon' => $request->input('icon'),
            ]);
            return $this->errorResponse('internal error');
        }

        return $this->successResponse(
            'nut updated',
            (new NutResource($nut))->toArray($request),
        );
    }
}
