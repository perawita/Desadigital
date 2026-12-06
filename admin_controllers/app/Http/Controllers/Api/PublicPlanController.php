<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Control\Plan;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class PublicPlanController extends Controller
{
    /**
     * Endpoint publik untuk Laptop A (React Vite Frontend)
     * Mengambil daftar paket aktif yang diurutkan berdasarkan 'order'.
     */
    public function index(): JsonResponse
    {
        $data = Cache::remember('public_plans', 3600, function () {
            // 1. Hanya ambil paket yang AKTIF (is_active = true) dan urutkan sesuai 'order'
            $plans = Plan::with(['prices', 'modules', 'features'])
                ->where('is_active', true)
                ->orderBy('order', 'asc')
                ->get();

            // 2. Format struktur data JSON agar langsung kompatibel dengan Frontend Laptop A
            return $plans->map(function ($plan) {
                $p12 = $plan->prices->firstWhere('duration_months', 12) 
                    ?? $plan->prices->firstWhere('billing_cycle', 'yearly');
                $p6  = $plan->prices->firstWhere('duration_months', 6);
                $p3  = $plan->prices->firstWhere('duration_months', 3);

                $formatPriceItem = function ($p) {
                    if (!$p) return null;

                    $orig = (float) ($p->original_price > 0 ? $p->original_price : $p->price);
                    $disc = (float) ($p->discount_price > 0 ? $p->discount_price : $p->price);
                    $pct = (int) $p->discount_percent;

                    if ($pct === 0 && $orig > $disc && $orig > 0) {
                        $pct = (int) round((($orig - $disc) / $orig) * 100);
                    }

                    return [
                        'originalPrice' => $orig,
                        'discountPrice' => $disc,
                        'discountPercent' => $pct,
                    ];
                };

                return [
                    'id' => $plan->code,
                    'code' => $plan->code,
                    'name' => $plan->name,
                    'tierTag' => $plan->tier_tag,
                    'description' => $plan->description,
                    'order' => (int) $plan->order,
                    'isPopular' => (bool) $plan->is_popular,
                    'isCustomPrice' => (bool) $plan->is_custom_price,
                    'customCtaText' => $plan->custom_cta_text ?? ($plan->is_custom_price ? 'Konsultasi Sekarang' : 'Pilih ' . $plan->name),
                    'pricing' => [
                        '12' => $formatPriceItem($p12),
                        '6' => $formatPriceItem($p6),
                        '3' => $formatPriceItem($p3),
                    ],
                    'prices' => $plan->prices,
                    'modules' => $plan->modules,
                    'includedModules' => $plan->modules->map(fn($m) => $m->module_code ?? $m->code)->values()->toArray(),
                    'features' => $plan->features->map(function ($f) {
                        return [
                            'featureCode' => $f->feature_code,
                            'featureName' => $f->feature_name,
                            'code' => $f->feature_code,
                            'name' => $f->feature_name,
                            'type' => $f->type,
                            'value' => $f->value,
                            'quotaUnit' => $f->quota_unit,
                        ];
                    })->toArray(),
                ];
            })->values()->toArray();
        });

        return response()->json([
            'status' => 'success',
            'success' => true,
            'data' => $data,
        ]);
    }
}
