<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Services\ControlSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DesaInfoController extends Controller
{
    public function edit()
    {
        $portal = PortalSetting::getSettings();
        $perangkatList = PerangkatDesa::orderBy('urutan')->orderBy('id_perangkat')->get();

        return view('operator.desa.edit', compact('portal', 'perangkatList'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_desa'               => 'required|string|max:150',
            'tentang_label'           => 'nullable|string|max:60',
            'tentang_judul'           => 'required|string|max:255',
            'tentang_konten_kiri'     => 'nullable|string|max:5000',
            'tentang_konten_kanan'    => 'nullable|string|max:5000',
            'tentang_gambar'          => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'geografis_judul'         => 'required|string|max:255',
            'geografis_konten'        => 'nullable|string|max:5000',
            'geografis_luas'          => 'nullable|string|max:100',
            'geografis_batas_utara'   => 'nullable|string|max:150',
            'geografis_batas_selatan' => 'nullable|string|max:150',
            'geografis_batas_timur'   => 'nullable|string|max:150',
            'geografis_batas_barat'   => 'nullable|string|max:150',
            'visi'                    => 'nullable|string|max:2000',
            'misi'                    => 'nullable|string|max:5000',
            'potensi_judul'           => 'required|string|max:255',
            'potensi_konten'          => 'nullable|string|max:5000',
            'perekonomian_judul'      => 'required|string|max:255',
            'perekonomian_konten'     => 'nullable|string|max:5000',
        ]);

        $portal = PortalSetting::getSettings();

        $tentangGambar = $portal->tentang_gambar;
        if ($request->boolean('hapus_tentang_gambar') && $tentangGambar) {
            Storage::disk('public')->delete($tentangGambar);
            $tentangGambar = null;
        }
        if ($request->hasFile('tentang_gambar')) {
            if ($tentangGambar) {
                Storage::disk('public')->delete($tentangGambar);
            }
            $tentangGambar = $request->file('tentang_gambar')->store('portal/tentang', 'public');
        }

        $portal->update([
            'nama_desa'               => $validated['nama_desa'],
            'tentang_aktif'           => $request->boolean('tentang_aktif'),
            'tentang_label'           => ($validated['tentang_label'] ?? null) ?: ($portal->tentang_label ?: 'Profil Desa'),
            'tentang_judul'           => $validated['tentang_judul'],
            'tentang_konten_kiri'     => $validated['tentang_konten_kiri'] ?? null,
            'tentang_konten_kanan'    => $validated['tentang_konten_kanan'] ?? null,
            'tentang_gambar'          => $tentangGambar,
            'struktur_aktif'          => $request->boolean('struktur_aktif'),
            'geografis_aktif'         => $request->boolean('geografis_aktif'),
            'geografis_judul'         => $validated['geografis_judul'],
            'geografis_konten'        => $validated['geografis_konten'] ?? null,
            'geografis_luas'          => $validated['geografis_luas'] ?? null,
            'geografis_batas_utara'   => $validated['geografis_batas_utara'] ?? null,
            'geografis_batas_selatan' => $validated['geografis_batas_selatan'] ?? null,
            'geografis_batas_timur'   => $validated['geografis_batas_timur'] ?? null,
            'geografis_batas_barat'   => $validated['geografis_batas_barat'] ?? null,
            'visi_misi_aktif'         => $request->boolean('visi_misi_aktif'),
            'visi'                    => $validated['visi'] ?? null,
            'misi'                    => $validated['misi'] ?? null,
            'potensi_aktif'           => $request->boolean('potensi_aktif'),
            'potensi_judul'           => $validated['potensi_judul'],
            'potensi_konten'          => $validated['potensi_konten'] ?? null,
            'perekonomian_aktif'      => $request->boolean('perekonomian_aktif'),
            'perekonomian_judul'      => $validated['perekonomian_judul'],
            'perekonomian_konten'     => $validated['perekonomian_konten'] ?? null,
        ]);

        $syncService = app(ControlSyncService::class);
        $syncService->pushToControl($portal->tenant_id, [
            'nama_desa' => $validated['nama_desa'],
        ]);
        $syncService->logActivity(
            'DESA_UPDATE_PROFIL',
            "Memperbarui informasi profil desa {$validated['nama_desa']}",
            $portal->tenant_id
        );

        $redirectTo = $request->input('_redirect_to');
        if (is_string($redirectTo) && str_starts_with($redirectTo, url('/'))) {
            return redirect()->to($redirectTo)
                ->with('success', 'Informasi profil desa berhasil diperbarui.');
        }

        return redirect()->route('operator.desa.edit')
            ->with('success', 'Informasi profil desa berhasil diperbarui.');
    }
}
