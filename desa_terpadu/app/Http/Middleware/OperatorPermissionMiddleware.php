<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OperatorPermissionMiddleware
{
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->role === 'admin') {
            Auth::shouldUse('admin');

            return $next($request);
        }

        $user = Auth::guard('web')->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role === 'staf_desa') {
            Auth::shouldUse('web');

            if ($permission === null || $user->hasStaffPermission($permission)) {
                return $next($request);
            }

            if ($request->isMethod('GET') && !$request->expectsJson()) {
                $fallback = $user->homeRouteName();
                if ($request->routeIs($fallback)) {
                    $fallback = 'staf.no-access';
                }

                return redirect()->route($fallback)
                    ->with('error', 'Anda tidak memiliki hak akses operator untuk halaman tersebut.');
            }

            abort(403, 'Anda tidak memiliki hak akses operator untuk melakukan aksi ini.');
        }

        if ($request->expectsJson()) {
            abort(403, 'Hanya akun operator yang diizinkan.');
        }

        return redirect()->route($user->homeRouteName());
    }
}
