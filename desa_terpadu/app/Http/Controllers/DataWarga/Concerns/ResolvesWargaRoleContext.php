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
        $user = Auth::user();
        if (!$user || $user->role !== 'staf_desa') {
            return true;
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
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        if ($user->role !== 'staf_desa') {
            return $permission === 'warga_data.export';
        }

        return $user->hasStaffPermission($permission);
    }

    protected function wargaRoutePrefix(): string
    {
        return Auth::user()?->role === 'staf_desa' ? 'staf.warga' : 'admin.warga';
    }

    protected function abortIfWargaReadOnly(): void
    {
        if (Auth::user()?->role !== 'staf_desa') {
            abort(403, 'Pengelolaan Data Warga hanya dapat dilakukan oleh Staf Desa.');
        }
    }

    protected function authorizeWargaAction(string $permission): void
    {
        $this->abortIfWargaReadOnly();

        if (!Auth::user()?->hasStaffPermission($permission)) {
            abort(403, 'Anda tidak memiliki hak akses untuk melakukan aksi ini.');
        }
    }
}
