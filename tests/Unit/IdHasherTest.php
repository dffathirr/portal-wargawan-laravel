<?php

namespace Tests\Unit;

use App\Models\KasWarga;
use App\Models\Keluarga;
use App\Models\Warga;
use App\Support\IdHasher;
use InvalidArgumentException;
use Tests\TestCase;

class IdHasherTest extends TestCase
{
    public function test_encode_and_decode_round_trip(): void
    {
        foreach ([1, 24, 512, 999999] as $id) {
            $hash = IdHasher::encode($id, 'keluarga');

            $this->assertMatchesRegularExpression('/^[0-9a-z]{11}$/', $hash);
            $this->assertSame($hash, IdHasher::encode($id, 'keluarga'));
            $this->assertSame($id, IdHasher::decode($hash, 'keluarga'));
        }
    }

    public function test_different_scopes_produce_different_hashes_and_reject_cross_scope(): void
    {
        $keluargaHash = IdHasher::encode(24, 'keluarga');
        $wargaHash = IdHasher::encode(24, 'warga');

        $this->assertNotSame($keluargaHash, $wargaHash);
        $this->assertNull(IdHasher::decode($keluargaHash, 'warga'));
        $this->assertNull(IdHasher::decode($wargaHash, 'keluarga'));
    }

    public function test_decode_rejects_raw_numeric_and_tampered_hashes(): void
    {
        $valid = IdHasher::encode(24, 'keluarga');
        $tampered = substr($valid, 0, -1) . ($valid[10] === 'a' ? 'b' : 'a');

        $this->assertNull(IdHasher::decode('24', 'keluarga'));
        $this->assertNull(IdHasher::decode($tampered, 'keluarga'));
        $this->assertNull(IdHasher::decode(strtoupper($valid), 'keluarga'));
        $this->assertNull(IdHasher::decode('short', 'keluarga'));
        $this->assertNull(IdHasher::decode('zzzzzzzzzzz', 'keluarga'));
    }

    public function test_encode_rejects_invalid_ids(): void
    {
        $this->expectException(InvalidArgumentException::class);
        IdHasher::encode(0, 'keluarga');
    }

    public function test_route_generation_uses_hashed_keys_for_keluarga_and_warga(): void
    {
        $keluarga = (new Keluarga())->forceFill(['id' => 24]);
        $anggota = (new Warga())->forceFill(['id' => 105]);

        $showUrl = route('admin.warga.show', $keluarga);
        $updateAnggotaUrl = route('admin.warga.anggota.update', [$keluarga, $anggota]);

        $keluargaHash = IdHasher::encode(24, 'keluarga');
        $wargaHash = IdHasher::encode(105, 'warga');

        $this->assertStringEndsWith('/admin/warga/' . $keluargaHash, $showUrl);
        $this->assertStringNotContainsString('/24', $showUrl);
        $this->assertStringEndsWith('/admin/warga/' . $keluargaHash . '/anggota/' . $wargaHash, $updateAnggotaUrl);
        $this->assertStringNotContainsString('/105', $updateAnggotaUrl);
    }

    public function test_route_generation_uses_hashed_keys_for_kas_warga(): void
    {
        $kasWarga = (new KasWarga())->forceFill(['id' => 17]);
        $kasHash = IdHasher::encode(17, 'kas_warga');

        $updateUrl = route('admin.kas-rw.update', $kasWarga);
        $destroyUrl = route('admin.kas-rw.destroy', $kasWarga);

        $this->assertStringEndsWith('/admin/kas-rw/' . $kasHash, $updateUrl);
        $this->assertStringEndsWith('/admin/kas-rw/' . $kasHash, $destroyUrl);
        $this->assertStringNotContainsString('/17', $updateUrl);
        $this->assertNull(IdHasher::decode('17', 'kas_warga'));
    }
}
