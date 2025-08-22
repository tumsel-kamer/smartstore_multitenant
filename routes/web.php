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
    // Sales Routes
    Route::get('sales/export/pdf', [SaleController::class, 'exportPdf'])->name('sales.export.pdf');
    Route::resource('sales', SaleController::class);

    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard
    Route::get('/dashboard', DashboardController::class)->middleware(['auth'])->name('dashboard');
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

    // Replace the existing Sales Returns section in your web.php with this:

    // Sales - STRUCTURE CORRIGÉE
    Route::prefix('sales')->name('sales.')->group(function () {
        // Routes API/AJAX en PREMIER (très important)
        Route::get('api/search-products', [SaleController::class, 'searchProducts'])->name('searchProducts');
        Route::get('api/test', [SaleController::class, 'testApi'])->name('testApi');
        Route::get('sales/export/pdf', [SaleController::class, 'exportPdf'])->name('sales.export.pdf');

    // Sales Returns Routes - INSIDE sales prefix
    Route::prefix('returns')->name('returns.')->group(function () {
        Route::get('/', [SaleReturnController::class, 'index'])->name('index');
        Route::get('/create', [SaleReturnController::class, 'create'])->name('create');
        Route::post('/', [SaleReturnController::class, 'store'])->name('store');
        Route::get('/{return}', [SaleReturnController::class, 'show'])->name('show');
        Route::patch('/{return}/status', [SaleReturnController::class, 'updateStatus'])->name('updateStatus');
    });
    
    Route::get('{sale}/details-for-return', [SaleReturnController::class, 'getSaleDetails'])->name('returns.getSaleDetails');
    
    // Routes CRUD classiques for Sales
    Route::get('/', [SaleController::class, 'index'])->name('index');
    Route::get('create', [SaleController::class, 'create'])->name('create');
    Route::post('/', [SaleController::class, 'store'])->name('store');
    Route::get('{sale}', [SaleController::class, 'show'])->name('show');
    Route::get('{sale}/edit', [SaleController::class, 'edit'])->name('edit');
    Route::put('{sale}', [SaleController::class, 'update'])->name('update');
    Route::delete('{sale}', [SaleController::class, 'destroy'])->name('destroy');
});
    // Categories
    Route::resource('categories', CategoryController::class);

    // Orders - Routes spécifiques en premier
    Route::get('orders/export', [OrderController::class, 'export'])->name('orders.export');
    
    // Orders - Routes resource
    // Order management routes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/create', [OrderController::class, 'create'])->name('create');
        Route::post('/', [OrderController::class, 'store'])->name('store');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
        Route::put('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
        
        // AJAX routes for order management
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
        
        // Additional utility routes (implement these methods in your controller as needed)
        Route::get('orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');
        Route::post('orders/{order}/email', [OrderController::class, 'email'])->name('orders.email');
    });
    
    // Global Order Returns Routes - using consistent naming
    Route::get('order-returns', [OrderReturnController::class, 'indexAll'])->name('order-returns.index');
    Route::get('order-returns/create', [OrderReturnController::class, 'create'])->name('order-returns.create');
    Route::post('order-returns', [OrderReturnController::class, 'store'])->name('order-returns.store');
    Route::get('order-returns/{return}', [OrderReturnController::class, 'showGlobal'])->name('order-returns.show');
    Route::patch('order-returns/{return}/status', [OrderReturnController::class, 'updateStatusGlobal'])->name('order-returns.updateStatus');
    Route::get('order-returns/order/{order}/details', [OrderReturnController::class, 'getOrderDetails'])->name('order-returns.getOrderDetails');

    // Order Returns - Specific to order (nested routes)
    Route::prefix('orders/{order}/returns')->name('orders.returns.')->group(function() {
        Route::get('/', [OrderReturnController::class, 'index'])->name('index');
        Route::get('/{return}', [OrderReturnController::class, 'show'])->name('show');
        Route::post('/', [OrderReturnController::class, 'store'])->name('store');
        Route::patch('/{return}/status', [OrderReturnController::class, 'updateStatus'])->name('updateStatus');
    });

    // Inventory Adjustment Routes
    Route::resource('inventory-adjustments', InventoryAdjustmentController::class)->only(['create', 'store']);

    Route::get('orders/{order}/details', [OrderReturnController::class, 'getOrderDetails'])->name('orders.details');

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