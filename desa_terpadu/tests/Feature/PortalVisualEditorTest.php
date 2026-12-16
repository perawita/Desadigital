<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\PortalSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalVisualEditorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_open_wysiwyg_editor_for_portal_publik_and_profil_desa(): void
    {
        $admin = AdminUser::where('email', 'admin@desa.com')->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.portal_setting.edit', ['page' => 'portal']))
            ->assertStatus(200)
            ->assertSee('id="sidebar"', false)
            ->assertSee('Visual Website Editor (WYSIWYG)')
            ->assertSee('Mode Edit')
            ->assertSee('Preview')
            ->assertSee('Simpan Perubahan')
            ->assertSee('Publikasikan')
            ->assertSee('Batal')
            ->assertSee('Seksi Tentang Desa')
            ->assertSee('Seksi Struktur Organisasi Pemerintah Desa')
            ->assertSee('Seksi Cara Pengajuan Surat')
            ->assertSee('Kelola Perangkat Desa (Struktur Organisasi)');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.portal_setting.edit', ['page' => 'profil']))
            ->assertStatus(200)
            ->assertSee('id="sidebar"', false)
            ->assertSee('Visual Website Editor (WYSIWYG)')
            ->assertSee('Statistik Kependudukan Desa')
            ->assertSee('Sejarah Desa');
    }

    public function test_admin_can_save_and_publish_wysiwyg_changes_to_database_and_public_portal(): void
    {
        Storage::fake('public');
        $admin = AdminUser::where('email', 'admin@desa.com')->firstOrFail();

        $response = $this->actingAs($admin, 'admin')
            ->patchJson(route('admin.portal_setting.update'), [
                '_section'              => 'wysiwyg',
                '_page'                 => 'portal',
                '_mode'                 => 'publish',
                'nama_desa'             => 'Desa Karombo Visual',
                'logo_desa'             => UploadedFile::fake()->image('logo.png'),
                'hero_judul'            => 'Portal Layanan Digital Karombo',
                'hero_deskripsi'        => 'Ajukan surat dari rumah secara real-time.',
                'hero_cta_text'         => 'Buat Surat Sekarang',
                'hero_cta_url'          => '/login',
                'pengumuman_aktif'      => '1',
                'pengumuman_label'      => 'INFO RESMI',
                'pengumuman_judul'      => 'Pelayanan Cepat 24 Jam',
                'sambutan_aktif'        => '1',
                'sambutan_judul'        => 'Sambutan Kepala Desa Baru',
                'sambutan_kutipan'      => 'Melayani warga dengan sepenuh hati.',
                'sambutan_isi'          => 'Paragraf sambutan terbaru dari editor visual.',
                'tentang_aktif'         => '1',
                'tentang_label'         => 'Tentang Kami',
                'tentang_judul'         => 'Mengenal Desa Karombo Visual',
                'tentang_konten_kiri'   => 'Konten pembuka profil terbaru.',
                'tentang_konten_kanan'  => 'Konten lanjutan profil terbaru.',
                'sejarah_aktif'         => '1',
                'sejarah_judul'         => 'Sejarah Terpadu Karombo',
                'sejarah_konten'        => 'Narasi sejarah terbaru dari WYSIWYG.',
                'visi_misi_aktif'       => '1',
                'visi'                  => 'Menjadi desa digital terdepan.',
                'misi'                  => "1. Digitalisasi layanan surat.\n2. Penguatan ekonomi warga.",
                'geografis_aktif'       => '1',
                'geografis_judul'       => 'Wilayah Geografis Karombo',
                'geografis_luas'        => '± 520 Ha',
                'potensi_aktif'         => '1',
                'potensi_judul'         => 'Potensi Alam & Kopi',
                'perekonomian_aktif'    => '1',
                'perekonomian_judul'    => 'Ekonomi Kreatif Warga',
                'struktur_aktif'        => '1',
                'struktur_judul'        => 'Struktur Pemerintahan Karombo',
                'cara_aktif'            => '1',
                'cara_judul'            => 'Langkah Mudah Urus Surat',
                'layanan_aktif'         => '1',
                'layanan_judul'         => 'Katalog Layanan Surat Desa',
                'footer_aktif'          => '1',
                'footer_nama'           => 'Pemerintah Desa Karombo Visual',
                'footer_alamat'         => 'Jl. Merdeka No. 1 Karombo',
                'footer_copyright'      => 'Hak Cipta Desa Karombo Visual.',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'ok'   => true,
                'mode' => 'publish',
            ]);

        $portal = PortalSetting::firstOrFail();
        $this->assertSame('Desa Karombo Visual', $portal->nama_desa);
        $this->assertNotNull($portal->logo_desa);
        $this->assertSame('Buat Surat Sekarang', $portal->hero_cta_text);
        $this->assertSame('Menjadi desa digital terdepan.', $portal->visi);

        auth()->logout();
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Portal Layanan Digital Karombo')
            ->assertSee('Buat Surat Sekarang')
            ->assertSee('Menjadi desa digital terdepan.')
            ->assertSee('Pemerintah Desa Karombo Visual');

        $this->get('/profil-desa')
            ->assertStatus(200)
            ->assertSee('Desa Karombo Visual')
            ->assertSee('Mengenal Desa Karombo Visual')
            ->assertSee('Sejarah Terpadu Karombo');
    }

    public function test_admin_operator_content_modules_render_visual_editors_with_sidebar(): void
    {
        $admin = AdminUser::where('email', 'admin@desa.com')->firstOrFail();

        \App\Models\MadingDesa::create([
            'judul'          => "Rapat Warga 'Karombo'",
            'kategori'       => 'Pengumuman',
            'konten'         => 'Detail rapat warga desa.',
            'tanggal_terbit' => now()->toDateString(),
            'is_published'   => false,
        ]);

        \App\Models\Umkm::create([
            'nama_usaha'     => "Warung Kopi 'Makmur'",
            'kategori'       => 'Kuliner',
            'pemilik_nama'   => 'Pak Budi',
            'pemilik_nik'    => '5201010101010001',
            'lokasi'         => 'Dusun Tengah',
            'kontak_penjual' => '08123456789',
            'produk'         => [['nama' => 'Kopi Bubuk', 'harga' => 'Rp 25.000', 'deskripsi' => 'Asli Karombo']],
            'is_published'   => false,
        ]);

        \App\Models\Pariwisata::create([
            'nama_wisata'      => "Bukit 'Panorama' Indah",
            'kategori'         => 'Wisata Alam',
            'pengelola_nama'   => 'Pokdarwis Karombo',
            'pengelola_nik'    => '5201010101010002',
            'lokasi'           => 'Puncak Karombo',
            'kontak_pengelola' => '081299998888',
            'jam_buka'         => '07:00 - 17:00',
            'harga_tiket'      => 'Rp 5.000',
            'is_published'     => true,
        ]);

        \App\Models\KontakDarurat::create([
            'kategori'      => 'babinsa',
            'nama_instansi' => 'Pos Babinsa Karombo',
            'nomor_telepon' => '081111222333',
            'is_published'  => false,
        ]);

        $pages = [
            [route('operator.mading.index'), 'Mading Desa', '+ Tambah Mading', "Rapat Warga 'Karombo'"],
            [route('operator.umkm.index'), 'UMKM Desa', '+ Tambah UMKM', "Warung Kopi 'Makmur'"],
            [route('operator.pariwisata.index'), 'Pariwisata Desa', '+ Tambah Pariwisata', "Bukit 'Panorama' Indah"],
            [route('operator.kontak_darurat.index'), 'Kontak Darurat', '+ Tambah Kontak Darurat', 'Pos Babinsa Karombo'],
        ];

        foreach ($pages as [$url, $title, $addLabel, $itemTitle]) {
            $this->actingAs($admin, 'admin')
                ->get($url)
                ->assertStatus(200)
                ->assertSee('id="sidebar"', false)
                ->assertSee('Editor Visual Konten')
                ->assertSee($title)
                ->assertSee('Mode Edit')
                ->assertSee('Preview')
                ->assertSee($addLabel)
                ->assertSee($itemTitle)
                ->assertSee('✎ Edit');
        }
    }

    public function test_admin_ai_portrait_studio_ui_and_original_photo_backup_work_cleanly(): void
    {
        Storage::fake('public');
        $admin = AdminUser::where('email', 'admin@desa.com')->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.portal_setting.edit', ['page' => 'portal']))
            ->assertStatus(200)
            ->assertSee('id="ai-portrait-modal"', false)
            ->assertSee('Gunakan Hasil Foto')
            ->assertSee('Upload Ulang')
            ->assertSee('Sesuaikan Crop')
            ->assertSee('Batalkan')
            ->assertSee('ai-portrait-studio');

        // Unggah foto hasil AI (PNG transparan) + foto asli cadangan
        $res1 = $this->actingAs($admin, 'admin')
            ->patchJson(route('admin.portal_setting.update'), [
                '_section'               => 'wysiwyg',
                '_page'                  => 'portal',
                '_mode'                  => 'publish',
                'nama_desa'              => 'Desa Karombo',
                'hero_judul'             => 'Sistem Informasi Layanan Desa',
                'sambutan_aktif'         => '1',
                'sambutan_foto'          => UploadedFile::fake()->image('kades-portrait.png', 800, 1000),
                'sambutan_foto_original' => UploadedFile::fake()->image('kades-fullbody.jpg', 1200, 1800),
            ]);

        $res1->assertStatus(200)->assertJson(['ok' => true]);

        $portal = PortalSetting::firstOrFail();
        $this->assertNotNull($portal->sambutan_foto);
        $this->assertNotNull($portal->sambutan_foto_original);
        $this->assertNotSame($portal->sambutan_foto, $portal->sambutan_foto_original);
        Storage::disk('public')->assertExists($portal->sambutan_foto);
        Storage::disk('public')->assertExists($portal->sambutan_foto_original);

        $firstOriginalPath = $portal->sambutan_foto_original;

        // Proses ulang / sesuaikan crop hanya mengunggah sambutan_foto baru: foto asli cadangan tetap utuh
        $res2 = $this->actingAs($admin, 'admin')
            ->patchJson(route('admin.portal_setting.update'), [
                '_section'       => 'wysiwyg',
                '_page'          => 'portal',
                '_mode'          => 'save',
                'nama_desa'      => 'Desa Karombo',
                'hero_judul'     => 'Sistem Informasi Layanan Desa',
                'sambutan_aktif' => '1',
                'sambutan_foto'  => UploadedFile::fake()->image('kades-portrait-recrop.png', 800, 1000),
            ]);

        $res2->assertStatus(200)->assertJson(['ok' => true]);
        $portal->refresh();
        $this->assertSame($firstOriginalPath, $portal->sambutan_foto_original);
        Storage::disk('public')->assertExists($portal->sambutan_foto_original);
        Storage::disk('public')->assertExists($portal->sambutan_foto);

        // Tombol "Proses Ulang Asli" muncul saat foto asli cadangan tersedia
        $this->actingAs($admin, 'admin')
            ->get(route('admin.portal_setting.edit', ['page' => 'portal']))
            ->assertStatus(200)
            ->assertSee('Proses Ulang Asli');
    }

    public function test_ai_logo_modal_and_global_logo_synchronization_across_all_roles_and_pages(): void
    {
        Storage::fake('public');
        $admin = AdminUser::where('email', 'admin@desa.com')->firstOrFail();

        // Pastikan modal AI Logo & tombolnya tersedia di editor Admin
        $this->actingAs($admin, 'admin')
            ->get(route('admin.portal_setting.edit', ['page' => 'portal']))
            ->assertStatus(200)
            ->assertSee('id="ai-logo-modal"', false)
            ->assertSee('Gunakan Logo')
            ->assertSee('Upload Ulang')
            ->assertSee('Batalkan')
            ->assertSee('Preview pada Background Terang')
            ->assertSee('Preview pada Background Gelap');

        // 1. Admin mengunggah logo PNG hasil AI + cadangan logo asli
        $this->actingAs($admin, 'admin')
            ->patchJson(route('admin.portal_setting.update'), [
                '_section'           => 'wysiwyg',
                '_page'              => 'portal',
                '_mode'              => 'publish',
                'nama_desa'          => 'Desa Karombo',
                'hero_judul'         => 'Sistem Informasi Layanan Desa',
                'logo_desa'          => UploadedFile::fake()->image('logo-clean.png', 512, 512),
                'logo_desa_original' => UploadedFile::fake()->image('logo-raw.jpg', 800, 800),
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $portal = PortalSetting::firstOrFail();
        $this->assertNotNull($portal->logo_desa);
        $this->assertNotNull($portal->logo_desa_original);
        Storage::disk('public')->assertExists($portal->logo_desa);
        Storage::disk('public')->assertExists($portal->logo_desa_original);

        $firstLogoUrl = $portal->logo_url;
        $this->assertStringContainsString('?v=', (string) $firstLogoUrl);

        // 2. Verifikasi Portal Publik (Beranda, Profil Desa, Mading, Galeri) memakai logo global
        auth()->guard('admin')->logout();
        auth()->guard('web')->logout();
        foreach ([route('portal'), route('portal.desa'), route('portal.mading.index'), route('portal.galeri.index')] as $publicPage) {
            $this->get($publicPage)
                ->assertStatus(200)
                ->assertSee($firstLogoUrl, false);
        }

        // 3. Verifikasi Halaman Login Utama & PIN (login masyarakat diarahkan ke 1 pintu /login) memakai logo global
        $this->get(route('login.masyarakat'))->assertRedirect(route('login'));
        foreach ([route('login'), route('pin.verify-identity')] as $authPage) {
            $this->get($authPage)
                ->assertStatus(200)
                ->assertSee($firstLogoUrl, false);
        }

        // 4. Verifikasi Dashboard & Sidebar semua Role (Admin, Kades, Sekdes, Staf Desa, Warga)
        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee($firstLogoUrl, false);

        $kades = \App\Models\User::where('email', 'kades@desa.com')->firstOrFail();
        $this->actingAs($kades, 'web')
            ->get(route('kades.dashboard'))
            ->assertStatus(200)
            ->assertSee($firstLogoUrl, false);

        $sekdes = \App\Models\User::where('email', 'sekdes@desa.com')->firstOrFail();
        $this->actingAs($sekdes, 'web')
            ->get(route('sekdes.dashboard'))
            ->assertStatus(200)
            ->assertSee($firstLogoUrl, false);

        $staf = \App\Models\User::where('email', 'stafdesa@desa.com')->firstOrFail();
        $this->actingAs($staf, 'web')
            ->get(route('staf.dashboard'))
            ->assertStatus(200)
            ->assertSee($firstLogoUrl, false);

        $penduduk = \App\Models\Penduduk::create([
            'no_nik'       => '5201020304050888',
            'nama'         => 'Warga Uji Logo Global',
            'tempat_lahir' => 'Dompu',
            'tgl_lahir'    => '1994-03-10',
            'dusun'        => 'Karombo',
            'status_warga' => 'Aktif',
        ]);
        $warga = \App\Models\User::create([
            'name'        => 'Warga Uji Logo Global',
            'email'       => 'warga.logo@desa.test',
            'password'    => \Illuminate\Support\Facades\Hash::make('secret123'),
            'role'        => 'masyarakat',
            'id_penduduk' => $penduduk->id_penduduk,
        ]);
        $this->actingAs($warga, 'web')
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee($firstLogoUrl, false);

        // 5. Ganti logo baru -> cache-buster berubah & seluruh role langsung memakai logo baru
        $this->actingAs($admin, 'admin')
            ->patchJson(route('admin.portal_setting.update'), [
                '_section'   => 'wysiwyg',
                '_page'      => 'portal',
                '_mode'      => 'publish',
                'nama_desa'  => 'Desa Karombo',
                'hero_judul' => 'Sistem Informasi Layanan Desa',
                'logo_desa'  => UploadedFile::fake()->image('logo-v2.png', 512, 512),
            ])
            ->assertStatus(200);

        $portal->refresh();
        $secondLogoUrl = $portal->logo_url;
        $this->assertNotSame($firstLogoUrl, $secondLogoUrl);

        $this->actingAs($kades, 'web')
            ->get(route('kades.dashboard'))
            ->assertStatus(200)
            ->assertSee($secondLogoUrl, false)
            ->assertDontSee($firstLogoUrl, false);

        $this->actingAs($warga, 'web')
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee($secondLogoUrl, false)
            ->assertDontSee($firstLogoUrl, false);
    }

    public function test_admin_can_edit_hero_banners_for_mading_umkm_pariwisata_and_kontak_darurat(): void
    {
        $admin = AdminUser::where('email', 'admin@desa.com')->firstOrFail();

        $modules = [
            'mading' => [
                'adminRoute'   => route('operator.mading.index'),
                'publicRoute'  => route('portal.mading.index'),
                'eyebrow'      => 'Mading Terkini',
                'title'        => 'Papan Mading Karombo Baru',
                'description'  => 'Semua pengumuman desa diperbarui real-time.',
                'aside_title'  => 'Buka Galeri Foto',
                'wall_title'   => 'Berita & Pengumuman Utama',
            ],
            'umkm' => [
                'adminRoute'   => route('operator.umkm.index'),
                'publicRoute'  => route('portal.umkm.index'),
                'eyebrow'      => 'Produk Lokal',
                'title'        => 'Katalog UMKM Karombo Jaya',
                'description'  => 'Dukung produk kerajinan & kuliner asli warga.',
                'aside_title'  => 'Jelajah Wisata',
                'wall_title'   => '',
            ],
            'pariwisata' => [
                'adminRoute'   => route('operator.pariwisata.index'),
                'publicRoute'  => route('portal.pariwisata.index'),
                'eyebrow'      => 'Destinasi Alam',
                'title'        => 'Pesona Wisata Karombo',
                'description'  => 'Nikmati panorama pegunungan dan budaya desa.',
                'aside_title'  => 'Lihat Produk UMKM',
                'wall_title'   => '',
            ],
            'kontak_darurat' => [
                'adminRoute'   => route('operator.kontak_darurat.index'),
                'publicRoute'  => route('portal.kontak_darurat'),
                'eyebrow'      => 'Siaga 24 Jam Nonstop',
                'title'        => 'Nomor Darurat Desa Karombo',
                'description'  => 'Hubungi tim keamanan & medis desa kapan saja.',
                'aside_title'  => 'Hotline Nasional 24 Jam',
                'wall_title'   => '',
            ],
        ];

        foreach ($modules as $mod => $cfg) {
            // Editor menampilkan tombol Edit Banner & drawer #page-header-drawer
            $this->actingAs($admin, 'admin')
                ->get($cfg['adminRoute'])
                ->assertStatus(200)
                ->assertSee('id="page-header-drawer"', false)
                ->assertSee('✎ Banner');

            // Simpan perubahan banner melalui endpoint JSON
            $this->actingAs($admin, 'admin')
                ->patchJson(route('operator.page_header.update', $mod), [
                    'eyebrow'        => $cfg['eyebrow'],
                    'title'          => $cfg['title'],
                    'description'    => $cfg['description'],
                    'aside_title'    => $cfg['aside_title'],
                    'aside_subtitle' => 'Subjudul custom ' . $mod,
                    'wall_title'     => $cfg['wall_title'],
                    'wall_subtitle'  => 'Subjudul papan ' . $mod,
                ])
                ->assertStatus(200)
                ->assertJson(['ok' => true]);

            // Tampil pada editor visual Admin
            $this->actingAs($admin, 'admin')
                ->get($cfg['adminRoute'])
                ->assertStatus(200)
                ->assertSee($cfg['title'])
                ->assertSee($cfg['description'])
                ->assertSee($cfg['aside_title']);

            // Tampil langsung pada portal publik
            auth()->guard('admin')->logout();
            $pubResp = $this->get($cfg['publicRoute'])
                ->assertStatus(200)
                ->assertSee($cfg['title'])
                ->assertSee($cfg['description'])
                ->assertSee($cfg['aside_title']);

            if ($cfg['wall_title'] !== '') {
                $pubResp->assertSee($cfg['wall_title']);
            }
        }
    }

    public function test_admin_can_configure_satellite_map_coordinates_and_animation_settings(): void
    {
        $admin = AdminUser::where('email', 'admin@desa.com')->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.portal_setting.edit', ['page' => 'portal']))
            ->assertStatus(200)
            ->assertSee('Lokasi Kantor &amp; Peta Satelit', false)
            ->assertSee('peta_animasi_kecepatan')
            ->assertSee('cinematic-satellite-map');

        $this->actingAs($admin, 'admin')
            ->patchJson(route('admin.portal_setting.update'), [
                '_section'               => 'wysiwyg',
                '_page'                  => 'portal',
                '_mode'                  => 'publish',
                'nama_desa'              => 'Desa Karombo',
                'hero_judul'             => 'Sistem Informasi Layanan Desa',
                'geografis_aktif'        => '1',
                'lokasi_latitude'        => '-8.351234',
                'lokasi_longitude'       => '117.918765',
                'lokasi_nama'            => 'Kantor Desa Karombo Pusat',
                'lokasi_alamat'          => 'Jl. Raya Lintas Karombo Km 2',
                'peta_animasi_aktif'     => '1',
                'peta_animasi_kecepatan' => 'lambat',
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $portal = PortalSetting::firstOrFail();
        $cfg = $portal->getMapConfig();
        $this->assertEqualsWithDelta(-8.351234, $cfg['lat'], 0.0001);
        $this->assertEqualsWithDelta(117.918765, $cfg['lng'], 0.0001);
        $this->assertSame('Kantor Desa Karombo Pusat', $cfg['nama']);
        $this->assertTrue($cfg['animasi_aktif']);
        $this->assertSame('lambat', $cfg['kecepatan']);

        auth()->guard('admin')->logout();
        $this->get(route('portal'))
            ->assertStatus(200)
            ->assertSee('data-lat="-8.351234"', false)
            ->assertSee('data-lng="117.918765"', false)
            ->assertSee('Kantor Desa Karombo Pusat')
            ->assertSee('Jl. Raya Lintas Karombo Km 2')
            ->assertSee('Lihat Lokasi')
            ->assertSee('Petunjuk Arah');
    }
}
