<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\PlatformSettingController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\SystemActivityController;
use App\Http\Controllers\Admin\TenantEntitlementController;
use App\Http\Controllers\Admin\TenantMonitorController;
use App\Http\Controllers\Admin\TenantPlanController;
use App\Http\Controllers\Admin\TenantRegistrationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VillageTenantController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\PublicPlanController;
use App\Http\Controllers\Api\PublicRegistrationController;
use App\Http\Controllers\Api\ResidentController;
use App\Http\Controllers\Api\UserRegistrationController;
use App\Http\Controllers\Api\InstansiTenantController;
use App\Http\Controllers\Api\UserPasswordController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Direct Root API Auth, User Registration & Instansi Endpoints
Route::middleware('throttle:15,1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register-user', [UserRegistrationController::class, 'register']);
    Route::post('/register', [UserRegistrationController::class, 'register']);
    Route::post('/instansi', [InstansiTenantController::class, 'store']);
    Route::post('/tambah-instansi', [InstansiTenantController::class, 'store']);
});

// Direct Root API Tambah/Perbarui Password User (Method PUT)
Route::put('/user/password', [UserPasswordController::class, 'update']);
Route::put('/users/password', [UserPasswordController::class, 'update']);
Route::put('/users/{id}/password', [UserPasswordController::class, 'update']);
Route::put('/user/{id}/password', [UserPasswordController::class, 'update']);
Route::put('/tambah-password', [UserPasswordController::class, 'update']);

/*
|--------------------------------------------------------------------------
| 1. Public & Catalog Routes (No Tenant Header Required)
|--------------------------------------------------------------------------
| Daftar paket yang tersedia untuk umum atau desa sebelum memilih paket.
*/
Route::prefix('v1')->group(function () {
    // Auth Login & Session Endpoints
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:15,1');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:15,1');
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/plans', [PublicPlanController::class, 'index']);
    Route::get('/plans/{identifier}', [PlanController::class, 'show']);
    Route::post('/register-village', [PublicRegistrationController::class, 'store'])->middleware('throttle:10,1');
    Route::get('/registrations/status', [PublicRegistrationController::class, 'checkStatus'])->middleware('throttle:20,1');
    Route::get('/tenants/check-subdomain', [PublicRegistrationController::class, 'checkSubdomain'])->middleware('throttle:30,1');
    Route::post('/register-user', [UserRegistrationController::class, 'register'])->middleware('throttle:10,1');
    Route::post('/register', [UserRegistrationController::class, 'register']);
    Route::post('/auth/register', [UserRegistrationController::class, 'register']);
    Route::post('/users/register', [UserRegistrationController::class, 'register']);
    
    // Endpoint Tambah Instansi Tenant Desa
    Route::post('/instansi', [InstansiTenantController::class, 'store']);
    Route::post('/tambah-instansi', [InstansiTenantController::class, 'store']);
    Route::post('/instansi/tambah', [InstansiTenantController::class, 'store']);
    Route::post('/tenants/instansi', [InstansiTenantController::class, 'store']);

    // Endpoint Tambah / Perbarui Password User (Method PUT)
    Route::put('/user/password', [UserPasswordController::class, 'update']);
    Route::put('/users/password', [UserPasswordController::class, 'update']);
    Route::put('/users/{id}/password', [UserPasswordController::class, 'update']);
    Route::put('/user/{id}/password', [UserPasswordController::class, 'update']);
    Route::put('/tambah-password', [UserPasswordController::class, 'update']);
    Route::get('/modules', function () {
        $modules = \App\Models\Control\Module::with(['category', 'features'])
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->get();
        return response()->json([
            'success' => true,
            'data' => $modules,
        ]);
    });
});

