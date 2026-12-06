<?php

namespace App\Models\Shared;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Letter extends SharedModel
{
    protected $table = 'letters';

    protected $fillable = [
        'tenant_id',
        'resident_id',
        'nomor_surat',
        'jenis_surat',
        'perihal',
        'isi',
        'status', // draft, diajukan, diproses, disetujui, ditolak, dicetak
        'tanggal_pengajuan',
        'tanggal_surat',
    ];

    protected $casts = [
        'isi' => 'array',
        'tanggal_pengajuan' => 'datetime',
        'tanggal_surat' => 'date',
    ];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class, 'resident_id');
    }
}
