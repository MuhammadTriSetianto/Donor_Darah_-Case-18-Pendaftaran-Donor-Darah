<?php

use App\Http\Controllers\Admin\DashboardMediaController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard-media/{media}/image', [DashboardMediaController::class, 'image'])->middleware(['auth', 'account.session', 'approved'])->name('dashboard-media.image');

Route::view('/', 'welcome')->name('home');
Route::view('/privasi', 'auth.privacy')->name('privacy');

require __DIR__.'/auth.php';
require __DIR__.'/user.php';
require __DIR__.'/staff.php';
require __DIR__.'/booking.php';
require __DIR__.'/screening.php';
require __DIR__.'/donation.php';
require __DIR__.'/inventory.php';
require __DIR__.'/requests.php';
require __DIR__.'/admin.php';
