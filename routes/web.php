<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SoftwareController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LandingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ========================================
// PUBLIC LANDING PAGE ROUTE (NO MIDDLEWARE)
// ========================================
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/inventory-public/{type}', [LandingController::class, 'viewInventoryType'])->name('inventory.public');
Route::get('/api/inventory-chart/{type}/{location}', [LandingController::class, 'getLocationChartData'])->name('inventory.chart');

// ========================================
// AUTHENTICATION ROUTES (MUST BE FIRST - NO MIDDLEWARE)
// ========================================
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
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ========================================
    // INVENTORY ROUTES (All users can view)
    // ========================================
    Route::get('/inventory', [SoftwareController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/{inventory}', [SoftwareController::class, 'show'])->name('inventory.show');

    // ========================================
    // REPORT ROUTES (All authenticated users)
    // ========================================
    Route::get('/reports/expiring', [ReportController::class, 'expiringReport'])->name('reports.expiring');
    Route::get('/reports/all-software', [ReportController::class, 'allSoftwareReport'])->name('reports.all-software');
    Route::get('/reports/vendor', [ReportController::class, 'vendorReport'])->name('reports.vendor');

    // ========================================
    // ADMIN ONLY ROUTES
    // ========================================
    Route::middleware('admin')->group(function () {
        
        // User Management
        Route::resource('users', UserController::class);
        
        // Inventory Management (Create, Edit, Update, Delete)
        Route::get('/inventory/create', [SoftwareinventorController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [SoftwareController::class, 'store'])->name('inventory.store');
        Route::get('/inventory/{inventory}/edit', [SoftwareController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventory/{inventory}', [SoftwareController::class, 'update'])->name('inventory.update');
        Route::delete('/inventory/{inventory}', [SoftwareController::class, 'destroy'])->name('inventory.destroy');

        // Import & Export Routes
        Route::post('/inventory/import', [SoftwareController::class, 'import'])->name('inventory.import');
        Route::get('/inventory/download-template', [SoftwareController::class, 'downloadTemplate'])->name('inventory.downloadTemplate');
        
        // Vendor Management (Full CRUD)
        Route::resource('vendors', VendorController::class);

        // Location Management (Full CRUD)
        Route::resource('locations', LocationController::class);
    });
});