<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\Module;
use App\Models\Control\Subscription;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\Control\TenantFeatureEntitlement;
use App\Models\Control\TenantModule;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AnalyticsController extends Controller
{
    public function index(): JsonResponse
    {
        $totalTenants = Tenant::count();
        $activeTenants = Tenant::whereIn('status', ['active', 'trial'])->count();
        $totalUsers = User::count();
        $totalModules = Module::count();
        $activeTenantModules = TenantModule::where('status', 'active')->count();

        // Sebaran status desa
        $tenantDistribution = Tenant::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Sebaran demografi wilayah (Provinsi & Kab/Kota)
        $regionStats = Tenant::selectRaw("COALESCE(NULLIF(TRIM(province), ''), 'Belum Diisi') as province, COALESCE(NULLIF(TRIM(regency), ''), 'Belum Diisi') as regency, count(*) as tenants_count")
            ->groupBy('province', 'regency')
            ->orderByDesc('tenants_count')
            ->get()
            ->map(fn ($r) => [
                'province'      => $r->province,
                'regency'       => $r->regency,
                'tenants_count' => (int) $r->tenants_count,
                'percentage'    => $totalTenants > 0 ? round(($r->tenants_count / $totalTenants) * 100, 1) : 0,
            ])
            ->values();

        $provincesCount = Tenant::whereNotNull('province')->where('province', '!=', '')->where('province', '!=', '-')->distinct('province')->count('province');
        $regenciesCount = Tenant::whereNotNull('regency')->where('regency', '!=', '')->where('regency', '!=', '-')->distinct('regency')->count('regency');

        // Distribusi Paket Langganan
        $planDistribution = Subscription::with('plan:id,name,code,tier_tag')
            ->whereIn('status', ['active', 'trial'])
            ->selectRaw('plan_id, count(*) as count')
            ->groupBy('plan_id')
            ->get()
            ->map(fn ($s) => [
                'plan_name'  => $s->plan?->name ?? ('Paket #' . $s->plan_id),
                'tier_tag'   => $s->plan?->tier_tag,
                'count'      => (int) $s->count,
                'percentage' => $totalTenants > 0 ? round(($s->count / $totalTenants) * 100, 1) : 0,
            ])
            ->values();

        // Konsumsi Kuota Fitur (agregat per fitur)
        $quotaConsumption = TenantFeatureEntitlement::with('feature:id,code,name')
            ->selectRaw('feature_id, SUM(quota_used) as total_used, SUM(quota_limit) as total_limit, COUNT(*) as tenant_count')
            ->groupBy('feature_id')
            ->get()
            ->map(function ($q) {
                $used = (int) ($q->total_used ?? 0);
                $limit = (int) ($q->total_limit ?? 0);
                return [
                    'code'         => $q->feature?->code ?? 'feature_' . $q->feature_id,
                    'name'         => $q->feature?->name ?? ('Fitur #' . $q->feature_id),
                    'unit'         => 'kuota',
                    'used'         => $used,
                    'limit'        => $limit,
                    'tenant_count' => (int) $q->tenant_count,
                    'percentage'   => $limit > 0 ? min(100, round(($used / $limit) * 100, 1)) : 0,
                ];
            })
            ->values();

        // Tren Aktivitas 7 hari terakhir (real DB)
        $rawDaily = SystemActivity::where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $trafficHistory = collect(range(6, 0))->map(function ($daysAgo) use ($rawDaily) {
            $date = now()->subDays($daysAgo)->format('Y-m-d');
            return [
                'date'     => $date,
                'label'    => now()->subDays($daysAgo)->format('d/m'),
                'requests' => (int) ($rawDaily[$date] ?? 0),
            ];
        })->values();

        $activities24h = SystemActivity::where('created_at', '>=', now()->subHours(24))->count();
        $activities7d = SystemActivity::where('created_at', '>=', now()->subDays(7))->count();

        // Top 5 Aksi
        $topActions = SystemActivity::selectRaw('action, count(*) as total')
            ->groupBy('action')
            ->orderByDesc('total')
            ->limit(6)
            ->get()
            ->map(fn ($a) => ['action' => $a->action, 'total' => (int) $a->total])
            ->values();

        // Sesi Aktif per Peran (API + Web Desa)
        $activeWebSessions = 0;
        $roleSessions = collect();
        if (Schema::connection('control')->hasTable('tenant_sessions')) {
            $activeWebSessions = DB::connection('control')
                ->table('tenant_sessions')
                ->whereNull('revoked_at')
                ->where('last_active_at', '>=', now()->subHours(24))
                ->count();

            $roleSessions = DB::connection('control')
                ->table('tenant_sessions')
                ->whereNull('revoked_at')
                ->where('last_active_at', '>=', now()->subHours(24))
                ->selectRaw('user_role, count(*) as total')
                ->groupBy('user_role')
                ->get()
                ->map(fn ($r) => ['role' => $r->user_role, 'total' => (int) $r->total]);
        }

        $activeApiTokens = DB::connection('control')
            ->table('personal_access_tokens')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->count();

        return response()->json([
            'success' => true,
            'data'    => [
                'summary' => [
                    'total_tenants'         => $totalTenants,
                    'active_tenants'        => $activeTenants,
                    'total_users'           => $totalUsers,
                    'total_modules'         => $totalModules,
                    'active_tenant_modules' => $activeTenantModules,
                    'activities_24h'        => $activities24h,
                    'activities_7d'         => $activities7d,
                    'provinces_count'       => $provincesCount,
                    'regencies_count'       => $regenciesCount,
                    'active_sessions_total' => $activeWebSessions + $activeApiTokens,
                ],
                'tenant_distribution' => $tenantDistribution,
                'region_stats'        => $regionStats,
                'plan_distribution'   => $planDistribution,
                'quota_consumption'   => $quotaConsumption,
                'traffic_history'     => $trafficHistory,
                'top_actions'         => $topActions,
                'role_sessions'       => $roleSessions,
            ],
        ]);
    }
}
