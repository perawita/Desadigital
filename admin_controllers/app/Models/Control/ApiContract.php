<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ApiContract extends ControlModel
{
    protected $table = 'api_contracts';

    protected $fillable = [
        'module_id',
        'code',
        'name',
        'description',
        'base_path',
        'status',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ApiContractVersion::class);
    }

    public function activeVersion(): HasOne
    {
        return $this->hasOne(ApiContractVersion::class)->where('status', 'active')->latestOfMany();
    }
}
