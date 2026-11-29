<?php

use App\Http\Controllers\Auth\AuthenticationController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthenticationController::class, 'register'])->middleware('throttle:registration')->name('register.store');
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthenticationController::class, 'login'])->middleware('throttle:login')->name('login.store');
});
Route::post('/logout', [AuthenticationController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware(['auth', 'account.session'])->group(function () {
    Route::get('/status-akun', [DashboardController::class, 'status'])->name('account.status');
    Route::get('/dashboard', DashboardController::class)->name('user.dashboard');
    Route::view('/keamanan-akun', 'auth.security')->middleware('approved')->name('account.security');
    Route::put('/keamanan-akun', [PasswordController::class, 'update'])->middleware(['approved', 'throttle:10,1'])->name('account.password');
});
