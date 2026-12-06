<?php

namespace App\Traits;

use App\Scopes\TenantScope;
use App\Services\TenantContext;

trait BelongsToTenant
{
    /**
     * Boot the trait to automatically assign tenant_id and apply tenant scope.
     */
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function ($model) {
            if (empty($model->tenant_id)) {
                $tenantId = app(TenantContext::class)->getTenantId();
                if ($tenantId !== null) {
                    $model->tenant_id = $tenantId;
                }
            }
        });
    }
}
