@extends('admin.layouts.app')

@section('title', 'Tambah Data Warga')

@section('content')
    <div class="breadcrumb-header justify-content-between">
        <div class="left-content">
            <h1 class="main-content-title mb-0 fs-20">Tambah Data Warga</h1>
        </div>
        <div class="justify-content-center d-flex align-items-center gap-2">
            <a href="{{ route('admin.warga.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fe fe-arrow-left me-1" aria-hidden="true"></i> Kembali ke Data Warga
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.warga.store') }}">
        @csrf

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title mb-0">Data Kartu Keluarga</h2>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="no_kk" class="form-label">Nomor KK <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="no_kk" name="no_kk" maxlength="16" value="{{ old('no_kk') }}" placeholder="16 digit Nomor KK" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lokasi_id" class="form-label">Lokasi (RT / RW / Dusun) <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="lokasi_id" name="lokasi_id" required>
                                    <option value="">Pilih Lokasi</option>
                                    @foreach ($daftarLokasi as $lokasi)
                                        <option value="{{ $lokasi->id }}" @selected((string) old('lokasi_id') === (string) $lokasi->id)>
                                            {{ $lokasi->label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="desil" class="form-label">Desil (Opsional)</label>
                                <select class="form-select" id="desil" name="desil">
                                    <option value="">Tidak ditentukan</option>
                                    @for ($d = 1; $d <= 10; $d++)
                                        <option value="{{ $d }}" @selected((string) old('desil') === (string) $d)>Desil {{ $d }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="tgl_desil" class="form-label">Tanggal Desil (Opsional)</label>
                                <input type="date" class="form-control" id="tgl_desil" name="tgl_desil" value="{{ old('tgl_desil') }}">
                            </div>
                            <div class="col-12">
                                <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="2" maxlength="255" placeholder="Nama jalan, blok, dan nomor rumah" required>{{ old('alamat') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title mb-0">Data Diri Kepala Keluarga</h2>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nik" class="form-label">NIK Kepala Keluarga <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="nik" name="nik" maxlength="16" value="{{ old('nik') }}" placeholder="16 digit NIK" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" maxlength="100" value="{{ old('nama') }}" placeholder="Nama sesuai KTP" required>
                            </div>
                            <div class="col-md-4">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="L" @selected(old('jenis_kelamin', 'L') === 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="tgl_lahir" class="form-label">Tanggal Lahir <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="status_hidup" class="form-label">Status Hidup <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="status_hidup" name="status_hidup" required>
                                    <option value="Hidup" @selected(old('status_hidup', 'Hidup') === 'Hidup')>Hidup</option>
                                    <option value="Meninggal" @selected(old('status_hidup') === 'Meninggal')>Meninggal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h2 class="card-title mb-0">Anggota Keluarga (Opsional)</h2>
                            <small class="text-muted">Tambahkan satu atau beberapa anggota keluarga dalam KK ini.</small>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="btn-add-anggota">
                            <i class="fe fe-plus me-1" aria-hidden="true"></i> Tambah Anggota
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="anggota-empty-state" class="text-center py-4 text-muted {{ count(old('anggota', [])) > 0 ? 'd-none' : '' }}">
                            <i class="fe fe-user-plus fs-24 d-block mb-2" aria-hidden="true"></i>
                            Belum ada anggota keluarga ditambahkan. Klik tombol <strong>Tambah Anggota</strong> untuk memunculkan form input anggota.
                        </div>

                        <div id="anggota-container" class="d-flex flex-column gap-3">
                            @foreach (old('anggota', []) as $idx => $anggota)
                                <div class="border rounded p-3 anggota-item" data-index="{{ $idx }}">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="fw-semibold fs-14 anggota-label">Anggota #{{ $loop->iteration }}</span>
                                        <button type="button" class="btn btn-sm btn-danger-light btn-remove-anggota">
                                            <i class="fe fe-trash-2 me-1" aria-hidden="true"></i> Hapus
                                        </button>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label for="anggota-nik-{{ $idx }}" class="form-label">NIK <span class="text-danger" aria-hidden="true">*</span></label>
                                            <input type="text" class="form-control" id="anggota-nik-{{ $idx }}" name="anggota[{{ $idx }}][nik]" maxlength="16" value="{{ $anggota['nik'] ?? '' }}" placeholder="16 digit NIK" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="anggota-nama-{{ $idx }}" class="form-label">Nama Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                                            <input type="text" class="form-control" id="anggota-nama-{{ $idx }}" name="anggota[{{ $idx }}][nama]" maxlength="100" value="{{ $anggota['nama'] ?? '' }}" placeholder="Nama sesuai KTP" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="anggota-status-keluarga-{{ $idx }}" class="form-label">Status Keluarga <span class="text-danger" aria-hidden="true">*</span></label>
                                            <select class="form-select" id="anggota-status-keluarga-{{ $idx }}" name="anggota[{{ $idx }}][status_keluarga]" required>
                                                <option value="Istri" @selected(($anggota['status_keluarga'] ?? '') === 'Istri')>Istri</option>
                                                <option value="Anak" @selected(($anggota['status_keluarga'] ?? 'Anak') === 'Anak')>Anak</option>
                                                <option value="Orang Tua" @selected(($anggota['status_keluarga'] ?? '') === 'Orang Tua')>Orang Tua</option>
                                                <option value="Famili Lain" @selected(($anggota['status_keluarga'] ?? '') === 'Famili Lain')>Famili Lain</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="anggota-jk-{{ $idx }}" class="form-label">Jenis Kelamin <span class="text-danger" aria-hidden="true">*</span></label>
                                            <select class="form-select" id="anggota-jk-{{ $idx }}" name="anggota[{{ $idx }}][jenis_kelamin]" required>
                                                <option value="L" @selected(($anggota['jenis_kelamin'] ?? 'L') === 'L')>Laki-laki</option>
                                                <option value="P" @selected(($anggota['jenis_kelamin'] ?? '') === 'P')>Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="anggota-tgl-lahir-{{ $idx }}" class="form-label">Tanggal Lahir <span class="text-danger" aria-hidden="true">*</span></label>
                                            <input type="date" class="form-control" id="anggota-tgl-lahir-{{ $idx }}" name="anggota[{{ $idx }}][tgl_lahir]" value="{{ $anggota['tgl_lahir'] ?? '' }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="anggota-status-hidup-{{ $idx }}" class="form-label">Status Hidup <span class="text-danger" aria-hidden="true">*</span></label>
                                            <select class="form-select" id="anggota-status-hidup-{{ $idx }}" name="anggota[{{ $idx }}][status_hidup]" required>
                                                <option value="Hidup" @selected(($anggota['status_hidup'] ?? 'Hidup') === 'Hidup')>Hidup</option>
                                                <option value="Meninggal" @selected(($anggota['status_hidup'] ?? '') === 'Meninggal')>Meninggal</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.warga.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Data Warga</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <template id="anggota-row-template">
        <div class="border rounded p-3 anggota-item">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-semibold fs-14 anggota-label"></span>
                <button type="button" class="btn btn-sm btn-danger-light btn-remove-anggota">
                    <i class="fe fe-trash-2 me-1" aria-hidden="true"></i> Hapus
                </button>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" data-label="nik">NIK <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" class="form-control" data-field="nik" maxlength="16" placeholder="16 digit NIK" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" data-label="nama">Nama Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" class="form-control" data-field="nama" maxlength="100" placeholder="Nama sesuai KTP" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" data-label="status_keluarga">Status Keluarga <span class="text-danger" aria-hidden="true">*</span></label>
                    <select class="form-select" data-field="status_keluarga" required>
                        <option value="Istri">Istri</option>
                        <option value="Anak" selected>Anak</option>
                        <option value="Orang Tua">Orang Tua</option>
                        <option value="Famili Lain">Famili Lain</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" data-label="jenis_kelamin">Jenis Kelamin <span class="text-danger" aria-hidden="true">*</span></label>
                    <select class="form-select" data-field="jenis_kelamin" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" data-label="tgl_lahir">Tanggal Lahir <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="date" class="form-control" data-field="tgl_lahir" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" data-label="status_hidup">Status Hidup <span class="text-danger" aria-hidden="true">*</span></label>
                    <select class="form-select" data-field="status_hidup" required>
                        <option value="Hidup" selected>Hidup</option>
                        <option value="Meninggal">Meninggal</option>
                    </select>
                </div>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var addBtn = document.getElementById('btn-add-anggota');
    var container = document.getElementById('anggota-container');
    var emptyState = document.getElementById('anggota-empty-state');
    var template = document.getElementById('anggota-row-template');
    var nextIndex = container.querySelectorAll('.anggota-item').length;

    function syncAnggotaState() {
        var items = container.querySelectorAll('.anggota-item');
        emptyState.classList.toggle('d-none', items.length > 0);
        items.forEach(function (item, idx) {
            var label = item.querySelector('.anggota-label');
            if (label) {
                label.textContent = 'Anggota #' + (idx + 1);
            }
        });
    }

    addBtn.addEventListener('click', function () {
        var clone = template.content.cloneNode(true);
        var idx = nextIndex++;

        clone.querySelectorAll('[data-field]').forEach(function (input) {
            var field = input.dataset.field;
            var inputId = 'anggota-' + field + '-' + idx;
            input.id = inputId;
            input.name = 'anggota[' + idx + '][' + field + ']';
        });

        clone.querySelectorAll('[data-label]').forEach(function (label) {
            label.setAttribute('for', 'anggota-' + label.dataset.label + '-' + idx);
        });

        container.appendChild(clone);
        syncAnggotaState();

        var firstInput = document.getElementById('anggota-nik-' + idx);
        if (firstInput) {
            firstInput.focus();
        }
    });

    container.addEventListener('click', function (e) {
        var removeBtn = e.target.closest('.btn-remove-anggota');
        if (!removeBtn) return;
        removeBtn.closest('.anggota-item').remove();
        syncAnggotaState();
    });

    syncAnggotaState();
});
</script>
@endpush
