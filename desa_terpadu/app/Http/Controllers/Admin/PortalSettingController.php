<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\TemplateSurat;
use App\Services\ControlSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PortalSettingController extends Controller
{
    public function edit()
    {
        $portal = PortalSetting::getSettings();
        $activeTemplates = TemplateSurat::with('jenisSurat')
            ->where('status', 'Aktif')
            ->orderBy('id_template_surat')
            ->get();
        $totalTemplates = TemplateSurat::count();

        $perangkatList = PerangkatDesa::with('users')
            ->orderByRaw("CASE kelompok WHEN 'pimpinan' THEN 1 WHEN 'sekretariat' THEN 2 WHEN 'staf' THEN 3 ELSE 4 END")
            ->orderBy('urutan')
            ->orderBy('id_perangkat')
            ->get();

        $controlSummary = app(ControlSyncService::class)->statusSummary();

        return view('admin.portal_setting.edit', compact(
            'portal',
            'activeTemplates',
            'totalTemplates',
            'perangkatList',
            'controlSummary'
        ));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_desa'            => 'required|string|max:150',
            'hero_judul'           => 'required|string|max:255',
            'hero_deskripsi'       => 'nullable|string|max:1000',
            'tentang_label'        => 'nullable|string|max:60',
            'tentang_judul'        => 'nullable|string|max:255',
            'tentang_konten_kiri'  => 'nullable|string|max:5000',
            'tentang_konten_kanan' => 'nullable|string|max:5000',
            'tentang_gambar'       => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'struktur_label'       => 'nullable|string|max:60',
            'struktur_judul'       => 'nullable|string|max:255',
            'struktur_subjudul'    => 'nullable|string|max:1000',
            'pengumuman_label'     => 'nullable|string|max:60',
            'pengumuman_judul'     => 'nullable|string|max:255',
            'pengumuman_hari'      => 'nullable|string|max:150',
            'pengumuman_waktu'     => 'nullable|string|max:150',
            'pengumuman_catatan'   => 'nullable|string|max:1000',
            'layanan_judul'        => 'required|string|max:255',
            'layanan_subjudul'     => 'nullable|string|max:500',
            'cara_judul'           => 'nullable|string|max:255',
            'cara_langkah'         => 'nullable|array',
            'cara_langkah.*.title' => 'nullable|string|max:100',
            'cara_langkah.*.desc'  => 'nullable|string|max:300',
            'footer_nama'          => 'required|string|max:255',
            'footer_alamat'        => 'nullable|string|max:255',
            'footer_copyright'     => 'nullable|string|max:255',
        ]);

        $portal = PortalSetting::getSettings();
        $defaults = PortalSetting::defaults();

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

        $caraLangkah = $portal->cara_langkah;
        if ($request->has('cara_langkah') && is_array($validated['cara_langkah'] ?? null)) {
            $caraLangkah = [];
            foreach (array_values($validated['cara_langkah']) as $idx => $stepItem) {
                $caraLangkah[] = [
                    'step'  => (string) ($idx + 1),
                    'title' => trim((string) ($stepItem['title'] ?? '')),
                    'desc'  => trim((string) ($stepItem['desc'] ?? '')),
                ];
            }
        }

        $portal->update([
            'nama_desa'            => $validated['nama_desa'],
            'hero_judul'           => $validated['hero_judul'],
            'hero_deskripsi'       => $validated['hero_deskripsi'] ?? null,
            'tentang_aktif'        => $request->has('tentang_present') ? $request->boolean('tentang_aktif') : $portal->tentang_aktif,
            'tentang_label'        => $request->has('tentang_label') ? ($validated['tentang_label'] ?: $defaults['tentang_label']) : $portal->tentang_label,
            'tentang_judul'        => $request->has('tentang_judul') ? ($validated['tentang_judul'] ?: $defaults['tentang_judul']) : $portal->tentang_judul,
            'tentang_konten_kiri'  => $request->has('tentang_konten_kiri') ? ($validated['tentang_konten_kiri'] ?? null) : $portal->tentang_konten_kiri,
            'tentang_konten_kanan' => $request->has('tentang_konten_kanan') ? ($validated['tentang_konten_kanan'] ?? null) : $portal->tentang_konten_kanan,
            'tentang_gambar'       => $tentangGambar,
            'struktur_aktif'       => $request->has('struktur_present') ? $request->boolean('struktur_aktif') : $portal->struktur_aktif,
            'struktur_label'       => $request->has('struktur_label') ? ($validated['struktur_label'] ?: $defaults['struktur_label']) : $portal->struktur_label,
            'struktur_judul'       => $request->has('struktur_judul') ? ($validated['struktur_judul'] ?: $defaults['struktur_judul']) : $portal->struktur_judul,
            'struktur_subjudul'    => $request->has('struktur_subjudul') ? ($validated['struktur_subjudul'] ?? null) : $portal->struktur_subjudul,
            'pengumuman_aktif'     => $request->boolean('pengumuman_aktif'),
            'pengumuman_label'     => $request->has('pengumuman_label') ? (($validated['pengumuman_label'] ?? null) ?: 'Pengumuman') : $portal->pengumuman_label,
            'pengumuman_judul'     => $validated['pengumuman_judul'] ?? null,
            'pengumuman_hari'      => $validated['pengumuman_hari'] ?? null,
            'pengumuman_waktu'     => $validated['pengumuman_waktu'] ?? null,
            'pengumuman_catatan'   => $validated['pengumuman_catatan'] ?? null,
            'layanan_aktif'        => $request->boolean('layanan_aktif'),
            'layanan_judul'        => $validated['layanan_judul'],
            'layanan_subjudul'     => $validated['layanan_subjudul'] ?? null,
            'cara_aktif'           => $request->has('cara_present') ? $request->boolean('cara_aktif') : $portal->cara_aktif,
            'cara_judul'           => $request->has('cara_judul') ? ($validated['cara_judul'] ?: $defaults['cara_judul']) : $portal->cara_judul,
            'cara_langkah'         => $caraLangkah,
            'footer_aktif'         => $request->boolean('footer_aktif'),
            'footer_nama'          => $validated['footer_nama'],
            'footer_alamat'        => $validated['footer_alamat'] ?? null,
            'footer_copyright'     => $validated['footer_copyright'] ?? null,
        ]);

        $syncService = app(ControlSyncService::class);
        $syncService->pushToControl($portal->tenant_id, [
            'nama_desa' => $validated['nama_desa'],
        ]);
        $syncService->logActivity(
            'DESA_UPDATE_PORTAL',
            "Memperbarui konfigurasi portal {$validated['nama_desa']}",
            $portal->tenant_id
        );

        return redirect()->route('admin.portal_setting.edit')
            ->with('success', 'Konfigurasi tampilan portal berhasil diperbarui.');
    }

    public function storePerangkat(Request $request)
    {
        $data = $this->validatePerangkat($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('perangkat_desa', 'public');
        }

        $data['parent_id'] = PerangkatDesa::resolveParentIdFor($data['kelompok']);
        $perangkat = PerangkatDesa::create($data);
        $account = $perangkat->ensureLoginAccount();

        return redirect()->to(route('admin.portal_setting.edit') . '#kelola-perangkat')
            ->with('success', 'Data perangkat desa dan akun login (' . $account->email . ') berhasil ditambahkan.');
    }

    public function updatePerangkat(Request $request, int $id)
    {
        $perangkat = PerangkatDesa::findOrFail($id);
        $data = $this->validatePerangkat($request);

        if ($request->boolean('hapus_foto') && $perangkat->foto) {
            Storage::disk('public')->delete($perangkat->foto);
            $data['foto'] = null;
        }
        if ($request->hasFile('foto')) {
            if ($perangkat->foto) {
                Storage::disk('public')->delete($perangkat->foto);
            }
            $data['foto'] = $request->file('foto')->store('perangkat_desa', 'public');
        }

        $data['parent_id'] = PerangkatDesa::resolveParentIdFor($data['kelompok']);
        $perangkat->update($data);

        $perangkat->users()->update([
            'name' => $perangkat->nama_pegawai ?: $perangkat->jabatan,
        ]);

        if ($perangkat->kelompok === PerangkatDesa::KELOMPOK_PIMPINAN && $perangkat->nama_pegawai) {
            app(ControlSyncService::class)->pushToControl(null, [
                'kades_name' => $perangkat->nama_pegawai,
            ]);
        }

        return redirect()->to(route('admin.portal_setting.edit') . '#kelola-perangkat')
            ->with('success', 'Data perangkat desa berhasil diperbarui.');
    }

    public function destroyPerangkat(int $id)
    {
        $perangkat = PerangkatDesa::findOrFail($id);
        $perangkat->users()->update(['id_perangkat' => null]);
        if ($perangkat->foto) {
            Storage::disk('public')->delete($perangkat->foto);
        }
        $perangkat->delete();

        return redirect()->to(route('admin.portal_setting.edit') . '#kelola-perangkat')
            ->with('success', 'Data perangkat desa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePerangkat(Request $request): array
    {
        $validated = $request->validate([
            'kelompok'     => ['required', 'string', Rule::in(PerangkatDesa::KELOMPOK_VALUES)],
            'jabatan'      => 'required|string|max:150',
            'wilayah'      => 'nullable|string|max:100',
            'nama_pegawai' => 'nullable|string|max:150',
            'nipd'         => 'nullable|string|max:50',
            'urutan'       => 'nullable|integer|min:0|max:999',
            'foto'         => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        return [
            'kelompok'     => $validated['kelompok'],
            'jabatan'      => $validated['jabatan'],
            'wilayah'      => $validated['wilayah'] ?? null,
            'nama_pegawai' => $validated['nama_pegawai'] ?? null,
            'nipd'         => $validated['nipd'] ?? null,
            'urutan'       => (int) ($validated['urutan'] ?? 1),
            'aktif'        => $request->boolean('aktif'),
        ];
    }
}
