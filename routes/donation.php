<?php

use App\Http\Controllers\DonationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'account.session', 'approved', 'role:user'])->controller(DonationController::class)->group(function () {
    Route::get('/donor/riwayat', 'history')->name('user.donations');
    Route::get('/donor/pendaftaran/{booking}/hasil', 'result')->name('user.donation');
});
Route::middleware(['auth', 'account.session', 'approved', 'role:medical_staff'])->prefix('/staff/utd/{bloodCenter}/donor')->controller(DonationController::class)->group(function () {
    Route::get('/', 'index')->name('staff.donations');
    Route::get('/{booking}', 'show')->name('staff.donation');
    Route::post('/{booking}/periksa', 'examine')->middleware('center.permission:examinations.perform')->name('staff.donation.exam');
    Route::post('/{booking}/pelaksanaan', 'procedure')->middleware('center.permission:donations.record')->name('staff.donation.record');
});
