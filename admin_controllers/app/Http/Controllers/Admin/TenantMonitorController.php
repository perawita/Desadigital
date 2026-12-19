<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\User;
use Illuminate\Http\Client\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class TenantMonitorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tenantId = $request->integer('tenant_id') ?: null;
        $onlineCutoff = now()->subMinutes(5);

        $tenants = Tenant::with([
            'desa',
            'currentSubscription.plan',
            'modules' => fn ($q) => $q->wherePivot('status', 'active'),
            'users:id,id_user,tenant_id,name,email,role,status,online,last_active_at,created_at',
        ])
            ->when($tenantId, fn ($q) => $q->where('id', $tenantId))
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 WHEN status = 'trial' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->get();

        $activities = SystemActivity::with(['user:id,name,email', 'tenant:id,name,code'])
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->latest('created_at')
            ->limit(60)
            ->get();

        // Active API / Sanctum tokens per user
        $tokenRows = DB::connection('control')
            ->table('personal_access_tokens as pat')
            ->join('users as u', 'u.id', '=', 'pat.tokenable_id')
            ->leftJoin('tenants as t', 't.id', '=', 'u.tenant_id')
            ->where('pat.tokenable_type', User::class)
            ->where(function ($q) {
                $q->whereNull('pat.expires_at')->orWhere('pat.expires_at', '>', now());
            })
            ->when($tenantId, fn ($q) => $q->where('u.tenant_id', $tenantId))
            ->select([
                'pat.id',
                'pat.tokenable_id as user_id',
                'pat.name as token_name',
                'pat.last_used_at',
                'pat.expires_at',
                'pat.created_at',
                'u.name as user_name',
                'u.email as user_email',
                'u.role as user_role',
                'u.tenant_id',
                't.name as tenant_name',
            ])
            ->orderByDesc('pat.last_used_at')
            ->orderByDesc('pat.created_at')
            ->limit(50)
            ->get();

        // Active desa_terpadu web sessions (synced via heartbeat middleware & login/logout hooks)
        $webSessions = collect();
        if (Schema::connection('control')->hasTable('tenant_sessions')) {
            $webSessions = DB::connection('control')
                ->table('tenant_sessions as ts')
                ->leftJoin('tenants as t', 't.id', '=', 'ts.tenant_id')
                ->whereNull('ts.revoked_at')
                ->where('ts.last_active_at', '>=', now()->subHours(24))
                ->when($tenantId, fn ($q) => $q->where('ts.tenant_id', $tenantId))
                ->select([
                    'ts.id',
                    'ts.tenant_id',
                    'ts.control_user_id',
                    'ts.guard_name',
                    'ts.user_name',
                    'ts.user_email',
                    'ts.user_role',
                    'ts.ip_address',
                    'ts.last_active_at',
                    'ts.created_at',
                    't.name as tenant_name',
                ])
                ->orderByDesc('ts.last_active_at')
                ->limit(80)
                ->get();
        }

        $tokensByUser = $tokenRows->groupBy('user_id')->map->count();
        $onlineWebByTenant = $webSessions->filter(fn ($s) => $s->last_active_at && $s->last_active_at >= $onlineCutoff->toDateTimeString())
            ->groupBy('tenant_id');
        $webByTenant = $webSessions->groupBy('tenant_id');

        $securityActions = [
            'LOGIN_FAILED',
            'LOGIN_BLOCKED_SUSPENDED',
            'DESA_LOGIN_FAILED',
            'DESA_LOGIN_LOCKED',
            'SUSPEND_USER',
            'FORCE_LOGOUT_USER',
            'FORCE_LOGOUT_TENANT',
            'REVOKE_WEB_SESSION',
            'CHANGE_PASSWORD',
            'UPDATE_TENANT_STATUS',
        ];

        $securityAlerts24h = SystemActivity::whereIn('action', [
            'LOGIN_FAILED',
            'LOGIN_BLOCKED_SUSPENDED',
            'DESA_LOGIN_FAILED',
            'DESA_LOGIN_LOCKED',
            'SUSPEND_USER',
            'FORCE_LOGOUT_USER',
            'FORCE_LOGOUT_TENANT',
            'REVOKE_WEB_SESSION',
        ])
            ->where('created_at', '>=', now()->subHours(24))
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->count();

        $failedJobsCount = DB::connection('control')->table('failed_jobs')->count();

        $allTenantsCount = Tenant::count();
        $activeTenantsCount = Tenant::whereIn('status', ['active', 'trial'])->count();
        $suspendedTenantsCount = Tenant::whereIn('status', ['suspended', 'inactive'])->count();
        $totalUsersCount = User::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))->count();

        $onlineControlUsers = User::where('online', true)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->count();
        $onlineWebCount = $webSessions
            ->filter(fn ($s) => $s->last_active_at && $s->last_active_at >= $onlineCutoff->toDateTimeString())
            ->count();
        $onlineUsersCount = max($onlineControlUsers, $onlineWebCount);
        $suspendedUsersCount = User::where('status', 'suspended')->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))->count();

        // Live HTTP uptime check paralel untuk tenant yang memiliki custom_domain
        $uptimeResults = $this->checkTenantsHttpUptime($tenants);

        $tenantRows = $tenants->map(function (Tenant $t) use ($activities, $tokensByUser, $onlineWebByTenant, $webByTenant, $onlineCutoff, $uptimeResults) {
            $sub = $t->currentSubscription;
            $latestActivity = $activities->firstWhere('tenant_id', $t->id);
            $tenantWebSessions = $webByTenant->get($t->id, collect());
            $tenantOnlineWeb = $onlineWebByTenant->get($t->id, collect());

            $controlOnline = $t->users->filter(fn ($u) => (bool) $u->online || ($u->last_active_at && $u->last_active_at->gte($onlineCutoff)))->count();
            $onlineCount = max($controlOnline, $tenantOnlineWeb->count());
            $suspendedCount = $t->users->where('status', 'suspended')->count();
            $activeTokensCount = $t->users->sum(fn ($u) => (int) ($tokensByUser[$u->id] ?? 0)) + $tenantWebSessions->count();
            $subExpired = $sub && $sub->ends_at && $sub->ends_at->isPast();
            $tenantSecurityAlerts = $activities
                ->where('tenant_id', $t->id)
                ->whereIn('action', ['LOGIN_FAILED', 'LOGIN_BLOCKED_SUSPENDED', 'DESA_LOGIN_FAILED', 'DESA_LOGIN_LOCKED'])
                ->count();

            $kadesName = $t->kades_name ?: ($t->desa?->nama_kades ?: '-');
            $contactEmail = $t->contact_email ?: ($t->desa?->email_desa ?: '-');
            $onboardingReady = ($kadesName !== '-' && $contactEmail !== '-' && $t->users->count() > 0);

            $lastWebSeen = $tenantWebSessions->max('last_active_at');
            $lastSeenAt = $lastWebSeen ?: $latestActivity?->created_at?->toIso8601String();

            $securityStatus = ($suspendedCount > 0 || $subExpired || $tenantSecurityAlerts > 0 || $t->status === 'suspended')
                ? 'perlu_perhatian'
                : 'aman';

            $uptime = $uptimeResults[$t->id] ?? [
                'http_status'      => 'unconfigured',
                'http_code'        => null,
                'response_time_ms' => null,
                'endpoint_url'     => null,
            ];

            return [
                'id'                    => $t->id,
                'code'                  => $t->code,
                'name'                  => $t->name,
                'kades_name'            => $kadesName,
                'contact_person'        => $t->contact_person ?: '-',
                'contact_email'         => $contactEmail,
                'contact_phone'         => $t->contact_phone ?: ($t->desa?->telepon_desa ?: '-'),
                'district'              => $t->district ?: '-',
                'regency'               => $t->regency ?: '-',
                'province'              => $t->province ?: '-',
                'address'               => $t->address ?: '-',
                'subdomain'             => $t->subdomain,
                'custom_domain'         => $t->custom_domain,
                'status'                => $t->status,
                'plan_name'             => $sub?->plan?->name ?? 'Belum Ada Paket',
                'subscription_status'   => $sub?->status ?? 'none',
                'subscription_expired'  => $subExpired,
                'invoice_number'        => $sub?->invoice_number ?? '-',
                'modules_active_count'  => $t->modules->count(),
                'onboarding_ready'      => $onboardingReady,
                'last_seen_at'          => $lastSeenAt,
                'users_count'           => $t->users->count(),
                'online_users_count'    => $onlineCount,
                'web_sessions_count'    => $tenantWebSessions->count(),
                'suspended_users_count' => $suspendedCount,
                'active_tokens_count'   => $activeTokensCount,
                'security_alerts_count' => $tenantSecurityAlerts,
                'security_status'       => $securityStatus,
                'http_status'           => $uptime['http_status'],
                'http_code'             => $uptime['http_code'],
                'response_time_ms'      => $uptime['response_time_ms'],
                'endpoint_url'          => $uptime['endpoint_url'],
                'users'                 => $t->users->map(function ($u) use ($tokensByUser, $tenantWebSessions, $onlineCutoff) {
                    $webForUser = $tenantWebSessions->filter(fn ($ws) => $ws->control_user_id === $u->id || ($ws->user_email && $ws->user_email === $u->email));
                    $webOnline = $webForUser->contains(fn ($ws) => $ws->last_active_at && $ws->last_active_at >= $onlineCutoff->toDateTimeString());
                    $isOnline = (bool) $u->online || $webOnline || ($u->last_active_at && $u->last_active_at->gte($onlineCutoff));

                    return [
                        'id'                  => $u->id,
                        'name'                => $u->name,
                        'email'               => $u->email,
                        'role'                => $u->role,
                        'status'              => $u->status ?? 'active',
                        'online'              => $isOnline,
                        'last_active_at'      => $webForUser->max('last_active_at') ?: $u->last_active_at?->toIso8601String(),
                        'active_tokens_count' => (int) ($tokensByUser[$u->id] ?? 0) + $webForUser->count(),
                    ];
                })->values(),
                'last_activity_action'  => $latestActivity?->action,
                'last_activity_desc'    => $latestActivity?->description,
                'last_activity_at'      => $latestActivity?->created_at?->toIso8601String(),
            ];
        })->values();

        $unifiedSessions = collect()
            ->merge($tokenRows->map(fn ($tok) => [
                'uid'          => 'api-' . $tok->id,
                'session_type' => 'api_token',
                'session_id'   => $tok->id,
                'user_id'      => $tok->user_id,
                'user_name'    => $tok->user_name,
                'user_email'   => $tok->user_email,
                'user_role'    => $tok->user_role,
                'tenant_id'    => $tok->tenant_id,
                'tenant_name'  => $tok->tenant_name ?? 'Platform Pusat',
                'label'        => 'API Token (' . ($tok->token_name ?: 'SSO') . ')',
                'ip_address'   => null,
                'last_used_at' => $tok->last_used_at ?: $tok->created_at,
                'is_online'    => $tok->last_used_at && $tok->last_used_at >= $onlineCutoff->toDateTimeString(),
            ]))
            ->merge($webSessions->map(fn ($ws) => [
                'uid'          => 'web-' . $ws->id,
                'session_type' => 'desa_web',
                'session_id'   => $ws->id,
                'user_id'      => $ws->control_user_id,
                'user_name'    => $ws->user_name,
                'user_email'   => $ws->user_email ?: ('Guard ' . $ws->guard_name),
                'user_role'    => $ws->user_role,
                'tenant_id'    => $ws->tenant_id,
                'tenant_name'  => $ws->tenant_name ?? ('Tenant #' . $ws->tenant_id),
                'label'        => 'Desa Terpadu (' . $ws->guard_name . ')',
                'ip_address'   => $ws->ip_address,
                'last_used_at' => $ws->last_active_at,
                'is_online'    => $ws->last_active_at && $ws->last_active_at >= $onlineCutoff->toDateTimeString(),
            ]))
            ->sortByDesc('last_used_at')
            ->values();

        return response()->json([
            'success' => true,
            'data'    => [
                'summary' => [
                    'total_tenants'       => $allTenantsCount,
                    'active_tenants'      => $activeTenantsCount,
                    'suspended_tenants'   => $suspendedTenantsCount,
                    'total_users'         => $totalUsersCount,
                    'online_users'        => $onlineUsersCount,
                    'suspended_users'     => $suspendedUsersCount,
                    'active_tokens'       => $unifiedSessions->count(),
                    'security_alerts_24h' => $securityAlerts24h,
                    'failed_jobs'         => $failedJobsCount,
                    'total_activities'    => SystemActivity::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))->count(),
                ],
                'tenants'         => $tenantRows,
                'active_sessions' => $unifiedSessions,
                'activities'      => $activities->map(function ($a) use ($securityActions) {
                    $severity = match (true) {
                        in_array($a->action, ['LOGIN_BLOCKED_SUSPENDED', 'DESA_LOGIN_LOCKED', 'SUSPEND_USER', 'DELETE_TENANT', 'FORCE_LOGOUT_TENANT']) => 'danger',
                        in_array($a->action, ['LOGIN_FAILED', 'DESA_LOGIN_FAILED', 'FORCE_LOGOUT_USER', 'REVOKE_WEB_SESSION', 'UPDATE_TENANT_STATUS', 'CHANGE_PASSWORD']) => 'warning',
                        default => 'info',
                    };

                    return [
                        'id'          => $a->id,
                        'tenant_id'   => $a->tenant_id,
                        'tenant_name' => $a->tenant?->name ?? 'Platform Pusat',
                        'user_name'   => $a->user?->name ?? ($a->payload['actor_name'] ?? 'System'),
                        'action'      => $a->action,
                        'description' => $a->description,
                        'ip_address'  => $a->ip_address,
                        'user_agent'  => $a->user_agent,
                        'severity'    => $severity,
                        'is_security' => in_array($a->action, $securityActions) || str_contains($a->action, 'LOGIN') || str_contains($a->action, 'PASSWORD'),
                        'created_at'  => $a->created_at?->toIso8601String(),
                    ];
                })->values(),
            ],
        ]);
    }

    public function toggleUserStatus(Request $request, int $userId): JsonResponse
    {
        $target = User::findOrFail($userId);

        if ($target->id === auth()->id() || $target->role === 'superadmin') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak diizinkan menangguhkan akun Super Admin.',
            ], 403);
        }

        $nextStatus = $target->status === 'suspended' ? 'active' : 'suspended';
        $target->status = $nextStatus;

        if ($nextStatus === 'suspended') {
            $target->online = false;
            DB::connection('control')
                ->table('personal_access_tokens')
                ->where('tokenable_type', User::class)
                ->where('tokenable_id', $target->id)
                ->delete();

            if (Schema::connection('control')->hasTable('tenant_sessions')) {
                DB::connection('control')
                    ->table('tenant_sessions')
                    ->where(function ($q) use ($target) {
                        $q->where('control_user_id', $target->id);
                        if ($target->email) {
                            $q->orWhere('user_email', $target->email);
                        }
                    })
                    ->whereNull('revoked_at')
                    ->update(['revoked_at' => now(), 'updated_at' => now()]);
            }
        }

        $target->save();

        SystemActivity::log(
            $nextStatus === 'suspended' ? 'SUSPEND_USER' : 'ACTIVATE_USER',
            ($nextStatus === 'suspended' ? 'Menangguhkan & mencabut sesi user: ' : 'Mengaktifkan kembali user: ') . "{$target->name} ({$target->email})",
            userId: auth()->id(),
            tenantId: $target->tenant_id,
            subjectType: User::class,
            subjectId: $target->id
        );

        return response()->json([
            'success' => true,
            'message' => "Status user {$target->name} diubah menjadi {$nextStatus}.",
            'data'    => ['status' => $nextStatus],
        ]);
    }

    public function forceLogoutUser(int $userId): JsonResponse
    {
        $target = User::findOrFail($userId);

        if ($target->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Gunakan menu logout untuk keluar dari sesi Anda sendiri.',
            ], 422);
        }

        $revoked = DB::connection('control')
            ->table('personal_access_tokens')
            ->where('tokenable_type', User::class)
            ->where('tokenable_id', $target->id)
            ->delete();

        $webRevoked = 0;
        if (Schema::connection('control')->hasTable('tenant_sessions')) {
            $webRevoked = DB::connection('control')
                ->table('tenant_sessions')
                ->where(function ($q) use ($target) {
                    $q->where('control_user_id', $target->id);
                    if ($target->email) {
                        $q->orWhere('user_email', $target->email);
                    }
                })
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now(), 'updated_at' => now()]);
        }

        $target->update(['online' => false]);

        $totalRevoked = $revoked + $webRevoked;
        SystemActivity::log(
            'FORCE_LOGOUT_USER',
            "Memutus paksa sesi user {$target->name} ({$target->email}) — {$totalRevoked} sesi dicabut",
            userId: auth()->id(),
            tenantId: $target->tenant_id,
            subjectType: User::class,
            subjectId: $target->id
        );

        return response()->json([
            'success' => true,
            'message' => "Sesi {$target->name} berhasil diputus ({$totalRevoked} sesi dicabut).",
        ]);
    }

    public function forceLogoutTenant(int $tenantId): JsonResponse
    {
        $tenant = Tenant::findOrFail($tenantId);
        $userIds = User::where('tenant_id', $tenant->id)->pluck('id');

        $revoked = 0;
        if ($userIds->isNotEmpty()) {
            $revoked = DB::connection('control')
                ->table('personal_access_tokens')
                ->where('tokenable_type', User::class)
                ->whereIn('tokenable_id', $userIds)
                ->delete();

            User::whereIn('id', $userIds)->update(['online' => false]);
        }

        $webRevoked = 0;
        if (Schema::connection('control')->hasTable('tenant_sessions')) {
            $webRevoked = DB::connection('control')
                ->table('tenant_sessions')
                ->where('tenant_id', $tenant->id)
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now(), 'updated_at' => now()]);
        }

        $totalRevoked = $revoked + $webRevoked;
        SystemActivity::log(
            'FORCE_LOGOUT_TENANT',
            "Memutus paksa seluruh sesi tenant {$tenant->name} ({$totalRevoked} sesi dicabut)",
            userId: auth()->id(),
            tenantId: $tenant->id,
            subjectType: Tenant::class,
            subjectId: $tenant->id
        );

        return response()->json([
            'success' => true,
            'message' => "Seluruh sesi aktif pada {$tenant->name} berhasil diputus ({$totalRevoked} sesi dicabut).",
        ]);
    }

    public function revokeWebSession(int $sessionId): JsonResponse
    {
        if (!Schema::connection('control')->hasTable('tenant_sessions')) {
            return response()->json(['success' => false, 'message' => 'Tabel sesi tidak tersedia.'], 404);
        }

        $session = DB::connection('control')->table('tenant_sessions')->where('id', $sessionId)->first();
        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Sesi tidak ditemukan.'], 404);
        }

        DB::connection('control')
            ->table('tenant_sessions')
            ->where('id', $sessionId)
            ->update(['revoked_at' => now(), 'updated_at' => now()]);

        if ($session->control_user_id) {
            User::where('id', $session->control_user_id)->update(['online' => false]);
        }

        SystemActivity::log(
            'REVOKE_WEB_SESSION',
            "Mencabut sesi web {$session->user_name} ({$session->user_role}) pada aplikasi desa",
            userId: auth()->id(),
            tenantId: $session->tenant_id
        );

        return response()->json([
            'success' => true,
            'message' => "Sesi {$session->user_name} berhasil dicabut.",
        ]);
    }

    public function failedJobs(): JsonResponse
    {
        $jobs = DB::connection('control')
            ->table('failed_jobs')
            ->orderByDesc('failed_at')
            ->limit(30)
            ->get(['id', 'uuid', 'connection', 'queue', 'exception', 'failed_at'])
            ->map(fn ($j) => [
                'id'        => $j->id,
                'uuid'      => $j->uuid,
                'queue'     => $j->queue,
                'exception' => \Illuminate\Support\Str::limit((string) $j->exception, 180),
                'failed_at' => $j->failed_at,
            ]);

        return response()->json(['success' => true, 'data' => $jobs]);
    }

    public function retryFailedJob(int $id): JsonResponse
    {
        $job = DB::connection('control')->table('failed_jobs')->where('id', $id)->first();
        if (!$job) {
            return response()->json(['success' => false, 'message' => 'Failed job tidak ditemukan.'], 404);
        }

        \Illuminate\Support\Facades\Artisan::call('queue:retry', ['id' => [$job->uuid]]);
        SystemActivity::log('RETRY_FAILED_JOB', "Menjalankan ulang failed job #{$id} ({$job->queue})", userId: auth()->id());

        return response()->json(['success' => true, 'message' => "Job #{$id} berhasil dimasukkan kembali ke antrean."]);
    }

    public function deleteFailedJob(int $id): JsonResponse
    {
        $deleted = DB::connection('control')->table('failed_jobs')->where('id', $id)->delete();
        if (!$deleted) {
            return response()->json(['success' => false, 'message' => 'Failed job tidak ditemukan.'], 404);
        }

        return response()->json(['success' => true, 'message' => "Failed job #{$id} dihapus."]);
    }

    /**
     * Cek HTTP uptime secara paralel untuk tenant yang memiliki custom_domain.
     */
    protected function checkTenantsHttpUptime($tenants): array
    {
        $targets = [];
        foreach ($tenants as $t) {
            $domain = trim((string) ($t->custom_domain ?? ''));
            if ($domain !== '') {
                $base = preg_match('/^https?:\/\//i', $domain) ? $domain : 'https://' . $domain;
                $targets[$t->id] = rtrim($base, '/');
            }
        }

        if ($targets === []) {
            return [];
        }

        $startedAt = [];
        $responses = Http::pool(function ($pool) use ($targets, &$startedAt) {
            foreach ($targets as $id => $baseUrl) {
                $startedAt[$id] = microtime(true);
                $pool->as((string) $id)
                    ->timeout(2)
                    ->connectTimeout(1.5)
                    ->withoutVerifying()
                    ->get($baseUrl . '/up');
            }
        });

        $results = [];
        foreach ($targets as $id => $baseUrl) {
            $res = $responses[(string) $id] ?? null;
            $elapsedMs = isset($startedAt[$id]) ? (int) round((microtime(true) - $startedAt[$id]) * 1000) : null;

            if ($res instanceof Response) {
                $code = $res->status();
                $results[$id] = [
                    'http_status'      => ($code >= 200 && $code < 400) ? 'online' : 'offline',
                    'http_code'        => $code,
                    'response_time_ms' => $elapsedMs,
                    'endpoint_url'     => $baseUrl,
                ];
            } else {
                $results[$id] = [
                    'http_status'      => 'offline',
                    'http_code'        => null,
                    'response_time_ms' => $elapsedMs,
                    'endpoint_url'     => $baseUrl,
                ];
            }
        }

        return $results;
    }
}
