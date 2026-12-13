@extends('admin.layouts.app')

@section('title', 'Dashboard Keuangan')

@section('content')
    <div class="breadcrumb-header justify-content-between">
        {{-- <div class="left-content p-2">
            <h1 class="main-content-title mb-0 fs-20">Dashboard Keuangan</h1>
        </div> --}}
        <div class="justify-content-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fs-15"><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard Keuangan</li>
            </ol>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <p class="text-muted fs-13 mb-0">{{ $activeFilters['summary'] }}</p>
    
            <div class="d-flex align-items-center gap-2">
                @if ($activeFilters['count'] > 0)
                    <a href="{{ route('admin.keuangan.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
                <button type="button"
                    class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#filterKeuanganOffcanvas"
                    aria-controls="filterKeuanganOffcanvas"
                    aria-label="Buka filter dashboard keuangan">
                    <i class="fe fe-filter" aria-hidden="true"></i>
                    <span>Filter</span>
                    @if ($activeFilters['count'] > 0)
                        <span class="badge bg-primary rounded-pill ms-1">{{ $activeFilters['count'] }}</span>
                    @endif
                </button>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-xl-4 col-md-6">
            <div class="card sales-card">
                <div class="row">
                    <div class="col-8">
                        <div class="ps-4 pt-4 pe-3 pb-4">
                            <span class="mb-2 fs-12 fw-semibold d-block text-muted">{{ $ringkasan['saldo_label'] }}</span>
                            <h2 class="fs-22 fw-semibold mb-0">Rp {{ number_format($ringkasan['saldo'], 0, ',', '.') }}</h2>
                        </div>
                    </div>
                    <div class="col-4 d-flex align-items-center justify-content-center">
                        <div class="circle-icon bg-primary-transparent text-center align-self-center overflow-hidden">
                            <i class="fe fe-briefcase fs-18 text-primary" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card sales-card">
                <div class="row">
                    <div class="col-8">
                        <div class="ps-4 pt-4 pe-3 pb-4">
                            <span class="mb-2 fs-12 fw-semibold d-block text-muted">{{ $ringkasan['pemasukan_label'] }}</span>
                            <h2 class="fs-22 fw-semibold mb-0 text-success">Rp {{ number_format($ringkasan['pemasukan'], 0, ',', '.') }}</h2>
                        </div>
                    </div>
                    <div class="col-4 d-flex align-items-center justify-content-center">
                        <div class="circle-icon bg-success-transparent text-center align-self-center overflow-hidden">
                            <i class="fe fe-arrow-down-left fs-18 text-success" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-12">
            <div class="card sales-card">
                <div class="row">
                    <div class="col-8">
                        <div class="ps-4 pt-4 pe-3 pb-4">
                            <span class="mb-2 fs-12 fw-semibold d-block text-muted">{{ $ringkasan['pengeluaran_label'] }}</span>
                            <h2 class="fs-22 fw-semibold mb-0 text-danger">Rp {{ number_format($ringkasan['pengeluaran'], 0, ',', '.') }}</h2>
                        </div>
                    </div>
                    <div class="col-4 d-flex align-items-center justify-content-center">
                        <div class="circle-icon bg-danger-transparent text-center align-self-center overflow-hidden">
                            <i class="fe fe-arrow-up-right fs-18 text-danger" aria-hidden="true"></i>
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
                        <h2 class="card-title mb-0">Grafik Arus Kas Bulanan</h2>
                        <small class="text-muted">{{ $grafik['subtitle'] }}</small>
                    </div>
                    {{-- <a href="{{ route('admin.kas-rw.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fe fe-list me-1" aria-hidden="true"></i> Kelola Kas RW
                    </a> --}}
                </div>
                <div class="card-body">
                    <div id="chart-arus-kas-rw"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="card-title mb-0">Riwayat Transaksi Terbaru</h2>
                        {{-- <small class="text-muted">
                            Menampilkan {{ $transaksi->firstItem() ?? 0 }} - {{ $transaksi->lastItem() ?? 0 }} dari {{ $transaksi->total() }} transaksi
                        </small> --}}
                    </div>
                    {{-- <a href="{{ route('admin.kas-rw.index') }}" class="btn btn-primary btn-sm">
                        <i class="fe fe-plus me-1" aria-hidden="true"></i> Input / Kelola Kas RW
                    </a> --}}
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-nowrap align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Keterangan</th>
                                    <th>Kategori</th>
                                    <th class="text-center">Jenis</th>
                                    <th class="text-end">Nominal</th>
                                    <th class="text-end">Saldo Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transaksi as $item)
                                    <tr>
                                        <td>{{ $item['tanggal'] }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $item['lokasi'] }}</span></td>
                                        <td class="fw-medium">{{ $item['keterangan'] }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $item['kategori'] }}</span></td>
                                        <td class="text-center">
                                            @if ($item['jenis'] === 'Pemasukan')
                                                <span class="badge bg-success-transparent">Pemasukan</span>
                                            @else
                                                <span class="badge bg-danger-transparent">Pengeluaran</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-semibold {{ $item['jenis'] === 'Pemasukan' ? 'text-success' : 'text-danger' }}">
                                            {{ $item['jenis'] === 'Pemasukan' ? '+' : '-' }} Rp {{ number_format($item['nominal'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-end">Rp {{ number_format($item['saldo_akhir'], 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="fe fe-inbox fs-28 d-block mb-2" aria-hidden="true"></i>
                                            @if ($activeFilters['count'] > 0)
                                                <p class="mb-2">Tidak ada transaksi kas yang sesuai dengan filter yang dipilih.</p>
                                                <a href="{{ route('admin.keuangan.index') }}" class="btn btn-sm btn-outline-secondary">
                                                    Reset Filter
                                                </a>
                                            @else
                                                <p class="mb-2">Belum ada transaksi kas RW yang tercatat.</p>
                                                <a href="{{ route('admin.kas-rw.index') }}" class="btn btn-sm btn-primary">
                                                    Tambah Transaksi di Kas RW
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                        <p class="text-muted mb-0 fs-13">
                            Showing {{ $transaksi->firstItem() ?? 0 }} to {{ $transaksi->lastItem() ?? 0 }} of {{ $transaksi->total() }} entries
                        </p>
                        @if ($transaksi->hasPages())
                            <div class="mb-0">
                                {{ $transaksi->onEachSide(1)->links('pagination::bootstrap-4') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="filterKeuanganOffcanvas" aria-labelledby="filterKeuanganOffcanvasLabel">
        <div class="offcanvas-header border-bottom bg-light">
            <h3 class="offcanvas-title text-default fs-15 mb-0" id="filterKeuanganOffcanvasLabel">FILTER DASHBOARD KEUANGAN</h3>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup panel filter"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <form method="GET" action="{{ route('admin.keuangan.index') }}" class="d-flex flex-column flex-grow-1">
                <div class="mb-3">
                    <label for="filter-keuangan-tahun" class="form-label">Tahun</label>
                    <select id="filter-keuangan-tahun" name="tahun" class="form-select">
                        <option value="">Semua Tahun</option>
                        @foreach ($daftarTahun as $itemTahun)
                            <option value="{{ $itemTahun }}" @selected($activeFilters['tahun'] === $itemTahun)>
                                {{ $itemTahun }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="filter-keuangan-bulan" class="form-label">Bulan</label>
                    <select id="filter-keuangan-bulan" name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        @foreach ($daftarBulan as $angkaBulan => $namaBulan)
                            <option value="{{ $angkaBulan }}" @selected($activeFilters['bulan'] === $angkaBulan)>
                                {{ $namaBulan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="filter-keuangan-dusun" class="form-label">Dusun</label>
                    <select id="filter-keuangan-dusun" name="dusun" class="form-select">
                        <option value="">Semua Dusun</option>
                        @foreach ($daftarDusun as $itemDusun)
                            <option value="{{ $itemDusun }}" @selected($activeFilters['dusun'] === $itemDusun)>
                                {{ $itemDusun }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="filter-keuangan-lokasi" class="form-label">Lokasi (RT / RW / Dusun)</label>
                    <select id="filter-keuangan-lokasi" name="lokasi_id" class="form-select">
                        <option value="">Semua Lokasi</option>
                        @foreach ($daftarLokasi as $lokasi)
                            <option value="{{ $lokasi->id }}" data-dusun="{{ $lokasi->dusun }}" @selected($activeFilters['lokasi_id'] === $lokasi->id)>
                                {{ $lokasi->label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-auto pt-3 border-top d-flex gap-2">
                    <a href="{{ route('admin.keuangan.index') }}" class="btn btn-light flex-grow-1">Reset</a>
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fe fe-search me-1" aria-hidden="true"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var dusunSelect = document.getElementById('filter-keuangan-dusun');
            var lokasiSelect = document.getElementById('filter-keuangan-lokasi');

            function syncLokasiByDusun() {
                if (!dusunSelect || !lokasiSelect) return;

                var selectedDusun = dusunSelect.value;
                var currentOption = lokasiSelect.options[lokasiSelect.selectedIndex];

                Array.from(lokasiSelect.options).forEach(function (opt) {
                    if (!opt.value) return;
                    var matches = !selectedDusun || opt.dataset.dusun === selectedDusun;
                    opt.hidden = !matches;
                    opt.disabled = !matches;
                });

                if (currentOption && currentOption.value && selectedDusun && currentOption.dataset.dusun !== selectedDusun) {
                    lokasiSelect.value = '';
                }
            }

            if (dusunSelect && lokasiSelect) {
                syncLokasiByDusun();
                dusunSelect.addEventListener('change', syncLokasiByDusun);
            }

            var chartEl = document.querySelector('#chart-arus-kas-rw');
            if (chartEl && typeof ApexCharts !== 'undefined') {
                var options = {
                    chart: {
                        type: 'bar',
                        height: 300,
                        toolbar: { show: false }
                    },
                    series: [
                        {
                            name: 'Pemasukan',
                            data: @json($grafik['pemasukan'])
                        },
                        {
                            name: 'Pengeluaran',
                            data: @json($grafik['pengeluaran'])
                        }
                    ],
                    colors: ['#38cab3', '#f74f75'],
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '45%',
                            borderRadius: 4
                        }
                    },
                    dataLabels: { enabled: false },
                    stroke: {
                        show: true,
                        width: 2,
                        colors: ['transparent']
                    },
                    xaxis: {
                        categories: @json($grafik['bulan'])
                    },
                    yaxis: {
                        labels: {
                            formatter: function (val) {
                                if (val >= 1000000) {
                                    return 'Rp ' + (val / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt';
                                }
                                if (val >= 1000) {
                                    return 'Rp ' + Math.round(val / 1000).toLocaleString('id-ID') + ' rb';
                                }
                                return 'Rp ' + Math.round(val).toLocaleString('id-ID');
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return 'Rp ' + Math.round(val).toLocaleString('id-ID');
                            }
                        }
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'right'
                    }
                };
                var chart = new ApexCharts(chartEl, options);
                chart.render();
            }
        });
    </script>
@endpush
