<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckStaffPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = Auth::guard('web')->user();

        if (!$user || $user->role !== 'staf_desa') {
            return redirect()->route($user ? $user->homeRouteName() : 'login');
        }

        if ($user->hasStaffPermission($permission)) {
            return $next($request);
        }

        if ($request->isMethod('GET') && !$request->expectsJson() && !$request->has('action') && !$request->has('ajax')) {
            $fallback = $user->homeRouteName();
            if ($request->routeIs($fallback)) {
                $fallback = 'staf.no-access';
            }

            return redirect()->route($fallback)
                ->with('error', 'Anda tidak memiliki hak akses untuk membuka halaman tersebut.');
        }

        abort(403, 'Anda tidak memiliki hak akses untuk melakukan aksi ini.');
    }
}
