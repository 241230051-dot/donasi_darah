<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\DashboardController;

// Root → Login
Route::get('/', fn() => redirect()->route('login'));

// AUTH
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register']);
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

// ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',          [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('donors',          DonorController::class);
});

// DONOR
Route::middleware(['auth', 'role:donor'])->prefix('donor')->name('donor.')->group(function () {
    Route::get('/dashboard',          [DashboardController::class, 'donor'])->name('dashboard');
    Route::get('/daftar',             [DonorController::class, 'create'])->name('daftar');
    Route::post('/daftar',            [DonorController::class, 'store'])->name('store');
    Route::get('/edit/{donor}',       [DonorController::class, 'edit'])->name('edit');
    Route::put('/edit/{donor}',       [DonorController::class, 'update'])->name('update');
    Route::delete('/hapus/{donor}',   [DonorController::class, 'destroy'])->name('destroy');
});

// PENCARI
Route::middleware(['auth', 'role:pencari'])->prefix('pencari')->name('pencari.')->group(function () {
    Route::get('/dashboard',          [DashboardController::class, 'pencari'])->name('dashboard');
    Route::get('/cari',               [DonorController::class, 'index'])->name('cari');
    Route::get('/detail/{donor}',     [DonorController::class, 'show'])->name('detail');
});
