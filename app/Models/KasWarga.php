<?php

namespace App\Models;

use App\Models\Concerns\HasHashedRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KasWarga extends Model
{
    use HasHashedRouteKey;

    public const JENIS_MASUK = 'masuk';

    public const JENIS_KELUAR = 'keluar';

    protected $table = 'kas_warga';

    protected $fillable = [
        'lokasi_id',
        'kategori',
        'jenis_transaksi',
        'nominal',
        'keterangan',
        'tgl_transaksi',
        'created_by',
    ];

    protected $casts = [
        'nominal' => 'float',
        'tgl_transaksi' => 'datetime',
    ];

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }
}
