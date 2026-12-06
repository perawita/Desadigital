<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\Plan;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TenantPlanController extends Controller
{
    /**
     * Menampilkan daftar seluruh tenant beserta status paket langganan dan penggunanya.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Tenant::withActivePlanAndUsers()
            ->latest('id');

        // Pencarian nama desa atau kode
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('contact_email', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status subscription
        if ($request->filled('status')) {
            $status = $request->input('status');
            $query->whereHas('currentSubscription', function ($q) use ($status) {
                $q->where('status', $status);
            });
        }

        // Filter berdasarkan Plan ID
        if ($request->filled('plan_id')) {
            $planId = (int) $request->input('plan_id');
            $query->whereHas('currentSubscription', function ($q) use ($planId) {
                $q->where('plan_id', $planId);
            });
        }

        $perPage = (int) $request->input('per_page', 15);
        $tenants = $query->paginate($perPage);

        // Transformasi data untuk visualisasi yang mudah di frontend
        $tenants->getCollection()->transform(function (Tenant $tenant) {
            $subscription = $tenant->currentSubscription;
            $plan = $subscription?->plan;

            return [
                'id' => $tenant->id,
                'code' => $tenant->code,
                'name' => $tenant->name,
                'status' => $tenant->status,
                'contact_person' => $tenant->contact_person,
                'contact_email' => $tenant->contact_email,
                'contact_phone' => $tenant->contact_phone,
                'active_plan' => $plan ? [
                    'id' => $plan->id,
                    'code' => $plan->code,
                    'name' => $plan->name,
                    'tier_tag' => $plan->tier_tag,
                    'is_popular' => (bool) $plan->is_popular,
                ] : null,
                'subscription' => $subscription ? [
                    'id' => $subscription->id,
                    'status' => $subscription->status,
                    'starts_at' => $subscription->starts_at?->format('Y-m-d H:i'),
                    'ends_at' => $subscription->ends_at?->format('Y-m-d H:i'),
                    'remaining_days' => $subscription->remainingDays(),
                    'is_active' => $subscription->isActive(),
                ] : null,
                'users_count' => $tenant->users_count ?? $tenant->users->count(),
                'users' => $tenant->users->map(fn (User $u) => [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'role' => $u->role,
                ]),
                'modules_count' => $tenant->tenantModules->where('status', 'active')->count(),
                'created_at' => $tenant->created_at?->format('Y-m-d H:i'),
            ];
        });

        // Data master plan untuk modal aktivasi
        $availablePlans = Plan::with(['prices', 'modules'])
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        // Statistik ringkas
        $totalTenants = Tenant::count();
        $activeCount = Tenant::whereHas('currentSubscription', fn ($q) => $q->where('status', 'active'))->count();
        $trialCount = Tenant::whereHas('currentSubscription', fn ($q) => $q->where('status', 'trial'))->count();
        $noPlanCount = Tenant::doesntHave('currentSubscription')->count();

        return response()->json([
            'success' => true,
            'data' => $tenants,
            'plans' => $availablePlans,
            'summary' => [
                'total_tenants' => $totalTenants,
                'active_subscriptions' => $activeCount,
                'trial_subscriptions' => $trialCount,
                'without_active_plan' => $noPlanCount,
            ],
        ]);
    }

    /**
     * Aktivasi / Pasang paket pada tenant (Create / Assign Subscription).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:control.tenants,id',
            'plan_id' => 'required|exists:control.plans,id',
            'duration_months' => 'nullable|integer|min:1|max:60',
            'starts_at' => 'nullable|date',
            'status' => 'nullable|in:active,trial',
            'admin_name' => 'nullable|string|max:255',
            'admin_email' => 'nullable|email|max:255',
            'admin_password' => 'nullable|string|min:6',
        ]);

        return DB::connection('control')->transaction(function () use ($validated) {
            $tenant = Tenant::findOrFail($validated['tenant_id']);
            $plan = Plan::with(['modules', 'features'])->findOrFail($validated['plan_id']);

            $durationMonths = (int) ($validated['duration_months'] ?? 12);
            $startsAt = !empty($validated['starts_at']) ? Carbon::parse($validated['starts_at']) : now();
            $endsAt = (clone $startsAt)->addMonths($durationMonths);

            // 1. Eksekusi aktivasi paket & sinkronisasi modul/kuota
            $subscription = $tenant->activatePlan($plan, [
                'duration_months' => $durationMonths,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'status' => $validated['status'] ?? 'active',
            ]);

            // 2. Hubungkan atau buat user admin desa jika disediakan
            $user = null;
            if (!empty($validated['admin_email'])) {
                $user = User::firstOrNew(['email' => $validated['admin_email']]);
                $user->name = $validated['admin_name'] ?? $tenant->contact_person ?? 'Admin ' . $tenant->name;
                $user->tenant_id = $tenant->id;
                $user->role = 'village_admin';
                if (!empty($validated['admin_password']) || !$user->exists) {
                    $user->password = Hash::make($validated['admin_password'] ?? 'desa123456');
                }
                $user->save();
        if (!$user->id_user) {
            $user->update(['id_user' => $user->id]);
        }
        if (!$tenant->id_user) {
            $tenant->update(['id_user' => $user->id]);
        }
            }

            // 3. Catat audit trail
            SystemActivity::log(
                'ACTIVATE_TENANT_PLAN',
                "Mengaktifkan paket '{$plan->name}' ({$durationMonths} Bulan) untuk Desa '{$tenant->name}'",
                tenantId: $tenant->id,
                subjectType: Plan::class,
                subjectId: $plan->id,
                payload: [
                    'plan_code' => $plan->code,
                    'duration_months' => $durationMonths,
                    'ends_at' => $endsAt->toDateTimeString(),
                    'user_assigned' => $user?->email,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => "Paket '{$plan->name}' berhasil diaktifkan untuk Desa {$tenant->name}.",
                'data' => [
                    'tenant_id' => $tenant->id,
                    'tenant_name' => $tenant->name,
                    'plan' => $plan->name,
                    'subscription' => $subscription,
                    'user' => $user ? [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ] : null,
                ],
            ], 201);
        });
    }

    /**
     * Ambil rincian paket, riwayat subscription, modul dan user pada satu tenant.
     */
    public function show(int $tenantId): JsonResponse
    {
        $tenant = Tenant::with([
            'subscriptions.plan',
            'currentSubscription.plan.prices',
            'users',
            'tenantModules.module',
            'entitlements.feature',
        ])->findOrFail($tenantId);

        return response()->json([
            'success' => true,
            'data' => $tenant,
        ]);
    }

    /**
     * Perbarui / Ganti paket langganan atau perpanjang masa aktif tenant.
     */
    public function update(Request $request, int $tenantId): JsonResponse
    {
        $tenant = Tenant::findOrFail($tenantId);

        $validated = $request->validate([
            'plan_id' => 'sometimes|exists:control.plans,id',
            'duration_months' => 'nullable|integer|min:1|max:60',
            'status' => 'sometimes|in:active,trial,expired,cancelled',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
        ]);

        return DB::connection('control')->transaction(function () use ($tenant, $validated) {
            $subscription = $tenant->currentSubscription;

            // Jika mengganti plan_id
            if (!empty($validated['plan_id'])) {
                $plan = Plan::with(['modules', 'features'])->findOrFail($validated['plan_id']);
                $duration = (int) ($validated['duration_months'] ?? 12);
                $startsAt = !empty($validated['starts_at']) ? Carbon::parse($validated['starts_at']) : now();
                $endsAt = !empty($validated['ends_at']) ? Carbon::parse($validated['ends_at']) : (clone $startsAt)->addMonths($duration);

                $subscription = $tenant->activatePlan($plan, [
                    'duration_months' => $duration,
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'status' => $validated['status'] ?? 'active',
                ]);

                SystemActivity::log(
                    'CHANGE_TENANT_PLAN',
                    "Mengubah paket Desa '{$tenant->name}' ke paket '{$plan->name}'",
                    tenantId: $tenant->id,
                    subjectType: Plan::class,
                    subjectId: $plan->id
                );
            } elseif ($subscription) {
                // Hanya update atribut subscription yang ada
                $updateData = [];
                if (isset($validated['status'])) {
                    $updateData['status'] = $validated['status'];
                    if ($validated['status'] === 'cancelled') {
                        $updateData['cancelled_at'] = now();
                    }
                }
                if (isset($validated['ends_at'])) {
                    $updateData['ends_at'] = Carbon::parse($validated['ends_at']);
                } elseif (!empty($validated['duration_months'])) {
                    $baseDate = $subscription->ends_at && $subscription->ends_at->isFuture()
                        ? $subscription->ends_at
                        : now();
                    $updateData['ends_at'] = (clone $baseDate)->addMonths((int) $validated['duration_months']);
                }

                $subscription->update($updateData);

                SystemActivity::log(
                    'UPDATE_SUBSCRIPTION',
                    "Memperbarui langganan paket untuk Desa '{$tenant->name}'",
                    tenantId: $tenant->id,
                    subjectType: Tenant::class,
                    subjectId: $tenant->id,
                    payload: $updateData
                );
            }

            return response()->json([
                'success' => true,
                'message' => "Data langganan paket Desa {$tenant->name} berhasil diperbarui.",
                'data' => $tenant->loadActivePlan(),
            ]);
        });
    }

    /**
     * Nonaktifkan / Batalkan langganan paket pada tenant.
     */
    public function destroy(int $tenantId): JsonResponse
    {
        $tenant = Tenant::findOrFail($tenantId);
        $subscription = $tenant->deactivatePlan('cancelled');

        SystemActivity::log(
            'DEACTIVATE_TENANT_PLAN',
            "Menonaktifkan langganan paket untuk Desa '{$tenant->name}'",
            tenantId: $tenant->id,
            subjectType: Tenant::class,
            subjectId: $tenant->id
        );

        return response()->json([
            'success' => true,
            'message' => "Langganan paket Desa {$tenant->name} berhasil dinonaktifkan.",
            'data' => $subscription,
        ]);
    }

    /**
     * Tambah atau hubungkan user ke tenant.
     */
    public function storeUser(Request $request, int $tenantId): JsonResponse
    {
        $tenant = Tenant::findOrFail($tenantId);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role' => 'nullable|in:village_admin,staff,operator',
            'password' => 'nullable|string|min:6',
        ]);

        $user = User::firstOrNew(['email' => $validated['email']]);
        $user->name = $validated['name'];
        $user->tenant_id = $tenant->id;
        $user->role = $validated['role'] ?? 'village_admin';
        if (!empty($validated['password']) || !$user->exists) {
            $user->password = Hash::make($validated['password'] ?? 'desa123456');
        }
        $user->save();
        if (!$user->id_user) {
            $user->update(['id_user' => $user->id]);
        }
        if (!$tenant->id_user) {
            $tenant->update(['id_user' => $user->id]);
        }

        SystemActivity::log(
            'ASSIGN_TENANT_USER',
            "Menambahkan pengguna '{$user->name}' ({$user->email}) ke Desa '{$tenant->name}'",
            tenantId: $tenant->id,
            subjectType: User::class,
            subjectId: $user->id
        );

        return response()->json([
            'success' => true,
            'message' => "Pengguna {$user->name} berhasil dihubungkan ke Desa {$tenant->name}.",
            'data' => $user,
        ], 201);
    }

    /**
     * Lepaskan user dari tenant.
     */
    public function removeUser(int $tenantId, int $userId): JsonResponse
    {
        $tenant = Tenant::findOrFail($tenantId);
        $user = User::where('tenant_id', $tenant->id)->findOrFail($userId);

        $user->update(['tenant_id' => null]);

        SystemActivity::log(
            'REMOVE_TENANT_USER',
            "Melepaskan pengguna '{$user->name}' dari Desa '{$tenant->name}'",
            tenantId: $tenant->id,
            subjectType: User::class,
            subjectId: $user->id
        );

        return response()->json([
            'success' => true,
            'message' => "Pengguna {$user->name} berhasil dilepas dari Desa {$tenant->name}.",
        ]);
    }
}
