@extends('admin.layouts.app')

@section('title', 'Kas RW')

@section('content')
    <div class="breadcrumb-header justify-content-start">
        {{-- <div class="left-content">
            <h1 class="main-content-title mb-0 fs-20">Kas RW</h1>
        </div> --}}
        <div class="justify-content-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fs-15"><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item fs-15"><a href="{{ route('admin.keuangan.index') }}">Dashboard Keuangan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kas RW</li>
            </ol>
        </div>
    </div>

    @php
        $activeFilterCount = collect(['lokasi_id', 'jenis_transaksi', 'kategori', 'tgl_dari', 'tgl_sampai'])
            ->filter(fn ($key) => request()->filled($key))
            ->count();
        $hasActiveFilters = request()->anyFilled(['q', 'lokasi_id', 'jenis_transaksi', 'kategori', 'tgl_dari', 'tgl_sampai']);
        $presetKategori = collect(['Iuran Warga', 'Kebersihan', 'Keamanan', 'Pemeliharaan', 'Operasional', 'Sosial'])
            ->merge($daftarKategori)
            ->unique()
            ->values();
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="card-title mb-0">Daftar Transaksi Kas RW</h2>
                    <button type="button"
                        class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#filterKasOffcanvas"
                        aria-controls="filterKasOffcanvas"
                        aria-label="Buka filter transaksi kas RW">
                        <i class="fe fe-filter" aria-hidden="true"></i>
                        <span>Filter</span>
                        @if ($activeFilterCount > 0)
                            <span class="badge bg-primary rounded-pill ms-1">{{ $activeFilterCount }}</span>
                        @endif
                    </button>
                </div>

                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKas">
                            Tambah Transaksi
                        </button>

                        <form method="GET" action="{{ route('admin.kas-rw.index') }}" class="d-flex align-items-center gap-2" style="min-width: 280px; max-width: 380px; width: 100%;">
                            @if (request()->filled('lokasi_id'))
                                <input type="hidden" name="lokasi_id" value="{{ request('lokasi_id') }}">
                            @endif
                            @if (request()->filled('jenis_transaksi'))
                                <input type="hidden" name="jenis_transaksi" value="{{ request('jenis_transaksi') }}">
                            @endif
                            @if (request()->filled('kategori'))
                                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                            @endif
                            @if (request()->filled('tgl_dari'))
                                <input type="hidden" name="tgl_dari" value="{{ request('tgl_dari') }}">
                            @endif
                            @if (request()->filled('tgl_sampai'))
                                <input type="hidden" name="tgl_sampai" value="{{ request('tgl_sampai') }}">
                            @endif
                            <label for="filter-cari-kas-rw" class="form-label visually-hidden">Cari Transaksi Kas</label>
                            <div class="input-group">
                                <input type="search" id="filter-cari-kas-rw" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari keterangan, kategori, atau lokasi...">
                                <button type="submit" class="btn btn-light border" aria-label="Cari transaksi kas">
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
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Kategori</th>
                                    <th>Keterangan</th>
                                    <th class="text-center">Jenis</th>
                                    <th class="text-end">Nominal</th>
                                    <th class="text-center" style="width: 72px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarKas as $index => $kas)
                                    @php($isMasuk = $kas->jenis_transaksi === \App\Models\KasWarga::JENIS_MASUK)
                                    <tr>
                                        <td class="text-center">{{ $daftarKas->firstItem() + $index }}</td>
                                        <td>
                                            <div class="fw-medium">{{ $kas->tgl_transaksi->format('d M Y') }}</div>
                                            <small class="text-muted">{{ $kas->tgl_transaksi->format('H:i') }} WIB</small>
                                        </td>
                                        <td>
                                            @if ($kas->lokasi)
                                                <span class="badge bg-light text-dark border">
                                                    RT {{ $kas->lokasi->rt }}/RW {{ $kas->lokasi->rw }} ({{ $kas->lokasi->dusun }})
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-light text-dark border">{{ $kas->kategori }}</span></td>
                                        <td class="text-wrap" style="min-width: 200px; max-width: 320px;">
                                            {{ $kas->keterangan ?: '-' }}
                                        </td>
                                        <td class="text-center">
                                            @if ($isMasuk)
                                                <span class="badge bg-success-transparent">Pemasukan</span>
                                            @else
                                                <span class="badge bg-danger-transparent">Pengeluaran</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-semibold {{ $isMasuk ? 'text-success' : 'text-danger' }}">
                                            {{ $isMasuk ? '+' : '-' }} Rp {{ number_format($kas->nominal, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button type="button"
                                                    class="btn btn-icon d-inline-flex"
                                                    data-bs-toggle="dropdown"
                                                    data-bs-popper-config='{"strategy":"fixed"}'
                                                    aria-expanded="false"
                                                    aria-label="Aksi {{ $kas->kategori }}">
                                                    <i class="fe fe-more-vertical" aria-hidden="true"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item d-flex align-items-center gap-2 btn-edit-kas"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditKas"
                                                            data-update-url="{{ route('admin.kas-rw.update', $kas) }}"
                                                            data-lokasi-id="{{ $kas->lokasi_id }}"
                                                            data-kategori="{{ $kas->kategori }}"
                                                            data-jenis-transaksi="{{ $kas->jenis_transaksi }}"
                                                            data-nominal="{{ number_format($kas->nominal, 0, '.', '') }}"
                                                            data-tgl-transaksi="{{ $kas->tgl_transaksi->format('Y-m-d\TH:i') }}"
                                                            data-keterangan="{{ $kas->keterangan ?? '' }}">
                                                            <i class="fe fe-edit-2" aria-hidden="true"></i>
                                                            <span>Edit</span>
                                                        </button>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item d-flex align-items-center gap-2 text-danger btn-hapus-kas"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalHapusKas"
                                                            data-delete-url="{{ route('admin.kas-rw.destroy', $kas) }}"
                                                            data-kategori="{{ $kas->kategori }}"
                                                            data-nominal="Rp {{ number_format($kas->nominal, 0, ',', '.') }}"
                                                            data-tanggal="{{ $kas->tgl_transaksi->format('d M Y H:i') }}">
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
                                            <i class="fe fe-credit-card fs-28 d-block mb-2" aria-hidden="true"></i>
                                            @if ($hasActiveFilters)
                                                <p class="mb-2">Tidak ada transaksi kas RW yang sesuai dengan pencarian atau filter saat ini.</p>
                                                <a href="{{ route('admin.kas-rw.index') }}" class="btn btn-sm btn-outline-secondary">
                                                    Reset Pencarian &amp; Filter
                                                </a>
                                            @else
                                                <p class="mb-2">Belum ada transaksi kas RW yang tersimpan.</p>
                                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKas">
                                                    Tambah Transaksi Pertama
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                        <p class="text-muted mb-0 fs-13">
                            Showing {{ $daftarKas->firstItem() ?? 0 }} to {{ $daftarKas->lastItem() ?? 0 }} of {{ $daftarKas->total() }} entries
                        </p>
                        @if ($daftarKas->hasPages())
                            <div class="mb-0">
                                {{ $daftarKas->onEachSide(1)->links('pagination::bootstrap-4') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <datalist id="kategori-kas-list">
        @foreach ($presetKategori as $itemKategori)
            <option value="{{ $itemKategori }}"></option>
        @endforeach
    </datalist>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="filterKasOffcanvas" aria-labelledby="filterKasOffcanvasLabel">
        <div class="offcanvas-header border-bottom bg-light">
            <h3 class="offcanvas-title text-default fs-15 mb-0" id="filterKasOffcanvasLabel">FILTER TRANSAKSI KAS</h3>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup panel filter"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <form method="GET" action="{{ route('admin.kas-rw.index') }}" class="d-flex flex-column flex-grow-1">
                @if (request()->filled('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif

                <div class="mb-3">
                    <label for="filter-kas-lokasi" class="form-label">Lokasi (RT / RW / Dusun)</label>
                    <select id="filter-kas-lokasi" name="lokasi_id" class="form-select">
                        <option value="">Semua Lokasi</option>
                        @foreach ($daftarLokasi as $lokasi)
                            <option value="{{ $lokasi->id }}" @selected((string) request('lokasi_id') === (string) $lokasi->id)>
                                {{ $lokasi->label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="filter-kas-jenis" class="form-label">Jenis Transaksi</label>
                    <select id="filter-kas-jenis" name="jenis_transaksi" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="masuk" @selected(request('jenis_transaksi') === 'masuk')>Pemasukan</option>
                        <option value="keluar" @selected(request('jenis_transaksi') === 'keluar')>Pengeluaran</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="filter-kas-kategori" class="form-label">Kategori</label>
                    <select id="filter-kas-kategori" name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($daftarKategori as $kategori)
                            <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="filter-kas-dari" class="form-label">Dari Tanggal</label>
                    <input type="date" id="filter-kas-dari" name="tgl_dari" value="{{ request('tgl_dari') }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="filter-kas-sampai" class="form-label">Sampai Tanggal</label>
                    <input type="date" id="filter-kas-sampai" name="tgl_sampai" value="{{ request('tgl_sampai') }}" class="form-control">
                </div>

                <div class="mt-auto pt-3 border-top d-flex gap-2">
                    <a href="{{ route('admin.kas-rw.index', request()->filled('q') ? ['q' => request('q')] : []) }}" class="btn btn-light flex-grow-1">Reset</a>
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fe fe-search me-1" aria-hidden="true"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalTambahKas" tabindex="-1" aria-labelledby="modalTambahKasLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.kas-rw.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h3 class="modal-title fs-16" id="modalTambahKasLabel">Tambah Transaksi Kas RW</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tambah-kas-lokasi" class="form-label">Lokasi (RT / RW / Dusun) <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="tambah-kas-lokasi" name="lokasi_id" required>
                                    <option value="">Pilih Lokasi</option>
                                    @foreach ($daftarLokasi as $lokasi)
                                        <option value="{{ $lokasi->id }}" @selected((string) old('lokasi_id') === (string) $lokasi->id)>
                                            {{ $lokasi->label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="tambah-kas-jenis" class="form-label">Jenis Transaksi <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="tambah-kas-jenis" name="jenis_transaksi" required>
                                    <option value="masuk" @selected(old('jenis_transaksi', 'masuk') === 'masuk')>Pemasukan</option>
                                    <option value="keluar" @selected(old('jenis_transaksi') === 'keluar')>Pengeluaran</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="tambah-kas-kategori" class="form-label">Kategori <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="tambah-kas-kategori" name="kategori" list="kategori-kas-list" maxlength="50" value="{{ old('kategori') }}" placeholder="Contoh: Iuran Warga, Kebersihan" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tambah-kas-nominal" class="form-label">Nominal (Rp) <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="number" class="form-control" id="tambah-kas-nominal" name="nominal" min="1" step="1" value="{{ old('nominal') }}" placeholder="Contoh: 250000" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tambah-kas-tgl" class="form-label">Tanggal Transaksi <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="datetime-local" class="form-control" id="tambah-kas-tgl" name="tgl_transaksi" value="{{ old('tgl_transaksi', now()->format('Y-m-d\TH:i')) }}" required>
                            </div>
                            <div class="col-12">
                                <label for="tambah-kas-keterangan" class="form-label">Keterangan (Opsional)</label>
                                <textarea class="form-control" id="tambah-kas-keterangan" name="keterangan" rows="2" maxlength="255" placeholder="Uraian singkat transaksi kas">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditKas" tabindex="-1" aria-labelledby="modalEditKasLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formEditKas" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h3 class="modal-title fs-16" id="modalEditKasLabel">Edit Transaksi Kas RW</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit-kas-lokasi" class="form-label">Lokasi (RT / RW / Dusun) <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="edit-kas-lokasi" name="lokasi_id" required>
                                    @foreach ($daftarLokasi as $lokasi)
                                        <option value="{{ $lokasi->id }}">{{ $lokasi->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-kas-jenis" class="form-label">Jenis Transaksi <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="edit-kas-jenis" name="jenis_transaksi" required>
                                    <option value="masuk">Pemasukan</option>
                                    <option value="keluar">Pengeluaran</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-kas-kategori" class="form-label">Kategori <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="edit-kas-kategori" name="kategori" list="kategori-kas-list" maxlength="50" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-kas-nominal" class="form-label">Nominal (Rp) <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="number" class="form-control" id="edit-kas-nominal" name="nominal" min="1" step="1" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-kas-tgl" class="form-label">Tanggal Transaksi <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="datetime-local" class="form-control" id="edit-kas-tgl" name="tgl_transaksi" required>
                            </div>
                            <div class="col-12">
                                <label for="edit-kas-keterangan" class="form-label">Keterangan (Opsional)</label>
                                <textarea class="form-control" id="edit-kas-keterangan" name="keterangan" rows="2" maxlength="255"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapusKas" tabindex="-1" aria-labelledby="modalHapusKasLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formHapusKas" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h3 class="modal-title fs-16" id="modalHapusKasLabel">Konfirmasi Hapus Transaksi</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-1">Apakah Anda yakin ingin menghapus transaksi kas RW berikut?</p>
                        <p class="fw-semibold mb-0" id="hapus-kas-ringkasan"></p>
                        <small class="text-muted" id="hapus-kas-tanggal"></small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var editForm = document.getElementById('formEditKas');
    document.querySelectorAll('.btn-edit-kas').forEach(function (btn) {
        btn.addEventListener('click', function () {
            editForm.action = btn.dataset.updateUrl;
            document.getElementById('edit-kas-lokasi').value = btn.dataset.lokasiId || '';
            document.getElementById('edit-kas-jenis').value = btn.dataset.jenisTransaksi || 'masuk';
            document.getElementById('edit-kas-kategori').value = btn.dataset.kategori || '';
            document.getElementById('edit-kas-nominal').value = btn.dataset.nominal || '';
            document.getElementById('edit-kas-tgl').value = btn.dataset.tglTransaksi || '';
            document.getElementById('edit-kas-keterangan').value = btn.dataset.keterangan || '';
        });
    });

    var deleteForm = document.getElementById('formHapusKas');
    document.querySelectorAll('.btn-hapus-kas').forEach(function (btn) {
        btn.addEventListener('click', function () {
            deleteForm.action = btn.dataset.deleteUrl;
            document.getElementById('hapus-kas-ringkasan').textContent = (btn.dataset.kategori || '') + ' (' + (btn.dataset.nominal || '') + ')';
            document.getElementById('hapus-kas-tanggal').textContent = 'Tanggal: ' + (btn.dataset.tanggal || '');
        });
    });
});
</script>
@endpush
