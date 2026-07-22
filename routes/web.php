<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PetaniController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\HasilPanenController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\KlasifikasiController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin Only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('petani', PetaniController::class);
        Route::resource('mitra', MitraController::class);
        Route::resource('hasil-panen', HasilPanenController::class);
        Route::resource('distribusi', DistribusiController::class);
    });

    // Ketua Koperasi Only
    Route::middleware(['role:ketua_koperasi'])->group(function () {
        Route::get('/klasifikasi', [KlasifikasiController::class, 'index'])->name('klasifikasi.index');
        Route::post('/klasifikasi/generate', [KlasifikasiController::class, 'generate'])->name('klasifikasi.generate');
        Route::put('/klasifikasi/{id}', [KlasifikasiController::class, 'update'])->name('klasifikasi.update');

        Route::get('/laporan-distribusi', [LaporanController::class, 'distribusi'])->name('laporan.distribusi');
        Route::get('/laporan-distribusi/pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.distribusi.pdf');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
