<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderReturnController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Orders Module Routes
|--------------------------------------------------------------------------
|
| All routes related to orders management and returns
| CRITICAL ORDER: Specific routes BEFORE parameterized routes
|
*/

Route::middleware(['auth'])->group(function () {
    
    // ============================================
    // ROUTES SPÉCIFIQUES (DOIVENT ÊTRE EN PREMIER)
    // ============================================
    
    // Recherche de produits (AJAX) - AVANT orders/{order}
    Route::get('orders/search/products', [OrderController::class, 'searchProducts'])
        ->name('orders.searchProducts');
    
    // Création de commande - AVANT orders/{order}
    Route::get('orders/create', [OrderController::class, 'create'])
        ->name('orders.create')
        ->middleware('permission:creer-commandes');
    
    // ============================================
    // ROUTES PRINCIPALES
    // ============================================
    
    // Liste des commandes
    Route::get('orders', [OrderController::class, 'index'])
        ->name('orders.index')
        ->middleware('permission:voir-commandes');
    
    // Créer une commande (POST)
    Route::post('orders', [OrderController::class, 'store'])
        ->name('orders.store')
        ->middleware('permission:creer-commandes');

     // AJOUTER CETTE ROUTE - Elle doit être AVANT les routes avec {order}
    Route::post('orders/{order}/add-item', [OrderController::class, 'addToOrder'])
        ->name('orders.add-item')
        ->middleware('permission:modifier-commandes');
    
    // ============================================
    // ROUTES AVEC PARAMÈTRE {order}
    // Ces routes doivent venir APRÈS les routes spécifiques
    // ============================================
    
    // Actions spécifiques sur une commande
    Route::post('orders/{order}/update-status', [OrderController::class, 'updateStatus'])
        ->name('orders.updateStatus')
        ->middleware('permission:modifier-commandes');
    
    Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])
        ->name('orders.cancel')
        ->middleware('permission:modifier-commandes');
    
    // CRUD sur une commande spécifique
    Route::get('orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show')
        ->middleware('permission:voir-commandes');
    
    Route::get('orders/{order}/edit', [OrderController::class, 'edit'])
        ->name('orders.edit')
        ->middleware('permission:modifier-commandes');
    
    Route::put('orders/{order}', [OrderController::class, 'update'])
        ->name('orders.update')
        ->middleware('permission:modifier-commandes');
    
    Route::patch('orders/{order}', [OrderController::class, 'update'])
        ->middleware('permission:modifier-commandes');
    
    Route::delete('orders/{order}', [OrderController::class, 'destroy'])
        ->name('orders.destroy')
        ->middleware('permission:supprimer-commandes');
    
    // ============================================
    // GLOBAL ORDER RETURNS ROUTES (orders-returns)
    // ============================================
    Route::prefix('orders-returns')->name('orders-returns.')->group(function () {
        // Routes spécifiques AVANT les routes paramétrées
        Route::get('/create', [OrderReturnController::class, 'createGlobal'])
            ->middleware('can:creer-retours')
            ->name('create');
        
        Route::get('/pending', [OrderReturnController::class, 'showGlobalPending'])
            ->middleware('can:voir-retours')
            ->name('pending');

        Route::get('/reports', [OrderReturnController::class, 'reports'])
            ->middleware('can:voir-rapports')
            ->name('reports');
        
        // Liste principale
        Route::get('/', [OrderReturnController::class, 'indexAll'])
            ->middleware('can:voir-retours')
            ->name('index');

        // Créer (POST)
        Route::post('/', [OrderReturnController::class, 'storeGlobal'])
        ->middleware('can:creer-retours')
        ->name('store');
        
        // Actions spécifiques
        Route::post('/bulk-action', [OrderReturnController::class, 'bulkAction'])
            ->middleware('can:modifier-retours')
            ->name('bulk-action');
        
        // Routes avec paramètre {return}
        Route::get('/{return}', [OrderReturnController::class, 'showGlobal'])
            ->middleware('can:voir-retours')
            ->name('show');
        
        Route::patch('/{return}/status', [OrderReturnController::class, 'updateStatusGlobal'])
            ->middleware('can:modifier-retours')
            ->name('updateStatus');  
        
        Route::get('/{orderReturn}/edit', [OrderReturnController::class, 'edit'])
            ->middleware('can:modifier-retours')
            ->name('edit');
        
        Route::put('/{orderReturn}', [OrderReturnController::class, 'update'])
            ->middleware('can:modifier-retours')
            ->name('update');
        
        Route::patch('/{orderReturn}', [OrderReturnController::class, 'update'])
            ->middleware('can:modifier-retours');
        
        Route::post('/{orderReturn}/process', [OrderReturnController::class, 'processApproval'])
            ->middleware('can:modifier-retours')
            ->name('process');
        
        Route::post('/{orderReturn}/cancel', [OrderReturnController::class, 'cancel'])
            ->middleware('can:modifier-retours')
            ->name('cancel');
        
        Route::delete('/{orderReturn}', [OrderReturnController::class, 'destroy'])
            ->middleware('can:supprimer-retours')
            ->name('destroy');
    });

    // ============================================
    // BACKWARD COMPATIBILITY
    // ============================================
    Route::get('order-returns', function () {
        return redirect()->route('orders-returns.index');
    })->name('order-returns.index');

    // ============================================
    // ORDER-SPECIFIC RETURNS ROUTES (optionnel)
    // Ces routes permettent d'accéder aux retours d'une commande spécifique
    // ============================================
    Route::prefix('orders/{order}/returns')->name('orders.returns.')->group(function () {
        Route::get('/', [OrderReturnController::class, 'indexForOrder'])
            ->name('index')
            ->middleware('permission:voir-retours');
        
        Route::get('/create', [OrderReturnController::class, 'createForOrder'])
            ->name('create')
            ->middleware('permission:creer-retours');
        
        Route::post('/', [OrderReturnController::class, 'storeForOrder'])
            ->name('store')
            ->middleware('permission:creer-retours');
    });
});