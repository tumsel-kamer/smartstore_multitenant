<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderReturnController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Orders Routes
|--------------------------------------------------------------------------
|
| All routes related to orders management and returns
|
*/

// Routes pour la création et le stockage des commandes
Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');



// Orders specific routes (BEFORE resource route)
Route::get('orders/search/products', [OrderController::class, 'searchProducts'])->name('orders.searchProducts');
Route::post('orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

// Global Order Returns Routes (for managing all returns from any order)
Route::prefix('orders-returns')->name('orders-returns.')->group(function () {
    Route::get('/', [OrderReturnController::class, 'indexAll'])->name('index');
    Route::get('/create', [OrderReturnController::class, 'createGlobal'])->name('create');
    Route::post('/', [OrderReturnController::class, 'storeGlobal'])->name('store');
    Route::get('/pending', [OrderReturnController::class, 'showGlobalPending'])->name('pending');
    Route::get('/{return}', [OrderReturnController::class, 'showGlobal'])->name('show');
    Route::patch('/{return}/status', [OrderReturnController::class, 'updateStatusGlobal'])->name('updateStatus');
    Route::post('/bulk-action', [OrderReturnController::class, 'bulkAction'])->name('bulk-action');
    Route::get('/reports', [OrderReturnController::class, 'reports'])->name('reports');
});

// Order-specific Returns Routes (for returns related to a single order)
Route::prefix('orders/{order}/returns')->name('orders.returns.')->group(function () {
    Route::get('/', [OrderReturnController::class, 'index'])->name('index');
    Route::get('/create', [OrderReturnController::class, 'create'])->name('create');
    Route::post('/', [OrderReturnController::class, 'store'])->name('store');
    Route::get('/pending', [OrderReturnController::class, 'pending'])->name('pending');
    Route::get('/{return}', [OrderReturnController::class, 'show'])->name('show');
    Route::get('/{return}/edit', [OrderReturnController::class, 'edit'])->name('edit');
    Route::patch('/{return}', [OrderReturnController::class, 'update'])->name('update');
    Route::patch('/{return}/status', [OrderReturnController::class, 'updateStatus'])->name('updateStatus');
    Route::delete('/{return}', [OrderReturnController::class, 'destroy'])->name('destroy');
    Route::post('/bulk-action', [OrderReturnController::class, 'bulkAction'])->name('bulk-action');
});