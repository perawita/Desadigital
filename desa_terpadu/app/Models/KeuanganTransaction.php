<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class KeuanganTransaction extends Model
{
    protected $table = 'keuangan_transactions';

    protected $fillable = [
        'nomor_transaksi',
        'apbdes_anggaran_id',
        'keuangan_spp_id',
        'tipe',
        'metode',
        'referensi_bukti',
        'nominal',
        'tanggal_transaksi',
        'keterangan',
        'recorded_by_user_id',
    ];

    protected $casts = [
        'nominal'           => 'decimal:2',
        'tanggal_transaksi' => 'date',
    ];

    public function anggaran(): BelongsTo
    {
        return $this->belongsTo(ApbdesAnggaran::class, 'apbdes_anggaran_id');
    }

    public function spp(): BelongsTo
    {
        return $this->belongsTo(KeuanganSpp::class, 'keuangan_spp_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_user_id', 'id_user');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(KeuanganAttachment::class, 'attachable');
    }
}
