<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Apis\AuthController;
use App\Http\Controllers\Apis\FieldController;
use App\Http\Controllers\Apis\HarvestController;


// Auth
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register/farmer', [AuthController::class, 'registerFarmer']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Fields
    Route::get('/fields', [FieldController::class, 'index']);
    Route::get('/fields/{id}', [FieldController::class, 'show']);
    Route::post('/fields', [FieldController::class, 'store']);
    Route::put('/fields/{id}', [FieldController::class, 'update']);
    Route::delete('/fields/{id}', [FieldController::class, 'destroy']);

    // Harvests
    Route::get('/harvests', [HarvestController::class, 'index']);
    Route::get('/harvests/{id}', [HarvestController::class, 'show']);
    Route::post('/harvests', [HarvestController::class, 'store']);
    Route::put('/harvests/{id}', [HarvestController::class, 'update']);
    Route::delete('/harvests/{id}', [HarvestController::class, 'destroy']);
});