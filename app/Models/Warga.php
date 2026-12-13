<?php

namespace App\Models;

use App\Models\Concerns\HasHashedRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Warga extends Model
{
    use HasHashedRouteKey;

    public const STATUS_KEPALA_KELUARGA = 'Kepala Keluarga';

    protected $table = 'warga';

    protected $fillable = [
        'keluarga_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tgl_lahir',
        'status_keluarga',
        'status_hidup',
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
    ];

    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class, 'keluarga_id');
    }
}
