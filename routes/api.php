<?php

use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::group(['middleware' => 'guest:sanctum', 'prefix' => '/auth', 'name' => 'auth.', 'as' => 'auth.'], function () {
    Route::post('/login', [UserController::class, 'login'])->name('login');
    Route::post('/register', [UserController::class, 'register'])->name('register');
});
Route::post('/auth/logout', [UserController::class, 'logout'])->name('auth.logout')->middleware('auth:sanctum');
Route::group(['middleware' => 'auth:sanctum', 'prefix' => '/user', 'as' => 'user.'], function () {
    Route::get('/', [UserController::class, 'show'])->name('show');
    Route::put('/update', [UserController::class, 'update'])->name('update');
});
