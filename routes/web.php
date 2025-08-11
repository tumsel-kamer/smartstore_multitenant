<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryAdjustmentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReturnsController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Authentication Routes
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

// Root redirect
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
    // AJAX endpoints for dashboard data
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/data', [DashboardController::class, 'getData'])->name('data');
        Route::get('/chart', [DashboardController::class, 'getSalesChart'])->name('chart');
        Route::get('/stats', [DashboardController::class, 'getQuickStats'])->name('stats');
        Route::post('/refresh-cache', [DashboardController::class, 'refreshCache'])->name('refresh-cache');
        Route::get('/export', [DashboardController::class, 'export'])->name('export');
    });

    // Trashed products route
    // This route should be defined after the dashboard route to avoid conflicts
    Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
 
    // Define the route for restoring trashed products
    Route::post('products/{product}/restore', [ProductController::class, 'restore'])
        ->name('products.restore')
        ->withTrashed();

    // Define the route for permanently deleting trashed products
    Route::delete('products/{product}/force-delete', [ProductController::class, 'forceDelete'])
        ->name('products.forceDelete')
        ->withTrashed();

    // Product Routes
    Route::resource('products', ProductController::class);
    Route::get('/products/{product}/inventory', [ProductController::class, 'inventory'])->name('products.inventory');
    Route::post('/products/{product}/sell', [ProductController::class, 'sell'])->name('products.sell');

    // Category Routes
    Route::resource('categories', CategoryController::class);
    Route::get('/categories/{category}/products', [CategoryController::class, 'products'])->name('categories.products');
    Route::get('/categories/{category}/products/create', [CategoryController::class, 'createProduct'])->name('categories.products.create');
    Route::post('/categories/{category}/products', [CategoryController::class, 'storeProduct'])->name('categories.products.store');

    // Returns Routes - Define BEFORE sales routes to avoid conflicts
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/returns', [ReturnsController::class, 'index'])->name('returns.index');
        Route::post('/returns', [ReturnsController::class, 'store'])->name('returns.store');
        Route::patch('/returns/{id}/status', [ReturnsController::class, 'updateStatus'])->name('returns.updateStatus');
        Route::get('/returns/sale/{saleId}', [ReturnsController::class, 'getSaleDetails'])->name('returns.getSaleDetails');
        Route::get('/returns/{return}', [ReturnsController::class, 'show'])->name('returns.show');
    });

    // Sales Routes - Define AFTER returns routes
    Route::resource('sales', SaleController::class)->except(['edit', 'update']);
    Route::get('/sales/export', [SaleController::class, 'export'])->name('sales.export');

    // Inventory Adjustment Routes
    Route::resource('inventory-adjustments', InventoryAdjustmentController::class)
        ->only(['create', 'store', 'index', 'show']);

    // API Routes (for AJAX calls)
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/products/search', [ProductController::class, 'searchApi'])->name('products.search');
        // Add other API routes here as needed
    });

    // In routes/web.php - Dashboard routes
    Route::middleware(['auth'])->group(function () {
        // Main dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            
        // AJAX endpoints for dashboard data
        Route::prefix('dashboard')->name('dashboard.')->group(function () {
            Route::get('/data', [DashboardController::class, 'getData'])->name('data');
            Route::get('/chart', [DashboardController::class, 'getSalesChart'])->name('chart');
            Route::get('/stats', [DashboardController::class, 'getQuickStats'])->name('stats');
            Route::post('/refresh-cache', [DashboardController::class, 'refreshCache'])->name('refresh-cache');
            Route::get('/export', [DashboardController::class, 'export'])->name('export');
        });
    });

    // Alternative API routes (in routes/api.php)
    Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'getData']);
        Route::get('/dashboard/chart', [DashboardController::class, 'getSalesChart']);
        Route::get('/dashboard/stats', [DashboardController::class, 'getQuickStats']);
    });
});