<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class KeuanganLpj extends Model
{
    public const STATUS_MENUNGGU_CEK = 'menunggu_cek';
    public const STATUS_SESUAI       = 'sesuai';
    public const STATUS_REVISI       = 'revisi';

    protected $table = 'keuangan_lpjs';

    protected $fillable = [
        'kode_lpj',
        'keuangan_spp_id',
        'nominal_pagu',
        'nominal_realisasi',
        'selisih',
        'ringkasan',
        'status',
        'catatan_sekdes',
        'submitted_by_user_id',
        'verified_by_user_id',
        'verified_at',
    ];

    protected $casts = [
        'nominal_pagu'      => 'decimal:2',
        'nominal_realisasi' => 'decimal:2',
        'selisih'           => 'decimal:2',
        'verified_at'       => 'datetime',
    ];

    public function spp(): BelongsTo
    {
        return $this->belongsTo(KeuanganSpp::class, 'keuangan_spp_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id', 'id_user');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_user_id', 'id_user');
    }

    public function approvals(): MorphMany
    {
        return $this->morphMany(KeuanganApproval::class, 'approvable')->orderByDesc('acted_at');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(KeuanganAttachment::class, 'attachable');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU_CEK => 'Menunggu Cek Bukti',
            self::STATUS_SESUAI       => 'Sesuai & Arsip',
            self::STATUS_REVISI       => 'Perlu Perbaikan',
            default                   => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }
}
