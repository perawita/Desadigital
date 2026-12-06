<?php

namespace App\Services;

use App\Models\Control\Feature;
use App\Models\Control\Module;
use App\Models\Control\Tenant;
use App\Models\Control\TenantFeature;
use App\Models\Control\TenantFeatureEntitlement;
use App\Models\Control\TenantModule;

class TenantContext
{
    protected ?Tenant $tenant = null;

    /**
     * Set active tenant.
     */
    public function setTenant(?Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    /**
     * Get active tenant.
     */
    public function getTenant(): ?Tenant
    {
        return $this->tenant;
    }

    /**
     * Get active tenant ID.
     */
    public function getTenantId(): ?int
    {
        return $this->tenant?->id;
    }

    /**
     * Check if a tenant is currently identified.
     */
    public function hasTenant(): bool
    {
        return $this->tenant !== null;
    }

    /**
     * Check if active tenant has access to a specific module.
     */
    public function hasModule(string $moduleCode): bool
    {
        if (!$this->tenant) {
            return false;
        }

        $module = Module::where('code', $moduleCode)->first();
        if (!$module) {
            return false;
        }

        // Core modules might always be accessible if configured
        if ($module->is_core) {
            return true;
        }

        $tenantModule = TenantModule::where('tenant_id', $this->tenant->id)
            ->where('module_id', $module->id)
            ->first();

        return $tenantModule?->isActive() ?? false;
    }

    /**
     * Check if active tenant has access to a specific feature.
     */
    public function hasFeature(string $featureCode): bool
    {
        if (!$this->tenant) {
            return false;
        }

        $feature = Feature::where('code', $featureCode)->first();
        if (!$feature) {
            return false;
        }

        $tenantFeature = TenantFeature::where('tenant_id', $this->tenant->id)
            ->where('feature_id', $feature->id)
            ->first();

        if ($tenantFeature && !$tenantFeature->is_enabled) {
            return false;
        }

        return $tenantFeature?->is_enabled ?? false;
    }

    /**
     * Get entitlement for a feature.
     */
    public function getEntitlement(string $featureCode): ?TenantFeatureEntitlement
    {
        if (!$this->tenant) {
            return null;
        }

        $feature = Feature::where('code', $featureCode)->first();
        if (!$feature) {
            return null;
        }

        return TenantFeatureEntitlement::where('tenant_id', $this->tenant->id)
            ->where('feature_id', $feature->id)
            ->first();
    }

    /**
     * Check if tenant has remaining quota for a quota-based feature.
     */
    public function canConsumeQuota(string $featureCode, int $amount = 1): bool
    {
        $entitlement = $this->getEntitlement($featureCode);
        if (!$entitlement) {
            return false;
        }

        return $entitlement->hasRemainingQuota($amount);
    }

    /**
     * Consume quota for a quota-based feature.
     */
    public function consumeQuota(string $featureCode, int $amount = 1): bool
    {
        $entitlement = $this->getEntitlement($featureCode);
        if (!$entitlement) {
            return false;
        }

        return $entitlement->recordUsage($amount);
    }
}
