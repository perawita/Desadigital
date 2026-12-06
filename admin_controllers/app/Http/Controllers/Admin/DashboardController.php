<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\Module;
use App\Models\Control\PlanPrice;
use App\Models\Control\Subscription;
use App\Models\Control\Tenant;
use App\Models\Control\TenantRegistration;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Ringkasan metrik platform untuk DashboardOverview.tsx
     */
    public function stats(): JsonResponse
    {
        $totalTenants = Tenant::count();
        $activeTenants = Tenant::where('status', 'active')->count();
        $trialTenants = Tenant::where('status', 'trial')->count();
        $suspendedTenants = Tenant::where('status', 'suspended')->count();

        $pendingRegistrations = TenantRegistration::where('status', 'pending')->count();
        $totalModules = Module::count();
        $publishedModules = Module::where('status', 'published')->count();

        // Estimasi MRR (Monthly Recurring Revenue) dari langganan aktif
        $activeSubscriptions = Subscription::where('status', 'active')
            ->with(['plan.prices' => fn($q) => $q->where('billing_cycle', 'monthly')])
            ->get();

        $estimatedMrr = $activeSubscriptions->sum(function ($sub) {
            $monthlyPrice = $sub->plan?->prices->firstWhere('billing_cycle', 'monthly')?->price;
            return $monthlyPrice ? (float)$monthlyPrice : 0;
        });

        return response()->json([
            'success' => true,
            'data' => [
                'tenants' => [
                    'total' => $totalTenants,
                    'active' => $activeTenants,
                    'trial' => $trialTenants,
                    'suspended' => $suspendedTenants,
                ],
                'registrations' => [
                    'pending' => $pendingRegistrations,
                ],
                'modules' => [
                    'total' => $totalModules,
                    'published' => $publishedModules,
                ],
                'financials' => [
                    'estimated_mrr' => $estimatedMrr,
                    'currency' => 'IDR',
                ],
                'recent_tenants' => Tenant::latest()->take(5)->get(['id', 'code', 'name', 'status', 'created_at']),
                'pending_requests' => TenantRegistration::where('status', 'pending')->latest()->take(5)->get(),
            ],
        ]);
    }
}
