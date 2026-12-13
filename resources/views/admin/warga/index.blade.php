@extends('admin.layouts.app')

@section('title', 'Data Warga')

@section('content')
    <div class="breadcrumb-header justify-content-start">
        {{-- <div class="left-content">
            <h1 class="main-content-title mb-0 fs-20">Data Warga</h1>
        </div> --}}
        <div class="justify-content-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fs-15"><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Warga</li>
            </ol>
        </div>
    </div>

    @php
        $activeFilterCount = collect(['lokasi_id', 'desil', 'status_hidup'])
            ->filter(fn ($key) => request()->filled($key))
            ->count();
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="card-title mb-0">Daftar Kepala Keluarga</h2>
                    <button type="button"
                        class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#filterWargaOffcanvas"
                        aria-controls="filterWargaOffcanvas"
                        aria-label="Buka filter data warga">
                        <i class="fe fe-filter" aria-hidden="true"></i>
                        <span>Filter</span>
                        @if ($activeFilterCount > 0)
                            <span class="badge bg-primary rounded-pill ms-1">{{ $activeFilterCount }}</span>
                        @endif
                    </button>
                </div>

                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <a href="{{ route('admin.warga.create') }}" class="btn btn-primary">Tambah Data</a>

                        <form method="GET" action="{{ route('admin.warga.index') }}" class="d-flex align-items-center gap-2" style="min-width: 280px; max-width: 380px; width: 100%;">
                            @if (request()->filled('lokasi_id'))
                                <input type="hidden" name="lokasi_id" value="{{ request('lokasi_id') }}">
                            @endif
                            @if (request()->filled('desil'))
                                <input type="hidden" name="desil" value="{{ request('desil') }}">
                            @endif
                            @if (request()->filled('status_hidup'))
                                <input type="hidden" name="status_hidup" value="{{ request('status_hidup') }}">
                            @endif
                            <label for="filter-cari-warga" class="form-label visually-hidden">Cari Kepala Keluarga</label>
                            <div class="input-group">
                                <input type="search" id="filter-cari-warga" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari No. KK, NIK, nama, atau alamat...">
                                <button type="submit" class="btn btn-light border" aria-label="Cari data warga">
                                    <i class="fe fe-search" aria-hidden="true"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-nowrap align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 55px;">No</th>
                                    <th>No. KK</th>
                                    <th>Kepala Keluarga</th>
                                    <th>Lokasi / Alamat</th>
                                    <th class="text-center">Desil</th>
                                    <th class="text-center">Anggota</th>
                                    <th class="text-center">Status Hidup</th>
                                    <th class="text-center" style="width: 72px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarKeluarga as $index => $kk)
                                    @php($kepala = $kk->kepalaKeluarga)
                                    <tr>
                                        <td class="text-center">{{ $daftarKeluarga->firstItem() + $index }}</td>
                                        <td><span class="fw-medium">{{ $kk->no_kk }}</span></td>
                                        <td>
                                            <div class="fw-semibold">{{ $kepala?->nama ?? '-' }}</div>
                                            <small class="text-muted">NIK: {{ $kepala?->nik ?? '-' }}</small>
                                        </td>
                                        <td>
                                            @if ($kk->lokasi)
                                                <span class="badge bg-light text-dark border me-1">
                                                    RT {{ $kk->lokasi->rt }}/RW {{ $kk->lokasi->rw }} ({{ $kk->lokasi->dusun }})
                                                </span>
                                            @endif
                                            <div class="text-muted fs-12 mt-1">{{ $kk->alamat }}</div>
                                        </td>
                                        <td class="text-center">
                                            @if ($kk->desil)
                                                <span class="badge bg-info-transparent">Desil {{ $kk->desil }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-transparent">{{ $kk->warga_count }} Jiwa</span>
                                        </td>
                                        <td class="text-center">
                                            @if (($kepala?->status_hidup ?? 'Hidup') === 'Hidup')
                                                <span class="badge bg-success-transparent">Hidup</span>
                                            @else
                                                <span class="badge bg-secondary-transparent">{{ $kepala?->status_hidup }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button type="button"
                                                    class="btn btn-icon d-inline-flex"
                                                    data-bs-toggle="dropdown"
                                                    data-bs-popper-config='{"strategy":"fixed"}'
                                                    aria-expanded="false"
                                                    aria-label="Aksi {{ $kepala?->nama ?? $kk->no_kk }}">
                                                    <i class="fe fe-more-vertical" aria-hidden="true"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.warga.show', $kk) }}">
                                                            <i class="fe fe-eye" aria-hidden="true"></i>
                                                            <span>Detail</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item d-flex align-items-center gap-2 btn-edit-warga"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditWarga"
                                                            data-update-url="{{ route('admin.warga.update', $kk) }}"
                                                            data-no-kk="{{ $kk->no_kk }}"
                                                            data-lokasi-id="{{ $kk->lokasi_id }}"
                                                            data-alamat="{{ $kk->alamat }}"
                                                            data-desil="{{ $kk->desil ?? '' }}"
                                                            data-tgl-desil="{{ $kk->tgl_desil?->format('Y-m-d') ?? '' }}"
                                                            data-nik="{{ $kepala?->nik ?? '' }}"
                                                            data-nama="{{ $kepala?->nama ?? '' }}"
                                                            data-jenis-kelamin="{{ $kepala?->jenis_kelamin ?? 'L' }}"
                                                            data-tgl-lahir="{{ $kepala?->tgl_lahir?->format('Y-m-d') ?? '' }}"
                                                            data-status-hidup="{{ $kepala?->status_hidup ?? 'Hidup' }}">
                                                            <i class="fe fe-edit-2" aria-hidden="true"></i>
                                                            <span>Edit</span>
                                                        </button>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item d-flex align-items-center gap-2 text-danger btn-hapus-warga"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalHapusWarga"
                                                            data-delete-url="{{ route('admin.warga.destroy', $kk) }}"
                                                            data-no-kk="{{ $kk->no_kk }}"
                                                            data-nama="{{ $kepala?->nama ?? 'Tanpa Nama' }}">
                                                            <i class="fe fe-trash-2" aria-hidden="true"></i>
                                                            <span>Hapus</span>
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="fe fe-users fs-28 d-block mb-2" aria-hidden="true"></i>
                                            <p class="mb-2">Belum ada data kepala keluarga yang tersimpan.</p>
                                            <a href="{{ route('admin.warga.create') }}" class="btn btn-sm btn-primary">
                                                Tambah Kepala Keluarga Pertama
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                        <p class="text-muted mb-0 fs-13">
                            Showing {{ $daftarKeluarga->firstItem() ?? 0 }} to {{ $daftarKeluarga->lastItem() ?? 0 }} of {{ $daftarKeluarga->total() }} entries
                        </p>
                        @if ($daftarKeluarga->hasPages())
                            <div class="mb-0">
                                {{ $daftarKeluarga->onEachSide(1)->links('pagination::bootstrap-4') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="filterWargaOffcanvas" aria-labelledby="filterWargaOffcanvasLabel">
        <div class="offcanvas-header border-bottom bg-light">
            <h3 class="offcanvas-title text-default fs-15 mb-0" id="filterWargaOffcanvasLabel">FILTER DATA WARGA</h3>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup panel filter"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <form method="GET" action="{{ route('admin.warga.index') }}" class="d-flex flex-column flex-grow-1">
                @if (request()->filled('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif

                <div class="mb-3">
                    <label for="filter-lokasi" class="form-label">Lokasi (RT / RW / Dusun)</label>
                    <select id="filter-lokasi" name="lokasi_id" class="form-select">
                        <option value="">Semua Lokasi</option>
                        @foreach ($daftarLokasi as $lokasi)
                            <option value="{{ $lokasi->id }}" @selected((string) request('lokasi_id') === (string) $lokasi->id)>
                                {{ $lokasi->label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="filter-desil" class="form-label">Desil</label>
                    <select id="filter-desil" name="desil" class="form-select">
                        <option value="">Semua Desil</option>
                        @for ($d = 1; $d <= 10; $d++)
                            <option value="{{ $d }}" @selected((string) request('desil') === (string) $d)>Desil {{ $d }}</option>
                        @endfor
                    </select>
                </div>

                <div class="mb-3">
                    <label for="filter-status-hidup" class="form-label">Status Hidup</label>
                    <select id="filter-status-hidup" name="status_hidup" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Hidup" @selected(request('status_hidup') === 'Hidup')>Hidup</option>
                        <option value="Meninggal" @selected(request('status_hidup') === 'Meninggal')>Meninggal</option>
                    </select>
                </div>

                <div class="mt-auto pt-3 border-top d-flex gap-2">
                    <a href="{{ route('admin.warga.index', request()->filled('q') ? ['q' => request('q')] : []) }}" class="btn btn-light flex-grow-1">Reset</a>
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fe fe-search me-1" aria-hidden="true"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalEditWarga" tabindex="-1" aria-labelledby="modalEditWargaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formEditWarga" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h3 class="modal-title fs-16" id="modalEditWargaLabel">Edit Data Kepala Keluarga</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted fs-12 mb-3">Data Kartu Keluarga</p>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="edit-no-kk" class="form-label">Nomor KK <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="edit-no-kk" name="no_kk" maxlength="16" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-lokasi" class="form-label">Lokasi (RT / RW / Dusun) <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="edit-lokasi" name="lokasi_id" required>
                                    @foreach ($daftarLokasi as $lokasi)
                                        <option value="{{ $lokasi->id }}">{{ $lokasi->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-desil" class="form-label">Desil (Opsional)</label>
                                <select class="form-select" id="edit-desil" name="desil">
                                    <option value="">Tidak ditentukan</option>
                                    @for ($d = 1; $d <= 10; $d++)
                                        <option value="{{ $d }}">Desil {{ $d }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-tgl-desil" class="form-label">Tanggal Desil (Opsional)</label>
                                <input type="date" class="form-control" id="edit-tgl-desil" name="tgl_desil">
                            </div>
                            <div class="col-12">
                                <label for="edit-alamat" class="form-label">Alamat Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                                <textarea class="form-control" id="edit-alamat" name="alamat" rows="2" maxlength="255" required></textarea>
                            </div>
                        </div>

                        <p class="text-muted fs-12 mb-3">Data Diri Kepala Keluarga</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit-nik" class="form-label">NIK <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="edit-nik" name="nik" maxlength="16" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-nama" class="form-label">Nama Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="edit-nama" name="nama" maxlength="100" required>
                            </div>
                            <div class="col-md-4">
                                <label for="edit-jk" class="form-label">Jenis Kelamin <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="edit-jk" name="jenis_kelamin" required>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="edit-tgl-lahir" class="form-label">Tanggal Lahir <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="date" class="form-control" id="edit-tgl-lahir" name="tgl_lahir" required>
                            </div>
                            <div class="col-md-4">
                                <label for="edit-status-hidup" class="form-label">Status Hidup <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="edit-status-hidup" name="status_hidup" required>
                                    <option value="Hidup">Hidup</option>
                                    <option value="Meninggal">Meninggal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapusWarga" tabindex="-1" aria-labelledby="modalHapusWargaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formHapusWarga" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h3 class="modal-title fs-16" id="modalHapusWargaLabel">Konfirmasi Hapus Keluarga</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-1">Menghapus kartu keluarga ini juga akan menghapus seluruh anggota keluarga di dalamnya:</p>
                        <p class="fw-semibold mb-0" id="hapus-nama-warga"></p>
                        <small class="text-muted" id="hapus-no-kk-warga"></small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var editForm = document.getElementById('formEditWarga');
    document.querySelectorAll('.btn-edit-warga').forEach(function (btn) {
        btn.addEventListener('click', function () {
            editForm.action = btn.dataset.updateUrl;
            document.getElementById('edit-no-kk').value = btn.dataset.noKk || '';
            document.getElementById('edit-lokasi').value = btn.dataset.lokasiId || '';
            document.getElementById('edit-alamat').value = btn.dataset.alamat || '';
            document.getElementById('edit-desil').value = btn.dataset.desil || '';
            document.getElementById('edit-tgl-desil').value = btn.dataset.tglDesil || '';
            document.getElementById('edit-nik').value = btn.dataset.nik || '';
            document.getElementById('edit-nama').value = btn.dataset.nama || '';
            document.getElementById('edit-jk').value = btn.dataset.jenisKelamin || 'L';
            document.getElementById('edit-tgl-lahir').value = btn.dataset.tglLahir || '';
            document.getElementById('edit-status-hidup').value = btn.dataset.statusHidup || 'Hidup';
        });
    });

    var deleteForm = document.getElementById('formHapusWarga');
    document.querySelectorAll('.btn-hapus-warga').forEach(function (btn) {
        btn.addEventListener('click', function () {
            deleteForm.action = btn.dataset.deleteUrl;
            document.getElementById('hapus-nama-warga').textContent = btn.dataset.nama || '';
            document.getElementById('hapus-no-kk-warga').textContent = 'No. KK: ' + (btn.dataset.noKk || '');
        });
    });
});
</script>
@endpush
