<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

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

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// All authenticated routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    
    // Include modular route files
    require __DIR__.'/modules/profile.php';
    require __DIR__.'/modules/settings.php';
    require __DIR__.'/modules/reports.php';
    require __DIR__.'/modules/customers.php';
    require __DIR__.'/modules/quotes.php';
    require __DIR__.'/modules/sales.php';
    require __DIR__.'/modules/admin.php';
    require __DIR__.'/modules/products.php';
    require __DIR__.'/modules/orders.php';
    require __DIR__.'/modules/expenses.php';
    require __DIR__.'/modules/expense-categories.php';
    require __DIR__.'/modules/receivables.php';
    require __DIR__.'/modules/inventory.php';
    require __DIR__.'/modules/banking.php';
    require __DIR__.'/modules/api.php';
});

// Auth routes (Breeze)
require __DIR__.'/auth.php';