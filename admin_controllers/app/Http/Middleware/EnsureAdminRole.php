<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $role = strtolower((string) ($user?->role ?? ''));

        $allowed = collect($roles)
            ->flatMap(fn ($r) => explode(',', $r))
            ->map(fn ($r) => strtolower(trim($r)))
            ->filter()
            ->all();

        if (empty($allowed) || in_array($role, $allowed, true)) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Peran Anda (' . ($role ?: 'guest') . ') tidak memiliki izin untuk aksi ini.',
            ], 403);
        }

        abort(403, 'Akses ditolak untuk peran Anda.');
    }
}
