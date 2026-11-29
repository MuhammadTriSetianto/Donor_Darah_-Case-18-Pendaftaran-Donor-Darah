<?php

use App\Http\Controllers\ScreeningController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'account.session', 'approved', 'role:user'])->group(function () {
    Route::match(['get', 'post'], '/donor/pendaftaran/{booking}/skrining', [ScreeningController::class, 'donor'])->name('user.screening');
});
Route::middleware(['auth', 'account.session', 'approved', 'role:medical_staff', 'center.permission:screenings.review'])
    ->prefix('/staff/utd/{bloodCenter}/skrining')->controller(ScreeningController::class)->group(function () {
        Route::get('/', 'index')->name('staff.screenings');
        Route::match(['get', 'post'], '/{booking}', 'staff')->name('staff.screening');
    });
