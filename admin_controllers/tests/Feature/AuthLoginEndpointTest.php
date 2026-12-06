<?php

namespace Tests\Feature;

use App\Models\Control\Desa;
use App\Models\Control\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthLoginEndpointTest extends TestCase
{
    use DatabaseTransactions;

    protected array $connectionsToTransact = ['control', 'shared'];

    /**
     * 1. Test Super Admin login mengembalikan URL halaman admin.
     */
    public function test_super_admin_login_returns_admin_url(): void
    {
        $superadmin = User::firstOrCreate(
            ['email' => 'superadmin.login.test@example.com'],
            [
                'name' => 'Super Admin Test',
                'role' => 'superadmin',
                'status' => 'active',
                'password' => Hash::make('rahasiaSuperAdmin123'),
            ]
        );

        $payload = [
            'email' => 'superadmin.login.test@example.com',
            'password' => 'rahasiaSuperAdmin123',
        ];

        $response = $this->postJson('/api/v1/login', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('role', 'superadmin')
            ->assertJsonPath('redirect_url', url('/admin'))
            ->assertJsonPath('url', url('/admin'))
            ->assertJsonStructure([
                'success',
                'message',
                'role',
                'redirect_url',
                'url',
                'data' => [
                    'user' => ['id', 'email', 'name', 'role'],
                    'token',
                    'redirect_url',
                ],
            ]);
    }

    /**
     * 2. Test Admin biasa login mengembalikan URL halaman admin.
     */
    public function test_admin_login_returns_admin_url(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin.login.test@example.com'],
            [
                'name' => 'Admin Test',
                'role' => 'admin',
                'status' => 'active',
                'password' => Hash::make('rahasiaAdmin123'),
            ]
        );

        $payload = [
            'email' => 'admin.login.test@example.com',
            'password' => 'rahasiaAdmin123',
        ];

        $response = $this->postJson('/api/v1/auth/login', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('role', 'admin')
            ->assertJsonPath('redirect_url', url('/admin'))
            ->assertJsonPath('url', url('/admin'));
    }

    /**
     * 3. Test Tenant login dengan subdomain mengembalikan URL subdomain (.desadigital.id).
     */
    public function test_tenant_login_with_subdomain_returns_subdomain_url(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'kades.sukamaju@gmail.com'],
            [
                'name' => 'Kades Sukamaju',
                'role' => 'tenant',
                'status' => 'active',
                'password' => Hash::make('desa123456'),
            ]
        );

        $desa = Desa::firstOrCreate(
            ['kode_desa' => 'desa-login-subdomain-test'],
            ['nama_desa' => 'Desa Sukamaju Subdomain']
        );

        $tenant = Tenant::firstOrCreate(
            ['code' => 'tenant-login-sukamaju'],
            [
                'id_user' => $user->id,
                'id_desa' => $desa->id,
                'name' => 'Desa Sukamaju Subdomain',
                'subdomain' => 'sukamaju',
                'custom_domain' => null, // Tanpa custom domain
                'status' => 'active',
            ]
        );

        $user->update(['tenant_id' => $tenant->id]);

        $payload = [
            'email' => 'kades.sukamaju@gmail.com',
            'password' => 'desa123456',
        ];

        $response = $this->postJson('/api/v1/login', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('role', 'tenant')
            ->assertJsonPath('domain_type', 'subdomain')
            ->assertJsonPath('subdomain', 'sukamaju')
            ->assertJsonPath('domain', 'sukamaju.desadigital.id')
            ->assertJsonPath('redirect_url', 'https://sukamaju.desadigital.id')
            ->assertJsonPath('url', 'https://sukamaju.desadigital.id')
            ->assertJsonPath('data.tenant.subdomain', 'sukamaju');
    }

    /**
     * 4. Test Tenant login dengan custom domain mengembalikan URL custom domain (misal: sukamaju.desa.id).
     */
    public function test_tenant_login_with_custom_domain_returns_custom_domain_url(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'kades.custom@gmail.com'],
            [
                'name' => 'Kades Custom Domain',
                'role' => 'tenant',
                'status' => 'active',
                'password' => Hash::make('desaCustom123'),
            ]
        );

        $desa = Desa::firstOrCreate(
            ['kode_desa' => 'desa-login-custom-test'],
            ['nama_desa' => 'Desa Sukamaju Custom']
        );

        $tenant = Tenant::firstOrCreate(
            ['code' => 'tenant-login-custom'],
            [
                'id_user' => $user->id,
                'id_desa' => $desa->id,
                'name' => 'Desa Sukamaju Custom',
                'subdomain' => 'sukamaju-custom',
                'custom_domain' => 'sukamaju.desa.id', // Menggunakan custom domain
                'status' => 'active',
            ]
        );

        $user->update(['tenant_id' => $tenant->id]);

        $payload = [
            'email' => 'kades.custom@gmail.com',
            'password' => 'desaCustom123',
        ];

        $response = $this->postJson('/api/v1/login', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('role', 'tenant')
            ->assertJsonPath('domain_type', 'custom_domain')
            ->assertJsonPath('custom_domain', 'sukamaju.desa.id')
            ->assertJsonPath('domain', 'sukamaju.desa.id')
            ->assertJsonPath('redirect_url', 'https://sukamaju.desa.id')
            ->assertJsonPath('url', 'https://sukamaju.desa.id')
            ->assertJsonPath('data.tenant.custom_domain', 'sukamaju.desa.id');
    }

    /**
     * 5. Test login dengan password yang salah mengembalikan 401 Unauthorized.
     */
    public function test_login_invalid_password_returns_401(): void
    {
        User::firstOrCreate(
            ['email' => 'wrongpass.user@example.com'],
            [
                'name' => 'Wrong Pass User',
                'role' => 'tenant',
                'password' => Hash::make('passwordBenar123'),
            ]
        );

        $payload = [
            'email' => 'wrongpass.user@example.com',
            'password' => 'passwordSalah456',
        ];

        $response = $this->postJson('/api/v1/login', $payload);

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    /**
     * 6. Test login dengan email yang tidak terdaftar mengembalikan 401 Unauthorized.
     */
    public function test_login_unregistered_email_returns_401(): void
    {
        $payload = [
            'email' => 'email.tidak.terdaftar.999@example.com',
            'password' => 'sembarangPassword123',
        ];

        $response = $this->postJson('/api/v1/login', $payload);

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    /**
     * 7. Test validasi form login (email dan password wajib).
     */
    public function test_login_validation_errors(): void
    {
        $response = $this->postJson('/api/v1/login', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }

    /**
     * 8. Test login web POST /login telah dihilangkan dan dialihkan ke API (/api/login & /api/v1/login).
     */
    public function test_web_post_login_is_removed_and_api_login_issues_credentials(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'root.login.test@example.com'],
            [
                'name' => 'Root Test',
                'role' => 'admin',
                'status' => 'active',
                'password' => Hash::make('passAdmin789'),
            ]
        );

        // Pastikan web GET/POST /login sudah dihapus (form login dihilangkan dari Laravel)
        $this->get('/login')->assertStatus(404);
        $this->post('/login', [
            'email' => 'root.login.test@example.com',
            'password' => 'passAdmin789',
        ])->assertStatus(404);

        // Login melalui API mengembalikan JWT valid + cookie sid_admin_token
        $response = $this->postJson('/api/v1/login', [
            'email' => 'root.login.test@example.com',
            'password' => 'passAdmin789',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('redirect_url', url('/admin'))
            ->assertCookie('sid_admin_token');

        $jwt = $response->json('data.token');
        $parts = explode('.', $jwt);
        $this->assertCount(3, $parts, 'Token dari /api/v1/login harus berformat JWT 3 bagian.');
    }
}
