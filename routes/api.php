<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\SoftwareInventoryApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes (no authentication required)
Route::post('/auth/register', [AuthController::class, 'apiRegister']);
Route::post('/auth/login', [AuthController::class, 'apiLogin']);

// Protected routes (authentication required with Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'apiLogout']);
    Route::get('/auth/me', [AuthController::class, 'apiMe']);

    // Software License API routes
    Route::apiResource('software-licenses', SoftwareInventoryApiController::class);
    Route::get('/software-licenses/expiring/list', [SoftwareInventoryApiController::class, 'expiringList']);
    Route::get('/statistics', [SoftwareInventoryApiController::class, 'statistics']);
});