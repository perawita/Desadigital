<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shared\Resident;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function __construct(
        protected TenantContext $tenantContext
    ) {}

    /**
     * Display a listing of residents for the current tenant.
     */
    public function index(): JsonResponse
    {
        $residents = Resident::latest()->paginate(15);

        return response()->json([
            'success' => true,
            'tenant' => [
                'id' => $this->tenantContext->getTenantId(),
                'code' => $this->tenantContext->getTenant()?->code,
                'name' => $this->tenantContext->getTenant()?->name,
            ],
            'data' => $residents,
        ]);
    }

    /**
     * Store a new resident for the current tenant.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nik' => 'required|string|size:16',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'rt' => 'nullable|string|max:5',
            'rw' => 'nullable|string|max:5',
            'dusun' => 'nullable|string|max:100',
            'agama' => 'nullable|string|max:50',
            'status_kawin' => 'nullable|string|max:50',
            'pekerjaan' => 'nullable|string|max:100',
        ]);

        // Consume quota
        $this->tenantContext->consumeQuota('max_residents', 1);

        // Created resident will automatically have tenant_id assigned via BelongsToTenant trait
        $resident = Resident::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Penduduk berhasil ditambahkan.',
            'data' => $resident,
        ], 201);
    }

    /**
     * Display the specified resident.
     */
    public function show(int $id): JsonResponse
    {
        $resident = Resident::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $resident,
        ]);
    }

    /**
     * Update the specified resident.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $resident = Resident::findOrFail($id);

        $validated = $request->validate([
            'nik' => 'sometimes|string|size:16',
            'nama' => 'sometimes|string|max:255',
            'jenis_kelamin' => 'sometimes|in:L,P',
            'alamat' => 'nullable|string',
            'pekerjaan' => 'nullable|string',
        ]);

        $resident->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data penduduk berhasil diperbarui.',
            'data' => $resident,
        ]);
    }

    /**
     * Remove the specified resident.
     */
    public function destroy(int $id): JsonResponse
    {
        $resident = Resident::findOrFail($id);
        $resident->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data penduduk berhasil dihapus.',
        ]);
    }
}
