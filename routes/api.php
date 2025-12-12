<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    
    // Route untuk Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Route untuk cek user yang sedang login (bawaan Laravel)
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    // Tambahkan Route Post Resource di sini
    Route::apiResource('posts', \App\Http\Controllers\Api\PostController::class);

});