<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApbdesAnggaran extends Model
{
    protected $table = 'apbdes_anggarans';

    protected $fillable = [
        'tahun',
        'kode_rekening',
        'bidang',
        'sumber_dana',
        'nama_kegiatan',
        'pagu_anggaran',
        'realisasi_anggaran',
        'status',
        'created_by_user_id',
        'keterangan',
    ];

    protected $casts = [
        'tahun'              => 'integer',
        'pagu_anggaran'      => 'decimal:2',
        'realisasi_anggaran' => 'decimal:2',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id', 'id_user');
    }

    public function spps(): HasMany
    {
        return $this->hasMany(KeuanganSpp::class, 'apbdes_anggaran_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(KeuanganTransaction::class, 'apbdes_anggaran_id');
    }

    public function getSisaAnggaranAttribute(): float
    {
        return max(0, (float) $this->pagu_anggaran - (float) $this->realisasi_anggaran);
    }

    public function getPersenRealisasiAttribute(): int
    {
        if ((float) $this->pagu_anggaran <= 0) {
            return 0;
        }
        return (int) min(100, round(((float) $this->realisasi_anggaran / (float) $this->pagu_anggaran) * 100));
    }
}
