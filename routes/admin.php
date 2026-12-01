<?php

use App\Enums\MasterResource;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\DashboardMediaController;
use App\Http\Controllers\Admin\DeleteController;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'account.session', 'approved', 'role:super_admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/media', [DashboardMediaController::class, 'index'])->name('media.index');
    Route::post('/media', [DashboardMediaController::class, 'store'])->name('media.store');
    Route::delete('/media/{media}', [DashboardMediaController::class, 'destroy'])->name('media.destroy');
    Route::get('/users', [AccountController::class, 'index'])->name('users.index');
    Route::redirect('/user', '/admin/users');
    Route::delete('/users/{user}', [DeleteController::class, 'user'])->name('users.destroy');
    Route::get('/users/{user}', [AccountController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/status', [AccountController::class, 'transition'])->name('users.status');
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{staff}', [StaffController::class, 'show'])->name('staff.show');
    Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
    Route::post('/staff/{staff}/assignments', [StaffController::class, 'assign'])->name('staff.assignments.store');
    Route::patch('/staff/{staff}/assignments/{assignment}/revoke', [StaffController::class, 'revoke'])->name('staff.assignments.revoke');
    Route::get('/audit', AuditController::class)->name('audit.index');

    Route::prefix('{resource}')->whereIn('resource', array_column(MasterResource::cases(), 'value'))->name('master.')->group(function () {
        Route::get('/', [MasterDataController::class, 'index'])->name('index');
        Route::delete('/{record}', [DeleteController::class, 'master'])->whereNumber('record')->name('destroy');
        Route::get('/create', [MasterDataController::class, 'create'])->name('create');
        Route::post('/', [MasterDataController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [MasterDataController::class, 'edit'])->whereNumber('record')->name('edit');
        Route::put('/{record}', [MasterDataController::class, 'update'])->whereNumber('record')->name('update');
        Route::patch('/{record}/archive', [MasterDataController::class, 'archive'])->whereNumber('record')->name('archive');
    });
});
