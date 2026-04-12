<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SoftwareInventoryController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ========================================
// AUTHENTICATION R OUTES (MUST BE FIRST - NO MIDDLEWARE)
// ========================================
// NEW:
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ========================================
// PROTECTED ROUTES (Login Required)
// ========================================
Route::middleware('auth')->group(function () {
    
    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // DASHBOARD
    Route::middleware('auth')->get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ========================================
    // INVENTORY ROUTES (All users can view)
    // ========================================
    Route::get('/inventory', [SoftwareInventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/{inventory}', [SoftwareInventoryController::class, 'show'])->name('inventory.show');

    // ========================================
    // ADMIN ONLY ROUTES
    // ========================================
    Route::middleware('admin')->group(function () {
        
        // Inventory Management (Create, Edit, Update, Delete)
        Route::get('/inventory/create', [SoftwareInventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [SoftwareInventoryController::class, 'store'])->name('inventory.store');
        Route::get('/inventory/{inventory}/edit', [SoftwareInventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventory/{inventory}', [SoftwareInventoryController::class, 'update'])->name('inventory.update');
        Route::delete('/inventory/{inventory}', [SoftwareInventoryController::class, 'destroy'])->name('inventory.destroy');

        // Vendor Management (Full CRUD)
        Route::resource('vendors', VendorController::class);

        // Location Management (Full CRUD)
        Route::resource('locations', LocationController::class);
    });

    // ========================================
    // REPORT ROUTES (All authenticated users can view)
    // ========================================
    Route::get('/reports/expiring', [ReportController::class, 'expiringReport'])->name('reports.expiring');
    Route::get('/reports/all-software', [ReportController::class, 'allSoftwareReport'])->name('reports.all-software');
    Route::get('/reports/vendor', [ReportController::class, 'vendorReport'])->name('reports.vendor');
});

// ========================================
// CATCH-ALL FALLBACK
// ========================================
// Redirect root to login
