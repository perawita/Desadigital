<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\Feature;
use App\Models\Control\Module;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\Control\TenantFeature;
use App\Models\Control\TenantFeatureEntitlement;
use App\Models\Control\TenantModule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TenantEntitlementController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tenants = Tenant::with([
            'currentSubscription.plan',
            'tenantModules.module',
            'entitlements.feature',
        ])
        ->when($request->filled('search'), function ($q) use ($request) {
            $s = $request->input('search');
            $q->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%");
        })
        ->paginate($request->input('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $tenants,
        ]);
    }

    public function show(int $tenantId): JsonResponse
    {
        $tenant = Tenant::with([
            'currentSubscription.plan',
            'tenantModules.module',
            'entitlements.feature',
            'tenantFeatures.feature',
        ])->findOrFail($tenantId);

        $allModules = Module::where('status', 'published')->get(['id', 'code', 'name', 'is_core']);
        $allFeatures = Feature::all(['id', 'code', 'name', 'type']);

        return response()->json([
            'success' => true,
            'data' => [
                'tenant' => $tenant,
                'available_modules' => $allModules,
                'available_features' => $allFeatures,
            ],
        ]);
    }

    public function saveOverride(Request $request, int $tenantId): JsonResponse
    {
        $tenant = Tenant::findOrFail($tenantId);

        $validated = $request->validate([
            'feature_id' => 'required|exists:control.features,id',
            'quota_limit' => 'nullable|integer|min:0',
            'is_enabled' => 'nullable|boolean',
        ]);

        $feature = Feature::findOrFail($validated['feature_id']);

        // Update / create entitlement
        if ($feature->type === 'quota') {
            $entitlement = TenantFeatureEntitlement::updateOrCreate(
                ['tenant_id' => $tenant->id, 'feature_id' => $feature->id],
                [
                    'limit_type' => 'quota',
                    'quota_limit' => $validated['quota_limit'] ?? null,
                ]
            );
        } else {
            $entitlement = TenantFeatureEntitlement::updateOrCreate(
                ['tenant_id' => $tenant->id, 'feature_id' => $feature->id],
                ['limit_type' => 'boolean']
            );
        }

        if (isset($validated['is_enabled'])) {
            TenantFeature::updateOrCreate(
                ['tenant_id' => $tenant->id, 'feature_id' => $feature->id],
                ['is_enabled' => $validated['is_enabled']]
            );
        }

        SystemActivity::log(
            'OVERRIDE_TENANT_ENTITLEMENT',
            "Mengubah kuota/hak fitur '{$feature->name}' untuk Desa {$tenant->name}. Limit baru: " . ($validated['quota_limit'] ?? 'Unlimited'),
            tenantId: $tenant->id,
            subjectType: Feature::class,
            subjectId: $feature->id,
            payload: $validated
        );

        return response()->json([
            'success' => true,
            'message' => "Hak akses fitur '{$feature->name}' untuk Desa {$tenant->name} berhasil diperbarui.",
            'data' => $entitlement->load('feature'),
        ]);
    }

    public function toggleModule(Request $request, int $tenantId): JsonResponse
    {
        $tenant = Tenant::findOrFail($tenantId);

        $validated = $request->validate([
            'module_id' => 'required|exists:control.modules,id',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $module = Module::findOrFail($validated['module_id']);

        $tenantModule = TenantModule::updateOrCreate(
            ['tenant_id' => $tenant->id, 'module_id' => $module->id],
            [
                'status' => $validated['status'],
                'activated_at' => $validated['status'] === 'active' ? now() : null,
            ]
        );

        SystemActivity::log(
            'TOGGLE_TENANT_MODULE',
            "Mengubah status modul '{$module->name}' untuk Desa {$tenant->name} menjadi {$validated['status']}",
            tenantId: $tenant->id,
            subjectType: Module::class,
            subjectId: $module->id
        );

        return response()->json([
            'success' => true,
            'message' => "Status modul '{$module->name}' untuk Desa {$tenant->name} berhasil diubah menjadi {$validated['status']}.",
            'data' => $tenantModule->load('module'),
        ]);
    }
}
