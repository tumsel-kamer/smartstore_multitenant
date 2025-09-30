<?php

// ===== routes/modules/settings.php =====
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    Route::put('/', [SettingsController::class, 'update'])->name('update');
    Route::get('/clear-cache', [SettingsController::class, 'clearCache'])->name('clear-cache');
    Route::get('/toggle-maintenance', [SettingsController::class, 'toggleMaintenanceMode'])->name('toggle-maintenance');
    Route::post('/backup', [SettingsController::class, 'createBackup'])->name('backup');
    Route::get('/backups', [SettingsController::class, 'backups'])->name('backups');
});