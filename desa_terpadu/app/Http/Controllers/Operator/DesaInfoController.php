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
        $portal = PortalSetting::getSettings();
        $section = (string) $request->input('_section', '');
        $activeTab = (string) $request->input('_tab', 'beranda');

        if ($section === 'beranda') {
            $validated = $request->validate([
                'nama_desa'          => 'required|string|max:150',
                'hero_judul'         => 'required|string|max:255',
                'hero_deskripsi'     => 'nullable|string|max:1000',
                'hero_images'        => 'nullable|array|max:6',
                'hero_images.*'      => 'image|mimes:png,jpg,jpeg,webp|max:4096',
                'hapus_hero_images'  => 'nullable|array',
                'sambutan_judul'     => 'nullable|string|max:255',
                'sambutan_kutipan'   => 'nullable|string|max:1000',
                'sambutan_isi'       => 'nullable|string|max:5000',
                'sambutan_foto'      => 'nullable|image|mimes:png,jpg,jpeg,webp|max:3072',
                'hapus_sambutan_foto'=> 'nullable|boolean',
                'pengumuman_label'   => 'nullable|string|max:60',
                'pengumuman_judul'   => 'nullable|string|max:255',
                'pengumuman_hari'    => 'nullable|string|max:150',
                'pengumuman_waktu'   => 'nullable|string|max:150',
                'pengumuman_catatan' => 'nullable|string|max:1000',
            ]);

            $heroImages = is_array($portal->hero_images) ? array_values(array_filter($portal->hero_images)) : [];
            $toDelete = $request->input('hapus_hero_images', []);
            if (is_array($toDelete) && !empty($toDelete)) {
                $remaining = [];
                foreach ($heroImages as $path) {
                    if (in_array($path, $toDelete, true)) {
                        Storage::disk('public')->delete($path);
                    } else {
                        $remaining[] = $path;
                    }
                }
                $heroImages = $remaining;
            }
            if ($request->hasFile('hero_images')) {
                foreach ($request->file('hero_images') as $file) {
                    if ($file && $file->isValid()) {
                        $heroImages[] = $file->store('portal/hero', 'public');
                    }
                }
            }

            $sambutanFoto = $portal->sambutan_foto;
            $sambutanFotoChanged = false;
            $sambutanFotoDeleted = false;
            if ($request->boolean('hapus_sambutan_foto') && $sambutanFoto) {
                Storage::disk('public')->delete($sambutanFoto);
                $sambutanFoto = null;
                $sambutanFotoChanged = true;
                $sambutanFotoDeleted = true;
            }
            if ($request->hasFile('sambutan_foto')) {
                if ($sambutanFoto) {
                    Storage::disk('public')->delete($sambutanFoto);
                }
                $sambutanFoto = $request->file('sambutan_foto')->store('portal/sambutan', 'public');
                $sambutanFotoChanged = true;
                $sambutanFotoDeleted = false;
            }

            $portal->update([
                'nama_desa'          => $validated['nama_desa'],
                'hero_judul'         => $validated['hero_judul'],
                'hero_deskripsi'     => $validated['hero_deskripsi'] ?? null,
                'hero_images'        => !empty($heroImages) ? array_values($heroImages) : null,
                'sambutan_aktif'     => $request->boolean('sambutan_aktif'),
                'sambutan_judul'     => $validated['sambutan_judul'] ?? null,
                'sambutan_kutipan'   => $validated['sambutan_kutipan'] ?? null,
                'sambutan_isi'       => $validated['sambutan_isi'] ?? null,
                'sambutan_foto'      => $sambutanFoto,
                'pengumuman_aktif'   => $request->boolean('pengumuman_aktif'),
                'pengumuman_label'   => ($validated['pengumuman_label'] ?? null) ?: 'Pengumuman',
                'pengumuman_judul'   => $validated['pengumuman_judul'] ?? null,
                'pengumuman_hari'    => $validated['pengumuman_hari'] ?? null,
                'pengumuman_waktu'   => $validated['pengumuman_waktu'] ?? null,
                'pengumuman_catatan' => $validated['pengumuman_catatan'] ?? null,
            ]);

            if ($sambutanFotoChanged) {
                PerangkatDesa::syncPimpinanFotoFromSambutan($portal->sambutan_foto, $sambutanFotoDeleted);
            }

            $syncService = app(ControlSyncService::class);
            $syncService->pushToControl($portal->tenant_id, [
                'nama_desa' => $validated['nama_desa'],
            ]);
            $syncService->logActivity(
                'DESA_UPDATE_BERANDA',
                "Memperbarui Hero, Sambutan & Pengumuman Beranda {$validated['nama_desa']}",
                $portal->tenant_id
            );

            return redirect()
                ->route('operator.desa.edit', ['tab' => 'beranda'])
                ->with('success', 'Pengaturan Beranda, Hero, Kata Sambutan & Pengumuman berhasil disimpan.');
        }

        if ($section === 'layanan') {
            $validated = $request->validate([
                'cara_judul'       => 'nullable|string|max:255',
                'layanan_judul'    => 'required|string|max:255',
                'layanan_subjudul' => 'nullable|string|max:500',
                'footer_nama'      => 'required|string|max:255',
                'footer_alamat'    => 'nullable|string|max:255',
                'footer_copyright' => 'nullable|string|max:255',
            ]);

            $portal->update([
                'cara_aktif'       => $request->boolean('cara_aktif'),
                'cara_judul'       => $validated['cara_judul'] ?: 'Cara Pengajuan Surat',
                'layanan_aktif'    => $request->boolean('layanan_aktif'),
                'layanan_judul'    => $validated['layanan_judul'],
                'layanan_subjudul' => $validated['layanan_subjudul'] ?? null,
                'footer_aktif'     => $request->boolean('footer_aktif'),
                'footer_nama'      => $validated['footer_nama'],
                'footer_alamat'    => $validated['footer_alamat'] ?? null,
                'footer_copyright' => $validated['footer_copyright'] ?? null,
            ]);

            return redirect()
                ->route('operator.desa.edit', ['tab' => 'layanan'])
                ->with('success', 'Pengaturan Layanan Surat & Footer berhasil disimpan.');
        }

        if ($section === 'struktur') {
            $validated = $request->validate([
                'struktur_label'    => 'nullable|string|max:80',
                'struktur_judul'    => 'required|string|max:255',
                'struktur_subjudul' => 'nullable|string|max:500',
            ]);

            $portal->update([
                'struktur_aktif'    => $request->boolean('struktur_aktif'),
                'struktur_label'    => ($validated['struktur_label'] ?? null) ?: 'Tata Kelola Pemerintahan',
                'struktur_judul'    => $validated['struktur_judul'],
                'struktur_subjudul' => $validated['struktur_subjudul'] ?? null,
            ]);

            return redirect()
                ->route('operator.desa.edit', ['tab' => 'modul'])
                ->with('success', 'Pengaturan tampilan Struktur Organisasi berhasil disimpan.');
        }

        // Default: update Profil Desa sections (existing side-drawer flow)
        $validated = $request->validate([
            'nama_desa'               => 'required|string|max:150',
            'tentang_label'           => 'nullable|string|max:60',
            'tentang_judul'           => 'required|string|max:255',
            'tentang_konten_kiri'     => 'nullable|string|max:5000',
            'tentang_konten_kanan'    => 'nullable|string|max:5000',
            'tentang_gambar'          => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'sejarah_judul'           => 'nullable|string|max:255',
            'sejarah_konten'          => 'nullable|string|max:5000',
            'sejarah_fase'            => 'nullable|array',
            'sejarah_fase.*.title'    => 'nullable|string|max:120',
            'sejarah_fase.*.desc'     => 'nullable|string|max:500',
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

        $sejarahFase = $portal->sejarah_fase;
        if ($request->has('sejarah_fase') && is_array($validated['sejarah_fase'] ?? null)) {
            $sejarahFase = [];
            foreach (array_values($validated['sejarah_fase']) as $item) {
                $sejarahFase[] = [
                    'title' => trim((string) ($item['title'] ?? '')),
                    'desc'  => trim((string) ($item['desc'] ?? '')),
                ];
            }
        }

        $portal->update([
            'nama_desa'               => $validated['nama_desa'],
            'tentang_aktif'           => $request->boolean('tentang_aktif'),
            'tentang_label'           => ($validated['tentang_label'] ?? null) ?: ($portal->tentang_label ?: 'Profil Desa'),
            'tentang_judul'           => $validated['tentang_judul'],
            'tentang_konten_kiri'     => $validated['tentang_konten_kiri'] ?? null,
            'tentang_konten_kanan'    => $validated['tentang_konten_kanan'] ?? null,
            'tentang_gambar'          => $tentangGambar,
            'sejarah_aktif'           => $request->boolean('sejarah_aktif'),
            'sejarah_judul'           => $validated['sejarah_judul'] ?? null,
            'sejarah_konten'          => $validated['sejarah_konten'] ?? null,
            'sejarah_fase'            => $sejarahFase,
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
            return redirect()->to($redirectTo)->with('success', 'Informasi Profil Desa berhasil diperbarui.');
        }

        return redirect()
            ->route('operator.desa.edit', ['tab' => $activeTab ?: 'profil'])
            ->with('success', 'Informasi Profil Desa berhasil diperbarui.');
    }
}
