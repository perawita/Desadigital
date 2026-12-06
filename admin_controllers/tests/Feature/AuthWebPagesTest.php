<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\JwtService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthWebPagesTest extends TestCase
{
    use DatabaseTransactions;

    protected array $connectionsToTransact = ['control', 'shared'];

    public function test_login_form_is_removed_from_laravel_and_logout_page_exists(): void
    {
        // Form login web sudah dihapus total dari Laravel
        $this->get('/login')->assertStatus(404);
        $this->post('/login', [])->assertStatus(404);
        $this->post('/logout', [])->assertStatus(405);

        // Halaman logout tanpa form login tetap tersedia
        $logoutRes = $this->get('/logout');
        $logoutRes->assertStatus(200)
            ->assertSee('Konfirmasi Keluar Sesi')
            ->assertSee('/api/v1/logout')
            ->assertDontSee('Login Kembali');
    }

    public function test_admin_page_and_api_reject_missing_or_invalid_jwt_with_401(): void
    {
        // Tanpa JWT -> 401
        $this->get('/admin')->assertStatus(401)->assertSee('Akses Wajib Menggunakan JWT Valid');
        $this->get('/admin/tenants')->assertStatus(401);
        $this->getJson('/api/v1/admin/dashboard/stats')->assertStatus(401);
        $this->getJson('/api/v1/admin/tenants')->assertStatus(401);

        // Dengan JWT palsu / rusak -> 401
        $this->withHeader('Authorization', 'Bearer token.palsu.tidakvalid')
            ->get('/admin')
            ->assertStatus(401);

        $this->withHeader('Authorization', 'Bearer 1|token_non_jwt')
            ->getJson('/api/v1/admin/dashboard/stats')
            ->assertStatus(401);
    }

    public function test_valid_jwt_from_api_login_grants_admin_access_and_logout_revokes_jwt(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin.jwt.test@example.com'],
            [
                'name' => 'Admin JWT Test',
                'role' => 'superadmin',
                'status' => 'active',
                'password' => Hash::make('rahasiaJwt123'),
            ]
        );

        // 1. Login via POST /api/v1/login untuk memperoleh JWT
        $loginResponse = $this->postJson('/api/v1/login', [
            'email' => 'admin.jwt.test@example.com',
            'password' => 'rahasiaJwt123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('redirect_url', url('/admin'));

        $jwt = $loginResponse->json('data.token');
        $this->assertNotEmpty($jwt);

        // Verifikasi struktur & payload JWT HS256
        $payload = app(JwtService::class)->verify($jwt);
        $this->assertNotNull($payload);
        $this->assertEquals((string) $admin->id, $payload['sub']);
        $this->assertEquals('superadmin', $payload['role']);

        // 2. Akses /admin dengan JWT via Bearer Header, Cookie sid_admin_token, atau Query ?token=
        $this->withHeader('Authorization', 'Bearer ' . $jwt)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('SID PLATFORM');

        $this->withUnencryptedCookie('sid_admin_token', $jwt)
            ->get('/admin/tenants')
            ->assertStatus(200);

        $this->get('/admin?token=' . urlencode($jwt))
            ->assertRedirect(url('/admin'))
            ->assertPlainCookie('sid_admin_token', $jwt);

        $this->withHeader('Authorization', 'Bearer ' . $jwt)
            ->getJson('/api/v1/admin/dashboard/stats')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        // 3. Logout via POST /api/v1/logout mencabut JWT
        $logoutResponse = $this->withHeader('Authorization', 'Bearer ' . $jwt)
            ->postJson('/api/v1/logout');

        $logoutResponse->assertStatus(200)
            ->assertJsonPath('success', true);

        $admin->refresh();
        $this->assertFalse((bool) $admin->online);

        // 4. JWT yang sudah dicabut tidak bisa lagi mengakses /admin atau API admin
        $this->withHeader('Authorization', 'Bearer ' . $jwt)
            ->get('/admin')
            ->assertStatus(401);

        $this->withHeader('Authorization', 'Bearer ' . $jwt)
            ->getJson('/api/v1/admin/dashboard/stats')
            ->assertStatus(401);
    }

    public function test_tenant_jwt_cannot_access_admin_page_or_api(): void
    {
        User::firstOrCreate(
            ['email' => 'tenant.jwt.blocked@example.com'],
            [
                'name' => 'Tenant JWT Blocked',
                'role' => 'tenant',
                'status' => 'active',
                'password' => Hash::make('tenantJwt123'),
            ]
        );

        $loginResponse = $this->postJson('/api/v1/login', [
            'email' => 'tenant.jwt.blocked@example.com',
            'password' => 'tenantJwt123',
        ]);

        $loginResponse->assertStatus(200);
        $jwt = $loginResponse->json('data.token');

        $this->withHeader('Authorization', 'Bearer ' . $jwt)
            ->get('/admin')
            ->assertStatus(403)
            ->assertSee('Akses Ditolak');

        $this->withHeader('Authorization', 'Bearer ' . $jwt)
            ->getJson('/api/v1/admin/dashboard/stats')
            ->assertStatus(403);
    }
}
