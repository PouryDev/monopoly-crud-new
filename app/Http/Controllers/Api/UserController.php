<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends BaseController
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->all();

        $validator = Validator::make($request->all(), [
            'username' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'max:32'],
        ]);
        if ($validator->fails()) {
            return $this->validationResponse($validator->errors()->all());
        }

        $user = User::where('username', $data['username'])->first();
        if (!$user) {
            return $this->errorResponse('User not found', 404);
        }

        if (!password_verify($data['password'], $user->password)) {
            return $this->errorResponse('Invalid password', 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse('Logged in successfully', [
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $data = $request->all();

        $validator = Validator::make($request->all(), [
            'username' => ['required', 'string', 'max:20', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'max:32'],
        ]);
        if ($validator->fails()) {
            return $this->validationResponse($validator->errors()->all());
        }

        $user = User::create([
            'username' => $data['username'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;
        return $this->successResponse('Registered successfully', [
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();
        return $this->successResponse('Logged out successfully');
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'username' => ['required', 'string', 'max:20', 'unique:users,username,' . $user->id],
            'email' => ['string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);
        if ($validator->fails()) {
            return $this->validationResponse($validator->errors()->all());
        }

        $user->update($request->only(['username', 'email']));

        return $this->successResponse('User updated successfully', [
            'user' => new UserResource($user),
        ]);
    }

    public function show(Request $request): JsonResponse
    {
        return $this->successResponse('User retrieved successfully', [
            'user' => new UserResource($request->user()),
        ]);
    }
}
