<?php

namespace App\Http\Middleware;

use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateFeatureQuota
{
    public function __construct(
        protected TenantContext $tenantContext
    ) {}

    public function handle(Request $request, Closure $next, string $featureCode, int $amount = 1): Response
    {
        if (!$this->tenantContext->hasTenant()) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant context is not resolved.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $entitlement = $this->tenantContext->getEntitlement($featureCode);

        if (!$entitlement) {
            return response()->json([
                'success' => false,
                'error_code' => 'ENTITLEMENT_NOT_FOUND',
                'message' => "No entitlement configured for feature '{$featureCode}'.",
            ], Response::HTTP_FORBIDDEN);
        }

        if (!$entitlement->hasRemainingQuota($amount)) {
            return response()->json([
                'success' => false,
                'error_code' => 'QUOTA_EXCEEDED',
                'message' => "Quota limit exceeded for feature '{$featureCode}'. Limit: {$entitlement->quota_limit}, Used: {$entitlement->quota_used}.",
            ], Response::HTTP_TOO_MANY_REQUESTS);
        }

        return $next($request);
    }
}
