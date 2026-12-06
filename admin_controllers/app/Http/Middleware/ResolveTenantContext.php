<?php

namespace App\Http\Middleware;

use App\Models\Control\Tenant;
use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantContext
{
    public function __construct(
        protected TenantContext $tenantContext
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $tenantIdentifier = $request->header('X-Tenant-Code')
            ?? $request->header('X-Tenant-ID')
            ?? $request->route('tenant_code')
            ?? $request->route('tenant');

        if (!$tenantIdentifier) {
            // Check subdomain (e.g. sukamaju.domain.com)
            $host = $request->getHost();
            $parts = explode('.', $host);
            if (count($parts) > 2) {
                $tenantIdentifier = $parts[0];
            }
        }

        if (!$tenantIdentifier) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant identification missing. Please provide X-Tenant-Code or X-Tenant-ID header.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $tenant = Tenant::query()
            ->where('code', $tenantIdentifier)
            ->orWhere('id', is_numeric($tenantIdentifier) ? (int)$tenantIdentifier : 0)
            ->orWhere('subdomain', $tenantIdentifier)
            ->first();

        if (!$tenant) {
            return response()->json([
                'success' => false,
                'message' => "Tenant '{$tenantIdentifier}' not found.",
            ], Response::HTTP_NOT_FOUND);
        }

        if ($tenant->status !== 'active' && $tenant->status !== 'trial') {
            return response()->json([
                'success' => false,
                'message' => "Tenant '{$tenant->name}' is currently {$tenant->status}.",
            ], Response::HTTP_FORBIDDEN);
        }

        $this->tenantContext->setTenant($tenant);

        return $next($request);
    }
}
