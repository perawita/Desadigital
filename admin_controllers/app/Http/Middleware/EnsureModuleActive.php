<?php

namespace App\Http\Middleware;

use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleActive
{
    public function __construct(
        protected TenantContext $tenantContext
    ) {}

    public function handle(Request $request, Closure $next, string $moduleCode): Response
    {
        if (!$this->tenantContext->hasTenant()) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant context is not resolved.',
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!$this->tenantContext->hasModule($moduleCode)) {
            return response()->json([
                'success' => false,
                'error_code' => 'MODULE_INACTIVE',
                'message' => "Module '{$moduleCode}' is not active or not subscribed for this village/tenant.",
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
