<?php

namespace App\Http\Middleware;

use App\Services\ControlSyncService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckTenantControlStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        $sync = app(ControlSyncService::class);
        $blockStatus = $sync->getTenantBlockStatus();

        if ($blockStatus !== null) {
            return response()->view('errors.tenant-suspended', [
                'status' => $blockStatus,
            ], 503);
        }

        // Idle session timeout (60 menit tanpa aktivitas) untuk sesi login aktif
        $isLoggedIn = Auth::guard('admin')->check() || Auth::guard('web')->check();
        if ($isLoggedIn && $request->hasSession()) {
            $lastTs = (int) $request->session()->get('_last_activity_ts', 0);
            if ($lastTs > 0 && (now()->timestamp - $lastTs) > 3600) {
                $sync->logActivity('DESA_SESSION_IDLE_TIMEOUT', 'Sesi otomatis berakhir karena tidak ada aktivitas selama 60 menit');
                $sync->revokeCurrentSession($request);
                Auth::guard('admin')->logout();
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'identifier' => 'Sesi Anda berakhir otomatis karena tidak ada aktivitas selama 60 menit.',
                ]);
            }
            $request->session()->put('_last_activity_ts', now()->timestamp);
        }

        if (!$sync->syncSessionHeartbeat($request)) {
            if (Auth::guard('admin')->check()) {
                Auth::guard('admin')->logout();
            }
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
            }
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'identifier' => 'Sesi Anda telah diputus atau akun sedang ditangguhkan oleh Administrator Platform.',
            ]);
        }

        return $next($request);
    }
}
