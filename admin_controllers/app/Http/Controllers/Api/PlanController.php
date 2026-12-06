<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Control\Feature;
use App\Models\Control\Plan;
use App\Models\Control\PlanPrice;
use App\Models\Control\Subscription;
use App\Models\Control\TenantFeature;
use App\Models\Control\TenantFeatureEntitlement;
use App\Models\Control\TenantModule;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    /**
     * 1. Public / Tenant Catalog: Menampilkan semua paket aktif.
     */
    public function index(): JsonResponse
    {
        $plans = Plan::where('is_active', true)
            ->with([
                'prices' => fn($q) => $q->where('is_active', true),
                'modules:id,code,name,description,icon,is_core',
                'features:id,code,name,type,description',
            ])
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar paket langganan aktif.',
            'data' => $plans,
        ]);
    }

    /**
     * 2. Public / Tenant Catalog: Menampilkan detail satu paket.
     */
    public function show(string $identifier): JsonResponse
    {
        $plan = Plan::where('id', is_numeric($identifier) ? (int)$identifier : 0)
            ->orWhere('code', $identifier)
            ->with([
                'prices' => fn($q) => $q->where('is_active', true),
                'modules:id,code,name,description,icon,is_core',
                'features:id,code,name,type,description',
            ])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $plan,
        ]);
    }

    /**
     * 3. Tenant Context: Melihat paket aktif dan detail langganan desa saat ini.
     */
    public function currentPlan(TenantContext $tenantContext): JsonResponse
    {
        $tenant = $tenantContext->getTenant();
        if (!$tenant) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant tidak ditemukan.',
            ], 404);
        }

        $subscription = Subscription::where('tenant_id', $tenant->id)
            ->whereIn('status', ['active', 'trial'])
            ->with([
                'plan.prices',
                'plan.modules',
                'plan.features',
            ])
            ->latest('starts_at')
            ->first();

        $activeModules = TenantModule::where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->with('module')
            ->get();

        $entitlements = TenantFeatureEntitlement::where('tenant_id', $tenant->id)
            ->with('feature')
            ->get();

        return response()->json([
            'success' => true,
            'tenant' => [
                'id' => $tenant->id,
                'code' => $tenant->code,
                'name' => $tenant->name,
                'status' => $tenant->status,
            ],
            'subscription' => $subscription,
            'active_modules' => $activeModules,
            'entitlements' => $entitlements,
        ]);
    }

    /**
     * 4. Tenant Context: Berlangganan atau Upgrade Paket untuk desa.
     */
    public function subscribe(Request $request, TenantContext $tenantContext): JsonResponse
    {
        $tenant = $tenantContext->getTenant();
        if (!$tenant) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'plan_id' => 'required_without:plan_code|exists:control.plans,id',
            'plan_code' => 'required_without:plan_id|string|exists:control.plans,code',
            'billing_cycle' => 'nullable|in:monthly,yearly,lifetime',
            'duration_months' => 'nullable|integer|min:1|max:36',
        ]);

        $plan = isset($validated['plan_id'])
            ? Plan::with(['modules', 'features'])->findOrFail($validated['plan_id'])
            : Plan::with(['modules', 'features'])->where('code', $validated['plan_code'])->firstOrFail();

        $cycle = $validated['billing_cycle'] ?? 'monthly';
        $durationMonths = $validated['duration_months'] ?? ($cycle === 'yearly' ? 12 : 1);

        $startsAt = now();
        $endsAt = now()->addMonths($durationMonths);

        // Update or create active subscription
        $subscription = Subscription::updateOrCreate(
            ['tenant_id' => $tenant->id, 'status' => 'active'],
            [
                'plan_id' => $plan->id,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
            ]
        );

        // Sinkronisasi modul paket ke tenant_modules
        foreach ($plan->modules as $module) {
            TenantModule::updateOrCreate(
                ['tenant_id' => $tenant->id, 'module_id' => $module->id],
                [
                    'status' => 'active',
                    'activated_at' => $startsAt,
                    'expires_at' => $endsAt,
                ]
            );
        }

        // Sinkronisasi fitur dan alokasi kuota ke tenant_features & entitlements
        foreach ($plan->features as $feature) {
            TenantFeature::updateOrCreate(
                ['tenant_id' => $tenant->id, 'feature_id' => $feature->id],
                ['is_enabled' => $feature->pivot->is_enabled]
            );

            if ($feature->type === 'quota') {
                TenantFeatureEntitlement::updateOrCreate(
                    ['tenant_id' => $tenant->id, 'feature_id' => $feature->id],
                    [
                        'limit_type' => 'quota',
                        'quota_limit' => $feature->pivot->limit_value,
                        'reset_period' => 'never',
                    ]
                );
            } else {
                TenantFeatureEntitlement::updateOrCreate(
                    ['tenant_id' => $tenant->id, 'feature_id' => $feature->id],
                    [
                        'limit_type' => 'boolean',
                    ]
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Desa '{$tenant->name}' berhasil berlangganan {$plan->name}.",
            'data' => [
                'subscription' => $subscription->load('plan'),
                'modules_activated_count' => $plan->modules->count(),
                'features_allocated_count' => $plan->features->count(),
            ],
        ]);
    }

    /**
     * 5. Platform Admin: List semua paket untuk admin platform.
     */
    public function adminIndex(): JsonResponse
    {
        $plans = Plan::with(['prices', 'modules', 'features'])
            ->withCount(['subscriptions'])
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $plans,
        ]);
    }

    /**
     * 6. Platform Admin: Buat paket baru beserta harga, modul, dan fitur.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:control.plans,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'sort_order' => 'integer',
            'prices' => 'nullable|array',
            'prices.*.billing_cycle' => 'required|in:monthly,yearly,lifetime',
            'prices.*.price' => 'required|numeric|min:0',
            'prices.*.currency' => 'nullable|string|size:3',
            'modules' => 'nullable|array',
            'modules.*.id' => 'required|exists:control.modules,id',
            'modules.*.is_included' => 'nullable|boolean',
            'features' => 'nullable|array',
            'features.*.id' => 'required|exists:control.features,id',
            'features.*.is_enabled' => 'nullable|boolean',
            'features.*.limit_value' => 'nullable|integer',
        ]);

        $plan = Plan::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
            'is_popular' => $validated['is_popular'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        // Simpan harga
        if (!empty($validated['prices'])) {
            foreach ($validated['prices'] as $priceData) {
                $plan->prices()->create([
                    'billing_cycle' => $priceData['billing_cycle'],
                    'price' => $priceData['price'],
                    'currency' => $priceData['currency'] ?? 'IDR',
                    'is_active' => true,
                ]);
            }
        }

        // Hubungkan modul
        if (!empty($validated['modules'])) {
            $syncModules = [];
            foreach ($validated['modules'] as $mod) {
                $syncModules[$mod['id']] = ['is_included' => $mod['is_included'] ?? true];
            }
            $plan->modules()->sync($syncModules);
        }

        // Hubungkan fitur & batasan kuota
        if (!empty($validated['features'])) {
            $syncFeatures = [];
            foreach ($validated['features'] as $feat) {
                $syncFeatures[$feat['id']] = [
                    'is_enabled' => $feat['is_enabled'] ?? true,
                    'limit_value' => $feat['limit_value'] ?? null,
                ];
            }
            $plan->features()->sync($syncFeatures);
        }

        return response()->json([
            'success' => true,
            'message' => 'Paket langganan baru berhasil dibuat.',
            'data' => $plan->load(['prices', 'modules', 'features']),
        ], 201);
    }

    /**
     * 7. Platform Admin: Update paket yang sudah ada.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $plan = Plan::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $plan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data paket berhasil diperbarui.',
            'data' => $plan->fresh(['prices', 'modules', 'features']),
        ]);
    }

    /**
     * 8. Platform Admin: Hapus / nonaktifkan paket.
     */
    public function destroy(int $id): JsonResponse
    {
        $plan = Plan::findOrFail($id);

        // Jika paket sudah memiliki pelanggan, kita cukup nonaktifkan saja untuk integritas data
        if ($plan->subscriptions()->exists()) {
            $plan->update(['is_active' => false]);
            return response()->json([
                'success' => true,
                'message' => 'Paket memiliki riwayat langganan dan dinonaktifkan (archived).',
            ]);
        }

        $plan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil dihapus.',
        ]);
    }
}
