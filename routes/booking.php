<?php

use App\Http\Controllers\Staff\ScheduleController;
use App\Http\Controllers\User\BookingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'account.session', 'approved', 'role:user'])->name('user.')->controller(BookingController::class)->group(function () {
    Route::get('/donor/jadwal', 'schedules')->name('schedules');
    Route::post('/donor/jadwal/{schedule}/daftar', 'register')->name('bookings.store');
    Route::get('/donor/pendaftaran', 'index')->name('bookings.index');
    Route::get('/donor/pendaftaran/{booking}', 'show')->name('bookings.show');
    Route::patch('/donor/pendaftaran/{booking}/batal', 'cancel')->name('bookings.cancel');
    Route::get('/notifikasi', 'notifications')->name('notifications');
    Route::post('/notifikasi/{id}/baca', 'read')->name('notifications.read');
});
Route::middleware(['auth', 'account.session', 'approved', 'role:medical_staff', 'center.permission:schedules.manage'])->prefix('/staff/utd/{bloodCenter}/jadwal')->name('staff.schedules.')->controller(ScheduleController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'save')->name('store');
    Route::get('/{schedule}', 'edit')->name('edit');
    Route::put('/{schedule}', 'save')->name('update');
    Route::patch('/{schedule}/pendaftaran/{booking}', 'review')->name('review');
});
