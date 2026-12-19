<?php

namespace App\Services;

use App\Models\AdminUser;
use App\Models\ControlTenant;
use App\Models\ControlUser;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\TandaTangan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ControlSyncService
{
    public function isControlAvailable(): bool
    {
        try {
            $schema = Schema::connection('control');

            return $schema->hasTable('tenants') && $schema->hasTable('users');
        } catch (Throwable) {
            return false;
        }
    }

    public function resolveTenant(?int $tenantId = null): ?ControlTenant
    {
        if (!$this->isControlAvailable()) {
            return null;
        }

        $sessionTenantId = null;
        try {
            if (request()->hasSession()) {
                $sessionTenantId = request()->session()->get('active_tenant_id');
            }
        } catch (Throwable) {
            $sessionTenantId = null;
        }

        $authTenantId = null;
        try {
            $adminUser = Auth::guard('admin')->user();
            if ($adminUser) {
                $authTenantId = $adminUser->tenant_id
                    ?: (!empty($adminUser->email) ? ControlUser::where('email', $adminUser->email)->value('tenant_id') : null);
            }
        } catch (Throwable) {
            $authTenantId = null;
        }

        $targetId = $tenantId
            ?? $sessionTenantId
            ?? $authTenantId
            ?? PortalSetting::query()->value('tenant_id')
            ?? AdminUser::query()->whereNotNull('tenant_id')->value('tenant_id');

        if ($targetId) {
            $found = ControlTenant::find($targetId);
            if ($found) {
                return $found;
            }
        }

        // Cocokkan berdasarkan host request atau APP_URL (custom_domain / subdomain)
        try {
            $host = strtolower((string) (request()->getHost() ?: parse_url((string) config('app.url'), PHP_URL_HOST)));
            if ($host !== '' && !in_array($host, ['localhost', '127.0.0.1'], true)) {
                $firstLabel = explode('.', $host)[0] ?? '';
                $byHost = ControlTenant::query()
                    ->where('custom_domain', $host)
                    ->when($firstLabel !== '', fn ($q) => $q->orWhere('subdomain', $firstLabel))
                    ->first();
                if ($byHost) {
                    return $byHost;
                }
            }
        } catch (Throwable) {
            // Abaikan jika di luar konteks HTTP
        }

        return ControlTenant::query()
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Tarik & sinkronkan data Akun Operator, Nama Kepala Desa, dan Nama Desa
     * dari database sid_control (admin_controllers) ke desa_terpadu.
     * Jika sid_control tidak tersedia / tenant belum tertaut, kembalikan fallback 'Unknown'.
     */
    public function syncFromControl(?int $tenantId = null): array
    {
        $tenant = $this->resolveTenant($tenantId);

        if (!$tenant) {
            return [
                'status'              => 'unknown',
                'linked'              => false,
                'tenant_id'           => null,
                'nama_desa'           => 'Unknown',
                'nama_kepala_desa'    => 'Unknown',
                'operator_name'       => 'Unknown',
                'operator_email'      => 'Unknown',
                'plan_name'           => 'Unknown',
                'subscription_status' => 'Unknown',
                'invoice_number'      => 'Unknown',
            ];
        }

        $namaDesa = trim((string) ($tenant->name ?? ''));
        $namaKades = trim((string) ($tenant->kades_name ?? ''));

        // 1. Sinkronkan Nama Desa & relasi tenant_id ke PortalSetting
        $portal = PortalSetting::getSettings();
        $portalUpdates = ['tenant_id' => $tenant->id];
        if ($namaDesa !== '') {
            $portalUpdates['nama_desa'] = $namaDesa;
        }
        $portal->update($portalUpdates);

        // 2. Sinkronkan Nama Kepala Desa ke PerangkatDesa (pimpinan), TandaTangan, dan akun kepala_desa
        if ($namaKades !== '') {
            $kadesPerangkat = PerangkatDesa::where('kelompok', PerangkatDesa::KELOMPOK_PIMPINAN)->first();
            if ($kadesPerangkat) {
                $kadesPerangkat->update(['nama_pegawai' => $namaKades]);
            }

            $ttd = TandaTangan::first();
            if ($ttd) {
                $ttd->update(['nama' => $namaKades]);
            }

            User::where('role', 'kepala_desa')->update(['name' => $namaKades]);
        }

        // 3. Sinkronkan Akun Operator dari sid_control.users -> sistem_desa_admin.admins
        $operator = null;
        if ($tenant->id_user) {
            $operator = ControlUser::find($tenant->id_user);
        }
        if (!$operator) {
            $operator = ControlUser::where('tenant_id', $tenant->id)
                ->orderBy('id')
                ->first();
        }

        if ($operator && $operator->email) {
            $adminData = [
                'tenant_id' => $tenant->id,
                'name'      => $operator->name ?: ($namaDesa !== '' ? 'Operator ' . $namaDesa : 'Operator Desa'),
                'email'     => $operator->email,
                'role'      => 'admin',
            ];

            $existingAdmin = AdminUser::where('tenant_id', $tenant->id)
                ->orWhere('email', $operator->email)
                ->first();

            if ($existingAdmin) {
                $existingAdmin->fill($adminData);
                $existingAdmin->save();
                if (!empty($operator->password)) {
                    DB::connection('mysql_admin')->table('admins')
                        ->where('id_admin', $existingAdmin->id_admin)
                        ->update(['password' => $operator->password]);
                }
            } else {
                $admin = AdminUser::create(array_merge($adminData, [
                    'password' => $operator->password ?: 'password',
                ]));
                if (!empty($operator->password)) {
                    DB::connection('mysql_admin')->table('admins')
                        ->where('id_admin', $admin->id_admin)
                        ->update(['password' => $operator->password]);
                }
            }
        }

        $sub = null;
        try {
            if (Schema::connection('control')->hasTable('subscriptions')) {
                $sub = $tenant->currentSubscription()->with('plan')->first();
            }
        } catch (Throwable) {
            $sub = null;
        }

        return [
            'status'              => 'synced',
            'linked'              => true,
            'tenant_id'           => $tenant->id,
            'nama_desa'           => $namaDesa !== '' ? $namaDesa : 'Unknown',
            'nama_kepala_desa'    => $namaKades !== '' ? $namaKades : 'Unknown',
            'operator_name'       => $operator?->name ?: 'Unknown',
            'operator_email'      => $operator?->email ?: 'Unknown',
            'plan_name'           => $sub?->plan?->name ?: 'Unknown',
            'subscription_status' => $sub?->status ?: 'Unknown',
            'invoice_number'      => $sub?->invoice_number ?: 'Unknown',
        ];
    }

    /**
     * Dorong pembaruan Nama Desa, Nama Kepala Desa, atau Akun Operator
     * kembali ke database sid_control (admin_controllers) agar tetap sinkron dua arah.
     */
    public function pushToControl(?int $tenantId = null, array $changes = []): bool
    {
        $tenant = $this->resolveTenant($tenantId);
        if (!$tenant) {
            return false;
        }

        $tenantUpdates = [];
        if (array_key_exists('nama_desa', $changes) && trim((string) $changes['nama_desa']) !== '') {
            $tenantUpdates['name'] = trim((string) $changes['nama_desa']);
        }
        if (array_key_exists('kades_name', $changes) && trim((string) $changes['kades_name']) !== '') {
            $tenantUpdates['kades_name'] = trim((string) $changes['kades_name']);
        }

        if (!empty($tenantUpdates)) {
            $tenant->update($tenantUpdates);
        }

        if (isset($changes['operator']) && is_array($changes['operator'])) {
            $opUpdates = array_filter([
                'name'  => $changes['operator']['name'] ?? null,
                'email' => $changes['operator']['email'] ?? null,
            ], fn ($v) => $v !== null && trim((string) $v) !== '');

            if (!empty($opUpdates)) {
                $controlUser = $tenant->id_user
                    ? ControlUser::find($tenant->id_user)
                    : ControlUser::where('tenant_id', $tenant->id)->first();

                if ($controlUser) {
                    $controlUser->update($opUpdates);
                }
            }
        }

        return true;
    }

    /**
     * Ringkasan status relasi saat ini untuk ditampilkan di UI/testing.
     */
    public function statusSummary(): array
    {
        $portal = PortalSetting::getSettings();
        $tenant = $portal->tenant_id ? $this->resolveTenant((int) $portal->tenant_id) : null;

        if (!$tenant) {
            return [
                'linked'              => false,
                'tenant_id'           => null,
                'label'               => 'Unknown',
                'status'              => 'unknown',
                'nama_desa'           => $portal->nama_desa ?: 'Unknown',
                'nama_kepala_desa'    => PerangkatDesa::where('kelompok', PerangkatDesa::KELOMPOK_PIMPINAN)->value('nama_pegawai') ?: 'Unknown',
                'operator_email'      => AdminUser::query()->value('email') ?: 'Unknown',
                'plan_name'           => 'Unknown',
                'subscription_status' => 'Unknown',
                'invoice_number'      => 'Unknown',
            ];
        }

        $operator = $tenant->id_user
            ? ControlUser::find($tenant->id_user)
            : ControlUser::where('tenant_id', $tenant->id)->first();

        $sub = null;
        try {
            if (Schema::connection('control')->hasTable('subscriptions')) {
                $sub = $tenant->currentSubscription()->with('plan')->first();
            }
        } catch (Throwable) {
            $sub = null;
        }

        return [
            'linked'              => true,
            'tenant_id'           => $tenant->id,
            'label'               => 'Tenant #' . $tenant->id,
            'status'              => $tenant->status ?: 'active',
            'nama_desa'           => $tenant->name ?: ($portal->nama_desa ?: 'Unknown'),
            'nama_kepala_desa'    => $tenant->kades_name ?: 'Unknown',
            'operator_email'      => $operator?->email ?: 'Unknown',
            'plan_name'           => $sub?->plan?->name ?: 'Unknown',
            'subscription_status' => $sub?->status ?: 'Unknown',
            'invoice_number'      => $sub?->invoice_number ?: 'Unknown',
        ];
    }

    /**
     * Catat aktivitas dari desa_terpadu ke sid_control.system_activities
     * agar admin_controllers dapat memantau aktivitas desa secara terpusat.
     */
    public function logActivity(
        string $action,
        string $description,
        ?int $tenantId = null,
        ?string $subjectType = null,
        ?int $subjectId = null,
        array $payload = []
    ): void {
        try {
            if (!Schema::connection('control')->hasTable('system_activities')) {
                return;
            }

            $portal = PortalSetting::query()->first();
            $resolvedTenantId = $tenantId ?? $portal?->tenant_id;
            if (!$resolvedTenantId) {
                $resolvedTenantId = $this->resolveTenant()?->id;
            }
            if (!$resolvedTenantId) {
                return;
            }

            $actor = Auth::guard('admin')->user() ?? Auth::guard('web')->user();
            $controlUserId = null;
            if ($actor && !empty($actor->email)) {
                $controlUserId = ControlUser::where('email', $actor->email)->value('id');
            }

            $enrichedPayload = array_merge([
                'source'     => 'desa_terpadu',
                'actor_name' => $actor?->name ?? 'System',
                'actor_role' => $actor?->role ?? 'system',
            ], $payload);

            DB::connection('control')->table('system_activities')->insert([
                'user_id'      => $controlUserId,
                'tenant_id'    => $resolvedTenantId,
                'action'       => $action,
                'description'  => $description,
                'subject_type' => $subjectType,
                'subject_id'   => $subjectId,
                'ip_address'   => request()?->ip(),
                'user_agent'   => request()?->userAgent(),
                'payload'      => json_encode($enrichedPayload, JSON_UNESCAPED_UNICODE),
                'created_at'   => now(),
            ]);
        } catch (Throwable) {
            // Abaikan jika koneksi sid_control tidak tersedia pada mode standalone/testing
        }
    }

    /**
     * Periksa apakah tenant desa diblokir/dinonaktifkan oleh admin_controllers.
     */
    public function getTenantBlockStatus(): ?string
    {
        try {
            if (!$this->isControlAvailable()) {
                return null;
            }

            $tenantId = (request()->hasSession() ? request()->session()->get('active_tenant_id') : null)
                ?? (Auth::guard('admin')->user()?->tenant_id)
                ?? PortalSetting::query()->value('tenant_id');
            if (!$tenantId) {
                return null;
            }

            $tenant = ControlTenant::find($tenantId);
            if (!$tenant) {
                return null;
            }
            if (in_array($tenant->status, ['suspended', 'inactive'], true)) {
                return $tenant->status;
            }
            if (Schema::connection('control')->hasTable('subscriptions')) {
                $sub = $tenant->currentSubscription()->first();
                if ($sub && in_array($sub->status, ['expired', 'cancelled'], true)) {
                    return 'subscription_' . $sub->status;
                }
            }

            return null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Catat atau perbarui heartbeat sesi aktif di sid_control.tenant_sessions,
     * sekaligus periksa apakah sesi atau akun pengguna dicabut/ditangguhkan oleh admin_controllers.
     *
     * @return bool false jika sesi dicabut atau akun ditangguhkan (harus force logout), true jika aman
     */
    public function syncSessionHeartbeat(\Illuminate\Http\Request $request, bool $force = false): bool
    {
        try {
            $guard = null;
            $actor = null;
            if (Auth::guard('admin')->check()) {
                $guard = 'admin';
                $actor = Auth::guard('admin')->user();
            } elseif (Auth::guard('web')->check()) {
                $guard = 'web';
                $actor = Auth::guard('web')->user();
            }

            if (!$actor || !$guard) {
                return true;
            }

            if (!Schema::connection('control')->hasTable('tenant_sessions')) {
                return true;
            }

            $sessionId = $request->session()->getId();
            if ($sessionId === '') {
                return true;
            }

            // Cek apakah sesi sudah dicabut oleh Super Admin
            $existing = DB::connection('control')
                ->table('tenant_sessions')
                ->where('session_id', $sessionId)
                ->where('guard_name', $guard)
                ->first();

            if ($existing && $existing->revoked_at !== null) {
                return false;
            }

            $controlUser = null;
            if (!empty($actor->email)) {
                $controlUser = ControlUser::where('email', $actor->email)->first();
                if ($controlUser && $controlUser->status === 'suspended') {
                    return false;
                }
            }

            $lastPing = (int) $request->session()->get('_control_heartbeat_at', 0);
            if (!$force && $existing && (now()->timestamp - $lastPing) < 45) {
                return true;
            }

            $resolvedTenantId = PortalSetting::query()->value('tenant_id')
                ?? ($actor->tenant_id ?? null)
                ?? $this->resolveTenant()?->id;

            if (!$resolvedTenantId) {
                return true;
            }

            $localUserId = $actor->getKey();
            $role = $actor->role ?? $guard;
            $now = now();

            DB::connection('control')->table('tenant_sessions')->updateOrInsert(
                [
                    'session_id' => $sessionId,
                    'guard_name' => $guard,
                ],
                [
                    'tenant_id'       => $resolvedTenantId,
                    'control_user_id' => $controlUser?->id,
                    'local_user_id'   => is_numeric($localUserId) ? (int) $localUserId : null,
                    'user_name'       => (string) ($actor->name ?? 'Pengguna Desa'),
                    'user_email'      => !empty($actor->email) ? (string) $actor->email : null,
                    'user_role'       => (string) $role,
                    'ip_address'      => $request->ip(),
                    'user_agent'      => substr((string) $request->userAgent(), 0, 500),
                    'last_active_at'  => $now,
                    'revoked_at'      => null,
                    'updated_at'      => $now,
                    'created_at'      => $existing?->created_at ?? $now,
                ]
            );

            if ($controlUser) {
                DB::connection('control')->table('users')
                    ->where('id', $controlUser->id)
                    ->update([
                        'online'         => true,
                        'last_active_at' => $now,
                    ]);
            }

            $request->session()->put('_control_heartbeat_at', $now->timestamp);

            return true;
        } catch (Throwable) {
            return true;
        }
    }

    /**
     * Tandai sesi saat ini sebagai berakhir di sid_control.tenant_sessions saat logout.
     */
    public function revokeCurrentSession(\Illuminate\Http\Request $request): void
    {
        try {
            if (!Schema::connection('control')->hasTable('tenant_sessions')) {
                return;
            }

            $sessionId = $request->session()->getId();
            if ($sessionId === '') {
                return;
            }

            $sessions = DB::connection('control')
                ->table('tenant_sessions')
                ->where('session_id', $sessionId)
                ->whereNull('revoked_at')
                ->get();

            if ($sessions->isEmpty()) {
                return;
            }

            DB::connection('control')
                ->table('tenant_sessions')
                ->where('session_id', $sessionId)
                ->update(['revoked_at' => now(), 'updated_at' => now()]);

            foreach ($sessions as $s) {
                if ($s->control_user_id) {
                    $hasOther = DB::connection('control')
                        ->table('tenant_sessions')
                        ->where('control_user_id', $s->control_user_id)
                        ->whereNull('revoked_at')
                        ->where('last_active_at', '>=', now()->subMinutes(5))
                        ->exists();

                    if (!$hasOther) {
                        DB::connection('control')
                            ->table('users')
                            ->where('id', $s->control_user_id)
                            ->update(['online' => false]);
                    }
                }
            }
        } catch (Throwable) {
            // Abaikan jika koneksi control tidak tersedia
        }
    }
}