/*
|--------------------------------------------------------------------------
| 2. Tenant Context API Routes (Requires X-Tenant-Code or X-Tenant-ID)
|--------------------------------------------------------------------------
*/
Route::middleware(['tenant.context'])->prefix('v1')->group(function () {
    
    // Status Paket & Langganan Desa Aktif
    Route::prefix('tenant/plan')->group(function () {
        Route::get('/', [PlanController::class, 'currentPlan']);
        Route::post('/subscribe', [PlanController::class, 'subscribe']);
    });

    // Info Desa
    Route::get('/tenant/info', function (\App\Services\TenantContext $context) {
        $tenant = $context->getTenant()->load(['modules', 'features', 'entitlements', 'currentSubscription.plan']);
        return response()->json([
            'success' => true,
            'tenant' => $tenant,
        ]);
    });

    // Module: Manajemen Penduduk (resident_management)
    Route::middleware(['module.active:resident_management'])->prefix('residents')->group(function () {
        Route::get('/', [ResidentController::class, 'index'])
            ->middleware('feature.allowed:resident_view');

        Route::post('/', [ResidentController::class, 'store'])
            ->middleware(['feature.allowed:resident_create', 'feature.quota:max_residents']);

        Route::get('/{id}', [ResidentController::class, 'show'])
            ->middleware('feature.allowed:resident_view');

        Route::put('/{id}', [ResidentController::class, 'update'])
            ->middleware('feature.allowed:resident_update');

        Route::delete('/{id}', [ResidentController::class, 'destroy'])
            ->middleware('feature.allowed:resident_delete');
    });
});

