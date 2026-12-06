<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\SystemActivity;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(): JsonResponse
    {
        $user = auth()->user() ?? User::first();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user?->id,
                'name' => $user?->name ?? 'Super Administrator',
                'email' => $user?->email ?? 'admin@sid.go.id',
                'role' => 'super_admin',
                'two_factor_enabled' => false,
                'created_at' => $user?->created_at,
            ],
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $user = auth()->user() ?? User::first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        SystemActivity::log('UPDATE_PROFILE', "Super Admin memperbarui profil: {$user->email}", userId: $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'data' => $user,
        ]);
    }

    public function updatePassword(Request $request): JsonResponse
    {
        $user = auth()->user() ?? User::first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Kata sandi saat ini tidak cocok.',
            ], 422);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        SystemActivity::log('CHANGE_PASSWORD', 'Super Admin berhasil mengubah kata sandi', userId: $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Kata sandi berhasil diubah.',
        ]);
    }
}
