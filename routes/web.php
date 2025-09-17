<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerGroupController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleReturnController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderReturnController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerDocumentController;
use App\Http\Controllers\CustomerInteractionController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\BankDepositController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\BankReconciliationController;
use App\Http\Controllers\BankReportController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\InventoryAdjustmentController;
use App\Http\Controllers\ExpenseReportsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\QuoteController;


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

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    
    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index'); 
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update'); 
    
    // MAIN REPORTS DASHBOARD
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('/export/pdf', [ReportsController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export/excel', [ReportsController::class, 'exportExcel'])->name('export.excel');
        
        // Sales reports
        Route::prefix('sales')->name('sales.')->group(function () {
            Route::get('/daily', [ReportsController::class, 'dailySales'])->name('daily');
            Route::get('/monthly', [ReportsController::class, 'monthlySales'])->name('monthly');
        });
        
        // Product reports
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/bestsellers', [ReportsController::class, 'bestsellingProducts'])->name('bestsellers');
        });
        
        // Customer reports
        Route::prefix('customers')->name('customers.')->group(function () {
            Route::get('/top', [ReportsController::class, 'topCustomers'])->name('top');
        });
    });

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CUSTOMER ROUTES - SPECIFIC ROUTES FIRST, RESOURCE ROUTE LAST
    
    // Customer Import/Export Routes (must be BEFORE resource routes)
    Route::get('customers/import', [CustomerController::class, 'import'])->name('customers.import');
    Route::post('customers/import', [CustomerController::class, 'handleImport'])->name('customers.handleImport');
    Route::post('customers/export', [CustomerController::class, 'export'])->name('customers.export');
    
    // Customer Search/Stats Routes 
    Route::get('customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::get('customers/quick-stats', [CustomerController::class, 'quickStats'])->name('customers.quickStats');
    
    // API routes for customers
    Route::get('api/customers/search', [CustomerController::class, 'searchApi'])->name('customers.searchApi');

    // Customer Documents Routes (BEFORE resource route)
    Route::get('customers/{customer}/documents', [CustomerDocumentController::class, 'index'])
        ->name('customers.documents.index');
    Route::post('customers/{customer}/documents', [CustomerDocumentController::class, 'store'])
        ->name('customers.documents.store');
    Route::get('customers/{customer}/documents/stats', [CustomerDocumentController::class, 'getDocumentStats'])
        ->name('customers.documents.stats');
    Route::get('customers/{customer}/documents/search', [CustomerDocumentController::class, 'search'])
        ->name('customers.documents.search');
    Route::get('customers/{customer}/documents/{document}/download', [CustomerDocumentController::class, 'download'])
        ->name('customers.documents.download');
    Route::get('customers/{customer}/documents/{document}/preview', [CustomerDocumentController::class, 'preview'])
        ->name('customers.documents.preview');
    Route::patch('customers/{customer}/documents/{document}', [CustomerDocumentController::class, 'updateMetadata'])
        ->name('customers.documents.updateMetadata');
    Route::delete('customers/{customer}/documents/{document}', [CustomerDocumentController::class, 'destroy'])
        ->name('customers.documents.destroy');

    // Customer Interactions Routes (BEFORE resource route)
    Route::get('customers/{customer}/interactions', [CustomerInteractionController::class, 'index'])
        ->name('customers.interactions.index');
    Route::get('customers/{customer}/interactions/create', [CustomerInteractionController::class, 'create'])
        ->name('customers.interactions.create');
    Route::post('customers/{customer}/interactions', [CustomerInteractionController::class, 'store'])
        ->name('customers.interactions.store');
    Route::get('customers/{customer}/interactions/stats', [CustomerInteractionController::class, 'getInteractionStats'])
        ->name('customers.interactions.stats');
    Route::get('customers/{customer}/interactions/recent', [CustomerInteractionController::class, 'getRecentInteractions'])
        ->name('customers.interactions.recent');
    Route::get('customers/{customer}/interactions/{interaction}', [CustomerInteractionController::class, 'show'])
        ->name('customers.interactions.show');
    Route::get('customers/{customer}/interactions/{interaction}/edit', [CustomerInteractionController::class, 'edit'])
        ->name('customers.interactions.edit');
    Route::patch('customers/{customer}/interactions/{interaction}', [CustomerInteractionController::class, 'update'])
        ->name('customers.interactions.update');
    Route::delete('customers/{customer}/interactions/{interaction}', [CustomerInteractionController::class, 'destroy'])
        ->name('customers.interactions.destroy');
    
    // Customer specific actions (BEFORE resource route)
    Route::get('customers/{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('customers.getCustomerStats');
    Route::patch('customers/{customer}/credit-limit', [CustomerController::class, 'updateCreditLimit'])->name('customers.updateCreditLimit');
    Route::patch('customers/{customer}/status', [CustomerController::class, 'updateStatus'])->name('customers.updateStatus');

    // Customer Groups Routes (BEFORE customers resource route to avoid conflicts)
    Route::prefix('customers/groups')->name('customers.groups.')->group(function () {
        Route::get('/', [CustomerGroupController::class, 'index'])->name('index');
        Route::get('/create', [CustomerGroupController::class, 'create'])->name('create');
        Route::post('/', [CustomerGroupController::class, 'store'])->name('store');
        Route::get('/{customerGroup}', [CustomerGroupController::class, 'show'])->name('show');
        Route::get('/{customerGroup}/edit', [CustomerGroupController::class, 'edit'])->name('edit');
        Route::put('/{customerGroup}', [CustomerGroupController::class, 'update'])->name('update');
        Route::delete('/{customerGroup}', [CustomerGroupController::class, 'destroy'])->name('destroy');
    });

    // CUSTOMER RESOURCE ROUTE - MUST BE LAST
    Route::resource('customers', CustomerController::class);

    // QUOTES ROUTES
    Route::prefix('quotes')->name('quotes.')->group(function () {
        Route::get('/', [QuoteController::class, 'index'])->name('index');
        Route::get('/create', [QuoteController::class, 'create'])->name('create');
        Route::post('/', [QuoteController::class, 'store'])->name('store');
        Route::get('/search/products', [QuoteController::class, 'searchProducts'])->name('search-products');
        Route::get('/{quote}', [QuoteController::class, 'show'])->name('show');
        Route::get('/{quote}/edit', [QuoteController::class, 'edit'])->name('edit');
        Route::put('/{quote}', [QuoteController::class, 'update'])->name('update');
        Route::delete('/{quote}', [QuoteController::class, 'destroy'])->name('destroy');
        Route::get('/{quote}/print', [QuoteController::class, 'print'])->name('print');
        Route::post('/{quote}/convert-to-sale', [QuoteController::class, 'convertToSale'])->name('convertToSale');
        Route::patch('/{quote}/status', [QuoteController::class, 'updateStatus'])->name('updateStatus');
    });

    // SALES ROUTES - Move ALL sales routes together
    // Sales API Routes (BEFORE resource route)
    Route::get('sales/search/products', [SaleController::class, 'searchProducts'])->name('sales.searchProducts');
    Route::post('sales/generate-quote', [SaleController::class, 'generateQuote'])->name('sales.generateQuote');
    Route::get('sales/{sale}/receipt', [SaleController::class, 'generateReceipt'])->name('sales.receipt');
    
    // Sales Returns Routes - IMPORTANT: Specific routes must come BEFORE resource routes
    Route::get('sales/returns/reports', [SaleReturnController::class, 'reports'])->name('sales.returns.reports');
    Route::get('sales/returns/reports/export', [SaleReturnController::class, 'exportPdf'])->name('sales.returns.reports.export');
    Route::get('sales/returns/pending', [SaleReturnController::class, 'pending'])->name('sales.returns.pending');
    Route::patch('sales/returns/{return}/status', [SaleReturnController::class, 'updateStatus'])->name('sales.returns.updateStatus');
    Route::post('sales/returns/bulk-update', [SaleReturnController::class, 'bulkUpdate'])->name('sales.returns.bulkUpdate');
    Route::resource('sales/returns', SaleReturnController::class)->names('sales.returns')->except(['edit', 'update']);
    
    // SALES RESOURCE ROUTE - Must be AFTER all specific sales routes
    Route::resource('sales', SaleController::class);

    // OTHER APPLICATION RESOURCE ROUTES (moved inside auth group)

    // Routes de base pour les ajustements d'inventaire
    Route::resource('inventory-adjustments', InventoryAdjustmentController::class)->names([
        'index' => 'inventory-adjustments.index',
        'create' => 'inventory-adjustments.create',
        'store' => 'inventory-adjustments.store',
        'show' => 'inventory-adjustments.show',
        'edit' => 'inventory-adjustments.edit',
        'update' => 'inventory-adjustments.update',
        'destroy' => 'inventory-adjustments.destroy',
    ]);
    
    // Routes supplémentaires
    Route::prefix('inventory-adjustments')->name('inventory-adjustments.')->group(function () {
        Route::post('{adjustment}/approve', [InventoryAdjustmentController::class, 'processApproval'])
            ->name('approve');
        Route::get('reports/summary', [InventoryAdjustmentController::class, 'reportsSummary'])
            ->name('reports');
    });
    
    // Routes API pour AJAX
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('products/search', [InventoryAdjustmentController::class, 'searchProducts'])
            ->name('products.search');
    });
        
    // --- ADMINISTRATION ROUTES ---
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('can:gerer-utilisateurs-systeme')
        ->group(function () {

        // User Management
        Route::get('users/export', [AdminUserController::class, 'export'])->name('users.export');
        Route::post('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggleStatus');
        Route::post('users/{user}/toggle-email-verification', [AdminUserController::class, 'toggleEmailVerification'])->name('users.toggleEmailVerification');
        Route::resource('users', AdminUserController::class);

        // Roles & Permissions Management (RESTful)
        Route::resource('roles', RoleController::class)->except(['create', 'show', 'edit']);
        Route::resource('permissions', PermissionController::class)->only(['store', 'destroy']);
        
        // Custom action route
        Route::get('roles/integrity-check', [RoleController::class, 'integrityCheck'])->name('roles.integrity-check');
    });

    // --- PRODUCTS & CATEGORIES ---
    // Specific product routes (soft deletes) must be before the resource route
    Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
    Route::patch('products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
    Route::delete('products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete');

    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);

    // --- ORDERS & RETURNS ---
    // Note: These routes were outside the 'auth' middleware group, which is a security risk.
    // They have been moved inside this group.

    // ORDERS ROUTES - Group all orders routes together
    // Orders specific routes (BEFORE resource route)
    Route::get('orders/search/products', [OrderController::class, 'searchProducts'])->name('orders.searchProducts');
    Route::post('orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    
    // Global Order Returns Routes (for managing all returns from any order)
    Route::get('orders-returns', [OrderReturnController::class, 'indexAll'])->name('orders-returns.index');
    Route::get('orders-returns/create', [OrderReturnController::class, 'createGlobal'])->name('orders-returns.create');
    Route::post('orders-returns', [OrderReturnController::class, 'storeGlobal'])->name('orders-returns.store');
    Route::get('orders-returns/pending', [OrderReturnController::class, 'showGlobalPending'])->name('orders-returns.pending');
    Route::get('orders-returns/{return}', [OrderReturnController::class, 'showGlobal'])->name('orders-returns.show');
    Route::patch('orders-returns/{return}/status', [OrderReturnController::class, 'updateStatusGlobal'])->name('orders-returns.updateStatus');
    Route::post('orders-returns/bulk-action', [OrderReturnController::class, 'bulkAction'])->name('orders-returns.bulk-action');
    Route::get('orders-returns/reports', [OrderReturnController::class, 'reports'])->name('orders-returns.reports');

    // Order-specific Returns Routes (for returns related to a single order)
    Route::prefix('orders/{order}/returns')->name('orders.returns.')->group(function () {
        Route::get('/', [OrderReturnController::class, 'index'])->name('index');
        Route::get('/create', [OrderReturnController::class, 'create'])->name('create');
        Route::post('/', [OrderReturnController::class, 'store'])->name('store');
        Route::get('/pending', [OrderReturnController::class, 'pending'])->name('pending');
        Route::get('/{return}', [OrderReturnController::class, 'show'])->name('show');
        Route::get('/{return}/edit', [OrderReturnController::class, 'edit'])->name('edit');
        Route::patch('/{return}', [OrderReturnController::class, 'update'])->name('update');
        Route::patch('/{return}/status', [OrderReturnController::class, 'updateStatus'])->name('updateStatus');
        Route::delete('/{return}', [OrderReturnController::class, 'destroy'])->name('destroy');
        Route::post('/bulk-action', [OrderReturnController::class, 'bulkAction'])->name('bulk-action');
    });

    // ORDERS RESOURCE ROUTE - Must be AFTER all specific orders routes
    Route::resource('orders', OrderController::class);

    // --- EXPENSES ---
    Route::resource('expenses', ExpenseController::class);
    Route::resource('expense-categories', ExpenseCategoryController::class)->except(['show']);

    // Expense Reports & Exports
    Route::prefix('expenses')->name('expenses.')->group(function () {
        Route::get('reports/monthly', [ExpenseReportsController::class, 'monthly'])->name('reports.monthly');
        Route::get('reports/category', [ExpenseReportsController::class, 'category'])->name('reports.category');
        Route::get('reports/yearly', [ExpenseReportsController::class, 'yearly'])->name('reports.yearly');
        Route::get('export/excel', [ExpenseController::class, 'exportExcel'])->name('export.excel');
        Route::get('export/pdf', [ExpenseController::class, 'exportPdf'])->name('export.pdf');
    });

    // --- INVENTORY ---
    // Note: Consolidated multiple 'inventory-adjustments' route groups into one for clarity.
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::prefix('adjustments')->name('adjustments.')->group(function () {
            Route::get('/', [InventoryAdjustmentController::class, 'index'])->name('index');
            Route::get('/create', [InventoryAdjustmentController::class, 'create'])->name('create');
            Route::post('/', [InventoryAdjustmentController::class, 'store'])->name('store');
            Route::get('/{adjustment}', [InventoryAdjustmentController::class, 'show'])->name('show');
            Route::get('/{adjustment}/edit', [InventoryAdjustmentController::class, 'edit'])->name('edit');
            Route::put('/{adjustment}', [InventoryAdjustmentController::class, 'update'])->name('update');
            Route::delete('/{adjustment}', [InventoryAdjustmentController::class, 'destroy'])->name('destroy');
            Route::get('/{adjustment}/approve', [InventoryAdjustmentController::class, 'approve'])->name('approve');
            Route::post('/{adjustment}/approve', [InventoryAdjustmentController::class, 'processApproval'])->name('processApproval');
            Route::get('/reports/summary', [InventoryAdjustmentController::class, 'reportsSummary'])->name('reports.summary');
        });
        Route::get('api/products/search', [InventoryAdjustmentController::class, 'searchProducts'])->name('api.products.search');
    });

    // --- BANKING ---
    Route::prefix('banking')->name('banking.')->group(function () {
        // Bank Accounts
        Route::resource('accounts', BankAccountController::class);
        Route::patch('accounts/{bankAccount}/toggle-status', [BankAccountController::class, 'toggleStatus'])->name('accounts.toggleStatus');
            
        // Bank Deposits
        Route::resource('deposits', BankDepositController::class);
                
        // Bank Reconciliation
        Route::get('reconciliation', [BankReconciliationController::class, 'index'])->name('reconciliation.index');
        Route::post('reconciliation', [BankReconciliationController::class, 'store'])->name('reconciliation.store');
        Route::get('reconciliation/{reconciliation}', [BankReconciliationController::class, 'show'])->name('reconciliation.show');
        Route::get('reconciliation/history', [BankReconciliationController::class, 'history'])->name('reconciliation.history');
        Route::get('reconciliation/export', [BankReconciliationController::class, 'export'])->name('reconciliation.export');
        Route::post('reconciliation/auto-match', [BankReconciliationController::class, 'autoMatch'])->name('reconciliation.autoMatch');
        Route::post('reconciliation/import-statement', [BankReconciliationController::class, 'importStatement'])->name('reconciliation.importStatement');
        Route::delete('reconciliation/{reconciliation}', [BankReconciliationController::class, 'destroy'])->name('reconciliation.destroy');
                
        // Bank Reports
        Route::get('reports', [BankReportController::class, 'index'])->name('reports.index');
        Route::get('reports/cashflow', [BankReportController::class, 'cashflow'])->name('reports.cashflow');
        Route::get('reports/deposits', [BankReportController::class, 'deposits'])->name('reports.deposits');
        Route::resource('reports', BankReportController::class)->except(['index']);
    });
});

require __DIR__.'/auth.php';