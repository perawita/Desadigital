<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Subscription extends ControlModel
{
    protected $table = 'subscriptions';

    protected $primaryKey = 'id';

    protected $appends = ['id_subscribe'];

    protected $fillable = [
        'id_subscribe',
        'tenant_id',
        'id_tenant',
        'plan_id',
        'id_plan',
        'durasi',
        'billing_cycle',
        'status', // trial, active, past_due, cancelled, expired, pending
        'starts_at',
        'started_at',
        'ends_at',
        'expired_at',
        'trial_ends_at',
        'cancelled_at',
        'auto_renew',
        'invoice_number',
        'total_amount',
        'payment_status',
        'payment_method',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'durasi' => 'integer',
        'total_amount' => 'integer',
        'auto_renew' => 'boolean',
        'starts_at' => 'datetime',
        'started_at' => 'datetime',
        'ends_at' => 'datetime',
        'expired_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function ($sub) {
            if (empty($sub->id_subscribe) && !empty($sub->id)) {
                $sub->id_subscribe = $sub->id;
            }
            if (empty($sub->id_tenant) && !empty($sub->tenant_id)) {
                $sub->id_tenant = $sub->tenant_id;
            }
            if (empty($sub->tenant_id) && !empty($sub->id_tenant)) {
                $sub->tenant_id = $sub->id_tenant;
            }
            if (empty($sub->id_plan) && !empty($sub->plan_id)) {
                $sub->id_plan = $sub->plan_id;
            }
            if (empty($sub->plan_id) && !empty($sub->id_plan)) {
                $sub->plan_id = $sub->id_plan;
            }
        });

        static::created(function ($sub) {
            if (empty($sub->id_subscribe)) {
                $sub->id_subscribe = $sub->id;
                $sub->saveQuietly();
            }
        });
    }

    public function getIdSubscribeAttribute(): ?int
    {
        return $this->attributes['id_subscribe'] ?? $this->attributes['id'] ?? null;
    }

    public function setIdSubscribeAttribute($value): void
    {
        if ($value !== null) {
            $this->attributes['id_subscribe'] = (int) $value;
        }
    }

    public function getIdTenantAttribute(): ?int
    {
        return $this->attributes['id_tenant'] ?? $this->attributes['tenant_id'] ?? null;
    }

    public function setIdTenantAttribute($value): void
    {
        $this->attributes['id_tenant'] = (int) $value;
        $this->attributes['tenant_id'] = (int) $value;
    }

    public function getTenantIdAttribute(): ?int
    {
        return $this->attributes['tenant_id'] ?? $this->attributes['id_tenant'] ?? null;
    }

    public function setTenantIdAttribute($value): void
    {
        $this->attributes['id_tenant'] = (int) $value;
        $this->attributes['tenant_id'] = (int) $value;
    }

    public function getIdPlanAttribute(): ?int
    {
        return $this->attributes['id_plan'] ?? $this->attributes['plan_id'] ?? null;
    }

    public function setIdPlanAttribute($value): void
    {
        $this->attributes['id_plan'] = (int) $value;
        $this->attributes['plan_id'] = (int) $value;
    }

    public function getPlanIdAttribute(): ?int
    {
        return $this->attributes['plan_id'] ?? $this->attributes['id_plan'] ?? null;
    }

    public function setPlanIdAttribute($value): void
    {
        $this->attributes['id_plan'] = (int) $value;
        $this->attributes['plan_id'] = (int) $value;
    }

    public function getStartsAtAttribute(): ?Carbon
    {
        $val = $this->attributes['starts_at'] ?? $this->attributes['started_at'] ?? null;
        return $val ? Carbon::parse($val) : null;
    }

    public function setStartsAtAttribute($value): void
    {
        $this->attributes['starts_at'] = $value;
        $this->attributes['started_at'] = $value;
    }

    public function getStartedAtAttribute(): ?Carbon
    {
        return $this->getStartsAtAttribute();
    }

    public function setStartedAtAttribute($value): void
    {
        $this->setStartsAtAttribute($value);
    }

    public function getEndsAtAttribute(): ?Carbon
    {
        $val = $this->attributes['ends_at'] ?? $this->attributes['expired_at'] ?? null;
        return $val ? Carbon::parse($val) : null;
    }

    public function setEndsAtAttribute($value): void
    {
        $this->attributes['ends_at'] = $value;
        $this->attributes['expired_at'] = $value;
    }

    public function getExpiredAtAttribute(): ?Carbon
    {
        return $this->getEndsAtAttribute();
    }

    public function setExpiredAtAttribute($value): void
    {
        $this->setEndsAtAttribute($value);
    }

    public function getDurasiAttribute(): int
    {
        return (int) ($this->attributes['durasi'] ?? 12);
    }

    public function setDurasiAttribute($value): void
    {
        $this->attributes['durasi'] = (int) $value;
    }

    public function getDurationMonthsAttribute(): int
    {
        return $this->getDurasiAttribute();
    }

    public function setDurationMonthsAttribute($value): void
    {
        $this->setDurasiAttribute($value);
    }

    /**
     * Relasi ke Tenant Desa.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    /**
     * Relasi ke Paket Layanan.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', ['active', 'trial'])
            ->where(function ($q) {
                $q->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            });
    }

    public function isActive(): bool
    {
        $effectiveEnd = $this->ends_at ?? $this->expired_at;
        return in_array($this->status, ['active', 'trial']) &&
            ($effectiveEnd === null || $effectiveEnd->isFuture());
    }

    public function remainingDays(): int
    {
        $effectiveEnd = $this->ends_at ?? $this->expired_at;
        if ($effectiveEnd === null) {
            return 9999; // Unlimited / Lifetime
        }

        return max(0, (int) now()->diffInDays($effectiveEnd, false));
    }

    /**
     * Single Source of Truth Engine: Sinkronisasi paket langganan ke hak akses tenant.
     */
    public function syncTenantEntitlements(): void
    {
        $tenant = $this->tenant;
        $plan = $this->plan;

        if (!$tenant || !$plan) {
            return;
        }

        $plan->loadMissing(['modules', 'features']);

        // 1. Sync modules
        foreach ($plan->modules as $mod) {
            $isIncluded = (bool) ($mod->pivot->is_included ?? true);
            TenantModule::updateOrCreate(
                ['tenant_id' => $tenant->id, 'module_id' => $mod->id],
                [
                    'status' => $this->isActive() && $isIncluded ? 'active' : 'inactive',
                    'activated_at' => $this->starts_at,
                    'expires_at' => $this->ends_at,
                ]
            );
        }

        // 2. Sync features
        foreach ($plan->features as $feat) {
            $isEnabled = (bool) ($feat->pivot->is_enabled ?? true);
            $limitValue = $feat->pivot->limit_value ?? null;

            TenantFeature::updateOrCreate(
                ['tenant_id' => $tenant->id, 'feature_id' => $feat->id],
                ['is_enabled' => $this->isActive() && $isEnabled]
            );

            $limitType = $feat->type === 'quota' ? 'quota' : 'boolean';
            $quotaLimit = ($limitType === 'quota' && $limitValue !== null && is_numeric($limitValue)) ? (int) $limitValue : null;

            TenantFeatureEntitlement::updateOrCreate(
                ['tenant_id' => $tenant->id, 'feature_id' => $feat->id],
                [
                    'limit_type' => $limitType,
                    'quota_limit' => $quotaLimit,
                ]
            );
        }

        // 3. Update tenant status
        $tenant->update([
            'status' => $this->isActive() ? ($this->status === 'trial' ? 'trial' : 'active') : 'inactive',
        ]);
    }
}
