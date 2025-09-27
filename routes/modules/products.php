<?php

// ===== routes/modules/products.php =====
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Specific product routes (soft deletes) must be before the resource route
Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
Route::patch('products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
Route::delete('products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete');

Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);