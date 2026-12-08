<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Support\Facades\Auth;

trait ResolvesMasterSuratContext
{
    protected function isMasterSuratReadOnly(): bool
    {
        return Auth::user()?->role !== 'staf_desa';
    }

    protected function canMasterSuratAction(string $module, string $action): bool
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'staf_desa') {
            return false;
        }

        return $user->hasStaffPermission("{$module}.{$action}");
    }

    protected function masterSuratRoutePrefix(string $resource): string
    {
        $rolePrefix = match (Auth::user()?->role) {
            'staf_desa'   => 'staf',
            'kepala_desa' => 'kades',
            default       => 'admin',
        };

        return "{$rolePrefix}.{$resource}";
    }

    protected function abortIfMasterSuratReadOnly(): void
    {
        if ($this->isMasterSuratReadOnly()) {
            abort(403, 'Pengelolaan master surat hanya dapat dilakukan oleh Staf Desa.');
        }
    }

    protected function authorizeMasterSuratAction(string $module, string $action): void
    {
        $this->abortIfMasterSuratReadOnly();

        if (!Auth::user()?->hasStaffPermission("{$module}.{$action}")) {
            abort(403, 'Anda tidak memiliki hak akses untuk aksi master surat ini.');
        }
    }
}
