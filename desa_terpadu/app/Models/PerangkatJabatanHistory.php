<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerangkatJabatanHistory extends Model
{
    protected $table = 'perangkat_jabatan_histories';

    protected $fillable = [
        'id_perangkat',
        'jabatan_id',
        'jenis_penugasan',
        'mulai_tanggal',
        'selesai_tanggal',
        'sk_nomor',
        'is_current',
        'catatan',
    ];

    protected $casts = [
        'mulai_tanggal'   => 'date',
        'selesai_tanggal' => 'date',
        'is_current'      => 'boolean',
    ];

    public function perangkat(): BelongsTo
    {
        return $this->belongsTo(PerangkatDesa::class, 'id_perangkat', 'id_perangkat');
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id', 'id');
    }
}
