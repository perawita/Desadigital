<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\SystemActivity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SystemActivityController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $activities = SystemActivity::with(['user:id,name,email', 'tenant:id,code,name'])
            ->when($request->filled('action'), fn($q) => $q->where('action', $request->input('action')))
            ->when($request->filled('tenant_id'), fn($q) => $q->where('tenant_id', $request->input('tenant_id')))
            ->latest('created_at')
            ->paginate($request->input('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $activities,
        ]);
    }
}
