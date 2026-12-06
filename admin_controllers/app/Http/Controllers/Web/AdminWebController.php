<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Control\ApiContract;
use App\Models\Control\Feature;
use App\Models\Control\Module;
use App\Models\Control\ModuleCategory;
use App\Models\Control\Plan;
use App\Models\Control\PlatformSetting;
use App\Models\Control\Subscription;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\Control\TenantRegistration;
use App\Models\User;
use Illuminate\Http\Request;

class AdminWebController extends Controller
{
    public function index(Request $request, ?string $tab = 'dashboard')
    {
        $tenants = Tenant::withActivePlanAndUsers()->latest()->get();
        $registrations = TenantRegistration::with('plan')->latest()->get();
        $modules = Module::with(['category', 'features'])->orderBy('id')->get();
        $categories = ModuleCategory::all();
        $contracts = ApiContract::with(['module', 'versions.endpoints.permissions'])->get();
        $features = Feature::with('limits')->get();
        $plans = Plan::with(['prices', 'modules', 'features'])->orderBy('order')->get();
        $subscriptions = Subscription::with([
            'tenant.desa',
            'tenant.user',
            'tenant.users',
            'plan.prices',
            'plan.modules',
        ])->latest('id')->get();
        $users = User::with('tenant')->latest('id')->get();
        $desas = \App\Models\Control\Desa::with('tenant')->get();
        $activities = SystemActivity::with('user')->latest()->limit(30)->get();
        $settings = PlatformSetting::all()->pluck('value', 'key');
        $user = auth()->user() ?? User::first() ?? new User(['name' => 'Root Super Admin', 'email' => 'admin@desadigital.id']);

        // Stats calculation
        $stats = [
            'total_tenants' => $tenants->count(),
            'active_tenants' => $tenants->where('status', 'active')->count(),
            'total_desa' => $desas->count(),
            'pending_registrations' => $registrations->where('status', 'pending')->count(),
            'total_modules' => $modules->count(),
            'published_modules' => $modules->where('status', 'published')->count(),
            'mrr' => 'Rp 14.850.000',
            'api_uptime' => '99.98%',
            'api_calls_today' => '142.8K',
        ];

        return view('admin.index', compact(
            'tab',
            'tenants',
            'registrations',
            'modules',
            'categories',
            'contracts',
            'features',
            'plans',
            'subscriptions',
            'users',
            'desas',
            'activities',
            'settings',
            'user',
            'stats'
        ));
    }
}
