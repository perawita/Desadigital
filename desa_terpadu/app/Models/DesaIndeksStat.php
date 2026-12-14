<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesaIndeksStat extends Model
{
    protected $table = 'desa_indeks_stats';

    protected $fillable = [
        'tahun',
        'stunting_balita',
        'stunting_kasus',
        'stunting_cakupan_gizi',
        'bansos_blt_dd',
        'bansos_pkh_bpnt',
        'bansos_tersalur',
        'idm_skor',
        'idm_status',
        'idm_iks',
        'idm_ike',
        'idm_ikl',
        'sdgs_skor',
        'sdgs_target_tercapai',
        'sdgs_total_target',
        'sdgs_prioritas',
        'updated_by_user_id',
    ];

    protected $casts = [
        'tahun'                 => 'integer',
        'stunting_balita'       => 'integer',
        'stunting_kasus'        => 'integer',
        'stunting_cakupan_gizi' => 'integer',
        'bansos_blt_dd'         => 'integer',
        'bansos_pkh_bpnt'       => 'integer',
        'bansos_tersalur'       => 'integer',
        'idm_skor'              => 'decimal:4',
        'idm_iks'               => 'decimal:2',
        'idm_ike'               => 'decimal:2',
        'idm_ikl'               => 'decimal:2',
        'sdgs_skor'             => 'decimal:2',
        'sdgs_target_tercapai'  => 'integer',
        'sdgs_total_target'     => 'integer',
    ];

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id', 'id_user');
    }

    public static function current(?int $tahun = null): self
    {
        $year = $tahun ?? (int) date('Y');

        return static::firstOrCreate(
            ['tahun' => $year],
            [
                'stunting_balita'       => 142,
                'stunting_kasus'        => 4,
                'stunting_cakupan_gizi' => 98,
                'bansos_blt_dd'         => 42,
                'bansos_pkh_bpnt'       => 86,
                'bansos_tersalur'       => 94,
                'idm_skor'              => 0.8420,
                'idm_status'            => 'Desa Mandiri',
                'idm_iks'               => 0.89,
                'idm_ike'               => 0.82,
                'idm_ikl'               => 0.81,
                'sdgs_skor'             => 78.40,
                'sdgs_target_tercapai'  => 15,
                'sdgs_total_target'     => 18,
                'sdgs_prioritas'        => 'Desa Layak Air & Ekonomi Merata',
            ]
        );
    }

    public function getTotalKpmAttribute(): int
    {
        return (int) $this->bansos_blt_dd + (int) $this->bansos_pkh_bpnt;
    }

    public function getStuntingPrevalensiAttribute(): string
    {
        if ((int) $this->stunting_balita <= 0) {
            return '0,0%';
        }
        $pct = ((int) $this->stunting_kasus / (int) $this->stunting_balita) * 100;
        return number_format($pct, 1, ',', '.') . '%';
    }
}
