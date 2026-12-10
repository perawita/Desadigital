<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Control\Feature;
use App\Models\Control\Module;
use App\Models\Control\ModuleCategory;
use App\Models\Control\Plan;
use App\Models\Control\PlatformSetting;
use App\Models\Control\Subscription;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\Control\TenantRegistration;
use App\Models\User;
use Illuminate\Http\Request;

class AdminWebController extends Controller
{
    public function index(Request $request, ?string $tab = 'dashboard')
    {
        $tenants = Tenant::withActivePlanAndUsers()->latest()->get();
        $registrations = TenantRegistration::with('plan')->latest()->get();
        $modules = Module::with(['category', 'features'])->orderBy('id')->get();
        $categories = ModuleCategory::all();
        $contracts = collect();
        $features = Feature::with('limits')->get();
        $plans = Plan::with(['prices', 'modules', 'features'])->orderBy('order')->get();
        $subscriptions = Subscription::with([
            'tenant.desa',
            'tenant.user',
            'tenant.users',
            'plan.prices',
            'plan.modules',
        ])->latest('id')->get();
        $users = User::with('tenant')->latest('id')->get();
        $desas = \App\Models\Control\Desa::with('tenant')->get();
        $activities = SystemActivity::with('user')->latest()->limit(30)->get();
        $settings = PlatformSetting::all()->pluck('value', 'key');
        $user = auth()->user() ?? User::first() ?? new User(['name' => 'Root Super Admin', 'email' => 'admin@desadigital.id']);

        // Real revenue from active/trial subscriptions
        $yearlyTotal = $subscriptions
            ->whereIn('status', ['active', 'trial'])
            ->sum(function ($s) {
                $yearly = $s->plan?->prices?->firstWhere('billing_cycle', 'annually')?->price
                    ?? $s->plan?->prices?->first()?->price
                    ?? 0;
                return (float) $yearly;
            });
        $mrrNumeric = round($yearlyTotal / 12);
        $formattedMrr = 'Rp ' . number_format($mrrNumeric, 0, ',', '.');

        // Real active sessions (Web desa_terpadu + API tokens)
        $onlineCutoff = now()->subMinutes(5);
        $activeWebSessions = \Illuminate\Support\Facades\Schema::connection('control')->hasTable('tenant_sessions')
            ? \Illuminate\Support\Facades\DB::connection('control')
                ->table('tenant_sessions')
                ->whereNull('revoked_at')
                ->where('last_active_at', '>=', now()->subHours(24))
                ->count()
            : 0;
        $onlineWebUsers = \Illuminate\Support\Facades\Schema::connection('control')->hasTable('tenant_sessions')
            ? \Illuminate\Support\Facades\DB::connection('control')
                ->table('tenant_sessions')
                ->whereNull('revoked_at')
                ->where('last_active_at', '>=', $onlineCutoff)
                ->count()
            : 0;
        $activeApiTokens = \Illuminate\Support\Facades\DB::connection('control')
            ->table('personal_access_tokens')
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->count();
        $onlineControlUsers = $users->filter(fn ($u) => (bool) $u->online || ($u->last_active_at && $u->last_active_at->gte($onlineCutoff)))->count();

        // Security alerts (24h) & failed jobs
        $securityAlerts24h = SystemActivity::whereIn('action', [
            'LOGIN_FAILED',
            'LOGIN_BLOCKED_SUSPENDED',
            'DESA_LOGIN_FAILED',
            'DESA_LOGIN_LOCKED',
            'SUSPEND_USER',
            'FORCE_LOGOUT_USER',
            'FORCE_LOGOUT_TENANT',
            'REVOKE_WEB_SESSION',
        ])->where('created_at', '>=', now()->subHours(24))->count();
        $failedJobs = \Illuminate\Support\Facades\DB::connection('control')->table('failed_jobs')->count();

        // Real quota usage %
        $quotaAgg = \App\Models\Control\TenantFeatureEntitlement::selectRaw('SUM(quota_used) as used, SUM(quota_limit) as lim')->first();
        $quotaPct = ($quotaAgg && ($quotaAgg->lim ?? 0) > 0)
            ? round((($quotaAgg->used ?? 0) / $quotaAgg->lim) * 100, 1)
            : 0;

        // Real 7-day activity bars
        $rawDaily = SystemActivity::where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');
        $dailyTrend = collect(range(6, 0))->map(function ($daysAgo) use ($rawDaily) {
            $d = now()->subDays($daysAgo);
            return [
                'label' => $d->format('d/m'),
                'count' => (int) ($rawDaily[$d->format('Y-m-d')] ?? 0),
            ];
        })->values();
        $maxDaily = max(1, $dailyTrend->max('count'));

        // Expiring soon (<= 30 days) or expired subscriptions
        $expiringSoonCount = $subscriptions->filter(fn ($s) => in_array($s->status, ['active', 'trial']) && $s->ends_at && $s->ends_at->isFuture() && $s->ends_at->lte(now()->addDays(30)))->count();
        $expiredSubCount = $subscriptions->where('status', 'expired')->count();
        $noPlanTenantsCount = $tenants->filter(fn ($t) => !$t->currentSubscription)->count();

        // Stats calculation
        $stats = [
            'total_tenants'         => $tenants->count(),
            'active_tenants'        => $tenants->whereIn('status', ['active', 'trial'])->count(),
            'suspended_tenants'     => $tenants->whereIn('status', ['suspended', 'inactive'])->count(),
            'total_desa'            => $desas->count(),
            'pending_registrations' => $registrations->where('status', 'pending')->count(),
            'total_modules'         => $modules->count(),
            'published_modules'     => $modules->where('status', 'published')->count(),
            'mrr'                   => $formattedMrr,
            'arr'                   => 'Rp ' . number_format($yearlyTotal, 0, ',', '.'),
            'online_users'          => max($onlineControlUsers, $onlineWebUsers),
            'active_sessions'       => $activeWebSessions + $activeApiTokens,
            'security_alerts_24h'   => $securityAlerts24h,
            'failed_jobs'           => $failedJobs,
            'quota_pct'             => $quotaPct,
            'expiring_soon'         => $expiringSoonCount,
            'expired_subs'          => $expiredSubCount,
            'no_plan_tenants'       => $noPlanTenantsCount,
            'daily_trend'           => $dailyTrend,
            'max_daily'             => $maxDaily,
            'activities_24h'        => SystemActivity::where('created_at', '>=', now()->subHours(24))->count(),
        ];

        return view('admin.index', compact(
            'tab',
            'tenants',
            'registrations',
            'modules',
            'categories',
            'contracts',
            'features',
            'plans',
            'subscriptions',
            'users',
            'desas',
            'activities',
            'settings',
            'user',
            'stats'
        ));
    }
}
