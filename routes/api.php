<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Apis\AuthController;
use App\Http\Controllers\Apis\FieldController;


// Auth
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register/farmer', [AuthController::class, 'registerFarmer']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Fields
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/fields', [FieldController::class, 'index']);
    Route::get('/fields/{id}', [FieldController::class, 'show']);
    Route::post('/fields', [FieldController::class, 'store']);
    Route::put('/fields/{id}', [FieldController::class, 'update']);
    Route::delete('/fields/{id}', [FieldController::class, 'destroy']);
});