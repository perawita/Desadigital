<?php

namespace App\Models\Control;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Tenant extends ControlModel
{
    protected $table = 'tenants';

    protected $primaryKey = 'id';

    protected $appends = ['id_tenant'];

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

    protected static function booted(): void
    {
        static::saving(function ($tenant) {
            if (empty($tenant->id_tenant) && !empty($tenant->id)) {
                $tenant->id_tenant = $tenant->id;
            }
        });

        static::created(function ($tenant) {
            if (empty($tenant->id_tenant)) {
                $tenant->id_tenant = $tenant->id;
                $tenant->saveQuietly();
            }
        });
    }

    public function getIdTenantAttribute(): ?int
    {
        return $this->attributes['id_tenant'] ?? $this->attributes['id'] ?? null;
    }

    public function setIdTenantAttribute($value): void
    {
        if ($value !== null) {
            $this->attributes['id_tenant'] = (int) $value;
        }
    }

    public function getIdUserAttribute(): ?int
    {
        return $this->attributes['id_user'] ?? $this->attributes['user_id'] ?? null;
    }

    public function setIdUserAttribute($value): void
    {
        $this->attributes['id_user'] = $value ? (int) $value : null;
    }

    public function getIdDesaAttribute(): ?int
    {
        return $this->attributes['id_desa'] ?? null;
    }

    public function setIdDesaAttribute($value): void
    {
        $this->attributes['id_desa'] = $value ? (int) $value : null;
    }

    /**
     * Fallback accessors to Desa model if attributes are empty.
     */
    public function getKadesNameAttribute(): ?string
    {
        return $this->attributes['kades_name'] ?? $this->desa?->nama_kades ?? $this->attributes['contact_person'] ?? null;
    }

    public function getDistrictAttribute(): ?string
    {
        return $this->attributes['district'] ?? $this->desa?->kecamatan ?? null;
    }

    public function getRegencyAttribute(): ?string
    {
        return $this->attributes['regency'] ?? $this->desa?->kabupaten ?? null;
    }

    public function getProvinceAttribute(): ?string
    {
        return $this->attributes['province'] ?? $this->desa?->provinsi ?? null;
    }

    public function getAddressAttribute(): ?string
    {
        return $this->attributes['address'] ?? $this->desa?->alamat_kantor ?? null;
    }

    public function getSubdomainUrlAttribute(): ?string
    {
        if (empty($this->subdomain)) {
            return null;
        }
        return 'https://' . $this->subdomain . '.desadigital.id';
    }

    public function getCustomDomainUrlAttribute(): ?string
    {
        if (empty($this->custom_domain)) {
            return null;
        }
        $domain = preg_replace('#^https?://#i', '', $this->custom_domain);
        return 'https://' . rtrim($domain, '/');
    }

    public function getResolvedUrlAttribute(): string
    {
        return $this->custom_domain_url ?? $this->subdomain_url ?? url('/');
    }

