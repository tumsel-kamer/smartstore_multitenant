<?php

// ===== routes/modules/inventory.php =====
use App\Http\Controllers\InventoryAdjustmentController;
use Illuminate\Support\Facades\Route;

// ✅ AJOUT : Log pour vérifier que le fichier est bien chargé
\Log::info('✅ Fichier inventory.php chargé');

Route::prefix('inventory-adjustments')->name('inventory-adjustments.')->group(function () {
    Route::get('/', [InventoryAdjustmentController::class, 'index'])->name('index');
    Route::get('/create', [InventoryAdjustmentController::class, 'create'])->name('create');
    Route::post('/', [InventoryAdjustmentController::class, 'store'])->name('store');
    // ✅ AJOUT : Routes pour les rapports
    Route::get('/reports/summary', [InventoryAdjustmentController::class, 'reportsSummary'])->name('reports');
    Route::get('/export', [InventoryAdjustmentController::class, 'export'])->name('export');
    Route::get('/{adjustment}', [InventoryAdjustmentController::class, 'show'])->name('show');
    Route::get('/{adjustment}/edit', [InventoryAdjustmentController::class, 'edit'])->name('edit');
    Route::put('/{adjustment}', [InventoryAdjustmentController::class, 'update'])->name('update');
    Route::delete('/{adjustment}', [InventoryAdjustmentController::class, 'destroy'])->name('destroy');
    Route::post('/{adjustment}/approve', [InventoryAdjustmentController::class, 'processApproval'])->name('approve');
    Route::post('/{adjustment}/cancel', [InventoryAdjustmentController::class, 'cancel'])->name('cancel');
    
});