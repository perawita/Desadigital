<?php

namespace App\Services;

use App\Models\AdminUser;
use App\Models\ControlTenant;
use App\Models\ControlUser;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\TandaTangan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ControlSyncService
{
    public function isControlAvailable(): bool
    {
        try {
            $schema = Schema::connection('control');

            return $schema->hasTable('tenants') && $schema->hasTable('users');
        } catch (Throwable) {
            return false;
        }
    }

    public function resolveTenant(?int $tenantId = null): ?ControlTenant
    {
        if (!$this->isControlAvailable()) {
            return null;
        }

        $targetId = $tenantId
            ?? PortalSetting::query()->value('tenant_id')
            ?? AdminUser::query()->whereNotNull('tenant_id')->value('tenant_id');

        if ($targetId) {
            $found = ControlTenant::find($targetId);
            if ($found) {
                return $found;
            }
        }

        return ControlTenant::query()
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Tarik & sinkronkan data Akun Operator, Nama Kepala Desa, dan Nama Desa
     * dari database sid_control (admin_controllers) ke desa_terpadu.
     * Jika sid_control tidak tersedia / tenant belum tertaut, kembalikan fallback 'Unknown'.
     */
    public function syncFromControl(?int $tenantId = null): array
    {
        $tenant = $this->resolveTenant($tenantId);

        if (!$tenant) {
            return [
                'status'           => 'unknown',
                'linked'           => false,
                'tenant_id'        => null,
                'nama_desa'        => 'Unknown',
                'nama_kepala_desa' => 'Unknown',
                'operator_name'    => 'Unknown',
                'operator_email'   => 'Unknown',
            ];
        }

        $namaDesa = trim((string) ($tenant->name ?? ''));
        $namaKades = trim((string) ($tenant->kades_name ?? ''));

        // 1. Sinkronkan Nama Desa & relasi tenant_id ke PortalSetting
        $portal = PortalSetting::getSettings();
        $portalUpdates = ['tenant_id' => $tenant->id];
        if ($namaDesa !== '') {
            $portalUpdates['nama_desa'] = $namaDesa;
        }
        $portal->update($portalUpdates);

        // 2. Sinkronkan Nama Kepala Desa ke PerangkatDesa (pimpinan), TandaTangan, dan akun kepala_desa
        if ($namaKades !== '') {
            $kadesPerangkat = PerangkatDesa::where('kelompok', PerangkatDesa::KELOMPOK_PIMPINAN)->first();
            if ($kadesPerangkat) {
                $kadesPerangkat->update(['nama_pegawai' => $namaKades]);
            }

            $ttd = TandaTangan::first();
            if ($ttd) {
                $ttd->update(['nama' => $namaKades]);
            }

            User::where('role', 'kepala_desa')->update(['name' => $namaKades]);
        }

        // 3. Sinkronkan Akun Operator dari sid_control.users -> sistem_desa_admin.admins
        $operator = null;
        if ($tenant->id_user) {
            $operator = ControlUser::find($tenant->id_user);
        }
        if (!$operator) {
            $operator = ControlUser::where('tenant_id', $tenant->id)
                ->orderBy('id')
                ->first();
        }

        if ($operator && $operator->email) {
            $adminData = [
                'tenant_id' => $tenant->id,
                'name'      => $operator->name ?: ($namaDesa !== '' ? 'Operator ' . $namaDesa : 'Operator Desa'),
                'email'     => $operator->email,
                'role'      => 'admin',
            ];

            $existingAdmin = AdminUser::where('tenant_id', $tenant->id)
                ->orWhere('email', $operator->email)
                ->first();

            if ($existingAdmin) {
                $existingAdmin->fill($adminData);
                $existingAdmin->save();
                if (!empty($operator->password)) {
                    DB::connection('mysql_admin')->table('admins')
                        ->where('id_admin', $existingAdmin->id_admin)
                        ->update(['password' => $operator->password]);
                }
            } else {
                $admin = AdminUser::create(array_merge($adminData, [
                    'password' => $operator->password ?: 'password',
                ]));
                if (!empty($operator->password)) {
                    DB::connection('mysql_admin')->table('admins')
                        ->where('id_admin', $admin->id_admin)
                        ->update(['password' => $operator->password]);
                }
            }
        }

        return [
            'status'           => 'synced',
            'linked'           => true,
            'tenant_id'        => $tenant->id,
            'nama_desa'        => $namaDesa !== '' ? $namaDesa : 'Unknown',
            'nama_kepala_desa' => $namaKades !== '' ? $namaKades : 'Unknown',
            'operator_name'    => $operator?->name ?: 'Unknown',
            'operator_email'   => $operator?->email ?: 'Unknown',
        ];
    }

    /**
     * Dorong pembaruan Nama Desa, Nama Kepala Desa, atau Akun Operator
     * kembali ke database sid_control (admin_controllers) agar tetap sinkron dua arah.
     */
    public function pushToControl(?int $tenantId = null, array $changes = []): bool
    {
        $tenant = $this->resolveTenant($tenantId);
        if (!$tenant) {
            return false;
        }

        $tenantUpdates = [];
        if (array_key_exists('nama_desa', $changes) && trim((string) $changes['nama_desa']) !== '') {
            $tenantUpdates['name'] = trim((string) $changes['nama_desa']);
        }
        if (array_key_exists('kades_name', $changes) && trim((string) $changes['kades_name']) !== '') {
            $tenantUpdates['kades_name'] = trim((string) $changes['kades_name']);
        }

        if (!empty($tenantUpdates)) {
            $tenant->update($tenantUpdates);
        }

        if (isset($changes['operator']) && is_array($changes['operator'])) {
            $opUpdates = array_filter([
                'name'  => $changes['operator']['name'] ?? null,
                'email' => $changes['operator']['email'] ?? null,
            ], fn ($v) => $v !== null && trim((string) $v) !== '');

            if (!empty($opUpdates)) {
                $controlUser = $tenant->id_user
                    ? ControlUser::find($tenant->id_user)
                    : ControlUser::where('tenant_id', $tenant->id)->first();

                if ($controlUser) {
                    $controlUser->update($opUpdates);
                }
            }
        }

        return true;
    }

    /**
     * Ringkasan status relasi saat ini untuk ditampilkan di UI/testing.
     */
    public function statusSummary(): array
    {
        $portal = PortalSetting::getSettings();
        $tenant = $portal->tenant_id ? $this->resolveTenant((int) $portal->tenant_id) : null;

        if (!$tenant) {
            return [
                'linked'           => false,
                'tenant_id'        => null,
                'label'            => 'Unknown',
                'nama_desa'        => $portal->nama_desa ?: 'Unknown',
                'nama_kepala_desa' => PerangkatDesa::where('kelompok', PerangkatDesa::KELOMPOK_PIMPINAN)->value('nama_pegawai') ?: 'Unknown',
                'operator_email'   => AdminUser::query()->value('email') ?: 'Unknown',
            ];
        }

        $operator = $tenant->id_user
            ? ControlUser::find($tenant->id_user)
            : ControlUser::where('tenant_id', $tenant->id)->first();

        return [
            'linked'           => true,
            'tenant_id'        => $tenant->id,
            'label'            => 'Tenant #' . $tenant->id,
            'nama_desa'        => $tenant->name ?: ($portal->nama_desa ?: 'Unknown'),
            'nama_kepala_desa' => $tenant->kades_name ?: 'Unknown',
            'operator_email'   => $operator?->email ?: 'Unknown',
        ];
    }
}
