<?php

use App\Http\Controllers\{
    Admin\BlockedIpController,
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

// Authentication routes (Laravel Breeze) - moved to top for clarity
require __DIR__.'/auth.php';

// --- AUTHENTICATED ROUTES ---
Route::middleware(['auth', 'block.suspicious.ips', 'role.rate.limit'])->group(function () {
    
    // Root redirects
    Route::get('/home', fn() => redirect()->route('dashboard'));

    // Dashboard Routes
    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard')
        ->middleware(['audit.access:dashboard', 'can:voir-tableau-bord']);
        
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

    // === PRODUCT MANAGEMENT ===
    Route::prefix('products')->name('products.')->middleware('can:gerer-produits')->group(function () {
        // Special routes
        Route::get('trashed', [ProductController::class, 'trashed'])->name('trashed');
        Route::post('{product}/restore', [ProductController::class, 'restore'])
            ->name('restore')
            ->withTrashed();
        Route::delete('{product}/force-delete', [ProductController::class, 'forceDelete'])
            ->name('forceDelete')
            ->withTrashed();
        Route::post('{product}/sell', [ProductController::class, 'sell'])->name('sell');
        Route::post('{product}/adjust-stock', [ProductController::class, 'adjustStock'])
            ->name('adjust-stock')
            ->middleware(['can:gerer-stock-produits', 'audit.access:stock_adjustment']);
            
        // Standard CRUD routes
        Route::get('/', [ProductController::class, 'index'])
            ->name('index')
            ->middleware(['resource.permission:produits,voir']);
        Route::get('create', [ProductController::class, 'create'])
            ->name('create')
            ->middleware(['can:creer-produits']);
        Route::post('/', [ProductController::class, 'store'])
            ->name('store')
            ->middleware(['can:creer-produits', 'audit.access:product_creation']);
        Route::get('{product}', [ProductController::class, 'show'])->name('show');
        Route::get('{product}/edit', [ProductController::class, 'edit'])
            ->name('edit')
            ->middleware(['ownership:Product,user_id,modifier-produits']);
        Route::put('{product}', [ProductController::class, 'update'])
            ->name('update')
            ->middleware(['ownership:Product,user_id,modifier-produits', 'audit.access:product_modification']);
        Route::delete('{product}', [ProductController::class, 'destroy'])
            ->name('destroy')
            ->middleware(['ownership:Product,user_id,supprimer-produits', 'critical.action.monitor:delete']);
    });

    // Category Routes
    Route::resource('categories', CategoryController::class)->middleware('can:gerer-produits');

    // === SALES MANAGEMENT ===
    Route::prefix('sales')->name('sales.')->middleware('can:gerer-ventes')->group(function () {
        // Special routes
        Route::get('{sale}/receipt', [SaleController::class, 'generateReceipt'])->name('receipt');
        Route::get('search-products', [SaleController::class, 'searchProducts'])->name('search-products');
        Route::post('generate-quote', [SaleController::class, 'generateQuote'])->name('generateQuote');
        Route::get('export/pdf', [SaleController::class, 'exportPdf'])->name('export.pdf');
        Route::post('{sale}/apply-discount', [SaleController::class, 'applyDiscount'])
            ->name('apply-discount')
            ->middleware(['ownership:Sale,user_id,appliquer-remises-ventes']);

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

        // Standard CRUD routes
        Route::get('/', [SaleController::class, 'index'])
            ->name('index')
            ->middleware(['resource.permission:ventes,voir']);
        Route::get('create', [SaleController::class, 'create'])
            ->name('create')
            ->middleware(['can:creer-ventes']);
        Route::post('/', [SaleController::class, 'store'])
            ->name('store')
            ->middleware(['can:creer-ventes', 'audit.access:sale_creation']);
        Route::get('{sale}', [SaleController::class, 'show'])
            ->name('show')
            ->middleware(['ownership:Sale,user_id,voir-ventes']);
        Route::get('{sale}/edit', [SaleController::class, 'edit'])
            ->name('edit')
            ->middleware(['ownership:Sale,user_id,modifier-ventes', 'time.permission:modifier-ventes,24']);
        Route::put('{sale}', [SaleController::class, 'update'])
            ->name('update')
            ->middleware(['ownership:Sale,user_id,modifier-ventes', 'time.permission:modifier-ventes,24', 'audit.access:sale_modification']);
        Route::delete('{sale}', [SaleController::class, 'destroy'])
            ->name('destroy')
            ->middleware(['ownership:Sale,user_id,supprimer-ventes', 'critical.action.monitor:delete']);
    });

    // === EXPENSE MANAGEMENT ===
    Route::prefix('expenses')->name('expenses.')->middleware('can:gerer-depenses')->group(function () {
        // Special routes
        Route::get('{expense}/download-proof', [ExpenseController::class, 'downloadProof'])
            ->name('download-proof');
        Route::patch('{expense}/approve', [ExpenseController::class, 'approve'])
            ->name('approve')
            ->middleware(['can:approuver-depenses', 'critical.action.monitor:approval']);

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

        // Standard CRUD routes
        Route::get('/', [ExpenseController::class, 'index'])
            ->name('index')
            ->middleware(['resource.permission:depenses,voir']);
        Route::get('create', [ExpenseController::class, 'create'])
            ->name('create')
            ->middleware(['can:creer-depenses,creer-limitees-depenses']);
        Route::post('/', [ExpenseController::class, 'store'])
            ->name('store')
            ->middleware(['can:creer-depenses,creer-limitees-depenses', 'audit.access:expense_creation']);
        Route::get('{expense}', [ExpenseController::class, 'show'])->name('show');
        Route::get('{expense}/edit', [ExpenseController::class, 'edit'])
            ->name('edit')
            ->middleware(['ownership:Expense,user_id,modifier-depenses']);
        Route::put('{expense}', [ExpenseController::class, 'update'])
            ->name('update')
            ->middleware(['ownership:Expense,user_id,modifier-depenses', 'audit.access:expense_modification']);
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

    // === BANKING MANAGEMENT ===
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

    // === ORDER MANAGEMENT ===
    Route::prefix('orders')->name('orders.')->group(function () {
        // Special routes
        Route::get('export', [OrderController::class, 'export'])->name('export');
        Route::get('{order}/details', [OrderReturnController::class, 'getOrderDetails'])->name('details');

        // Order actions
        Route::patch('{order}/status', [OrderController::class, 'updateStatus'])->name('updateStatus');
        Route::post('{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::get('{order}/print', [OrderController::class, 'print'])->name('print');
        Route::post('{order}/email', [OrderController::class, 'email'])->name('email');

        // Order-specific return routes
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

    // Global Order Returns Routes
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

    // === CUSTOMER MANAGEMENT ===
    Route::prefix('customers')->name('customers.')->middleware('can:gerer-clients')->group(function () {
        // Special routes
        Route::get('import', [CustomerController::class, 'import'])->name('import');
        Route::post('import', [CustomerController::class, 'handleImport'])->name('handleImport');
        Route::post('bulk-action', [CustomerController::class, 'bulkAction'])->name('bulk-action');
        Route::post('export', [CustomerController::class, 'export'])->name('export');
        Route::patch('{customer}/status', [CustomerController::class, 'updateStatus'])
            ->name('update-status');
        Route::patch('{customer}/credit-limit', [CustomerController::class, 'updateCreditLimit'])
            ->name('update-credit-limit')
            ->middleware(['can:gerer-credit-clients', 'audit.access:credit_modification']);

        // API routes
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('search', [CustomerController::class, 'search'])->name('search');
            Route::get('quick-stats', [CustomerController::class, 'quickStats'])->name('quick-stats');
            Route::get('{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('stats');
        });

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
        Route::get('/', [CustomerController::class, 'index'])
            ->name('index')
            ->middleware(['resource.permission:clients,voir']);
        Route::get('create', [CustomerController::class, 'create'])
            ->name('create')
            ->middleware(['can:creer-clients']);
        Route::post('/', [CustomerController::class, 'store'])
            ->name('store')
            ->middleware(['can:creer-clients', 'audit.access:customer_creation']);
        Route::get('{customer}', [CustomerController::class, 'show'])
            ->name('show')
            ->middleware(['ownership:Customer,user_id,voir-clients']);
        Route::get('{customer}/edit', [CustomerController::class, 'edit'])
            ->name('edit')
            ->middleware(['ownership:Customer,user_id,modifier-clients']);
        Route::put('{customer}', [CustomerController::class, 'update'])
            ->name('update')
            ->middleware(['ownership:Customer,user_id,modifier-clients', 'audit.access:customer_modification']);
        Route::delete('{customer}', [CustomerController::class, 'destroy'])
            ->name('destroy')
            ->middleware(['ownership:Customer,user_id,supprimer-clients', 'critical.action.monitor:delete']);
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

    // === ADMINISTRATION ROUTES ===
    Route::prefix('admin')->name('admin.')->middleware('can:gerer-utilisateurs')->group(function () {
        
        // User Management Routes
        Route::prefix('users')->name('users.')->middleware(['can:gerer-utilisateurs-systeme', 'critical.action.monitor:users'])->group(function () {
            // Special routes
            Route::get('export', [UserController::class, 'export'])->name('export');
            Route::patch('{user}/toggle-status', [UserController::class, 'toggleStatus'])
                ->name('toggle-status')
                ->middleware('critical.action.monitor:status_change');
            Route::patch('{user}/toggle-email-verification', [UserController::class, 'toggleEmailVerification'])
                ->name('toggle-email-verification');
                
            // Standard CRUD routes
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])
                ->name('store')
                ->middleware('audit.access:user_creation');
            Route::get('{user}', [UserController::class, 'show'])->name('show');
            Route::get('{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('{user}', [UserController::class, 'update'])
                ->name('update')
                ->middleware('critical.action.monitor:update');
            Route::delete('{user}', [UserController::class, 'destroy'])
                ->name('destroy')
                ->middleware(['critical.action.monitor:delete', 'audit.access:user_deletion']);
        });

        // Roles & Permissions Routes
        Route::prefix('roles')->name('roles.')->middleware(['can:gerer-roles-systeme', 'critical.action.monitor:roles'])->group(function () {
            Route::get('/', [RolePermissionController::class, 'index'])->name('index');
            Route::post('/', [RolePermissionController::class, 'storeRole'])
                ->name('store')
                ->middleware('audit.access:role_creation');
            Route::put('{role}', [RolePermissionController::class, 'update'])
                ->name('update')
                ->middleware('critical.action.monitor:update');
            Route::delete('{role}', [RolePermissionController::class, 'destroyRole'])
                ->name('destroy')
                ->middleware('critical.action.monitor:delete');
        });

        // Permission-specific routes
        Route::prefix('permissions')->name('permissions.')->group(function () {
            Route::post('/', [RolePermissionController::class, 'storePermission'])->name('store');
            Route::delete('{permission}', [RolePermissionController::class, 'destroyPermission'])->name('destroy');
        });

        // Blocked IP Management
        Route::resource('blocked-ips', BlockedIpController::class)
            ->except(['show', 'edit', 'update'])
            ->middleware(['critical.action.monitor:security']);
    });

    // === CONSOLIDATED API ROUTES ===
    Route::prefix('api')->name('api.')->middleware(['throttle:api', 'role.rate.limit'])->group(function () {
        // Product search routes
        Route::get('products/search', [ProductController::class, 'searchApi'])
            ->name('products.search')
            ->middleware(['can:voir-produits']);
        Route::get('products/search/sales', [SaleController::class, 'searchProducts'])
            ->name('products.search.sales');
        Route::get('products/suggestions', [ProductController::class, 'getSuggestionsApi'])
            ->name('products.suggestions');
        
        // Customer search
        Route::get('customers/search', [CustomerController::class, 'searchApi'])
            ->middleware(['resource.permission:clients,voir']);
        
        // Dashboard stats
        Route::get('dashboard/stats', [DashboardController::class, 'getStats'])
            ->name('dashboard.stats')
            ->middleware(['can:voir-tableau-bord', 'audit.access:dashboard_api']);
        
        // Order details API
        Route::get('orders/{order}/details', [OrderReturnController::class, 'getOrderDetails'])
            ->name('orders.details');
    });
});

// === GUEST AUTHENTICATION ROUTES ===
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
        
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware(['throttle:login'])
        ->name('login.store');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout')
        ->middleware(['audit.access:logout']);
});