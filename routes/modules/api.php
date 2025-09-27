<?php

// ===== routes/modules/api.php =====
use App\Http\Controllers\InventoryAdjustmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->name('api.')->group(function () {
    Route::get('products/search', [InventoryAdjustmentController::class, 'searchProducts'])->name('products.search');
});