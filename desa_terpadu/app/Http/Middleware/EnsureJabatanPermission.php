<?php

namespace App\Http\Middleware;

use App\Models\AdminUser;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureJabatanPermission
{
    public function handle(Request $request, Closure $next, string $permissionKode): Response
    {
        $user = $request->user('web') ?? $request->user('admin');

        if (!$user) {
            abort(403, 'Silakan masuk terlebih dahulu.');
        }

        // Administrator sistem (guard admin) tidak otomatis menyetujui transaksi keuangan
        if ($user instanceof AdminUser) {
            abort(403, 'Akun administrator sistem tidak memiliki kewenangan jabatan untuk tindakan ini.');
        }

        if ($user instanceof User && $user->hasJabatanPermission($permissionKode)) {
            return $next($request);
        }

        abort(403, "Jabatan Anda tidak memiliki izin: {$permissionKode}");
    }
}
