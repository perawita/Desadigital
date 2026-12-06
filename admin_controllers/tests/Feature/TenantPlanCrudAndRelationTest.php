<?php

namespace Tests\Feature;

use App\Models\Control\Feature;
use App\Models\Control\Module;
use App\Models\Control\Plan;
use App\Models\Control\Subscription;
use App\Models\Control\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TenantPlanCrudAndRelationTest extends TestCase
{
    use DatabaseTransactions;

    protected function connectionsToTransact(): array
    {
        return ['control', 'shared'];
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    public function test_tenant_user_and_plan_relationships_are_properly_defined_and_optimized(): void
    {
        // 1. Create a Plan with module and feature
        $plan = Plan::create([
            'code' => 'pro_desa_' . uniqid(),
            'name' => 'Pro Desa Mandiri',
            'tier_tag' => 'Paling Populer',
            'is_active' => true,
            'order' => 1,
        ]);

        $module = Module::firstOrCreate(
            ['code' => 'resident_management'],
            [
                'name' => 'Manajemen Penduduk',
                'version' => '1.0.0',
                'status' => 'published',
                'is_core' => true,
            ]
        );

        $feature = Feature::firstOrCreate(
            ['code' => 'max_residents'],
            [
                'name' => 'Batas Kuota Penduduk',
                'type' => 'quota',
                'default_value' => '5000',
            ]
        );

        $plan->modules()->syncWithoutDetaching([$module->id => ['is_included' => true]]);
        $plan->features()->syncWithoutDetaching([$feature->id => ['is_enabled' => true, 'limit_value' => '10000']]);

        // 2. Create Tenant (initial status 'inactive')
        $tenant = Tenant::create([
            'code' => 'desa-sukajaya-' . uniqid(),
            'name' => 'Desa Sukajaya',
            'subdomain' => 'sukajaya' . uniqid(),
            'status' => 'inactive',
            'contact_person' => 'Budi Santoso',
            'contact_email' => 'kades@sukajaya' . uniqid() . '.desa.id',
        ]);

        // 3. Create Users associated with Tenant
        $user1 = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Budi Santoso',
            'email' => 'kades' . uniqid() . '@sukajaya.desa.id',
            'role' => 'village_admin',
            'password' => bcrypt('password123'),
        ]);

        $user2 = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Siti Operator',
            'email' => 'operator' . uniqid() . '@sukajaya.desa.id',
            'role' => 'operator',
            'password' => bcrypt('password123'),
        ]);

        // Verify Tenant <-> User relationship
        $this->assertCount(2, $tenant->users);
        $this->assertEquals($tenant->id, $user1->tenant->id);
        $this->assertEquals('Desa Sukajaya', $user2->tenant->name);

        // Verify User scopeForTenant
        $tenantUsers = User::forTenant($tenant->id)->get();
        $this->assertCount(2, $tenantUsers);

        // 4. Activate Plan on Tenant using model method
        $subscription = $tenant->activatePlan($plan, [
            'duration_months' => 12,
            'status' => 'active',
        ]);

        // Verify Tenant <-> Plan relationship
        $this->assertInstanceOf(Subscription::class, $subscription);
        $this->assertTrue($subscription->isActive());
        $this->assertGreaterThan(300, $subscription->remainingDays());

        // Refresh and test direct relations
        $tenant->refresh();
        $this->assertNotNull($tenant->currentSubscription);
        $this->assertEquals($plan->id, $tenant->currentSubscription->plan_id);
        $this->assertEquals('Pro Desa Mandiri', $tenant->plan->name);
        $this->assertEquals('active', $tenant->status);

        // Verify Plan <-> Tenant relationship
        $this->assertTrue($plan->tenants->contains('id', $tenant->id));

        // Verify automatic module sync
        $this->assertDatabaseHas('tenant_modules', [
            'tenant_id' => $tenant->id,
            'module_id' => $module->id,
            'status' => 'active',
        ], 'control');

        // Verify automatic feature entitlement sync
        $this->assertDatabaseHas('tenant_feature_entitlements', [
            'tenant_id' => $tenant->id,
            'feature_id' => $feature->id,
            'limit_type' => 'quota',
            'quota_limit' => 10000,
        ], 'control');

        // Test optimized query scope
        $loadedTenants = Tenant::withActivePlanAndUsers()->where('id', $tenant->id)->first();
        $this->assertTrue($loadedTenants->relationLoaded('currentSubscription'));
        $this->assertTrue($loadedTenants->relationLoaded('users'));
        $this->assertEquals(2, $loadedTenants->users_count);
    }

    public function test_api_tenant_plans_index_and_summary_endpoint(): void
    {
        $plan = Plan::create([
            'code' => 'basic_' . uniqid(),
            'name' => 'Basic Desa',
            'is_active' => true,
            'order' => 1,
        ]);

        $tenant = Tenant::create([
            'code' => 'desa-maju-' . uniqid(),
            'name' => 'Desa Maju',
            'subdomain' => 'maju' . uniqid(),
            'status' => 'active',
        ]);

        $tenant->activatePlan($plan, ['duration_months' => 6]);

        $response = $this->getJson('/api/v1/admin/tenant-plans');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertGreaterThanOrEqual(1, $response->json('summary.total_tenants'));
        $this->assertGreaterThanOrEqual(1, $response->json('summary.active_subscriptions'));
        $this->assertNotEmpty($response->json('data.data'));
    }

    public function test_api_tenant_plans_store_activates_plan_and_links_user(): void
    {
        $plan = Plan::create([
            'code' => 'pro_' . uniqid(),
            'name' => 'Paket Pro',
            'is_active' => true,
            'order' => 2,
        ]);

        $tenant = Tenant::create([
            'code' => 'desa-makmur-' . uniqid(),
            'name' => 'Desa Makmur',
            'subdomain' => 'makmur' . uniqid(),
            'status' => 'inactive',
        ]);

        $email = 'ahmad' . uniqid() . '@makmur.desa.id';
        $payload = [
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'duration_months' => 12,
            'status' => 'active',
            'admin_name' => 'Ahmad Kepala Desa',
            'admin_email' => $email,
            'admin_password' => 'rahasia123',
        ];

        $response = $this->postJson('/api/v1/admin/tenant-plans', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'tenant_name' => 'Desa Makmur',
                    'plan' => 'Paket Pro',
                    'user' => [
                        'name' => 'Ahmad Kepala Desa',
                        'email' => $email,
                    ],
                ],
            ]);

        // Verify database state
        $this->assertDatabaseHas('subscriptions', [
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ], 'control');

        $this->assertDatabaseHas('users', [
            'tenant_id' => $tenant->id,
            'email' => $email,
            'role' => 'village_admin',
        ], 'control');

        $this->assertEquals('active', $tenant->fresh()->status);
    }

    public function test_api_tenant_plans_update_and_destroy(): void
    {
        $plan1 = Plan::create(['code' => 'p1_' . uniqid(), 'name' => 'Paket 1', 'is_active' => true, 'order' => 1]);
        $plan2 = Plan::create(['code' => 'p2_' . uniqid(), 'name' => 'Paket 2 (Upgrade)', 'is_active' => true, 'order' => 2]);

        $tenant = Tenant::create([
            'code' => 'desa-sejahtera-' . uniqid(),
            'name' => 'Desa Sejahtera',
            'subdomain' => 'sejahtera' . uniqid(),
            'status' => 'active',
        ]);

        $tenant->activatePlan($plan1, ['duration_months' => 3]);

        // 1. Upgrade Plan to Plan 2
        $updateResponse = $this->putJson("/api/v1/admin/tenant-plans/{$tenant->id}", [
            'plan_id' => $plan2->id,
            'duration_months' => 12,
        ]);

        $updateResponse->assertStatus(200)
            ->assertJson(['success' => true]);

        $tenant->refresh();
        $this->assertEquals($plan2->id, $tenant->currentSubscription->plan_id);

        // 2. Deactivate Plan via DELETE
        $deleteResponse = $this->deleteJson("/api/v1/admin/tenant-plans/{$tenant->id}");

        $deleteResponse->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('subscriptions', [
            'tenant_id' => $tenant->id,
            'status' => 'cancelled',
        ], 'control');
    }

    public function test_api_tenant_plans_user_management(): void
    {
        $tenant = Tenant::create([
            'code' => 'desa-cahaya-' . uniqid(),
            'name' => 'Desa Cahaya',
            'subdomain' => 'cahaya' . uniqid(),
            'status' => 'active',
        ]);

        $email = 'operator' . uniqid() . '@cahaya.desa.id';

        // 1. Add User to Tenant
        $storeUserResponse = $this->postJson("/api/v1/admin/tenant-plans/{$tenant->id}/users", [
            'name' => 'Operator Baru',
            'email' => $email,
            'role' => 'operator',
            'password' => 'desa123456',
        ]);

        $storeUserResponse->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Operator Baru',
                    'email' => $email,
                    'role' => 'operator',
                ],
            ]);

        $userId = $storeUserResponse->json('data.id');

        // 2. Detach User from Tenant
        $removeUserResponse = $this->deleteJson("/api/v1/admin/tenant-plans/{$tenant->id}/users/{$userId}");

        $removeUserResponse->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertNull(User::find($userId)->tenant_id);
    }

    public function test_admin_entitlements_page_renders_cleanly(): void
    {
        $response = $this->get('/admin/entitlements');

        $response->assertStatus(200)
            ->assertSee('Aktivasi & Manajemen Paket Tenant')
            ->assertSee('Total Tenant Desa')
            ->assertSee('Paket Langganan Aktif');
    }
}
