<?php

use App\Http\Controllers\ReceivableController;
use App\Http\Controllers\ReceivableReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Receivables Routes (Créances)
|--------------------------------------------------------------------------
|
| Routes pour la gestion des créances et de leurs paiements
|
*/

Route::prefix('receivables')->name('receivables.')->group(function () {
    
    // ===== RAPPORTS (doit être AVANT les resource routes) =====
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReceivableReportController::class, 'index'])->name('index');
        Route::get('/by-customer', [ReceivableReportController::class, 'byCustomer'])->name('by-customer');
        Route::get('/monthly', [ReceivableReportController::class, 'monthly'])->name('monthly');
        Route::get('/by-due-date', [ReceivableReportController::class, 'byDueDate'])->name('by-due-date');
        Route::get('/by-status', [ReceivableReportController::class, 'byStatus'])->name('by-status');
        Route::get('/aging', [ReceivableReportController::class, 'aging'])->name('aging');
        Route::get('/payments', [ReceivableReportController::class, 'payments'])->name('payments');
    });
    
    // ===== CRÉANCES CRUD (Resource route) =====
    Route::resource('', ReceivableController::class)->names('');
    
    // ===== ACTIONS SPÉCIALES =====
    Route::post('{receivable}/payment', [ReceivableController::class, 'storePayment'])->name('storePayment');
    Route::patch('{receivable}/cancel', [ReceivableController::class, 'cancel'])->name('cancel');
    Route::post('{receivable}/reminder', [ReceivableController::class, 'sendReminder'])->name('sendReminder');
});