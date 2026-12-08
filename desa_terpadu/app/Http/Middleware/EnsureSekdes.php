<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSekdes
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();

        if (!$user || !$user->isSekdes()) {
            return redirect()->route($user ? $user->homeRouteName() : 'login');
        }

        return $next($request);
    }
}
