<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubAccountController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/onboarding/complete', [DashboardController::class, 'completeOnboarding'])->name('onboarding.complete');

    Route::post('/deposit', [DepositController::class, 'store'])->name('deposit');
    Route::post('/withdraw', [WithdrawalController::class, 'store'])->name('withdraw');

    Route::get('/sub-accounts', [SubAccountController::class, 'index'])->name('sub-accounts.index');
    Route::post('/sub-accounts', [SubAccountController::class, 'store'])->name('sub-accounts.store');
    Route::put('/sub-accounts/splits', [SubAccountController::class, 'updateSplits'])->name('sub-accounts.splits');
    Route::post('/sub-accounts/{id}/withdraw', [SubAccountController::class, 'withdraw'])->name('sub-accounts.withdraw');
    Route::delete('/sub-accounts/{id}', [SubAccountController::class, 'destroy'])->name('sub-accounts.destroy');

    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
