<?php
/**
 * Api route principale pour SmartStore
 * @author BANG NTEME Jean-Baptiste
 * @version 2.1.0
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
    InventoryAdjustmentController,
    SaleController, 
    OrderReturnController,
    ProductController,
    ProfileController,
    Api\V1\MenuPermissionController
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
 * Toutes les routes API sont protégées et préfixées par /api/v1/
 * Les permissions granulaires sont gérées dans les constructeurs des contrôleurs.
 */

Route::prefix('v1')->name('api.v1.')->group(function () {
    
    // =========================================
    // ROUTES API INTERNES (same-domain)
    // Utilisent 'web' middleware pour partager les sessions
    // =========================================
    Route::middleware(['web', 'auth'])->group(function () {
        
        // Route pour obtenir l'utilisateur authentifié
        Route::get('/user', fn(Request $request) => $request->user())->name('user');

        // ✅ CORRECTION : Route pour obtenir toutes les permissions ET rôles de l'utilisateur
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

        // --- DASHBOARD ---
        Route::get('dashboard/stats', [DashboardController::class, 'getQuickStats'])
            ->name('dashboard.stats');
        Route::get('dashboard/chart', [DashboardController::class, 'getSalesChart'])
            ->name('dashboard.chart');

        // --- PRODUCTS ---
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('search', [ProductController::class, 'searchApi'])->name('search');
            Route::get('suggestions', [ProductController::class, 'getSuggestionsApi'])->name('suggestions');
        });

        // --- INVENTORY ---
        Route::prefix('inventory')->name('inventory.')->group(function () {
            Route::get('products/search', [InventoryAdjustmentController::class, 'searchProducts'])
                ->name('products.search');
        });

        // --- SALES & RETURNS ---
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

        // --- CUSTOMERS & INTERACTIONS ---
        Route::prefix('customers')->name('customers.')->group(function () {
            Route::get('search', [CustomerController::class, 'searchApi'])->name('search');
            Route::get('quick-stats', [CustomerController::class, 'quickStats'])->name('quick-stats');
            Route::get('{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('stats');
            Route::get('{customer}/interactions/stats', [CustomerInteractionController::class, 'getInteractionStats'])
                ->name('interactions.stats');
            Route::get('{customer}/interactions/recent', [CustomerInteractionController::class, 'getRecentInteractions'])
                ->name('interactions.recent');
        });
        
        // --- CUSTOMER GROUPS (API) ---
        Route::apiResource('customer-groups', CustomerGroupController::class);
        
        // --- EXPENSES ---
        Route::get('expenses/stats', [ExpenseController::class, 'getStats'])->name('expenses.stats');

        // --- ORDERS ---
        Route::get('orders/{order}/details', [OrderReturnController::class, 'getOrderDetails'])
            ->name('orders.details');
        Route::get('order-returns/statistics', [OrderReturnController::class, 'getReturnStatistics'])
            ->name('order-returns.statistics');

        // --- BANKING ---
        Route::prefix('banking')->name('banking.')->group(function () {
            Route::apiResource('accounts', BankAccountApiController::class);
            Route::get('accounts/{account}/balance', [BankAccountApiController::class, 'getBalance'])
                ->name('accounts.balance');
            Route::patch('accounts/{account}/toggle-status', [BankAccountApiController::class, 'toggleStatus'])
                ->name('accounts.toggle-status');
        });
        
    }); // Fin du groupe 'web' + 'auth'

    // =========================================
    // ROUTES API EXTERNES (mobile apps, third-party)
    // Utilisent 'auth:sanctum' pour l'authentification par token
    // =========================================
    Route::middleware(['auth:sanctum'])->prefix('external')->name('external.')->group(function () {
        // External API routes that require token authentication
        Route::get('/user', fn(Request $request) => $request->user());

        // Routes API v1
        Route::prefix('v1')->group(function () {
            
            // Routes protégées par authentification
            Route::middleware(['auth:sanctum'])->group(function () {
                
                // ✅ Route pour récupérer les permissions du menu
                Route::get('/menu/permissions', [MenuPermissionController::class, 'index'])
                    ->name('api.menu.permissions');
                
                // Route pour vérifier une permission spécifique
                Route::post('/menu/check-permission', [MenuPermissionController::class, 'check'])
                    ->name('api.menu.check-permission');
            });  
            // Autres routes API...
        });
        // Add other external API routes here...
    });

}); // Fin du groupe 'v1'