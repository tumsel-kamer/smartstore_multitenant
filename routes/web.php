<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
returns routesuse App\Http\Controllers\SaleReturnController;
// Correct the namespace for your SaleReturnController.
// The path below is an example, please adjust it to your actual namespace.
use App\Http\Controllers\Sales\SaleReturnController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Profile routes from Laravel Breeze/Jetstream
    Route::resource('profile', \App\Http\Controllers\ProfileController::class)->only(['edit', 'update']);

    // Application Resource Routes
    Route::resource('sales', SaleController::class);
    Route::resource('products', ProductController::class);
    Route::resource('customers', CustomerController::class);

    // Sales Returns Routes
    Route::patch('sales/returns/{return}/status', [SaleReturnController::class, 'updateStatus'])->name('sales.returns.updateStatus');
    Route::resource('sales/returns', SaleReturnController::class)->names('sales.returns')->except(['edit', 'update']);


    // --- ADMINISTRATION ROUTES ---
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('can:gerer-utilisateurs-systeme') // Protège tout le groupe admin
        ->group(function () {

        // User Management
        Route::get('users/export', [AdminUserController::class, 'export'])->name('users.export');
        Route::post('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggleStatus');
        Route::post('users/{user}/toggle-email-verification', [AdminUserController::class, 'toggleEmailVerification'])->name('users.toggleEmailVerification');
        Route::resource('users', AdminUserController::class);

        // Roles & Permissions Management (RESTful)
        Route::resource('roles', RoleController::class)->except(['create', 'show', 'edit']);
        Route::resource('permissions', PermissionController::class)->only(['store', 'destroy']);
        
        // Custom action route
        Route::get('roles/integrity-check', [RoleController::class, 'integrityCheck'])->name('roles.integrity-check');
    });
});

require __DIR__.'/auth.php';