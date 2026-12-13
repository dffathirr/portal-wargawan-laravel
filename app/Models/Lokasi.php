<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    protected $table = 'lokasi';

    protected $fillable = [
        'rt',
        'rw',
        'dusun',
    ];

    public function keluarga(): HasMany
    {
        return $this->hasMany(Keluarga::class, 'lokasi_id');
    }

    public function kasWarga(): HasMany
    {
        return $this->hasMany(KasWarga::class, 'lokasi_id');
    }

    public function getLabelAttribute(): string
    {
        return "RT {$this->rt} / RW {$this->rw} - {$this->dusun}";
    }
}
