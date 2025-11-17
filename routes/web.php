<?php
/**
 * Route principal pour SmartStore - Version Complète
 * @author BANG NTEME Jean-Baptiste
 * @version 2.0.1
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CustomerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================================
// 1. ROUTES PUBLIQUES
// =========================================
Route::get('/', function () {
    return redirect()->route('login');
});

// =========================================
// 2. ROUTES D'AUTHENTIFICATION (BREEZE)
// =========================================
require __DIR__.'/auth.php';

// =========================================
// 3. ROUTES AUTHENTIFIÉES
// =========================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Routes qui ne nécessitent PAS de boutique active
    $moduleFilesWithoutStore = ['stores.php', 'profile.php'];
    foreach ($moduleFilesWithoutStore as $file) {
        require __DIR__ . '/modules/' . $file;
    }
    
    // Routes qui NÉCESSITENT une boutique active
    Route::middleware(['ensure.store'])->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        
        $moduleFiles = [
            'settings.php',         // ✅ MISE À JOUR
            'admin.php',            // Administration
            'customers.php',        // Clients et groupes
            'products.php',         // ✅ MISE À JOUR - Produits et catégories
            'sales.php',            // Ventes et retours
            'orders.php',           // Commandes
            'quotes.php',           // Devis/Proformas
            'expenses.php',         // Dépenses
            'expense-categories.php', // Catégories de dépenses
            'receivables.php',      // ✅ NOUVEAU - Créances
            'inventory.php',        // ✅ NOUVEAU - Inventaire
            'banking.php',          // ✅ MISE À JOUR - Banque complète
            'reports.php',          // ✅ MISE À JOUR - Rapports complets
        ];
        
        $modulesPath = __DIR__ . '/modules';
        foreach ($moduleFiles as $file) {
            $filePath = $modulesPath . '/' . $file;
            if (file_exists($filePath)) {
                require $filePath;
            } else {
                \Log::warning("Fichier de routes du module manquant: {$file}");
            }
        }
    });
});

// =========================================
// 4. ROUTES DE DEBUG (À SUPPRIMER EN PRODUCTION)
// =========================================
if (config('app.debug')) {
    
    // Test basique
    Route::get('/test-basic', function () {
        return response()->json([
            'status' => 'OK',
            'message' => 'Laravel fonctionne',
            'timestamp' => now(),
        ]);
    });
    
    // Debug permissions
    Route::middleware(['auth'])->get('/test-permissions', function () {
        try {
            $user = auth()->user();
            
            $permissions = [
                'voir-commandes' => $user->can('voir-commandes'),
                'creer-commandes' => $user->can('creer-commandes'),
                'modifier-commandes' => $user->can('modifier-commandes'),
                'supprimer-commandes' => $user->can('supprimer-commandes'),
                'gerer-inventaire' => $user->can('gerer-inventaire'),
                'gerer-creances' => $user->can('gerer-creances'),
                'gerer-banque' => $user->can('gerer-banque'),
            ];
            
            return response()->json([
                'user' => $user->email,
                'permissions' => $permissions,
                'roles' => $user->roles->pluck('name'),
                'all_permissions' => $user->getAllPermissions()->pluck('name'),
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    });
    
    // Debug vérification permission
    Route::middleware(['auth'])->get('/api/v1/debug/check-permission/{permissionName}', function ($permissionName) {
        try {
            $user = auth()->user();
            $hasPermission = $user->can($permissionName);

            return response()->json([
                'status' => 'success',
                'permission' => $permissionName,
                'granted' => $hasPermission,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'roles' => $user->getRoleNames(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la vérification de la permission : ' . $e->getMessage()
            ], 500);
        }
    })->name('api.debug.check-permission');
    
    // Debug général
    Route::middleware(['auth'])->get('/debug/system', function () {
        try {
            $user = auth()->user();
            
            $userData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->roles->pluck('name')->toArray(),
                'permissions' => $user->getAllPermissions()->pluck('name')->toArray(),
                'store_id' => $user->store_id,
                'store' => $user->store ? $user->store->name : null,
            ];
            
            // Vérifier les routes
            $routes = [
                'dashboard' => route('dashboard', [], false),
                'sales.create' => route('sales.create', [], false),
                'orders.create' => route('orders.create', [], false),
                'products.trashed' => route('products.trashed', [], false),
                'inventory.adjustments.index' => route('inventory.adjustments.index', [], false),
                'receivables.index' => route('receivables.index', [], false),
                'banking.dashboard' => route('banking.dashboard', [], false),
                'reports.index' => route('reports.index', [], false),
                'stores.index' => route('stores.index', [], false),
            ];
            
            return response()->json([
                'status' => 'success',
                'user' => $userData,
                'routes' => $routes,
                'env' => [
                    'app_env' => config('app.env'),
                    'app_debug' => config('app.debug'),
                    'db_connection' => config('database.default'),
                ],
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    });

    
}
