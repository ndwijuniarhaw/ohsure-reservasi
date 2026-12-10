<?php

use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MejaController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-meja', [HomeController::class, 'katalogMeja'])->name('user.katalog-meja');

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('meja', MejaController::class);
    Route::resource('area', AreaController::class)->except('show');
});