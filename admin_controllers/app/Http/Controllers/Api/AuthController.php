<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        protected JwtService $jwtService
    ) {
    }
    /**
     * Endpoint Login Pengguna.
     *
     * Request Parameters:
     * - email (required, email)
     * - password (required, string)
     *
     * Logika Role & Redirection:
     * - Jika Role: 'superadmin' atau 'admin':
     *   Mengembalikan respon success dengan alamat URL halaman admin (/admin).
     *
     * - Jika Role: 'tenant':
     *   Cek URL custom domain atau subdomain desa instansi tenant terkait:
     *   - Jika memiliki custom domain (misal: sukamaju.desa.id) -> respon success dengan URL custom domain.
     *   - Jika menggunakan subdomain (misal: sukamaju) -> respon success dengan URL subdomain (.desadigital.id).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Parameter email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Parameter password wajib diisi.',
        ]);

        // 1. Cari pengguna di tabel users (database sid_control)
        $user = User::where('email', $validated['email'])->first();

        // 2. Verifikasi kredensial
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            SystemActivity::log(
                'LOGIN_FAILED',
                "Percobaan login gagal untuk email {$validated['email']}",
                userId: $user?->id,
                tenantId: $user?->tenant_id,
                subjectType: $user ? User::class : null,
                subjectId: $user?->id,
                payload: ['email' => $validated['email'], 'severity' => 'warning']
            );

            return response()->json([
                'success' => false,
                'message' => 'Email atau password yang Anda masukkan salah.',
            ], 401);
        }

        // 3. Verifikasi status penangguhan akun jika suspended
        if ($user->status === 'suspended') {
            SystemActivity::log(
                'LOGIN_BLOCKED_SUSPENDED',
                "Akses login ditolak untuk akun ditangguhkan: {$user->email}",
                userId: $user->id,
                tenantId: $user->tenant_id,
                subjectType: User::class,
                subjectId: $user->id,
                payload: ['email' => $user->email, 'severity' => 'danger']
            );

            return response()->json([
                'success' => false,
                'message' => 'Akun Anda sedang ditangguhkan. Silakan hubungi Super Administrator.',
            ], 403);
        }

        // 4. Update status online & aktivitas terakhir
        $user->update([
            'online' => true,
            'last_active_at' => now(),
        ]);

        // 5. Terbitkan Token JWT (HS256)
        $token = $this->jwtService->issue($user);

        // 6. Logika percabangan berdasarkan Role Pengguna
        $redirectInfo = $this->resolveRedirectTarget($user);
        $isAdminRole = $redirectInfo['is_admin'];

        // Catat aktivitas log sistem & deteksi IP baru
        $currentIp = $request->ip();
        $hasPriorLogin = SystemActivity::where('user_id', $user->id)
            ->where('action', 'USER_LOGIN')
            ->whereNotNull('ip_address')
            ->exists();
        $knownIp = SystemActivity::where('user_id', $user->id)
            ->where('action', 'USER_LOGIN')
            ->where('ip_address', $currentIp)
            ->exists();

        if ($hasPriorLogin && !$knownIp && $currentIp) {
            SystemActivity::log(
                'LOGIN_NEW_IP',
                "Deteksi login dari IP baru ({$currentIp}) untuk akun {$user->email}",
                userId: $user->id,
                tenantId: $user->tenant_id,
                subjectType: User::class,
                subjectId: $user->id,
                payload: ['ip' => $currentIp, 'severity' => 'warning']
            );
        }

        SystemActivity::log(
            'USER_LOGIN',
            "Pengguna {$user->name} ({$user->email}) berhasil login dengan peran {$user->role}",
            tenantId: $user->tenant_id,
            userId: $user->id,
            subjectType: User::class,
            subjectId: $user->id
        );

        if ($isAdminRole) {
            $adminUrl = $redirectInfo['redirect_url'];

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil sebagai Administrator.',
                'role' => $user->role,
                'token_type' => 'Bearer',
                'token' => $token,
                'jwt' => $token,
                'redirect_url' => $adminUrl,
                'url' => $adminUrl,
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'id_user' => $user->id_user ?? $user->id,
                        'name' => $user->name,
                        'nama_depan' => $user->nama_depan,
                        'nama_belakang' => $user->nama_belakang,
                        'email' => $user->email,
                        'nomer' => $user->nomer,
                        'role' => $user->role,
                        'status' => $user->status,
                        'avatar' => $user->avatar,
                        'online' => true,
                    ],
                    'token_type' => 'Bearer',
                    'token' => $token,
                    'jwt' => $token,
                    'role' => $user->role,
                    'redirect_url' => $adminUrl,
                    'url' => $adminUrl,
                    'tenant' => null,
                ],
            ], 200)->withCookie(
                cookie('sid_admin_token', $token, 60 * 24, '/', null, false, true, false, 'lax')
            );
        }

        $tenant = $redirectInfo['tenant'];
        $targetUrl = $redirectInfo['redirect_url'];
        $targetDomain = $redirectInfo['domain'];
        $domainType = $redirectInfo['domain_type'];
        $subdomain = $redirectInfo['subdomain'];
        $customDomain = $redirectInfo['custom_domain'];

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil sebagai Tenant Desa.',
            'role' => $user->role,
            'token_type' => 'Bearer',
            'token' => $token,
            'jwt' => $token,
            'redirect_url' => $targetUrl,
            'url' => $targetUrl,
            'domain' => $targetDomain,
            'domain_type' => $domainType,
            'subdomain' => $subdomain,
            'custom_domain' => $customDomain,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'id_user' => $user->id_user ?? $user->id,
                    'name' => $user->name,
                    'nama_depan' => $user->nama_depan,
                    'nama_belakang' => $user->nama_belakang,
                    'email' => $user->email,
                    'nomer' => $user->nomer,
                    'role' => $user->role,
                    'status' => $user->status,
                    'avatar' => $user->avatar,
                    'tenant_id' => $tenant?->id ?? $user->tenant_id,
                    'online' => true,
                ],
                'tenant' => $tenant ? [
                    'id' => $tenant->id,
                    'id_tenant' => $tenant->id_tenant ?? $tenant->id,
                    'name' => $tenant->name,
                    'code' => $tenant->code,
                    'subdomain' => $tenant->subdomain,
                    'subdomain_url' => $tenant->subdomain_url,
                    'custom_domain' => $tenant->custom_domain,
                    'custom_domain_url' => $tenant->custom_domain_url,
                    'status' => $tenant->status,
                    'target_url' => $targetUrl,
                ] : null,
                'token_type' => 'Bearer',
                'token' => $token,
                'jwt' => $token,
                'role' => $user->role,
                'redirect_url' => $targetUrl,
                'url' => $targetUrl,
                'domain' => $targetDomain,
                'domain_type' => $domainType,
                'subdomain' => $subdomain,
                'custom_domain' => $customDomain,
            ],
        ], 200)->withoutCookie('sid_admin_token');
    }

    /**
     * Menentukan URL tujuan redirect berdasarkan role user (Admin vs Tenant).
     */
    public function resolveRedirectTarget(User $user): array
    {
        $role = strtolower($user->role ?? 'tenant');
        $isAdminRole = in_array($role, ['superadmin', 'admin', 'asisten']);

        if ($isAdminRole) {
            $adminBaseUrl = rtrim((string) env('ADMIN_URL', 'https://admin.desaku.store'), '/');
            if (!preg_match('#^https?://#i', $adminBaseUrl)) {
                $adminBaseUrl = 'https://' . ltrim($adminBaseUrl, '/');
            }
            $adminPanelUrl = $adminBaseUrl . '/admin';

            return [
                'is_admin' => true,
                'tenant' => null,
                'redirect_url' => $adminPanelUrl,
                'domain' => parse_url($adminPanelUrl, PHP_URL_HOST),
                'domain_type' => 'admin',
                'subdomain' => null,
                'custom_domain' => null,
            ];
        }

        $tenant = $user->tenant ?? Tenant::where('id_user', $user->id)->orWhere('id', $user->tenant_id)->first();

        $targetUrl = null;
        $targetDomain = null;
        $domainType = null;
        $subdomain = null;
        $customDomain = null;

        if ($tenant) {
            $subdomain = $tenant->subdomain;
            $customDomain = $tenant->custom_domain;

            if (!empty($customDomain)) {
                $domainType = 'custom_domain';
                $cleanCustom = preg_replace('#^https?://#i', '', trim($customDomain));
                $cleanCustom = rtrim($cleanCustom, '/');
                $targetDomain = $cleanCustom;
                $targetUrl = (app()->environment('local') && !str_contains($cleanCustom, 'localhost'))
                    ? rtrim((string) env('TENANT_APP_URL', 'http://localhost:8001'), '/')
                    : 'https://' . $cleanCustom;
            } elseif (!empty($subdomain)) {
                $domainType = 'subdomain';
                $cleanSub = strtolower(trim($subdomain));
                if (app()->environment('local')) {
                    $localBase = rtrim((string) env('TENANT_APP_URL', 'http://localhost:8001'), '/');
                    $targetDomain = parse_url($localBase, PHP_URL_HOST) . (parse_url($localBase, PHP_URL_PORT) ? ':' . parse_url($localBase, PHP_URL_PORT) : '');
                    $targetUrl = $localBase;
                } else {
                    $targetDomain = $cleanSub . '.desaku.store';
                    $targetUrl = 'https://' . $targetDomain;
                }
            }
        }

        if (!$targetUrl) {
            $targetUrl = url('/admin');
            $targetDomain = parse_url($targetUrl, PHP_URL_HOST);
            $domainType = 'pending_tenant';
        }

        return [
            'is_admin' => false,
            'tenant' => $tenant,
            'redirect_url' => $targetUrl,
            'domain' => $targetDomain,
            'domain_type' => $domainType,
            'subdomain' => $subdomain,
            'custom_domain' => $customDomain,
        ];
    }

    /**
     * Endpoint Logout (Mencabut JWT & menutup sesi).
     */
    public function logout(Request $request): JsonResponse
    {
        $rawToken = $request->bearerToken()
            ?? $request->header('X-Admin-Token')
            ?? $request->header('X-JWT-Token')
            ?? $request->cookie('sid_admin_token');

        $user = null;

        if (!empty($rawToken) && is_string($rawToken)) {
            $user = $this->jwtService->revoke($rawToken);
        }

        if (!$user) {
            $user = $request->user('sanctum') ?? Auth::user();
            if ($user && method_exists($user, 'currentAccessToken')) {
                $user->currentAccessToken()?->delete();
            }
        }

        if ($user) {
            $user->update(['online' => false]);

            SystemActivity::log(
                'USER_LOGOUT',
                "Pengguna {$user->name} ({$user->email}) berhasil logout.",
                tenantId: $user->tenant_id,
                userId: $user->id,
                subjectType: User::class,
                subjectId: $user->id
            );
        }

        Auth::forgetGuards();

        $frontendUrl = trim((string) env('FRONTEND_URL', 'https://desaku.store'));
        if (!preg_match('#^https?://#i', $frontendUrl)) {
            $frontendUrl = 'https://' . ltrim($frontendUrl, '/');
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil. Token JWT telah dicabut.',
            'redirect_url' => $frontendUrl,
        ])->withoutCookie('sid_admin_token');
    }
}
