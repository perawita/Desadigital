<?php

namespace Tests\Feature;

use App\Models\Control\Module;
use App\Models\Control\Plan;
use App\Models\Control\PlanPrice;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PlanSyncIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    protected function connectionsToTransact(): array
    {
        return ['control', 'shared'];
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\PlatformArchitectureSeeder::class);
        $this->seed(\Database\Seeders\AdminAndLandingSeeder::class);
        $this->actingAsAdmin();
    }

    /**
     * Skenario 1: Ubah harga paket Pro 12 Bulan (misal dari 2.4jt menjadi 2.0jt),
     * rumus diskon dihitung otomatis dan tersinkron ke GET /api/v1/plans.
     */
    public function test_admin_can_update_multi_duration_prices_and_see_auto_discount(): void
    {
        Cache::forget('public_plans');

        $proPlan = Plan::where('code', 'pro')->first();
        $this->assertNotNull($proPlan, 'Paket Pro harus ada di database.');

        // 1. Admin memperbarui harga durasi 12 bulan
        $response = $this->putJson("/api/v1/admin/plans/{$proPlan->id}", [
            'name' => 'Paket Pro Desa Mandiri',
            'prices' => [
                [
                    'duration_months' => 12,
                    'original_price' => 2400000,
                    'price' => 2000000,
                    'discount_price' => 2000000,
                ],
                [
                    'duration_months' => 6,
                    'original_price' => 1300000,
                    'price' => 1100000,
                    'discount_price' => 1100000,
                ],
                [
                    'duration_months' => 3,
                    'original_price' => 700000,
                    'price' => 600000,
                    'discount_price' => 600000,
                ],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        // Verifikasi database control
        $this->assertDatabaseHas('plan_prices', [
            'plan_id' => $proPlan->id,
            'duration_months' => 12,
            'original_price' => 2400000,
            'discount_price' => 2000000,
            'discount_percent' => 17, // round((2400000 - 2000000) / 2400000 * 100) = 17%
        ], 'control');

        // 2. Akses endpoint publik GET /api/v1/plans
        $publicRes = $this->getJson('/api/v1/plans');
        $publicRes->assertStatus(200)
            ->assertJson(['success' => true]);

        $plansData = collect($publicRes->json('data'));
        $proPublic = $plansData->firstWhere('id', 'pro');

        $this->assertNotNull($proPublic);
        $this->assertEquals(2400000, $proPublic['pricing']['12']['originalPrice']);
        $this->assertEquals(2000000, $proPublic['pricing']['12']['discountPrice']);
        $this->assertEquals(17, $proPublic['pricing']['12']['discountPercent']);

        // Verifikasi durasi 6 & 3 bulan
        $this->assertEquals(1300000, $proPublic['pricing']['6']['originalPrice']);
        $this->assertEquals(1100000, $proPublic['pricing']['6']['discountPrice']);
        $this->assertEquals(700000, $proPublic['pricing']['3']['originalPrice']);
        $this->assertEquals(600000, $proPublic['pricing']['3']['discountPrice']);
    }

    /**
     * Skenario 2: Centang / uncheck modul (misal modul "asset_management" pada paket Basic).
     * Daftar includedModules otomatis ter-update di publik.
     */
    public function test_admin_can_toggle_module_inclusion_and_reflects_in_public_plans(): void
    {
        Cache::forget('public_plans');

        $basicPlan = Plan::where('code', 'basic')->orWhere('code', 'starter')->first();
        $this->assertNotNull($basicPlan);

        $assetMod = Module::where('code', 'asset_management')->first();
        $residentMod = Module::where('code', 'resident_management')->first();
        $this->assertNotNull($assetMod);
        $this->assertNotNull($residentMod);

        // 1. Centang modul Manajemen Aset pada paket basic
        $resAttach = $this->putJson("/api/v1/admin/plans/{$basicPlan->id}", [
            'modules' => ['resident_management', 'asset_management'],
        ]);
        $resAttach->assertStatus(200);

        // Periksa di API publik
        $publicRes1 = $this->getJson('/api/v1/plans');
        $publicData1 = collect($publicRes1->json('data'))->firstWhere('id', $basicPlan->code);
        $this->assertContains('asset_management', $publicData1['includedModules']);
        $this->assertContains('resident_management', $publicData1['includedModules']);

        // 2. Uncheck modul Manajemen Aset
        $resDetach = $this->putJson("/api/v1/admin/plans/{$basicPlan->id}", [
            'modules' => ['resident_management'],
        ]);
        $resDetach->assertStatus(200);

        // Periksa di API publik
        $publicRes2 = $this->getJson('/api/v1/plans');
        $publicData2 = collect($publicRes2->json('data'))->firstWhere('id', $basicPlan->code);
        $this->assertNotContains('asset_management', $publicData2['includedModules']);
        $this->assertContains('resident_management', $publicData2['includedModules']);
    }

    /**
     * Skenario 3: Nonaktifkan paket (is_active = false).
     * Paket otomatis TIDAK TAMPIL di /api/v1/plans dan website publik.
     */
    public function test_deactivating_plan_in_admin_hides_it_from_public_plans_and_landing(): void
    {
        Cache::forget('public_plans');

        $targetPlan = Plan::where('code', 'standard')->first();
        $this->assertNotNull($targetPlan);

        // 1. Nonaktifkan paket
        $hideResponse = $this->putJson("/api/v1/admin/plans/{$targetPlan->id}", [
            'is_active' => false,
        ]);
        $hideResponse->assertStatus(200);

        // 2. Cek API Publik: Paket standard tidak boleh muncul
        $publicRes = $this->getJson('/api/v1/plans');
        $plansCodes = collect($publicRes->json('data'))->pluck('id')->toArray();
        $this->assertNotContains('standard', $plansCodes);

        // 3. Aktifkan kembali paket
        $activateResponse = $this->putJson("/api/v1/admin/plans/{$targetPlan->id}", [
            'is_active' => true,
        ]);
        $activateResponse->assertStatus(200);

        // 4. Cek API Publik: Paket standard muncul kembali
        $publicRes2 = $this->getJson('/api/v1/plans');
        $plansCodes2 = collect($publicRes2->json('data'))->pluck('id')->toArray();
        $this->assertContains('standard', $plansCodes2);
    }

    /**
     * Skenario 4: Reorder urutan kartu paket (geser Enterprise menjadi paling kiri / urutan #1).
     */
    public function test_reordering_plan_changes_order_and_card_sequence(): void
    {
        Cache::forget('public_plans');

        $enterprise = Plan::where('code', 'enterprise')->first();
        $this->assertNotNull($enterprise);

        // Reorder Enterprise menjadi urutan 1
        $reorderResponse = $this->putJson("/api/v1/admin/plans/{$enterprise->id}", [
            'order' => 1,
            'sort_order' => 1,
        ]);
        $reorderResponse->assertStatus(200);

        // Berikan paket lain urutan lebih besar
        Plan::where('id', '!=', $enterprise->id)->update(['order' => 5, 'sort_order' => 5]);
        Cache::forget('public_plans');

        // Akses API publik
        $publicRes = $this->getJson('/api/v1/plans');
        $data = $publicRes->json('data');

        // Paket pertama harus Enterprise
        $this->assertEquals('enterprise', $data[0]['id']);
        $this->assertEquals(1, $data[0]['order']);
        $this->assertTrue($data[0]['isCustomPrice']);
    }
}
