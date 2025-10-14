<?php
/**
 * Route principal pour SmartStore - Version Corrigée
 * @author BANG NTEME Jean-Baptiste
 * @version 1.1.0
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// =========================================
// 1. ROUTES PUBLIQUES
// =========================================
Route::get('/', function () {
    return redirect()->route('login');
});

// =========================================
// 2. ROUTES DE DEBUG (TEMPORAIRES)
// =========================================

// ✅ AJOUTEZ CETTE ROUTE TEMPORAIRE ICI
Route::post('customers/quick-store', [CustomerController::class, 'quickStore'])->name('customers.quick-store');

Route::middleware(['auth'])->get('/api/v1/debug/check-permission/{permissionName}', function ($permissionName) {
    try {
        $user = auth::user();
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
// Route de test basique (sans authentification)
Route::get('/test-basic', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'Laravel fonctionne',
        'timestamp' => now(),
    ]);
});

// Route de debug avec gestion d'erreurs
Route::middleware(['auth'])->get('/debug/orders', function () {
    try {
        $user = auth::user();
        
        // Test 1: Utilisateur
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ];
        
        // Test 2: Roles (avec vérification)
        try {
            $userData['roles'] = $user->roles->pluck('name')->toArray();
        } catch (\Exception $e) {
            $userData['roles_error'] = $e->getMessage();
        }
        
        // Test 3: Permissions (avec vérification)
        try {
            $userData['permissions'] = $user->getAllPermissions()->pluck('name')->toArray();
        } catch (\Exception $e) {
            $userData['permissions_error'] = $e->getMessage();
        }
        
        // Test 4: Clients
        $customersData = [];
        try {
            $customersData = [
                'total' => \App\Models\Customer::count(),
                'active' => \App\Models\Customer::where('status', 'active')->count(),
            ];
        } catch (\Exception $e) {
            $customersData['error'] = $e->getMessage();
        }
        
        // Test 5: Vues
        $viewsData = [
            'orders.create' => view()->exists('orders.create'),
            'orders.index' => view()->exists('orders.index'),
            'sales.create' => view()->exists('sales.create'),
        ];
        
        // Test 6: Routes
        $routesData = [
            'orders.create' => route('orders.create', [], false),
            'sales.create' => route('sales.create', [], false),
        ];
        
        return response()->json([
            'status' => 'success',
            'user' => $userData,
            'customers' => $customersData,
            'views' => $viewsData,
            'routes' => $routesData,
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
            'trace' => explode("\n", $e->getTraceAsString()),
        ], 500);
    }
});

// Route de test pour les permissions
Route::middleware(['auth'])->get('/test-permissions', function () {
    try {
        $user = auth::user();
        
        $permissions = [
            'voir-commandes' => $user->can('voir-commandes'),
            'creer-commandes' => $user->can('creer-commandes'),
            'modifier-commandes' => $user->can('modifier-commandes'),
            'supprimer-commandes' => $user->can('supprimer-commandes'),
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

// =========================================
// 3. ROUTES D'AUTHENTIFICATION (BREEZE)
// =========================================
require __DIR__.'/auth.php';

// =========================================
// 4. ROUTES AUTHENTIFIÉES
// =========================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard - DOIT être défini avant les modules
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    
    // Chargement des modules de manière sécurisée
    $modulesPath = __DIR__ . '/modules';
    
    if (is_dir($modulesPath)) {
        $moduleFiles = [
            'profile.php',
            'settings.php',
            'admin.php',
            'customers.php',
            'products.php',
            'sales.php',
            'orders.php',
            'quotes.php',
            'expenses.php',
            'expense-categories.php',
            'receivables.php',
            'inventory.php',
            'banking.php',
            'reports.php',
        ];
        
        foreach ($moduleFiles as $file) {
            $filePath = $modulesPath . '/' . $file;
            if (file_exists($filePath)) {
                require $filePath;
            }
        }
    }
});
