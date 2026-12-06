<?php

namespace Tests\Feature;

use App\Models\Control\Feature;
use App\Models\Control\Module;
use App\Models\Control\Tenant;
use App\Models\Control\TenantFeature;
use App\Models\Control\TenantFeatureEntitlement;
use App\Models\Control\TenantModule;
use App\Models\Shared\Resident;
use Database\Seeders\PlatformArchitectureSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SaaSSidArchitectureTest extends TestCase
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
    }

    public function test_priority_tables_exist_in_control_and_shared_databases(): void
    {
        $controlTables = [
            // Module Management
            'module_categories',
            'modules',
            'module_versions',
            'module_releases',
            'module_dependencies',

            // API Contract Management
            'api_contracts',
            'api_contract_versions',
            'api_endpoints',
            'api_endpoint_parameters',
            'api_schemas',
            'api_endpoint_permissions',

            // Feature Management
            'features',
            'module_features',
            'feature_limits',

            // Plan Management
            'plans',
            'plan_prices',
            'plan_modules',
            'plan_features',

            // Subscription & Tenant Management
            'tenants',
            'subscriptions',
            'tenant_modules',
            'tenant_features',
            'tenant_feature_entitlements',

            // Developer Management
            'module_developments',
            'module_submissions',
            'module_reviews',
        ];

        foreach ($controlTables as $table) {
            $this->assertTrue(
                Schema::connection('control')->hasTable($table),
                "Table '{$table}' should exist in 'control' database connection."
            );
        }

        $sharedTables = [
            'residents',
            'letters',
        ];

        foreach ($sharedTables as $table) {
            $this->assertTrue(
                Schema::connection('shared')->hasTable($table),
                "Table '{$table}' should exist in 'shared' database connection."
            );
        }
    }

    public function test_tenant_context_middleware_blocks_unidentified_tenant(): void
    {
        $response = $this->getJson('/api/v1/residents');
        $response->assertStatus(400)
            ->assertJson(['success' => false]);
    }

    public function test_tenant_context_resolves_and_allows_active_module_and_feature(): void
    {
        $response = $this->withHeader('X-Tenant-Code', 'desa-sukamaju')
            ->getJson('/api/v1/residents');

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    public function test_module_middleware_blocks_inactive_module(): void
    {
        // Deactivate resident_management for desa-sukamaju
        $tenant = Tenant::where('code', 'desa-sukamaju')->first();
        $module = Module::where('code', 'resident_management')->first();
        $module->update(['is_core' => false]);

        TenantModule::where('tenant_id', $tenant->id)
            ->where('module_id', $module->id)
            ->update(['status' => 'inactive']);

        $response = $this->withHeader('X-Tenant-Code', 'desa-sukamaju')
            ->getJson('/api/v1/residents');

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'error_code' => 'MODULE_INACTIVE',
            ]);
    }

    public function test_feature_middleware_blocks_disabled_feature(): void
    {
        $tenant = Tenant::where('code', 'desa-sukamaju')->first();
        $feature = Feature::where('code', 'resident_view')->first();

        // Disable resident_view feature
        TenantFeature::where('tenant_id', $tenant->id)
            ->where('feature_id', $feature->id)
            ->update(['is_enabled' => false]);

        $response = $this->withHeader('X-Tenant-Code', 'desa-sukamaju')
            ->getJson('/api/v1/residents');

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'error_code' => 'FEATURE_DISABLED',
            ]);
    }

    public function test_quota_middleware_and_tenant_isolation_on_resident_creation(): void
    {
        $tenant = Tenant::where('code', 'desa-sukamaju')->first();
        $feature = Feature::where('code', 'max_residents')->first();

        // 1. Successful creation under quota
        $response = $this->withHeader('X-Tenant-Code', 'desa-sukamaju')
            ->postJson('/api/v1/residents', [
                'nik' => '3201010101900001',
                'nama' => 'Budi Santoso',
                'jenis_kelamin' => 'L',
                'alamat' => 'RT 01 RW 02 Dusun Mawar',
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Penduduk berhasil ditambahkan.',
            ]);

        // Verify resident belongs to tenant
        $resident = Resident::where('nik', '3201010101900001')->first();
        $this->assertNotNull($resident);
        $this->assertEquals($tenant->id, $resident->tenant_id);

        // 2. Set quota limit to 1 and used to 1 -> Should be blocked with HTTP 429
        TenantFeatureEntitlement::where('tenant_id', $tenant->id)
            ->where('feature_id', $feature->id)
            ->update(['quota_limit' => 1, 'quota_used' => 1]);

        $quotaExceededResponse = $this->withHeader('X-Tenant-Code', 'desa-sukamaju')
            ->postJson('/api/v1/residents', [
                'nik' => '3201010101900002',
                'nama' => 'Siti Aminah',
                'jenis_kelamin' => 'P',
                'alamat' => 'RT 02 RW 02 Dusun Melati',
            ]);

        $quotaExceededResponse->assertStatus(429)
            ->assertJson([
                'success' => false,
                'error_code' => 'QUOTA_EXCEEDED',
            ]);
    }
}
