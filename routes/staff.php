<?php

use App\Http\Controllers\Staff\CenterController;
use Illuminate\Support\Facades\Route;

Route::prefix('staff')->name('staff.')->middleware(['auth', 'account.session', 'approved', 'role:medical_staff'])->group(function () {
    Route::get('/dashboard', [CenterController::class, 'index'])->name('dashboard');
    Route::post('/utd-aktif', [CenterController::class, 'select'])->name('center.select');
    Route::get('/utd/{bloodCenter}', [CenterController::class, 'show'])->name('center.show');
});
