<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\PortalSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageHeaderController extends Controller
{
    private const MODULE_PERMISSIONS = [
        'mading'         => 'profil_desa.manage',
        'umkm'           => 'umkm.manage',
        'pariwisata'     => 'pariwisata.manage',
        'kontak_darurat' => 'kontak_darurat.manage',
    ];

    public function update(Request $request, string $module)
    {
        if (!array_key_exists($module, self::MODULE_PERMISSIONS)) {
            abort(404);
        }

        $adminUser = Auth::guard('admin')->user();
        $webUser = Auth::guard('web')->user();
        if (!$adminUser) {
            $requiredPerm = self::MODULE_PERMISSIONS[$module];
            if (!$webUser || $webUser->role !== 'staf_desa' || !$webUser->hasPermission($requiredPerm)) {
                abort(403, 'Anda tidak memiliki izin mengubah header halaman ini.');
            }
        }

        $validated = $request->validate([
            'eyebrow'        => 'nullable|string|max:120',
            'title'          => 'required|string|max:180',
            'description'    => 'nullable|string|max:600',
            'aside_title'    => 'nullable|string|max:120',
            'aside_subtitle' => 'nullable|string|max:160',
            'wall_title'     => 'nullable|string|max:150',
            'wall_subtitle'  => 'nullable|string|max:300',
        ]);

        $portal = PortalSetting::getSettings();
        $headers = is_array($portal->page_headers) ? $portal->page_headers : [];
        $headers[$module] = [
            'eyebrow'        => trim((string) ($validated['eyebrow'] ?? '')),
            'title'          => trim((string) $validated['title']),
            'description'    => trim((string) ($validated['description'] ?? '')),
            'aside_title'    => trim((string) ($validated['aside_title'] ?? '')),
            'aside_subtitle' => trim((string) ($validated['aside_subtitle'] ?? '')),
            'wall_title'     => trim((string) ($validated['wall_title'] ?? '')),
            'wall_subtitle'  => trim((string) ($validated['wall_subtitle'] ?? '')),
        ];

        $portal->update(['page_headers' => $headers]);

        $saved = $portal->fresh()->getPageHeader($module);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'message' => 'Teks banner halaman berhasil disimpan dan langsung tampil di Portal Publik.',
                'header'  => $saved,
            ]);
        }

        return back()->with('success', 'Teks banner halaman berhasil diperbarui.');
    }
}
