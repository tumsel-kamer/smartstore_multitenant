<?php

use App\Http\Controllers\InventoryAdjustmentController;
use Illuminate\Support\Facades\Route;

\Log::info('✅ Fichier inventory.php chargé');

Route::prefix('inventory/adjustments')->name('inventory-adjustments.')->middleware('can:gerer-inventaire')->group(function () {
    
    // ⚠️ ROUTES SPÉCIFIQUES EN PREMIER (sans paramètres)
    Route::get('/', [InventoryAdjustmentController::class, 'index'])->name('index');
    Route::get('/create', [InventoryAdjustmentController::class, 'create'])->name('create');
    
    // Reports & Exports (AVANT les routes avec {adjustment})
    Route::get('/reports/summary', [InventoryAdjustmentController::class, 'reportsSummary'])->name('reports.summary');
    Route::get('/export', [InventoryAdjustmentController::class, 'export'])->name('export');
    // ✅ ROUTE MANQUANTE - Ajoutez celle-ci
    Route::get('/reports', [InventoryAdjustmentController::class, 'reports'])->name('reports');
    
    // ROUTES AVEC PARAMÈTRES EN DERNIER
    Route::get('/{adjustment}', [InventoryAdjustmentController::class, 'show'])->name('show');
    Route::get('/{adjustment}/edit', [InventoryAdjustmentController::class, 'edit'])->name('edit');
    Route::get('/{adjustment}/print', [InventoryAdjustmentController::class, 'print'])->name('print');
    
    // POST/PUT/DELETE
    Route::post('/', [InventoryAdjustmentController::class, 'store'])->name('store');
    Route::put('/{adjustment}', [InventoryAdjustmentController::class, 'update'])->name('update');
    Route::delete('/{adjustment}', [InventoryAdjustmentController::class, 'destroy'])->name('destroy');
    
    // Custom Actions
    Route::post('/{adjustment}/approve', [InventoryAdjustmentController::class, 'processApproval'])->name('approve');
    Route::post('/{adjustment}/reject', [InventoryAdjustmentController::class, 'reject'])->name('reject');
    Route::post('/{adjustment}/cancel', [InventoryAdjustmentController::class, 'cancel'])->name('cancel');
});