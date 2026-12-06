<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantFeatureEntitlement extends ControlModel
{
    protected $table = 'tenant_feature_entitlements';

    protected $fillable = [
        'tenant_id',
        'feature_id',
        'limit_type', // boolean, quota
        'quota_limit',
        'quota_used',
        'reset_period', // never, daily, monthly, yearly
        'last_reset_at',
    ];

    protected $casts = [
        'quota_limit' => 'integer',
        'quota_used' => 'integer',
        'last_reset_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function feature(): BelongsTo
    {
        return $this->belongsTo(Feature::class);
    }

    public function hasRemainingQuota(int $amount = 1): bool
    {
        if ($this->limit_type === 'boolean') {
            return true;
        }

        if ($this->quota_limit === null) {
            return true; // unlimited
        }

        return ($this->quota_used + $amount) <= $this->quota_limit;
    }

    public function recordUsage(int $amount = 1): bool
    {
        if (!$this->hasRemainingQuota($amount)) {
            return false;
        }

        $this->increment('quota_used', $amount);
        return true;
    }
}
