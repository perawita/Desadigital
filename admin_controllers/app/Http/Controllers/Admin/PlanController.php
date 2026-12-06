<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\Feature;
use App\Models\Control\Module;
use App\Models\Control\Plan;
use App\Models\Control\PlanPrice;
use App\Models\Control\SystemActivity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PlanController extends Controller
{
    public function index(): JsonResponse
    {
        $plans = Plan::with(['prices', 'modules', 'features'])
            ->withCount('subscriptions')
            ->orderBy('order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $plans,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|regex:/^[a-z0-9_]+$/|unique:control.plans,code',
            'name' => 'required|string|max:255',
            'tier_tag' => 'nullable|string',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'is_custom_price' => 'boolean',
            'custom_cta_text' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'order' => 'nullable|integer',
            'prices' => 'nullable|array',
            'pricing' => 'nullable|array',
            'modules' => 'nullable|array',
            'features' => 'nullable|array',
        ]);

        $orderVal = $validated['order'] ?? $validated['sort_order'] ?? 1;

        $plan = Plan::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'tier_tag' => $validated['tier_tag'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
            'is_popular' => $validated['is_popular'] ?? false,
            'is_custom_price' => $validated['is_custom_price'] ?? false,
            'custom_cta_text' => $validated['custom_cta_text'] ?? null,
            'sort_order' => $orderVal,
            'order' => $orderVal,
        ]);

        $this->syncPrices($plan, $request);
        $this->syncModules($plan, $request);
        $this->syncFeatures($plan, $request);

        Cache::forget('public_plans');

        SystemActivity::log('CREATE_PLAN', "Membuat paket baru: {$plan->name}", subjectType: Plan::class, subjectId: $plan->id);

        return response()->json([
            'success' => true,
            'message' => 'Paket langganan berhasil dibuat.',
            'data' => $plan->load(['prices', 'modules', 'features']),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $plan = Plan::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'tier_tag' => 'nullable|string',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'is_custom_price' => 'boolean',
            'custom_cta_text' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'order' => 'nullable|integer',
            'prices' => 'nullable|array',
            'pricing' => 'nullable|array',
            'modules' => 'nullable|array',
            'features' => 'nullable|array',
        ]);

        $updateData = collect($validated)->except(['prices', 'pricing', 'modules', 'features'])->all();
        if (isset($validated['order'])) {
            $updateData['order'] = (int) $validated['order'];
            $updateData['sort_order'] = (int) $validated['order'];
        } elseif (isset($validated['sort_order'])) {
            $updateData['sort_order'] = (int) $validated['sort_order'];
            $updateData['order'] = (int) $validated['sort_order'];
        }

        $plan->update($updateData);

        if ($request->has('prices') || $request->has('pricing')) {
            $this->syncPrices($plan, $request);
        }

        if ($request->has('modules')) {
            $this->syncModules($plan, $request);
        }

        if ($request->has('features')) {
            $this->syncFeatures($plan, $request);
        }

        Cache::forget('public_plans');

        SystemActivity::log('UPDATE_PLAN', "Memperbarui paket: {$plan->name}", subjectType: Plan::class, subjectId: $plan->id);

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil diperbarui.',
            'data' => $plan->fresh(['prices', 'modules', 'features']),
        ]);
    }

    public function reorder(Request $request, int $id): JsonResponse
    {
        $plan = Plan::findOrFail($id);

        if ($request->has('order')) {
            $newOrder = (int) $request->input('order');
            $plan->update(['order' => $newOrder, 'sort_order' => $newOrder]);
        } else {
            $direction = $request->input('direction', 'up'); // 'up' or 'down'
            $currentOrder = $plan->sort_order;
            $targetOrder = $direction === 'up' ? max(1, $currentOrder - 1) : $currentOrder + 1;

            $targetPlan = Plan::where('sort_order', $targetOrder)->first();
            if ($targetPlan) {
                $targetPlan->update(['sort_order' => $currentOrder, 'order' => $currentOrder]);
            }
            $plan->update(['sort_order' => $targetOrder, 'order' => $targetOrder]);
        }

        Cache::forget('public_plans');

        return response()->json([
            'success' => true,
            'message' => 'Urutan paket berhasil diperbarui.',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $plan = Plan::findOrFail($id);

        if ($plan->subscriptions()->exists()) {
            $plan->update(['is_active' => false]);
            Cache::forget('public_plans');
            return response()->json([
                'success' => true,
                'message' => 'Paket memiliki pelanggan aktif dan dinonaktifkan (archived).',
            ]);
        }

        $plan->delete();
        Cache::forget('public_plans');

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil dihapus.',
        ]);
    }

    private function syncPrices(Plan $plan, Request $request): void
    {
        $items = [];

        // Mendukung format harga: prices (array) atau pricing (object/dict ber-key durasi bulan)
        if ($request->has('prices') && is_array($request->input('prices'))) {
            $items = $request->input('prices');
        } elseif ($request->has('pricing') && is_array($request->input('pricing'))) {
            foreach ($request->input('pricing') as $duration => $data) {
                $data['duration_months'] = (int) $duration;
                $items[] = $data;
            }
        }

        foreach ($items as $p) {
            $duration = (int) ($p['duration_months'] ?? match ($p['billing_cycle'] ?? '') {
                'yearly' => 12,
                default => 1,
            });

            $origPrice = (float) ($p['original_price'] ?? $p['price'] ?? 0);
            $discPrice = (float) ($p['discount_price'] ?? $p['price'] ?? $origPrice);

            // Rumus Diskon: round(((original_price - discount_price) / original_price) * 100)
            if (isset($p['discount_percent'])) {
                $discPct = (int) $p['discount_percent'];
            } elseif ($origPrice > $discPrice && $origPrice > 0) {
                $discPct = (int) round((($origPrice - $discPrice) / $origPrice) * 100);
            } else {
                $discPct = 0;
            }

            $billingCycle = $p['billing_cycle'] ?? match ($duration) {
                12 => 'yearly',
                default => 'monthly',
            };

            $plan->prices()->updateOrCreate(
                ['duration_months' => $duration],
                [
                    'billing_cycle' => $billingCycle,
                    'price' => $discPrice > 0 ? $discPrice : $origPrice,
                    'original_price' => $origPrice,
                    'discount_price' => $discPrice,
                    'discount_percent' => $discPct,
                    'currency' => 'IDR',
                    'is_active' => true,
                ]
            );
        }
    }

    private function syncModules(Plan $plan, Request $request): void
    {
        $modulesInput = $request->input('modules', []);
        $syncMods = [];

        foreach ($modulesInput as $m) {
            $isIncluded = true;
            $moduleId = null;
            $moduleCode = null;

            if (is_numeric($m)) {
                $mod = Module::find((int) $m);
                $moduleId = $mod?->id;
                $moduleCode = $mod?->code;
            } elseif (is_string($m)) {
                $mod = Module::where('code', $m)->first();
                $moduleId = $mod?->id;
                $moduleCode = $m;
            } elseif (is_array($m)) {
                $isIncluded = $m['is_included'] ?? true;
                if (!empty($m['id'])) {
                    $mod = Module::find($m['id']);
                    $moduleId = $mod?->id;
                    $moduleCode = $mod?->code;
                } elseif (!empty($m['code']) || !empty($m['module_code'])) {
                    $code = $m['code'] ?? $m['module_code'];
                    $mod = Module::where('code', $code)->first();
                    $moduleId = $mod?->id;
                    $moduleCode = $code;
                }
            }

            if ($moduleId) {
                $syncMods[$moduleId] = [
                    'is_included' => $isIncluded,
                    'module_code' => $moduleCode,
                ];
            }
        }

        $plan->modules()->sync($syncMods);
    }

    private function syncFeatures(Plan $plan, Request $request): void
    {
        $featuresInput = $request->input('features', []);
        $syncFeats = [];

        foreach ($featuresInput as $f) {
            $featId = null;
            $isEnabled = true;
            $limitValue = null;
            $featCode = null;
            $quotaUnit = null;

            if (is_numeric($f)) {
                $feat = Feature::find((int) $f);
                $featId = $feat?->id;
                $featCode = $feat?->code;
            } elseif (is_string($f)) {
                $feat = Feature::where('code', $f)->first();
                $featId = $feat?->id;
                $featCode = $f;
            } elseif (is_array($f)) {
                $isEnabled = $f['is_enabled'] ?? true;
                $limitValue = $f['limit_value'] ?? $f['value'] ?? null;
                $quotaUnit = $f['quota_unit'] ?? $f['unit'] ?? null;

                if (!empty($f['id'])) {
                    $feat = Feature::find($f['id']);
                    $featId = $feat?->id;
                    $featCode = $feat?->code;
                } elseif (!empty($f['code']) || !empty($f['feature_code'])) {
                    $code = $f['code'] ?? $f['feature_code'];
                    $feat = Feature::where('code', $code)->first();
                    $featId = $feat?->id;
                    $featCode = $code;
                }
            }

            if ($featId) {
                $syncFeats[$featId] = [
                    'is_enabled' => $isEnabled,
                    'limit_value' => $limitValue,
                    'feature_code' => $featCode,
                    'quota_unit' => $quotaUnit,
                ];
            }
        }

        $plan->features()->sync($syncFeats);
    }
}
