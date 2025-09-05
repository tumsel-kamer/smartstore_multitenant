<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductSearchController;
use App\Http\Controllers\Api\Banking\BankAccountApiController;
use App\Http\Controllers\SaleReturnController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    Route::prefix('sales')->name('api.sales.')->group(function () {
        Route::get('/{sale}/details', [SaleReturnController::class, 'getSaleDetails'])->name('details');
    });

    return $request->user();
});

Route::middleware(['auth:sanctum'])->group(function () {
    
    // API Banking routes
    Route::prefix('banking')->name('api.banking.')->group(function () {
        
        // Bank Accounts API
        Route::prefix('accounts')->name('accounts.')->group(function () {
            Route::get('/', [BankAccountApiController::class, 'index'])->name('index');
            Route::post('/', [BankAccountApiController::class, 'store'])->name('store');
            Route::get('/stats', [BankAccountApiController::class, 'getStats'])->name('stats');
            Route::get('/{account}', [BankAccountApiController::class, 'show'])->name('show');
            Route::put('/{account}', [BankAccountApiController::class, 'update'])->name('update');
            Route::delete('/{account}', [BankAccountApiController::class, 'destroy'])->name('destroy');
            
            // Actions spÃ©cifiques
            Route::get('/{account}/balance', [BankAccountApiController::class, 'getBalance'])->name('balance');
            Route::patch('/{account}/toggle-status', [BankAccountApiController::class, 'toggleStatus'])->name('toggle-status');
        });
        
    });
    
    // Sale Returns API
    Route::prefix('sales')->name('api.sales.')->group(function () {
        Route::get('/{sale}/details', [SaleReturnController::class, 'getSaleDetails'])->name('details');
    });
    
});

/*
|--------------------------------------------------------------------------
| Product Search API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('products')->name('api.products.')->group(function () {
    
    // Recherche générale
    Route::get('search', [ProductSearchController::class, 'search'])
         ->name('search');
    
    // Recherche spÃ©cialisÃ©e pour les ventes
    Route::get('search/sales', [ProductSearchController::class, 'searchForSales'])
         ->name('search.sales');
    
    // Recherche par code-barres
    Route::get('search/barcode', [ProductSearchController::class, 'searchByBarcode'])
         ->name('search.barcode');
    
    // Suggestions de produits
    Route::get('suggestions', [ProductSearchController::class, 'getSuggestions'])
         ->name('suggestions');
    
    // VÃ©rification de disponibilitÃ©
    Route::get('{product}/availability', [ProductSearchController::class, 'checkAvailability'])
         ->name('availability');
    
    // Administration - Clear cache (protÃ©gÃ© par middleware admin)
    Route::delete('search/cache', [ProductSearchController::class, 'clearCache'])
         ->name('search.cache.clear')
         ->middleware('auth', 'can:admin');
});