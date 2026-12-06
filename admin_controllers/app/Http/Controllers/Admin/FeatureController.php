<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\Feature;
use App\Models\Control\FeatureLimit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function index(): JsonResponse
    {
        $features = Feature::with(['limits', 'modules:id,code,name'])->get();

        return response()->json([
            'success' => true,
            'data' => $features,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|regex:/^[a-z0-9_]+$/|unique:control.features,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:boolean,quota,tier',
            'default_value' => 'nullable|string',
            'limits' => 'nullable|array',
            'limits.*.limit_type' => 'required|in:daily,monthly,yearly,total',
            'limits.*.default_limit' => 'nullable|integer|min:0',
            'module_ids' => 'nullable|array',
            'module_ids.*' => 'exists:control.modules,id',
        ]);

        $feature = Feature::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'default_value' => $validated['default_value'] ?? null,
        ]);

        if (!empty($validated['limits'])) {
            foreach ($validated['limits'] as $limit) {
                FeatureLimit::create([
                    'feature_id' => $feature->id,
                    'limit_type' => $limit['limit_type'],
                    'default_limit' => $limit['default_limit'] ?? null,
                ]);
            }
        }

        if (!empty($validated['module_ids'])) {
            $feature->modules()->sync($validated['module_ids']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Fitur berhasil dibuat.',
            'data' => $feature->load(['limits', 'modules']),
        ], 201);
    }
}
