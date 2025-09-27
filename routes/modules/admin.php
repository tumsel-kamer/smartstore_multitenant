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

    // User Management
    Route::get('users/export', [AdminUserController::class, 'export'])->name('users.export');
    Route::post('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggleStatus');
    Route::post('users/{user}/toggle-email-verification', [AdminUserController::class, 'toggleEmailVerification'])->name('users.toggleEmailVerification');
    Route::resource('users', AdminUserController::class);

    // Custom routes BEFORE resource routes
    Route::get('roles/integrity-check', [RoleController::class, 'integrityCheck'])->name('roles.integrity-check');
    
    // Roles & Permissions Management
    Route::resource('roles', RoleController::class)->except(['show']);
    Route::resource('permissions', PermissionController::class)->only(['store', 'destroy']);
});