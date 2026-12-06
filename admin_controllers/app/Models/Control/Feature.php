<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feature extends ControlModel
{
    protected $table = 'features';

    protected $fillable = [
        'code',
        'name',
        'description',
        'type', // boolean, quota, tier
        'default_value',
    ];

    public function getFeatureCodeAttribute(): string
    {
        return $this->pivot->feature_code ?? $this->code;
    }

    public function getFeatureNameAttribute(): string
    {
        return $this->pivot->feature_name ?? $this->name;
    }

    public function getValueAttribute()
    {
        return $this->pivot->limit_value ?? $this->default_value;
    }

    public function getQuotaUnitAttribute(): ?string
    {
        return $this->pivot->quota_unit ?? ($this->type === 'quota' ? 'penduduk' : null);
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'module_features')
            ->withPivot(['is_default'])
            ->withTimestamps();
    }

    public function limits(): HasMany
    {
        return $this->hasMany(FeatureLimit::class);
    }

    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(Plan::class, 'plan_features')
            ->withPivot(['is_enabled', 'limit_value'])
            ->withTimestamps();
    }

    public function tenantFeatures(): HasMany
    {
        return $this->hasMany(TenantFeature::class);
    }

    public function entitlements(): HasMany
    {
        return $this->hasMany(TenantFeatureEntitlement::class);
    }
}
