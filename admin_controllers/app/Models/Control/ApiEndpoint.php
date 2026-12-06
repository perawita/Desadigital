<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApiEndpoint extends ControlModel
{
    protected $table = 'api_endpoints';

    protected $fillable = [
        'api_contract_version_id',
        'method',
        'endpoint',
        'name',
        'summary',
        'description',
        'is_deprecated',
    ];

    protected $casts = [
        'is_deprecated' => 'boolean',
    ];

    public function contractVersion(): BelongsTo
    {
        return $this->belongsTo(ApiContractVersion::class, 'api_contract_version_id');
    }

    public function parameters(): HasMany
    {
        return $this->hasMany(ApiEndpointParameter::class);
    }

    public function schemas(): HasMany
    {
        return $this->hasMany(ApiSchema::class);
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(ApiEndpointPermission::class);
    }
}
