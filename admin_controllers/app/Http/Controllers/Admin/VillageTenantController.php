<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\Desa;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VillageTenantController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Tenant::with(['desa', 'user', 'currentSubscription.plan', 'tenantModules', 'entitlements'])
            ->latest('id_tenant');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('subdomain', 'like', "%{$search}%")
                    ->orWhere('custom_domain', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('contact_email', 'like', "%{$search}%")
                    ->orWhereHas('desa', function ($dq) use ($search) {
                        $dq->where('nama_desa', 'like', "%{$search}%")
                            ->orWhere('kecamatan', 'like', "%{$search}%")
                            ->orWhere('kabupaten', 'like', "%{$search}%")
                            ->orWhere('provinsi', 'like', "%{$search}%")
                            ->orWhere('nama_kades', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $tenants = $query->paginate($request->input('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $tenants,
            'summary' => [
                'total_tenants' => Tenant::count(),
                'active_tenants' => Tenant::where('status', 'active')->count(),
                'trial_tenants' => Tenant::where('status', 'trial')->count(),
                'inactive_tenants' => Tenant::whereNotIn('status', ['active', 'trial'])->count(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $tenant = Tenant::with([
            'desa',
            'user',
            'currentSubscription.plan.prices',
            'tenantModules.module',
            'entitlements.feature',
            'subscriptions.plan',
            'users',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $tenant,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:100|unique:control.tenants,code',
            'subdomain' => 'nullable|string|max:100|unique:control.tenants,subdomain',
            'custom_domain' => 'nullable|string|max:150|unique:control.tenants,custom_domain',
            'id_user' => 'nullable|exists:control.users,id',
            'id_desa' => 'nullable|exists:control.desa,id_desa',
            'kades_name' => 'nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'district' => 'nullable|string|max:255',
            'regency' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'status' => 'nullable|in:active,suspended,inactive,trial',
        ]);

        $code = $validated['code'] ?? Str::slug($validated['name']);
        $counter = 1;
        $baseCode = $code;
        while (Tenant::where('code', $code)->exists()) {
            $code = "{$baseCode}-{$counter}";
            $counter++;
        }

        $subdomain = $validated['subdomain'] ?? strtolower(preg_replace('/[^a-z0-9]/', '', $code));
        $customDomain = $validated['custom_domain'] ?? null;

        // 1. Buat atau hubungkan entitas Data Desa
        $desaId = $validated['id_desa'] ?? null;
        if (!$desaId) {
            $desa = Desa::create([
                'nama_desa' => $validated['name'],
                'kode_desa' => $code,
                'kecamatan' => $validated['district'] ?? null,
                'kabupaten' => $validated['regency'] ?? null,
                'provinsi' => $validated['province'] ?? null,
                'alamat_kantor' => $validated['address'] ?? null,
                'nama_kades' => $validated['kades_name'] ?? $validated['contact_person'] ?? null,
                'telepon_desa' => $validated['contact_phone'] ?? null,
                'email_desa' => $validated['contact_email'] ?? null,
            ]);
            $desaId = $desa->id_desa ?? $desa->id;
        }

        // 2. Buat atau hubungkan entitas Member User
        $userId = $validated['id_user'] ?? null;
        if (!$userId && !empty($validated['contact_email'])) {
            $user = User::firstOrCreate(
                ['email' => $validated['contact_email']],
                [
                    'name' => $validated['contact_person'] ?? $validated['name'] . ' Admin',
                    'nama_depan' => explode(' ', $validated['contact_person'] ?? 'Admin')[0],
                    'nama_belakang' => explode(' ', $validated['contact_person'] ?? '')[1] ?? '',
                    'nomer' => $validated['contact_phone'] ?? null,
                    'role' => 'tenant',
                    'status' => 'active',
                    'password' => Hash::make('desa123456'),
                ]
            );
            $userId = $user->id_user ?? $user->id;
        }

        // 3. Buat entitas Tenant
        $tenant = Tenant::create([
            'id_user' => $userId,
            'id_desa' => $desaId,
            'name' => $validated['name'],
            'code' => $code,
            'subdomain' => $subdomain,
            'custom_domain' => $customDomain,
            'kades_name' => $validated['kades_name'] ?? null,
            'contact_person' => $validated['contact_person'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,
            'district' => $validated['district'] ?? null,
            'regency' => $validated['regency'] ?? null,
            'province' => $validated['province'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'] ?? 'active',
        ]);

        if (!$tenant->id_tenant) {
            $tenant->update(['id_tenant' => $tenant->id]);
        }

        if ($userId) {
            User::where('id_user', $userId)->update(['tenant_id' => $tenant->id]);
        }

        // 4. Aktivasi Paket Langganan Awal jika dipilih di form admin
        $planId = $request->input('initial_plan_id') ?? $request->input('plan_id') ?? $request->input('id_plan');
        $durationMonths = (int) ($request->input('initial_duration') ?? $request->input('duration_months') ?? $request->input('durasi') ?? 12);
        if ($planId) {
            $plan = \App\Models\Control\Plan::find($planId);
            if ($plan) {
                $tenant->activatePlan($plan, [
                    'duration_months' => $durationMonths,
                    'status' => 'active',
                ]);
            }
        }

        SystemActivity::log('CREATE_TENANT', "Menambahkan tenant desa baru: {$tenant->name} ({$tenant->code})", tenantId: $tenant->id);

        return response()->json([
            'success' => true,
            'message' => "Tenant desa {$tenant->name} berhasil ditambahkan.",
            'data' => $tenant->load(['desa', 'user', 'currentSubscription.plan']),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $tenant = Tenant::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'id_user' => 'nullable|exists:control.users,id',
            'id_desa' => 'nullable|exists:control.desa,id_desa',
            'kades_name' => 'nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'district' => 'nullable|string|max:255',
            'regency' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'subdomain' => 'nullable|string|unique:control.tenants,subdomain,' . $id,
            'custom_domain' => 'nullable|string|unique:control.tenants,custom_domain,' . $id,
            'status' => 'nullable|in:active,suspended,inactive,trial',
        ]);

        $tenant->update($validated);

        // Update entitas desa jika ada
        if ($tenant->desa) {
            $desaData = [];
            if (isset($validated['name'])) $desaData['nama_desa'] = $validated['name'];
            if (isset($validated['district'])) $desaData['kecamatan'] = $validated['district'];
            if (isset($validated['regency'])) $desaData['kabupaten'] = $validated['regency'];
            if (isset($validated['province'])) $desaData['provinsi'] = $validated['province'];
            if (isset($validated['address'])) $desaData['alamat_kantor'] = $validated['address'];
            if (isset($validated['kades_name'])) $desaData['nama_kades'] = $validated['kades_name'];
            if (isset($validated['contact_phone'])) $desaData['telepon_desa'] = $validated['contact_phone'];
            if (isset($validated['contact_email'])) $desaData['email_desa'] = $validated['contact_email'];

            if (!empty($desaData)) {
                $tenant->desa->update($desaData);
            }
        }

        SystemActivity::log('UPDATE_TENANT', "Memperbarui profil desa: {$tenant->name}", tenantId: $tenant->id);

        return response()->json([
            'success' => true,
            'message' => 'Data desa berhasil diperbarui.',
            'data' => $tenant->load(['desa', 'user']),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $tenant = Tenant::findOrFail($id);
        $name = $tenant->name;

        SystemActivity::log('DELETE_TENANT', "Menghapus tenant desa: {$name} (ID: {$id})", tenantId: null);

        $tenant->delete();

        return response()->json([
            'success' => true,
            'message' => "Tenant desa {$name} berhasil dihapus.",
        ]);
    }

    public function toggleStatus(Request $request, int $id): JsonResponse
    {
        $tenant = Tenant::findOrFail($id);

        if ($request->filled('status')) {
            $validated = $request->validate([
                'status' => 'required|in:active,suspended,inactive,trial',
            ]);
            $newStatus = $validated['status'];
        } else {
            $newStatus = $tenant->status === 'active' ? 'inactive' : 'active';
        }

        $oldStatus = $tenant->status;
        $tenant->update(['status' => $newStatus]);

        SystemActivity::log(
            'TOGGLE_TENANT_STATUS',
            "Mengubah status desa {$tenant->name} dari {$oldStatus} ke {$newStatus}",
            tenantId: $tenant->id
        );

        return response()->json([
            'success' => true,
            'message' => "Status desa {$tenant->name} berhasil diubah menjadi {$newStatus}.",
            'status' => $newStatus,
            'data' => $tenant->load(['desa', 'user']),
        ]);
    }

    public function exportCsv(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="daftar_desa_sid_' . date('Y-m-d') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID Tenant', 'Kode Desa', 'Nama Desa', 'Subdomain', 'Custom Domain', 'Status', 'Kepala Desa', 'Email', 'Telepon', 'Terdaftar']);

            Tenant::with('desa')->chunk(200, function ($tenants) use ($handle) {
                foreach ($tenants as $t) {
                    fputcsv($handle, [
                        $t->id_tenant ?? $t->id,
                        $t->code,
                        $t->name,
                        $t->subdomain ? $t->subdomain . '.desadigital.id' : '-',
                        $t->custom_domain ?: '-',
                        $t->status,
                        $t->kades_name ?: $t->contact_person,
                        $t->contact_email,
                        $t->contact_phone,
                        $t->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
