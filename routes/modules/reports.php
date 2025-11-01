<?php

// ===== routes/modules/reports.php =====
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SaleReturnController;
use App\Http\Controllers\OrderReturnController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

// Main Reports Routes
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportsController::class, 'index'])->name('index');
    Route::get('/export/pdf', [ReportsController::class, 'exportPdf'])->name('export.pdf');
    Route::get('/export/excel', [ReportsController::class, 'exportExcel'])->name('export.excel');
    
    // Sales reports
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/daily', [ReportsController::class, 'dailySales'])->name('daily');
        Route::get('/monthly', [ReportsController::class, 'monthlySales'])->name('monthly');
        Route::get('/monthly-report', [ReportsController::class, 'monthlySales'])->name('monthly_report');
    });

    // Product reports
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/bestsellers', [ReportsController::class, 'bestsellingProducts'])->name('bestsellers');
    });
    
    // Customer reports
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/top', [ReportsController::class, 'topCustomers'])->name('top');
    });
});

// Sale Returns Reports
Route::prefix('sales/returns')->name('sales.returns.')->group(function () {
    Route::get('/reports', [SaleReturnController::class, 'reports'])->name('reports');
});

// Order Returns Reports
Route::prefix('order-returns')->name('order-returns.')->group(function () {
    Route::get('/reports', [OrderReturnController::class, 'reports'])->name('reports');
});

// Expense Reports
Route::prefix('expenses/reports')->name('expenses.reports.')->group(function () {
    Route::get('/monthly', [ExpenseController::class, 'monthlyReport'])->name('monthly');
    Route::get('/category', [ExpenseController::class, 'categoryReport'])->name('category');
    Route::get('/yearly', [ExpenseController::class, 'yearlyReport'])->name('yearly');
});