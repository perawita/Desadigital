<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends ControlModel
{
    protected $table = 'plans';

    protected $primaryKey = 'id';

    protected $appends = ['id_plan'];

    protected $fillable = [
        'id_plan',
        'code',
        'name',
        'tier_tag',
        'description',
        'is_active',
        'is_popular',
        'is_custom_price',
        'custom_cta_text',
        'sort_order',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
        'is_custom_price' => 'boolean',
        'sort_order' => 'integer',
        'order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function ($plan) {
            if (empty($plan->id_plan) && !empty($plan->id)) {
                $plan->id_plan = $plan->id;
            }
        });

        static::created(function ($plan) {
            if (empty($plan->id_plan)) {
                $plan->id_plan = $plan->id;
                $plan->saveQuietly();
            }
        });
    }

    public function getIdPlanAttribute(): ?int
    {
        return $this->attributes['id_plan'] ?? $this->attributes['id'] ?? null;
    }

    public function setIdPlanAttribute($value): void
    {
        if ($value !== null) {
            $this->attributes['id_plan'] = (int) $value;
        }
    }

    public function setOrderAttribute($value): void
    {
        $val = (int) $value;
        $this->attributes['order'] = $val;
        $this->attributes['sort_order'] = $val;
    }

    public function setSortOrderAttribute($value): void
    {
        $val = (int) $value;
        $this->attributes['sort_order'] = $val;
        $this->attributes['order'] = $val;
    }

    public function getOrderAttribute(): int
    {
        return (int) ($this->attributes['order'] ?? $this->attributes['sort_order'] ?? 1);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(PlanPrice::class, 'plan_id');
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'plan_modules', 'plan_id', 'module_id')
            ->withPivot(['is_included', 'module_code'])
            ->withTimestamps();
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'plan_features', 'plan_id', 'feature_id')
            ->withPivot(['is_enabled', 'limit_value', 'feature_code', 'quota_unit'])
            ->withTimestamps();
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'plan_id');
    }

    public function activeSubscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'plan_id')->whereIn('status', ['active', 'trial']);
    }

    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(Tenant::class, 'subscriptions', 'plan_id', 'tenant_id')
            ->withPivot(['status', 'starts_at', 'ends_at'])
            ->withTimestamps();
    }
}
