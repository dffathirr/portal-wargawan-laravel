<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Lokasi;
use App\Models\Warga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WargaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Keluarga::with(['lokasi', 'kepalaKeluarga'])
            ->withCount('warga')
            ->orderBy(
                Warga::select('nama')
                    ->whereColumn('warga.keluarga_id', 'keluarga.id')
                    ->where('status_keluarga', Warga::STATUS_KEPALA_KELUARGA)
                    ->limit(1),
                'asc'
            );

        if ($request->filled('q')) {
            $keyword = trim($request->string('q')->toString());
            $query->where(function ($builder) use ($keyword) {
                $builder->where('no_kk', 'like', "%{$keyword}%")
                    ->orWhere('alamat', 'like', "%{$keyword}%")
                    ->orWhereHas('kepalaKeluarga', function ($wargaQuery) use ($keyword) {
                        $wargaQuery->where('nama', 'like', "%{$keyword}%")
                            ->orWhere('nik', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->integer('lokasi_id'));
        }

        if ($request->filled('desil')) {
            $query->where('desil', $request->integer('desil'));
        }

        if ($request->filled('status_hidup')) {
            $statusHidup = $request->string('status_hidup')->toString();
            $query->whereHas('kepalaKeluarga', function ($wargaQuery) use ($statusHidup) {
                $wargaQuery->where('status_hidup', $statusHidup);
            });
        }

        return view('admin.warga.index', [
            'daftarKeluarga' => $query->paginate(10)->withQueryString(),
            'daftarLokasi' => Lokasi::orderBy('rw')->orderBy('rt')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.warga.create', [
            'daftarLokasi' => Lokasi::orderBy('rw')->orderBy('rt')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_kk' => ['required', 'string', 'max:16', 'unique:keluarga,no_kk'],
            'lokasi_id' => ['required', 'integer', 'exists:lokasi,id'],
            'alamat' => ['required', 'string', 'max:255'],
            'desil' => ['nullable', 'integer', 'between:1,10'],
            'tgl_desil' => ['nullable', 'date'],
            'nik' => ['required', 'string', 'max:16', 'unique:warga,nik'],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tgl_lahir' => ['required', 'date'],
            'status_hidup' => ['required', 'string', 'max:50'],
            'anggota' => ['nullable', 'array'],
            'anggota.*.nik' => ['required', 'string', 'max:16', 'distinct', 'different:nik', 'unique:warga,nik'],
            'anggota.*.nama' => ['required', 'string', 'max:100'],
            'anggota.*.jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'anggota.*.tgl_lahir' => ['required', 'date'],
            'anggota.*.status_keluarga' => ['required', 'string', 'max:50', Rule::notIn([Warga::STATUS_KEPALA_KELUARGA])],
            'anggota.*.status_hidup' => ['required', 'string', 'max:50'],
        ]);

        DB::transaction(function () use ($validated) {
            $keluarga = Keluarga::create([
                'no_kk' => $validated['no_kk'],
                'lokasi_id' => $validated['lokasi_id'],
                'alamat' => $validated['alamat'],
                'desil' => $validated['desil'] ?? null,
                'tgl_desil' => $validated['tgl_desil'] ?? null,
            ]);

            $keluarga->warga()->create([
                'nik' => $validated['nik'],
                'nama' => $validated['nama'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tgl_lahir' => $validated['tgl_lahir'],
                'status_keluarga' => Warga::STATUS_KEPALA_KELUARGA,
                'status_hidup' => $validated['status_hidup'],
            ]);

            foreach ($validated['anggota'] ?? [] as $anggota) {
                $keluarga->warga()->create([
                    'nik' => $anggota['nik'],
                    'nama' => $anggota['nama'],
                    'jenis_kelamin' => $anggota['jenis_kelamin'],
                    'tgl_lahir' => $anggota['tgl_lahir'],
                    'status_keluarga' => $anggota['status_keluarga'],
                    'status_hidup' => $anggota['status_hidup'],
                ]);
            }
        });

        return redirect()
            ->route('admin.warga.index')
            ->with('success', 'Data keluarga beserta anggota berhasil ditambahkan.');
    }

    public function show(Keluarga $keluarga): View
    {
        $keluarga->load(['lokasi', 'kepalaKeluarga', 'anggotaKeluarga']);

        return view('admin.warga.show', [
            'keluarga' => $keluarga,
        ]);
    }

    public function update(Request $request, Keluarga $keluarga): RedirectResponse
    {
        $kepala = $keluarga->kepalaKeluarga;

        $validated = $request->validate([
            'no_kk' => ['required', 'string', 'max:16', Rule::unique('keluarga', 'no_kk')->ignore($keluarga->id)],
            'lokasi_id' => ['required', 'integer', 'exists:lokasi,id'],
            'alamat' => ['required', 'string', 'max:255'],
            'desil' => ['nullable', 'integer', 'between:1,10'],
            'tgl_desil' => ['nullable', 'date'],
            'nik' => ['required', 'string', 'max:16', Rule::unique('warga', 'nik')->ignore($kepala?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tgl_lahir' => ['required', 'date'],
            'status_hidup' => ['required', 'string', 'max:50'],
        ]);

        DB::transaction(function () use ($keluarga, $kepala, $validated) {
            $keluarga->update([
                'no_kk' => $validated['no_kk'],
                'lokasi_id' => $validated['lokasi_id'],
                'alamat' => $validated['alamat'],
                'desil' => $validated['desil'] ?? null,
                'tgl_desil' => $validated['tgl_desil'] ?? null,
            ]);

            $payloadKepala = [
                'nik' => $validated['nik'],
                'nama' => $validated['nama'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tgl_lahir' => $validated['tgl_lahir'],
                'status_keluarga' => Warga::STATUS_KEPALA_KELUARGA,
                'status_hidup' => $validated['status_hidup'],
            ];

            if ($kepala) {
                $kepala->update($payloadKepala);
            } else {
                $keluarga->warga()->create($payloadKepala);
            }
        });

        return redirect()
            ->route('admin.warga.index')
            ->with('success', 'Data kepala keluarga berhasil diperbarui.');
    }

    public function destroy(Keluarga $keluarga): RedirectResponse
    {
        $keluarga->delete();

        return redirect()
            ->route('admin.warga.index')
            ->with('success', 'Data keluarga beserta seluruh anggotanya berhasil dihapus.');
    }

    public function storeAnggota(Request $request, Keluarga $keluarga): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'max:16', 'unique:warga,nik'],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tgl_lahir' => ['required', 'date'],
            'status_keluarga' => ['required', 'string', 'max:50', Rule::notIn([Warga::STATUS_KEPALA_KELUARGA])],
            'status_hidup' => ['required', 'string', 'max:50'],
        ]);

        $keluarga->warga()->create($validated);

        return redirect()
            ->route('admin.warga.show', $keluarga)
            ->with('success', 'Anggota keluarga berhasil ditambahkan.');
    }

    public function updateAnggota(Request $request, Keluarga $keluarga, Warga $warga): RedirectResponse
    {
        abort_unless($warga->keluarga_id === $keluarga->id, 404);

        $validated = $request->validate([
            'nik' => ['required', 'string', 'max:16', Rule::unique('warga', 'nik')->ignore($warga->id)],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tgl_lahir' => ['required', 'date'],
            'status_keluarga' => ['required', 'string', 'max:50', Rule::notIn([Warga::STATUS_KEPALA_KELUARGA])],
            'status_hidup' => ['required', 'string', 'max:50'],
        ]);

        $warga->update($validated);

        return redirect()
            ->route('admin.warga.show', $keluarga)
            ->with('success', 'Data anggota keluarga berhasil diperbarui.');
    }

    public function destroyAnggota(Keluarga $keluarga, Warga $warga): RedirectResponse
    {
        abort_unless($warga->keluarga_id === $keluarga->id, 404);
        abort_if($warga->status_keluarga === Warga::STATUS_KEPALA_KELUARGA, 422, 'Kepala keluarga tidak dapat dihapus dari daftar anggota.');

        $warga->delete();

        return redirect()
            ->route('admin.warga.show', $keluarga)
            ->with('success', 'Anggota keluarga berhasil dihapus.');
    }
}
