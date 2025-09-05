<?php

use App\Http\Controllers\CashBoxController;
use App\Http\Controllers\CashDepositController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettlementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('groups', GroupController::class);
    Route::resource('groups.cash-boxes', CashBoxController::class);
    Route::resource('groups.cash-boxes.deposits', CashDepositController::class)
        ->only(['index','create','store','show','destroy']);
    Route::resource('groups.expenses', ExpenseController::class)
        ->only(['index','create','store','show']);

    Route::resource('groups.settlements', SettlementController::class)
        ->only(['index','create','store','show']);
});

require __DIR__.'/auth.php';
