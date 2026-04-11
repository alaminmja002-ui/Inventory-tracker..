<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SoftwareInventoryApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes (NO authentication needed)
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes (authentication REQUIRED)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Software License API routes
    Route::apiResource('software-licenses', SoftwareInventoryApiController::class);
    Route::get('/software-licenses/expiring/list', [SoftwareInventoryApiController::class, 'expiringList']);
    Route::get('/statistics', [SoftwareInventoryApiController::class, 'statistics']);
});