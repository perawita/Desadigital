<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Control\SystemActivity;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserPasswordController extends Controller
{
    /**
     * Endpoint Tambah / Perbarui Password Pengguna (Method PUT).
     *
     * Mendukung URL:
     * - PUT /api/v1/users/{id}/password
     * - PUT /api/v1/users/password
     * - PUT /api/v1/user/password
     * - PUT /api/v1/tambah-password
     *
     * Request Parameters:
     * - password / new_password / kata_sandi (required, min 6 karakter)
     * - password_confirmation / konfirmasi_password (opsional, jika dikirim harus cocok)
     * - id / id_user / user_id (opsional jika ID disertakan di path URL)
     * - email (opsional, pencarian alternatif jika ID tidak disertakan)
     *
     * @param Request $request
     * @param int|string|null $id
     * @return JsonResponse
     */
    public function update(Request $request, int|string|null $id = null): JsonResponse
    {
        $input = $request->all();

        // 1. Identifikasi User (via path URL, id / id_user, email, atau session user)
        $targetId = $id ?? $input['id'] ?? $input['id_user'] ?? $input['user_id'] ?? null;
        $email = $input['email'] ?? null;

        $user = null;
        if (!empty($targetId)) {
            $user = User::where('id', $targetId)
                ->orWhere('id_user', $targetId)
                ->first();
        } elseif (!empty($email)) {
            $user = User::where('email', $email)->first();
        } elseif ($request->user()) {
            $user = $request->user();
        }

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan. Harap sertakan ID user atau email yang valid.',
            ], 404);
        }

        // 2. Normalisasi input parameter password
        $password = $input['password'] ?? $input['new_password'] ?? $input['kata_sandi'] ?? null;
        $passwordConfirmation = $input['password_confirmation'] ?? $input['konfirmasi_password'] ?? $input['new_password_confirmation'] ?? null;

        $request->merge([
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ]);

        $rules = [
            'password' => 'required|string|min:6',
        ];

        if ($passwordConfirmation !== null) {
            $rules['password'] = 'required|string|min:6|confirmed';
        }

        $validated = $request->validate($rules, [
            'password.required' => 'Parameter password wajib diisi.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // 3. Simpan password baru ter-hash ke tabel users (database sid_control)
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // 4. Catat aktivitas ke log sistem
        SystemActivity::log(
            'UPDATE_PASSWORD',
            "Pembaruan password akun pengguna: {$user->name} ({$user->email})",
            tenantId: $user->tenant_id,
            userId: $user->id,
            subjectType: User::class,
            subjectId: $user->id
        );

        return response()->json([
            'success' => true,
            'message' => "Password pengguna {$user->name} berhasil diperbarui / disimpan ke dalam tabel user.",
            'data' => [
                'id' => $user->id,
                'id_user' => $user->id_user ?? $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'tenant_id' => $user->tenant_id,
                'password_updated' => true,
                'updated_at' => $user->updated_at?->toIso8601String(),
            ],
        ], 200);
    }
}
