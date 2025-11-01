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
    // GLOBAL ORDER RETURNS ROUTES
    // ============================================
    Route::prefix('orders-returns')->name('orders-returns.')->group(function () {
        Route::get('/', [OrderReturnController::class, 'indexAll'])
            ->middleware('can:voir-commandes')
            ->name('index');

        Route::get('/create', [OrderReturnController::class, 'createGlobal'])
            ->middleware('can:creer-commandes')
            ->name('create-global');
        
        Route::post('/', [OrderReturnController::class, 'storeGlobal'])
           ->middleware('can:creer-commandes')
           ->name('store-global');

        Route::get('/pending', [OrderReturnController::class, 'showGlobalPending'])
            ->middleware('can:voir-commandes')
            ->name('pending');

        Route::get('/reports', [OrderReturnController::class, 'reports'])
            ->middleware('can:voir-rapports')
            ->name('reports');
        
        Route::get('/{return}', [OrderReturnController::class, 'showGlobal'])
            ->middleware('can:voir-commandes')
            ->name('show');
        
        Route::patch('/{return}/status', [OrderReturnController::class, 'updateStatusGlobal'])
            ->middleware('can:modifier-commandes')->name('updateStatus');
        
        Route::post('/bulk-action', [OrderReturnController::class, 'bulkAction'])
            ->middleware('can:modifier-commandes')->name('bulk-action');
    });

    // ============================================
    // BACKWARD COMPATIBILITY - Fix missing route
    // ============================================
    Route::get('order-returns', [OrderReturnController::class, 'indexAll'])
        ->name('order-returns.index')
        ->middleware('permission:voir-commandes');

    // ============================================
    // ORDER-SPECIFIC RETURNS ROUTES
    // ============================================
    Route::prefix('orders/{order}/returns')->name('orders.returns.')->group(function () {
        Route::get('/', [OrderReturnController::class, 'index'])
            ->name('index')
            ->middleware('permission:voir-commandes');
        
        Route::get('/create', [OrderReturnController::class, 'create'])
            ->name('create')
            ->middleware('permission:creer-commandes');
        
        Route::post('/', [OrderReturnController::class, 'store'])
            ->name('store')
            ->middleware('permission:creer-commandes');
        
        Route::get('/pending', [OrderReturnController::class, 'pending'])
            ->name('pending')
            ->middleware('permission:voir-commandes');
        
        Route::get('/{return}', [OrderReturnController::class, 'show'])
            ->name('show')
            ->middleware('permission:voir-commandes');
        
        Route::get('/{return}/edit', [OrderReturnController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:modifier-commandes');
        
        Route::patch('/{return}', [OrderReturnController::class, 'update'])
            ->name('update')
            ->middleware('permission:modifier-commandes');
        
        Route::patch('/{return}/status', [OrderReturnController::class, 'updateStatus'])
            ->name('updateStatus')
            ->middleware('permission:modifier-commandes');
        
        Route::delete('/{return}', [OrderReturnController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:supprimer-commandes');
        
        Route::post('/bulk-action', [OrderReturnController::class, 'bulkAction'])
            ->name('bulk-action')
            ->middleware('permission:modifier-commandes');
    });
});