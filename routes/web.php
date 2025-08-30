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
    ExpenseController,
    ExpenseCategoryController,
    CategoryController,
    BankReportController,
    BankDepositController,
    BankAccountController,
    BankReconciliationController,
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

// Root redirect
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
    // Root redirects
    Route::get('/home', fn() => redirect()->route('dashboard'));

    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard Routes
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/chart', [DashboardController::class, 'getSalesChart'])->name('chart');
        Route::get('/stats', [DashboardController::class, 'getQuickStats'])->name('stats');
    });

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Placeholder Routes for Header Navigation
    Route::get('/reports', fn() => view('reports.index'))->name('reports.index');
    Route::get('/settings', fn() => view('settings.index'))->name('settings.index');

    // Product Routes (with special routes first)
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('trashed', [ProductController::class, 'trashed'])->name('trashed');
        Route::post('{product}/restore', [ProductController::class, 'restore'])->name('restore')->withTrashed();
        Route::delete('{product}/force-delete', [ProductController::class, 'forceDelete'])->name('forceDelete')->withTrashed();
        Route::post('{product}/sell', [ProductController::class, 'sell'])->name('sell');
    });
    Route::resource('products', ProductController::class);

    // =====================================================================

    // Category Routes
    Route::resource('categories', CategoryController::class);

    // Sales Routes
    Route::prefix('sales')->name('sales.')->group(function () {
        // This route is used by the sales creation page for product search.
        Route::get('search-products', [SaleController::class, 'searchProducts'])->name('searchProducts');
        Route::get('test-api', [SaleController::class, 'testApi'])->name('testApi');

        // Export routes
        Route::get('export/pdf', [SaleController::class, 'exportPdf'])->name('export.pdf');

        // Sales Returns (nested)
        Route::prefix('returns')->name('returns.')->group(function () {
            // Special routes first
            Route::get('create', [SaleReturnController::class, 'create'])->name('create');
            Route::get('pending', [SaleReturnController::class, 'pending'])->name('pending');
            Route::get('reports', [SaleReturnController::class, 'reports'])->name('reports');

            // API routes
            Route::get('ajax/sale/{sale}', [SaleReturnController::class, 'getSaleDetails'])->name('getSaleDetails');
            Route::get('api/statistics', [SaleReturnController::class, 'getReturnStatistics'])->name('api.statistics');
            
            // CRUD routes
            Route::get('/', [SaleReturnController::class, 'index'])->name('index');
            Route::post('/', [SaleReturnController::class, 'store'])->name('store');
            Route::get('{return}', [SaleReturnController::class, 'show'])->name('show');
            Route::patch('{return}/status', [SaleReturnController::class, 'updateStatus'])->name('updateStatus');
        });

        // Sales CRUD routes
        Route::get('create', [SaleController::class, 'create'])->name('create');
        Route::get('/', [SaleController::class, 'index'])->name('index');
        Route::post('/', [SaleController::class, 'store'])->name('store');
        Route::get('{sale}/edit', [SaleController::class, 'edit'])->name('edit');
        Route::get('{sale}', [SaleController::class, 'show'])->name('show');
        Route::put('{sale}', [SaleController::class, 'update'])->name('update');
        Route::delete('{sale}', [SaleController::class, 'destroy'])->name('destroy');
    });

    // Routes pour les dépenses
    Route::prefix('expenses')->name('expenses.')->group(function () {
        // Routes spéciales d'abord
        Route::get('reports/monthly', [ExpenseController::class, 'monthlyReport'])->name('reports.monthly');
        Route::get('reports/category', [ExpenseController::class, 'categoryReport'])->name('reports.category');
        Route::get('reports/yearly', [ExpenseController::class, 'yearlyReport'])->name('reports.yearly');
        
        // Routes d'export
        Route::get('export/excel', [ExpenseController::class, 'exportExcel'])->name('export.excel');
        Route::get('export/pdf', [ExpenseController::class, 'exportPdf'])->name('export.pdf');
        
        // Routes API
        Route::get('api/stats', [ExpenseController::class, 'getStats'])->name('api.stats');
        
        // Routes CRUD
        Route::get('/', [ExpenseController::class, 'index'])->name('index');
        Route::get('create', [ExpenseController::class, 'create'])->name('create');
        Route::post('/', [ExpenseController::class, 'store'])->name('store');
        Route::get('{expense}', [ExpenseController::class, 'show'])->name('show');
        Route::get('{expense}/edit', [ExpenseController::class, 'edit'])->name('edit');
        Route::put('{expense}', [ExpenseController::class, 'update'])->name('update');
        Route::delete('{expense}', [ExpenseController::class, 'destroy'])->name('destroy');
    });

    // Routes pour les catégories de dépenses
    Route::prefix('expense-categories')->name('expense-categories.')->group(function () {
        // Routes spéciales
        Route::patch('{expenseCategory}/toggle-status', [ExpenseCategoryController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('api', [ExpenseCategoryController::class, 'apiIndex'])->name('api.index');
        Route::get('{expenseCategory}/stats', [ExpenseCategoryController::class, 'getStats'])->name('stats');
        
        // Routes CRUD
        Route::get('/', [ExpenseCategoryController::class, 'index'])->name('index');
        Route::get('create', [ExpenseCategoryController::class, 'create'])->name('create');
        Route::post('/', [ExpenseCategoryController::class, 'store'])->name('store');
        Route::get('{expenseCategory}', [ExpenseCategoryController::class, 'show'])->name('show');
        Route::get('{expenseCategory}/edit', [ExpenseCategoryController::class, 'edit'])->name('edit');
        Route::put('{expenseCategory}', [ExpenseCategoryController::class, 'update'])->name('update');
        Route::delete('{expenseCategory}', [ExpenseCategoryController::class, 'destroy'])->name('destroy');
    });

    // Routes pour la gestion bancaire
    Route::prefix('banking')->name('banking.')->group(function () {
        // Versements
        Route::prefix('deposits')->name('deposits.')->group(function () {
            Route::get('/', [BankDepositController::class, 'index'])->name('index');
            Route::get('/create', [BankDepositController::class, 'create'])->name('create');
            Route::post('/', [BankDepositController::class, 'store'])->name('store');
            Route::get('/{id}', [BankDepositController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [BankDepositController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BankDepositController::class, 'update'])->name('update');
            Route::delete('/{id}', [BankDepositController::class, 'destroy'])->name('destroy');
        });
        
        // Comptes bancaires
        Route::prefix('accounts')->name('accounts.')->group(function () {
            Route::get('/', [BankAccountController::class, 'index'])->name('index');
            Route::get('/create', [BankAccountController::class, 'create'])->name('create');
            Route::post('/', [BankAccountController::class, 'store'])->name('store');
            Route::get('/{id}', [BankAccountController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [BankAccountController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BankAccountController::class, 'update'])->name('update');
            Route::delete('/{id}', [BankAccountController::class, 'destroy'])->name('destroy');
        });
        
        // Réconciliation bancaire
        Route::prefix('reconciliation')->name('reconciliation.')->group(function () {
            Route::get('/', [BankReconciliationController::class, 'index'])->name('index');
            Route::get('/history', [BankReconciliationController::class, 'history'])->name('history');
            Route::get('/{id}', [BankReconciliationController::class, 'show'])->name('show');
            Route::post('/process', [BankReconciliationController::class, 'process'])->name('process');
            Route::post('/import', [BankReconciliationController::class, 'importStatement'])->name('import');
            Route::get('/export/{id}', [BankReconciliationController::class, 'export'])->name('export');
            Route::delete('/{id}', [BankReconciliationController::class, 'destroy'])->name('destroy');
            Route::post('/auto-match', [BankReconciliationController::class, 'autoMatch'])->name('auto-match');
            Route::post('/', [BankReconciliationController::class, 'store'])->name('store');
        });
        
        // Rapports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/cashflow', [BankReportController::class, 'cashflow'])->name('cashflow');
            Route::get('/deposits', [BankReportController::class, 'deposits'])->name('deposits');
            Route::get('/consolidated', [BankReportController::class, 'consolidatedReport'])->name('consolidated');
            Route::get('/account/{account}', [BankReportController::class, 'showAccountReport'])->name('account');
            Route::get('/export/pdf/{account?}', [BankReportController::class, 'exportPdf'])->name('export.pdf');
        });
    });

    // Order Routes - MUST come before nested order returns to avoid conflicts
    Route::prefix('orders')->name('orders.')->group(function () {
        // Special routes first
        Route::get('export', [OrderController::class, 'export'])->name('export');

        // Standard Order CRUD
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('create', [OrderController::class, 'create'])->name('create');
        Route::post('/', [OrderController::class, 'store'])->name('store');
        Route::get('{order}', [OrderController::class, 'show'])->name('show');
        Route::get('{order}/edit', [OrderController::class, 'edit'])->name('edit');
        Route::put('{order}', [OrderController::class, 'update'])->name('update');
        Route::delete('{order}', [OrderController::class, 'destroy'])->name('destroy');

        // Order actions
        Route::patch('{order}/status', [OrderController::class, 'updateStatus'])->name('updateStatus');
        Route::post('{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::get('{order}/print', [OrderController::class, 'print'])->name('print');
        Route::post('{order}/email', [OrderController::class, 'email'])->name('email');

        // Order details route (used by returns) - fixed route name
        Route::get('{order}/details', [OrderReturnController::class, 'getOrderDetails'])->name('details');

        // Order-specific return routes (nested under specific order)
        Route::prefix('{order}/returns')->name('returns.')->group(function() {
            // Special routes first
            Route::get('pending', [OrderReturnController::class, 'pending'])->name('pending');
            
            // CRUD routes
            Route::get('/', [OrderReturnController::class, 'index'])->name('index');
            Route::get('create', [OrderReturnController::class, 'create'])->name('create');
            Route::post('/', [OrderReturnController::class, 'store'])->name('store');
            Route::get('{return}', [OrderReturnController::class, 'show'])->name('show');
            Route::get('{return}/edit', [OrderReturnController::class, 'edit'])->name('edit');
            Route::put('{return}', [OrderReturnController::class, 'update'])->name('update');
            Route::delete('{return}', [OrderReturnController::class, 'destroy'])->name('destroy');
            Route::patch('{return}/status', [OrderReturnController::class, 'updateStatus'])->name('updateStatus');
        });
    });

    // Global Order Returns Routes (separate from order-specific routes)
    Route::prefix('orders-returns')->name('orders-returns.')->group(function () {
        // Special routes first
        Route::get('create', [OrderReturnController::class, 'createGlobal'])->name('create');
        Route::get('reports', [OrderReturnController::class, 'reports'])->name('reports');
        Route::get('pending', [OrderReturnController::class, 'showGlobalPending'])->name('pending');
        Route::post('bulk-action', [OrderReturnController::class, 'bulkAction'])->name('bulk-action');
        
        // API routes
        Route::get('api/statistics', [OrderReturnController::class, 'getReturnStatistics'])->name('api.statistics');
        
        // CRUD routes
        Route::get('/', [OrderReturnController::class, 'indexAll'])->name('index');
        Route::post('/', [OrderReturnController::class, 'storeGlobal'])->name('store');
        Route::get('{return}', [OrderReturnController::class, 'showGlobal'])->name('show');
        Route::patch('{return}/status', [OrderReturnController::class, 'updateStatusGlobal'])->name('updateStatus');
    });

    // Inventory Adjustments
    Route::resource('inventory-adjustments', InventoryAdjustmentController::class)
        ->only(['create', 'store']);

    // Customer Routes
    Route::prefix('customers')->name('customers.')->group(function () {
        // Special routes first
        Route::get('import', [CustomerController::class, 'import'])->name('import');
        Route::post('import', [CustomerController::class, 'handleImport'])->name('handleImport');

        // API routes
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('search', [CustomerController::class, 'search'])->name('search');
            Route::get('quick-stats', [CustomerController::class, 'quickStats'])->name('quick-stats');
            Route::get('{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('stats');
        });

        // Bulk actions
        Route::post('bulk-action', [CustomerController::class, 'bulkAction'])->name('bulk-action');
        Route::post('export', [CustomerController::class, 'export'])->name('export');

        // Customer CRUD
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('create', [CustomerController::class, 'create'])->name('create');
        Route::post('/', [CustomerController::class, 'store'])->name('store');
        Route::get('{customer}', [CustomerController::class, 'show'])->name('show');
        Route::get('{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
        Route::put('{customer}', [CustomerController::class, 'update'])->name('update');
        Route::delete('{customer}', [CustomerController::class, 'destroy'])->name('destroy');
        Route::patch('{customer}/status', [CustomerController::class, 'updateStatus'])->name('update-status');

        // Customer Interactions (nested)
        Route::prefix('{customer}/interactions')->name('interactions.')->group(function () {
            Route::get('/', [CustomerInteractionController::class, 'index'])->name('index');
            Route::get('create', [CustomerInteractionController::class, 'create'])->name('create');
            Route::post('/', [CustomerInteractionController::class, 'store'])->name('store');
            Route::get('{interaction}', [CustomerInteractionController::class, 'show'])->name('show');
            Route::get('{interaction}/edit', [CustomerInteractionController::class, 'edit'])->name('edit');
            Route::put('{interaction}', [CustomerInteractionController::class, 'update'])->name('update');
            Route::delete('{interaction}', [CustomerInteractionController::class, 'destroy'])->name('destroy');
        });

        // Customer Documents (nested)
        Route::prefix('{customer}/documents')->name('documents.')->group(function () {
            Route::get('/', [CustomerDocumentController::class, 'index'])->name('index');
            Route::post('/', [CustomerDocumentController::class, 'store'])->name('store');
            Route::get('{document}/download', [CustomerDocumentController::class, 'download'])->name('download');
            Route::delete('{document}', [CustomerDocumentController::class, 'destroy'])->name('destroy');
        });
    });

    // Customer Groups (separate from customers)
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

    // Consolidated API Routes (for AJAX calls)
    Route::prefix('api')->name('api.')->group(function () {
        // The 'search' route was defined in two places. Consolidating here.
        Route::get('products/search', [ProductController::class, 'searchApi'])->name('products.search'); // General product search
        Route::get('products/search/sales', [SaleController::class, 'searchProducts'])->name('products.search.sales'); // Search for sales page
        // Assuming ProductController can handle suggestions. A 'getSuggestionsApi' method might be needed.
        Route::get('products/suggestions', [ProductController::class, 'getSuggestionsApi'])->name('products.suggestions');
        Route::get('dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
    });
});

// Authentication routes (Laravel Breeze)
require __DIR__.'/auth.php';