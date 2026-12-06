<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class UserRegistrationEndpointTest extends TestCase
{
    use DatabaseTransactions;

    protected array $connectionsToTransact = ['control', 'shared'];

    protected function setUp(): void
    {
        parent::setUp();
        User::whereIn('email', [
            'fadilah@example.com',
            'sulaiman@example.com',
            'bambang@example.com',
            'hacker@example.com',
            'kurniawan@example.com',
            'ahmad@example.com',
        ])->delete();
    }
    /**
     * Test registrasi user dengan nama depan dan nama belakang lengkap.
     */
    public function test_user_can_register_with_first_name_and_last_name(): void
    {
        $payload = [
            'nama_depan' => 'Muhammad',
            'nama_belakang' => 'Fadilah',
            'email' => 'fadilah@example.com',
            'kontak' => '081234567890',
            'password' => 'rahasia123',
        ];

        $response = $this->postJson('/api/v1/register-user', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_depan', 'Muhammad')
            ->assertJsonPath('data.nama_belakang', 'Fadilah')
            ->assertJsonPath('data.name', 'Muhammad Fadilah')
            ->assertJsonPath('data.email', 'fadilah@example.com')
            ->assertJsonPath('data.kontak', '081234567890')
            ->assertJsonPath('data.nomer', '081234567890')
            ->assertJsonPath('data.role', 'tenant')
            ->assertJsonPath('data.status', 'inactive')
            ->assertJsonPath('data.online', false);

        $this->assertDatabaseHas('users', [
            'email' => 'fadilah@example.com',
            'nama_depan' => 'Muhammad',
            'nama_belakang' => 'Fadilah',
            'nomer' => '081234567890',
            'role' => 'tenant',
            'status' => 'inactive',
        ], 'control');
    }

    /**
     * Test registrasi user tanpa nama belakang (nama belakang opsional).
     */
    public function test_user_can_register_without_last_name(): void
    {
        $payload = [
            'nama_depan' => 'Sulaiman',
            'email' => 'sulaiman@example.com',
            'kontak' => '089876543210',
        ];

        $response = $this->postJson('/api/v1/register-user', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_depan', 'Sulaiman')
            ->assertJsonPath('data.nama_belakang', null)
            ->assertJsonPath('data.name', 'Sulaiman')
            ->assertJsonPath('data.email', 'sulaiman@example.com')
            ->assertJsonPath('data.kontak', '089876543210')
            ->assertJsonPath('data.role', 'tenant')
            ->assertJsonPath('data.status', 'inactive');

        $this->assertDatabaseHas('users', [
            'email' => 'sulaiman@example.com',
            'nama_depan' => 'Sulaiman',
            'role' => 'tenant',
            'status' => 'inactive',
        ], 'control');
    }

    /**
     * Test validasi: nama depan required.
     */
    public function test_first_name_is_required(): void
    {
        $payload = [
            'nama_belakang' => 'Kurniawan',
            'email' => 'kurniawan@example.com',
            'kontak' => '081122334455',
        ];

        $response = $this->postJson('/api/v1/register-user', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nama_depan']);
    }

    /**
     * Test validasi: email required dan format valid.
     */
    public function test_email_is_required_and_must_be_valid(): void
    {
        $payload = [
            'nama_depan' => 'Ahmad',
            'email' => 'bukan-email-valid',
            'kontak' => '081122334455',
        ];

        $response = $this->postJson('/api/v1/register-user', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * Test validasi: kontak required.
     */
    public function test_contact_is_required(): void
    {
        $payload = [
            'nama_depan' => 'Ahmad',
            'email' => 'ahmad@example.com',
        ];

        $response = $this->postJson('/api/v1/register-user', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['kontak']);
    }

    /**
     * Test parameter alias (first_name, last_name, phone).
     */
    public function test_register_supports_parameter_aliases(): void
    {
        $payload = [
            'first_name' => 'Bambang',
            'last_name' => 'Pamungkas',
            'email' => 'bambang@example.com',
            'phone' => '081399887766',
        ];

        $response = $this->postJson('/api/v1/register', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.nama_depan', 'Bambang')
            ->assertJsonPath('data.nama_belakang', 'Pamungkas')
            ->assertJsonPath('data.role', 'tenant')
            ->assertJsonPath('data.status', 'inactive');
    }

    /**
     * Test client tidak bisa memalsukan status atau role (backend yang memaksakan).
     */
    public function test_client_cannot_override_role_or_status(): void
    {
        $payload = [
            'nama_depan' => 'Hacker',
            'nama_belakang' => 'User',
            'email' => 'hacker@example.com',
            'kontak' => '08999999999',
            'role' => 'superadmin', // Coba memalsukan peran
            'status' => 'active',    // Coba memalsukan status
        ];

        $response = $this->postJson('/api/v1/register-user', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.role', 'tenant')       // Tetap tenant
            ->assertJsonPath('data.status', 'inactive');   // Tetap inactive
    }
}
