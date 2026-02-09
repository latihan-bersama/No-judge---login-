<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| GUEST (BELUM LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'guest.session'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot.show');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.process');

    Route::get('/reset-password/{username}/{token}', [AuthController::class, 'showResetPasswordForm'])
        ->name('password.reset.show');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.reset.process');
});

/*
|--------------------------------------------------------------------------
| AUTH (SUDAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth.session'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/password/edit', [AuthController::class, 'editPassword'])->name('password.edit');
    Route::post('/password/update', [AuthController::class, 'updatePassword'])->name('password.update');

    Route::post('/account/delete', [AuthController::class, 'deleteAccount'])->name('account.delete');
});