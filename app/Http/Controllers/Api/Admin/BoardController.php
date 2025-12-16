<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Resources\BoardResource;
use App\Models\Board;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BoardController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $boards = Board::query();
        if ($request->has('name')) {
            $boards = $boards->where('name', 'like', '%' . $request->get('name') . '%');
        }

        $sort = $request->has('sort') ? $request->get('sort') : 'updated_at';
        $order = $request->has('order') ? $request->get('order') : 'desc';
        $perPage = $request->has('per_page') ? $request->get('per_page') : 10;

        $boards = $boards->orderBy($sort, $order)->paginate($perPage)->withQueryString();

        return $this->paginationResponse(
            BoardResource::collection($boards)->toArray($request),
            $boards->total(),
            $perPage,
            $boards->currentPage(),
            $boards->lastPage(),
        );
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $board = Board::find($id);
        if (empty($board)) {
            return $this->notFoundResponse();
        }

        return $this->successResponse('board fetched', (new BoardResource($board))->toArray($request));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = validator($request->all(), [
            'name' => ['required', 'string', 'min:1', 'unique:boards'],
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $board = Board::create($validated->validated());
        if (empty($board)) {
            Log::error('[ADMIN][BOARD]Could not create board', [
                'data' => $request->all(),
            ]);
            return $this->errorResponse('internal error');
        }

        return $this->successResponse('board created', BoardResource::make($board)->toArray($request));
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $board = Board::find($id);
        if (empty($board)) {
            return $this->notFoundResponse();
        }

        $validated = validator($request->all(), [
            'name' => ['required', 'string', 'min:1', 'unique:boards,name,' . $board->id],
        ]);
        if ($validated->fails()) {
            return $this->validationResponse($validated->errors()->toArray());
        }

        $flag = $board->update($validated->validated());
        if (!$flag) {
            Log::error('[ADMIN][BOARD]Could not update board', [
                'data' => $request->all(),
            ]);
            return $this->errorResponse('internal error');
        }

        return $this->successResponse('board updated', BoardResource::make($board)->toArray($request));
    }
}
