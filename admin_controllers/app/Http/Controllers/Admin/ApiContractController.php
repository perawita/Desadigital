<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\ApiContract;
use App\Models\Control\ApiContractVersion;
use App\Models\Control\ApiEndpoint;
use App\Models\Control\ApiEndpointPermission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiContractController extends Controller
{
    public function index(): JsonResponse
    {
        $contracts = ApiContract::with([
            'module:id,code,name',
            'versions.endpoints.parameters',
            'versions.endpoints.schemas',
            'versions.endpoints.permissions',
        ])->get();

        return response()->json([
            'success' => true,
            'data' => $contracts,
        ]);
    }

    public function storeEndpoint(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'api_contract_version_id' => 'required|exists:control.api_contract_versions,id',
            'method' => 'required|in:GET,POST,PUT,DELETE,PATCH',
            'endpoint' => 'required|string',
            'name' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*.permission_code' => 'required|string',
        ]);

        $endpoint = ApiEndpoint::create([
            'api_contract_version_id' => $validated['api_contract_version_id'],
            'method' => $validated['method'],
            'endpoint' => $validated['endpoint'],
            'name' => $validated['name'],
            'summary' => $validated['summary'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        if (!empty($validated['permissions'])) {
            foreach ($validated['permissions'] as $perm) {
                ApiEndpointPermission::create([
                    'api_endpoint_id' => $endpoint->id,
                    'permission_code' => $perm['permission_code'],
                    'description' => $perm['description'] ?? "Izin untuk {$endpoint->name}",
                    'is_required' => true,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Endpoint API berhasil ditambahkan ke kontrak.',
            'data' => $endpoint->load(['parameters', 'permissions', 'schemas']),
        ], 201);
    }
}
