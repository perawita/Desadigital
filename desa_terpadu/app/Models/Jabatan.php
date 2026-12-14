<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    protected $table = 'jabatans';

    protected $fillable = [
        'kode_jabatan',
        'nama_jabatan',
        'kelompok',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'jabatan_permissions', 'jabatan_id', 'permission_id')
            ->withTimestamps();
    }

    public function perangkatDesas(): HasMany
    {
        return $this->hasMany(PerangkatDesa::class, 'id_jabatan', 'id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(PerangkatJabatanHistory::class, 'jabatan_id', 'id');
    }
}
