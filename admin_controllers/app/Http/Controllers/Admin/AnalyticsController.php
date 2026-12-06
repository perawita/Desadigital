<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\ApiEndpoint;
use App\Models\Control\Module;
use App\Models\Control\Tenant;
use App\Models\Control\TenantFeatureEntitlement;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    public function index(): JsonResponse
    {
        $totalEndpoints = ApiEndpoint::count();
        $totalModules = Module::count();

        // Agregasi sebaran status desa
        $tenantDistribution = Tenant::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Agregasi kuota penduduk yang terpakai vs kuota teralokasi
        $residentQuota = TenantFeatureEntitlement::whereHas('feature', fn($q) => $q->where('code', 'max_residents'))
            ->selectRaw('SUM(quota_used) as total_used, SUM(quota_limit) as total_limit')
            ->first();

        // Dummy/Simulasi traffic API 7 hari terakhir
        $trafficHistory = [
            ['date' => now()->subDays(6)->format('Y-m-d'), 'requests' => 12450],
            ['date' => now()->subDays(5)->format('Y-m-d'), 'requests' => 15200],
            ['date' => now()->subDays(4)->format('Y-m-d'), 'requests' => 18900],
            ['date' => now()->subDays(3)->format('Y-m-d'), 'requests' => 14300],
            ['date' => now()->subDays(2)->format('Y-m-d'), 'requests' => 21050],
            ['date' => now()->subDays(1)->format('Y-m-d'), 'requests' => 23400],
            ['date' => now()->format('Y-m-d'), 'requests' => 25800],
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'total_endpoints' => $totalEndpoints,
                'total_modules' => $totalModules,
                'tenant_distribution' => $tenantDistribution,
                'resident_quota_usage' => [
                    'used' => (int)($residentQuota->total_used ?? 0),
                    'limit' => (int)($residentQuota->total_limit ?? 0),
                    'percentage' => ($residentQuota->total_limit ?? 0) > 0
                        ? round((($residentQuota->total_used ?? 0) / $residentQuota->total_limit) * 100, 2)
                        : 0,
                ],
                'traffic_history' => $trafficHistory,
            ],
        ]);
    }
}
