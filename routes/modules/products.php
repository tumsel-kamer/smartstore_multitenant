<?php

// ===== routes/modules/products.php =====
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// ==================== IMPORT/EXPORT ====================
// Import products
Route::get('products/import', [ProductController::class, 'importForm'])->name('products.import.form');
Route::post('products/import', [ProductController::class, 'import'])->name('products.import');

// Export products
Route::get('products/export', [ProductController::class, 'export'])->name('products.export');

// ==================== SOFT DELETES ====================
// Specific product routes (soft deletes) must be before the resource route
Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
Route::patch('products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
Route::delete('products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete');

// ==================== QUICK ACTIONS ====================
// Quick product creation from quotes
Route::post('products/quick-store', [ProductController::class, 'quickStore'])->name('products.quick-store');

// ==================== RESOURCE ROUTES ====================
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);