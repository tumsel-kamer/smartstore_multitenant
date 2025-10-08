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

// Actions spécifiques AVANT la resource route
Route::post('receivables/{receivable}/payments', [ReceivableController::class, 'storePayment'])->name('receivables.payments.store');
Route::patch('receivables/{receivable}/cancel', [ReceivableController::class, 'cancel'])->name('receivables.cancel');
Route::post('receivables/{receivable}/send-reminder', [ReceivableController::class, 'sendReminder'])->name('receivables.sendReminder');

// Resource route pour les créances
Route::resource('receivables', ReceivableController::class);

// Rapports sur les créances
Route::prefix('receivables/reports')->name('receivables.reports.')->group(function () {
    Route::get('/', [ReceivableReportController::class, 'index'])->name('index');
    Route::get('/by-customer', [ReceivableReportController::class, 'byCustomer'])->name('byCustomer');
    Route::get('/aging', [ReceivableReportController::class, 'aging'])->name('aging');
    Route::get('/payments', [ReceivableReportController::class, 'payments'])->name('payments');
    Route::get('/reminders', [ReceivableReportController::class, 'reminders'])->name('reminders');
    Route::get('/export/excel', [ReceivableReportController::class, 'exportExcel'])->name('exportExcel');
    Route::get('/export/pdf', [ReceivableReportController::class, 'exportPdf'])->name('exportPdf');
});