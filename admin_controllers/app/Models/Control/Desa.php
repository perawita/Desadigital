<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Desa extends ControlModel
{
    protected $table = 'desa';

    protected $primaryKey = 'id_desa';

    protected $fillable = [
        'nama_desa',
        'kode_desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'alamat_kantor',
        'nama_kades',
        'nik_kades',
        'telepon_desa',
        'email_desa',
        'website_resmi',
        'luas_wilayah',
        'jumlah_penduduk',
        'deskripsi',
    ];

    protected $casts = [
        'jumlah_penduduk' => 'integer',
    ];

    /**
     * Backward compatibility accessor for 'id'.
     */
    public function getIdAttribute(): ?int
    {
        return $this->attributes['id_desa'] ?? $this->attributes['id'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_desa'] = (int) $value;
        $this->attributes['id'] = (int) $value;
    }

    /**
     * Relasi ke seluruh instansi Tenant/Member yang terikat ke Desa ini.
     */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class, 'id_desa', 'id_desa');
    }

    /**
     * Relasi instansi tenant utama desa.
     */
    public function tenant(): HasOne
    {
        return $this->hasOne(Tenant::class, 'id_desa', 'id_desa');
    }
}
