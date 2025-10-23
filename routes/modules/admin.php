<?php
// ===== routes/modules/admin.php =====

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Administration Routes
|--------------------------------------------------------------------------
|
| All routes related to system administration: users, roles and permissions
|
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('can:gerer-utilisateurs-systeme')
    ->group(function () {

    // ===== ROUTES D'EXPORT (AVANT resource) =====
    Route::get('users/export', [AdminUserController::class, 'export'])->name('users.export');
    Route::get('users/export/excel', function () {
        return app(AdminUserController::class)->export(request()->merge(['format' => 'excel']));
    })->name('users.export.excel');
    
    Route::get('users/export/pdf', function () {
        return app(AdminUserController::class)->export(request()->merge(['format' => 'pdf']));
    })->name('users.export.pdf');
    
    Route::get('users/export/csv', function () {
        return app(AdminUserController::class)->export(request()->merge(['format' => 'csv']));
    })->name('users.export.csv');

    // ===== ROUTES DE TOGGLE STATUS =====
    Route::post('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('users/{user}/toggle-email-verification', [AdminUserController::class, 'toggleEmailVerification'])->name('users.toggle-email-verification');
    
    // ===== RESOURCE USERS =====
    Route::resource('users', AdminUserController::class);

    // ===== ROLES & PERMISSIONS =====
    // Custom routes BEFORE resource routes
    Route::get('roles/integrity-check', [RoleController::class, 'integrityCheck'])->name('roles.integrity-check');
    
    // Roles & Permissions Management
    Route::resource('roles', RoleController::class)->except(['show']);
    Route::resource('permissions', PermissionController::class)->only(['store', 'destroy']);
});