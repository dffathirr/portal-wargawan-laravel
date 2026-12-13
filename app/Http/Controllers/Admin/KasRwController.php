<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KasWarga;
use App\Models\Lokasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KasRwController extends Controller
{
    public function index(Request $request): View
    {
        $query = KasWarga::with('lokasi')
            ->orderByDesc('tgl_transaksi')
            ->orderByDesc('id');

        if ($request->filled('q')) {
            $keyword = trim($request->string('q')->toString());
            $query->where(function ($builder) use ($keyword) {
                $builder->where('keterangan', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhereHas('lokasi', function ($lokasiQuery) use ($keyword) {
                        $lokasiQuery->where('rt', 'like', "%{$keyword}%")
                            ->orWhere('rw', 'like', "%{$keyword}%")
                            ->orWhere('dusun', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->integer('lokasi_id'));
        }

        if ($request->filled('jenis_transaksi')) {
            $query->where('jenis_transaksi', $request->string('jenis_transaksi')->toString());
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->string('kategori')->toString());
        }

        if ($request->filled('tgl_dari')) {
            $query->whereDate('tgl_transaksi', '>=', $request->string('tgl_dari')->toString());
        }

        if ($request->filled('tgl_sampai')) {
            $query->whereDate('tgl_transaksi', '<=', $request->string('tgl_sampai')->toString());
        }

        $daftarKategori = KasWarga::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('admin.kas-rw.index', [
            'daftarKas' => $query->paginate(10)->withQueryString(),
            'daftarLokasi' => Lokasi::orderBy('rw')->orderBy('rt')->get(),
            'daftarKategori' => $daftarKategori,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateKas($request);
        $validated['created_by'] = auth()->id();

        KasWarga::create($validated);

        return redirect()
            ->route('admin.kas-rw.index')
            ->with('success', 'Transaksi kas RW berhasil ditambahkan.');
    }

    public function update(Request $request, KasWarga $kasWarga): RedirectResponse
    {
        $validated = $this->validateKas($request);

        $kasWarga->update($validated);

        return redirect()
            ->route('admin.kas-rw.index')
            ->with('success', 'Transaksi kas RW berhasil diperbarui.');
    }

    public function destroy(KasWarga $kasWarga): RedirectResponse
    {
        $kasWarga->delete();

        return redirect()
            ->route('admin.kas-rw.index')
            ->with('success', 'Transaksi kas RW berhasil dihapus.');
    }

    private function validateKas(Request $request): array
    {
        return $request->validate([
            'lokasi_id' => ['required', 'integer', 'exists:lokasi,id'],
            'kategori' => ['required', 'string', 'max:50'],
            'jenis_transaksi' => ['required', Rule::in([KasWarga::JENIS_MASUK, KasWarga::JENIS_KELUAR])],
            'nominal' => ['required', 'numeric', 'min:1', 'max:9999999999.99'],
            'tgl_transaksi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
