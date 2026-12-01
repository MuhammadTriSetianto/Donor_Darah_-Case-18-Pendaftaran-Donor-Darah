<?php

use App\Http\Controllers\BloodRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'account.session', 'approved', 'role:user'])->prefix('permintaan-darah')->name('user.requests.')->controller(BloodRequestController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/baru', 'form')->name('create');
    Route::post('/', 'save')->name('store');
    Route::get('/{ticket}', 'show')->name('show');
    Route::get('/{ticket}/ubah', 'form')->name('edit');
    Route::put('/{ticket}', 'save')->name('update');
    Route::patch('/{ticket}/status', 'change')->name('change');
    Route::get('/{ticket}/dokumen/{document}', 'download')->name('download');
});
Route::middleware(['auth', 'account.session', 'approved', 'role:medical_staff', 'center.permission:requests.verify'])->prefix('staff/utd/{bloodCenter}/permintaan')->name('staff.requests.')->controller(BloodRequestController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{ticket}', 'staffShow')->name('show');
    Route::patch('/{ticket}/status', 'staffChange')->name('change');
    Route::get('/{ticket}/dokumen/{document}', 'staffDownload')->name('download');
});
