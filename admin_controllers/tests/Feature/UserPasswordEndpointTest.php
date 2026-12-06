<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserPasswordEndpointTest extends TestCase
{
    use DatabaseTransactions;

    protected array $connectionsToTransact = ['control', 'shared'];

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan user pengujian
        $this->user = User::firstOrCreate(
            ['email' => 'test.password.user@example.com'],
            [
                'name' => 'Test User Password',
                'nama_depan' => 'Test',
                'nama_belakang' => 'User Password',
                'role' => 'tenant',
                'status' => 'active',
                'password' => Hash::make('oldPassword123'),
            ]
        );
    }

    /**
     * 1. Test berhasil tambah/perbarui password dengan ID di path URL (PUT /api/v1/users/{id}/password).
     */
    public function test_can_update_password_by_url_id_param(): void
    {
        $payload = [
            'password' => 'passwordBaru123',
        ];

        $response = $this->putJson("/api/v1/users/{$this->user->id}/password", $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $this->user->id)
            ->assertJsonPath('data.email', $this->user->email)
            ->assertJsonPath('data.password_updated', true);

        $this->user->refresh();
        $this->assertTrue(Hash::check('passwordBaru123', $this->user->password));
    }

    /**
     * 2. Test berhasil perbarui password dengan konfirmasi password yang cocok.
     */
    public function test_can_update_password_with_matching_confirmation(): void
    {
        $payload = [
            'password' => 'passwordCocok456',
            'password_confirmation' => 'passwordCocok456',
        ];

        $response = $this->putJson("/api/v1/users/{$this->user->id}/password", $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->user->refresh();
        $this->assertTrue(Hash::check('passwordCocok456', $this->user->password));
    }

    /**
     * 3. Test gagal jika konfirmasi password tidak cocok (HTTP 422).
     */
    public function test_password_confirmation_mismatch_fails(): void
    {
        $payload = [
            'password' => 'passwordCocok456',
            'password_confirmation' => 'passwordBeda789',
        ];

        $response = $this->putJson("/api/v1/users/{$this->user->id}/password", $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /**
     * 4. Test validasi password minimal 6 karakter.
     */
    public function test_password_minimum_length_validation(): void
    {
        $payload = [
            'password' => '123', // Kurang dari 6 karakter
        ];

        $response = $this->putJson("/api/v1/users/{$this->user->id}/password", $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /**
     * 5. Test update password tanpa ID di URL, menggunakan parameter body (id atau email).
     */
    public function test_can_update_password_using_body_parameters(): void
    {
        // A. Menggunakan id_user di body
        $response1 = $this->putJson('/api/v1/users/password', [
            'id_user' => $this->user->id,
            'password' => 'bodyIdPass123',
        ]);

        $response1->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->user->refresh();
        $this->assertTrue(Hash::check('bodyIdPass123', $this->user->password));

        // B. Menggunakan email di body (PUT /api/v1/user/password)
        $response2 = $this->putJson('/api/v1/user/password', [
            'email' => $this->user->email,
            'password' => 'bodyEmailPass456',
        ]);

        $response2->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->user->refresh();
        $this->assertTrue(Hash::check('bodyEmailPass456', $this->user->password));
    }

    /**
     * 6. Test jika user tidak ditemukan (HTTP 404).
     */
    public function test_user_not_found_returns_404(): void
    {
        $response = $this->putJson('/api/v1/users/999999/password', [
            'password' => 'passwordBaru123',
        ]);

        $response->assertStatus(404)
            ->assertJsonPath('success', false);
    }

    /**
     * 7. Test alias endpoint PUT /api/v1/tambah-password dan parameter kata_sandi.
     */
    public function test_alias_endpoint_and_parameter_names(): void
    {
        $response = $this->putJson('/api/v1/tambah-password', [
            'email' => $this->user->email,
            'kata_sandi' => 'kataSandiBaru789',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->user->refresh();
        $this->assertTrue(Hash::check('kataSandiBaru789', $this->user->password));
    }
}
