<?php

use App\Http\Controllers\{
    CategoryController,
    CustomerController,
    CustomerDocumentController,
    CustomerInteractionController,
    CustomerGroupController,
    DashboardController,
    InventoryAdjustmentController,
    OrderController,
    OrderReturnController,
    ProductController,
    SaleController,
    SaleReturnController
};
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// --- AUTHENTICATION & PUBLIC ROUTES ---
// Handles guest routes (login, register, password reset) and
// authenticated routes (logout, profile).
require __DIR__.'/auth.php';

// --- AUTHENTICATED APPLICATION ROUTES ---
Route::middleware(['auth', 'verified'])->group(function () {
    // Redirect root to the dashboard
    Route::get('/', fn () => redirect()->route('dashboard.index'));

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::controller(DashboardController::class)->prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', 'index')->name('index'); // Changed to avoid conflict with root redirect
        Route::get('/chart', [DashboardController::class, 'getSalesChart'])->name('chart');
        Route::get('/stats', [DashboardController::class, 'getQuickStats'])->name('stats');
    });

    /*
    |--------------------------------------------------------------------------
    | Products, Categories & Inventory
    |--------------------------------------------------------------------------
    */
    Route::resource('products', ProductController::class);
    Route::controller(ProductController::class)->prefix('products')->name('products.')->group(function () {
        Route::post('/{product}/sell', 'sell')->name('sell');
        Route::get('/trashed', 'trashed')->name('trashed');
        Route::post('/{product}/restore', 'restore')->name('restore')->withTrashed();
        Route::delete('/{product}/force-delete', 'forceDelete')->name('forceDelete')->withTrashed();
    });

    Route::resource('categories', CategoryController::class);
    Route::resource('inventory-adjustments', InventoryAdjustmentController::class)->only(['create', 'store']);

    /*
    |--------------------------------------------------------------------------
    | Sales & Sale Returns
    |--------------------------------------------------------------------------
    */
    Route::resource('sales', SaleController::class);
    Route::get('sales/export', [SaleController::class, 'export'])->name('sales.export');

    Route::controller(SaleReturnController::class)->prefix('sale-returns')->name('sale-returns.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{return}', 'show')->name('show');
        Route::patch('/{return}/status', 'updateStatus')->name('updateStatus');
        Route::get('/details-for-return/{sale}', 'getSaleDetails')->name('getSaleDetails');
    });

    /*
    |--------------------------------------------------------------------------
    | Orders & Order Returns
    |--------------------------------------------------------------------------
    */
    Route::get('orders/export', [OrderController::class, 'export'])->name('orders.export');
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::resource('orders', OrderController::class)->except(['edit', 'update']);

    /*
    |--------------------------------------------------------------------------
    | Customers, Groups, Interactions & Documents
    |--------------------------------------------------------------------------
    */
    Route::resource('customers', CustomerController::class);
    Route::controller(CustomerController::class)->prefix('customers')->name('customers.')->group(function () {
        Route::post('/bulk-action', 'bulkAction')->name('bulk-action');
        Route::post('/export', 'export')->name('export');
        Route::patch('/{customer}/status', 'updateStatus')->name('update-status');
    });

    // Customer Interactions (nested under a customer)
    Route::resource('customers.interactions', CustomerInteractionController::class);

    // Customer Documents (nested under a customer)
    Route::controller(CustomerDocumentController::class)->prefix('customers/{customer}/documents')->name('customers.documents.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{document}/download', 'download')->name('download');
        Route::delete('/{document}', 'destroy')->name('destroy');
    });

    // Customer Groups
    Route::resource('customer-groups', CustomerGroupController::class);

    /*
    |--------------------------------------------------------------------------
    | Placeholder & Static Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/reports', fn () => view('reports.index'))->name('reports.index');
    Route::get('/settings', fn () => view('settings.index'))->name('settings.index');
});

/*
|--------------------------------------------------------------------------
| API Routes (for AJAX calls)
|--------------------------------------------------------------------------
|
| These routes are intended for asynchronous requests from the frontend.
|
*/
Route::middleware(['auth', 'verified'])->prefix('api')->name('api.')->group(function () {
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
    Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::get('/customers/quick-stats', [CustomerController::class, 'quickStats'])->name('customers.quick-stats');
    Route::get('/customers/{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('customers.stats');
});
