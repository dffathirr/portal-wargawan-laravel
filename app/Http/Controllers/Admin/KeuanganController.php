<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KasWarga;
use App\Models\Lokasi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class KeuanganController extends Controller
{
    private const BULAN_SINGKAT = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    private const BULAN_LENGKAP = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function index(Request $request): View
    {
        $now = Carbon::now();

        $tahun = $request->filled('tahun') ? (int) $request->input('tahun') : null;
        if ($tahun !== null && ($tahun < 2000 || $tahun > 2100)) {
            $tahun = null;
        }

        $bulan = $request->filled('bulan') ? (int) $request->input('bulan') : null;
        if ($bulan !== null && ($bulan < 1 || $bulan > 12)) {
            $bulan = null;
        }

        $dusun = $request->filled('dusun') ? trim((string) $request->input('dusun')) : null;
        if ($dusun === '') {
            $dusun = null;
        }

        $lokasiId = $request->filled('lokasi_id') ? (int) $request->input('lokasi_id') : null;
        if ($lokasiId !== null && $lokasiId <= 0) {
            $lokasiId = null;
        }

        if ($dusun !== null && $lokasiId !== null) {
            $matchesDusun = Lokasi::where('id', $lokasiId)->where('dusun', $dusun)->exists();
            if (! $matchesDusun) {
                $lokasiId = null;
            }
        }

        $daftarTahun = KasWarga::query()
            ->selectRaw('DISTINCT YEAR(tgl_transaksi) AS tahun')
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->map(fn ($value) => (int) $value)
            ->values();

        if ($daftarTahun->isEmpty()) {
            $daftarTahun = collect([$now->year]);
        }

        $daftarDusun = Lokasi::query()
            ->select('dusun')
            ->distinct()
            ->orderBy('dusun')
            ->pluck('dusun');

        $daftarLokasi = Lokasi::orderBy('rw')->orderBy('rt')->get();

        $selectedLokasi = $lokasiId !== null
            ? $daftarLokasi->firstWhere('id', $lokasiId)
            : null;

        // 1. Kartu ringkasan mengikuti filter aktif
        $saldoQuery = KasWarga::query();
        $this->applyLocationFilter($saldoQuery, $lokasiId, $dusun);
        $this->applyDateFilter($saldoQuery, $tahun, $bulan);

        $saldoTotals = $saldoQuery
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN jenis_transaksi = ? THEN nominal ELSE 0 END), 0) AS total_masuk, ' .
                'COALESCE(SUM(CASE WHEN jenis_transaksi = ? THEN nominal ELSE 0 END), 0) AS total_keluar',
                [KasWarga::JENIS_MASUK, KasWarga::JENIS_KELUAR]
            )
            ->first();

        $saldo = (float) ($saldoTotals?->total_masuk ?? 0) - (float) ($saldoTotals?->total_keluar ?? 0);

        $hasDateFilter = $tahun !== null || $bulan !== null;
        if ($hasDateFilter) {
            $pemasukan = (float) ($saldoTotals?->total_masuk ?? 0);
            $pengeluaran = (float) ($saldoTotals?->total_keluar ?? 0);
        } else {
            $bulanIniQuery = KasWarga::query()
                ->whereBetween('tgl_transaksi', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()]);
            $this->applyLocationFilter($bulanIniQuery, $lokasiId, $dusun);

            $bulanTotals = $bulanIniQuery
                ->selectRaw(
                    'COALESCE(SUM(CASE WHEN jenis_transaksi = ? THEN nominal ELSE 0 END), 0) AS pemasukan, ' .
                    'COALESCE(SUM(CASE WHEN jenis_transaksi = ? THEN nominal ELSE 0 END), 0) AS pengeluaran',
                    [KasWarga::JENIS_MASUK, KasWarga::JENIS_KELUAR]
                )
                ->first();

            $pemasukan = (float) ($bulanTotals?->pemasukan ?? 0);
            $pengeluaran = (float) ($bulanTotals?->pengeluaran ?? 0);
        }

        $periodLabel = $this->formatPeriodLabel($tahun, $bulan, $now);
        $locationLabel = $this->formatLocationLabel($selectedLokasi, $dusun);

        // 2. Grafik arus kas mengikuti filter aktif
        $grafik = $this->buildChartData($lokasiId, $dusun, $tahun, $bulan, $now);

        // 3. Riwayat transaksi terpaginasi (10 per halaman) dengan saldo berjalan terfilter
        $transaksiQuery = KasWarga::with('lokasi')
            ->orderBy('tgl_transaksi')
            ->orderBy('id');
        $this->applyLocationFilter($transaksiQuery, $lokasiId, $dusun);
        $this->applyDateFilter($transaksiQuery, $tahun, $bulan);

        $semuaTransaksi = $transaksiQuery->get();
        $runningSaldo = 0.0;
        $riwayat = [];

        foreach ($semuaTransaksi as $item) {
            $isMasuk = $item->jenis_transaksi === KasWarga::JENIS_MASUK;
            $runningSaldo += $isMasuk ? $item->nominal : -$item->nominal;

            $riwayat[] = [
                'tanggal' => $item->tgl_transaksi->format('d M Y'),
                'lokasi' => $item->lokasi
                    ? "RT {$item->lokasi->rt}/RW {$item->lokasi->rw} ({$item->lokasi->dusun})"
                    : '-',
                'keterangan' => $item->keterangan ?: '-',
                'kategori' => $item->kategori,
                'jenis' => $isMasuk ? 'Pemasukan' : 'Pengeluaran',
                'nominal' => $item->nominal,
                'saldo_akhir' => $runningSaldo,
            ];
        }

        $riwayatTerbaru = array_reverse($riwayat);
        $perPage = 10;
        $currentPage = max(1, (int) $request->integer('page', 1));
        $pagedItems = array_slice($riwayatTerbaru, ($currentPage - 1) * $perPage, $perPage);

        $transaksiPaginator = new LengthAwarePaginator(
            $pagedItems,
            count($riwayatTerbaru),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $summaryParts = array_values(array_filter([
            $bulan !== null ? self::BULAN_LENGKAP[$bulan] : null,
            $tahun !== null ? (string) $tahun : null,
            $selectedLokasi ? $selectedLokasi->label : $dusun,
        ]));

        $activeFilterCount = collect([$tahun, $bulan, $dusun, $lokasiId])
            ->filter(fn ($value) => $value !== null)
            ->count();

        return view('admin.keuangan.index', [
            'ringkasan' => [
                'saldo' => $saldo,
                'saldo_label' => $hasDateFilter ? 'SALDO KAS ' . strtoupper($periodLabel) : 'SALDO KAS SAAT INI',
                'pemasukan' => $pemasukan,
                'pemasukan_label' => 'PEMASUKAN ' . strtoupper($periodLabel),
                'pengeluaran' => $pengeluaran,
                'pengeluaran_label' => 'PENGELUARAN ' . strtoupper($periodLabel),
            ],
            'grafik' => $grafik,
            'transaksi' => $transaksiPaginator,
            'daftarTahun' => $daftarTahun,
            'daftarBulan' => self::BULAN_LENGKAP,
            'daftarDusun' => $daftarDusun,
            'daftarLokasi' => $daftarLokasi,
            'activeFilters' => [
                'tahun' => $tahun,
                'bulan' => $bulan,
                'dusun' => $dusun,
                'lokasi_id' => $lokasiId,
                'count' => $activeFilterCount,
                'summary' => $activeFilterCount > 0
                    ? 'Filter aktif: ' . implode(', ', $summaryParts)
                    : '',
            ],
        ]);
    }

    private function applyLocationFilter(Builder $query, ?int $lokasiId, ?string $dusun): void
    {
        if ($lokasiId !== null) {
            $query->where('lokasi_id', $lokasiId);

            return;
        }

        if ($dusun !== null) {
            $query->whereHas('lokasi', function (Builder $lokasiQuery) use ($dusun) {
                $lokasiQuery->where('dusun', $dusun);
            });
        }
    }

    private function applyDateFilter(Builder $query, ?int $tahun, ?int $bulan): void
    {
        if ($tahun !== null) {
            $query->whereYear('tgl_transaksi', $tahun);
        }

        if ($bulan !== null) {
            $query->whereMonth('tgl_transaksi', $bulan);
        }
    }

    private function buildChartData(?int $lokasiId, ?string $dusun, ?int $tahun, ?int $bulan, Carbon $now): array
    {
        if ($bulan !== null) {
            $chartQuery = KasWarga::query();
            $this->applyLocationFilter($chartQuery, $lokasiId, $dusun);
            $this->applyDateFilter($chartQuery, $tahun, $bulan);

            $weeklyRows = $chartQuery
                ->selectRaw(
                    'CASE ' .
                    'WHEN DAY(tgl_transaksi) <= 7 THEN 1 ' .
                    'WHEN DAY(tgl_transaksi) <= 14 THEN 2 ' .
                    'WHEN DAY(tgl_transaksi) <= 21 THEN 3 ' .
                    'ELSE 4 END AS minggu, ' .
                    'jenis_transaksi, COALESCE(SUM(nominal), 0) AS total'
                )
                ->groupBy('minggu', 'jenis_transaksi')
                ->get();

            $weeklyMap = [];
            foreach ($weeklyRows as $row) {
                $weeklyMap[(int) $row->minggu][$row->jenis_transaksi] = (float) $row->total;
            }

            $labels = [];
            $pemasukan = [];
            $pengeluaran = [];
            for ($w = 1; $w <= 4; $w++) {
                $labels[] = "Minggu {$w}";
                $pemasukan[] = (float) ($weeklyMap[$w][KasWarga::JENIS_MASUK] ?? 0);
                $pengeluaran[] = (float) ($weeklyMap[$w][KasWarga::JENIS_KELUAR] ?? 0);
            }

            $bulanLabel = self::BULAN_LENGKAP[$bulan];
            $subtitle = $tahun !== null
                ? "Perbandingan pemasukan dan pengeluaran per minggu ({$bulanLabel} {$tahun})"
                : "Perbandingan pemasukan dan pengeluaran per minggu (Bulan {$bulanLabel})";

            return [
                'bulan' => $labels,
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'subtitle' => $subtitle,
            ];
        }

        if ($tahun !== null) {
            $chartQuery = KasWarga::query()->whereYear('tgl_transaksi', $tahun);
            $this->applyLocationFilter($chartQuery, $lokasiId, $dusun);

            $yearlyRows = $chartQuery
                ->selectRaw('MONTH(tgl_transaksi) AS bulan_num, jenis_transaksi, COALESCE(SUM(nominal), 0) AS total')
                ->groupBy('bulan_num', 'jenis_transaksi')
                ->get();

            $yearlyMap = [];
            foreach ($yearlyRows as $row) {
                $yearlyMap[(int) $row->bulan_num][$row->jenis_transaksi] = (float) $row->total;
            }

            $labels = [];
            $pemasukan = [];
            $pengeluaran = [];
            for ($m = 1; $m <= 12; $m++) {
                $labels[] = self::BULAN_SINGKAT[$m];
                $pemasukan[] = (float) ($yearlyMap[$m][KasWarga::JENIS_MASUK] ?? 0);
                $pengeluaran[] = (float) ($yearlyMap[$m][KasWarga::JENIS_KELUAR] ?? 0);
            }

            return [
                'bulan' => $labels,
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'subtitle' => "Perbandingan pemasukan dan pengeluaran Tahun {$tahun}",
            ];
        }

        $startSixMonths = $now->copy()->startOfMonth()->subMonths(5);
        $endSixMonths = $now->copy()->endOfMonth();

        $chartQuery = KasWarga::query()
            ->whereBetween('tgl_transaksi', [$startSixMonths, $endSixMonths]);
        $this->applyLocationFilter($chartQuery, $lokasiId, $dusun);

        $monthlyRows = $chartQuery
            ->selectRaw("DATE_FORMAT(tgl_transaksi, '%Y-%m') AS ym, jenis_transaksi, COALESCE(SUM(nominal), 0) AS total")
            ->groupBy('ym', 'jenis_transaksi')
            ->get();

        $monthlyMap = [];
        foreach ($monthlyRows as $row) {
            $monthlyMap[$row->ym][$row->jenis_transaksi] = (float) $row->total;
        }

        $labels = [];
        $pemasukan = [];
        $pengeluaran = [];
        for ($i = 0; $i < 6; $i++) {
            $cursor = $startSixMonths->copy()->addMonths($i);
            $ym = $cursor->format('Y-m');

            $labels[] = self::BULAN_SINGKAT[$cursor->month];
            $pemasukan[] = (float) ($monthlyMap[$ym][KasWarga::JENIS_MASUK] ?? 0);
            $pengeluaran[] = (float) ($monthlyMap[$ym][KasWarga::JENIS_KELUAR] ?? 0);
        }

        return [
            'bulan' => $labels,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'subtitle' => '',
        ];
    }

    private function formatPeriodLabel(?int $tahun, ?int $bulan, Carbon $now): string
    {
        if ($tahun !== null && $bulan !== null) {
            return self::BULAN_LENGKAP[$bulan] . ' ' . $tahun;
        }

        if ($tahun !== null) {
            return 'Tahun ' . $tahun;
        }

        if ($bulan !== null) {
            return self::BULAN_LENGKAP[$bulan];
        }

        return self::BULAN_LENGKAP[$now->month] . ' ' . $now->year;
    }

    private function formatLocationLabel(?Lokasi $lokasi, ?string $dusun): ?string
    {
        if ($lokasi !== null) {
            return $lokasi->label;
        }

        if ($dusun !== null) {
            return $dusun;
        }

        return null;
    }
}
