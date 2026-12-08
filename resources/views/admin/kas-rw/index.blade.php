@extends('admin.layouts.app')

@section('title', 'Kas RW')

@section('content')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="left-content p-2">
            <h1 class="main-content-title mb-0 fs-20">Kas RW</h1>
            {{-- <p class="text-muted mb-0 fs-13">Dashboard ringkasan arus kas pemasukan dan pengeluaran RW 05.</p> --}}
        </div>
        <div class="justify-content-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fs-15"><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kas RW</li>
            </ol>
        </div>
    </div>
    <!-- /breadcrumb -->

    {{-- <div class="alert alert-info alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="fe fe-info me-2 fs-16" aria-hidden="true"></i>
        <div>
            <strong>Mode Tampilan Simulasi:</strong> Nominal saldo, grafik, dan daftar transaksi di bawah ini masih berupa data contoh statis sebelum integrasi backend.
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
    </div> --}}

    <!-- Kartu Ringkasan Arus Kas -->
    <div class="row">
        <div class="col-xl-4 col-md-6">
            <div class="card sales-card">
                <div class="row">
                    <div class="col-8">
                        <div class="ps-4 pt-4 pe-3 pb-4">
                            <span class="mb-2 fs-12 fw-semibold d-block text-muted">SALDO KAS SAAT INI</span>
                            <h2 class="fs-22 fw-semibold mb-1">Rp {{ number_format($ringkasan['saldo'], 0, ',', '.') }}</h2>
                            {{-- <p class="mb-0 fs-12 text-muted">Periode: {{ $ringkasan['periode'] }}</p> --}}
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
                            <span class="mb-2 fs-12 fw-semibold d-block text-muted">PEMASUKAN BULAN INI</span>
                            <h2 class="fs-22 fw-semibold mb-1 text-success">Rp {{ number_format($ringkasan['pemasukan'], 0, ',', '.') }}</h2>
                            {{-- <p class="mb-0 fs-12 text-muted">Iuran warga dan donasi</p> --}}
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
                            <span class="mb-2 fs-12 fw-semibold d-block text-muted">PENGELUARAN BULAN INI</span>
                            <h2 class="fs-22 fw-semibold mb-1 text-danger">Rp {{ number_format($ringkasan['pengeluaran'], 0, ',', '.') }}</h2>
                            {{-- <p class="mb-0 fs-12 text-muted">Operasional dan pemeliharaan</p> --}}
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

    <!-- Grafik Arus Kas Bulanan -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="card-title mb-0">Grafik Arus Kas Bulanan</h2>
                        {{-- <small class="text-muted">Perbandingan pemasukan dan pengeluaran 6 bulan terakhir (dalam ribuan Rupiah)</small> --}}
                    </div>
                </div>
                <div class="card-body">
                    <div id="chart-arus-kas-rw"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi Kas -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="card-title mb-0">Riwayat Transaksi Kas RW</h2>
                        {{-- <small class="text-muted">Menampilkan <span id="kas-visible-count">{{ count($transaksi) }}</span> dari {{ count($transaksi) }} transaksi</small> --}}
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="filter-cari-kas" class="form-label visually-hidden">Cari Transaksi</label>
                            <input type="search" id="filter-cari-kas" class="form-control" placeholder="Cari keterangan atau kategori transaksi...">
                        </div>
                        <div class="col-md-4">
                            <label for="filter-jenis-kas" class="form-label visually-hidden">Filter Jenis Transaksi</label>
                            <select id="filter-jenis-kas" class="form-select">
                                <option value="">Semua Jenis</option>
                                <option value="Pemasukan">Pemasukan</option>
                                <option value="Pengeluaran">Pengeluaran</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="button" id="btn-reset-filter-kas" class="btn btn-outline-secondary">Reset Filter</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-nowrap align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th>Kategori</th>
                                    <th class="text-center">Jenis</th>
                                    <th class="text-end">Nominal</th>
                                    <th class="text-end">Saldo Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi as $item)
                                    <tr class="kas-row"
                                        data-search="{{ strtolower($item['keterangan'] . ' ' . $item['kategori'] . ' ' . $item['tanggal']) }}"
                                        data-jenis="{{ $item['jenis'] }}">
                                        <td>{{ $item['tanggal'] }}</td>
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
                                @endforeach
                                <tr id="kas-empty-state" class="d-none">
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="fe fe-inbox fs-24 d-block mb-2" aria-hidden="true"></i>
                                        Tidak ada transaksi kas yang sesuai dengan filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Grafik Arus Kas Bulanan (ApexCharts bawaan Nowa Admin)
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
                                return 'Rp ' + val.toLocaleString('id-ID') + ' rb';
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return 'Rp ' + (val * 1000).toLocaleString('id-ID');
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

            // Filter tabel transaksi kas
            var searchInput = document.getElementById('filter-cari-kas');
            var jenisSelect = document.getElementById('filter-jenis-kas');
            var resetBtn = document.getElementById('btn-reset-filter-kas');
            var rows = document.querySelectorAll('.kas-row');
            var emptyRow = document.getElementById('kas-empty-state');
            var visibleCount = document.getElementById('kas-visible-count');

            function applyKasFilter() {
                var keyword = (searchInput.value || '').trim().toLowerCase();
                var jenis = jenisSelect.value;
                var count = 0;

                rows.forEach(function (row) {
                    var matchSearch = !keyword || row.dataset.search.indexOf(keyword) !== -1;
                    var matchJenis = !jenis || row.dataset.jenis === jenis;
                    var visible = matchSearch && matchJenis;
                    row.classList.toggle('d-none', !visible);
                    if (visible) count++;
                });

                visibleCount.textContent = count;
                emptyRow.classList.toggle('d-none', count > 0);
            }

            searchInput.addEventListener('input', applyKasFilter);
            jenisSelect.addEventListener('change', applyKasFilter);
            resetBtn.addEventListener('click', function () {
                searchInput.value = '';
                jenisSelect.value = '';
                applyKasFilter();
            });
        });
    </script>
@endpush
