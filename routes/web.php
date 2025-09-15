<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerGroupController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleReturnController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderReturnController;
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
    Route::resource('categories', CategoryController::class);
    Route::resource('orders', OrderController::class); 

    // Customer Import/Export Routes (must be before resource routes)
    Route::get('customers/import', [CustomerController::class, 'import'])->name('customers.import');
    Route::post('customers/import', [CustomerController::class, 'handleImport'])->name('customers.handleImport');
    Route::get('customers/export', [CustomerController::class, 'export'])->name('customers.export');
    
    // Customer Search/Stats Routes (if needed)
    Route::get('customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::get('customers/quick-stats', [CustomerController::class, 'quickStats'])->name('customers.quickStats');
    Route::get('customers/{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('customers.getCustomerStats');
    Route::patch('customers/{customer}/credit-limit', [CustomerController::class, 'updateCreditLimit'])->name('customers.updateCreditLimit');
    Route::patch('customers/{customer}/status', [CustomerController::class, 'updateStatus'])->name('customers.updateStatus');
    
    // API routes for customers
    Route::get('api/customers/search', [CustomerController::class, 'searchApi'])->name('customers.searchApi');

    // Application Resource Routes
    Route::resource('customers', CustomerController::class);

    // Customer Groups Routes
    Route::prefix('customers/groups')->name('customers.groups.')->group(function () {
        Route::get('/', [CustomerGroupController::class, 'index'])->name('index');
        Route::get('/create', [CustomerGroupController::class, 'create'])->name('create');
        Route::post('/', [CustomerGroupController::class, 'store'])->name('store');
        Route::get('/{customerGroup}', [CustomerGroupController::class, 'show'])->name('show');
        Route::get('/{customerGroup}/edit', [CustomerGroupController::class, 'edit'])->name('edit');
        Route::put('/{customerGroup}', [CustomerGroupController::class, 'update'])->name('update');
        Route::delete('/{customerGroup}', [CustomerGroupController::class, 'destroy'])->name('destroy');
    });

    // Global Order Returns Routes
    Route::get('order-returns', [OrderReturnController::class, 'indexAll'])->name('order-returns.index');
    Route::get('order-returns/create', [OrderReturnController::class, 'createGlobal'])->name('order-returns.create');
    Route::post('order-returns', [OrderReturnController::class, 'storeGlobal'])->name('order-returns.store');
    Route::get('order-returns/pending', [OrderReturnController::class, 'showGlobalPending'])->name('order-returns.pending');
    Route::get('order-returns/{return}', [OrderReturnController::class, 'showGlobal'])->name('order-returns.show');
    Route::patch('order-returns/{return}/status', [OrderReturnController::class, 'updateStatusGlobal'])->name('order-returns.updateStatus');
    Route::post('order-returns/bulk-action', [OrderReturnController::class, 'bulkAction'])->name('order-returns.bulk-action');
    Route::get('order-returns/reports', [OrderReturnController::class, 'reports'])->name('order-returns.reports');

    // Order-specific Returns Routes
    Route::get('orders/{order}/returns', [OrderReturnController::class, 'index'])->name('orders.returns.index');
    Route::get('orders/{order}/returns/create', [OrderReturnController::class, 'create'])->name('orders.returns.create');
    Route::post('orders/{order}/returns', [OrderReturnController::class, 'store'])->name('orders.returns.store');
    Route::get('orders/{order}/returns/pending', [OrderReturnController::class, 'pending'])->name('orders.returns.pending');
    Route::get('orders/{order}/returns/{return}', [OrderReturnController::class, 'show'])->name('orders.returns.show');
    Route::get('orders/{order}/returns/{return}/edit', [OrderReturnController::class, 'edit'])->name('orders.returns.edit');
    Route::patch('orders/{order}/returns/{return}', [OrderReturnController::class, 'update'])->name('orders.returns.update');
    Route::patch('orders/{order}/returns/{return}/status', [OrderReturnController::class, 'updateStatus'])->name('orders.returns.updateStatus');
    Route::delete('orders/{order}/returns/{return}', [OrderReturnController::class, 'destroy'])->name('orders.returns.destroy');
    Route::post('orders/{order}/returns/bulk-action', [OrderReturnController::class, 'bulkAction'])->name('orders.returns.bulk-action');    
    
    // Orders specific routes (if you need any custom ones)
    Route::post('orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('orders/search/products', [OrderController::class, 'searchProducts'])->name('orders.searchProducts');

    // Sales Returns Routes - IMPORTANT: Specific routes must come BEFORE resource routes
    Route::get('sales/returns/reports', [SaleReturnController::class, 'reports'])->name('sales.returns.reports');
    Route::get('sales/returns/reports/export', [SaleReturnController::class, 'exportPdf'])->name('sales.returns.reports.export');
    Route::get('sales/returns/pending', [SaleReturnController::class, 'pending'])->name('sales.returns.pending');
    Route::patch('sales/returns/{return}/status', [SaleReturnController::class, 'updateStatus'])->name('sales.returns.updateStatus');
    Route::resource('sales/returns', SaleReturnController::class)->names('sales.returns')->except(['edit', 'update']);

    // --- ADMINISTRATION ROUTES ---
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('can:gerer-utilisateurs-systeme')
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