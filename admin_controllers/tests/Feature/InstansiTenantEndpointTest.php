<?php

namespace Tests\Feature;

use App\Models\Control\Desa;
use App\Models\Control\Plan;
use App\Models\Control\Subscription;
use App\Models\Control\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class InstansiTenantEndpointTest extends TestCase
{
    use DatabaseTransactions;

    protected array $connectionsToTransact = ['control', 'shared'];

    protected function setUp(): void
    {
        parent::setUp();

        // Bersihkan data dummy pengujian jika sebelumnya ada
        $testSubdomains = [
            'sukamaju-test',
            'sukamaju-minimal',
            'panggung-harjo',
            'desa-coba-1',
            'desa-coba-2',
            'sukamaju',
        ];

        $tenants = Tenant::whereIn('subdomain', $testSubdomains)->get();
        foreach ($tenants as $t) {
            Subscription::where('tenant_id', $t->id)->delete();
            $t->delete();
        }

        User::whereIn('email', [
            'desa.sukamaju@gmail.com',
            'minimal.desa@gmail.com',
            'operator.panggung@gmail.com',
            'coba1@desa.id',
            'coba2@desa.id',
        ])->delete();

        Desa::whereIn('nama_desa', [
            'Desa Sukamaju Test',
            'Desa Sukamaju Minimal',
            'Desa Panggungharjo',
            'Desa Coba 1',
            'Desa Coba 2',
        ])->delete();
    }

    /**
     * 1. Test berhasil tambah instansi dengan seluruh data lengkap (Bagian 1, 2, dan 3 paket langganan).
     */
    public function test_can_create_instansi_with_complete_fields_and_subscription(): void
    {
        $plan = Plan::firstOrCreate(
            ['code' => 'standard'],
            ['name' => 'Desa Berkembang', 'order' => 2, 'is_active' => true]
        );

        $payload = [
            // 1. Data Instansi Desa & Pengaturan Tenant Cloud
            'nama_desa' => 'Desa Sukamaju Test',
            'usulan_subdomain' => 'sukamaju-test',
            'custom_domain' => 'sukamaju-test.desa.id',
            'kecamatan' => 'Kec. Paseh',
            'kabupaten' => 'Kab. Bandung',
            'provinsi' => 'Jawa Barat',
            'alamat' => 'Jl. Raya Cipaku No. 45',

            // 2. Data Pemesan & Penanggung Jawab Instansi
            'nama_kades' => 'Drs. H. Mamat Rohimat',
            'nama_pemesan' => 'Asep Supriatna, S.Kom',
            'email_resmi' => 'desa.sukamaju@gmail.com',
            'nomor_whatsapp' => '0812-2244-8890',

            // 3. Paket Langganan Awal (Opsional)
            'pilih_paket' => $plan->id,
            'durasi_langganan' => '12 Bulan (1 Tahun - Rekomendasi)',
        ];

        $response = $this->postJson('/api/v1/instansi', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.tenant.name', 'Desa Sukamaju Test')
            ->assertJsonPath('data.tenant.subdomain', 'sukamaju-test')
            ->assertJsonPath('data.tenant.full_domain', 'sukamaju-test.desadigital.id')
            ->assertJsonPath('data.tenant.custom_domain', 'sukamaju-test.desa.id')
            ->assertJsonPath('data.tenant.district', 'Kec. Paseh')
            ->assertJsonPath('data.tenant.regency', 'Kab. Bandung')
            ->assertJsonPath('data.tenant.province', 'Jawa Barat')
            ->assertJsonPath('data.tenant.kades_name', 'Drs. H. Mamat Rohimat')
            ->assertJsonPath('data.tenant.contact_person', 'Asep Supriatna, S.Kom')
            ->assertJsonPath('data.tenant.status', 'inactive')
            ->assertJsonPath('data.desa.nama_desa', 'Desa Sukamaju Test')
            ->assertJsonPath('data.user.email', 'desa.sukamaju@gmail.com')
            ->assertJsonPath('data.user.role', 'tenant')
            ->assertJsonPath('data.user.status', 'inactive')
            ->assertJsonPath('data.subscription.durasi', 12)
            ->assertJsonPath('data.subscription.status', 'active');

        // Pastikan tersimpan di database sid_control
        $this->assertDatabaseHas('tenants', [
            'name' => 'Desa Sukamaju Test',
            'subdomain' => 'sukamaju-test',
            'district' => 'Kec. Paseh',
            'regency' => 'Kab. Bandung',
            'status' => 'inactive',
        ], 'control');

        $this->assertDatabaseHas('desa', [
            'nama_desa' => 'Desa Sukamaju Test',
            'kecamatan' => 'Kec. Paseh',
            'kabupaten' => 'Kab. Bandung',
            'nama_kades' => 'Drs. H. Mamat Rohimat',
        ], 'control');

        $this->assertDatabaseHas('users', [
            'email' => 'desa.sukamaju@gmail.com',
            'role' => 'tenant',
            'status' => 'inactive',
        ], 'control');

        $this->assertDatabaseHas('subscriptions', [
            'durasi' => 12,
            'status' => 'active',
        ], 'control');
    }

    /**
     * 2. Test berhasil tambah instansi dengan data minimal (tanpa paket awal & field opsional).
     */
    public function test_can_create_instansi_with_minimal_required_fields(): void
    {
        $payload = [
            'nama_desa' => 'Desa Sukamaju Minimal',
            'usulan_subdomain' => 'sukamaju-minimal',
            'kecamatan' => 'Kec. Paseh',
            'kabupaten' => 'Kab. Bandung',
            'provinsi' => 'Jawa Barat',
            'nama_pemesan' => 'Budi Santoso',
            'email_resmi' => 'minimal.desa@gmail.com',
            'nomor_whatsapp' => '089988776655',
        ];

        $response = $this->postJson('/api/v1/instansi', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.tenant.name', 'Desa Sukamaju Minimal')
            ->assertJsonPath('data.tenant.subdomain', 'sukamaju-minimal')
            ->assertJsonPath('data.tenant.status', 'inactive')
            ->assertJsonPath('data.tenant.custom_domain', null)
            ->assertJsonPath('data.subscription', null);

        $this->assertDatabaseHas('tenants', [
            'subdomain' => 'sukamaju-minimal',
            'status' => 'inactive',
        ], 'control');

        $this->assertDatabaseHas('users', [
            'email' => 'minimal.desa@gmail.com',
            'role' => 'tenant',
            'status' => 'inactive',
        ], 'control');
    }

    /**
     * 3. Test normalisasi subdomain jika dikirim bersama suffix .desadigital.id.
     */
    public function test_subdomain_normalization_and_stripping_suffix(): void
    {
        $payload = [
            'nama_desa' => 'Desa Panggungharjo',
            'usulan_subdomain' => 'panggung-harjo.desadigital.id', // Mengandung suffix domain
            'kecamatan' => 'Kec. Sewon',
            'kabupaten' => 'Kab. Bantul',
            'provinsi' => 'DI Yogyakarta',
            'nama_pemesan' => 'Wahyudi',
            'email_resmi' => 'operator.panggung@gmail.com',
            'nomor_whatsapp' => '087766554433',
        ];

        $response = $this->postJson('/api/v1/tambah-instansi', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.tenant.subdomain', 'panggung-harjo')
            ->assertJsonPath('data.tenant.full_domain', 'panggung-harjo.desadigital.id');

        $this->assertDatabaseHas('tenants', [
            'subdomain' => 'panggung-harjo',
        ], 'control');
    }

    /**
     * 4. Test validasi jika subdomain sudah digunakan (unique validation).
     */
    public function test_unique_subdomain_validation(): void
    {
        // Buat tenant pertama
        Tenant::create([
            'name' => 'Desa Coba 1',
            'code' => 'tenant-desa-coba-1',
            'subdomain' => 'desa-coba-1',
            'status' => 'active',
        ]);

        $payload = [
            'nama_desa' => 'Desa Coba Lain',
            'usulan_subdomain' => 'desa-coba-1', // Duplikat
            'kecamatan' => 'Kec. Coba',
            'kabupaten' => 'Kab. Coba',
            'provinsi' => 'Jawa Barat',
            'nama_pemesan' => 'Operator',
            'email_resmi' => 'coba1@desa.id',
            'nomor_whatsapp' => '081234567890',
        ];

        $response = $this->postJson('/api/v1/instansi', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['usulan_subdomain']);
    }

    /**
     * 5. Test validasi parameter wajib (required fields).
     */
    public function test_required_fields_validation(): void
    {
        $payload = []; // Kosong

        $response = $this->postJson('/api/v1/instansi', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'nama_desa',
                'usulan_subdomain',
                'kecamatan',
                'kabupaten',
                'provinsi',
                'nama_pemesan',
                'email_resmi',
                'nomor_whatsapp',
            ]);
    }

    /**
     * 6. Test pencocokan paket menggunakan string nama paket seperti "Paket Basic".
     */
    public function test_package_matching_by_string_name(): void
    {
        $plan = Plan::firstOrCreate(
            ['code' => 'starter'],
            ['name' => 'Desa Rintisan', 'tier_tag' => 'Paket Basic / Starter', 'order' => 1, 'is_active' => true]
        );

        $payload = [
            'nama_desa' => 'Desa Coba 2',
            'usulan_subdomain' => 'desa-coba-2',
            'kecamatan' => 'Kec. Subang',
            'kabupaten' => 'Kab. Subang',
            'provinsi' => 'Jawa Barat',
            'nama_pemesan' => 'Joko Anwar',
            'email_resmi' => 'coba2@desa.id',
            'nomor_whatsapp' => '081345678912',
            'pilih_paket' => 'Paket Basic', // Menggunakan nama string
            'durasi_langganan' => 6,
        ];

        $response = $this->postJson('/api/v1/instansi', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.subscription.durasi', 6)
            ->assertJsonPath('data.subscription.plan_code', 'starter');

        $this->assertDatabaseHas('subscriptions', [
            'durasi' => 6,
            'plan_id' => $plan->id,
            'status' => 'active',
        ], 'control');
    }
}
