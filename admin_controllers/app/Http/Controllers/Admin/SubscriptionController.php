<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\Plan;
use App\Models\Control\Subscription;
use App\Models\Control\SystemActivity;
use App\Models\Control\Tenant;
use App\Models\Control\TenantFeature;
use App\Models\Control\TenantFeatureEntitlement;
use App\Models\Control\TenantModule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    /**
     * Menampilkan daftar transaksi & langganan paket tenant.
     * Tabel 'subscriptions' berfungsi sebagai Single Source of Truth status langganan.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Subscription::with(['tenant.desa', 'tenant.user', 'tenant.users', 'plan.prices', 'plan.modules'])
            ->latest('id_subscribe');

        // Pencarian berdasarkan nama desa, kode tenant, pengguna platform, nomor invoice, atau ID langganan
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('tenant', function ($tq) use ($search) {
                    $tq->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('subdomain', 'like', "%{$search}%")
                        ->orWhere('contact_person', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('nomer', 'like', "%{$search}%");
                        })
                        ->orWhereHas('users', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('nomer', 'like', "%{$search}%");
                        });
                })->orWhereHas('plan', function ($pq) use ($search) {
                    $pq->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                })->orWhere('invoice_number', 'like', "%{$search}%")
                  ->orWhere('id_subscribe', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
            });
        }

        // Filter status langganan
        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        // Filter tenant ID
        if ($request->filled('tenant_id') || $request->filled('id_tenant')) {
            $tId = $request->input('id_tenant') ?? $request->input('tenant_id');
            $query->where(function ($q) use ($tId) {
                $q->where('id_tenant', $tId)->orWhere('tenant_id', $tId);
            });
        }

        // Filter plan ID
        if ($request->filled('plan_id') || $request->filled('id_plan')) {
            $pId = $request->input('id_plan') ?? $request->input('plan_id');
            $query->where(function ($q) use ($pId) {
                $q->where('id_plan', $pId)->orWhere('plan_id', $pId);
            });
        }

        $perPage = (int) $request->input('per_page', 15);
        $subscriptions = $query->paginate($perPage);

        // Transformasi data untuk visualisasi tabel
        $subscriptions->getCollection()->transform(function (Subscription $sub) {
            $desa = $sub->tenant?->desa;
            return [
                'id' => $sub->id_subscribe ?? $sub->id,
                'id_subscribe' => $sub->id_subscribe ?? $sub->id,
                'tenant_id' => $sub->id_tenant ?? $sub->tenant_id,
                'id_tenant' => $sub->id_tenant ?? $sub->tenant_id,
                'plan_id' => $sub->id_plan ?? $sub->plan_id,
                'id_plan' => $sub->id_plan ?? $sub->plan_id,
                'durasi' => $sub->durasi,
                'duration_months' => $sub->durasi,
                'billing_cycle' => $sub->billing_cycle,
                'invoice_number' => $sub->invoice_number,
                'total_amount' => $sub->total_amount,
                'payment_status' => $sub->payment_status,
                'payment_method' => $sub->payment_method,
                'status' => $sub->status,
                'starts_at' => $sub->starts_at?->format('Y-m-d H:i'),
                'started_at' => $sub->starts_at?->format('Y-m-d H:i'),
                'ends_at' => $sub->ends_at?->format('Y-m-d H:i'),
                'expired_at' => $sub->ends_at?->format('Y-m-d H:i'),
                'trial_ends_at' => $sub->trial_ends_at?->format('Y-m-d H:i'),
                'cancelled_at' => $sub->cancelled_at?->format('Y-m-d H:i'),
                'remaining_days' => $sub->remainingDays(),
                'is_active' => $sub->isActive(),
                'tenant' => $sub->tenant ? [
                    'id' => $sub->tenant->id_tenant ?? $sub->tenant->id,
                    'id_tenant' => $sub->tenant->id_tenant ?? $sub->tenant->id,
                    'id_user' => $sub->tenant->id_user,
                    'name' => $sub->tenant->name,
                    'code' => $sub->tenant->code,
                    'subdomain' => $sub->tenant->subdomain,
                    'custom_domain' => $sub->tenant->custom_domain,
                    'status' => $sub->tenant->status,
                    'kades_name' => $sub->tenant->kades_name,
                    'contact_person' => $sub->tenant->contact_person,
                    'contact_email' => $sub->tenant->contact_email,
                    'contact_phone' => $sub->tenant->contact_phone,
                    'district' => $sub->tenant->district,
                    'regency' => $sub->tenant->regency,
                    'province' => $sub->tenant->province,
                    'users_count' => $sub->tenant->users->count(),
                    'user' => $this->formatUserRelation($sub->tenant->user),
                    'users' => $sub->tenant->users->map(fn ($u) => $this->formatUserRelation($u))->values(),
                ] : null,
                'plan' => $sub->plan ? [
                    'id' => $sub->plan->id_plan ?? $sub->plan->id,
                    'id_plan' => $sub->plan->id_plan ?? $sub->plan->id,
                    'code' => $sub->plan->code,
                    'name' => $sub->plan->name,
                    'tier_tag' => $sub->plan->tier_tag,
                    'is_popular' => (bool) $sub->plan->is_popular,
                    'prices' => $sub->plan->prices,
                    'modules' => $sub->plan->modules,
                ] : null,
                'created_at' => $sub->created_at?->format('Y-m-d H:i'),
            ];
        });

        // KPI Summary
        $total = Subscription::count();
        $active = Subscription::where('status', 'active')->count();
        $trial = Subscription::where('status', 'trial')->count();
        $expiringSoon = Subscription::whereIn('status', ['active', 'trial'])
            ->whereNotNull('ends_at')
            ->whereBetween('ends_at', [now(), now()->addDays(30)])
            ->count();
        $cancelledOrExpired = Subscription::whereIn('status', ['cancelled', 'expired'])->count();

        // Master data untuk dropdown modal
        $tenantsList = Tenant::with('desa')->orderBy('name')->get();
        $plansList = Plan::with(['prices', 'modules'])->where('is_active', true)->orderBy('order')->get();

        return response()->json([
            'success' => true,
            'data' => $subscriptions,
            'tenants' => $tenantsList,
            'plans' => $plansList,
            'summary' => [
                'total_subscriptions' => $total,
                'active_subscriptions' => $active,
                'trial_subscriptions' => $trial,
                'expiring_soon' => $expiringSoon,
                'cancelled_or_expired' => $cancelledOrExpired,
            ],
        ]);
    }

    /**
     * Membuat langganan baru (Proses Pembelian / Aktivasi Paket Tenant).
     * Subscription menjadi sumber kebenaran: otomatis melakukan sinkronisasi modul & kuota tenant.
     */
    public function store(Request $request): JsonResponse
    {
        $input = $request->all();
        $tenantId = $input['id_tenant'] ?? $input['tenant_id'] ?? null;
        $planId = $input['id_plan'] ?? $input['plan_id'] ?? null;
        $durationMonths = (int) ($input['durasi'] ?? $input['duration_months'] ?? 12);

        $request->merge([
            'tenant_id' => $tenantId,
            'plan_id' => $planId,
            'durasi' => $durationMonths,
        ]);

        $validated = $request->validate([
            'tenant_id' => 'required|exists:control.tenants,id',
            'plan_id' => 'required|exists:control.plans,id',
            'durasi' => 'nullable|integer|min:1|max:60',
            'billing_cycle' => 'nullable|string',
            'status' => 'nullable|in:active,trial,expired,cancelled,pending',
            'total_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'nullable|in:paid,unpaid,pending,refunded',
            'payment_method' => 'nullable|string|max:100',
            'invoice_number' => 'nullable|string|max:100',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'auto_sync' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);

        return DB::connection('control')->transaction(function () use ($validated, $tenantId, $planId, $durationMonths, $input) {
            $tenant = Tenant::findOrFail($tenantId);
            $plan = Plan::with(['modules', 'features', 'prices'])->findOrFail($planId);

            $startsAt = !empty($validated['starts_at']) ? Carbon::parse($validated['starts_at']) : now();
            $endsAt = !empty($validated['ends_at'])
                ? Carbon::parse($validated['ends_at'])
                : (clone $startsAt)->addMonths($durationMonths);

            $status = $validated['status'] ?? 'active';
            $cycle = $validated['billing_cycle'] ?? ($durationMonths === 12 ? 'annually' : ($durationMonths === 6 ? 'semi_annually' : 'monthly'));

            // Tentukan total nominal jika belum ada
            $totalAmount = $validated['total_amount'] ?? null;
            if ($totalAmount === null && $plan->prices->isNotEmpty()) {
                $matchedPrice = $plan->prices->firstWhere('duration_months', $durationMonths)
                    ?? $plan->prices->firstWhere('billing_cycle', $cycle)
                    ?? $plan->prices->first();
                $totalAmount = $matchedPrice ? ($matchedPrice->discount_price ?? $matchedPrice->price ?? 0) : 0;
            }

            $invoiceNumber = $validated['invoice_number'] ?? ('INV-' . strtoupper(substr($tenant->code ?? 'DESA', 0, 4)) . '-' . date('Ymd') . '-' . rand(100, 999));

            // 1. Arsipkan subscription aktif sebelumnya agar data historis tetap rapi
            $tenant->subscriptions()
                ->whereIn('status', ['active', 'trial'])
                ->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                ]);

            // 2. Buat record Subscription baru (Single Source of Truth)
            $subscription = Subscription::create([
                'id_tenant' => $tenant->id_tenant ?? $tenant->id,
                'tenant_id' => $tenant->id_tenant ?? $tenant->id,
                'id_plan' => $plan->id_plan ?? $plan->id,
                'plan_id' => $plan->id_plan ?? $plan->id,
                'durasi' => $durationMonths,
                'billing_cycle' => $cycle,
                'status' => $status,
                'starts_at' => $startsAt,
                'started_at' => $startsAt,
                'ends_at' => $endsAt,
                'expired_at' => $endsAt,
                'trial_ends_at' => $status === 'trial' ? (clone $startsAt)->addDays(14) : null,
                'cancelled_at' => null,
                'invoice_number' => $invoiceNumber,
                'total_amount' => $totalAmount ?: 0,
                'payment_status' => $validated['payment_status'] ?? 'paid',
                'payment_method' => $validated['payment_method'] ?? 'bank_transfer',
                'paid_at' => $startsAt,
                'notes' => $validated['notes'] ?? null,
            ]);

            if (!$subscription->id_subscribe) {
                $subscription->update(['id_subscribe' => $subscription->id]);
            }

            // 3. Auto-Sync Modul & Kuota jika opsi auto_sync true (default true)
            $autoSync = $validated['auto_sync'] ?? true;
            if ($autoSync) {
                $subscription->syncTenantEntitlements();
            }

            // 4. Pastikan status tenant aktif
            if ($tenant->status !== 'active' && $status === 'active') {
                $tenant->update(['status' => 'active']);
            }

            // 5. Audit Trail
            SystemActivity::log(
                'PURCHASE_SUBSCRIPTION',
                "Mengaktifkan paket langganan #SUB-{$subscription->id}: {$plan->name} ({$durationMonths} Bulan) untuk Desa {$tenant->name} - Invoice: {$invoiceNumber}",
                tenantId: $tenant->id,
                subjectType: Subscription::class,
                subjectId: $subscription->id,
                payload: [
                    'plan_id' => $plan->id,
                    'durasi' => $durationMonths,
                    'invoice_number' => $invoiceNumber,
                    'total_amount' => $totalAmount,
                    'starts_at' => $startsAt->toDateTimeString(),
                    'ends_at' => $endsAt->toDateTimeString(),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => "Langganan paket '{$plan->name}' berhasil diaktifkan untuk Desa {$tenant->name}.",
                'data' => $subscription->load(['tenant.desa', 'tenant.user', 'tenant.users', 'plan.prices', 'plan.modules']),
            ], 201);
        });
    }

    /**
     * Menampilkan detail rincian satu transaksi langganan.
     */
    public function show(int $id): JsonResponse
    {
        $subscription = Subscription::with([
            'tenant.desa',
            'tenant.user',
            'tenant.users',
            'tenant.tenantModules.module',
            'tenant.entitlements.feature',
            'plan.prices',
            'plan.modules',
            'plan.features',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $subscription,
        ]);
    }

    /**
     * Memperbarui langganan: Upgrade paket, perpanjang masa aktif, atau ubah status.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $subscription = Subscription::with(['tenant', 'plan'])->findOrFail($id);
        $input = $request->all();

        $planId = $input['id_plan'] ?? $input['plan_id'] ?? null;
        $durasi = $input['durasi'] ?? $input['duration_months'] ?? null;

        $validated = $request->validate([
            'plan_id' => 'sometimes|exists:control.plans,id',
            'id_plan' => 'sometimes|exists:control.plans,id',
            'status' => 'sometimes|in:active,trial,past_due,cancelled,expired,pending',
            'durasi' => 'nullable|integer|min:1|max:60',
            'duration_months' => 'nullable|integer|min:1|max:60',
            'total_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'nullable|in:paid,unpaid,pending,refunded',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
        ]);

        return DB::connection('control')->transaction(function () use ($subscription, $validated, $planId, $durasi) {
            $updateData = [];

            // Jika mengganti plan (Upgrade / Switch Paket)
            $effectivePlanId = $planId ?? $validated['plan_id'] ?? null;
            if ($effectivePlanId && (int) $effectivePlanId !== (int) $subscription->plan_id) {
                $newPlan = Plan::with(['modules', 'features'])->findOrFail($effectivePlanId);
                $updateData['plan_id'] = $newPlan->id;
                $updateData['id_plan'] = $newPlan->id;
            }

            // Perubahan status
            if (isset($validated['status'])) {
                $updateData['status'] = $validated['status'];
                if ($validated['status'] === 'cancelled') {
                    $updateData['cancelled_at'] = now();
                    $subscription->tenant?->tenantModules()->update(['status' => 'inactive']);
                }
            }

            // Perpanjangan durasi
            $effectiveDurasi = $durasi ?? $validated['durasi'] ?? $validated['duration_months'] ?? null;
            if ($effectiveDurasi) {
                $updateData['durasi'] = (int) $effectiveDurasi;
                $base = $subscription->ends_at && $subscription->ends_at->isFuture()
                    ? $subscription->ends_at
                    : now();
                $newEndsAt = (clone $base)->addMonths((int) $effectiveDurasi);
                $updateData['ends_at'] = $newEndsAt;
                $updateData['expired_at'] = $newEndsAt;
            } elseif (isset($validated['ends_at'])) {
                $parsedEnd = Carbon::parse($validated['ends_at']);
                $updateData['ends_at'] = $parsedEnd;
                $updateData['expired_at'] = $parsedEnd;
            }

            if (isset($validated['starts_at'])) {
                $parsedStart = Carbon::parse($validated['starts_at']);
                $updateData['starts_at'] = $parsedStart;
                $updateData['started_at'] = $parsedStart;
            }

            if (isset($validated['total_amount'])) {
                $updateData['total_amount'] = (int) $validated['total_amount'];
            }
            if (isset($validated['payment_status'])) {
                $updateData['payment_status'] = $validated['payment_status'];
            }

            $subscription->update($updateData);

            // Re-sync Single Source of Truth
            $subscription->syncTenantEntitlements();

            SystemActivity::log(
                'UPDATE_SUBSCRIPTION',
                "Memperbarui langganan #SUB-{$subscription->id} untuk Desa {$subscription->tenant->name}",
                tenantId: $subscription->tenant_id,
                subjectType: Subscription::class,
                subjectId: $subscription->id,
                payload: $updateData
            );

            return response()->json([
                'success' => true,
                'message' => "Langganan #SUB-{$subscription->id} berhasil diperbarui.",
                'data' => $subscription->fresh(['tenant.desa', 'tenant.user', 'tenant.users', 'plan.prices', 'plan.modules']),
            ]);
        });
    }

    /**
     * Membatalkan / menonaktifkan langganan.
     */
    public function destroy(int $id): JsonResponse
    {
        $subscription = Subscription::with('tenant')->findOrFail($id);

        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // Nonaktifkan modul non-core tenant
        $subscription->tenant?->tenantModules()->update(['status' => 'inactive']);

        SystemActivity::log(
            'CANCEL_SUBSCRIPTION',
            "Membatalkan langganan #SUB-{$subscription->id} untuk Desa {$subscription->tenant->name}",
            tenantId: $subscription->tenant_id,
            subjectType: Subscription::class,
            subjectId: $subscription->id
        );

        return response()->json([
            'success' => true,
            'message' => "Langganan #SUB-{$subscription->id} berhasil dibatalkan.",
            'data' => $subscription->load(['tenant.desa', 'tenant.user', 'tenant.users', 'plan.prices', 'plan.modules']),
        ]);
    }

    /**
     * Format data relasi Pengguna Platform secara seragam.
     */
    private function formatUserRelation(?\App\Models\User $user): ?array
    {
        if (!$user) {
            return null;
        }

        return [
            'id' => $user->id,
            'id_user' => $user->id_user ?? $user->id,
            'name' => $user->name,
            'nama_depan' => $user->nama_depan,
            'nama_belakang' => $user->nama_belakang,
            'email' => $user->email,
            'nomer' => $user->nomer,
            'role' => $user->role,
            'status' => $user->status,
            'online' => (bool) $user->online,
            'tenant_id' => $user->tenant_id,
        ];
    }
}
