<?php

namespace Tests\Feature;

use App\Models\Control\Module;
use App\Models\Control\Plan;
use App\Models\Control\Tenant;
use Database\Seeders\PlatformArchitectureSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanEndpointTest extends TestCase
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

    public function test_public_can_browse_plans_catalog_and_view_detail(): void
    {
        // 1. Browse Catalog
        $response = $this->getJson('/api/v1/plans');
        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'code',
                        'name',
                        'prices',
                        'modules',
                        'features',
                    ],
                ],
            ]);

        // 2. View Detail by code
        $detailResponse = $this->getJson('/api/v1/plans/pro');
        $detailResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'code' => 'pro',
                    'name' => 'Paket Pro',
                ],
            ]);
    }

    public function test_tenant_can_view_current_active_plan(): void
    {
        $response = $this->withHeader('X-Tenant-Code', 'desa-sukamaju')
            ->getJson('/api/v1/tenant/plan');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'tenant' => [
                    'code' => 'desa-sukamaju',
                ],
            ])
            ->assertJsonStructure([
                'subscription' => [
                    'id',
                    'status',
                    'plan',
                ],
                'active_modules',
                'entitlements',
            ]);
    }

    public function test_tenant_can_subscribe_or_switch_plan(): void
    {
        $response = $this->withHeader('X-Tenant-Code', 'desa-sukamaju')
            ->postJson('/api/v1/tenant/plan/subscribe', [
                'plan_code' => 'basic',
                'billing_cycle' => 'monthly',
                'duration_months' => 6,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('subscriptions', [
            'tenant_id' => Tenant::where('code', 'desa-sukamaju')->first()->id,
            'plan_id' => Plan::where('code', 'basic')->first()->id,
            'status' => 'active',
        ], 'control');
    }

    public function test_admin_can_crud_plan(): void
    {
        $this->actingAsAdmin();
        $residentMod = Module::where('code', 'resident_management')->first();

        // 1. Create Plan
        $createResponse = $this->postJson('/api/v1/admin/plans', [
            'code' => 'enterprise',
            'name' => 'Paket Enterprise',
            'description' => 'Paket custom skala kabupaten',
            'is_active' => true,
            'sort_order' => 3,
            'prices' => [
                [
                    'billing_cycle' => 'yearly',
                    'price' => 10000000,
                    'currency' => 'IDR',
                ],
            ],
            'modules' => [
                ['id' => $residentMod->id, 'is_included' => true],
            ],
        ]);

        $createResponse->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'code' => 'enterprise',
                    'name' => 'Paket Enterprise',
                ],
            ]);

        $newPlanId = $createResponse->json('data.id');

        // 2. Update Plan
        $updateResponse = $this->putJson("/api/v1/admin/plans/{$newPlanId}", [
            'name' => 'Paket Enterprise Plus',
        ]);

        $updateResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Paket Enterprise Plus',
                ],
            ]);

        // 3. Delete Plan
        $deleteResponse = $this->deleteJson("/api/v1/admin/plans/{$newPlanId}");
        $deleteResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseMissing('plans', ['id' => $newPlanId], 'control');
    }
}
