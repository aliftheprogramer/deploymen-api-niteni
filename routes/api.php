<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
<<<<<<< HEAD
use App\Http\Controllers\Api\FieldController;
use App\Http\Controllers\Api\HarvestController;
use App\Http\Controllers\Api\CropController;
use App\Http\Controllers\Api\CropNutrientController;
use App\Http\Controllers\Api\NutrientController;
use App\Http\Controllers\Api\SeedController;
use App\Http\Controllers\Api\UnitController;
use App\Models\User;
=======
use App\Http\Controllers\Api\FieldController; 
use App\Http\Controllers\Api\HarvestController; 
use App\Http\Controllers\Api\CropController; 
use App\Http\Controllers\Api\CropNutrientController; 
use App\Http\Controllers\Api\NutrientController; 
use App\Http\Controllers\Api\SeedController; 
use App\Http\Controllers\Api\UnitController; 
use App\Http\Controllers\Api\NurseryController; 
use App\Http\Controllers\Api\SoilTypeController;
>>>>>>> staging/kebumen

Route::prefix('auth')->group(function () {
    // Rute publik
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Rute yang dilindungi (harus login)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/me', [AuthController::class, 'updateProfile']); // <-- RUTE BARU

        Route::post('/register-special', [AuthController::class, 'registerSpecialUser'])
             ->middleware('can:create,App\Models\User'); // Contoh otorisasi
    });
});


Route::middleware('auth:sanctum')->group(function () {
    // Harvests
    Route::get('/harvests/history', [HarvestController::class, 'history']);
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
    Route::get('/fields/{field}', [FieldController::class, 'show']);
    Route::put('/fields/{field}', [FieldController::class, 'update']);
    Route::delete('/fields/{field}', [FieldController::class, 'destroy']);

    // Crop Nutriens
    Route::get('/crops/{crop}/nutrients', [CropNutrientController::class, 'index']);
    Route::post('/crops/{crop}/nutrients', [CropNutrientController::class, 'store']);
    Route::get('/crop-nutrients/{cropNutrient}', [CropNutrientController::class, 'show']);
    Route::put('/crop-nutrients/{cropNutrient}', [CropNutrientController::class, 'update']);
    Route::delete('/crop-nutrients/{cropNutrient}', [CropNutrientController::class, 'destroy']);

    // Nutrient
    Route::get('/nutrients', [NutrientController::class, 'index']);
    Route::post('/nutrients', [NutrientController::class, 'store']);
    Route::get('/nutrients/{nutrient}', [NutrientController::class, 'show']);
    Route::put('/nutrients/{nutrient}', [NutrientController::class, 'update']);
    Route::delete('/nutrients/{nutrient}', [NutrientController::class, 'destroy']);

    // Seed
    Route::get('/seeds', [SeedController::class, 'index']);
    Route::post('/seeds', [SeedController::class, 'store']);
    Route::get('/seeds/{seed}', [SeedController::class, 'show']);
    Route::put('/seeds/{seed}', [SeedController::class, 'update']);
    Route::delete('/seeds/{seed}', [SeedController::class, 'destroy']);

    // Units
    Route::get('/units', [UnitController::class, 'index']);
    Route::post('/units', [UnitController::class, 'store']);
    Route::get('/units/{unit}', [UnitController::class, 'show']);
    Route::put('/units/{unit}', [UnitController::class, 'update']);
    Route::delete('/units/{unit}', [UnitController::class, 'destroy']);
<<<<<<< HEAD
});
=======

    // Nursery
    Route::get('/nurseries', [NurseryController::class, 'index']);
    Route::post('/nurseries', [NurseryController::class, 'store']);
    Route::get('/nurseries/{nursery}', [NurseryController::class, 'show']);
    Route::put('/nurseries/{nursery}', [NurseryController::class, 'update']);
    Route::delete('/nurseries/{nursery}', [NurseryController::class, 'destroy']);

    // Soil Type
    Route::get('/soil-types', [SoilTypeController::class, 'index']);
    Route::post('/soil-types', [SoilTypeController::class, 'store']);
    Route::get('/soil-types/{soil_type}', [SoilTypeController::class, 'show']);
    Route::put('/soil-types/{soil_type}', [SoilTypeController::class, 'update']);
    Route::delete('/soil-types/{soil_type}', [SoilTypeController::class, 'destroy']);
});
>>>>>>> staging/kebumen
