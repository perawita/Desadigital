<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class KeuanganSpp extends Model
{
    public const STATUS_DRAFT           = 'draft';
    public const STATUS_MENUNGGU_SEKDES = 'menunggu_sekdes';
    public const STATUS_MENUNGGU_KADES  = 'menunggu_kades';
    public const STATUS_DISETUJUI       = 'disetujui';
    public const STATUS_DICAIRKAN       = 'dicairkan';
    public const STATUS_REVISI          = 'revisi';
    public const STATUS_DITOLAK         = 'ditolak';

    protected $table = 'keuangan_spps';

    protected $fillable = [
        'kode_spp',
        'apbdes_anggaran_id',
        'judul_kegiatan',
        'pengaju_label',
        'pengaju_user_id',
        'nominal',
        'uraian_dokumen',
        'keterangan',
        'status',
        'catatan_sekdes',
        'verified_by_sekdes_id',
        'verified_at_sekdes',
        'catatan_kades',
        'approved_by_kades_id',
        'approved_at_kades',
        'dicairkan_at',
    ];

    protected $casts = [
        'nominal'            => 'decimal:2',
        'verified_at_sekdes' => 'datetime',
        'approved_at_kades'  => 'datetime',
        'dicairkan_at'       => 'datetime',
    ];

    public function anggaran(): BelongsTo
    {
        return $this->belongsTo(ApbdesAnggaran::class, 'apbdes_anggaran_id');
    }

    public function pengaju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengaju_user_id', 'id_user');
    }

    public function verifierSekdes(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_sekdes_id', 'id_user');
    }

    public function approverKades(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_kades_id', 'id_user');
    }

    public function lpj(): HasOne
    {
        return $this->hasOne(KeuanganLpj::class, 'keuangan_spp_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(KeuanganTransaction::class, 'keuangan_spp_id');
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
            self::STATUS_DRAFT           => 'Draft',
            self::STATUS_MENUNGGU_SEKDES => 'Menunggu Verifikasi Sekdes',
            self::STATUS_MENUNGGU_KADES  => 'Menunggu Persetujuan Kades',
            self::STATUS_DISETUJUI       => 'Disetujui (Belum Cair)',
            self::STATUS_DICAIRKAN       => 'Dicairkan',
            self::STATUS_REVISI          => 'Perlu Revisi',
            self::STATUS_DITOLAK         => 'Ditolak',
            default                      => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getFormattedNominalAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->nominal, 0, ',', '.');
    }
}
