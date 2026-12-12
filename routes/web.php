<?php

use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MejaController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV PUBLIK / PENGUNJUNG ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-meja', [HomeController::class, 'katalogMeja'])->name('user.katalog-meja');

// ===== KHUSUS ROLE USER (Admin akan mendapat 403) ===== //
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/reservasi-saya', [ReservasiController::class, 'index'])->name('user.reservasi.index');
    Route::get('/reservasi/buat/{meja}', [ReservasiController::class, 'create'])->name('user.reservasi.create');
    Route::post('/reservasi/keranjang/{meja}', [ReservasiController::class, 'tambahKeranjang'])->name('user.reservasi.tambah');
    Route::get('/keranjang-reservasi', [ReservasiController::class, 'keranjang'])->name('user.keranjang');
    Route::delete('/keranjang-reservasi/{mejaId}', [ReservasiController::class, 'hapusKeranjang'])->name('user.keranjang.hapus');
    Route::post('/checkout-reservasi', [ReservasiController::class, 'checkout'])->name('user.checkout');
});

// ===== PENGARAH SETELAH LOGIN ===== //
Route::get('/dashboard', function () {
    return Auth::user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.beranda');
})->middleware(['auth', 'verified'])->name('dashboard');

// ===== PROFIL PENGGUNA ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('meja', MejaController::class);
    Route::resource('area', AreaController::class)->except('show');

    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
    Route::get('/reservasi', [AdminReservasiController::class, 'index'])->name('reservasi.index');
    Route::patch('/reservasi/{reservasi}/status', [AdminReservasiController::class, 'updateStatus'])->name('reservasi.status');
});

require __DIR__.'/auth.php';