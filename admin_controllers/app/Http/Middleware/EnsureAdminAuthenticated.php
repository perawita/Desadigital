<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    public function __construct(
        protected JwtService $jwtService
    ) {
    }

    /**
     * Memastikan halaman Laravel Admin dan API Admin hanya dapat diakses
     * dengan JWT yang valid dari endpoint POST /api/v1/login.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = null;
        $tokenFromQuery = $request->query('token') ?? $request->query('jwt');
        $rawToken = $request->bearerToken()
            ?? $request->header('X-Admin-Token')
            ?? $request->header('X-JWT-Token')
            ?? $tokenFromQuery
            ?? $request->cookie('sid_admin_token');

        // Jika ada token dikirim, wajib berupa JWT yang valid dan belum dicabut
        if (!empty($rawToken) && is_string($rawToken)) {
            $user = $this->jwtService->resolveUser($rawToken);
            if (!$user) {
                return $this->unauthorizedResponse($request, 'Token JWT tidak valid, kedaluwarsa, atau telah dicabut.');
            }
        } elseif (app()->runningUnitTests()) {
            // Fallback khusus pengujian otomatis yang memakai actingAsAdmin() tanpa header token
            $user = Auth::user() ?? $request->user('sanctum');
        }

        if (!$user) {
            return $this->unauthorizedResponse($request, 'Akses ditolak. Diperlukan token JWT yang valid dari POST /api/v1/login.');
        }

        $role = strtolower($user->role ?? '');
        if (!in_array($role, ['superadmin', 'admin', 'asisten'])) {
            return $this->forbiddenResponse($request, 'Akses ditolak. Halaman ini hanya dapat diakses oleh Super Admin, Admin, atau Asisten.');
        }

        if (in_array(strtolower($user->status ?? 'active'), ['suspended', 'inactive'])) {
            return $this->forbiddenResponse($request, 'Akun Anda berstatus non-aktif atau ditangguhkan.');
        }

        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);

        // Jika JWT valid dikirim via ?token=... atau ?jwt=..., simpan ke cookie HttpOnly dan bersihkan URL
        if (!empty($tokenFromQuery) && !$request->expectsJson() && !$request->is('api/*')) {
            return redirect($request->url())
                ->withCookie(cookie('sid_admin_token', $tokenFromQuery, 60 * 24, '/', null, false, true, false, 'lax'));
        }

        return $next($request);
    }

    protected function unauthorizedResponse(Request $request, string $message): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 401);
        }

        return response()->view('errors.jwt-required', [
            'statusCode' => 401,
            'title' => 'Akses Wajib Menggunakan JWT Valid',
            'message' => $message,
        ], 401);
    }

    protected function forbiddenResponse(Request $request, string $message): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 403);
        }

        return response()->view('errors.jwt-required', [
            'statusCode' => 403,
            'title' => 'Akses Ditolak (Hak Akses Tidak Memadai)',
            'message' => $message,
        ], 403);
    }
}
