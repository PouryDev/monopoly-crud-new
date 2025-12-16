<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BaseController extends Controller
{
    /**
     * Error Response Structure
     *
     * @param string $message
     * @param int $code
     * @return JsonResponse
     */
    protected function errorResponse(string $message, int $code = 500): JsonResponse
    {
        return response()->json([
            'message' => $message,
        ], $code);
    }

    /**
     * Success Response Structure
     *
     * @param string $message
     * @param array $data
     * @param int $code
     * @return JsonResponse
     */
    protected function successResponse(string $message, array $data = [], int $code = 200): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Validation Error Response Structure
     *
     * @param array $errors
     * @return JsonResponse
     */
    protected function validationResponse(array $errors): JsonResponse
    {
        return response()->json([
            'message' => 'invalid data',
            'data' => $errors,
        ], 422);
    }

    /**
     * Not Found Response Structure
     *
     * @param string $message
     * @return JsonResponse
     */
    protected function notFoundResponse(string $message = 'not found'): JsonResponse
    {
        return response()->json([
            'message' => $message,
        ], 404);
    }

    /**
     * Pagination Response Structure
     *
     * @param array $data
     * @param int $total
     * @param int $perPage
     * @param int $currentPage
     * @param int $lastPage
     * @return JsonResponse
     */
    protected function paginationResponse(
        array $data,
        int $total,
        int $perPage,
        int $currentPage,
        int $lastPage,
    ): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'meta' => [
                'total' => $total,
                'perPage' => $perPage,
                'currentPage' => $currentPage,
                'lastPage' => $lastPage,
            ],
        ]);
    }
}
