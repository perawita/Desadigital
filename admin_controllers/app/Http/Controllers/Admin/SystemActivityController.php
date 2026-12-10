<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\SystemActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SystemActivityController extends Controller
{
    private function filteredQuery(Request $request): Builder
    {
        $search = trim((string) $request->input('search', ''));
        $category = strtolower((string) $request->input('category', 'all'));

        return SystemActivity::with(['user:id,name,email', 'tenant:id,code,name'])
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->input('action')))
            ->when($request->filled('tenant_id'), fn ($q) => $q->where('tenant_id', $request->input('tenant_id')))
            ->when($category === 'security', function ($q) {
                $q->where(function ($sub) {
                    $sub->whereIn('action', [
                        'USER_LOGIN', 'LOGIN_FAILED', 'LOGIN_BLOCKED_SUSPENDED', 'LOGIN_NEW_IP',
                        'DESA_LOGIN_SUCCESS', 'DESA_LOGIN_FAILED', 'DESA_LOGIN_LOCKED', 'DESA_SSO_LOGIN', 'DESA_LOGOUT',
                        'SUSPEND_USER', 'ACTIVATE_USER', 'FORCE_LOGOUT_USER', 'FORCE_LOGOUT_TENANT', 'REVOKE_WEB_SESSION', 'CHANGE_PASSWORD',
                    ]);
                });
            })
            ->when($category === 'tenant', fn ($q) => $q->whereIn('action', ['CREATE_TENANT', 'UPDATE_TENANT', 'DELETE_TENANT', 'UPDATE_TENANT_STATUS', 'TOGGLE_TENANT_STATUS', 'REGISTRATION_SUBMITTED', 'APPROVE_REGISTRATION', 'REJECT_REGISTRATION']))
            ->when($category === 'billing', fn ($q) => $q->whereIn('action', ['CREATE_PLAN', 'UPDATE_PLAN', 'CREATE_SUBSCRIPTION', 'UPDATE_SUBSCRIPTION', 'CANCEL_SUBSCRIPTION', 'ACTIVATE_TENANT_PLAN']))
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . $search . '%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('action', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('ip_address', 'like', $like)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)->orWhere('email', 'like', $like))
                        ->orWhereHas('tenant', fn ($t) => $t->where('name', 'like', $like));
                });
            })
            ->latest('created_at');
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = min(100, max(5, $request->integer('per_page', 20)));
        $activities = $this->filteredQuery($request)->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $activities,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rows = $this->filteredQuery($request)->limit(1000)->get();
        $filename = 'audit_trail_sid_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Waktu (WIB)', 'Aksi', 'Deskripsi', 'Pengguna', 'Tenant Desa', 'IP Address']);
            foreach ($rows as $act) {
                fputcsv($out, [
                    $act->created_at?->format('Y-m-d H:i:s') ?? '-',
                    $act->action,
                    $act->description,
                    $act->user?->name ?? ($act->payload['actor_name'] ?? 'System Root'),
                    $act->tenant?->name ?? 'Platform Pusat',
                    $act->ip_address ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
