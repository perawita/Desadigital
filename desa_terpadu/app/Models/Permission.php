<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permission extends Model
{
    protected $table = 'permissions';

    protected $fillable = [
        'kode',
        'modul',
        'nama',
        'deskripsi',
    ];

    public function jabatans(): BelongsToMany
    {
        return $this->belongsToMany(Jabatan::class, 'jabatan_permissions', 'permission_id', 'jabatan_id')
            ->withTimestamps();
    }

    public function overrides(): HasMany
    {
        return $this->hasMany(UserPermissionOverride::class, 'permission_id', 'id');
    }
}
