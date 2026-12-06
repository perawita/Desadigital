<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

abstract class TestCase extends BaseTestCase
{
    /**
     * Helper pengujian untuk mengautentikasi akun Super Admin.
     */
    protected function actingAsAdmin(): User
    {
        $admin = User::firstOrCreate(
            ['email' => 'superadmin.test@desadigital.id'],
            [
                'name' => 'Super Admin Test',
                'nama_depan' => 'Super',
                'nama_belakang' => 'Admin',
                'role' => 'superadmin',
                'status' => 'active',
                'password' => Hash::make('admin123456'),
            ]
        );

        if (!in_array($admin->role, ['superadmin', 'admin']) || $admin->status !== 'active') {
            $admin->update(['role' => 'superadmin', 'status' => 'active']);
        }

        $this->actingAs($admin);
        Sanctum::actingAs($admin);

        return $admin;
    }
}
