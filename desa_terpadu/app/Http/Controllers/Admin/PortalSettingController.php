<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DesaIndeksStat;
use App\Models\MadingDesa;
use App\Models\Pariwisata;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\TemplateSurat;
use App\Models\Umkm;
use App\Services\ControlSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PortalSettingController extends Controller
{
    public function edit(Request $request)
    {
        $portal = PortalSetting::getSettings();
        $editorPage = $request->query('page', 'portal') === 'profil' ? 'profil' : 'portal';

        $layananTemplates = Schema::hasTable('template_surats')
            ? TemplateSurat::with('jenisSurat')
                ->where('status', 'Aktif')
                ->orderBy('id_template_surat')
                ->get()
            : collect();
        $activeTemplates = $layananTemplates;
        $totalTemplates = Schema::hasTable('template_surats') ? TemplateSurat::count() : 0;

        $perangkatList = PerangkatDesa::with('users')
            ->orderByRaw("CASE kelompok WHEN 'pimpinan' THEN 1 WHEN 'sekretariat' THEN 2 WHEN 'staf' THEN 3 ELSE 4 END")
            ->orderBy('urutan')
            ->orderBy('id_perangkat')
            ->get();

        $strukturOrganisasi = PerangkatDesa::getStrukturOrganisasi();
        $pariwisataCount = Schema::hasTable('pariwisatas') ? Pariwisata::published()->count() : 0;
        $pariwisataPreview = Schema::hasTable('pariwisatas')
            ? Pariwisata::published()->orderByDesc('id_pariwisata')->take(3)->get()
            : collect();
        $umkmCount = Schema::hasTable('umkms') ? Umkm::published()->count() : 0;
        $umkmPreview = Schema::hasTable('umkms')
            ? Umkm::published()->orderByDesc('id_umkm')->take(3)->get()
            : collect();
        $madingCount = Schema::hasTable('mading_desas') ? MadingDesa::published()->count() : 0;
        $madingPreview = Schema::hasTable('mading_desas')
            ? MadingDesa::published()
                ->orderByDesc('tanggal_terbit')
                ->orderByDesc('id_mading')
                ->take(4)
                ->get()
            : collect();
        $indeksDesa = PortalSetting::getIndeksDesaStats();
        $controlSummary = app(ControlSyncService::class)->statusSummary();
        $indeksStat = \Illuminate\Support\Facades\Schema::hasTable('desa_indeks_stats')
            ? DesaIndeksStat::current()
            : null;

        return view('admin.portal_setting.edit', compact(
            'portal',
            'editorPage',
            'layananTemplates',
            'activeTemplates',
            'totalTemplates',
            'perangkatList',
            'strukturOrganisasi',
            'pariwisataCount',
            'pariwisataPreview',
            'umkmCount',
            'umkmPreview',
            'madingCount',
            'madingPreview',
            'indeksDesa',
            'controlSummary',
            'indeksStat'
        ));
    }

    public function update(Request $request)
    {
        $portal = PortalSetting::getSettings();
        $defaults = PortalSetting::defaults();
        $section = (string) $request->input('_section', '');
        $activeTab = (string) $request->input('_tab', 'beranda');

        if ($section === 'wysiwyg') {
            $validated = $request->validate([
                'nama_desa'               => 'required|string|max:150',
                'logo_desa'               => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:5120',
                'logo_desa_original'      => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:5120',
                'hapus_logo_desa'         => 'nullable|boolean',
                'hero_judul'              => 'required|string|max:255',
                'hero_deskripsi'          => 'nullable|string|max:1000',
                'hero_cta_text'           => 'nullable|string|max:100',
                'hero_cta_url'            => 'nullable|string|max:255',
                'hero_images'             => 'nullable|array|max:6',
                'hero_images.*'           => 'image|mimes:png,jpg,jpeg,webp|max:4096',
                'hapus_hero_images'       => 'nullable|array',
                'pengumuman_label'        => 'nullable|string|max:60',
                'pengumuman_judul'        => 'nullable|string|max:255',
                'pengumuman_hari'         => 'nullable|string|max:150',
                'pengumuman_waktu'        => 'nullable|string|max:150',
                'pengumuman_catatan'      => 'nullable|string|max:1000',
                'sambutan_judul'          => 'nullable|string|max:255',
                'sambutan_kutipan'        => 'nullable|string|max:1000',
                'sambutan_isi'            => 'nullable|string|max:5000',
                'sambutan_foto'           => 'nullable|image|mimes:png,jpg,jpeg,webp|max:10240',
                'sambutan_foto_original'  => 'nullable|image|mimes:png,jpg,jpeg,webp|max:10240',
                'hapus_sambutan_foto'     => 'nullable|boolean',
                'tentang_label'           => 'nullable|string|max:60',
                'tentang_judul'           => 'nullable|string|max:255',
                'tentang_konten_kiri'     => 'nullable|string|max:5000',
                'tentang_konten_kanan'    => 'nullable|string|max:5000',
                'tentang_gambar'          => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                'hapus_tentang_gambar'    => 'nullable|boolean',
                'sejarah_judul'           => 'nullable|string|max:255',
                'sejarah_konten'          => 'nullable|string|max:5000',
                'sejarah_fase'            => 'nullable|array',
                'sejarah_fase.*.title'    => 'nullable|string|max:120',
                'sejarah_fase.*.desc'     => 'nullable|string|max:500',
                'visi'                    => 'nullable|string|max:2000',
                'misi'                    => 'nullable|string|max:5000',
                'geografis_judul'         => 'nullable|string|max:255',
                'geografis_konten'        => 'nullable|string|max:5000',
                'geografis_luas'          => 'nullable|string|max:100',
                'lokasi_latitude'         => 'nullable|numeric|between:-90,90',
                'lokasi_longitude'        => 'nullable|numeric|between:-180,180',
                'lokasi_nama'             => 'nullable|string|max:180',
                'lokasi_alamat'           => 'nullable|string|max:500',
                'peta_animasi_aktif'      => 'nullable|boolean',
                'peta_animasi_kecepatan'  => 'nullable|in:lambat,normal,cepat',
                'geografis_batas_utara'   => 'nullable|string|max:150',
                'geografis_batas_selatan' => 'nullable|string|max:150',
                'geografis_batas_timur'   => 'nullable|string|max:150',
                'geografis_batas_barat'   => 'nullable|string|max:150',
                'potensi_judul'           => 'nullable|string|max:255',
                'potensi_konten'          => 'nullable|string|max:5000',
                'perekonomian_judul'      => 'nullable|string|max:255',
                'perekonomian_konten'     => 'nullable|string|max:5000',
                'struktur_label'          => 'nullable|string|max:80',
                'struktur_judul'          => 'nullable|string|max:255',
                'struktur_subjudul'       => 'nullable|string|max:1000',
                'cara_judul'              => 'nullable|string|max:255',
                'cara_langkah'            => 'nullable|array',
                'cara_langkah.*.title'    => 'nullable|string|max:100',
                'cara_langkah.*.desc'     => 'nullable|string|max:300',
                'layanan_judul'           => 'nullable|string|max:255',
                'layanan_subjudul'        => 'nullable|string|max:500',
                'footer_nama'             => 'nullable|string|max:255',
                'footer_alamat'           => 'nullable|string|max:255',
                'footer_copyright'        => 'nullable|string|max:255',
            ]);

            $logoDesa = $portal->logo_desa;
            $logoDesaOriginal = $portal->logo_desa_original;
            $oldLogoToClean = null;
            $oldOriginalToClean = null;

            if ($request->boolean('hapus_logo_desa')) {
                if ($logoDesa) {
                    $oldLogoToClean = $logoDesa;
                    $logoDesa = null;
                }
                if ($logoDesaOriginal) {
                    $oldOriginalToClean = $logoDesaOriginal;
                    $logoDesaOriginal = null;
                }
            }
            if ($request->hasFile('logo_desa_original') && $request->file('logo_desa_original')->isValid()) {
                $newOrig = $request->file('logo_desa_original')->store('portal/logo/originals', 'public');
                if ($logoDesaOriginal && $logoDesaOriginal !== $newOrig) {
                    $oldOriginalToClean = $logoDesaOriginal;
                }
                $logoDesaOriginal = $newOrig;
            }
            if ($request->hasFile('logo_desa') && $request->file('logo_desa')->isValid()) {
                $newLogo = $request->file('logo_desa')->store('portal/logo', 'public');
                // Cadangkan logo lama bila belum ada cadangan asli baru, agar logo lama tidak langsung hilang
                if (!$request->hasFile('logo_desa_original') && empty($logoDesaOriginal) && !empty($logoDesa)) {
                    $ext = pathinfo($logoDesa, PATHINFO_EXTENSION) ?: 'png';
                    $backupOld = 'portal/logo/originals/' . pathinfo($logoDesa, PATHINFO_FILENAME) . '-prev.' . $ext;
                    if (Storage::disk('public')->exists($logoDesa)) {
                        Storage::disk('public')->copy($logoDesa, $backupOld);
                        $logoDesaOriginal = $backupOld;
                    }
                }
                if ($logoDesa && $logoDesa !== $newLogo) {
                    $oldLogoToClean = $logoDesa;
                }
                $logoDesa = $newLogo;
            }

            $heroImages = is_array($portal->hero_images) ? array_values(array_filter($portal->hero_images)) : [];
            $toDeleteHero = $request->input('hapus_hero_images', []);
            if (is_array($toDeleteHero) && !empty($toDeleteHero)) {
                $remaining = [];
                foreach ($heroImages as $path) {
                    if (in_array($path, $toDeleteHero, true)) {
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
            $sambutanFotoOriginal = $portal->sambutan_foto_original;
            if ($request->boolean('hapus_sambutan_foto')) {
                if ($sambutanFoto) {
                    Storage::disk('public')->delete($sambutanFoto);
                    $sambutanFoto = null;
                }
                if ($sambutanFotoOriginal) {
                    Storage::disk('public')->delete($sambutanFotoOriginal);
                    $sambutanFotoOriginal = null;
                }
            }
            if ($request->hasFile('sambutan_foto_original')) {
                if ($sambutanFotoOriginal) {
                    Storage::disk('public')->delete($sambutanFotoOriginal);
                }
                $sambutanFotoOriginal = $request->file('sambutan_foto_original')->store('portal/sambutan/originals', 'public');
            }
            if ($request->hasFile('sambutan_foto')) {
                if ($sambutanFoto) {
                    Storage::disk('public')->delete($sambutanFoto);
                }
                $sambutanFoto = $request->file('sambutan_foto')->store('portal/sambutan', 'public');
                // Jika admin mengunggah langsung tanpa sambutan_foto_original baru dan belum punya cadangan, simpan sebagai cadangan awal
                if (!$request->hasFile('sambutan_foto_original') && empty($sambutanFotoOriginal)) {
                    $ext = $request->file('sambutan_foto')->getClientOriginalExtension() ?: 'png';
                    $backupPath = 'portal/sambutan/originals/' . pathinfo($sambutanFoto, PATHINFO_FILENAME) . '.' . $ext;
                    Storage::disk('public')->copy($sambutanFoto, $backupPath);
                    $sambutanFotoOriginal = $backupPath;
                }
            }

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
                'nama_desa'               => $validated['nama_desa'],
                'logo_desa'               => $logoDesa,
                'logo_desa_original'      => $logoDesaOriginal,
                'hero_judul'              => $validated['hero_judul'],
                'hero_deskripsi'          => $validated['hero_deskripsi'] ?? null,
                'hero_cta_text'           => ($validated['hero_cta_text'] ?? null) ?: 'Masuk ke Layanan',
                'hero_cta_url'            => ($validated['hero_cta_url'] ?? null) ?: '/login',
                'hero_images'             => !empty($heroImages) ? array_values($heroImages) : null,
                'pengumuman_aktif'        => $request->boolean('pengumuman_aktif'),
                'pengumuman_label'        => ($validated['pengumuman_label'] ?? null) ?: 'Pengumuman',
                'pengumuman_judul'        => $validated['pengumuman_judul'] ?? null,
                'pengumuman_hari'         => $validated['pengumuman_hari'] ?? null,
                'pengumuman_waktu'        => $validated['pengumuman_waktu'] ?? null,
                'pengumuman_catatan'      => $validated['pengumuman_catatan'] ?? null,
                'sambutan_aktif'          => $request->boolean('sambutan_aktif'),
                'sambutan_judul'          => $validated['sambutan_judul'] ?? null,
                'sambutan_kutipan'        => $validated['sambutan_kutipan'] ?? null,
                'sambutan_isi'            => $validated['sambutan_isi'] ?? null,
                'sambutan_foto'           => $sambutanFoto,
                'sambutan_foto_original'  => $sambutanFotoOriginal,
                'tentang_aktif'           => $request->boolean('tentang_aktif'),
                'tentang_label'           => ($validated['tentang_label'] ?? null) ?: $defaults['tentang_label'],
                'tentang_judul'           => ($validated['tentang_judul'] ?? null) ?: $defaults['tentang_judul'],
                'tentang_konten_kiri'     => $validated['tentang_konten_kiri'] ?? null,
                'tentang_konten_kanan'    => $validated['tentang_konten_kanan'] ?? null,
                'tentang_gambar'          => $tentangGambar,
                'sejarah_aktif'           => $request->boolean('sejarah_aktif'),
                'sejarah_judul'           => $validated['sejarah_judul'] ?? null,
                'sejarah_konten'          => $validated['sejarah_konten'] ?? null,
                'sejarah_fase'            => $sejarahFase,
                'visi_misi_aktif'         => $request->boolean('visi_misi_aktif'),
                'visi'                    => $validated['visi'] ?? null,
                'misi'                    => $validated['misi'] ?? null,
                'geografis_aktif'         => $request->boolean('geografis_aktif'),
                'geografis_judul'         => ($validated['geografis_judul'] ?? null) ?: $defaults['geografis_judul'],
                'geografis_konten'        => $validated['geografis_konten'] ?? null,
                'geografis_luas'          => $validated['geografis_luas'] ?? null,
                'lokasi_latitude'         => isset($validated['lokasi_latitude']) && $validated['lokasi_latitude'] !== '' ? (float) $validated['lokasi_latitude'] : $portal->lokasi_latitude,
                'lokasi_longitude'        => isset($validated['lokasi_longitude']) && $validated['lokasi_longitude'] !== '' ? (float) $validated['lokasi_longitude'] : $portal->lokasi_longitude,
                'lokasi_nama'             => ($validated['lokasi_nama'] ?? null) ?: ($portal->lokasi_nama ?: ('Kantor ' . $validated['nama_desa'])),
                'lokasi_alamat'           => $validated['lokasi_alamat'] ?? $portal->lokasi_alamat,
                'peta_animasi_aktif'      => $request->boolean('peta_animasi_aktif'),
                'peta_animasi_kecepatan'  => ($validated['peta_animasi_kecepatan'] ?? null) ?: 'normal',
                'geografis_batas_utara'   => $validated['geografis_batas_utara'] ?? null,
                'geografis_batas_selatan' => $validated['geografis_batas_selatan'] ?? null,
                'geografis_batas_timur'   => $validated['geografis_batas_timur'] ?? null,
                'geografis_batas_barat'   => $validated['geografis_batas_barat'] ?? null,
                'potensi_aktif'           => $request->boolean('potensi_aktif'),
                'potensi_judul'           => ($validated['potensi_judul'] ?? null) ?: $defaults['potensi_judul'],
                'potensi_konten'          => $validated['potensi_konten'] ?? null,
                'perekonomian_aktif'      => $request->boolean('perekonomian_aktif'),
                'perekonomian_judul'      => ($validated['perekonomian_judul'] ?? null) ?: $defaults['perekonomian_judul'],
                'perekonomian_konten'     => $validated['perekonomian_konten'] ?? null,
                'struktur_aktif'          => $request->boolean('struktur_aktif'),
                'struktur_label'          => ($validated['struktur_label'] ?? null) ?: $defaults['struktur_label'],
                'struktur_judul'          => ($validated['struktur_judul'] ?? null) ?: $defaults['struktur_judul'],
                'struktur_subjudul'       => $validated['struktur_subjudul'] ?? null,
                'cara_aktif'              => $request->boolean('cara_aktif'),
                'cara_judul'              => ($validated['cara_judul'] ?? null) ?: $defaults['cara_judul'],
                'cara_langkah'            => $caraLangkah,
                'layanan_aktif'           => $request->boolean('layanan_aktif'),
                'layanan_judul'           => ($validated['layanan_judul'] ?? null) ?: $defaults['layanan_judul'],
                'layanan_subjudul'        => $validated['layanan_subjudul'] ?? null,
                'footer_aktif'            => $request->boolean('footer_aktif'),
                'footer_nama'             => ($validated['footer_nama'] ?? null) ?: ($validated['nama_desa'] ?: $defaults['footer_nama']),
                'footer_alamat'           => $validated['footer_alamat'] ?? null,
                'footer_copyright'        => $validated['footer_copyright'] ?? null,
            ]);

            $portal->refresh();
            if ($oldLogoToClean && $oldLogoToClean !== $portal->logo_desa) {
                Storage::disk('public')->delete($oldLogoToClean);
            }
            if ($oldOriginalToClean && $oldOriginalToClean !== $portal->logo_desa_original) {
                Storage::disk('public')->delete($oldOriginalToClean);
            }

            $mode = (string) $request->input('_mode', 'save');
            $syncService = app(ControlSyncService::class);
            $syncService->pushToControl($portal->tenant_id, [
                'nama_desa' => $validated['nama_desa'],
            ]);
            $syncService->logActivity(
                $mode === 'publish' ? 'DESA_PUBLISH_PORTAL' : 'DESA_UPDATE_PORTAL',
                ($mode === 'publish' ? 'Memublikasikan' : 'Menyimpan') . " perubahan visual portal {$validated['nama_desa']}",
                $portal->tenant_id
            );

            $message = $mode === 'publish'
                ? 'Perubahan berhasil disimpan dan dipublikasikan ke Portal Publik.'
                : 'Perubahan berhasil disimpan ke database.';

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'mode' => $mode,
                    'message' => $message,
                    'logo_url' => $portal->logo_url,
                    'logo_original_url' => $portal->logo_original_url,
                    'tentang_gambar_url' => $portal->tentang_gambar ? $portal->tentang_gambar_url : null,
                    'sambutan_foto_url' => $portal->sambutan_foto ? asset('storage/' . ltrim($portal->sambutan_foto, '/')) : null,
                    'sambutan_foto_original_url' => $portal->sambutan_foto_original ? asset('storage/' . ltrim($portal->sambutan_foto_original, '/')) : null,
                    'hero_slides' => $portal->getHeroSlides(),
                    'map_config' => $portal->getMapConfig(),
                ]);
            }

            $editorPage = $request->input('_page', 'portal') === 'profil' ? 'profil' : 'portal';

            return redirect()
                ->route('admin.portal_setting.edit', ['page' => $editorPage])
                ->with('success', $message);
        }

        if ($section === 'beranda') {
            $validated = $request->validate([
                'nama_desa'           => 'required|string|max:150',
                'hero_judul'          => 'required|string|max:255',
                'hero_deskripsi'      => 'nullable|string|max:1000',
                'hero_images'         => 'nullable|array|max:6',
                'hero_images.*'       => 'image|mimes:png,jpg,jpeg,webp|max:4096',
                'hapus_hero_images'   => 'nullable|array',
                'sambutan_judul'      => 'nullable|string|max:255',
                'sambutan_kutipan'    => 'nullable|string|max:1000',
                'sambutan_isi'        => 'nullable|string|max:5000',
                'sambutan_foto'       => 'nullable|image|mimes:png,jpg,jpeg,webp|max:3072',
                'hapus_sambutan_foto' => 'nullable|boolean',
                'pengumuman_label'    => 'nullable|string|max:60',
                'pengumuman_judul'    => 'nullable|string|max:255',
                'pengumuman_hari'     => 'nullable|string|max:150',
                'pengumuman_waktu'    => 'nullable|string|max:150',
                'pengumuman_catatan'  => 'nullable|string|max:1000',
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
            $sambutanFotoOriginal = $portal->sambutan_foto_original;
            if ($request->boolean('hapus_sambutan_foto')) {
                if ($sambutanFoto) {
                    Storage::disk('public')->delete($sambutanFoto);
                    $sambutanFoto = null;
                }
                if ($sambutanFotoOriginal) {
                    Storage::disk('public')->delete($sambutanFotoOriginal);
                    $sambutanFotoOriginal = null;
                }
            }
            if ($request->hasFile('sambutan_foto_original')) {
                if ($sambutanFotoOriginal) {
                    Storage::disk('public')->delete($sambutanFotoOriginal);
                }
                $sambutanFotoOriginal = $request->file('sambutan_foto_original')->store('portal/sambutan/originals', 'public');
            }
            if ($request->hasFile('sambutan_foto')) {
                if ($sambutanFoto) {
                    Storage::disk('public')->delete($sambutanFoto);
                }
                $sambutanFoto = $request->file('sambutan_foto')->store('portal/sambutan', 'public');
                // Jika admin mengunggah langsung tanpa sambutan_foto_original baru dan belum punya cadangan, simpan sebagai cadangan awal
                if (!$request->hasFile('sambutan_foto_original') && empty($sambutanFotoOriginal)) {
                    $ext = $request->file('sambutan_foto')->getClientOriginalExtension() ?: 'png';
                    $backupPath = 'portal/sambutan/originals/' . pathinfo($sambutanFoto, PATHINFO_FILENAME) . '.' . $ext;
                    Storage::disk('public')->copy($sambutanFoto, $backupPath);
                    $sambutanFotoOriginal = $backupPath;
                }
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
                ->route('admin.portal_setting.edit', ['tab' => 'beranda'])
                ->with('success', 'Pengaturan Beranda, Hero, Kata Sambutan & Pengumuman berhasil disimpan.');
        }

        if ($section === 'layanan') {
            $validated = $request->validate([
                'cara_judul'           => 'nullable|string|max:255',
                'cara_langkah'         => 'nullable|array',
                'cara_langkah.*.title' => 'nullable|string|max:100',
                'cara_langkah.*.desc'  => 'nullable|string|max:300',
                'layanan_judul'        => 'required|string|max:255',
                'layanan_subjudul'     => 'nullable|string|max:500',
                'footer_nama'          => 'required|string|max:255',
                'footer_alamat'        => 'nullable|string|max:255',
                'footer_copyright'     => 'nullable|string|max:255',
            ]);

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
                'cara_aktif'       => $request->boolean('cara_aktif'),
                'cara_judul'       => $validated['cara_judul'] ?: $defaults['cara_judul'],
                'cara_langkah'     => $caraLangkah,
                'layanan_aktif'    => $request->boolean('layanan_aktif'),
                'layanan_judul'    => $validated['layanan_judul'],
                'layanan_subjudul' => $validated['layanan_subjudul'] ?? null,
                'footer_aktif'     => $request->boolean('footer_aktif'),
                'footer_nama'      => $validated['footer_nama'],
                'footer_alamat'    => $validated['footer_alamat'] ?? null,
                'footer_copyright' => $validated['footer_copyright'] ?? null,
            ]);

            return redirect()
                ->route('admin.portal_setting.edit', ['tab' => 'layanan'])
                ->with('success', 'Pengaturan Layanan Surat & Footer berhasil disimpan.');
        }

        if ($section === 'struktur') {
            $validated = $request->validate([
                'struktur_label'    => 'nullable|string|max:80',
                'struktur_judul'    => 'required|string|max:255',
                'struktur_subjudul' => 'nullable|string|max:1000',
            ]);

            $portal->update([
                'struktur_aktif'    => $request->boolean('struktur_aktif'),
                'struktur_label'    => ($validated['struktur_label'] ?? null) ?: $defaults['struktur_label'],
                'struktur_judul'    => $validated['struktur_judul'],
                'struktur_subjudul' => $validated['struktur_subjudul'] ?? null,
            ]);

            return redirect()
                ->route('admin.portal_setting.edit', ['tab' => 'modul'])
                ->with('success', 'Pengaturan tampilan Struktur Organisasi berhasil disimpan.');
        }

        if ($section === 'profil') {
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
                ->route('admin.portal_setting.edit', ['tab' => 'profil'])
                ->with('success', 'Informasi Profil Desa berhasil diperbarui.');
        }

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

        return redirect()->route('admin.portal_setting.edit', ['tab' => $activeTab ?: 'beranda'])
            ->with('success', 'Konfigurasi tampilan portal berhasil diperbarui.');
    }

    public function updateIndeks(Request $request)
    {
        $validated = $request->validate([
            'stunting_balita'       => 'required|integer|min:0',
            'stunting_kasus'        => 'required|integer|min:0',
            'stunting_cakupan_gizi' => 'required|integer|min:0|max:100',
            'bansos_blt_dd'         => 'required|integer|min:0',
            'bansos_pkh_bpnt'       => 'required|integer|min:0',
            'bansos_tersalur'       => 'required|integer|min:0|max:100',
            'idm_skor'              => 'required|numeric|min:0|max:1',
            'idm_status'            => 'required|string|max:60',
            'idm_iks'               => 'required|numeric|min:0|max:1',
            'idm_ike'               => 'required|numeric|min:0|max:1',
            'idm_ikl'               => 'required|numeric|min:0|max:1',
            'sdgs_skor'             => 'required|numeric|min:0|max:100',
            'sdgs_target_tercapai'  => 'required|integer|min:0|max:18',
            'sdgs_total_target'     => 'required|integer|min:1|max:18',
            'sdgs_prioritas'        => 'nullable|string|max:150',
        ]);

        $stat = DesaIndeksStat::current();
        $stat->update($validated);

        app(ControlSyncService::class)->logActivity(
            'DESA_UPDATE_INDEKS',
            "Memperbarui agregat Transparansi & Indeks Desa tahun {$stat->tahun}"
        );

        return redirect()
            ->route('admin.portal_setting.edit', ['tab' => 'modul'])
            ->with('success', "Data agregat Transparansi & Indeks Desa tahun {$stat->tahun} berhasil diperbarui.");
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

        $redirectTo = $request->input('_redirect_to');
        if (is_string($redirectTo) && str_starts_with($redirectTo, url('/'))) {
            return redirect()->to($redirectTo)
                ->with('success', 'Data perangkat desa dan akun login (' . $account->email . ') berhasil ditambahkan.');
        }

        return redirect()->to(route('admin.portal_setting.edit', ['tab' => 'modul']) . '#kelola-perangkat')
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

        $redirectTo = $request->input('_redirect_to');
        if (is_string($redirectTo) && str_starts_with($redirectTo, url('/'))) {
            return redirect()->to($redirectTo)
                ->with('success', 'Data perangkat desa berhasil diperbarui.');
        }

        return redirect()->to(route('admin.portal_setting.edit', ['tab' => 'modul']) . '#kelola-perangkat')
            ->with('success', 'Data perangkat desa berhasil diperbarui.');
    }

    public function destroyPerangkat(Request $request, int $id)
    {
        $perangkat = PerangkatDesa::findOrFail($id);
        $perangkat->users()->update(['id_perangkat' => null]);
        if ($perangkat->foto) {
            Storage::disk('public')->delete($perangkat->foto);
        }
        $perangkat->delete();

        $redirectTo = $request->input('_redirect_to');
        if (is_string($redirectTo) && str_starts_with($redirectTo, url('/'))) {
            return redirect()->to($redirectTo)
                ->with('success', 'Data perangkat desa berhasil dihapus.');
        }

        return redirect()->to(route('admin.portal_setting.edit', ['tab' => 'modul']) . '#kelola-perangkat')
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
