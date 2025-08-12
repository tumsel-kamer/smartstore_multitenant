<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryAdjustmentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\OrderReturnController;
// Authentication Routes
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is where you can register web routes for your application.
|
*/

// --- GUEST ROUTES ---
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

// --- AUTHENTICATED ROUTES ---
Route::middleware(['auth'])->group(function () {
    // Root redirect
    Route::get('/', fn() => redirect()->route('dashboard'));

    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/chart', [DashboardController::class, 'getSalesChart'])->name('chart');
        Route::get('/stats', [DashboardController::class, 'getQuickStats'])->name('stats');
    });

    // Trashed products
    Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
    Route::post('products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore')->withTrashed();
    Route::delete('products/{product}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete')->withTrashed();

    // Products
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/sell', [ProductController::class, 'sell'])->name('products.sell');

    // Sales
    Route::resource('sales', SaleController::class);
    Route::get('sales/export', [SaleController::class, 'export'])->name('sales.export');

    // Categories
    Route::resource('categories', CategoryController::class);

    // Order Return Routes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('returns', [OrderReturnController::class, 'index'])->name('returns.index');
        Route::get('returns/create', [OrderReturnController::class, 'create'])->name('returns.create');
        Route::post('returns', [OrderReturnController::class, 'store'])->name('returns.store');
        Route::get('returns/{return}', [OrderReturnController::class, 'show'])->name('returns.show');
        Route::patch('returns/{return}/status', [OrderReturnController::class, 'updateStatus'])->name('returns.updateStatus');
        Route::get('{order}/details-for-return', [OrderReturnController::class, 'getOrderDetails'])->name('returns.getOrderDetails');
    });

    // Orders
    Route::resource('orders', OrderController::class)->except(['edit', 'update']);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('orders/export', [OrderController::class, 'export'])->name('orders.export');

    // Inventory Adjustment Routes
    Route::resource('inventory-adjustments', InventoryAdjustmentController::class)->only(['create', 'store']);

    // API Routes (for AJAX calls)
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('products/search', [ProductController::class, 'searchApi'])->name('products.search');
    });
});