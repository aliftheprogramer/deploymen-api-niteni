<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FieldController; 
use App\Models\User;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        // Example of role middleware using constants
        // ->middleware('role:' . User::ROLE_PARTNER)
        Route::post('/register-special', [AuthController::class, 'registerSpecialUser']);
    });
});


Route::middleware('auth:sanctum')->group(function () {
    // Rute untuk mengelola Field secara manual
    Route::get('/fields', [FieldController::class, 'index']);
    Route::post('/fields', [FieldController::class, 'store']);
    Route::get('/fields/{id}', [FieldController::class, 'show'])->where('id', '[0-9]+');
    // Gunakan POST dengan _method='PUT' untuk update jika form-data (gambar)
    Route::put('/fields/{id}', [FieldController::class, 'update'])->where('id', '[0-9]+');
    Route::delete('/fields/{id}', [FieldController::class, 'destroy'])->where('id', '[0-9]+');
});