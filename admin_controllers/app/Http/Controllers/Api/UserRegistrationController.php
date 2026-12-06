<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Control\SystemActivity;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserRegistrationController extends Controller
{
    /**
     * Endpoint registrasi user baru (Pendaftaran Pengguna).
     *
     * Request Parameters:
     * - nama_depan (required, string)
     * - nama_belakang (opsional/nullable, string)
     * - email (required, email, unique)
     * - kontak (required, string, disimpan ke kolom nomer)
     * - password (opsional, string, minimal 6 karakter)
     *
     * Nilai yang ditetapkan otomatis oleh backend:
     * - role: 'tenant'
     * - status: 'inactive' (non-aktif)
     * - online: false
     *
     * @param Request $request
     * @return JsonResponse Status 201 jika berhasil
     */
    public function register(Request $request): JsonResponse
    {
        $input = $request->all();

        // Normalisasi nama parameter agar fleksibel dengan berbagai format penamaan frontend
        $namaDepan = $input['nama_depan'] ?? $input['nama depan'] ?? $input['first_name'] ?? null;
        $namaBelakang = $input['nama_belakang'] ?? $input['nama belakang'] ?? $input['last_name'] ?? null;
        $email = $input['email'] ?? null;
        $kontak = $input['kontak'] ?? $input['nomer'] ?? $input['phone'] ?? $input['nomor_kontak'] ?? $input['no_hp'] ?? null;
        $password = $input['password'] ?? null;

        $request->merge([
            'nama_depan' => $namaDepan,
            'nama_belakang' => $namaBelakang,
            'email' => $email,
            'kontak' => $kontak,
        ]);

        $validated = $request->validate([
            'nama_depan' => 'required|string|max:100',
            'nama_belakang' => 'nullable|string|max:100',
            'email' => 'required|email|max:255|unique:control.users,email',
            'kontak' => 'required|string|max:50',
            'password' => 'nullable|string|min:6',
        ], [
            'nama_depan.required' => 'Parameter nama depan wajib diisi.',
            'email.required' => 'Parameter email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar dalam sistem.',
            'kontak.required' => 'Parameter kontak wajib diisi.',
        ]);

        $fullName = trim($validated['nama_depan'] . ' ' . ($validated['nama_belakang'] ?? ''));

        // Simpan user ke database sid_control
        // Peran dan status ditetapkan secara otomatis oleh backend
        $user = User::create([
            'nama_depan' => $validated['nama_depan'],
            'nama_belakang' => $validated['nama_belakang'] ?? null,
            'name' => $fullName ?: $validated['nama_depan'],
            'email' => $validated['email'],
            'nomer' => $validated['kontak'],
            'role' => 'tenant', // Otomatis ditetapkan backend
            'status' => 'inactive', // Otomatis non-aktif dari backend
            'online' => false,
            'password' => Hash::make($password ?: Str::random(12)),
        ]);

        if (empty($user->id_user)) {
            $user->update(['id_user' => $user->id]);
        }

        // Catat aktivitas log sistem
        SystemActivity::log(
            'REGISTER_USER',
            "Registrasi pengguna baru: {$user->name} ({$user->email}) - Role: tenant - Status: inactive",
            userId: $user->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Registrasi user berhasil disimpan. Akun berstatus non-aktif dengan peran tenant.',
            'data' => [
                'id' => $user->id,
                'id_user' => $user->id_user ?? $user->id,
                'name' => $user->name,
                'nama_depan' => $user->nama_depan,
                'nama_belakang' => $user->nama_belakang,
                'email' => $user->email,
                'kontak' => $user->nomer,
                'nomer' => $user->nomer,
                'role' => $user->role,
                'status' => $user->status,
                'online' => (bool) $user->online,
                'created_at' => $user->created_at?->toIso8601String(),
                'updated_at' => $user->updated_at?->toIso8601String(),
            ],
        ], 201);
    }
}
