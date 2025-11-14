<?php

use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleReturnController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sales Routes
|--------------------------------------------------------------------------
|
| All routes related to sales management and returns
| 
| IMPORTANT: Routes are ordered to prevent conflicts:
| 1. Specific routes FIRST (search, generate-quote, etc.)
| 2. Nested resource routes (sales/returns)
| 3. Main resource route LAST (sales)
|
*/

// =========================================
// SECTION 1: SALES API & SPECIFIC ROUTES
// =========================================
// These MUST come before resource routes to avoid parameter conflicts

// At the top, BEFORE any {sale} parameter routes
Route::middleware('can:creer-ventes')->group(function () {
    Route::get('sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('sales', [SaleController::class, 'store'])->name('sales.store');
});

Route::middleware('can:creer-ventes')->group(function () {
    // Generate quote from sale draft
    Route::post('sales/generate-quote', [SaleController::class, 'generateQuote'])
        ->name('sales.generateQuote');
});

Route::middleware('can:voir-ventes')->group(function () {
    // Generate receipt for a specific sale
    // NOTE: This MUST be before resource route to avoid conflict with {sale} parameter
    Route::get('sales/{sale}/receipt', [SaleController::class, 'generateReceipt'])
        ->name('sales.receipt');
});

// At the bottom, AFTER any {sale} parameter routes
Route::middleware('can:voir-ventes')->group(function () {
    // Product search for sales creation
    Route::get('sales/search/products', [SaleController::class, 'searchProducts'])
        ->name('sales.searchProducts');
    
    // Sales search API for returns (NEW ROUTE)
    Route::post('sales/search', [SaleController::class, 'searchSales'])
        ->name('api.sales.search');
});

// =========================================
// SECTION 2: SALES RETURNS - SPECIFIC ROUTES
// =========================================
// These routes handle specific actions on returns (reports, pending, status updates)
// They MUST come BEFORE the resource route to avoid being matched as {return} parameter

Route::middleware('can:gerer-retours')->group(function () {
    
    Route::prefix('sales/returns')->name('sales.returns.')->group(function () {
        
        // === ROUTES POUR LA RECHERCHE ===
        // Recherche de ventes pour retours
        Route::post('search-sales', [SaleReturnController::class, 'searchSales'])
            ->name('searchSales');
        
        // Détails d'une vente pour retour
        Route::get('sale-details/{sale}', [SaleReturnController::class, 'getSaleDetails'])
            ->name('saleDetails');
        
        // Reports routes
        Route::get('reports', [SaleReturnController::class, 'reports'])
            ->name('reports');
        
        Route::get('reports/export', [SaleReturnController::class, 'exportPdf'])
            ->name('reports.export');
        
        // Pending returns list
        Route::get('pending', [SaleReturnController::class, 'pending'])
            ->name('pending');
        
        // Status update for a specific return
        // NOTE: {return} here is a route parameter, not the resource parameter
        Route::patch('{return}/status', [SaleReturnController::class, 'updateStatus'])
            ->name('updateStatus');
        
        // Bulk update for multiple returns
        Route::post('bulk-update', [SaleReturnController::class, 'bulkUpdate'])
            ->name('bulkUpdate');
    });
    
});

// =========================================
// SECTION 3: SALES RETURNS - RESOURCE ROUTES
// =========================================
// Standard CRUD operations for sales returns
// This comes AFTER specific routes to avoid conflicts

Route::middleware('can:gerer-retours')->group(function () {
    
    Route::resource('sales/returns', SaleReturnController::class)
        ->names('sales.returns')
        ->except(['edit', 'update']); // Excluded: use updateStatus instead
        
    /*
     * Generated routes:
     * GET    /sales/returns .................... sales.returns.index
     * GET    /sales/returns/create ............. sales.returns.create
     * POST   /sales/returns .................... sales.returns.store
     * GET    /sales/returns/{return} ........... sales.returns.show
     * DELETE /sales/returns/{return} ........... sales.returns.destroy
     */
});

// =========================================
// SECTION 4: SALES - MAIN RESOURCE ROUTES
// =========================================
// MUST BE LAST to avoid conflicts with other sales/* routes

// Index & Show (Read operations)
Route::middleware('can:voir-ventes')->group(function () {
    Route::resource('sales', SaleController::class)
        ->only(['index', 'show']);
});

// Create & Store (Write operations)
Route::middleware('can:creer-ventes')->group(function () {
    Route::resource('sales', SaleController::class)
        ->only(['create', 'store']);
});

// Edit & Update (Modify operations)
Route::middleware('can:modifier-ventes')->group(function () {
    Route::resource('sales', SaleController::class)
        ->only(['edit', 'update']);
});

// Destroy (Delete operations)
Route::middleware('can:supprimer-ventes')->group(function () {
    Route::resource('sales', SaleController::class)
        ->only(['destroy']);
});

/*
 * Generated routes for Sales:
 * GET    /sales ........................... sales.index
 * GET    /sales/create .................... sales.create
 * POST   /sales ........................... sales.store
 * GET    /sales/{sale} .................... sales.show
 * GET    /sales/{sale}/edit ............... sales.edit
 * PUT    /sales/{sale} .................... sales.update
 * DELETE /sales/{sale} .................... sales.destroy
 */

// =========================================
// ROUTE SUMMARY
// =========================================
/*
 * Sales Routes:
 * - GET    /sales/search/products ............ Sales product search
 * - POST   /sales/search .................... Sales search for returns (NEW)
 * - POST   /sales/generate-quote ............. Generate quote
 * - GET    /sales/{sale}/receipt ............. Generate receipt
 * - GET    /sales ............................ List all sales
 * - GET    /sales/create ..................... Create new sale form
 * - POST   /sales ............................ Store new sale
 * - GET    /sales/{sale} ..................... Show sale details
 * - GET    /sales/{sale}/edit ................ Edit sale form
 * - PUT    /sales/{sale} ..................... Update sale
 * - DELETE /sales/{sale} ..................... Delete sale
 * 
 * Sales Returns Routes:
 * - POST   /sales/returns/search-sales ..... Recherche de ventes pour retours
 * - GET    /sales/returns/sale-details/{sale} ... Détails d'une vente pour retour
 * - GET    /sales/returns/reports ........... Rapports des retours
 * - GET    /sales/returns/reports/export .... Export PDF des rapports
 * - GET    /sales/returns/pending ........... Liste des retours en attente
 * - PATCH  /sales/returns/{return}/status ... Mettre à jour le statut d'un retour
 * - POST   /sales/returns/bulk-update ....... Mise à jour groupée des retours
 * - GET    /sales/returns ................... Liste de tous les retours
 * - GET    /sales/returns/create ............ Formulaire de création
 * - POST   /sales/returns ................... Créer un retour
 * - GET    /sales/returns/{return} .......... Détails d'un retour
 * - DELETE /sales/returns/{return} .......... Supprimer un retour
 */