<?php

namespace App\Http\Controllers\DataWarga\Concerns;

use Illuminate\Support\Facades\Auth;

trait ResolvesWargaRoleContext
{
    /**
     * Hanya Staf Desa berizin yang diizinkan mengelola Data Warga; role lain bersifat read-only.
     */
    protected function isWargaReadOnly(): bool
    {
        if (Auth::guard('admin')->check()) {
            return false;
        }
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['staf_desa', 'admin'], true)) {
            return true;
        }
        if ($user->role === 'admin') {
            return false;
        }

        return !$user->hasAnyStaffPermission([
            'warga_data.create',
            'warga_data.edit',
            'warga_data.delete',
            'warga_data.pindah',
            'warga_upload.upload',
            'warga_upload.import',
        ]);
    }

    protected function canWargaPermission(string $permission): bool
    {
        if (Auth::guard('admin')->check()) {
            return in_array($permission, [
                'warga_data.view', 'warga_data.create', 'warga_data.edit',
                'warga_data.export', 'warga_upload.view', 'warga_upload.upload', 'warga_upload.import',
            ], true);
        }
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        if ($user->role === 'admin') {
            return in_array($permission, [
                'warga_data.view', 'warga_data.create', 'warga_data.edit',
                'warga_data.export', 'warga_upload.view', 'warga_upload.upload', 'warga_upload.import',
            ], true);
        }

        if ($user->role !== 'staf_desa') {
            return $permission === 'warga_data.export';
        }

        return $user->hasStaffPermission($permission);
    }

    protected function wargaRoutePrefix(): string
    {
        if (Auth::guard('admin')->check() || Auth::user()?->role === 'admin') {
            return 'admin.warga';
        }
        return Auth::user()?->role === 'staf_desa' ? 'staf.warga' : 'admin.warga';
    }

    protected function abortIfWargaReadOnly(): void
    {
        if (Auth::guard('admin')->check() || Auth::user()?->role === 'admin') {
            return;
        }
        if (Auth::user()?->role !== 'staf_desa') {
            abort(403, 'Pengelolaan Data Warga hanya dapat dilakukan oleh Staf Desa atau Admin.');
        }
    }

    protected function authorizeWargaAction(string $permission): void
    {
        $this->abortIfWargaReadOnly();

        if (Auth::guard('admin')->check() || Auth::user()?->role === 'admin') {
            return;
        }

        if (!Auth::user()?->hasStaffPermission($permission)) {
            abort(403, 'Anda tidak memiliki hak akses untuk melakukan aksi ini.');
        }
    }
}
