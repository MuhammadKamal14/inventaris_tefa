<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeminjamController;

// Auth = rute untuk masuk, login, dan keluar dari aplikasi.
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

Route::get('/', fn() => view('welcome'));

// Protected = halaman yang hanya bisa dibuka setelah pengguna berhasil login.
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export/excel', [DashboardController::class, 'exportExcel'])->name('dashboard.export.excel');
    Route::get('/dashboard/export/pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export.pdf');

    // Barang — semua role bisa CRUD
    Route::resource('barang', BarangController::class);

    // Peminjaman — semua role bisa CRUD
    Route::resource('peminjaman', PeminjamanController::class);

    // Peminjam — semua pengguna login bisa lihat dan kelola
    Route::get('/peminjam',          [PeminjamController::class, 'index'])->name('peminjam.index');
    Route::get('/peminjam/create',   [PeminjamController::class, 'create'])->name('peminjam.create');
    Route::post('/peminjam',         [PeminjamController::class, 'store'])->name('peminjam.store');
    Route::get('/peminjam/{peminjam}',[PeminjamController::class, 'show'])->name('peminjam.show');
    Route::get('/peminjam/{peminjam}/edit', [PeminjamController::class, 'edit'])->name('peminjam.edit');
    Route::put('/peminjam/{peminjam}',      [PeminjamController::class, 'update'])->name('peminjam.update');
    Route::delete('/peminjam/{peminjam}',   [PeminjamController::class, 'destroy'])->name('peminjam.destroy');
});
