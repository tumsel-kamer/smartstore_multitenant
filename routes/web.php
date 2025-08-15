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

    // Trashed products
    Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
    Route::post('products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore')->withTrashed();
    Route::delete('products/{product}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete')->withTrashed();

    // Products
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/sell', [ProductController::class, 'sell'])->name('products.sell');

    // Sales
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::resource('/', SaleController::class)->parameters(['' => 'sale']);
        Route::get('export', [SaleController::class, 'export'])->name('export');

        // Sale Return Routes (now correctly associated with Sales)
        Route::get('returns', [SaleReturnController::class, 'index'])->name('returns.index');
        Route::get('returns/create', [SaleReturnController::class, 'create'])->name('returns.create');
        Route::post('returns', [SaleReturnController::class, 'store'])->name('returns.store');
        Route::get('returns/{return}', [SaleReturnController::class, 'show'])->name('returns.show');
        Route::patch('returns/{return}/status', [SaleReturnController::class, 'updateStatus'])->name('returns.updateStatus');
        Route::get('{sale}/details-for-return', [SaleReturnController::class, 'getSaleDetails'])->name('returns.getSaleDetails');
    });

    // Categories
    Route::resource('categories', CategoryController::class);

    // Orders - Routes spécifiques en premier
    Route::get('orders/export', [OrderController::class, 'export'])->name('orders.export');
    
    // Orders - Routes resource
    Route::resource('orders', OrderController::class)->except(['edit', 'update']);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    
    // FIXED: Global Order Returns Routes - using consistent naming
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

    // API Routes (for AJAX calls)
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('products/search', [ProductController::class, 'searchApi'])->name('products.search');
    });

    Route::get('orders/{order}/details', [OrderReturnController::class, 'getOrderDetails'])->name('orders.details');

    Route::middleware(['auth', 'verified'])->group(function () {
    // In your routes/web.php file
   
    
    // ... other routes
    
    Route::get('/customers/import', [CustomerController::class, 'import'])->name('customers.import');
    Route::post('/customers/import', [CustomerController::class, 'handleImport'])->name('customers.handleImport');
    
    // Routes des clients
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
        // The following route was a duplicate, conflicted with the GET route, and pointed to the wrong controller method.
        // The correct import routes are already defined at the top level of the authenticated group.
        // Route::post('/import', [CustomerController::class, 'import'])->name('import');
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
    
    // Groupes de clients
    Route::resource('customer-groups', CustomerGroupController::class)->names([
        'index' => 'customer-groups.index',
        'create' => 'customer-groups.create',
        'store' => 'customer-groups.store',
        'show' => 'customer-groups.show',
        'edit' => 'customer-groups.edit',
        'update' => 'customer-groups.update',
        'destroy' => 'customer-groups.destroy',
    ]);
});

// Routes API pour AJAX
Route::middleware(['auth'])->prefix('api')->name('api.')->group(function () {
    Route::get('customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::get('customers/{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('customers.stats');
    Route::get('dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
});

// Routes publiques (si nécessaire)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Routes d'authentification (Laravel Breeze/Jetstream)
require __DIR__.'/auth.php';

});
