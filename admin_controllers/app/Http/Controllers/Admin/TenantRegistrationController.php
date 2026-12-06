<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\Desa;
use App\Models\Control\Plan;
use App\Models\Control\Subscription;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\Control\TenantFeature;
use App\Models\Control\TenantFeatureEntitlement;
use App\Models\Control\TenantModule;
use App\Models\Control\TenantRegistration;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TenantRegistrationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $status = $request->input('status', 'pending');

        $registrations = TenantRegistration::with(['plan', 'reviewer', 'tenant'])
            ->when($status !== 'all', fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate($request->input('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $registrations,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $registration = TenantRegistration::with(['plan.prices', 'reviewer', 'tenant'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $registration,
        ]);
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        $registration = TenantRegistration::findOrFail($id);

        if ($registration->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => "Permohonan pendaftaran sudah berstatus {$registration->status}.",
            ], 400);
        }

        $result = DB::transaction(function () use ($registration, $request) {
            // 1. Generate slug / tenant code dari usulan subdomain atau nama desa
            $requestedSubdomain = $request->input('subdomain')
                ?: $registration->requested_subdomain
                ?: Str::slug($registration->village_name);

            $cleanSubdomain = strtolower(preg_replace('/[^a-z0-9]/', '', $requestedSubdomain));
            $baseCode = $cleanSubdomain ?: Str::slug($registration->village_name);
            $code = $baseCode;
            $counter = 1;
            while (Tenant::where('code', $code)->exists()) {
                $code = "{$baseCode}-{$counter}";
                $counter++;
            }

            // 2. Create Data Desa
            $name = str_starts_with(strtolower($registration->village_name), 'desa ')
                ? $registration->village_name
                : "Desa {$registration->village_name}";

            $address = $registration->address ?: "Kecamatan {$registration->district}, Kabupaten {$registration->regency}, Provinsi {$registration->province}";

            $desa = Desa::create([
                'nama_desa' => $name,
                'kode_desa' => $registration->village_code ?: $code,
                'kecamatan' => $registration->district,
                'kabupaten' => $registration->regency,
                'provinsi' => $registration->province,
                'alamat_kantor' => $address,
                'nama_kades' => $registration->kades_name,
                'telepon_desa' => $registration->applicant_phone,
                'email_desa' => $registration->applicant_email,
            ]);

            // 3. Create First User (Member Tenant) & hubungkan ke tenant
            $tempPassword = Str::random(10);
            $nameParts = explode(' ', trim($registration->applicant_name), 2);
            $user = User::firstOrCreate(
                ['email' => $registration->applicant_email],
                [
                    'name' => $registration->applicant_name,
                    'nama_depan' => $nameParts[0],
                    'nama_belakang' => $nameParts[1] ?? '',
                    'nomer' => $registration->applicant_phone,
                    'role' => 'village_admin',
                    'status' => 'active',
                    'password' => Hash::make($tempPassword),
                ]
            );

            // 4. Create Tenant (Member)
            $tenant = Tenant::create([
                'id_user' => $user->id_user ?? $user->id,
                'id_desa' => $desa->id_desa ?? $desa->id,
                'code' => $code,
                'name' => $name,
                'kades_name' => $registration->kades_name,
                'subdomain' => $cleanSubdomain,
                'custom_domain' => $cleanSubdomain . '.desadigital.id',
                'status' => 'active',
                'contact_person' => $registration->applicant_name,
                'contact_email' => $registration->applicant_email,
                'contact_phone' => $registration->applicant_phone,
                'address' => $address,
                'district' => $registration->district,
                'regency' => $registration->regency,
                'province' => $registration->province,
            ]);

            $user->update(['tenant_id' => $tenant->id]);

            // 5. Assign Plan & Auto-Sync Modules / Entitlements (SSOT)
            $plan = $registration->plan ?? Plan::where('code', 'basic')->first() ?? Plan::first();
            if ($plan) {
                $tenant->activatePlan($plan, [
                    'duration_months' => $registration->duration_months ?: 12,
                    'status' => 'active',
                ]);
            }

            // 5. Update Registration status
            $registration->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'tenant_id' => $tenant->id,
            ]);

            SystemActivity::log(
                'APPROVE_TENANT_REGISTRATION',
                "Menyetujui pendaftaran Desa {$registration->village_name} (Tenant: {$tenant->code})",
                tenantId: $tenant->id,
                subjectType: TenantRegistration::class,
                subjectId: $registration->id
            );

            return [
                'tenant' => $tenant,
                'admin_email' => $user->email,
                'temporary_password' => $tempPassword,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => "Permohonan pendaftaran Desa {$registration->village_name} berhasil disetujui.",
            'data' => $result,
        ]);
    }

    public function reject(Request $request, int $id): JsonResponse
    {
        $registration = TenantRegistration::findOrFail($id);

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $registration->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        SystemActivity::log(
            'REJECT_TENANT_REGISTRATION',
            "Menolak pendaftaran Desa {$registration->village_name}. Alasan: {$validated['rejection_reason']}",
            subjectType: TenantRegistration::class,
            subjectId: $registration->id
        );

        return response()->json([
            'success' => true,
            'message' => "Permohonan pendaftaran Desa {$registration->village_name} ditolak.",
            'data' => $registration,
        ]);
    }
}
