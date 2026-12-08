@extends('admin.layouts.app')

@section('title', 'Data Warga')

@section('content')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="left-content p-2">
            <h1 class="main-content-title mb-0 fs-20">Data Warga</h1>
            {{-- <p class="text-muted mb-0 fs-13">Daftar Kepala Keluarga RW 05 (klik Detail untuk melihat biodata lengkap dan anggota keluarga).</p> --}}
        </div>
        <div class="justify-content-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fs-15"><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Warga</li>
            </ol>
        </div>
    </div>
    <!-- /breadcrumb -->

    {{-- <div class="alert alert-info alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="fe fe-info me-2 fs-16" aria-hidden="true"></i>
        <div>
            <strong>Mode Tampilan Simulasi:</strong> Data warga di halaman ini masih berupa data contoh statis sebelum integrasi backend.
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
    </div> --}}

    <div id="warga-feedback" class="alert alert-success alert-dismissible fade show d-none" role="alert">
        <span id="warga-feedback-text"></span>
        <button type="button" class="btn-close" id="btn-close-feedback" aria-label="Tutup notifikasi"></button>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="card-title mb-0">Daftar Kepala Keluarga</h2>
                        {{-- <small class="text-muted">Menampilkan <span id="warga-visible-count">{{ count($daftarKeluarga) }}</span> dari {{ count($daftarKeluarga) }} kartu keluarga</small> --}}
                    </div>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahWarga">
                        <i class="fe fe-plus me-1" aria-hidden="true"></i> Tambah Kepala Keluarga
                    </button>
                </div>

                <div class="card-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-5">
                            <label for="filter-cari-warga" class="form-label visually-hidden">Cari Kepala Keluarga</label>
                            <input type="search" id="filter-cari-warga" class="form-control" placeholder="Cari No. KK, nama kepala keluarga, atau alamat...">
                        </div>
                        <div class="col-md-3">
                            <label for="filter-rt" class="form-label visually-hidden">Filter RT</label>
                            <select id="filter-rt" class="form-select">
                                <option value="">Semua RT</option>
                                <option value="RT 01">RT 01</option>
                                <option value="RT 02">RT 02</option>
                                <option value="RT 03">RT 03</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="filter-status" class="form-label visually-hidden">Filter Status Hunian</label>
                            <select id="filter-status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="Tetap">Tetap</option>
                                <option value="Kontrak">Kontrak</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="button" id="btn-reset-filter-warga" class="btn btn-outline-secondary">Reset Filter</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-nowrap align-middle mb-0" id="tabel-warga">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 55px;">No</th>
                                    <th>No. KK</th>
                                    <th>Kepala Keluarga</th>
                                    <th>RT / Alamat</th>
                                    <th>No. Telepon</th>
                                    <th class="text-center">Anggota</th>
                                    <th class="text-center">Status Hunian</th>
                                    <th class="text-center" style="width: 190px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($daftarKeluarga as $index => $kk)
                                    <tr class="warga-row"
                                        data-search="{{ strtolower($kk['no_kk'] . ' ' . $kk['nama'] . ' ' . $kk['alamat'] . ' ' . $kk['rt']) }}"
                                        data-rt="{{ $kk['rt'] }}"
                                        data-status="{{ $kk['status_hunian'] }}">
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td><span class="fw-medium">{{ $kk['no_kk'] }}</span></td>
                                        <td>
                                            <div class="fw-semibold">{{ $kk['nama'] }}</div>
                                            <small class="text-muted">{{ $kk['pekerjaan'] }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border me-1">{{ $kk['rt'] }}</span>
                                            <span>{{ $kk['alamat'] }}</span>
                                        </td>
                                        <td>{{ $kk['no_hp'] }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-transparent">{{ count($kk['anggota']) + 1 }} Jiwa</span>
                                        </td>
                                        <td class="text-center">
                                            @if ($kk['status_hunian'] === 'Tetap')
                                                <span class="badge bg-success-transparent">Tetap</span>
                                            @else
                                                <span class="badge bg-warning-transparent">Kontrak</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-list d-inline-flex gap-1">
                                                <a href="{{ route('admin.warga.show', $kk['id']) }}" class="btn btn-sm btn-info-light" title="Lihat Detail Keluarga">
                                                    <i class="fe fe-eye me-1" aria-hidden="true"></i>Detail
                                                </a>
                                                <button type="button"
                                                    class="btn btn-sm btn-warning-light btn-edit-warga"
                                                    aria-label="Edit {{ $kk['nama'] }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditWarga"
                                                    data-no-kk="{{ $kk['no_kk'] }}"
                                                    data-nik="{{ $kk['nik'] }}"
                                                    data-nama="{{ $kk['nama'] }}"
                                                    data-rt="{{ $kk['rt'] }}"
                                                    data-alamat="{{ $kk['alamat'] }}"
                                                    data-no-hp="{{ $kk['no_hp'] }}"
                                                    data-pekerjaan="{{ $kk['pekerjaan'] }}"
                                                    data-status="{{ $kk['status_hunian'] }}">
                                                    <i class="fe fe-edit-2" aria-hidden="true"></i>
                                                </button>
                                                <button type="button"
                                                    class="btn btn-sm btn-danger-light btn-hapus-warga"
                                                    aria-label="Hapus {{ $kk['nama'] }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalHapusWarga"
                                                    data-no-kk="{{ $kk['no_kk'] }}"
                                                    data-nama="{{ $kk['nama'] }}">
                                                    <i class="fe fe-trash-2" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr id="warga-empty-state" class="d-none">
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="fe fe-search fs-24 d-block mb-2" aria-hidden="true"></i>
                                        Tidak ada data kepala keluarga yang sesuai dengan filter pencarian.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Kepala Keluarga -->
    <div class="modal fade" id="modalTambahWarga" tabindex="-1" aria-labelledby="modalTambahWargaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formTambahWarga">
                    <div class="modal-header">
                        <h3 class="modal-title fs-16" id="modalTambahWargaLabel">Tambah Kepala Keluarga</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tambah-no-kk" class="form-label">Nomor Kartu Keluarga (KK)</label>
                                <input type="text" class="form-control" id="tambah-no-kk" placeholder="Contoh: 3201011203150001" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tambah-nik" class="form-label">NIK Kepala Keluarga</label>
                                <input type="text" class="form-control" id="tambah-nik" placeholder="16 digit NIK" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tambah-nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="tambah-nama" placeholder="Nama sesuai KTP" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tambah-pekerjaan" class="form-label">Pekerjaan</label>
                                <input type="text" class="form-control" id="tambah-pekerjaan" placeholder="Contoh: Karyawan Swasta" required>
                            </div>
                            <div class="col-md-4">
                                <label for="tambah-rt" class="form-label">RT</label>
                                <select class="form-select" id="tambah-rt" required>
                                    <option value="">Pilih RT</option>
                                    <option value="RT 01">RT 01</option>
                                    <option value="RT 02">RT 02</option>
                                    <option value="RT 03">RT 03</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="tambah-status" class="form-label">Status Hunian</label>
                                <select class="form-select" id="tambah-status" required>
                                    <option value="Tetap">Tetap</option>
                                    <option value="Kontrak">Kontrak</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="tambah-no-hp" class="form-label">No. Telepon</label>
                                <input type="tel" class="form-control" id="tambah-no-hp" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <div class="col-12">
                                <label for="tambah-alamat" class="form-label">Alamat Rumah</label>
                                <textarea class="form-control" id="tambah-alamat" rows="2" placeholder="Nama jalan, blok, dan nomor rumah" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Kepala Keluarga -->
    <div class="modal fade" id="modalEditWarga" tabindex="-1" aria-labelledby="modalEditWargaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formEditWarga">
                    <div class="modal-header">
                        <h3 class="modal-title fs-16" id="modalEditWargaLabel">Edit Data Kepala Keluarga</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit-no-kk" class="form-label">Nomor Kartu Keluarga (KK)</label>
                                <input type="text" class="form-control" id="edit-no-kk" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-nik" class="form-label">NIK Kepala Keluarga</label>
                                <input type="text" class="form-control" id="edit-nik" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="edit-nama" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-pekerjaan" class="form-label">Pekerjaan</label>
                                <input type="text" class="form-control" id="edit-pekerjaan" required>
                            </div>
                            <div class="col-md-4">
                                <label for="edit-rt" class="form-label">RT</label>
                                <select class="form-select" id="edit-rt" required>
                                    <option value="RT 01">RT 01</option>
                                    <option value="RT 02">RT 02</option>
                                    <option value="RT 03">RT 03</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="edit-status" class="form-label">Status Hunian</label>
                                <select class="form-select" id="edit-status" required>
                                    <option value="Tetap">Tetap</option>
                                    <option value="Kontrak">Kontrak</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="edit-no-hp" class="form-label">No. Telepon</label>
                                <input type="tel" class="form-control" id="edit-no-hp" required>
                            </div>
                            <div class="col-12">
                                <label for="edit-alamat" class="form-label">Alamat Rumah</label>
                                <textarea class="form-control" id="edit-alamat" rows="2" required></textarea>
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

    <!-- Modal Hapus Kepala Keluarga -->
    <div class="modal fade" id="modalHapusWarga" tabindex="-1" aria-labelledby="modalHapusWargaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title fs-16" id="modalHapusWargaLabel">Konfirmasi Hapus Data</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1">Apakah Anda yakin ingin menghapus data kepala keluarga berikut?</p>
                    <p class="fw-semibold mb-0" id="hapus-nama-warga"></p>
                    <small class="text-muted" id="hapus-no-kk-warga"></small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="btn-konfirmasi-hapus">Hapus Data</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchInput = document.getElementById('filter-cari-warga');
    var rtSelect = document.getElementById('filter-rt');
    var statusSelect = document.getElementById('filter-status');
    var resetBtn = document.getElementById('btn-reset-filter-warga');
    var rows = document.querySelectorAll('.warga-row');
    var emptyRow = document.getElementById('warga-empty-state');
    var visibleCount = document.getElementById('warga-visible-count');

    var feedbackBox = document.getElementById('warga-feedback');
    var feedbackText = document.getElementById('warga-feedback-text');
    var closeFeedbackBtn = document.getElementById('btn-close-feedback');

    function showFeedback(message) {
        feedbackText.textContent = message;
        feedbackBox.classList.remove('d-none');
    }

    if (closeFeedbackBtn) {
        closeFeedbackBtn.addEventListener('click', function () {
            feedbackBox.classList.add('d-none');
        });
    }

    function applyFilter() {
        var keyword = (searchInput.value || '').trim().toLowerCase();
        var rt = rtSelect.value;
        var status = statusSelect.value;
        var count = 0;

        rows.forEach(function (row) {
            var matchSearch = !keyword || row.dataset.search.indexOf(keyword) !== -1;
            var matchRt = !rt || row.dataset.rt === rt;
            var matchStatus = !status || row.dataset.status === status;
            var visible = matchSearch && matchRt && matchStatus;
            row.classList.toggle('d-none', !visible);
            if (visible) count++;
        });

        visibleCount.textContent = count;
        emptyRow.classList.toggle('d-none', count > 0);
    }

    searchInput.addEventListener('input', applyFilter);
    rtSelect.addEventListener('change', applyFilter);
    statusSelect.addEventListener('change', applyFilter);
    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        rtSelect.value = '';
        statusSelect.value = '';
        applyFilter();
    });

    // Populate Edit modal
    document.querySelectorAll('.btn-edit-warga').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('edit-no-kk').value = btn.dataset.noKk || '';
            document.getElementById('edit-nik').value = btn.dataset.nik || '';
            document.getElementById('edit-nama').value = btn.dataset.nama || '';
            document.getElementById('edit-rt').value = btn.dataset.rt || 'RT 01';
            document.getElementById('edit-status').value = btn.dataset.status || 'Tetap';
            document.getElementById('edit-no-hp').value = btn.dataset.noHp || '';
            document.getElementById('edit-pekerjaan').value = btn.dataset.pekerjaan || '';
            document.getElementById('edit-alamat').value = btn.dataset.alamat || '';
        });
    });

    // Populate Delete modal
    var selectedDeleteName = '';
    document.querySelectorAll('.btn-hapus-warga').forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectedDeleteName = btn.dataset.nama || '';
            document.getElementById('hapus-nama-warga').textContent = selectedDeleteName;
            document.getElementById('hapus-no-kk-warga').textContent = 'No. KK: ' + (btn.dataset.noKk || '');
        });
    });

    // Simulated form submissions
    document.getElementById('formTambahWarga').addEventListener('submit', function (e) {
        e.preventDefault();
        var nama = document.getElementById('tambah-nama').value;
        bootstrap.Modal.getInstance(document.getElementById('modalTambahWarga')).hide();
        this.reset();
        showFeedback('Simulasi: Data kepala keluarga "' + nama + '" siap disimpan saat backend terhubung.');
    });

    document.getElementById('formEditWarga').addEventListener('submit', function (e) {
        e.preventDefault();
        var nama = document.getElementById('edit-nama').value;
        bootstrap.Modal.getInstance(document.getElementById('modalEditWarga')).hide();
        showFeedback('Simulasi: Perubahan data kepala keluarga "' + nama + '" siap diperbarui saat backend terhubung.');
    });

    document.getElementById('btn-konfirmasi-hapus').addEventListener('click', function () {
        bootstrap.Modal.getInstance(document.getElementById('modalHapusWarga')).hide();
        showFeedback('Simulasi: Data kepala keluarga "' + selectedDeleteName + '" ditandai untuk dihapus saat backend terhubung.');
    });
});
</script>
@endpush
