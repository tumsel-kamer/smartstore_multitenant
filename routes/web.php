<?php

use App\Http\Controllers\{
    CustomerController,
    CustomerInteractionController,
    CustomerDocumentController,
    CustomerGroupController,
    DashboardController,
    ProductController,
    ProfileController,
    InventoryAdjustmentController,
    OrderController,
    OrderReturnController,
    SaleController,
    SaleReturnController,
    CategoryController,
    Auth\AuthenticatedSessionController,
    Auth\RegisteredUserController
};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root redirect for guests - redirect to login
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// --- GUEST ROUTES ---
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
});

// --- AUTHENTICATED ROUTES ---
Route::middleware(['auth'])->group(function () {
    // Root redirect for authenticated users
    Route::get('/home', fn() => redirect()->route('dashboard'));

    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/chart', [DashboardController::class, 'getSalesChart'])->name('chart');
        Route::get('/stats', [DashboardController::class, 'getQuickStats'])->name('stats');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Placeholder Routes for Header Navigation
    Route::get('/reports', function () {
        return view('reports.index');
    })->name('reports.index');

    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings.index');

    // Trashed products - MUST come before resource routes
    Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
    Route::post('products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore')->withTrashed();
    Route::delete('products/{product}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete')->withTrashed();

    // Products
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/sell', [ProductController::class, 'sell'])->name('products.sell');

    // Sales Routes
    Route::prefix('sales')->name('sales.')->group(function () {
        // API/AJAX routes FIRST (very important for specificity)
        Route::get('api/search-products', [SaleController::class, 'searchProducts'])->name('searchProducts');
        Route::get('api/test', [SaleController::class, 'testApi'])->name('testApi');
        Route::get('export/pdf', [SaleController::class, 'exportPdf'])->name('export.pdf');

        // Sales Returns Routes - NESTED under sales
        Route::prefix('returns')->name('returns.')->group(function () {
            // Special routes FIRST (before parameterized routes)
            Route::get('create', [SaleReturnController::class, 'create'])->name('create');
            Route::get('pending', [SaleReturnController::class, 'pending'])->name('pending');
            Route::get('reports', [SaleReturnController::class, 'reports'])->name('reports');

            // API/AJAX routes for returns
            Route::get('ajax/sale/{sale}', [SaleReturnController::class, 'getSaleDetails'])->name('getSaleDetails');
            Route::get('api/statistics', [SaleReturnController::class, 'getReturnStatistics'])->name('api.statistics');
            
            // Standard CRUD routes
            Route::get('/', [SaleReturnController::class, 'index'])->name('index');
            Route::post('/', [SaleReturnController::class, 'store'])->name('store');

            // Parameterized routes LAST
            Route::get('{return}', [SaleReturnController::class, 'show'])->name('show');
            Route::patch('{return}/status', [SaleReturnController::class, 'updateStatus'])->name('updateStatus');
        });

        // Sales CRUD routes (after returns to avoid conflicts)
        Route::get('create', [SaleController::class, 'create'])->name('create');
        Route::get('/', [SaleController::class, 'index'])->name('index');
        Route::post('/', [SaleController::class, 'store'])->name('store');
        Route::get('{sale}/edit', [SaleController::class, 'edit'])->name('edit');
        Route::get('{sale}', [SaleController::class, 'show'])->name('show');
        Route::put('{sale}', [SaleController::class, 'update'])->name('update');
        Route::delete('{sale}', [SaleController::class, 'destroy'])->name('destroy');
    });

    // Categories
    Route::resource('categories', CategoryController::class);

    // Orders
    Route::get('orders/export', [OrderController::class, 'export'])->name('orders.export');
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/create', [OrderController::class, 'create'])->name('create');
        Route::post('/', [OrderController::class, 'store'])->name('store');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::get('/{order}/edit', [OrderController::class, 'edit'])->name('edit');
        Route::put('/{order}', [OrderController::class, 'update'])->name('update');
        Route::delete('/{order}', [OrderController::class, 'destroy'])->name('destroy');
        Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])->name('updateStatus');
        Route::post('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::get('/{order}/print', [OrderController::class, 'print'])->name('print');
        Route::post('/{order}/email', [OrderController::class, 'email'])->name('email');
        Route::get('/{order}/details', [OrderReturnController::class, 'getOrderDetails'])->name('details');
    });

    // Order Returns
    Route::prefix('order-returns')->name('order-returns.')->group(function () {
        Route::get('/', [OrderReturnController::class, 'indexAll'])->name('index');
        Route::get('/create', [OrderReturnController::class, 'create'])->name('create');
        Route::post('/', [OrderReturnController::class, 'store'])->name('store');
        Route::get('/{return}', [OrderReturnController::class, 'showGlobal'])->name('show');
        Route::patch('/{return}/status', [OrderReturnController::class, 'updateStatusGlobal'])->name('updateStatus');
        Route::get('/order/{order}/details', [OrderReturnController::class, 'getOrderDetails'])->name('getOrderDetails');
    });

    // Order Returns - Specific to order (nested routes)
    Route::prefix('orders/{order}/returns')->name('orders.returns.')->group(function() {
        Route::get('/', [OrderReturnController::class, 'index'])->name('index');
        Route::get('/{return}', [OrderReturnController::class, 'show'])->name('show');
        Route::post('/', [OrderReturnController::class, 'store'])->name('store');
        Route::patch('/{return}/status', [OrderReturnController::class, 'updateStatus'])->name('updateStatus');
    });

    // Inventory Adjustment Routes
    Route::resource('inventory-adjustments', InventoryAdjustmentController::class)->only(['create', 'store']);

    // Customer Import Routes (must be before resource routes)
    Route::get('/customers/import', [CustomerController::class, 'import'])->name('customers.import');
    Route::post('/customers/import', [CustomerController::class, 'handleImport'])->name('customers.handleImport');

    // Customer Routes - FIXED STRUCTURE
    Route::prefix('customers')->name('customers.')->group(function () {
        // CRUD principal
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/create', [CustomerController::class, 'create'])->name('create');
        Route::post('/', [CustomerController::class, 'store'])->name('store');
        Route::get('/{customer}', [CustomerController::class, 'show'])->name('show');
        Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
        Route::put('/{customer}', [CustomerController::class, 'update'])->name('update');
        Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('destroy');

        // Actions spécialisées
        Route::post('/bulk-action', [CustomerController::class, 'bulkAction'])->name('bulk-action');
        Route::post('/export', [CustomerController::class, 'export'])->name('export');
        Route::get('/api/search', [CustomerController::class, 'search'])->name('search');
        Route::get('/api/quick-stats', [CustomerController::class, 'quickStats'])->name('quick-stats');
        Route::patch('/{customer}/status', [CustomerController::class, 'updateStatus'])->name('update-status');

        // Interactions
        Route::prefix('{customer}/interactions')->name('interactions.')->group(function () {
            Route::get('/', [CustomerInteractionController::class, 'index'])->name('index');
            Route::get('/create', [CustomerInteractionController::class, 'create'])->name('create');
            Route::post('/', [CustomerInteractionController::class, 'store'])->name('store');
            Route::get('/{interaction}', [CustomerInteractionController::class, 'show'])->name('show');
            Route::get('/{interaction}/edit', [CustomerInteractionController::class, 'edit'])->name('edit');
            Route::put('/{interaction}', [CustomerInteractionController::class, 'update'])->name('update');
            Route::delete('/{interaction}', [CustomerInteractionController::class, 'destroy'])->name('destroy');
        });

        // Documents
        Route::prefix('{customer}/documents')->name('documents.')->group(function () {
            Route::get('/', [CustomerDocumentController::class, 'index'])->name('index');
            Route::post('/', [CustomerDocumentController::class, 'store'])->name('store');
            Route::get('/{document}/download', [CustomerDocumentController::class, 'download'])->name('download');
            Route::delete('/{document}', [CustomerDocumentController::class, 'destroy'])->name('destroy');
        });
    });

    // Customer Groups - FIXED to be separate from nested customer routes
    Route::resource('customer-groups', CustomerGroupController::class)
        ->parameters(['customer-groups' => 'customerGroup'])
        ->names([
            'index' => 'customers.groups.index',
            'create' => 'customers.groups.create',
            'store' => 'customers.groups.store',
            'show' => 'customers.groups.show',
            'edit' => 'customers.groups.edit',
            'update' => 'customers.groups.update',
            'destroy' => 'customers.groups.destroy',
        ]);

    // API Routes (for AJAX calls) - REGROUPÉES
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('products/search', [ProductController::class, 'searchApi'])->name('products.search');
        Route::get('customers/search', [CustomerController::class, 'search'])->name('customers.search');
        Route::get('customers/{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('customers.stats');
        Route::get('dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
    });
});

// Authentication routes (Laravel Breeze)
require __DIR__.'/auth.php';