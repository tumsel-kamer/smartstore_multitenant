<?php

// ===== routes/modules/inventory.php =====
use App\Http\Controllers\InventoryAdjustmentController;
use Illuminate\Support\Facades\Route;

// ✅ Log pour vérifier que le fichier est bien chargé
\Log::info('✅ Fichier inventory.php chargé');

// ✅ IMPORTANT : Utiliser 'inventory-adjustments.' (avec tirets) pour correspondre aux vues
Route::prefix('inventory/adjustments')->name('inventory-adjustments.')->middleware('can:gerer-inventaire')->group(function () {
    // CRUD Resourceful Routes
    Route::get('/', [InventoryAdjustmentController::class, 'index'])->name('index');
    Route::get('/create', [InventoryAdjustmentController::class, 'create'])->name('create');
    Route::post('/', [InventoryAdjustmentController::class, 'store'])->name('store');
    Route::get('/{adjustment}', [InventoryAdjustmentController::class, 'show'])->name('show');
    Route::get('/{adjustment}/edit', [InventoryAdjustmentController::class, 'edit'])->name('edit');
    Route::put('/{adjustment}', [InventoryAdjustmentController::class, 'update'])->name('update');
    Route::delete('/{adjustment}', [InventoryAdjustmentController::class, 'destroy'])->name('destroy');

    // Custom Actions
    Route::post('/{adjustment}/approve', [InventoryAdjustmentController::class, 'processApproval'])->name('approve');
    Route::post('/{adjustment}/reject', [InventoryAdjustmentController::class, 'reject'])->name('reject');
    Route::post('/{adjustment}/cancel', [InventoryAdjustmentController::class, 'cancel'])->name('cancel');
    Route::get('/{adjustment}/print', [InventoryAdjustmentController::class, 'print'])->name('print');

    // Reports & Exports
    Route::get('/reports/summary', [InventoryAdjustmentController::class, 'reportsSummary'])->name('reports.summary');
    Route::get('/export', [InventoryAdjustmentController::class, 'export'])->name('export');
});