<?php
/**
 * Api route principale pour SmartStore
 * @author BANG NTEME Jean-Baptiste
 * @version 2.3.1 - Application Hybride (Web + Electron)
 */

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    Api\ProductSearchController,
    Api\Banking\BankAccountApiController,
    SaleReturnController,
    CustomerInteractionController,
    CustomerController,
    CustomerGroupController,
    DashboardController,
    ExpenseController, 
    OrderController,
    InventoryAdjustmentController,
    SaleController, 
    OrderReturnController,
    ProductController,
    ProfileController,
    Api\V1\MenuPermissionController,
    ReceivableController,
    ReceivableReportController,
    ExportController
};

Route::prefix('v1')->name('api.v1.')->group(function () {
    
    // =========================================
    // ROUTES WEB (Pour navigateur classique)
    // Utilisent 'web' middleware pour sessions
    // =========================================
    Route::middleware(['web', 'auth'])->group(function () {
        
        // ===== AUTHENTIFICATION & UTILISATEUR =====
        Route::get('/user', fn(Request $request) => $request->user())->name('user');

        Route::get('/user/permissions', function (Request $request) {
            $user = $request->user();
            
            return response()->json([
                'permissions' => $user->getAllPermissions()->pluck('name')->toArray(),
                'roles' => $user->getRoleNames()->toArray(),
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]
            ]);
        })->name('user.permissions');

        // ===== MENU ELECTRON =====
        Route::prefix('menu')->name('menu.')->group(function () {
            Route::get('permissions', [MenuPermissionController::class, 'index'])
                ->name('permissions');
            Route::post('check-permission', [MenuPermissionController::class, 'check'])
                ->name('check-permission');
        });

        // ===== DASHBOARD =====
        Route::prefix('dashboard')->name('dashboard.')->group(function () {
            Route::get('stats', [DashboardController::class, 'getQuickStats'])->name('stats');
            Route::get('chart', [DashboardController::class, 'getSalesChart'])->name('chart');
        });

        // ===== PRODUCTS =====
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('search', [ProductController::class, 'searchApi'])->name('search');
            Route::get('suggestions', [ProductController::class, 'getSuggestionsApi'])->name('suggestions');
        });

        // ===== INVENTORY & ADJUSTMENTS =====
        Route::prefix('inventory')->name('inventory.')->group(function () {
            Route::get('products/search', [InventoryAdjustmentController::class, 'searchProducts'])
                ->name('products.search');
            Route::get('products/{product}', [InventoryAdjustmentController::class, 'getProductDetails'])
                ->name('products.details');
            Route::get('categories', [InventoryAdjustmentController::class, 'getCategories'])
                ->name('categories');
            Route::get('adjustments/stats', [InventoryAdjustmentController::class, 'getStats'])
                ->name('adjustments.stats');
        });

        // ===== SALES & RETURNS =====
        Route::prefix('sales')->name('sales.')->group(function () {
            Route::get('search-products', [SaleController::class, 'searchProducts'])
                ->name('search-products');
            Route::post('generate-quote', [SaleController::class, 'generateQuote'])
                ->name('generate-quote');

            Route::prefix('returns')->name('returns.')->group(function () {
                Route::get('statistics', [SaleReturnController::class, 'getReturnStatistics'])
                    ->name('statistics');
                Route::get('{sale}/details', [SaleReturnController::class, 'getSaleDetails'])
                    ->name('details');
            });
        });

        // ===== RECEIVABLES =====
        Route::prefix('receivables')->name('receivables.')->group(function () {
            Route::get('stats', [ReceivableController::class, 'getStats'])->name('stats');
            Route::get('dashboard', [ReceivableController::class, 'getDashboardData'])->name('dashboard');
            Route::get('search', [ReceivableController::class, 'search'])->name('search');
            Route::get('filter', [ReceivableController::class, 'filter'])->name('filter');
            Route::get('due-soon', [ReceivableController::class, 'getDueSoon'])->name('due-soon');
            Route::get('overdue', [ReceivableController::class, 'getOverdue'])->name('overdue');
            Route::get('by-customer/{customer}', [ReceivableController::class, 'getByCustomer'])->name('by-customer');
            Route::get('{receivable}/reminder-history', [ReceivableController::class, 'getReminderHistory'])->name('reminder-history');
            Route::post('{receivable}/send-reminder', [ReceivableController::class, 'sendReminder'])->name('send-reminder');
            Route::post('bulk-reminders', [ReceivableController::class, 'sendBulkReminders'])->name('bulk-reminders');
            Route::get('{receivable}/payments', [ReceivableController::class, 'getPayments'])->name('payments');
            Route::post('{receivable}/payments', [ReceivableController::class, 'storePayment'])->name('store-payment');
            Route::delete('payments/{payment}', [ReceivableController::class, 'deletePayment'])->name('delete-payment');
            Route::post('bulk-cancel', [ReceivableController::class, 'bulkCancel'])->name('bulk-cancel');
            Route::post('bulk-export', [ReceivableController::class, 'bulkExport'])->name('bulk-export');
            Route::get('reports/aging', [ReceivableReportController::class, 'aging'])->name('reports.aging');
            Route::get('reports/by-customer', [ReceivableReportController::class, 'byCustomer'])->name('reports.by-customer');
            Route::get('reports/payments', [ReceivableReportController::class, 'payments'])->name('reports.payments');
        });

        // ===== CUSTOMERS =====
        Route::prefix('customers')->name('customers.')->group(function () {
            Route::get('search', [CustomerController::class, 'searchApi'])->name('search');
            Route::get('quick-stats', [CustomerController::class, 'quickStats'])->name('quick-stats');
            Route::get('{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('stats');
            Route::get('{customer}/interactions/stats', [CustomerInteractionController::class, 'getInteractionStats'])
                ->name('interactions.stats');
            Route::get('{customer}/interactions/recent', [CustomerInteractionController::class, 'getRecentInteractions'])
                ->name('interactions.recent');
        });
        
        Route::apiResource('customer-groups', CustomerGroupController::class);
        
        // ===== EXPENSES =====
        Route::get('expenses/stats', [ExpenseController::class, 'getStats'])->name('expenses.stats');

        // ===== ORDERS (WEB) =====
        Route::get('orders/{order}', [OrderReturnController::class, 'getOrderDetails'])
            ->name('orders.details');
        
        Route::get('order-returns/statistics', [OrderReturnController::class, 'getReturnStatistics'])
            ->name('order-returns.statistics');

        // ===== BANKING =====
        Route::prefix('banking')->name('banking.')->group(function () {
            Route::apiResource('accounts', BankAccountApiController::class);
            Route::get('accounts/{account}/balance', [BankAccountApiController::class, 'getBalance'])
                ->name('accounts.balance');
            Route::patch('accounts/{account}/toggle-status', [BankAccountApiController::class, 'toggleStatus'])
                ->name('accounts.toggle-status');
        });

        // ===== EXPORTS =====
        Route::prefix('exports')->name('exports.')->group(function () {
            Route::get('/', [ExportController::class, 'index'])->name('index');
            Route::get('/{type}', [ExportController::class, 'export'])->name('export');
            Route::post('/bulk', [ExportController::class, 'bulkExport'])->name('bulk');
        });
        
    });

    // =========================================
    // ROUTES ELECTRON (Application desktop)
    // Utilisent 'auth:sanctum' pour tokens API
    // =========================================
    Route::middleware(['auth:sanctum'])->prefix('electron')->name('electron.')->group(function () {
        
        Route::get('/user', fn(Request $request) => $request->user())->name('user');

        Route::get('/user/permissions', function (Request $request) {
            $user = $request->user();
            
            return response()->json([
                'permissions' => $user->getAllPermissions()->pluck('name')->toArray(),
                'roles' => $user->getRoleNames()->toArray(),
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]
            ]);
        })->name('user.permissions');

        // ===== MENU PERMISSIONS (Electron) =====
        Route::prefix('menu')->name('menu.')->group(function () {
            Route::get('permissions', [MenuPermissionController::class, 'index'])
                ->name('permissions');
            Route::post('check-permission', [MenuPermissionController::class, 'check'])
                ->name('check-permission');
        });

        // ===== ORDERS (ELECTRON) =====
        Route::get('orders/{order}', [OrderReturnController::class, 'getOrderDetails'])
            ->name('orders.details');
        
        Route::get('order-returns/statistics', [OrderReturnController::class, 'getReturnStatistics'])
            ->name('order-returns.statistics');

        // ===== DASHBOARD (Electron) =====
        Route::prefix('dashboard')->name('dashboard.')->group(function () {
            Route::get('stats', [DashboardController::class, 'getQuickStats'])->name('stats');
            Route::get('chart', [DashboardController::class, 'getSalesChart'])->name('chart');
        });

        // ===== PRODUCTS (Electron) =====
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('search', [ProductController::class, 'searchApi'])->name('search');
            Route::get('suggestions', [ProductController::class, 'getSuggestionsApi'])->name('suggestions');
        });

        // ===== EXPORTS (Electron) =====
        Route::prefix('exports')->name('exports.')->group(function () {
            Route::get('/', [ExportController::class, 'index'])->name('index');
            Route::get('/{type}', [ExportController::class, 'export'])->name('export');
            Route::post('/bulk', [ExportController::class, 'bulkExport'])->name('bulk');
        });
        
    });

    // =========================================
    // ROUTES EXTERNES (Mobile apps, tiers)
    // =========================================
    Route::middleware(['auth:sanctum'])->prefix('external')->name('external.')->group(function () {
        
        Route::get('/user', fn(Request $request) => $request->user())->name('user');

        Route::prefix('menu')->name('menu.')->group(function () {
            Route::get('permissions', [MenuPermissionController::class, 'index'])
                ->name('permissions');
            Route::post('check-permission', [MenuPermissionController::class, 'check'])
                ->name('check-permission');
        });

        Route::prefix('exports')->name('exports.')->group(function () {
            Route::get('/', [ExportController::class, 'index'])->name('index');
            Route::get('/{type}', [ExportController::class, 'export'])->name('export');
            Route::post('/bulk', [ExportController::class, 'bulkExport'])->name('bulk');
        });
        
    });

});