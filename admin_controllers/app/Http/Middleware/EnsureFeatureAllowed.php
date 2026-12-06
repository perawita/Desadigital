<?php

namespace App\Http\Middleware;

use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFeatureAllowed
{
    public function __construct(
        protected TenantContext $tenantContext
    ) {}

    public function handle(Request $request, Closure $next, string $featureCode): Response
    {
        if (!$this->tenantContext->hasTenant()) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant context is not resolved.',
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!$this->tenantContext->hasFeature($featureCode)) {
            return response()->json([
                'success' => false,
                'error_code' => 'FEATURE_DISABLED',
                'message' => "Feature '{$featureCode}' is disabled or not included in the active subscription plan.",
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
