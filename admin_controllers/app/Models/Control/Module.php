<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Module extends ControlModel
{
    protected $table = 'modules';

    protected $fillable = [
        'category_id',
        'code',
        'name',
        'description',
        'icon',
        'status',
        'is_core',
        'metadata',
    ];

    protected $casts = [
        'is_core' => 'boolean',
        'metadata' => 'array',
    ];

    public function getModuleCodeAttribute(): string
    {
        return $this->pivot->module_code ?? $this->code;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ModuleCategory::class, 'category_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ModuleVersion::class);
    }

    public function latestVersion()
    {
        return $this->hasOne(ModuleVersion::class)->latestOfMany();
    }

    public function dependencies(): HasMany
    {
        return $this->hasMany(ModuleDependency::class, 'module_id');
    }

    public function dependentModules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'module_dependencies', 'module_id', 'depends_on_module_id')
            ->withPivot(['min_version', 'max_version', 'is_required'])
            ->withTimestamps();
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'module_features')
            ->withPivot(['is_default'])
            ->withTimestamps();
    }

    public function apiContracts(): HasMany
    {
        return $this->hasMany(ApiContract::class);
    }

    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(Plan::class, 'plan_modules')
            ->withPivot(['is_included'])
            ->withTimestamps();
    }

    public function developments(): HasMany
    {
        return $this->hasMany(ModuleDevelopment::class);
    }
}
