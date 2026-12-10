<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar seluruh pengguna beserta tenant desa terkait.
     */
    public function index(Request $request): JsonResponse
    {
        $query = User::with(['tenant.desa'])->latest('id_user');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nama_depan', 'like', "%{$search}%")
                    ->orWhere('nama_belakang', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nomer', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $role = $request->input('role');
            if ($role === 'admin') {
                $query->whereIn('role', ['admin', 'superadmin', 'asisten']);
            } elseif ($role === 'tenant') {
                $query->whereIn('role', ['tenant', 'village_admin', 'operator', 'staff']);
            } else {
                $query->where('role', $role);
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('tenant_id')) {
            $query->where('tenant_id', $request->input('tenant_id'));
        }

        $perPage = (int) $request->input('per_page', 15);
        $users = $query->paginate($perPage);

        $tenantsList = Tenant::select(['id_tenant', 'id', 'name', 'code', 'subdomain'])->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $users,
            'tenants' => $tenantsList,
            'summary' => [
                'total_users' => User::count(),
                'admin_users' => User::whereIn('role', ['admin', 'superadmin'])->count(),
                'tenant_users' => User::whereIn('role', ['tenant', 'village_admin', 'operator', 'staff'])->count(),
                'online_users' => User::where('online', true)->count(),
                'village_admins' => User::whereIn('role', ['village_admin', 'tenant'])->count(),
                'operators' => User::where('role', 'operator')->count(),
                'superadmins' => User::whereIn('role', ['superadmin', 'admin'])->count(),
            ],
        ]);
    }

    /**
     * Membuat pengguna baru dan mengaitkannya ke tenant desa jika dipilih.
     */
    public function store(Request $request): JsonResponse
    {
        $input = $request->all();

        // Normalisasi nama depan & nama belakang
        $name = $input['name'] ?? null;
        $namaDepan = $input['nama_depan'] ?? null;
        $namaBelakang = $input['nama_belakang'] ?? null;
        if (!$name && ($namaDepan || $namaBelakang)) {
            $name = trim(($namaDepan ?? '') . ' ' . ($namaBelakang ?? ''));
        } elseif ($name && !$namaDepan) {
            $parts = explode(' ', trim($name), 2);
            $namaDepan = $parts[0];
            $namaBelakang = $parts[1] ?? '';
        }

        $request->merge([
            'name' => $name,
            'nama_depan' => $namaDepan,
            'nama_belakang' => $namaBelakang,
            'nomer' => $input['nomer'] ?? $input['phone'] ?? null,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nama_depan' => 'nullable|string|max:100',
            'nama_belakang' => 'nullable|string|max:100',
            'email' => 'required|email|max:255|unique:control.users,email',
            'nomer' => 'nullable|string|max:50',
            'role' => 'required|in:admin,asisten,tenant,superadmin,village_admin,operator,staff',
            'status' => 'nullable|in:active,inactive,suspended',
            'avatar' => 'nullable|string|max:500',
            'tenant_id' => 'nullable|exists:control.tenants,id',
            'password' => 'nullable|string|min:6',
        ]);

        $role = $validated['role'];

        $user = User::create([
            'name' => $validated['name'],
            'nama_depan' => $validated['nama_depan'] ?: $namaDepan,
            'nama_belakang' => $validated['nama_belakang'] ?: $namaBelakang,
            'email' => $validated['email'],
            'nomer' => $validated['nomer'] ?? null,
            'role' => $role,
            'status' => $validated['status'] ?? 'active',
            'online' => false,
            'avatar' => $validated['avatar'] ?? null,
            'tenant_id' => $validated['tenant_id'] ?? null,
            'password' => Hash::make($validated['password'] ?? 'desa123456'),
        ]);

        // Pastikan id_user tersinkronisasi
        if (!$user->id_user) {
            $user->update(['id_user' => $user->id]);
        }

        $tenantName = $user->tenant ? $user->tenant->name : 'Platform Root';

        SystemActivity::log(
            'CREATE_USER',
            "Membuat akun pengguna baru: {$user->name} ({$user->email}) - Role: {$user->role} - Tenant: {$tenantName}",
            tenantId: $user->tenant_id,
            subjectType: User::class,
            subjectId: $user->id
        );

        return response()->json([
            'success' => true,
            'message' => "Pengguna {$user->name} berhasil ditambahkan.",
            'data' => $user->load('tenant'),
        ], 201);
    }

    /**
     * Menampilkan detail satu pengguna.
     */
    public function show(int $id): JsonResponse
    {
        $user = User::with('tenant.currentSubscription.plan')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $user,
        ]);
    }

    /**
     * Memperbarui informasi akun pengguna.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $input = $request->all();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'nama_depan' => 'nullable|string|max:100',
            'nama_belakang' => 'nullable|string|max:100',
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('control.users', 'email')->ignore($id, 'id_user')],
            'nomer' => 'nullable|string|max:50',
            'role' => 'sometimes|in:admin,asisten,tenant,superadmin,village_admin,operator,staff',
            'status' => 'nullable|in:active,inactive,suspended',
            'online' => 'nullable|boolean',
            'avatar' => 'nullable|string|max:500',
            'tenant_id' => 'nullable|exists:control.tenants,id',
            'password' => 'nullable|string|min:6',
        ]);

        $updateData = [];

        if (isset($validated['name'])) {
            $updateData['name'] = $validated['name'];
        }
        if (isset($validated['nama_depan'])) {
            $updateData['nama_depan'] = $validated['nama_depan'];
        }
        if (isset($validated['nama_belakang'])) {
            $updateData['nama_belakang'] = $validated['nama_belakang'];
        }
        if (isset($validated['email'])) {
            $updateData['email'] = $validated['email'];
        }
        if (array_key_exists('nomer', $validated) || array_key_exists('phone', $input)) {
            $updateData['nomer'] = $validated['nomer'] ?? $input['phone'] ?? null;
        }
        if (isset($validated['role'])) {
            $updateData['role'] = $validated['role'];
        }
        if (isset($validated['status'])) {
            $updateData['status'] = $validated['status'];
        }
        if (isset($validated['online'])) {
            $updateData['online'] = (bool) $validated['online'];
        }
        if (isset($validated['avatar'])) {
            $updateData['avatar'] = $validated['avatar'];
        }
        if (array_key_exists('tenant_id', $validated)) {
            $updateData['tenant_id'] = $validated['tenant_id'];
        }
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        SystemActivity::log(
            'UPDATE_USER',
            "Memperbarui profil pengguna: {$user->name} ({$user->email})",
            tenantId: $user->tenant_id,
            subjectType: User::class,
            subjectId: $user->id
        );

        return response()->json([
            'success' => true,
            'message' => "Data pengguna {$user->name} berhasil diperbarui.",
            'data' => $user->load('tenant'),
        ]);
    }

    /**
     * Memperbarui / menambahkan password pengguna (Method PUT).
     */
    public function updatePassword(Request $request, int|string|null $id = null): JsonResponse
    {
        return app(\App\Http\Controllers\Api\UserPasswordController::class)->update($request, $id);
    }

    /**
     * Menghapus akun pengguna platform.
     */
    public function destroy(int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        if ($user->email === 'admin@desadigital.id') {
            return response()->json([
                'success' => false,
                'message' => 'Akun Super Admin Root utama tidak boleh dihapus demi keamanan platform.',
            ], 403);
        }

        $name = $user->name;
        $tenantId = $user->tenant_id;

        SystemActivity::log(
            'DELETE_USER',
            "Menghapus akun pengguna: {$name} ({$user->email})",
            tenantId: $tenantId,
            subjectType: User::class,
            subjectId: $id
        );

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => "Pengguna {$name} berhasil dihapus dari platform.",
        ]);
    }

    /**
     * Endpoint registrasi user baru (Pendaftaran Akun Tenant Non-Aktif).
     */
    public function register(Request $request): JsonResponse
    {
        return app(\App\Http\Controllers\Api\UserRegistrationController::class)->register($request);
    }
}
