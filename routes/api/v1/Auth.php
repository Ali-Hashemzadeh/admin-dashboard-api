<?php
// In routes/api/v1/Auth.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;

// This route will become: /api/v1/login
Route::post('/login', [AuthController::class, 'login'])->name('login');

// This route will become: /api/v1/user
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
})->name('user');

