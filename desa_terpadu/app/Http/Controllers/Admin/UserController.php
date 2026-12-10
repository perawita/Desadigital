<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\PerangkatDesa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $kadesUsers = User::where('role', 'kepala_desa')
            ->with('perangkat')
            ->orderBy('id_user')
            ->get();

        $searchStaf = trim((string) $request->query('q_staf', ''));
        $stafUsers = User::where('role', 'staf_desa')
            ->with('perangkat')
            ->leftJoin('perangkat_desas', 'users.id_perangkat', '=', 'perangkat_desas.id_perangkat')
            ->select('users.*')
            ->when($searchStaf !== '', function ($q) use ($searchStaf) {
                $q->where(function ($sub) use ($searchStaf) {
                    $sub->where('users.name', 'like', "%{$searchStaf}%")
                        ->orWhere('users.email', 'like', "%{$searchStaf}%")
                        ->orWhere('perangkat_desas.jabatan', 'like', "%{$searchStaf}%")
                        ->orWhere('perangkat_desas.nama_pegawai', 'like', "%{$searchStaf}%")
                        ->orWhere('perangkat_desas.nipd', 'like', "%{$searchStaf}%");
                });
            })
            ->orderByRaw("CASE perangkat_desas.kelompok WHEN 'sekretariat' THEN 1 WHEN 'staf' THEN 2 ELSE 3 END")
            ->orderBy('perangkat_desas.urutan')
            ->orderBy('users.id_user')
            ->get();

        $urutanWarga = (string) $request->query('urutan_warga', 'default');
        $searchWarga = trim((string) $request->query('q_warga', ''));
        $statusNik = (string) $request->query('status_nik', 'semua');
        $perPage = (int) $request->query('per_page', 15);
        if (!in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $wargaQuery = User::where('role', 'masyarakat')
            ->with('penduduk')
            ->when($searchWarga !== '', function ($q) use ($searchWarga) {
                $q->where(function ($sub) use ($searchWarga) {
                    $sub->where('name', 'like', "%{$searchWarga}%")
                        ->orWhereHas('penduduk', function ($pq) use ($searchWarga) {
                            $pq->where('nama', 'like', "%{$searchWarga}%")
                                ->orWhere('no_nik', 'like', "%{$searchWarga}%");
                        });
                });
            })
            ->when($statusNik === 'tertaut', fn ($q) => $q->whereNotNull('id_penduduk'))
            ->when($statusNik === 'belum_tertaut', fn ($q) => $q->whereNull('id_penduduk'));

        match ($urutanWarga) {
            'nama_asc' => $wargaQuery->orderBy('name')->orderBy('id_user'),
            'terbaru'  => $wargaQuery->latest('id_user'),
            'terlama'  => $wargaQuery->orderBy('id_user'),
            default    => $wargaQuery->orderByRaw('CASE WHEN id_penduduk IS NULL THEN 0 ELSE 1 END')->orderBy('name')->orderBy('id_user'),
        };

        $users = $wargaQuery->paginate($perPage)->withQueryString();

        $userStats = [
            'total_kades'        => $kadesUsers->count(),
            'total_staf'         => User::where('role', 'staf_desa')->count(),
            'total_warga'        => User::where('role', 'masyarakat')->count(),
            'warga_belum_tertaut'=> User::where('role', 'masyarakat')->whereNull('id_penduduk')->count(),
        ];

        $permissionCatalog = User::STAFF_PERMISSION_CATALOG;
        $permissionPresets = [
            PerangkatDesa::KELOMPOK_SEKRETARIAT => User::defaultPermissionsForKelompok(PerangkatDesa::KELOMPOK_SEKRETARIAT),
            PerangkatDesa::KELOMPOK_STAF        => User::defaultPermissionsForKelompok(PerangkatDesa::KELOMPOK_STAF),
        ];

        return view('admin.users.index', compact(
            'kadesUsers',
            'stafUsers',
            'users',
            'userStats',
            'searchStaf',
            'searchWarga',
            'statusNik',
            'perPage',
            'urutanWarga',
            'permissionCatalog',
            'permissionPresets'
        ));
    }

    public function storeStaf(Request $request)
    {
        $validated = $this->validateStaf($request, isUpdate: false);
        $perangkat = $this->syncPerangkatForStaf($request, $validated);

        $displayName = $validated['nama_pegawai'] ?: ($validated['name'] ?: $validated['jabatan']);

        $user = User::create([
            'name'         => $displayName,
            'email'        => $validated['email'],
            'password'     => Hash::make($validated['password']),
            'role'         => 'staf_desa',
            'id_perangkat' => $perangkat?->id_perangkat,
            'permissions'  => $validated['permissions'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun Staf Desa ' . $user->name . ' berhasil ditambahkan.');
    }

    public function updateStaf(Request $request, string $id)
    {
        $staf = User::where('role', 'staf_desa')->with('perangkat')->findOrFail($id);
        $validated = $this->validateStaf($request, isUpdate: true, stafId: $staf->id_user);

        $perangkat = $this->syncPerangkatForStaf($request, $validated, $staf->perangkat);

        $displayName = $validated['nama_pegawai'] ?: ($validated['name'] ?: ($validated['jabatan'] ?: $staf->name));
        $data = [
            'name'         => $displayName,
            'email'        => $validated['email'],
            'id_perangkat' => $perangkat?->id_perangkat ?? $staf->id_perangkat,
        ];

        if ($validated['permissions_present']) {
            $data['permissions'] = $validated['permissions'];
        }

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $staf->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun Staf Desa ' . $staf->name . ' berhasil diperbarui.');
    }

    public function linkPenduduk(Request $request, string $id)
    {
        $request->validate([
            'nik'  => 'required|string|size:16',
            'nama' => 'required|string|max:150',
        ]);

        $user = User::findOrFail($id);

        $penduduk = Penduduk::where('no_nik', $request->nik)->first();

        if (!$penduduk) {
            $penduduk = Penduduk::create([
                'no_nik'          => $request->nik,
                'nama'            => $request->nama,
                'tempat_lahir'    => '-',
                'tgl_lahir'       => '1970-01-01',
                'jenis_kelamin'   => 'Laki-laki',
                'agama'           => 'Islam',
                'pekerjaan'       => '-',
                'alamat'          => '-',
                'kewarganegaraan' => 'WNI',
                'status_warga'    => 'Aktif',
            ]);
        }

        $alreadyLinked = User::where('id_penduduk', $penduduk->id_penduduk)
            ->where('id_user', '!=', $user->id_user)
            ->exists();

        if ($alreadyLinked) {
            return back()->with('error', 'NIK tersebut sudah tertaut dengan pengguna lain.');
        }

        $user->id_penduduk = $penduduk->id_penduduk;
        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna ' . $user->name . ' berhasil ditautkan dengan NIK ' . $penduduk->no_nik);
    }

    public function destroy(string $id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateStaf(Request $request, bool $isUpdate, ?int $stafId = null): array
    {
        $emailRule = $isUpdate
            ? ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($stafId, 'id_user')]
            : ['required', 'email', 'max:150', 'unique:users,email'];

        $validated = $request->validate([
            'kelompok'     => ['nullable', 'string', Rule::in([PerangkatDesa::KELOMPOK_SEKRETARIAT, PerangkatDesa::KELOMPOK_STAF])],
            'urutan'       => 'nullable|integer|min:0|max:999',
            'jabatan'      => 'nullable|string|max:150',
            'wilayah'      => 'nullable|string|max:100',
            'nama_pegawai' => 'nullable|string|max:150',
            'name'         => 'nullable|string|max:150',
            'nipd'         => 'nullable|string|max:50',
            'foto'         => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'email'         => $emailRule,
            'password'      => $isUpdate ? 'nullable|string|min:6|confirmed' : 'required|string|min:6|confirmed',
            'permissions'   => 'nullable|array',
            'permissions.*' => ['string', Rule::in(User::allStaffPermissionKeys())],
        ]);

        $permissionsPresent = $request->has('permissions_present');
        $permissions = null;

        if ($permissionsPresent) {
            $raw = $validated['permissions'] ?? [];
            $normalized = [];

            foreach ($raw as $key) {
                $normalized[$key] = true;
                $dotPos = strpos($key, '.');
                if ($dotPos !== false) {
                    $module = substr($key, 0, $dotPos);
                    $viewKey = $module . '.view';
                    if (in_array($viewKey, User::allStaffPermissionKeys(), true)) {
                        $normalized[$viewKey] = true;
                    }
                }
            }

            $permissions = array_keys($normalized);
        }

        return [
            'kelompok'            => $validated['kelompok'] ?? PerangkatDesa::KELOMPOK_STAF,
            'urutan'              => (int) ($validated['urutan'] ?? 1),
            'jabatan'             => $validated['jabatan'] ?? 'Staf Desa',
            'wilayah'             => $validated['wilayah'] ?? null,
            'nama_pegawai'        => $validated['nama_pegawai'] ?? ($validated['name'] ?? null),
            'name'                => $validated['name'] ?? ($validated['nama_pegawai'] ?? null),
            'nipd'                => $validated['nipd'] ?? null,
            'email'               => $validated['email'],
            'password'            => $validated['password'] ?? null,
            'aktif'               => $request->has('perangkat_present') ? $request->boolean('aktif') : true,
            'permissions_present' => $permissionsPresent,
            'permissions'         => $permissions,
        ];
    }

    /**
     * Sync Staf Desa fields into perangkat_desas when Perangkat fields are submitted.
     *
     * @param  array<string, mixed>  $validated
     */
    private function syncPerangkatForStaf(Request $request, array $validated, ?PerangkatDesa $existing = null): ?PerangkatDesa
    {
        if (!Schema::hasTable('perangkat_desas')) {
            return null;
        }

        if (!$request->has('perangkat_present') && !$existing) {
            return null;
        }

        $perangkat = $existing ?: PerangkatDesa::where('kelompok', $validated['kelompok'])
            ->where('jabatan', $validated['jabatan'])
            ->whereDoesntHave('users')
            ->first();

        $fotoPath = $perangkat?->foto;
        if ($request->boolean('hapus_foto') && $fotoPath) {
            Storage::disk('public')->delete($fotoPath);
            $fotoPath = null;
        }
        if ($request->hasFile('foto')) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('perangkat_desa', 'public');
        }

        $payload = [
            'kelompok'     => $validated['kelompok'],
            'urutan'       => $validated['urutan'],
            'jabatan'      => $validated['jabatan'],
            'wilayah'      => $validated['wilayah'],
            'nama_pegawai' => $validated['nama_pegawai'],
            'nipd'         => $validated['nipd'],
            'foto'         => $fotoPath,
            'parent_id'    => PerangkatDesa::resolveParentIdFor($validated['kelompok']),
            'aktif'        => $validated['aktif'],
        ];

        if ($perangkat) {
            $perangkat->update($payload);
            return $perangkat;
        }

        return PerangkatDesa::create($payload);
    }
}
