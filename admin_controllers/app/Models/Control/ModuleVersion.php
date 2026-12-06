<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ModuleVersion extends ControlModel
{
    protected $table = 'module_versions';

    protected $fillable = [
        'module_id',
        'version',
        'changelog',
        'min_core_version',
        'status',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function releases(): HasMany
    {
        return $this->hasMany(ModuleRelease::class);
    }

    public function latestRelease(): HasOne
    {
        return $this->hasOne(ModuleRelease::class)->latestOfMany();
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(ModuleSubmission::class);
    }
}
