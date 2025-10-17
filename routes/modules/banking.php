<?php

// ===== routes/modules/banking.php =====
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\BankDepositController;
use App\Http\Controllers\BankReconciliationController;
use App\Http\Controllers\BankReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('banking')->name('banking.')->group(function () {
    // ✅ AJOUTER CETTE ROUTE
    Route::get('dashboard', [BankReportController::class, 'dashboard'])->name('dashboard');
    
    // Bank Accounts
    Route::resource('accounts', BankAccountController::class);
    Route::patch('accounts/{bankAccount}/toggle-status', [BankAccountController::class, 'toggleStatus'])->name('accounts.toggleStatus');
        
    // Bank Deposits
    Route::resource('deposits', BankDepositController::class);
            
    // Bank Reconciliation
    Route::get('reconciliation', [BankReconciliationController::class, 'index'])->name('reconciliation.index');
    Route::post('reconciliation', [BankReconciliationController::class, 'store'])->name('reconciliation.store');
    Route::get('reconciliation/{reconciliation}', [BankReconciliationController::class, 'show'])->name('reconciliation.show');
    Route::get('reconciliation/history', [BankReconciliationController::class, 'history'])->name('reconciliation.history');
    Route::get('reconciliation/export', [BankReconciliationController::class, 'export'])->name('reconciliation.export');
    Route::post('reconciliation/auto-match', [BankReconciliationController::class, 'autoMatch'])->name('reconciliation.autoMatch');
    Route::post('reconciliation/import-statement', [BankReconciliationController::class, 'importStatement'])->name('reconciliation.import');
    Route::delete('reconciliation/{reconciliation}', [BankReconciliationController::class, 'destroy'])->name('reconciliation.destroy');
            
    // Bank Reports
    Route::get('reports', [BankReportController::class, 'index'])->name('reports.index');
    Route::get('reports/cashflow', [BankReportController::class, 'cashflow'])->name('reports.cashflow');
    Route::get('reports/deposits', [BankReportController::class, 'deposits'])->name('reports.deposits');
    Route::resource('reports', BankReportController::class)->except(['index']);
}); 