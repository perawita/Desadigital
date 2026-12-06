<?php

namespace Tests\Feature;

use App\Models\Control\Plan;
use App\Models\Control\Tenant;
use App\Models\Control\TenantRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LandingAndAdminWebTest extends TestCase
{
    public function test_root_url_redirects_to_admin_portal(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/admin');
    }

    public function test_village_can_submit_registration_from_landing(): void
    {
        $plan = Plan::first();

        $payload = [
            'village_name' => 'Desa Rancamanyar',
            'village_code' => '32.04.11.2005',
            'district' => 'Baleendah',
            'regency' => 'Bandung',
            'province' => 'Jawa Barat',
            'applicant_name' => 'H. Endang Suhendar',
            'applicant_position' => 'Kepala Desa',
            'applicant_email' => 'kades@rancamanyar.desa.id',
            'applicant_phone' => '081234567890',
            'sk_kades_number' => '141/09-SK/RCM/2026',
            'plan_id' => $plan?->id,
        ];

        $response = $this->post('/register-village', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tenant_registrations', [
            'village_name' => 'Desa Rancamanyar',
            'status' => 'pending',
        ], 'control');
    }

    public function test_super_admin_dashboard_renders_successfully(): void
    {
        $this->actingAsAdmin();
        $response = $this->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Platform Overview');
        $response->assertSee('Total Tenant Desa');
        $response->assertSee('Permohonan Baru');
        $response->assertSee('sid_control & sid_shared', false);
    }

    public function test_super_admin_subpages_render_successfully(): void
    {
        $this->actingAsAdmin();
        $tabs = ['villages', 'registrations', 'modules', 'contracts', 'features', 'plans', 'entitlements', 'settings', 'profile'];

        foreach ($tabs as $tab) {
            $response = $this->get("/admin/{$tab}");
            $response->assertStatus(200);
        }
    }

    public function test_admin_plans_crud_ui_renders_successfully(): void
    {
        $this->actingAsAdmin();
        $response = $this->get('/admin/plans');

        $response->assertStatus(200);
        $response->assertSee('Manajemen Paket Langganan');
        $response->assertSee('Tambah Paket Baru');
        $response->assertSee('Harga Bulanan');
        $response->assertSee('Harga Tahunan');
    }

    public function test_end_to_end_data_synchronization_between_landing_admin_and_database(): void
    {
        $this->actingAsAdmin();
        $uniqueSuffix = uniqid();
        $planCode = 'desa_sync_' . $uniqueSuffix;
        $planName = 'Paket Desa Sync ' . $uniqueSuffix;
        $villageName = 'Desa Cijagra ' . $uniqueSuffix;
        $subdomain = 'cijagra' . $uniqueSuffix;

        // 1. Admin creates new plan via API
        $newPlanResponse = $this->postJson('/api/v1/admin/plans', [
            'code' => $planCode,
            'name' => $planName,
            'tier_tag' => 'Eksklusif Sync',
            'description' => 'Paket khusus integrasi penuh',
            'is_active' => true,
            'is_popular' => true,
            'sort_order' => 99,
            'prices' => [
                ['billing_cycle' => 'monthly', 'duration_months' => 1, 'price' => 775000],
                ['billing_cycle' => 'yearly', 'duration_months' => 12, 'price' => 7750000],
            ],
        ]);
        $newPlanResponse->assertStatus(201);
        $planId = $newPlanResponse->json('data.id');

        // 2. Public API endpoint immediately reflects the new plan & price
        $plansResponse = $this->getJson('/api/v1/plans');
        $plansResponse->assertStatus(200);
        $plansData = collect($plansResponse->json('data'));
        $newPlanPublic = $plansData->firstWhere('id', $planCode);
        $this->assertNotNull($newPlanPublic);
        $this->assertEquals($planName, $newPlanPublic['name']);
        $this->assertEquals(7750000, $newPlanPublic['pricing']['12']['discountPrice']);
        $this->assertEquals('Eksklusif Sync', $newPlanPublic['tierTag']);

        // 3. Public visitor submits registration for a village using the new plan
        $regResponse = $this->post('/register-village', [
            'village_name' => $villageName,
            'district' => 'Paseh',
            'regency' => 'Bandung',
            'province' => 'Jawa Barat',
            'applicant_name' => 'Drs. Tatang Hermansyah',
            'applicant_position' => 'Kepala Desa',
            'applicant_email' => "kades@{$subdomain}.desa.id",
            'applicant_phone' => '081223344556',
            'sk_kades_number' => '141/55-SK/CJG/2026',
            'plan_id' => $planId,
        ]);
        $regResponse->assertSessionHas('success');

        $registration = TenantRegistration::where('village_name', $villageName)->firstOrFail();
        $this->assertEquals('pending', $registration->status);

        // 4. Admin reviews and approves the village registration
        $approveResponse = $this->postJson("/api/v1/admin/registrations/{$registration->id}/approve", [
            'subdomain' => $subdomain,
        ]);
        $approveResponse->assertStatus(200);

        // 5. Database & Admin portal reflect the active tenant
        $this->assertDatabaseHas('tenants', [
            'name' => $villageName,
            'subdomain' => $subdomain,
            'status' => 'active',
        ], 'control');

        $adminVillagesResponse = $this->get('/admin/villages');
        $adminVillagesResponse->assertStatus(200);
        $adminVillagesResponse->assertSee($villageName);

        // 6. Admin updates platform settings, public landing reflects it
        $settingsResponse = $this->putJson('/api/v1/admin/settings', [
            'settings' => [
                'platform_name' => 'SID Nusantara Cloud Terpadu ' . $uniqueSuffix,
                'contact_support_wa' => '0899-1122-3344',
            ],
        ]);
        $settingsResponse->assertStatus(200);

        $adminSettingsResponse = $this->get('/admin/settings');
        $adminSettingsResponse->assertStatus(200);
        $adminSettingsResponse->assertSee('SID Nusantara Cloud Terpadu ' . $uniqueSuffix);
        $adminSettingsResponse->assertSee('0899-1122-3344');
    }
}
