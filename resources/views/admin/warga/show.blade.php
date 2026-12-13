@extends('admin.layouts.app')

@section('title', 'Detail Data Warga')

@section('content')
    @php($kepala = $keluarga->kepalaKeluarga)

    <div class="breadcrumb-header justify-content-between">
        <div class="left-content">
            <h1 class="main-content-title mb-0 fs-20">Detail Keluarga: {{ $kepala?->nama ?? $keluarga->no_kk }}</h1>
            {{-- <p class="text-muted mb-0 fs-13">No. Kartu Keluarga: {{ $keluarga->no_kk }}</p> --}}
        </div>
        <div class="justify-content-center d-flex align-items-center gap-2">
            <a href="{{ route('admin.warga.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fe fe-arrow-left me-1" aria-hidden="true"></i> Kembali ke Data Warga
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="card-title mb-0">Data Keluarga dan Kepala Keluarga</h2>
                    @if ($keluarga->desil)
                        <span class="badge bg-info-transparent">Desil {{ $keluarga->desil }}</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0">
                                <tbody>
                                    <tr>
                                        <th class="text-muted fw-normal" style="width: 42%;">Nomor KK</th>
                                        <td class="fw-semibold">{{ $keluarga->no_kk }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">RT / RW</th>
                                        <td>
                                            @if ($keluarga->lokasi)
                                                RT {{ $keluarga->lokasi->rt }} / RW {{ $keluarga->lokasi->rw }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Dusun</th>
                                        <td>{{ $keluarga->lokasi?->dusun ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Alamat</th>
                                        <td>{{ $keluarga->alamat }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Desil</th>
                                        <td>{{ $keluarga->desil ? 'Desil ' . $keluarga->desil : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Tanggal Desil</th>
                                        <td>{{ $keluarga->tgl_desil?->format('d M Y') ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0">
                                <tbody>
                                    <tr>
                                        <th class="text-muted fw-normal" style="width: 42%;">NIK Kepala Keluarga</th>
                                        <td class="fw-semibold">{{ $kepala?->nik ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Nama Lengkap</th>
                                        <td class="fw-semibold">{{ $kepala?->nama ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Jenis Kelamin</th>
                                        <td>
                                            @if ($kepala?->jenis_kelamin === 'L')
                                                Laki-laki
                                            @elseif ($kepala?->jenis_kelamin === 'P')
                                                Perempuan
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Tanggal Lahir</th>
                                        <td>{{ $kepala?->tgl_lahir?->format('d M Y') ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Status Keluarga</th>
                                        <td>{{ $kepala?->status_keluarga ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-normal">Status Hidup</th>
                                        <td>
                                            @if (($kepala?->status_hidup ?? 'Hidup') === 'Hidup')
                                                <span class="badge bg-success-transparent">Hidup</span>
                                            @else
                                                <span class="badge bg-secondary-transparent">{{ $kepala?->status_hidup }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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
                    <div class="d-flex align-items-center gap-2">
                        <h2 class="card-title mb-0">Anggota Keluarga</h2>
                        <span class="badge bg-primary-transparent">{{ $keluarga->anggotaKeluarga->count() }} Anggota</span>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAnggota">
                        <i class="fe fe-plus me-1" aria-hidden="true"></i> Tambah Anggota
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-nowrap align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 55px;">No</th>
                                    <th>NIK</th>
                                    <th>Nama Lengkap</th>
                                    <th>Status Keluarga</th>
                                    <th class="text-center">Jenis Kelamin</th>
                                    <th>Tanggal Lahir</th>
                                    <th class="text-center">Status Hidup</th>
                                    <th class="text-center" style="width: 72px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($keluarga->anggotaKeluarga as $idx => $anggota)
                                    <tr>
                                        <td class="text-center">{{ $idx + 1 }}</td>
                                        <td>{{ $anggota->nik }}</td>
                                        <td class="fw-semibold">{{ $anggota->nama }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $anggota->status_keluarga }}</span></td>
                                        <td class="text-center">{{ $anggota->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                        <td>{{ $anggota->tgl_lahir->format('d M Y') }}</td>
                                        <td class="text-center">
                                            @if ($anggota->status_hidup === 'Hidup')
                                                <span class="badge bg-success-transparent">Hidup</span>
                                            @else
                                                <span class="badge bg-secondary-transparent">{{ $anggota->status_hidup }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button type="button"
                                                    class="btn btn-icon d-inline-flex"
                                                    data-bs-toggle="dropdown"
                                                    data-bs-popper-config='{"strategy":"fixed"}'
                                                    aria-expanded="false"
                                                    aria-label="Aksi {{ $anggota->nama }}">
                                                    <i class="fe fe-more-vertical" aria-hidden="true"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item d-flex align-items-center gap-2 btn-edit-anggota"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditAnggota"
                                                            data-update-url="{{ route('admin.warga.anggota.update', [$keluarga, $anggota]) }}"
                                                            data-nik="{{ $anggota->nik }}"
                                                            data-nama="{{ $anggota->nama }}"
                                                            data-jenis-kelamin="{{ $anggota->jenis_kelamin }}"
                                                            data-tgl-lahir="{{ $anggota->tgl_lahir->format('Y-m-d') }}"
                                                            data-status-keluarga="{{ $anggota->status_keluarga }}"
                                                            data-status-hidup="{{ $anggota->status_hidup }}">
                                                            <i class="fe fe-edit-2" aria-hidden="true"></i>
                                                            <span>Edit</span>
                                                        </button>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item d-flex align-items-center gap-2 text-danger btn-hapus-anggota"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalHapusAnggota"
                                                            data-delete-url="{{ route('admin.warga.anggota.destroy', [$keluarga, $anggota]) }}"
                                                            data-nama="{{ $anggota->nama }}"
                                                            data-nik="{{ $anggota->nik }}">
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
                                        <td colspan="8" class="text-center py-4 text-muted">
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

    <div class="modal fade" id="modalTambahAnggota" tabindex="-1" aria-labelledby="modalTambahAnggotaLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.warga.anggota.store', $keluarga) }}">
                    @csrf
                    <div class="modal-header">
                        <h3 class="modal-title fs-16" id="modalTambahAnggotaLabel">Tambah Anggota Keluarga</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="anggota-nik" class="form-label">NIK <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="anggota-nik" name="nik" maxlength="16" placeholder="16 digit NIK" required>
                            </div>
                            <div class="col-12">
                                <label for="anggota-nama" class="form-label">Nama Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="anggota-nama" name="nama" maxlength="100" required>
                            </div>
                            <div class="col-md-6">
                                <label for="anggota-jk" class="form-label">Jenis Kelamin <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="anggota-jk" name="jenis_kelamin" required>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="anggota-tgl-lahir" class="form-label">Tanggal Lahir <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="date" class="form-control" id="anggota-tgl-lahir" name="tgl_lahir" required>
                            </div>
                            <div class="col-md-6">
                                <label for="anggota-status-keluarga" class="form-label">Status Keluarga <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="anggota-status-keluarga" name="status_keluarga" required>
                                    <option value="Istri">Istri</option>
                                    <option value="Anak">Anak</option>
                                    <option value="Orang Tua">Orang Tua</option>
                                    <option value="Famili Lain">Famili Lain</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="anggota-status-hidup" class="form-label">Status Hidup <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="anggota-status-hidup" name="status_hidup" required>
                                    <option value="Hidup">Hidup</option>
                                    <option value="Meninggal">Meninggal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Anggota</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditAnggota" tabindex="-1" aria-labelledby="modalEditAnggotaLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditAnggota" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h3 class="modal-title fs-16" id="modalEditAnggotaLabel">Edit Anggota Keluarga</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="edit-anggota-nik" class="form-label">NIK <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="edit-anggota-nik" name="nik" maxlength="16" required>
                            </div>
                            <div class="col-12">
                                <label for="edit-anggota-nama" class="form-label">Nama Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control" id="edit-anggota-nama" name="nama" maxlength="100" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-anggota-jk" class="form-label">Jenis Kelamin <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="edit-anggota-jk" name="jenis_kelamin" required>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-anggota-tgl-lahir" class="form-label">Tanggal Lahir <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="date" class="form-control" id="edit-anggota-tgl-lahir" name="tgl_lahir" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-anggota-status-keluarga" class="form-label">Status Keluarga <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="edit-anggota-status-keluarga" name="status_keluarga" required>
                                    <option value="Istri">Istri</option>
                                    <option value="Anak">Anak</option>
                                    <option value="Orang Tua">Orang Tua</option>
                                    <option value="Famili Lain">Famili Lain</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit-anggota-status-hidup" class="form-label">Status Hidup <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="edit-anggota-status-hidup" name="status_hidup" required>
                                    <option value="Hidup">Hidup</option>
                                    <option value="Meninggal">Meninggal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui Anggota</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapusAnggota" tabindex="-1" aria-labelledby="modalHapusAnggotaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formHapusAnggota" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h3 class="modal-title fs-16" id="modalHapusAnggotaLabel">Konfirmasi Hapus Anggota</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-1">Apakah Anda yakin ingin menghapus anggota keluarga berikut?</p>
                        <p class="fw-semibold mb-0" id="hapus-nama-anggota"></p>
                        <small class="text-muted" id="hapus-nik-anggota"></small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus Anggota</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var editForm = document.getElementById('formEditAnggota');
    document.querySelectorAll('.btn-edit-anggota').forEach(function (btn) {
        btn.addEventListener('click', function () {
            editForm.action = btn.dataset.updateUrl;
            document.getElementById('edit-anggota-nik').value = btn.dataset.nik || '';
            document.getElementById('edit-anggota-nama').value = btn.dataset.nama || '';
            document.getElementById('edit-anggota-jk').value = btn.dataset.jenisKelamin || 'L';
            document.getElementById('edit-anggota-tgl-lahir').value = btn.dataset.tglLahir || '';
            document.getElementById('edit-anggota-status-keluarga').value = btn.dataset.statusKeluarga || 'Anak';
            document.getElementById('edit-anggota-status-hidup').value = btn.dataset.statusHidup || 'Hidup';
        });
    });

    var deleteForm = document.getElementById('formHapusAnggota');
    document.querySelectorAll('.btn-hapus-anggota').forEach(function (btn) {
        btn.addEventListener('click', function () {
            deleteForm.action = btn.dataset.deleteUrl;
            document.getElementById('hapus-nama-anggota').textContent = btn.dataset.nama || '';
            document.getElementById('hapus-nik-anggota').textContent = 'NIK: ' + (btn.dataset.nik || '');
        });
    });
});
</script>
@endpush
