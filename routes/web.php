<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('portal.home');
})->name('portal.home');

$sampleKeluarga = [
    1 => [
        'id' => 1,
        'no_kk' => '3201011203150001',
        'nik' => '3201011504820001',
        'nama' => 'Budi Santoso',
        'ttl' => 'Bandung, 15 April 1982',
        'jenis_kelamin' => 'Laki-laki',
        'agama' => 'Islam',
        'pendidikan' => 'S1 Teknik Sipil',
        'pekerjaan' => 'Karyawan Swasta',
        'status_kawin' => 'Kawin',
        'no_hp' => '0812-3456-7801',
        'rt' => 'RT 01',
        'alamat' => 'Jl. Melati Blok A No. 12',
        'status_hunian' => 'Tetap',
        'anggota' => [
            [
                'nik' => '3201015208850002',
                'nama' => 'Siti Aminah',
                'hubungan' => 'Istri',
                'jenis_kelamin' => 'Perempuan',
                'ttl' => 'Bogor, 12 Agustus 1985',
                'pekerjaan' => 'Ibu Rumah Tangga',
            ],
            [
                'nik' => '3201012105100003',
                'nama' => 'Raka Pratama',
                'hubungan' => 'Anak',
                'jenis_kelamin' => 'Laki-laki',
                'ttl' => 'Bogor, 21 Mei 2010',
                'pekerjaan' => 'Pelajar',
            ],
            [
                'nik' => '3201016411140004',
                'nama' => 'Nadia Putri',
                'hubungan' => 'Anak',
                'jenis_kelamin' => 'Perempuan',
                'ttl' => 'Bogor, 24 November 2014',
                'pekerjaan' => 'Pelajar',
            ],
        ],
    ],
    2 => [
        'id' => 2,
        'no_kk' => '3201011907160002',
        'nik' => '3201010809790005',
        'nama' => 'Hendra Wijaya',
        'ttl' => 'Jakarta, 08 September 1979',
        'jenis_kelamin' => 'Laki-laki',
        'agama' => 'Islam',
        'pendidikan' => 'D3 Manajemen',
        'pekerjaan' => 'Wiraswasta',
        'status_kawin' => 'Kawin',
        'no_hp' => '0813-8821-4402',
        'rt' => 'RT 01',
        'alamat' => 'Jl. Melati Blok B No. 05',
        'status_hunian' => 'Tetap',
        'anggota' => [
            [
                'nik' => '3201014403830006',
                'nama' => 'Dewi Lestari',
                'hubungan' => 'Istri',
                'jenis_kelamin' => 'Perempuan',
                'ttl' => 'Bekasi, 04 Maret 1983',
                'pekerjaan' => 'Pedagang',
            ],
            [
                'nik' => '3201011002080007',
                'nama' => 'Dimas Saputra',
                'hubungan' => 'Anak',
                'jenis_kelamin' => 'Laki-laki',
                'ttl' => 'Jakarta, 10 Februari 2008',
                'pekerjaan' => 'Pelajar',
            ],
        ],
    ],
    3 => [
        'id' => 3,
        'no_kk' => '3201010502190003',
        'nik' => '3201012306900008',
        'nama' => 'Agus Setiawan',
        'ttl' => 'Semarang, 23 Juni 1990',
        'jenis_kelamin' => 'Laki-laki',
        'agama' => 'Islam',
        'pendidikan' => 'S1 Informatika',
        'pekerjaan' => 'Pegawai Negeri Sipil',
        'status_kawin' => 'Kawin',
        'no_hp' => '0856-9012-3303',
        'rt' => 'RT 02',
        'alamat' => 'Jl. Kenanga Blok C No. 08',
        'status_hunian' => 'Kontrak',
        'anggota' => [
            [
                'nik' => '3201015801920009',
                'nama' => 'Rina Kartika',
                'hubungan' => 'Istri',
                'jenis_kelamin' => 'Perempuan',
                'ttl' => 'Yogyakarta, 18 Januari 1992',
                'pekerjaan' => 'Guru',
            ],
        ],
    ],
    4 => [
        'id' => 4,
        'no_kk' => '3201012711140004',
        'nik' => '3201011103750010',
        'nama' => 'Slamet Riyadi',
        'ttl' => 'Solo, 11 Maret 1975',
        'jenis_kelamin' => 'Laki-laki',
        'agama' => 'Kristen',
        'pendidikan' => 'SMA',
        'pekerjaan' => 'Teknisi Listrik',
        'status_kawin' => 'Kawin',
        'no_hp' => '0815-7743-2204',
        'rt' => 'RT 03',
        'alamat' => 'Jl. Anggrek Blok D No. 19',
        'status_hunian' => 'Tetap',
        'anggota' => [
            [
                'nik' => '3201014907780011',
                'nama' => 'Maria Susanti',
                'hubungan' => 'Istri',
                'jenis_kelamin' => 'Perempuan',
                'ttl' => 'Solo, 09 Juli 1978',
                'pekerjaan' => 'Ibu Rumah Tangga',
            ],
            [
                'nik' => '3201011709040012',
                'nama' => 'Yohanes Adi',
                'hubungan' => 'Anak',
                'jenis_kelamin' => 'Laki-laki',
                'ttl' => 'Bogor, 17 September 2004',
                'pekerjaan' => 'Mahasiswa',
            ],
        ],
    ],
];

Route::prefix('admin')->name('admin.')->group(function () use ($sampleKeluarga) {
    Route::get('/login', function () {
        return view('admin.auth.login');
    })->name('login');

    Route::get('/register', function () {
        return view('admin.auth.register');
    })->name('register');

    Route::get('/', function () {
        return view('admin.dashboard.index');
    })->name('dashboard');

    Route::get('/warga', function () use ($sampleKeluarga) {
        return view('admin.warga.index', [
            'daftarKeluarga' => array_values($sampleKeluarga),
        ]);
    })->name('warga.index');

    Route::get('/warga/{id}', function (int $id) use ($sampleKeluarga) {
        abort_unless(isset($sampleKeluarga[$id]), 404);

        return view('admin.warga.show', [
            'keluarga' => $sampleKeluarga[$id],
        ]);
    })->whereNumber('id')->name('warga.show');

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
