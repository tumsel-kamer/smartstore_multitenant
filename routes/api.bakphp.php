<?php
/**
 * Api route principale pour SmartStore
 * @author BANG NTEME Jean-Baptiste
 * @version 2.2.2 - Corrigée (scope fix)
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
    // Define Export routes closure ONCE at the top level
    $exportRoutes = function () {
        Route::get('/', [ExportController::class, 'index'])->name('index');
        Route::get('/{type}', [ExportController::class, 'export'])->name('export');
        Route::post('/bulk', [ExportController::class, 'bulkExport'])->name('bulk');
    };

    
    // =========================================
    // ROUTES API INTERNES (same-domain)
    // Utilisent 'web' middleware pour partager les sessions
    // =========================================
    Route::middleware(['web', 'auth'])->group(function () use ($exportRoutes) {
        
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

        // ✅ CORRECTION AJOUTÉE : Route pour les permissions du menu (pour l'application Electron)
        Route::get('/menu/permissions', [MenuPermissionController::class, 'index'])
            ->name('menu.permissions');
        
        // ✅ CORRECTION AJOUTÉE : Route pour vérifier une permission spécifique
        Route::post('/menu/check-permission', [MenuPermissionController::class, 'check'])
            ->name('menu.check-permission');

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

        // --- INVENTORY ADJUSTMENTS ---
        Route::prefix('inventory')->name('inventory.')->group(function () {
            // Recherche de produits (avec filtres avancés)
            Route::get('products/search', [InventoryAdjustmentController::class, 'searchProducts'])
                ->name('products.search');
            
            // Détails d'un produit
            Route::get('products/{product}', [InventoryAdjustmentController::class, 'getProductDetails'])
                ->name('products.details');
            
            // Liste des catégories pour filtrage
            Route::get('categories', [InventoryAdjustmentController::class, 'getCategories'])
                ->name('categories');
            
            // Statistiques des ajustements
            Route::get('adjustments/stats', [InventoryAdjustmentController::class, 'getStats'])
                ->name('adjustments.stats');
            
            // Export des ajustements
            Route::get('adjustments/export', [InventoryAdjustmentController::class, 'export'])
                ->name('adjustments.export');
            
            // Approbation en masse
            Route::post('adjustments/bulk-approve', [InventoryAdjustmentController::class, 'bulkApprove'])
                ->name('adjustments.bulk-approve');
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

        // --- RECEIVABLES (CRÉANCES) ---
        Route::prefix('receivables')->name('receivables.')->group(function () {
            // Statistiques globales
            Route::get('stats', [ReceivableController::class, 'getStats'])->name('stats');
            Route::get('dashboard', [ReceivableController::class, 'getDashboardData'])->name('dashboard');
            
            // Recherche et filtres
            Route::get('search', [ReceivableController::class, 'search'])->name('search');
            Route::get('filter', [ReceivableController::class, 'filter'])->name('filter');
            
            // Créances à échoir bientôt
            Route::get('due-soon', [ReceivableController::class, 'getDueSoon'])->name('due-soon');
            Route::get('overdue', [ReceivableController::class, 'getOverdue'])->name('overdue');
            
            // Par client
            Route::get('by-customer/{customer}', [ReceivableController::class, 'getByCustomer'])->name('by-customer');
            
            // Notifications et rappels
            Route::get('{receivable}/reminder-history', [ReceivableController::class, 'getReminderHistory'])->name('reminder-history');
            Route::post('{receivable}/send-reminder', [ReceivableController::class, 'sendReminder'])->name('send-reminder');
            Route::post('bulk-reminders', [ReceivableController::class, 'sendBulkReminders'])->name('bulk-reminders');
            
            // Gestion des paiements
            Route::get('{receivable}/payments', [ReceivableController::class, 'getPayments'])->name('payments');
            Route::post('{receivable}/payments', [ReceivableController::class, 'storePayment'])->name('store-payment');
            Route::delete('payments/{payment}', [ReceivableController::class, 'deletePayment'])->name('delete-payment');
            
            // Actions en masse
            Route::post('bulk-cancel', [ReceivableController::class, 'bulkCancel'])->name('bulk-cancel');
            Route::post('bulk-export', [ReceivableController::class, 'bulkExport'])->name('bulk-export');
            
            // Rapports
            Route::get('reports/aging', [ReceivableReportController::class, 'aging'])->name('reports.aging');
            Route::get('reports/by-customer', [ReceivableReportController::class, 'byCustomer'])->name('reports.by-customer');
            Route::get('reports/payments', [ReceivableReportController::class, 'payments'])->name('reports.payments');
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

        // Apply Export routes for web
        Route::prefix('exports')->name('exports.')->group($exportRoutes);
        
    }); // Fin du groupe 'web' + 'auth'

    // =========================================
    // ROUTES API EXTERNES (mobile apps, third-party)
    // Utilisent 'auth:sanctum' pour l'authentification par token
    // =========================================
    Route::middleware(['auth:sanctum'])->prefix('external')->name('external.')->group(function () use ($exportRoutes) {
        // External API routes that require token authentication.
        Route::get('/user', fn(Request $request) => $request->user());

        // Routes API v1
        Route::prefix('v1')->group(function () use ($exportRoutes) {
            
            // Routes protégées par authentification
            Route::middleware(['auth:sanctum'])->group(function () {
                
                // ✅ Route pour récupérer les permissions du menu (pour clients externes)
                Route::get('/menu/permissions', [MenuPermissionController::class, 'index'])
                    ->name('api.menu.permissions');
                
                // Route pour vérifier une permission spécifique
                Route::post('/menu/check-permission', [MenuPermissionController::class, 'check'])
                    ->name('api.menu.check-permission');
            });
            
            // Apply Export routes for external/sanctum (reusing the same closure)
            Route::prefix('exports')->name('external.exports.')->group($exportRoutes);
        }); // End of external/v1 group
        
    });

}); // Fin du groupe 'v1'