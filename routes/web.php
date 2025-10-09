<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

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