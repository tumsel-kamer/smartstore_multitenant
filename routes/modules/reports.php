<?php

// ===== routes/modules/reports.php =====
use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;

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