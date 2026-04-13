<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa\BukuController;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\PeminjamanController;
use App\Http\Controllers\Siswa\ProfilController;
use Illuminate\Support\Facades\Route;

// ===== ROOT =====
Route::get('/', fn() => redirect()->route('login'));

// ===== UNIFIED LOGIN =====
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Breeze profile (opsional, bisa dihapus kalau tidak dipakai)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => auth()->user()->role->value === 'admin'
        ? redirect('/admin')
        : redirect()->route('siswa.dashboard')
    )->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== SISWA ROUTES =====
Route::prefix('siswa')->name('siswa.')->middleware(['auth', \App\Http\Middleware\SiswaMiddleware::class])->group(function () {
    Route::get('/dashboard',              [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/buku',                   [BukuController::class, 'index'])->name('buku.index');
    Route::post('/buku/{buku}/pinjam',    [BukuController::class, 'pinjam'])->name('buku.pinjam');
    Route::get('/peminjaman',             [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/profil',                 [ProfilController::class, 'index'])->name('profil.index');
    Route::patch('/profil',               [ProfilController::class, 'update'])->name('profil.update');
});

require __DIR__.'/auth.php';
