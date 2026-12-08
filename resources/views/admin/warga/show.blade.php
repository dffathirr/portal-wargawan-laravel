@extends('admin.layouts.app')

@section('title', 'Detail Data Warga')

@section('content')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="left-content">
            <h1 class="main-content-title mb-0 fs-20">Detail Keluarga: {{ $keluarga['nama'] }}</h1>
            <p class="text-muted mb-0 fs-13">No. Kartu Keluarga: {{ $keluarga['no_kk'] }} (Data Simulasi)</p>
        </div>
        <div class="justify-content-center d-flex align-items-center gap-2">
            <a href="{{ route('admin.warga.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fe fe-arrow-left me-1" aria-hidden="true"></i> Kembali ke Data Warga
            </a>
        </div>
    </div>
    <!-- /breadcrumb -->

    <!-- Data Diri Lengkap Kepala Keluarga -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="card-title mb-0">Data Diri Kepala Keluarga</h2>
                    @if ($keluarga['status_hunian'] === 'Tetap')
                        <span class="badge bg-success-transparent">Warga Tetap</span>
                    @else
                        <span class="badge bg-warning-transparent">Warga Kontrak</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0">
                                <tbody>
                                    <tr>
                                        <th class="text-muted fw-normal" style="width: 42%;">Nomor KK</th>
                                        <td class="fw-semibold">{{ $keluarga['no_kk'] }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">NIK</th>
                                        <td class="fw-semibold">{{ $keluarga['nik'] }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Nama Lengkap</th>
                                        <td class="fw-semibold">{{ $keluarga['nama'] }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Tempat, Tanggal Lahir</th>
                                        <td>{{ $keluarga['ttl'] }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Jenis Kelamin</th>
                                        <td>{{ $keluarga['jenis_kelamin'] }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Agama</th>
                                        <td>{{ $keluarga['agama'] }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0">
                                <tbody>
                                    <tr>
                                        <th class="text-muted fw-normal" style="width: 42%;">Pendidikan Terakhir</th>
                                        <td>{{ $keluarga['pendidikan'] }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Pekerjaan</th>
                                        <td>{{ $keluarga['pekerjaan'] }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Status Perkawinan</th>
                                        <td>{{ $keluarga['status_kawin'] }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">No. Telepon</th>
                                        <td>{{ $keluarga['no_hp'] }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">RT / RW</th>
                                        <td>{{ $keluarga['rt'] }} / RW 05</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Alamat Lengkap</th>
                                        <td>{{ $keluarga['alamat'] }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Anggota Keluarga -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="card-title mb-0">Anggota Keluarga</h2>
                    <span class="badge bg-primary-transparent">{{ count($keluarga['anggota']) }} Anggota Terdaftar</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-nowrap align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 55px;">No</th>
                                    <th>NIK</th>
                                    <th>Nama Lengkap</th>
                                    <th>Hubungan Keluarga</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tempat, Tanggal Lahir</th>
                                    <th>Pekerjaan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($keluarga['anggota'] as $idx => $anggota)
                                    <tr>
                                        <td class="text-center">{{ $idx + 1 }}</td>
                                        <td>{{ $anggota['nik'] }}</td>
                                        <td class="fw-semibold">{{ $anggota['nama'] }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $anggota['hubungan'] }}</span></td>
                                        <td>{{ $anggota['jenis_kelamin'] }}</td>
                                        <td>{{ $anggota['ttl'] }}</td>
                                        <td>{{ $anggota['pekerjaan'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            Belum ada anggota keluarga lain yang tercatat pada Kartu Keluarga ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
