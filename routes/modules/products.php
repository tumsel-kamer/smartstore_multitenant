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

// Routes pour les catégories
Route::resource('categories', CategoryController::class);

// Route pour créer une catégorie avec plusieurs sous-catégories
Route::post('categories/store-multiple', [CategoryController::class, 'storeMultiple'])
    ->name('categories.store-multiple');

// Route pour ajouter des sous-catégories à une catégorie existante
Route::post('categories/{category}/add-subcategories', [CategoryController::class, 'addSubcategories'])
    ->name('categories.add-subcategories');

// Routes API pour les catégories (pour les selects dynamiques)


// ==================== CATEGORIES API ====================
// API routes for hierarchical categories (must be before resource routes)
Route::get('categories/api/parents', [CategoryController::class, 'getParentCategories'])
    ->name('categories.api.parents');
Route::get('categories/api/children/{parent}', [CategoryController::class, 'getChildCategories'])
    ->name('categories.api.children');
Route::get('categories/api/hierarchy', [CategoryController::class, 'getCategoryHierarchy'])
    ->name('categories.api.hierarchy');
Route::get('categories/api/subcategories', [CategoryController::class, 'getSubcategories'])
    ->name('categories.api.subcategories');

// ==================== RESOURCE ROUTES ====================
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);