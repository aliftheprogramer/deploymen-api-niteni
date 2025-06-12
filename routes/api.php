<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FieldController; 
use App\Http\Controllers\Api\HarvestController; 
use App\Http\Controllers\Api\CropController; 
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
    // Harvests
    Route::get('/harvests/history', [HarvestController::class, 'history']);
    Route::get('/crops/{crop}/harvests', [HarvestController::class, 'index']);
    Route::post('/crops/{crop}/harvests', [HarvestController::class, 'store']);
    Route::get('/harvests/{harvest}', [HarvestController::class, 'show']);
    Route::put('/harvests/{harvest}', [HarvestController::class, 'update']);
    Route::delete('/harvests/{harvest}', [HarvestController::class, 'destroy']);

    // Crops
    Route::get('/fields/{field}/crops', [CropController::class, 'index']);
    Route::post('/fields/{field}/crops', [CropController::class, 'store']);
    Route::get('/crops/{crop}', [CropController::class, 'show']);
    Route::put('/crops/{crop}', [CropController::class, 'update']);
    Route::delete('/crops/{crop}', [CropController::class, 'destroy']);

    // Fields
    Route::get('/fields', [FieldController::class, 'index']);
    Route::post('/fields', [FieldController::class, 'store']);
    Route::get('/fields/{field}', [FieldController::class, 'show'])->where('id', '[0-9]+');
    // Gunakan POST untuk update agar bisa menangani multipart/form-data (gambar)
    Route::post('/fields/{field}', [FieldController::class, 'update'])->where('id', '[0-9]+');
    Route::delete('/fields/{field}', [FieldController::class, 'destroy'])->where('id', '[0-9]+');
});