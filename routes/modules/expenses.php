<?php

// ===== routes/modules/expenses.php =====
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseReportsController;
use Illuminate\Support\Facades\Route;

Route::resource('expenses', ExpenseController::class);
Route::resource('expense-categories', ExpenseCategoryController::class)
    ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);

// Expense Reports & Exports
Route::prefix('expenses')->name('expenses.')->group(function () {
    Route::get('reports/monthly', [ExpenseReportsController::class, 'monthly'])->name('reports.monthly');
    Route::get('reports/category', [ExpenseReportsController::class, 'category'])->name('reports.category');
    Route::get('reports/yearly', [ExpenseReportsController::class, 'yearly'])->name('reports.yearly');
    Route::get('export/excel', [ExpenseController::class, 'exportExcel'])->name('export.excel');
    Route::get('export/pdf', [ExpenseController::class, 'exportPdf'])->name('export.pdf');
});