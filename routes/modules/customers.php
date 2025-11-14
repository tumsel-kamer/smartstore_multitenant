<?php

use App\Exports\SalesExport;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerGroupController;
use App\Http\Controllers\CustomerDocumentController;
use App\Http\Controllers\CustomerInteractionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
|
| All routes related to customer management, groups, documents and interactions
|
*/

// ✅ ROUTES DE CRÉATION RAPIDE (DOIT ÊTRE EN PREMIER)
Route::post('customers/quick-store', [CustomerController::class, 'quickStore'])->name('customers.quick-store');

// Customer Import/Export Routes (must be BEFORE resource routes)
Route::get('customers/import', [CustomerController::class, 'import'])->name('customers.import');
Route::post('customers/import', [CustomerController::class, 'handleImport'])->name('customers.handleImport');
Route::get('export/excel', [CustomerController::class, 'exportExcel'])->name('export.excel');
Route::get('customers/export', [CustomerController::class, 'export'])->name('customers.export');

// ✅ ROUTE POUR LE TEMPLATE D'IMPORTATION
Route::get('customers/download-template', [CustomerController::class, 'downloadTemplate'])->name('customers.download-template');

// Customer Search/Stats Routes 
Route::get('customers/search', [CustomerController::class, 'search'])->name('customers.search');
Route::get('customers/quick-stats', [CustomerController::class, 'quickStats'])->name('customers.quickStats');

// API routes for customers
Route::get('api/customers/search', [CustomerController::class, 'searchApi'])->name('customers.searchApi');

// Customer Groups Routes (BEFORE customers resource route to avoid conflicts)
Route::prefix('customers/groups')->name('customers.groups.')->group(function () {
    Route::get('/', [CustomerGroupController::class, 'index'])->name('index');
    Route::get('/create', [CustomerGroupController::class, 'create'])->name('create');
    Route::post('/', [CustomerGroupController::class, 'store'])->name('store');
    Route::get('/{customerGroup}', [CustomerGroupController::class, 'show'])->name('show');
    Route::get('/{customerGroup}/edit', [CustomerGroupController::class, 'edit'])->name('edit');
    Route::put('/{customerGroup}', [CustomerGroupController::class, 'update'])->name('update');
    Route::delete('/{customerGroup}', [CustomerGroupController::class, 'destroy'])->name('destroy');
});

// Customer Documents Routes (BEFORE resource route)
Route::prefix('customers/{customer}/documents')->name('customers.documents.')->group(function () {
    Route::get('/', [CustomerDocumentController::class, 'index'])->name('index');
    Route::post('/', [CustomerDocumentController::class, 'store'])->name('store');
    Route::get('/stats', [CustomerDocumentController::class, 'getDocumentStats'])->name('stats');
    Route::get('/search', [CustomerDocumentController::class, 'search'])->name('search');
    Route::get('/{document}/download', [CustomerDocumentController::class, 'download'])->name('download');
    Route::get('/{document}/preview', [CustomerDocumentController::class, 'preview'])->name('preview');
    Route::patch('/{document}', [CustomerDocumentController::class, 'updateMetadata'])->name('updateMetadata');
    Route::delete('/{document}', [CustomerDocumentController::class, 'destroy'])->name('destroy');
});

// Customer Interactions Routes (BEFORE resource route)
Route::prefix('customers/{customer}/interactions')->name('customers.interactions.')->group(function () {
    Route::get('/', [CustomerInteractionController::class, 'index'])->name('index');
    Route::get('/create', [CustomerInteractionController::class, 'create'])->name('create');
    Route::post('/', [CustomerInteractionController::class, 'store'])->name('store');
    Route::get('/stats', [CustomerInteractionController::class, 'getInteractionStats'])->name('stats');
    Route::get('/recent', [CustomerInteractionController::class, 'getRecentInteractions'])->name('recent');
    Route::get('/{interaction}', [CustomerInteractionController::class, 'show'])->name('show');
    Route::get('/{interaction}/edit', [CustomerInteractionController::class, 'edit'])->name('edit');
    Route::patch('/{interaction}', [CustomerInteractionController::class, 'update'])->name('update');
    Route::delete('/{interaction}', [CustomerInteractionController::class, 'destroy'])->name('destroy');
});

// Customer specific actions (BEFORE resource route)
Route::get('customers/{customer}/stats', [CustomerController::class, 'getCustomerStats'])->name('customers.getCustomerStats');
Route::patch('customers/{customer}/credit-limit', [CustomerController::class, 'updateCreditLimit'])->name('customers.updateCreditLimit');
Route::patch('customers/{customer}/status', [CustomerController::class, 'updateStatus'])->name('customers.updateStatus');

// Routes pour la gestion des créances
Route::get('customers/receivables', [CustomerController::class, 'receivables'])->name('customers.receivables');
Route::post('customers/{customer}/payments', [CustomerController::class, 'storePayment'])->name('customers.storePayment');

// Added route for sending payment reminder
Route::post('/customers/{customer}/reminders', [CustomerController::class, 'sendReminder'])->name('customers.sendReminder');

// CUSTOMER RESOURCE ROUTE - MUST BE LAST
Route::resource('customers', CustomerController::class);