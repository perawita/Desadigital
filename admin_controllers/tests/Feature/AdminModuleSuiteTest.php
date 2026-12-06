<?php

namespace Tests\Feature;

use App\Models\Control\Feature;
use App\Models\Control\Module;
use App\Models\Control\ModuleDevelopment;
use App\Models\Control\ModuleSubmission;
use App\Models\Control\ModuleVersion;
use App\Models\Control\Plan;
use App\Models\Control\Tenant;
use App\Models\Control\TenantRegistration;
use App\Models\User;
use Database\Seeders\PlatformArchitectureSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModuleSuiteTest extends TestCase
{
    use RefreshDatabase;

    protected function connectionsToTransact(): array
    {
        return ['control', 'shared'];
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PlatformArchitectureSeeder::class);
        $admin = User::firstOrCreate(
            ['email' => 'admin@sid.go.id'],
            [
                'name' => 'Super Administrator',
                'role' => 'superadmin',
                'status' => 'active',
                'password' => bcrypt('secret123'),
            ]
        );
        $this->actingAs($admin);
        \Laravel\Sanctum\Sanctum::actingAs($admin);
    }

    public function test_admin_dashboard_stats(): void
    {
        $response = $this->getJson('/api/v1/admin/dashboard/stats');
        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure([
                'data' => [
                    'tenants' => ['total', 'active', 'trial', 'suspended'],
                    'registrations' => ['pending'],
                    'modules' => ['total', 'published'],
                    'financials' => ['estimated_mrr'],
                ],
            ]);
    }

    public function test_admin_module_management(): void
    {
        // 1. Create module
        $create = $this->postJson('/api/v1/admin/modules', [
            'code' => 'finance_module',
            'name' => 'Keuangan Desa',
            'status' => 'draft',
            'is_core' => false,
        ]);
        $create->assertStatus(201);
        $moduleId = $create->json('data.id');

        // 2. Toggle status
        $toggle = $this->patchJson("/api/v1/admin/modules/{$moduleId}/status", [
            'status' => 'published',
        ]);
        $toggle->assertStatus(200)
            ->assertJsonPath('data.status', 'published');
    }

    public function test_admin_plan_management_and_reorder(): void
    {
        $plan = Plan::where('code', 'pro')->first();

        // 1. Update plan
        $update = $this->putJson("/api/v1/admin/plans/{$plan->id}", [
            'tier_tag' => 'Terlaris',
            'is_popular' => true,
        ]);
        $update->assertStatus(200);

        // 2. Reorder plan
        $reorder = $this->patchJson("/api/v1/admin/plans/{$plan->id}/reorder", [
            'direction' => 'up',
        ]);
        $reorder->assertStatus(200);
    }

    public function test_admin_village_tenant_management(): void
    {
        $tenant = Tenant::where('code', 'desa-sukamaju')->first();

        // 1. Get tenants list
        $list = $this->getJson('/api/v1/admin/tenants');
        $list->assertStatus(200)
            ->assertJson(['success' => true]);

        // 2. Toggle status to suspended
        $toggle = $this->patchJson("/api/v1/admin/tenants/{$tenant->id}/status", [
            'status' => 'suspended',
        ]);
        $toggle->assertStatus(200)
            ->assertJsonPath('data.status', 'suspended');

        // 3. Export CSV
        $export = $this->get('/api/v1/admin/tenants/export/csv');
        $export->assertStatus(200);
        $this->assertTrue(str_contains($export->headers->get('content-type'), 'text/csv'));
    }

    public function test_admin_tenant_registration_approval_workflow(): void
    {
        $plan = Plan::where('code', 'basic')->first();

        // 1. Create a registration request
        $reg = TenantRegistration::create([
            'village_name' => 'Mekarsari',
            'district' => 'Cipanas',
            'regency' => 'Cianjur',
            'province' => 'Jawa Barat',
            'applicant_name' => 'H. Mulyadi',
            'applicant_email' => 'kades@mekarsari.desa.id',
            'applicant_phone' => '081999888777',
            'plan_id' => $plan->id,
            'status' => 'pending',
        ]);

        // 2. Admin approves the registration
        $approve = $this->postJson("/api/v1/admin/registrations/{$reg->id}/approve");
        $approve->assertStatus(200)
            ->assertJson(['success' => true]);

        // 3. Verify tenant was created and registration marked approved
        $reg->refresh();
        $this->assertEquals('approved', $reg->status);
        $this->assertNotNull($reg->tenant_id);

        $this->assertDatabaseHas('tenants', [
            'id' => $reg->tenant_id,
            'name' => 'Desa Mekarsari',
            'status' => 'active',
        ], 'control');
    }

    public function test_admin_tenant_entitlement_override(): void
    {
        $tenant = Tenant::where('code', 'desa-sukamaju')->first();
        $feature = Feature::where('code', 'max_residents')->first();

        // Override resident quota to 15000
        $override = $this->putJson("/api/v1/admin/tenant-entitlements/{$tenant->id}/overrides", [
            'feature_id' => $feature->id,
            'quota_limit' => 15000,
        ]);

        $override->assertStatus(200)
            ->assertJsonPath('data.quota_limit', 15000);
    }

    public function test_admin_developer_submission_review(): void
    {
        $module = Module::where('code', 'resident_management')->first();
        $user = User::first();

        $version = ModuleVersion::first();

        $dev = ModuleDevelopment::create([
            'module_id' => $module->id,
            'developer_id' => $user->id,
            'branch_name' => 'feature/new-docs',
            'status' => 'in_progress',
        ]);

        $sub = ModuleSubmission::create([
            'module_development_id' => $dev->id,
            'module_version_id' => $version->id,
            'submitted_by' => $user->id,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        // Submit review
        $review = $this->postJson("/api/v1/admin/developers/submissions/{$sub->id}/review", [
            'review_status' => 'approved',
            'feedback' => 'Kode sudah memenuhi standar SID.',
        ]);

        $review->assertStatus(200)
            ->assertJson(['success' => true]);

        $sub->refresh();
        $this->assertEquals('approved', $sub->status);
    }

    public function test_admin_platform_settings(): void
    {
        $response = $this->putJson('/api/v1/admin/settings', [
            'settings' => [
                ['key' => 'api_rate_limit', 'value' => '100', 'type' => 'integer', 'group' => 'api'],
                ['key' => 'maintenance_mode', 'value' => 'false', 'type' => 'boolean', 'group' => 'maintenance'],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    public function test_admin_profile_and_password(): void
    {
        $user = User::first();
        $user->update(['password' => bcrypt('secret123')]);

        // 1. Get profile
        $getProfile = $this->actingAs($user)->getJson('/api/v1/admin/profile');
        $getProfile->assertStatus(200)
            ->assertJson(['success' => true]);

        // 2. Update password
        $updatePass = $this->actingAs($user)->putJson('/api/v1/admin/profile/password', [
            'current_password' => 'secret123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);
        $updatePass->assertStatus(200)
            ->assertJson(['success' => true]);
    }
}
