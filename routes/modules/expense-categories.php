<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpenseCategoryController;

/*
|--------------------------------------------------------------------------
| Expense Categories Routes
|--------------------------------------------------------------------------
|
| Here is where you can register the routes for the expense categories
| module. These routes are loaded by the RouteServiceProvider within
| a group which contains the "web" middleware group.
|
*/

Route::resource('expense-categories', ExpenseCategoryController::class);