<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AdminAuthController::class, 'loginApi']);
Route::post('/register', [AdminAuthController::class, 'register']);

Route::apiResource('users', UserController::class);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user-list', [UserController::class, 'getData'])->name('list-users');
    Route::post('/logout', [AdminAuthController::class, 'logoutApi']);
});