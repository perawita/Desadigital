<?php

namespace App\Models\Shared;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Resident extends SharedModel
{
    protected $table = 'residents';

    protected $fillable = [
        'tenant_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'rt',
        'rw',
        'dusun',
        'agama',
        'status_kawin',
        'pekerjaan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function letters(): HasMany
    {
        return $this->hasMany(Letter::class, 'resident_id');
    }
}
