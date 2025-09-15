<?php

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
    SaleController,
    OrderReturnController,
    ProductController
};

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

/**
 * Toutes les routes API sont protégées par Sanctum et préfixées par /api/v1/
 * Les permissions granulaires sont gérées dans les constructeurs des contrôleurs.
 */

Route::prefix('v1')->name('api.v1.')->group(function () {
    // For same-domain requests (like your POS), use 'web' middleware instead of 'auth:sanctum'
    Route::middleware(['web', 'auth'])->group(function () {
        
        // Route pour obtenir l'utilisateur authentifié
        Route::get('/user', fn(Request $request) => $request->user())->name('user');

        // --- DASHBOARD ---
        Route::get('dashboard/stats', [DashboardController::class, 'getQuickStats'])->name('dashboard.stats');
        Route::get('dashboard/chart', [DashboardController::class, 'getSalesChart'])->name('dashboard.chart');

        // --- PRODUCTS ---
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('search', [ProductController::class, 'searchApi'])->name('search');
            Route::get('suggestions', [ProductController::class, 'getSuggestionsApi'])->name('suggestions');
        });

        // --- SALES & RETURNS ---
        Route::prefix('sales')->name('sales.')->group(function () {
            Route::get('search-products', [SaleController::class, 'searchProducts'])->name('search-products');
            Route::post('generate-quote', [SaleController::class, 'generateQuote'])->name('generate-quote');

            Route::prefix('returns')->name('returns.')->group(function () {
                Route::get('statistics', [SaleReturnController::class, 'getReturnStatistics'])->name('statistics');
                Route::get('{sale}/details', [SaleReturnController::class, 'getSaleDetails'])->name('details');
            });
        });

        // --- CUSTOMERS & INTERACTIONS ---
        Route::prefix('customers')->name('customers.')->group(function () {
            Route::get('search', [CustomerController::class, 'searchApi'])->name('search');
            Route::get('quick-stats', [CustomerController::class, 'quickStats'])->name('quick-stats');
            Route::get('{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('stats');
            Route::get('{customer}/interactions/stats', [CustomerInteractionController::class, 'getInteractionStats'])->name('interactions.stats');
            Route::get('{customer}/interactions/recent', [CustomerInteractionController::class, 'getRecentInteractions'])->name('interactions.recent');
        });
        
        // --- CUSTOMER GROUPS (API) ---
        // Use EITHER manual routes OR apiResource, not both
        // Option 1: Using apiResource (recommended for API)
        Route::apiResource('customer-groups', CustomerGroupController::class);
        
        // Option 2: Manual API routes (if you need custom endpoints)
        // Route::prefix('customer-groups')->name('customer-groups.')->group(function () {
        //     Route::get('/', [CustomerGroupController::class, 'apiIndex'])->name('index');
        //     Route::post('/', [CustomerGroupController::class, 'apiStore'])->name('store');
        //     Route::get('/{customerGroup}', [CustomerGroupController::class, 'apiShow'])->name('show');
        //     Route::put('/{customerGroup}', [CustomerGroupController::class, 'apiUpdate'])->name('update');
        //     Route::delete('/{customerGroup}', [CustomerGroupController::class, 'apiDestroy'])->name('destroy');
        //     Route::get('/{customerGroup}/customers', [CustomerGroupController::class, 'getCustomers'])->name('customers');
        // });

        // --- EXPENSES ---
        Route::get('expenses/stats', [ExpenseController::class, 'getStats'])->name('expenses.stats');

        // --- ORDERS ---
        Route::get('orders/{order}/details', [OrderReturnController::class, 'getOrderDetails'])->name('orders.details');
        Route::get('order-returns/statistics', [OrderReturnController::class, 'getReturnStatistics'])->name('order-returns.statistics');

        // --- BANKING ---
        Route::apiResource('banking/accounts', BankAccountApiController::class);
        Route::get('banking/accounts/{account}/balance', [BankAccountApiController::class, 'getBalance'])->name('banking.accounts.balance');
        Route::patch('banking/accounts/{account}/toggle-status', [BankAccountApiController::class, 'toggleStatus'])->name('banking.accounts.toggle-status');
    });

    // Keep this section for TRUE external API access (mobile apps, third-party integrations)
    Route::middleware(['auth:sanctum'])->prefix('external')->name('external.')->group(function () {
        // External API routes that require token authentication
        Route::get('/user', fn(Request $request) => $request->user());
        // Add other external API routes here...
    });
});