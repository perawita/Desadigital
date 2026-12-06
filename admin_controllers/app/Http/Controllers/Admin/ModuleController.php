<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\Module;
use App\Models\Control\ModuleCategory;
use App\Models\Control\SystemActivity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index(): JsonResponse
    {
        $modules = Module::with(['category', 'versions.releases', 'features', 'dependencies'])
            ->latest()
            ->get();

        $categories = ModuleCategory::orderBy('sort_order')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'modules' => $modules,
                'categories' => $categories,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|regex:/^[a-z0-9_]+$/|unique:control.modules,code',
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:control.module_categories,id',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'status' => 'required|in:draft,development,review,published,archived',
            'is_core' => 'boolean',
        ]);

        $module = Module::create($validated);

        SystemActivity::log(
            'CREATE_MODULE',
            "Membuat modul baru: {$module->name} ({$module->code})",
            subjectType: Module::class,
            subjectId: $module->id,
            payload: $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Modul berhasil dibuat.',
            'data' => $module->load('category'),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $module = Module::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'category_id' => 'nullable|exists:control.module_categories,id',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'status' => 'sometimes|in:draft,development,review,published,archived',
            'is_core' => 'boolean',
        ]);

        $module->update($validated);

        SystemActivity::log(
            'UPDATE_MODULE',
            "Memperbarui modul: {$module->name}",
            subjectType: Module::class,
            subjectId: $module->id,
            payload: $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Modul berhasil diperbarui.',
            'data' => $module->fresh('category'),
        ]);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $module = Module::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:draft,development,review,published,archived',
        ]);

        $module->update(['status' => $validated['status']]);

        SystemActivity::log(
            'TOGGLE_MODULE_STATUS',
            "Mengubah status modul {$module->name} menjadi {$validated['status']}",
            subjectType: Module::class,
            subjectId: $module->id
        );

        return response()->json([
            'success' => true,
            'message' => "Status modul berhasil diubah menjadi {$validated['status']}.",
            'data' => $module,
        ]);
    }
}