/*
|--------------------------------------------------------------------------
| 3. Super Admin & Platform Management API Routes (13 Core Modules)
|--------------------------------------------------------------------------
| Wajib memiliki kredensial dari login POST /api/v1/login (middleware admin.auth)
*/
Route::middleware(['admin.auth'])->prefix('v1/admin')->group(function () {
    
    // 1. Dashboard Overview (superadmin, admin, asisten)
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // 2. Plan Management (Read: semua admin role | Write: superadmin only)
    Route::get('/plans', [AdminPlanController::class, 'index']);
    Route::middleware('admin.role:superadmin')->group(function () {
        Route::post('/plans', [AdminPlanController::class, 'store']);
        Route::put('/plans/{id}', [AdminPlanController::class, 'update']);
        Route::patch('/plans/{id}/reorder', [AdminPlanController::class, 'reorder']);
        Route::delete('/plans/{id}', [AdminPlanController::class, 'destroy']);
    });

    // 6. Village / Tenant Management (Read: semua | Create/Edit/Status: superadmin, admin | Delete: superadmin)
    Route::get('/tenants/export/csv', [VillageTenantController::class, 'exportCsv']);
    Route::get('/tenants', [VillageTenantController::class, 'index']);
    Route::get('/tenants/{id}', [VillageTenantController::class, 'show']);
    Route::middleware('admin.role:superadmin,admin')->group(function () {
        Route::post('/tenants', [VillageTenantController::class, 'store']);
        Route::put('/tenants/{id}', [VillageTenantController::class, 'update']);
        Route::patch('/tenants/{id}/status', [VillageTenantController::class, 'toggleStatus']);
    });
    Route::delete('/tenants/{id}', [VillageTenantController::class, 'destroy'])->middleware('admin.role:superadmin');

    // Aliases for backwards compatibility with /villages
    Route::get('/villages/export/csv', [VillageTenantController::class, 'exportCsv']);
    Route::get('/villages', [VillageTenantController::class, 'index']);
    Route::get('/villages/{id}', [VillageTenantController::class, 'show']);
    Route::middleware('admin.role:superadmin,admin')->group(function () {
        Route::post('/villages', [VillageTenantController::class, 'store']);
        Route::put('/villages/{id}', [VillageTenantController::class, 'update']);
        Route::patch('/villages/{id}/toggle-status', [VillageTenantController::class, 'toggleStatus']);
        Route::patch('/villages/{id}/status', [VillageTenantController::class, 'toggleStatus']);
    });
    Route::delete('/villages/{id}', [VillageTenantController::class, 'destroy'])->middleware('admin.role:superadmin');

    // 6b. User Management (Read: semua | Create/Edit: superadmin, admin | Delete: superadmin)
    Route::get('/users', [AdminUserController::class, 'index']);
    Route::get('/users/{id}', [AdminUserController::class, 'show']);
    Route::middleware('admin.role:superadmin,admin')->group(function () {
        Route::post('/users', [AdminUserController::class, 'store']);
        Route::put('/users/{id}', [AdminUserController::class, 'update']);
        Route::put('/users/{id}/password', [AdminUserController::class, 'updatePassword']);
        Route::put('/users/password', [AdminUserController::class, 'updatePassword']);
    });
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->middleware('admin.role:superadmin');

    // 6c. Subscription Management (Read: semua | Write: superadmin, admin)
    Route::get('/subscriptions', [AdminSubscriptionController::class, 'index']);
    Route::get('/subscriptions/{id}', [AdminSubscriptionController::class, 'show']);
    Route::middleware('admin.role:superadmin,admin')->group(function () {
        Route::post('/subscriptions', [AdminSubscriptionController::class, 'store']);
        Route::put('/subscriptions/{id}', [AdminSubscriptionController::class, 'update']);
        Route::delete('/subscriptions/{id}', [AdminSubscriptionController::class, 'destroy']);
    });

    // 7. Tenant Registration (Read: semua | Approve/Reject: superadmin, admin)
    Route::get('/registrations', [TenantRegistrationController::class, 'index']);
    Route::get('/registrations/{id}', [TenantRegistrationController::class, 'show']);
    Route::middleware('admin.role:superadmin,admin')->group(function () {
        Route::post('/registrations/{id}/approve', [TenantRegistrationController::class, 'approve']);
        Route::post('/registrations/{id}/reject', [TenantRegistrationController::class, 'reject']);
    });

    // 8. Tenant Entitlements (Read: semua | Write: superadmin, admin)
    Route::get('/tenant-entitlements', [TenantEntitlementController::class, 'index']);
    Route::get('/tenant-entitlements/{tenantId}', [TenantEntitlementController::class, 'show']);
    Route::middleware('admin.role:superadmin,admin')->group(function () {
        Route::put('/tenant-entitlements/{tenantId}/overrides', [TenantEntitlementController::class, 'saveOverride']);
        Route::patch('/tenant-entitlements/{tenantId}/module', [TenantEntitlementController::class, 'toggleModule']);
    });

    // 8b. Tenant Plan Activation & Subscription Management (Read: semua | Write: superadmin, admin)
    Route::get('/tenant-plans', [TenantPlanController::class, 'index']);
    Route::get('/tenant-plans/{tenantId}', [TenantPlanController::class, 'show']);
    Route::middleware('admin.role:superadmin,admin')->group(function () {
        Route::post('/tenant-plans', [TenantPlanController::class, 'store']);
        Route::put('/tenant-plans/{tenantId}', [TenantPlanController::class, 'update']);
        Route::delete('/tenant-plans/{tenantId}', [TenantPlanController::class, 'destroy']);
        Route::post('/tenant-plans/{tenantId}/users', [TenantPlanController::class, 'storeUser']);
        Route::delete('/tenant-plans/{tenantId}/users/{userId}', [TenantPlanController::class, 'removeUser']);
    });

    // 9. Platform Analytics & Monitoring
    Route::get('/analytics', [AnalyticsController::class, 'index']);

    // 11. System Activities & Audit Trail
    Route::get('/activities', [SystemActivityController::class, 'index']);
    Route::get('/activities/export/csv', [SystemActivityController::class, 'exportCsv']);

    // 11b. Unified Tenant Activation, User Activity & Security Control Monitor (Control: superadmin, admin)
    Route::get('/tenant-monitor', [TenantMonitorController::class, 'index']);
    Route::get('/failed-jobs', [TenantMonitorController::class, 'failedJobs']);
    Route::middleware('admin.role:superadmin')->group(function () {
        Route::post('/failed-jobs/{id}/retry', [TenantMonitorController::class, 'retryFailedJob']);
        Route::delete('/failed-jobs/{id}', [TenantMonitorController::class, 'deleteFailedJob']);
    });
    Route::middleware('admin.role:superadmin,admin')->group(function () {
        Route::post('/tenant-monitor/users/{userId}/toggle-status', [TenantMonitorController::class, 'toggleUserStatus']);
        Route::post('/tenant-monitor/users/{userId}/force-logout', [TenantMonitorController::class, 'forceLogoutUser']);
        Route::post('/tenant-monitor/tenants/{tenantId}/force-logout', [TenantMonitorController::class, 'forceLogoutTenant']);
        Route::post('/tenant-monitor/sessions/{sessionId}/revoke', [TenantMonitorController::class, 'revokeWebSession']);
    });

    // 12. Platform Settings (Read: semua | Write: superadmin only)
    Route::get('/settings', [PlatformSettingController::class, 'index']);
    Route::put('/settings', [PlatformSettingController::class, 'update'])->middleware('admin.role:superadmin');

    // 13. Super Admin Profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
});
