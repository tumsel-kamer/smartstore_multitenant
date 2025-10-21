<?php

use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\StoreController;

/*
|--------------------------------------------------------------------------
| Routes pour la gestion des boutiques (Stores)
|--------------------------------------------------------------------------
*/

Route::prefix('stores')->name('stores.')->group(function () {
    
    // Liste et affichage des boutiques
    Route::get('/', [StoreController::class, 'index'])->name('index');
    Route::get('/{store}', [StoreController::class, 'show'])->name('show');
    
    // Changer de boutique active
    Route::post('/{store}/switch', [StoreController::class, 'switch'])->name('switch');
    
    // CRUD complet (nécessite la permission gerer-parametres-generaux)
    Route::middleware('can:gerer-parametres-generaux')->group(function () {
        Route::get('/create', [StoreController::class, 'create'])->name('create');
        Route::post('/', [StoreController::class, 'store'])->name('store');
        Route::get('/{store}/edit', [StoreController::class, 'edit'])->name('edit');
        Route::put('/{store}', [StoreController::class, 'update'])->name('update');
        Route::delete('/{store}', [StoreController::class, 'destroy'])->name('destroy');
    });
});
