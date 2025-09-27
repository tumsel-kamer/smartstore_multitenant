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
*/

// Sales API Routes (BEFORE resource route)
Route::get('sales/search/products', [SaleController::class, 'searchProducts'])->name('sales.searchProducts');
Route::post('sales/generate-quote', [SaleController::class, 'generateQuote'])->name('sales.generateQuote');
Route::get('sales/{sale}/receipt', [SaleController::class, 'generateReceipt'])->name('sales.receipt');

// Sales Returns Routes - IMPORTANT: Specific routes must come BEFORE resource routes
Route::prefix('sales/returns')->name('sales.returns.')->group(function () {
    Route::get('/reports', [SaleReturnController::class, 'reports'])->name('reports');
    Route::get('/reports/export', [SaleReturnController::class, 'exportPdf'])->name('reports.export');
    Route::get('/pending', [SaleReturnController::class, 'pending'])->name('pending');
    Route::patch('/{return}/status', [SaleReturnController::class, 'updateStatus'])->name('updateStatus');
    Route::post('/bulk-update', [SaleReturnController::class, 'bulkUpdate'])->name('bulkUpdate');
});

Route::resource('sales/returns', SaleReturnController::class)
    ->names('sales.returns')
    ->except(['edit', 'update']);

// SALES RESOURCE ROUTE - Must be AFTER all specific sales routes
Route::resource('sales', SaleController::class);