    /**
     * Member / Pengguna pemilik akun instansi Tenant.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function member(): BelongsTo
    {
        return $this->user();
    }

    /**
     * Relasi ke entitas wilayah data Desa.
     */
    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class, 'id_desa', 'id_desa');
    }

    /**
     * Pengguna / Operator yang terhubung dengan Tenant Desa ini.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'tenant_id');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'tenant_id');
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class, 'tenant_id')->latestOfMany();
    }

    /**
     * Single Source of Truth Subscription aktif saat ini.
     */
    public function currentSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class, 'tenant_id')
            ->whereIn('status', ['active', 'trial'])
            ->latestOfMany();
    }

    /**
     * Aksesor Paket Aktif Tenant saat ini (diambil dari currentSubscription).
     */
    public function getPlanAttribute(): ?Plan
    {
        return $this->currentSubscription?->plan;
    }

    public function tenantModules(): HasMany
    {
        return $this->hasMany(TenantModule::class, 'tenant_id');
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'tenant_modules', 'tenant_id', 'module_id')
            ->withPivot(['status', 'activated_at', 'expires_at'])
            ->withTimestamps();
    }

    public function tenantFeatures(): HasMany
    {
        return $this->hasMany(TenantFeature::class, 'tenant_id');
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'tenant_features', 'tenant_id', 'feature_id')
            ->withPivot(['is_enabled'])
            ->withTimestamps();
    }

    public function entitlements(): HasMany
    {
        return $this->hasMany(TenantFeatureEntitlement::class, 'tenant_id');
    }

    /**
     * Scope query teroptimasi (eager load paket & relasi user untuk mencegah N+1 problem).
     */
    public function scopeWithActivePlanAndUsers(Builder $query): Builder
    {
        return $query->with([
            'desa',
            'user',
            'currentSubscription.plan.prices',
            'users:id,tenant_id,name,email,role,status,online',
            'tenantModules.module',
            'entitlements.feature',
        ])->withCount('users');
    }

    /**
     * Helper eager load paket & relasi user pada instance model.
     */
    public function loadActivePlan(): self
    {
        return $this->load([
            'desa',
            'user',
            'currentSubscription.plan.prices',
            'users:id,tenant_id,name,email,role,status,online',
            'tenantModules.module',
            'entitlements.feature',
        ]);
    }

    /**
     * Single Source of Truth (SSOT): Mengaktifkan Paket untuk Tenant ini dan menyelaraskan modul & kuota fitur.
     */
    public function activatePlan(Plan|int $plan, array $options = []): Subscription
    {
        if (is_int($plan)) {
            $plan = Plan::with(['modules', 'features', 'prices'])->findOrFail($plan);
        } else {
            $plan->loadMissing(['modules', 'features', 'prices']);
        }

        $startsAt = isset($options['starts_at']) ? Carbon::parse($options['starts_at']) : now();
        $durationMonths = isset($options['duration_months']) ? (int) $options['duration_months'] : (int) ($options['durasi'] ?? 12);
        $endsAt = isset($options['ends_at'])
            ? Carbon::parse($options['ends_at'])
            : ($durationMonths > 0 ? (clone $startsAt)->addMonths($durationMonths) : null);

        $status = $options['status'] ?? 'active';
        $cycle = $options['billing_cycle'] ?? ($durationMonths === 12 ? 'annually' : ($durationMonths === 6 ? 'semi_annually' : 'monthly'));

        $totalAmount = $options['total_amount'] ?? 0;
        if (!$totalAmount && $plan->prices->isNotEmpty()) {
            $matchedPrice = $plan->prices->firstWhere('duration_months', $durationMonths)
                ?? $plan->prices->firstWhere('billing_cycle', $cycle)
                ?? $plan->prices->first();
            $totalAmount = $matchedPrice ? ($matchedPrice->discount_price ?? $matchedPrice->price ?? 0) : 0;
        }

        $invoiceNum = $options['invoice_number'] ?? ('INV-' . strtoupper(substr($this->code ?? 'SID', 0, 4)) . '-' . date('Ymd') . '-' . rand(100, 999));

        // 1. Mark existing active subscriptions as superseded/cancelled
        $this->subscriptions()
            ->whereIn('status', ['active', 'trial'])
            ->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

        // 2. Create new active Subscription (Sumber Kebenaran)
        $subData = [
            'tenant_id' => $this->id,
            'id_tenant' => $this->id,
            'plan_id' => $plan->id,
            'id_plan' => $plan->id,
            'durasi' => $durationMonths,
            'billing_cycle' => $cycle,
            'status' => $status,
            'starts_at' => $startsAt,
            'started_at' => $startsAt,
            'ends_at' => $endsAt,
            'expired_at' => $endsAt,
            'trial_ends_at' => $status === 'trial' ? (clone $startsAt)->addDays(14) : null,
            'cancelled_at' => null,
            'invoice_number' => $invoiceNum,
            'total_amount' => $totalAmount,
            'payment_status' => $options['payment_status'] ?? 'paid',
            'payment_method' => $options['payment_method'] ?? 'bank_transfer',
            'paid_at' => $startsAt,
        ];

        $subscription = Subscription::create($subData);

        // 3. Sync Modules included in Plan
        foreach ($plan->modules as $mod) {
            $isIncluded = (bool) ($mod->pivot->is_included ?? true);
            if ($isIncluded) {
                TenantModule::updateOrCreate(
                    ['tenant_id' => $this->id, 'module_id' => $mod->id],
                    [
                        'status' => 'active',
                        'activated_at' => $startsAt,
                        'expires_at' => $endsAt,
                    ]
                );
            }
        }

        // 4. Sync Features & Quotas included in Plan
        foreach ($plan->features as $feat) {
            $isEnabled = (bool) ($feat->pivot->is_enabled ?? true);
            $limitValue = $feat->pivot->limit_value ?? null;

            TenantFeature::updateOrCreate(
                ['tenant_id' => $this->id, 'feature_id' => $feat->id],
                ['is_enabled' => $isEnabled]
            );

            $limitType = $feat->type === 'quota' ? 'quota' : 'boolean';
            $quotaLimit = null;
            if ($limitType === 'quota' && $limitValue !== null && is_numeric($limitValue)) {
                $quotaLimit = (int) $limitValue;
            }

            TenantFeatureEntitlement::updateOrCreate(
                ['tenant_id' => $this->id, 'feature_id' => $feat->id],
                [
                    'limit_type' => $limitType,
                    'quota_limit' => $quotaLimit,
                ]
            );
        }

        // 5. Update tenant status to active if pending/inactive, unless explicitly kept or specified
        if (isset($options['tenant_status'])) {
            $this->update(['status' => $options['tenant_status']]);
        } elseif (empty($options['keep_tenant_status']) && in_array($this->status, ['pending', 'inactive', 'suspended', 'trial'])) {
            $this->update(['status' => $status === 'trial' ? 'trial' : 'active']);
        }

        return $subscription;
    }

    /**
     * Menonaktifkan / membatalkan langganan paket tenant.
     */
    public function deactivatePlan(string $reason = 'cancelled'): ?Subscription
    {
        $current = $this->currentSubscription;
        if ($current) {
            $current->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);
        }

        // Nonaktifkan modul non-core
        $this->tenantModules()->update(['status' => 'inactive']);

        return $current;
    }
}
