<?php
/**
 * ================================================================
<<<<<<< HEAD
 * FICHIER: routes/modules/stores.php (CORRIGÉ COMPLET)
=======
 * FICHIER 1: routes/modules/stores.php (CORRIGÉ)
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
 * ================================================================
 */

use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\StoreController;

/*
|--------------------------------------------------------------------------
| Routes pour la gestion des boutiques (Stores)
|--------------------------------------------------------------------------
*/

Route::prefix('stores')->name('stores.')->group(function () {
    
    // ✅ LECTURE : Accessible à tous les utilisateurs authentifiés
    Route::get('/', [StoreController::class, 'index'])->name('index');
    Route::get('/{store}', [StoreController::class, 'show'])->name('show');
    
    // ✅ CHANGER DE MAGASIN ACTIF : Accessible à tous
    Route::post('/{store}/switch', [StoreController::class, 'switch'])->name('switch');
    
<<<<<<< HEAD
    // ✅ GESTION DES UTILISATEURS D'UN MAGASIN
    Route::middleware('can:gerer-boutiques')->group(function () {
        Route::get('/{store}/users', [StoreController::class, 'users'])->name('users');
        Route::post('/{store}/users/assign', [StoreController::class, 'assignUser'])->name('users.assign');
        Route::post('/{store}/users/remove', [StoreController::class, 'removeUser'])->name('users.remove');
    });
    
=======
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
    // ✅ SYNCHRONISATION depuis .env (admin uniquement)
    Route::middleware('can:gerer-boutiques')->group(function () {
        Route::post('/sync', [StoreController::class, 'syncFromEnv'])->name('sync');
    });
    
    // ✅ CRUD COMPLET : Nécessite permission gerer-boutiques
    Route::middleware('can:gerer-boutiques')->group(function () {
        Route::get('/create', [StoreController::class, 'create'])->name('create');
        Route::post('/', [StoreController::class, 'store'])->name('store');
        Route::get('/{store}/edit', [StoreController::class, 'edit'])->name('edit');
        Route::put('/{store}', [StoreController::class, 'update'])->name('update');
        Route::delete('/{store}', [StoreController::class, 'destroy'])->name('destroy');
        
        // ✅ Gestion des paramètres du magasin
        Route::get('/{store}/settings', [StoreController::class, 'settings'])->name('settings');
        Route::put('/{store}/settings', [StoreController::class, 'updateSettings'])->name('settings.update');
    });
});

// ✅ ROUTE DE TEST (à supprimer en production)
if (config('app.debug')) {
    Route::middleware('auth')->get('/test-multistore', function() {
        $user = auth()->user();
        $store = $user->store;
        
        // Test des scopes automatiques
        $stats = [
            'Utilisateur' => $user->name,
            'Magasin actif' => $store?->name ?? 'Aucun',
            'ID Magasin' => $user->store_id ?? 'null',
            'Permissions' => $user->can('voir-tous-magasins') ? 'Admin (voir tous)' : 'Utilisateur normal',
            
            // Avec scope automatique (filtré par magasin)
            'Sales (scope auto)' => \App\Models\Sale::count(),
            'Products (scope auto)' => \App\Models\Product::count(),
            'Customers (scope auto)' => \App\Models\Customer::count(),
            'Expenses (scope auto)' => \App\Models\Expense::count(),
            
            // Sans scope (tous les magasins)
            'Sales (tous magasins)' => \App\Models\Sale::withoutGlobalScope('store')->count(),
            'Products (tous magasins)' => \App\Models\Product::withoutGlobalScope('store')->count(),
            'Customers (tous magasins)' => \App\Models\Customer::withoutGlobalScope('store')->count(),
            
            // Détails du magasin
            'Magasin - Nom' => $store?->name,
            'Magasin - Adresse' => $store?->address,
            'Magasin - Téléphone' => $store?->phone,
            'Magasin - Taux TVA' => $store?->tax_rate . '%',
        ];
        
        return view('test-multistore', compact('stats', 'store'));
    })->name('test.multistore');
<<<<<<< HEAD
}
=======
}
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
