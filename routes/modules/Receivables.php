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

Route::prefix('receivables')->name('receivables.')->middleware(['auth'])->group(function () { 
    
    // ===== RAPPORTS (DOIT être AVANT les resource routes) =====
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReceivableReportController::class, 'index'])->name('index');
        Route::get('/by-customer', [ReceivableReportController::class, 'byCustomer'])->name('by-customer');
        Route::get('/monthly', [ReceivableReportController::class, 'monthly'])->name('monthly');
        Route::get('/by-due-date', [ReceivableReportController::class, 'byDueDate'])->name('by-due-date');
        Route::get('/by-status', [ReceivableReportController::class, 'byStatus'])->name('by-status');
        Route::get('/aging', [ReceivableReportController::class, 'aging'])->name('aging');
        Route::get('/payments', [ReceivableReportController::class, 'payments'])->name('payments');
        Route::get('/reminders', [ReceivableReportController::class, 'reminders'])->name('reminders');
    });
    
    // ===== ACTIONS SPÉCIALES (Avant les resource routes) =====
    Route::post('{receivable}/reminder', [ReceivableController::class, 'sendReminder'])->name('sendReminder');
    Route::patch('{receivable}/cancel', [ReceivableController::class, 'cancel'])->name('cancel');
    
    // ===== PAIEMENTS (routes imbriquées) =====
    Route::prefix('{receivable}/payments')->name('payments.')->group(function () {
        Route::post('/', [ReceivableController::class, 'storePayment'])->name('store');
        Route::get('/', [ReceivableController::class, 'getPayments'])->name('index');
        Route::delete('{payment}', [ReceivableController::class, 'deletePayment'])->name('destroy');
    });
    
    // ===== CRUD RESOURCE =====
    Route::get('/', [ReceivableController::class, 'index'])->name('index');
    Route::get('/create', [ReceivableController::class, 'create'])->name('create');
    Route::post('/', [ReceivableController::class, 'store'])->name('store');
    Route::get('/{receivable}', [ReceivableController::class, 'show'])->name('show');
    Route::get('/{receivable}/edit', [ReceivableController::class, 'edit'])->name('edit');
    Route::put('/{receivable}', [ReceivableController::class, 'update'])->name('update');
    Route::delete('/{receivable}', [ReceivableController::class, 'destroy'])->name('destroy');
});
