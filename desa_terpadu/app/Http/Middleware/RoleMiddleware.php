<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($role === 'admin') {
            if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->role === 'admin') {
                Auth::shouldUse('admin');
                return $next($request);
            }

            if (Auth::guard('web')->check()) {
                return $this->redirectWebUser(Auth::guard('web')->user());
            }

            return redirect()->route('login');
        }

        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        if (!Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        $webUser = Auth::guard('web')->user();

        if ($webUser->role !== $role) {
            return $this->redirectWebUser($webUser);
        }

        Auth::shouldUse('web');

        return $next($request);
    }

    private function redirectWebUser($webUser): Response
    {
        $webUser?->loadMissing('perangkat');

        return redirect()->route($webUser ? $webUser->homeRouteName() : 'dashboard');
    }
}
