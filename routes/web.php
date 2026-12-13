<?php

use App\Http\Controllers\Admin\WargaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('portal.home');
})->name('portal.home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', function () {
        return view('admin.auth.login');
    })->name('login');

    Route::get('/register', function () {
        return view('admin.auth.register');
    })->name('register');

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

    Route::get('/kas-rw', function () {
        return view('admin.kas-rw.index', [
            'ringkasan' => [
                'saldo' => 18450000,
                'pemasukan' => 6200000,
                'pengeluaran' => 3750000,
                'periode' => 'Desember 2026',
            ],
            'grafik' => [
                'bulan' => ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'pemasukan' => [5400, 5800, 5600, 6000, 5950, 6200],
                'pengeluaran' => [3900, 4600, 3400, 4100, 3600, 3750],
            ],
            'transaksi' => [
                [
                    'tanggal' => '01 Des 2026',
                    'keterangan' => 'Setoran Iuran Kebersihan & Keamanan RT 01',
                    'kategori' => 'Iuran Warga',
                    'jenis' => 'Pemasukan',
                    'nominal' => 2400000,
                    'saldo_akhir' => 18450000,
                ],
                [
                    'tanggal' => '29 Nov 2026',
                    'keterangan' => 'Honor Petugas Kebersihan & Pengangkutan Sampah',
                    'kategori' => 'Kebersihan',
                    'jenis' => 'Pengeluaran',
                    'nominal' => 1850000,
                    'saldo_akhir' => 16050000,
                ],
                [
                    'tanggal' => '25 Nov 2026',
                    'keterangan' => 'Setoran Iuran Kebersihan & Keamanan RT 02',
                    'kategori' => 'Iuran Warga',
                    'jenis' => 'Pemasukan',
                    'nominal' => 2100000,
                    'saldo_akhir' => 17900000,
                ],
                [
                    'tanggal' => '20 Nov 2026',
                    'keterangan' => 'Perbaikan Lampu PJU Jl. Melati & Pos Ronda',
                    'kategori' => 'Pemeliharaan',
                    'jenis' => 'Pengeluaran',
                    'nominal' => 950000,
                    'saldo_akhir' => 15800000,
                ],
                [
                    'tanggal' => '14 Nov 2026',
                    'keterangan' => 'Setoran Iuran Kebersihan & Keamanan RT 03',
                    'kategori' => 'Iuran Warga',
                    'jenis' => 'Pemasukan',
                    'nominal' => 1700000,
                    'saldo_akhir' => 16750000,
                ],
                [
                    'tanggal' => '08 Nov 2026',
                    'keterangan' => 'Konsumsi Rapat Bulanan Pengurus RW 05',
                    'kategori' => 'Operasional',
                    'jenis' => 'Pengeluaran',
                    'nominal' => 450000,
                    'saldo_akhir' => 15050000,
                ],
            ],
        ]);
    })->name('kas-rw.index');
});
