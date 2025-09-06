<?php

use App\Http\Controllers\{
    BankAccountController,
    BankDepositController,
    BankReconciliationController,
    BankReportController,
    CategoryController,
    CustomerController,
    CustomerDocumentController,
    CustomerGroupController,
    CustomerInteractionController,
    DashboardController,
    ExpenseCategoryController,
    ExpenseController,
    InventoryAdjustmentController,
    OrderController,
    OrderReturnController,
    ProductController,
    ProfileController,
    RolePermissionController,
    SaleController,
    SaleReturnController,
    Auth\AuthenticatedSessionController,
    Auth\RegisteredUserController,
    Admin\UserController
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

// --- AUTHENTICATED ROUTES ---
Route::middleware(['auth'])->group(function () {
    // Root redirects
    Route::get('/home', fn() => redirect()->route('dashboard'));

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

    // Product Routes
    Route::prefix('products')->name('products.')->middleware('can:gerer-produits')->group(function () {
        Route::get('trashed', [ProductController::class, 'trashed'])->name('trashed');
        Route::post('{product}/restore', [ProductController::class, 'restore'])
            ->name('restore')
            ->withTrashed();
        Route::delete('{product}/force-delete', [ProductController::class, 'forceDelete'])
            ->name('forceDelete')
            ->withTrashed();
        Route::post('{product}/sell', [ProductController::class, 'sell'])->name('sell');
    });
    Route::resource('products', ProductController::class);

    // Category Routes
    Route::resource('categories', CategoryController::class)->middleware('can:gerer-produits');

    // Sales Routes
    Route::prefix('sales')->name('sales.')->middleware('can:gerer-ventes')->group(function () {
        // API routes
        Route::get('{sale}/receipt', [SaleController::class, 'generateReceipt'])->name('receipt'); // ← FIXED
        Route::get('search-products', [SaleController::class, 'searchProducts'])->name('search-products');
        // ADD THIS LINE - Quote generation route
        Route::post('generate-quote', [SaleController::class, 'generateQuote'])->name('generateQuote');
        
        // Export routes
        Route::get('export/pdf', [SaleController::class, 'exportPdf'])->name('export.pdf');

        // Sales Returns (nested)
        Route::prefix('returns')->name('returns.')->group(function () {
            // Special routes
            Route::get('pending', [SaleReturnController::class, 'pending'])->name('pending');
            Route::get('reports', [SaleReturnController::class, 'reports'])->name('reports');

            // API routes
            Route::get('ajax/sale/{sale}', [SaleReturnController::class, 'getSaleDetails'])
                ->name('getSaleDetails');
            Route::get('api/statistics', [SaleReturnController::class, 'getReturnStatistics'])
                ->name('api.statistics');
            
            // CRUD routes
            Route::get('/', [SaleReturnController::class, 'index'])->name('index');
            Route::get('create', [SaleReturnController::class, 'create'])->name('create');
            Route::post('/', [SaleReturnController::class, 'store'])->name('store');
            Route::get('{return}', [SaleReturnController::class, 'show'])->name('show');
            Route::patch('{return}/status', [SaleReturnController::class, 'updateStatus'])
                ->name('updateStatus');
        });

        // Sales CRUD routes
        Route::get('/', [SaleController::class, 'index'])->name('index');
        Route::get('create', [SaleController::class, 'create'])->name('create');
        Route::post('/', [SaleController::class, 'store'])->name('store');
        Route::get('{sale}', [SaleController::class, 'show'])->name('show');
        Route::get('{sale}/edit', [SaleController::class, 'edit'])->name('edit');
        Route::put('{sale}', [SaleController::class, 'update'])->name('update');
        Route::delete('{sale}', [SaleController::class, 'destroy'])->name('destroy');
    });

    // Expense Routes
    Route::prefix('expenses')->name('expenses.')->middleware('can:gerer-depenses')->group(function () {
        // Special routes
        Route::get('{expense}/download-proof', [ExpenseController::class, 'downloadProof'])
            ->name('download-proof');

        // Report routes
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('monthly', [ExpenseController::class, 'monthlyReport'])->name('monthly');
            Route::get('category', [ExpenseController::class, 'categoryReport'])->name('category');
            Route::get('yearly', [ExpenseController::class, 'yearlyReport'])->name('yearly');
        });

        // Export routes
        Route::prefix('export')->name('export.')->group(function () {
            Route::get('pdf', [ExpenseController::class, 'exportPdf'])->name('pdf');
            Route::get('excel', [ExpenseController::class, 'exportExcel'])->name('excel');
        });

        // API routes
        Route::get('api/stats', [ExpenseController::class, 'getStats'])->name('api.stats');

        // CRUD routes
        Route::get('/', [ExpenseController::class, 'index'])->name('index');
        Route::get('create', [ExpenseController::class, 'create'])->name('create');
        Route::post('/', [ExpenseController::class, 'store'])->name('store');
        Route::get('{expense}', [ExpenseController::class, 'show'])->name('show');
        Route::get('{expense}/edit', [ExpenseController::class, 'edit'])->name('edit');
        Route::put('{expense}', [ExpenseController::class, 'update'])->name('update');
        Route::delete('{expense}', [ExpenseController::class, 'destroy'])->name('destroy');
    });

    // Expense Categories Routes
    Route::prefix('expense-categories')->name('expense-categories.')->middleware('can:gerer-depenses')->group(function () {
        // Special routes
        Route::patch('{expenseCategory}/toggle-status', [ExpenseCategoryController::class, 'toggleStatus'])
            ->name('toggle-status');
        Route::get('{expenseCategory}/stats', [ExpenseCategoryController::class, 'getStats'])
            ->name('stats');

        // API routes
        Route::get('api', [ExpenseCategoryController::class, 'apiIndex'])->name('api.index');

        // CRUD routes
        Route::get('/', [ExpenseCategoryController::class, 'index'])->name('index');
        Route::get('create', [ExpenseCategoryController::class, 'create'])->name('create');
        Route::post('/', [ExpenseCategoryController::class, 'store'])->name('store');
        Route::get('{expenseCategory}', [ExpenseCategoryController::class, 'show'])->name('show');
        Route::get('{expenseCategory}/edit', [ExpenseCategoryController::class, 'edit'])->name('edit');
        Route::put('{expenseCategory}', [ExpenseCategoryController::class, 'update'])->name('update');
        Route::delete('{expenseCategory}', [ExpenseCategoryController::class, 'destroy'])->name('destroy');
    });

    // Banking Routes
    Route::prefix('banking')->name('banking.')->middleware('can:voir-rapports-financiers')->group(function () {
        // Bank Deposits
        Route::resource('deposits', BankDepositController::class, [
            'parameters' => ['deposits' => 'id']
        ]);

        // Bank Accounts
        Route::resource('accounts', BankAccountController::class, [
            'parameters' => ['accounts' => 'id']
        ]);

        // Bank Reconciliation
        Route::prefix('reconciliation')->name('reconciliation.')->group(function () {
            // Special routes
            Route::get('history', [BankReconciliationController::class, 'history'])->name('history');
            Route::post('process', [BankReconciliationController::class, 'process'])->name('process');
            Route::post('import', [BankReconciliationController::class, 'importStatement'])->name('import');
            Route::post('auto-match', [BankReconciliationController::class, 'autoMatch'])->name('auto-match');
            Route::get('export/{id}', [BankReconciliationController::class, 'export'])->name('export');

            // CRUD routes
            Route::get('/', [BankReconciliationController::class, 'index'])->name('index');
            Route::post('/', [BankReconciliationController::class, 'store'])->name('store');
            Route::get('{id}', [BankReconciliationController::class, 'show'])->name('show');
            Route::delete('{id}', [BankReconciliationController::class, 'destroy'])->name('destroy');
        });

        // Bank Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('cashflow', [BankReportController::class, 'cashflow'])->name('cashflow');
            Route::get('deposits', [BankReportController::class, 'deposits'])->name('deposits');
            Route::get('consolidated', [BankReportController::class, 'consolidatedReport'])->name('consolidated');
            Route::get('account/{account}', [BankReportController::class, 'showAccountReport'])->name('account');
            Route::get('export/pdf/{account?}', [BankReportController::class, 'exportPdf'])->name('export.pdf');
        });
    });

    // Order Routes
    Route::prefix('orders')->name('orders.')->group(function () {
        // Special routes
        Route::get('export', [OrderController::class, 'export'])->name('export');
        Route::get('{order}/details', [OrderReturnController::class, 'getOrderDetails'])->name('details');

        // Order actions
        Route::patch('{order}/status', [OrderController::class, 'updateStatus'])->name('updateStatus');
        Route::post('{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::get('{order}/print', [OrderController::class, 'print'])->name('print');
        Route::post('{order}/email', [OrderController::class, 'email'])->name('email');

        // Order-specific return routes - FIXED NAMING
        Route::prefix('{order}/returns')->name('returns.')->group(function() {
            Route::get('pending', [OrderReturnController::class, 'pending'])->name('pending');
            Route::get('/', [OrderReturnController::class, 'index'])->name('index');
            Route::get('create', [OrderReturnController::class, 'create'])->name('create');
            Route::post('/', [OrderReturnController::class, 'store'])->name('store');
            Route::get('{return}', [OrderReturnController::class, 'show'])->name('show');
            Route::get('{return}/edit', [OrderReturnController::class, 'edit'])->name('edit');
            Route::put('{return}', [OrderReturnController::class, 'update'])->name('update');
            Route::delete('{return}', [OrderReturnController::class, 'destroy'])->name('destroy');
            Route::patch('{return}/status', [OrderReturnController::class, 'updateStatus'])
                ->name('updateStatus');
        });

        // Standard Order CRUD
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('create', [OrderController::class, 'create'])->name('create');
        Route::post('/', [OrderController::class, 'store'])->name('store');
        Route::get('{order}', [OrderController::class, 'show'])->name('show');
        Route::get('{order}/edit', [OrderController::class, 'edit'])->name('edit');
        Route::put('{order}', [OrderController::class, 'update'])->name('update');
        Route::delete('{order}', [OrderController::class, 'destroy'])->name('destroy');
    });

    // Global Order Returns Routes - RENAMED FOR CLARITY
    Route::prefix('order-returns')->name('order-returns.')->group(function () {
        // Special routes
        Route::get('pending', [OrderReturnController::class, 'showGlobalPending'])->name('pending');
        Route::get('reports', [OrderReturnController::class, 'reports'])->name('reports');
        Route::post('bulk-action', [OrderReturnController::class, 'bulkAction'])->name('bulk-action');

        // API routes
        Route::get('api/statistics', [OrderReturnController::class, 'getReturnStatistics'])
            ->name('api.statistics');

        // CRUD routes
        Route::get('/', [OrderReturnController::class, 'indexAll'])->name('index');
        Route::get('create', [OrderReturnController::class, 'createGlobal'])->name('create');
        Route::post('/', [OrderReturnController::class, 'storeGlobal'])->name('store');
        Route::get('{return}', [OrderReturnController::class, 'showGlobal'])->name('show');
        Route::patch('{return}/status', [OrderReturnController::class, 'updateStatusGlobal'])
            ->name('updateStatus');
    });

    // Inventory Adjustments
    Route::resource('inventory-adjustments', InventoryAdjustmentController::class)
        ->only(['create', 'store']);

    // Customer Routes
    Route::prefix('customers')->name('customers.')->middleware('can:gerer-clients')->group(function () {
        // Special routes
        Route::get('import', [CustomerController::class, 'import'])->name('import');
        Route::post('import', [CustomerController::class, 'handleImport'])->name('handleImport');
        Route::post('bulk-action', [CustomerController::class, 'bulkAction'])->name('bulk-action');
        Route::post('export', [CustomerController::class, 'export'])->name('export');

        // API routes
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('search', [CustomerController::class, 'search'])->name('search');
            Route::get('quick-stats', [CustomerController::class, 'quickStats'])->name('quick-stats');
            Route::get('{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('stats');
        });

        // Customer status update
        Route::patch('{customer}/status', [CustomerController::class, 'updateStatus'])
            ->name('update-status');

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
            Route::get('{document}/download', [CustomerDocumentController::class, 'download'])
                ->name('download');
            Route::delete('{document}', [CustomerDocumentController::class, 'destroy'])->name('destroy');
        });

        // Standard Customer CRUD
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('create', [CustomerController::class, 'create'])->name('create');
        Route::post('/', [CustomerController::class, 'store'])->name('store');
        Route::get('{customer}', [CustomerController::class, 'show'])->name('show');
        Route::get('{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
        Route::put('{customer}', [CustomerController::class, 'update'])->name('update');
        Route::delete('{customer}', [CustomerController::class, 'destroy'])->name('destroy');
    });

    // Customer Groups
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

    // --- ADMINISTRATION ROUTES ---
    Route::prefix('admin')->name('admin.')->middleware('can:gerer-utilisateurs')->group(function () {
        // Roles & Permissions Routes
        Route::get('roles', [RolePermissionController::class, 'index'])->name('roles.index');

        // Role-specific routes
        Route::post('roles', [RolePermissionController::class, 'storeRole'])->name('roles.store');
        Route::put('roles/{role}', [RolePermissionController::class, 'update'])->name('roles.update');
        Route::delete('roles/{role}', [RolePermissionController::class, 'destroyRole'])->name('roles.destroy');

        // Permission-specific routes
        Route::post('permissions', [RolePermissionController::class, 'storePermission'])->name('permissions.store');
        Route::delete('permissions/{permission}', [RolePermissionController::class, 'destroyPermission'])->name('permissions.destroy');

        // ======= USER MANAGEMENT ROUTES =======
        Route::prefix('users')->name('users.')->group(function () {
            // Export route - ADD THIS ROUTE
            Route::get('export', [UserController::class, 'export'])->name('export');
            
            // Standard CRUD routes
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('{user}', [UserController::class, 'show'])->name('show');
            Route::get('{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('{user}', [UserController::class, 'update'])->name('update');
            Route::delete('{user}', [UserController::class, 'destroy'])->name('destroy');
            Route::patch('{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
            Route::patch('{user}/toggle-email-verification', [UserController::class, 'toggleEmailVerification'])->name('toggle-email-verification');
        });
        // ==========================================
    });

    // Consolidated API Routes
    Route::prefix('api')->name('api.')->group(function () {
        // Product search routes
        Route::get('products/search', [ProductController::class, 'searchApi'])->name('products.search');
        Route::get('products/search/sales', [SaleController::class, 'searchProducts'])
            ->name('products.search.sales');
        Route::get('products/suggestions', [ProductController::class, 'getSuggestionsApi'])
            ->name('products.suggestions');
        
        // Dashboard stats
        Route::get('dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
        
        // Order details API - FIXED
        Route::get('orders/{order}/details', [OrderReturnController::class, 'getOrderDetails'])
            ->name('orders.details');
    });
});

// Authentication routes (Laravel Breeze)
require __DIR__.'/auth.php';