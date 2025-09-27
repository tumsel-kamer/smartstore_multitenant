<?php

// ===== routes/modules/quotes.php =====
use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

Route::prefix('quotes')->name('quotes.')->group(function () {
    Route::get('/', [QuoteController::class, 'index'])->name('index');
    Route::get('/create', [QuoteController::class, 'create'])->name('create');
    Route::post('/', [QuoteController::class, 'store'])->name('store');
    Route::get('/search/products', [QuoteController::class, 'searchProducts'])->name('search-products');
    Route::get('/{quote}', [QuoteController::class, 'show'])->name('show');
    Route::get('/{quote}/edit', [QuoteController::class, 'edit'])->name('edit');
    Route::put('/{quote}', [QuoteController::class, 'update'])->name('update');
    Route::delete('/{quote}', [QuoteController::class, 'destroy'])->name('destroy');
    Route::get('/{quote}/print', [QuoteController::class, 'print'])->name('print');
    Route::post('/{quote}/convert-to-sale', [QuoteController::class, 'convertToSale'])->name('convertToSale');
    Route::patch('/{quote}/status', [QuoteController::class, 'updateStatus'])->name('updateStatus');
});