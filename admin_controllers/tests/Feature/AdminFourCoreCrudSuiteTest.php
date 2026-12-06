<?php

namespace Tests\Feature;

use App\Models\Control\Feature;
use App\Models\Control\Module;
use App\Models\Control\Plan;
use App\Models\Control\Subscription;
use App\Models\Control\Tenant;
use App\Models\Control\TenantFeatureEntitlement;
use App\Models\Control\TenantModule;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminFourCoreCrudSuiteTest extends TestCase
{
    use DatabaseTransactions;

    protected array $connectionsToTransact = ['control', 'shared'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    /**
     * 1. Halaman Admin Web Portal & 4 Tab CRUD Utama dapat diakses dengan sukses (200 OK).
     */
    public function test_admin_portal_renders_all_four_crud_tabs(): void
    {
        // Root admin dashboard
        $response = $this->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('SID PLATFORM');
        $response->assertSee('Tenant Desa');
        $response->assertSee('Pengguna Platform');
        $response->assertSee('Paket Layanan');
        $response->assertSee('Langganan &amp; Faktur', false);

        // Tab Tenants
        $resTenants = $this->get('/admin/tenants');
        $resTenants->assertStatus(200);
        $resTenants->assertSee('Data Master Tenant Desa');

        // Tab Users
        $resUsers = $this->get('/admin/users');
        $resUsers->assertStatus(200);
        $resUsers->assertSee('Manajemen Akun Pengguna');

        // Tab Plans
        $resPlans = $this->get('/admin/plans');
        $resPlans->assertStatus(200);
        $resPlans->assertSee('Manajemen Paket Langganan');

        // Tab Subscriptions
        $resSubs = $this->get('/admin/subscriptions');
        $resSubs->assertStatus(200);
        $resSubs->assertSee('Manajemen Langganan &amp; Pembelian Paket', false);
        $resSubs->assertSee('Single Source of Truth: Modul Subscribe');
        $resSubs->assertSee('Detail Relasi Pengguna Platform');
    }

    /**
     * 2. CRUD Tabel Tenant (Desa) - Create, Read, Update, Toggle Status, Delete.
     */
    public function test_tenant_crud_endpoints(): void
    {
        // List
        $listRes = $this->getJson('/api/v1/admin/tenants');
        $listRes->assertStatus(200)
            ->assertJsonStructure(['success', 'data', 'summary']);

        // Create
        $uniqueSlug = 'sukamaju_' . uniqid();
        $createRes = $this->postJson('/api/v1/admin/tenants', [
            'name' => 'Desa Sukamaju Mandiri',
            'subdomain' => $uniqueSlug,
            'district' => 'Kec. Paseh',
            'regency' => 'Kabupaten Bandung',
            'province' => 'Jawa Barat',
            'address' => 'Jl. Raya Cipaku No. 45',
            'kades_name' => 'Drs. H. Mamat Rohimat',
            'contact_person' => 'Asep Supriatna, S.Kom',
            'contact_email' => 'sukamaju@desadigital.id',
            'contact_phone' => '081222448890',
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('data.name', 'Desa Sukamaju Mandiri')
            ->assertJsonPath('data.subdomain', $uniqueSlug)
            ->assertJsonPath('data.district', 'Kec. Paseh');

        $tenantId = $createRes->json('data.id');

        // Show
        $showRes = $this->getJson("/api/v1/admin/tenants/{$tenantId}");
        $showRes->assertStatus(200)
            ->assertJsonPath('data.name', 'Desa Sukamaju Mandiri');

        // Update
        $updateRes = $this->putJson("/api/v1/admin/tenants/{$tenantId}", [
            'name' => 'Desa Sukamaju Sejahtera',
            'kades_name' => 'H. Mamat Rohimat, M.Si',
            'contact_phone' => '081299990000',
        ]);
        $updateRes->assertStatus(200)
            ->assertJsonPath('data.name', 'Desa Sukamaju Sejahtera')
            ->assertJsonPath('data.kades_name', 'H. Mamat Rohimat, M.Si');

        // Toggle Status
        $toggleRes = $this->patchJson("/api/v1/admin/tenants/{$tenantId}/status");
        $toggleRes->assertStatus(200)
            ->assertJsonStructure(['success', 'status']);

        // Delete
        $deleteRes = $this->deleteJson("/api/v1/admin/tenants/{$tenantId}");
        $deleteRes->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertNull(Tenant::find($tenantId));
    }

    /**
     * 3. CRUD Tabel User (Pengguna) & Relasi dengan Tenant - Create, Read, Update, Delete.
     */
    public function test_user_crud_and_tenant_relationship(): void
    {
        $tenant = Tenant::firstOrCreate(
            ['code' => 'tenant_user_rel'],
            [
                'name' => 'Desa Margamulya',
                'subdomain' => 'margamulya_' . uniqid(),
                'status' => 'active',
                'contact_person' => 'Budi',
                'contact_email' => 'budi@desa.id',
                'contact_phone' => '0811111111',
            ]
        );

        // List
        $listRes = $this->getJson('/api/v1/admin/users');
        $listRes->assertStatus(200)
            ->assertJsonStructure(['success', 'data', 'summary']);

        // Create User associated with Tenant
        $userEmail = 'operator_' . uniqid() . '@margamulya.desa.id';
        $createRes = $this->postJson('/api/v1/admin/users', [
            'name' => 'Siti Aminah',
            'email' => $userEmail,
            'role' => 'operator',
            'tenant_id' => $tenant->id,
            'password' => 'secret123',
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('data.name', 'Siti Aminah')
            ->assertJsonPath('data.role', 'operator')
            ->assertJsonPath('data.tenant_id', $tenant->id);

        $userId = $createRes->json('data.id');

        // Verify relationships
        $createdUser = User::with('tenant')->find($userId);
        $this->assertNotNull($createdUser);
        $this->assertEquals($tenant->id, $createdUser->tenant->id);
        $this->assertEquals('Desa Margamulya', $createdUser->tenant->name);

        $tenantWithUsers = Tenant::with('users')->find($tenant->id);
        $this->assertTrue($tenantWithUsers->users->contains('id', $userId));

        // Show User
        $showRes = $this->getJson("/api/v1/admin/users/{$userId}");
        $showRes->assertStatus(200)
            ->assertJsonPath('data.name', 'Siti Aminah');

        // Update User
        $updateRes = $this->putJson("/api/v1/admin/users/{$userId}", [
            'name' => 'Siti Aminah, S.IP',
            'role' => 'village_admin',
        ]);
        $updateRes->assertStatus(200)
            ->assertJsonPath('data.name', 'Siti Aminah, S.IP')
            ->assertJsonPath('data.role', 'village_admin');

        // Delete User
        $deleteRes = $this->deleteJson("/api/v1/admin/users/{$userId}");
        $deleteRes->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertNull(User::find($userId));
    }

    /**
     * 4. CRUD Tabel Plans (Paket) - Create, Update, Reorder, Delete.
     */
    public function test_plans_crud_endpoints(): void
    {
        // List
        $listRes = $this->getJson('/api/v1/admin/plans');
        $listRes->assertStatus(200)
            ->assertJsonStructure(['success', 'data']);

        // Create Plan with Multi-duration pricing
        $planCode = 'paket_desa_test_' . uniqid();
        $createRes = $this->postJson('/api/v1/admin/plans', [
            'code' => $planCode,
            'name' => 'Paket Mandiri Jaya Test',
            'tier_tag' => 'Spesial',
            'description' => 'Paket uji coba super admin',
            'sort_order' => 99,
            'is_active' => true,
            'is_popular' => false,
            'prices' => [
                [
                    'duration_months' => 12,
                    'billing_cycle' => 'yearly',
                    'original_price' => 3600000,
                    'price' => 2800000,
                    'discount_price' => 2800000,
                    'discount_percent' => 22,
                ],
                [
                    'duration_months' => 6,
                    'billing_cycle' => 'monthly',
                    'original_price' => 1800000,
                    'price' => 1500000,
                    'discount_price' => 1500000,
                    'discount_percent' => 17,
                ],
                [
                    'duration_months' => 3,
                    'billing_cycle' => 'monthly',
                    'original_price' => 900000,
                    'price' => 800000,
                    'discount_price' => 800000,
                    'discount_percent' => 11,
                ],
            ],
            'modules' => ['resident_management'],
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('data.name', 'Paket Mandiri Jaya Test');

        $planId = $createRes->json('data.id');

        // Update Plan
        $updateRes = $this->putJson("/api/v1/admin/plans/{$planId}", [
            'name' => 'Paket Mandiri Jaya Plus Updated',
            'tier_tag' => 'Premium Plus',
            'sort_order' => 10,
        ]);
        $updateRes->assertStatus(200)
            ->assertJsonPath('data.name', 'Paket Mandiri Jaya Plus Updated');

        // Reorder
        $reorderRes = $this->patchJson("/api/v1/admin/plans/{$planId}/reorder", [
            'direction' => 'up',
        ]);
        $reorderRes->assertStatus(200);

        // Delete Plan
        $deleteRes = $this->deleteJson("/api/v1/admin/plans/{$planId}");
        $deleteRes->assertStatus(200);

        $this->assertNull(Plan::find($planId));
    }

    /**
     * 5. CRUD Tabel Subscribe (Langganan) - Single Source of Truth for Purchases & Activations.
     * Memastikan ketika langganan dibuat/diupdate, hak modul dan kuota otomatis tersinkronisasi.
     */
    public function test_subscriptions_crud_as_single_source_of_truth(): void
    {
        // Persiapkan User Pengguna Platform, Tenant & Plan
        $ownerUser = User::firstOrCreate(
            ['email' => 'wahyu.ssot@panggungharjo.id'],
            [
                'name' => 'Wahyu SSOT',
                'nama_depan' => 'Wahyu',
                'nama_belakang' => 'SSOT',
                'nomer' => '08123456789',
                'role' => 'tenant',
                'status' => 'active',
                'password' => bcrypt('rahasia123'),
            ]
        );

        $tenant = Tenant::firstOrCreate(
            ['code' => 'tenant_ssot_test'],
            [
                'id_user' => $ownerUser->id,
                'name' => 'Desa Panggungharjo Test',
                'subdomain' => 'panggungharjo_' . uniqid(),
                'status' => 'inactive',
                'contact_person' => 'Wahyu',
                'contact_email' => 'wahyu@panggungharjo.id',
                'contact_phone' => '08123456789',
            ]
        );
        $ownerUser->update(['tenant_id' => $tenant->id]);
        $tenant->update(['id_user' => $ownerUser->id]);

        $plan = Plan::first() ?? Plan::create([
            'code' => 'plan_ssot_' . uniqid(),
            'name' => 'Paket Standar Desa',
            'order' => 1,
            'is_active' => true,
        ]);

        // Pastikan ada master module terhubung
        $module = Module::firstOrCreate(
            ['code' => 'resident_management'],
            [
                'name' => 'Manajemen Penduduk',
                'status' => 'published',
            ]
        );

        if (!$plan->modules()->where('modules.id', $module->id)->exists()) {
            $plan->modules()->attach($module->id);
        }

        // 1. List Subscriptions
        $listRes = $this->getJson('/api/v1/admin/subscriptions');
        $listRes->assertStatus(200)
            ->assertJsonStructure(['success', 'data', 'summary', 'tenants', 'plans']);

        // 2. Create / Purchase & Activate Subscription (SSOT Action)
        $createRes = $this->postJson('/api/v1/admin/subscriptions', [
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'duration_months' => 12,
            'status' => 'active',
            'auto_sync' => true,
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('data.tenant_id', $tenant->id)
            ->assertJsonPath('data.plan_id', $plan->id)
            ->assertJsonPath('data.status', 'active')
            ->assertJsonPath('data.tenant.user.email', 'wahyu.ssot@panggungharjo.id');

        $subId = $createRes->json('data.id');

        // 3. Verifikasi Single Source of Truth:
        // Tenant status otomatis menjadi 'active'
        $refreshedTenant = Tenant::find($tenant->id);
        $this->assertEquals('active', $refreshedTenant->status);

        // Modul resident_management otomatis aktif di tenant_modules
        $hasModule = TenantModule::where('tenant_id', $tenant->id)
            ->where('module_id', $module->id)
            ->where('status', 'active')
            ->exists();
        $this->assertTrue($hasModule, 'Modul resident_management harus otomatis aktif via Subscription SSOT!');

        // Relasi Subscription -> Tenant & Plan
        $subscription = Subscription::with(['tenant', 'plan'])->find($subId);
        $this->assertEquals($tenant->id, $subscription->tenant->id);
        $this->assertEquals($plan->id, $subscription->plan->id);

        // 4. Show Subscription
        $showRes = $this->getJson("/api/v1/admin/subscriptions/{$subId}");
        $showRes->assertStatus(200)
            ->assertJsonPath('data.id', $subId)
            ->assertJsonPath('data.tenant.user.email', 'wahyu.ssot@panggungharjo.id');

        // 4b. List Subscriptions includes tenant user relation
        $filteredListRes = $this->getJson("/api/v1/admin/subscriptions?tenant_id={$tenant->id}");
        $filteredListRes->assertStatus(200)
            ->assertJsonPath('data.data.0.tenant.user.email', 'wahyu.ssot@panggungharjo.id')
            ->assertJsonPath('data.data.0.tenant.users.0.email', 'wahyu.ssot@panggungharjo.id');

        // 5. Update Subscription (Perpanjang / ubah masa aktif)
        $newEndsAt = now()->addMonths(24)->format('Y-m-d');
        $updateRes = $this->putJson("/api/v1/admin/subscriptions/{$subId}", [
            'ends_at' => $newEndsAt,
            'status' => 'active',
            'auto_sync' => true,
        ]);
        $updateRes->assertStatus(200);

        // 6. Delete / Cancel Subscription
        $deleteRes = $this->deleteJson("/api/v1/admin/subscriptions/{$subId}");
        $deleteRes->assertStatus(200)
            ->assertJsonPath('success', true);

        // Verifikasi setelah dibatalkan, status langganan menjadi 'cancelled'
        $cancelledSub = Subscription::find($subId);
        $this->assertEquals('cancelled', $cancelledSub->status);

        // Dan modul tenant disesuaikan menjadi 'inactive'
        $tenantModuleAfter = TenantModule::where('tenant_id', $tenant->id)
            ->where('module_id', $module->id)
            ->first();
        if ($tenantModuleAfter) {
            $this->assertEquals('inactive', $tenantModuleAfter->status);
        }
    }
}
