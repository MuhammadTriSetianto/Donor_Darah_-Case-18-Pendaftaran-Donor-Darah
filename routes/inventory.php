<?php

use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

Route::get('/stok-darah', [InventoryController::class, 'summary'])->name('inventory.summary');
Route::prefix('/staff/utd/{bloodCenter}/stok')->middleware(['auth', 'account.session', 'approved', 'role:medical_staff', 'center.permission:inventory.manage'])
    ->controller(InventoryController::class)->group(function () {
        Route::get('/', 'index')->name('staff.inventory');
        Route::post('/mutasi', 'record')->name('staff.inventory.record');
        Route::patch('/{stock}/publikasi', 'publish')->name('staff.inventory.publish');
    });
