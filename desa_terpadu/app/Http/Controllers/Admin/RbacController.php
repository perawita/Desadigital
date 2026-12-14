<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\PerangkatDesa;
use App\Models\PerangkatJabatanHistory;
use App\Models\Permission;
use App\Models\User;
use App\Models\UserPermissionOverride;
use App\Services\ControlSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RbacController extends Controller
{
    /**
     * Modul 1: Daftar Akun Perangkat Desa & Akun Internal (termasuk non-perangkat).
     */
    public function accounts(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'all');

        $accountsQuery = User::with(['perangkat.jabatanMaster', 'permissionOverrides'])
            ->whereIn('role', ['kepala_desa', 'staf_desa'])
            ->orderByRaw("CASE role WHEN 'kepala_desa' THEN 1 ELSE 2 END")
            ->orderBy('name');

        if ($search !== '') {
            $accountsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('perangkat', fn ($pq) => $pq->where('nama_pegawai', 'like', "%{$search}%")
                      ->orWhere('jabatan', 'like', "%{$search}%")
                      ->orWhere('nipd', 'like', "%{$search}%"));
            });
        }

        if ($statusFilter === 'active') {
            $accountsQuery->where('is_active', true);
        } elseif ($statusFilter === 'inactive') {
            $accountsQuery->where('is_active', false);
        } elseif ($statusFilter === 'unlinked') {
            $accountsQuery->whereNull('id_perangkat');
        }

        $accounts = $accountsQuery->get();

        $assignedPerangkatIds = User::whereNotNull('id_perangkat')->pluck('id_perangkat')->all();
        $availablePerangkat = PerangkatDesa::with('jabatanMaster')
            ->whereNotIn('id_perangkat', $assignedPerangkatIds)
            ->orderBy('urutan')
            ->orderBy('id_perangkat')
            ->get();

        $allPerangkat = PerangkatDesa::with('jabatanMaster')
            ->orderBy('urutan')
            ->orderBy('id_perangkat')
            ->get();

        $stats = [
            'total_akun'       => User::whereIn('role', ['kepala_desa', 'staf_desa'])->count(),
            'akun_aktif'       => User::whereIn('role', ['kepala_desa', 'staf_desa'])->where('is_active', true)->count(),
            'akun_nonaktif'    => User::whereIn('role', ['kepala_desa', 'staf_desa'])->where('is_active', false)->count(),
            'perangkat_belum'  => $availablePerangkat->count(),
            'total_perangkat'  => $allPerangkat->count(),
        ];

        return view('admin.rbac.accounts', compact(
            'accounts',
            'availablePerangkat',
            'allPerangkat',
            'stats',
            'search',
            'statusFilter'
        ));
    }

    public function storeAccount(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:150',
            'email'        => 'required|email|max:150|unique:users,email',
            'role'         => ['required', Rule::in(['kepala_desa', 'staf_desa'])],
            'id_perangkat' => [
                'nullable',
                'integer',
                'exists:perangkat_desas,id_perangkat',
                'unique:users,id_perangkat',
            ],
            'password'     => 'required|string|min:8|confirmed',
            'is_active'    => 'nullable|boolean',
        ]);

        $user = DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name'         => $validated['name'],
                'email'        => strtolower($validated['email']),
                'role'         => $validated['role'],
                'id_perangkat' => $validated['id_perangkat'] ?? null,
                'password'     => Hash::make($validated['password']),
                'is_active'    => $request->has('is_active') ? $request->boolean('is_active') : true,
            ]);

            $this->logRbac('RBAC_ACCOUNT_CREATED', "Membuat akun {$user->email} ({$user->role})" . ($user->id_perangkat ? " untuk perangkat #{$user->id_perangkat}" : ' (non-perangkat)'));

            return $user;
        });

        return redirect()->route('admin.rbac.accounts.show', $user->id_user)
            ->with('success', "Akun {$user->email} berhasil dibuat.");
    }

    public function updateAccount(Request $request, int $id)
    {
        $user = User::whereIn('role', ['kepala_desa', 'staf_desa'])->findOrFail($id);

        $validated = $request->validate([
            'name'         => 'required|string|max:150',
            'email'        => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id_user, 'id_user')],
            'role'         => ['required', Rule::in(['kepala_desa', 'staf_desa'])],
            'id_perangkat' => [
                'nullable',
                'integer',
                'exists:perangkat_desas,id_perangkat',
                Rule::unique('users', 'id_perangkat')->ignore($user->id_user, 'id_user'),
            ],
        ]);

        DB::transaction(function () use ($user, $validated) {
            $user->update([
                'name'         => $validated['name'],
                'email'        => strtolower($validated['email']),
                'role'         => $validated['role'],
                'id_perangkat' => $validated['id_perangkat'] ?? null,
            ]);

            $this->logRbac('RBAC_ACCOUNT_UPDATED', "Memperbarui akun {$user->email} (role: {$user->role}, id_perangkat: " . ($user->id_perangkat ?? 'null') . ')');
        });

        return redirect()->route('admin.rbac.accounts.show', $user->id_user)
            ->with('success', 'Informasi akun berhasil diperbarui.');
    }

    public function toggleAccount(int $id)
    {
        $user = User::whereIn('role', ['kepala_desa', 'staf_desa'])->findOrFail($id);

        $newState = !$user->is_active;
        $user->update(['is_active' => $newState]);

        $statusLabel = $newState ? 'diaktifkan' : 'dinonaktifkan';
        $this->logRbac('RBAC_ACCOUNT_TOGGLED', "Akun {$user->email} {$statusLabel}.");

        return back()->with('success', "Akun {$user->email} berhasil {$statusLabel}.");
    }

    public function resetPassword(Request $request, int $id)
    {
        $user = User::whereIn('role', ['kepala_desa', 'staf_desa'])->findOrFail($id);

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);
        $this->logRbac('RBAC_PASSWORD_RESET', "Reset password akun {$user->email} oleh Administrator.");

        return back()->with('success', "Kata sandi akun {$user->email} berhasil diperbarui.");
    }

    /**
     * Modul 5 & 6: Detail Akun, Ringkasan Permission Efektif, & Override per Akun.
     */
    public function showAccount(int $id)
    {
        $account = User::with([
            'perangkat.jabatanMaster.permissions',
            'perangkat.jabatanHistories.jabatan',
            'permissionOverrides.permission',
        ])->whereIn('role', ['kepala_desa', 'staf_desa'])->findOrFail($id);

        $allPermissions = Permission::orderBy('modul')->orderBy('kode')->get();
        $groupedPermissions = $allPermissions->groupBy('modul');

        $defaultCodes = $account->perangkat?->jabatanMaster?->is_active
            ? $account->perangkat->jabatanMaster->permissions->pluck('kode')->all()
            : [];

        $overridesByPermId = $account->permissionOverrides->keyBy('permission_id');
        $grantedOverrideCodes = $account->permissionOverrides->where('granted', true)->pluck('permission.kode')->filter()->values()->all();
        $revokedOverrideCodes = $account->permissionOverrides->where('granted', false)->pluck('permission.kode')->filter()->values()->all();

        // Permission efektif mengikuti PERSIS User::hasJabatanPermission()
        $effectiveCodes = $allPermissions
            ->filter(fn (Permission $perm) => $account->hasJabatanPermission($perm->kode))
            ->pluck('kode')
            ->values()
            ->all();

        $assignedIds = User::whereNotNull('id_perangkat')
            ->where('id_user', '!=', $account->id_user)
            ->pluck('id_perangkat')
            ->all();
        $selectablePerangkat = PerangkatDesa::with('jabatanMaster')
            ->whereNotIn('id_perangkat', $assignedIds)
            ->orderBy('urutan')
            ->orderBy('id_perangkat')
            ->get();

        return view('admin.rbac.account_show', compact(
            'account',
            'allPermissions',
            'groupedPermissions',
            'defaultCodes',
            'overridesByPermId',
            'grantedOverrideCodes',
            'revokedOverrideCodes',
            'effectiveCodes',
            'selectablePerangkat'
        ));
    }

    public function saveOverride(Request $request, int $id)
    {
        $account = User::whereIn('role', ['kepala_desa', 'staf_desa'])->findOrFail($id);

        $validated = $request->validate([
            'permission_id' => 'required|exists:permissions,id',
            'granted'       => 'required|boolean',
            'catatan'       => 'nullable|string|max:255',
        ]);

        $perm = Permission::findOrFail($validated['permission_id']);

        UserPermissionOverride::updateOrCreate(
            [
                'user_id'       => $account->id_user,
                'permission_id' => $perm->id,
            ],
            [
                'granted'             => (bool) $validated['granted'],
                'catatan'             => $validated['catatan'] ?? null,
                'assigned_by_user_id' => null,
            ]
        );

        $aksi = $validated['granted'] ? 'DIBERIKAN' : 'DICABUT';
        $this->logRbac('RBAC_OVERRIDE_SAVED', "Override {$aksi} {$perm->kode} pada akun {$account->email}");

        return back()->with('success', "Override permission {$perm->kode} berhasil disimpan ({$aksi}).");
    }

    public function deleteOverride(int $id, int $overrideId)
    {
        $account = User::whereIn('role', ['kepala_desa', 'staf_desa'])->findOrFail($id);
        $override = UserPermissionOverride::where('user_id', $account->id_user)->findOrFail($overrideId);
        $kode = $override->permission?->kode ?? "#{$overrideId}";
        $override->delete();

        $this->logRbac('RBAC_OVERRIDE_REMOVED', "Override {$kode} dihapus dari akun {$account->email} (kembali ke default jabatan).");

        return back()->with('success', "Override permission {$kode} berhasil dihapus.");
    }

    /**
     * Modul 2: Master Jabatan.
     */
    public function jabatans()
    {
        $jabatans = Jabatan::withCount(['perangkatDesas', 'permissions'])
            ->orderByRaw("CASE kelompok WHEN 'pimpinan' THEN 1 WHEN 'sekretariat' THEN 2 ELSE 3 END")
            ->orderBy('nama_jabatan')
            ->get();

        return view('admin.rbac.jabatans', compact('jabatans'));
    }

    public function storeJabatan(Request $request)
    {
        $validated = $request->validate([
            'kode_jabatan' => 'required|string|max:60|alpha_dash|unique:jabatans,kode_jabatan',
            'nama_jabatan' => 'required|string|max:120',
            'kelompok'     => ['required', Rule::in(['pimpinan', 'sekretariat', 'staf'])],
            'deskripsi'    => 'nullable|string|max:500',
        ]);

        $jabatan = Jabatan::create([
            'kode_jabatan' => strtolower($validated['kode_jabatan']),
            'nama_jabatan' => $validated['nama_jabatan'],
            'kelompok'     => $validated['kelompok'],
            'deskripsi'    => $validated['deskripsi'] ?? null,
            'is_active'    => true,
        ]);

        $this->logRbac('RBAC_JABATAN_CREATED', "Menambah jabatan baru: {$jabatan->nama_jabatan} ({$jabatan->kode_jabatan})");

        return back()->with('success', "Jabatan {$jabatan->nama_jabatan} berhasil ditambahkan.");
    }

    public function updateJabatan(Request $request, int $id)
    {
        $jabatan = Jabatan::findOrFail($id);

        $validated = $request->validate([
            'nama_jabatan' => 'required|string|max:120',
            'kelompok'     => ['required', Rule::in(['pimpinan', 'sekretariat', 'staf'])],
            'deskripsi'    => 'nullable|string|max:500',
            'is_active'    => 'nullable|boolean',
        ]);

        $jabatan->update([
            'nama_jabatan' => $validated['nama_jabatan'],
            'kelompok'     => $validated['kelompok'],
            'deskripsi'    => $validated['deskripsi'] ?? null,
            'is_active'    => $request->has('is_active') ? $request->boolean('is_active') : $jabatan->is_active,
        ]);

        $this->logRbac('RBAC_JABATAN_UPDATED', "Memperbarui jabatan: {$jabatan->nama_jabatan} ({$jabatan->kode_jabatan})");

        return back()->with('success', "Jabatan {$jabatan->nama_jabatan} berhasil diperbarui.");
    }

    /**
     * Modul 4: Pengaturan Permission Default per Jabatan.
     */
    public function jabatanPermissions(int $id)
    {
        $jabatan = Jabatan::with('permissions')->findOrFail($id);
        $groupedPermissions = Permission::orderBy('modul')->orderBy('kode')->get()->groupBy('modul');
        $assignedIds = $jabatan->permissions->pluck('id')->all();

        return view('admin.rbac.jabatan_permissions', compact('jabatan', 'groupedPermissions', 'assignedIds'));
    }

    public function updateJabatanPermissions(Request $request, int $id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $validated = $request->validate([
            'permission_ids'   => 'nullable|array',
            'permission_ids.*' => 'integer|exists:permissions,id',
        ]);

        DB::transaction(function () use ($jabatan, $validated) {
            $jabatan->permissions()->sync($validated['permission_ids'] ?? []);
            $count = count($validated['permission_ids'] ?? []);
            $this->logRbac('RBAC_JABATAN_PERMS_UPDATED', "Memperbarui {$count} permission default jabatan {$jabatan->nama_jabatan}");
        });

        return redirect()->route('admin.rbac.jabatans.permissions', $jabatan->id)
            ->with('success', "Permission default jabatan {$jabatan->nama_jabatan} berhasil diperbarui.");
    }

    /**
     * Modul 3: Penempatan & Histori Jabatan Perangkat Desa.
     */
    public function penempatan()
    {
        $perangkats = PerangkatDesa::with(['jabatanMaster', 'jabatanHistories.jabatan', 'users'])
            ->orderBy('urutan')
            ->orderBy('id_perangkat')
            ->get();

        $jabatans = Jabatan::where('is_active', true)->orderBy('nama_jabatan')->get();

        $recentHistories = PerangkatJabatanHistory::with(['perangkat', 'jabatan'])
            ->orderByDesc('id')
            ->limit(25)
            ->get();

        return view('admin.rbac.penempatan', compact('perangkats', 'jabatans', 'recentHistories'));
    }

    public function assignJabatan(Request $request)
    {
        $validated = $request->validate([
            'id_perangkat'    => 'required|exists:perangkat_desas,id_perangkat',
            'jabatan_id'      => 'required|exists:jabatans,id',
            'jenis_penugasan' => ['required', Rule::in(['definitif', 'plt', 'plh'])],
            'mulai_tanggal'   => 'required|date',
            'selesai_tanggal' => 'nullable|date|after_or_equal:mulai_tanggal',
            'sk_nomor'        => 'nullable|string|max:100',
            'catatan'         => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated) {
            $perangkat = PerangkatDesa::lockForUpdate()->findOrFail($validated['id_perangkat']);
            $jabatan = Jabatan::findOrFail($validated['jabatan_id']);

            // Tutup penempatan aktif sebelumnya TANPA menghapus / menimpa histori lama
            PerangkatJabatanHistory::where('id_perangkat', $perangkat->id_perangkat)
                ->where('is_current', true)
                ->whereNull('selesai_tanggal')
                ->update(['selesai_tanggal' => $validated['mulai_tanggal']]);

            PerangkatJabatanHistory::where('id_perangkat', $perangkat->id_perangkat)
                ->where('is_current', true)
                ->update(['is_current' => false]);

            PerangkatJabatanHistory::create([
                'id_perangkat'    => $perangkat->id_perangkat,
                'jabatan_id'      => $jabatan->id,
                'jenis_penugasan' => $validated['jenis_penugasan'],
                'mulai_tanggal'   => $validated['mulai_tanggal'],
                'selesai_tanggal' => $validated['selesai_tanggal'] ?? null,
                'sk_nomor'        => $validated['sk_nomor'] ?? null,
                'is_current'      => true,
                'catatan'         => $validated['catatan'] ?? null,
            ]);

            $perangkat->update([
                'id_jabatan' => $jabatan->id,
                'jabatan'    => $jabatan->nama_jabatan,
                'kelompok'   => $jabatan->kelompok,
            ]);

            $this->logRbac('RBAC_PLACEMENT_CHANGED', "Menempatkan {$perangkat->nama_pegawai} sebagai {$jabatan->nama_jabatan} ({$validated['jenis_penugasan']}) mulai {$validated['mulai_tanggal']}.");
        });

        return back()->with('success', 'Penempatan jabatan berhasil disimpan dan histori baru telah tercatat.');
    }

    private function logRbac(string $action, string $description): void
    {
        try {
            app(ControlSyncService::class)->logActivity($action, $description);
        } catch (\Throwable) {
            // Jangan gagalkan transaksi utama bila layanan sinkronisasi log eksternal tidak tersedia
        }
    }
}
