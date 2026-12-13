<?php

namespace App\Models;

use App\Models\Concerns\HasHashedRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Keluarga extends Model
{
    use HasHashedRouteKey;

    protected $table = 'keluarga';

    protected $fillable = [
        'no_kk',
        'lokasi_id',
        'alamat',
        'desil',
        'tgl_desil',
    ];

    protected $casts = [
        'desil' => 'integer',
        'tgl_desil' => 'date',
    ];

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function warga(): HasMany
    {
        return $this->hasMany(Warga::class, 'keluarga_id');
    }

    public function kepalaKeluarga(): HasOne
    {
        return $this->hasOne(Warga::class, 'keluarga_id')
            ->where('status_keluarga', Warga::STATUS_KEPALA_KELUARGA);
    }

    public function anggotaKeluarga(): HasMany
    {
        return $this->hasMany(Warga::class, 'keluarga_id')
            ->where('status_keluarga', '!=', Warga::STATUS_KEPALA_KELUARGA)
            ->orderBy('nama', 'asc');
    }
}
