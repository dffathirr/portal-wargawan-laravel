<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\KasRwController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\WargaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
})->name('portal.home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', function () {
            return view('admin.dashboard.index');
        })->name('dashboard');

        Route::get('/warga', [WargaController::class, 'index'])->name('warga.index');
        Route::get('/warga/create', [WargaController::class, 'create'])->name('warga.create');
        Route::post('/warga', [WargaController::class, 'store'])->name('warga.store');
        Route::get('/warga/{keluarga}', [WargaController::class, 'show'])->name('warga.show');
        Route::put('/warga/{keluarga}', [WargaController::class, 'update'])->name('warga.update');
        Route::delete('/warga/{keluarga}', [WargaController::class, 'destroy'])->name('warga.destroy');

        Route::post('/warga/{keluarga}/anggota', [WargaController::class, 'storeAnggota'])->name('warga.anggota.store');
        Route::put('/warga/{keluarga}/anggota/{warga}', [WargaController::class, 'updateAnggota'])->name('warga.anggota.update');
        Route::delete('/warga/{keluarga}/anggota/{warga}', [WargaController::class, 'destroyAnggota'])->name('warga.anggota.destroy');

        Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');

        Route::get('/kas-rw', [KasRwController::class, 'index'])->name('kas-rw.index');
        Route::post('/kas-rw', [KasRwController::class, 'store'])->name('kas-rw.store');
        Route::put('/kas-rw/{kasWarga}', [KasRwController::class, 'update'])->name('kas-rw.update');
        Route::delete('/kas-rw/{kasWarga}', [KasRwController::class, 'destroy'])->name('kas-rw.destroy');
    });
});
