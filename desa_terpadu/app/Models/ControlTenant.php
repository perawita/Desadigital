<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ControlTenant extends Model
{
    protected $connection = 'control';
    protected $table = 'tenants';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_tenant',
        'id_user',
        'id_desa',
        'subdomain',
        'custom_domain',
        'code',
        'name',
        'kades_name',
        'status',
        'contact_person',
        'contact_email',
        'contact_phone',
        'address',
        'district',
        'regency',
        'province',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function operatorUser(): BelongsTo
    {
        return $this->belongsTo(ControlUser::class, 'id_user', 'id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(ControlUser::class, 'tenant_id', 'id');
    }
}
