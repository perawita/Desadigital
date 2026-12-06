<?php

namespace Tests\Feature;

use App\Models\Control\Plan;
use App\Models\Control\Tenant;
use App\Models\Control\TenantRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TenantRegistrationWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    protected function connectionsToTransact(): array
    {
        return ['control', 'shared'];
    }

    public function test_tenant_order_form_submission_with_exact_fields_from_image(): void
    {
        $plan = Plan::create([
            'code' => 'pro_' . uniqid(),
            'name' => 'Pro Desa Mandiri',
            'is_active' => true,
            'order' => 1,
        ]);

        // Payload matching the form fields from the image
        $payload = [
            'village_name' => 'Desa Sukamaju',
            'requested_subdomain' => 'sukamaju',
            'district' => 'Kec. Paseh',
            'regency' => 'Kabupaten Bandung',
            'province' => 'Jawa Barat',
            'address' => 'Jl. Raya Cipaku No. 45, Desa Sukamaju',
            'kades_name' => 'Drs. H. Mamat Rohimat',
            'applicant_name' => 'Asep Supriatna, S.Kom',
            'applicant_email' => 'desa.sukamaju.' . uniqid() . '@gmail.com',
            'applicant_phone' => '0812-2244-8890',
            'plan_id' => $plan->id,
            'duration_months' => 12,
        ];

        // 1. Submit through POST /api/v1/register-village
        $response = $this->postJson('/api/v1/register-village', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'village_name' => 'Desa Sukamaju',
                    'requested_subdomain' => 'sukamaju',
                    'district' => 'Kec. Paseh',
                    'regency' => 'Kabupaten Bandung',
                    'province' => 'Jawa Barat',
                    'address' => 'Jl. Raya Cipaku No. 45, Desa Sukamaju',
                    'kades_name' => 'Drs. H. Mamat Rohimat',
                    'applicant_name' => 'Asep Supriatna, S.Kom',
                    'duration_months' => 12,
                    'status' => 'pending',
                ],
            ]);

        $registrationId = $response->json('data.id');

        // Verify in database
        $this->assertDatabaseHas('tenant_registrations', [
            'id' => $registrationId,
            'village_name' => 'Desa Sukamaju',
            'requested_subdomain' => 'sukamaju',
            'kades_name' => 'Drs. H. Mamat Rohimat',
            'status' => 'pending',
        ], 'control');

        // 2. Admin Approves the registration
        $this->actingAsAdmin();
        $approveResponse = $this->postJson("/api/v1/admin/registrations/{$registrationId}/approve", [
            'subdomain' => 'sukamaju',
        ]);

        $approveResponse->assertStatus(200)
            ->assertJson(['success' => true]);

        // 3. Verify Tenant created with full fields
        $tenant = Tenant::where('subdomain', 'sukamaju')->first();
        $this->assertNotNull($tenant);
        $this->assertEquals('Desa Sukamaju', $tenant->name);
        $this->assertEquals('Drs. H. Mamat Rohimat', $tenant->kades_name);
        $this->assertEquals('Asep Supriatna, S.Kom', $tenant->contact_person);
        $this->assertEquals($payload['applicant_email'], $tenant->contact_email);
        $this->assertEquals('0812-2244-8890', $tenant->contact_phone);
        $this->assertEquals('Kec. Paseh', $tenant->district);
        $this->assertEquals('Kabupaten Bandung', $tenant->regency);
        $this->assertEquals('Jawa Barat', $tenant->province);
        $this->assertEquals('active', $tenant->status);

        // 4. Verify User created & linked to Tenant
        $user = User::where('email', $payload['applicant_email'])->first();
        $this->assertNotNull($user);
        $this->assertEquals($tenant->id, $user->tenant_id);
        $this->assertEquals('village_admin', $user->role);
        $this->assertEquals('Asep Supriatna, S.Kom', $user->name);
        $this->assertEquals($tenant->id, $user->tenant->id);

        // 5. Verify Subscription active & Plan relationship
        $this->assertNotNull($tenant->currentSubscription);
        $this->assertEquals($plan->id, $tenant->currentSubscription->plan_id);
        $this->assertTrue($tenant->currentSubscription->isActive());
        $this->assertEquals($plan->name, $tenant->plan->name);
    }
}
