<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\JenisSurat;
use App\Models\LaporanDataKurang;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\PerangkatDesa;
use App\Models\TemplateSurat;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MockDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalDanPengajuanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_portal_and_petugas_login_pages_render(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('sticky-portal-navbar')
            ->assertSee('sticky top-0 z-50')
            ->assertSee('Sistem Informasi Layanan Desa')
            ->assertSee('Desa Digital')
            ->assertSee('href="#tentang-desa"', false)
            ->assertSee('href="#struktur-organisasi"', false)
            ->assertSee('href="#layanan-surat"', false)
            ->assertSee('href="#cara-pengajuan"', false)
            ->assertSee('Masuk');

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Masuk ke Layanan')
            ->assertDontSee('Portal Administrator Desa')
            ->assertDontSee('Database Admin');

        $this->get('/petugas')
            ->assertRedirect(route('login'));
    }

    public function test_guest_redirects_to_masyarakat_or_admin_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/pengajuan')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_pengajuan_summary_hierarchy_and_demo_family_data_render(): void
    {
        $this->seed(MockDemoSeeder::class);

        $resident = Penduduk::where('no_nik', '3201010101900001')->firstOrFail();

        $this->actingAs($resident->user)
            ->get('/pengajuan/create')
            ->assertOk()
            ->assertSee('Ringkasan Data Warga')
            ->assertSee('Data Diri & Keluarga Lengkap')
            ->assertSee('Anggota Keluarga')
            ->assertSee('4 Orang')
            ->assertSee('Nabila Pratama')
            ->assertSee('Raka Pratama')
            ->assertSee('3. Lampiran dan kirim');

        $this->get(route('warga.profil.index'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Informasi Keluarga (KK)')
            ->assertSee('Ananda Pratama')
            ->assertSee('Daftar Anggota Keluarga')
            ->assertSee('Laporkan data yang salah')
            ->assertSee('Ajukan Perbaikan Data');

        $application = PengajuanSurat::where('id_user', $resident->user->id_user)
            ->where('keperluan', 'like', '[DEMO]%')
            ->firstOrFail();

        $this->get(route('pengajuan.show', $application->id_pengajuan_surat))
            ->assertOk()
            ->assertSee('Detail Pengajuan Surat')
            ->assertSee('Informasi Pengajuan')
            ->assertSee('Proses Pengajuan')
            ->assertSee('Timeline Pengajuan')
            ->assertSee('Dokumen Lampiran')
            ->assertSee('Data lengkap pemohon dan persyaratan surat');

        $indexResponse = $this->get(route('pengajuan.index'))
            ->assertOk()
            ->assertSee('Ajukan Surat Baru')
            ->assertSee('Data diri warga')
            ->assertSee($resident->no_nik)
            ->assertSee($resident->no_kk)
            ->assertSee('Dokumen tambahan sesuai jenis surat')
            ->assertDontSee('surat-preview-button')
            ->assertSee('surat-preview-inline')
            ->assertSee('surat-preview-paper')
            ->assertSee('surat-requirements-list')
            ->assertSee('Riwayat Pengajuan Anda')
            ->assertSee('Status Pengajuan')
            ->assertSee('Lihat semua');
        $indexHtml = $indexResponse->getContent();
        $this->assertLessThan(
            strpos($indexHtml, 'id="surat-preview-inline"'),
            strpos($indexHtml, 'id="application-status-title"')
        );

        $jenisSurat = JenisSurat::where('kode_surat', 'SKD')->firstOrFail();
        $templateResponse = $this->get(route('pengajuan.template', ['jenisSuratId' => $jenisSurat->id_jenis_surat]))
            ->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('kode_surat', 'SKD')
            ->assertJsonPath('persyaratan', '3. Surat pengantar dari RT/RW setempat');
        $this->assertStringContainsString('{$nama}', $templateResponse->json('isi_surat'));

        $this->get(route('pengajuan.create', ['jenis_surat_id' => $jenisSurat->id_jenis_surat]))
            ->assertOk()
            ->assertSee(
                'value="' . $jenisSurat->id_jenis_surat . '" data-kode="' . strtoupper($jenisSurat->kode_surat) . '" selected',
                false
            );
    }

    public function test_profile_page_handles_unlinked_citizen_accounts(): void
    {
        $user = User::create([
            'name'     => 'Warga Belum Tertaut',
            'email'    => 'warga.belum.tertaut@desa.com',
            'password' => Hash::make('password123'),
            'role'     => 'masyarakat',
        ]);

        $this->actingAs($user)
            ->get(route('warga.profil.index'))
            ->assertOk()
            ->assertSee('Data warga belum tertaut')
            ->assertSee('Hubungi Admin Desa');

        $this->get(route('pengajuan.index'))
            ->assertOk()
            ->assertSee('Akun belum tertaut dengan data warga')
            ->assertDontSee('Data diri warga');
    }

    public function test_citizen_pin_verification_creation_and_login_flow(): void
    {
        $penduduk = Penduduk::create([
            'no_nik'            => '5201020304050001',
            'nama'              => 'Siti Aminah',
            'tempat_lahir'      => 'Dompu',
            'tgl_lahir'         => '1995-08-17',
            'jenis_kelamin'     => 'Perempuan',
            'agama'             => 'Islam',
            'status_perkawinan' => 'Belum Kawin',
            'pekerjaan'         => 'Wiraswasta',
            'dusun'             => 'Karombo',
            'desa'              => 'Karombo',
            'kecamatan'         => 'Pekat',
            'status_warga'      => 'Aktif',
        ]);

        // Step 1: verify identity with wrong DOB fails
        $this->post('/pin/verifikasi', [
            'nik'           => '5201020304050001',
            'tanggal_lahir' => '1990-01-01',
        ])->assertSessionHasErrors('nik');

        // Step 1: verify identity with matching no_nik and tgl_lahir succeeds
        $this->post('/pin/verifikasi', [
            'nik'           => '5201020304050001',
            'tanggal_lahir' => '1995-08-17',
        ])->assertRedirect(route('pin.create'));

        $this->get('/pin/buat')->assertStatus(200)->assertSee('Siti Aminah');

        // Weak PIN blocked
        $this->post('/pin/simpan', [
            'pin'              => '123456',
            'pin_confirmation' => '123456',
        ])->assertSessionHasErrors('pin');

        // Save valid PIN
        $this->post('/pin/simpan', [
            'pin'              => '482910',
            'pin_confirmation' => '482910',
        ])->assertRedirect(route('login.masyarakat'));

        $penduduk->refresh();
        $this->assertTrue(Hash::check('482910', $penduduk->pin));

        // Login with NIK + PIN auto-creates linked masyarakat user & opens /dashboard
        $this->post('/login/masyarakat', [
            'nik' => '5201020304050001',
            'pin' => '482910',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'id_penduduk' => $penduduk->id_penduduk,
            'role'        => 'masyarakat',
            'email'       => '5201020304050001@desa.com',
        ]);

        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Selamat Datang, Siti Aminah!')
            ->assertSee('5201020304050001')
            ->assertSee('Ajukan Surat Baru')
            ->assertSee('Aktivitas Pengajuan')
            ->assertSee('Pengumuman Desa')
            ->assertSee('Akses Layanan');
    }

    public function test_pindah_resident_and_wrong_pin_lockout_are_blocked(): void
    {
        Penduduk::create([
            'no_nik'       => '5201020304050002',
            'nama'         => 'Warga Pindah',
            'tgl_lahir'    => '1990-02-02',
            'status_warga' => 'Pindah',
            'pin'          => Hash::make('482910'),
        ]);

        $this->post('/login/masyarakat', [
            'nik' => '5201020304050002',
            'pin' => '482910',
        ])->assertSessionHasErrors('nik');

        $aktif = Penduduk::create([
            'no_nik'       => '5201020304050003',
            'nama'         => 'Warga Aktif',
            'tgl_lahir'    => '1991-03-03',
            'status_warga' => 'Aktif',
            'pin'          => Hash::make('482910'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login/masyarakat', [
                'nik' => '5201020304050003',
                'pin' => '999999',
            ])->assertSessionHasErrors('pin');
        }

        $aktif->refresh();
        $this->assertSame(5, $aktif->login_attempts);
        $this->assertNotNull($aktif->locked_until);

        // Even valid PIN is blocked while locked
        $this->post('/login/masyarakat', [
            'nik' => '5201020304050003',
            'pin' => '482910',
        ])->assertSessionHasErrors('pin');
    }

    public function test_eligibility_check_template_fetch_single_and_zip_store_and_perbaikan_update(): void
    {
        Storage::fake('public');

        $penduduk = Penduduk::create([
            'no_nik'            => '5201020304050004',
            'no_kk'             => '5201020304050001',
            'nama'              => 'Ahmad Fauzi',
            'tempat_lahir'      => 'Dompu',
            'tgl_lahir'         => '1992-05-10',
            'jenis_kelamin'     => 'Laki-laki',
            'agama'             => 'Islam',
            'status_perkawinan' => 'Kawin',
            'pekerjaan'         => 'Petani',
            'dusun'             => 'Karombo Barat',
            'desa'              => 'Karombo',
            'kecamatan'         => 'Pekat',
            'status_warga'      => 'Aktif',
        ]);

        $user = User::create([
            'name'        => $penduduk->nama,
            'email'       => '5201020304050004@desa.com',
            'password'    => bcrypt('secret'),
            'role'        => 'masyarakat',
            'id_penduduk' => $penduduk->id_penduduk,
        ]);

        $skd  = JenisSurat::where('kode_surat', 'SKD')->firstOrFail();
        $skbk = JenisSurat::where('kode_surat', 'SKBK')->firstOrFail();
        $skm  = JenisSurat::where('kode_surat', 'SKM')->firstOrFail();

        $this->actingAs($user);

        $this->get('/pengajuan/create')
            ->assertOk()
            ->assertSee('Preview Data Diri')
            ->assertSee('Data Diri (KTP)')
            ->assertSee('Kartu Keluarga')
            ->assertSee('preview-panel-kk', false)
            ->assertSee('Bukan Dokumen Resmi')
            ->assertSee('Anggota Keluarga')
            ->assertSee('Gol. Darah')
            ->assertSee('Dusun')
            ->assertSee('Karombo Barat')
            ->assertSee('Kecamatan')
            ->assertSee('Pekat')
            ->assertSee('preview-data-nama', false)
            ->assertSee('preview-data-no-kk', false)
            ->assertSee('upload-image-preview-dialog', false)
            ->assertSee('upload-image-preview-close', false)
            ->assertSee('5201020304050001')
            ->assertSee('Ahmad Fauzi');

        $storedKtp = UploadedFile::fake()->image('ktp.jpg')->store('pelengkapan-data', 'public');
        LaporanDataKurang::create([
            'id_user'           => $user->id_user,
            'id_penduduk'       => $penduduk->id_penduduk,
            'dokumen_pendukung' => [$storedKtp],
            'catatan_warga'     => 'Dokumen KTP untuk pelengkapan data.',
        ]);

        $uploadPage = $this->get('/pengajuan/create')
            ->assertOk()
            ->assertSee('Preview Dokumen Tersimpan')
            ->assertSee('selected-documents-section', false)
            ->assertSee('Dokumen yang dipilih', false)
            ->assertSee('id="data-fields" disabled', false)
            ->assertSee('id="submit-fields" disabled', false)
            ->assertSee('role="button" tabindex="-1" aria-disabled="true"', false)
            ->assertSee('data-existing-image-preview', false)
            ->assertSee(Storage::disk('public')->url($storedKtp), false);
        $uploadMarkup = $uploadPage->getContent();
        self::assertLessThan(
            strpos($uploadMarkup, 'id="upload-area"'),
            strpos($uploadMarkup, 'Preview Dokumen Tersimpan')
        );
        self::assertLessThan(
            strpos($uploadMarkup, 'id="upload-area"'),
            strpos($uploadMarkup, 'id="jenis-surat-select"')
        );

        // Check SKD valid (address derived from dusun/desa/kecamatan fallback)
        $this->getJson("/pengajuan/check/{$skd->id_jenis_surat}")
            ->assertStatus(200)
            ->assertJson(['valid' => true, 'kode_surat' => 'SKD']);

        // Check SKBK invalid because status_perkawinan = Kawin
        $this->getJson("/pengajuan/check/{$skbk->id_jenis_surat}")
            ->assertStatus(200)
            ->assertJson(['valid' => false, 'kode_surat' => 'SKBK']);

        // Check template endpoint when active template exists
        TemplateSurat::where('id_jenis_surat', $skd->id_jenis_surat)
            ->where('status', 'Aktif')
            ->firstOrFail()
            ->update([
            'judul_surat'    => 'SURAT KETERANGAN DOMISILI',
            'isi_pembuka'    => 'Yang bertanda tangan di bawah ini menerangkan bahwa {$nama} ...',
            'isi_penutup'    => 'Demikian untuk {$keperluan}.',
            'persyaratan'    => "Fotokopi KTP dan KK\nSurat pengantar RT",
        ]);

        $this->getJson("/pengajuan/template/{$skd->id_jenis_surat}")
            ->assertStatus(200)
            ->assertJson([
                'found'       => true,
                'judul_surat' => 'SURAT KETERANGAN DOMISILI',
                'persyaratan' => 'Surat pengantar RT',
            ]);

        // Server-side block on ineligible SKBK submit
        $this->post('/pengajuan', [
            'id_jenis_surat'   => $skbk->id_jenis_surat,
            'keperluan'        => 'Keperluan nikah',
            'nik'              => '5201020304050004',
            'no_kk'            => '5201020304050001',
            'file_persyaratan' => [UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf')],
        ])->assertRedirect()->assertSessionHas('error');

        $this->post('/pengajuan', [
            'id_jenis_surat' => $skd->id_jenis_surat,
            'keperluan'      => 'Persyaratan melamar kerja',
            'nik'            => '5201020304050004',
            'no_kk'          => '5201020304050001',
        ])->assertSessionHasErrors('file_persyaratan');

        // Store valid single-file SKD submission
        $this->post('/pengajuan', [
            'id_jenis_surat'   => $skd->id_jenis_surat,
            'keperluan'        => 'Persyaratan melamar kerja di Dompu',
            'nama'             => 'Ahmad Fauzi',
            'nik'              => '5201020304050004',
            'no_kk'            => '5201020304050001',
            'file_persyaratan' => [UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf')],
        ])->assertRedirect(route('pengajuan.index'));

        $pengajuan = PengajuanSurat::where('id_user', $user->id_user)->firstOrFail();
        $this->assertSame($penduduk->id_penduduk, $pengajuan->id_penduduk);
        $this->assertSame('Menunggu', $pengajuan->status);
        Storage::disk('public')->assertExists($pengajuan->file_persyaratan);

        TemplateSurat::where('id_jenis_surat', $skd->id_jenis_surat)
            ->update(['persyaratan' => "Fotokopi KTP\nFotokopi KK"]);
        $this->post('/pengajuan', [
            'id_jenis_surat' => $skd->id_jenis_surat,
            'keperluan'      => 'Pembaruan data domisili',
            'nik'            => '5201020304050004',
            'no_kk'          => '5201020304050001',
        ])->assertRedirect(route('pengajuan.index'));

        // Multi-file SKM bundles into .zip and records death + reporter metadata
        $this->post('/pengajuan', [
            'id_jenis_surat'    => $skm->id_jenis_surat,
            'keperluan'         => 'Urus akta kematian keluarga',
            'nama'              => 'Almarhum Budi',
            'nik'               => '5201020304050099',
            'no_kk'             => '5201020304050001',
            'kematian_hari'     => 'Senin',
            'kematian_tanggal'  => '2026-01-12',
            'kematian_tempat'   => 'RSUD Dompu',
            'kematian_penyebab' => 'Sakit',
            'kematian_jam'      => '10:00 WITA',
            'pelapor_hubungan'  => 'Anak',
            'file_persyaratan'  => [
                UploadedFile::fake()->image('rs.jpg'),
                UploadedFile::fake()->create('kk.pdf', 120, 'application/pdf'),
            ],
        ])->assertRedirect(route('pengajuan.index'));

        $skmPengajuan = PengajuanSurat::where('id_jenis_surat', $skm->id_jenis_surat)->latest('id_pengajuan_surat')->firstOrFail();
        $this->assertStringEndsWith('.zip', $skmPengajuan->file_persyaratan);
        $this->assertSame('Senin', $skmPengajuan->data_pemohon['kematian_hari']);
        $this->assertSame('Ahmad Fauzi', $skmPengajuan->data_pemohon['pelapor_nama']);
        $this->assertSame('5201020304050004', $skmPengajuan->data_pemohon['pelapor_nik']);

        // Cannot edit when status != Perbaikan
        $this->get("/pengajuan/{$pengajuan->id_pengajuan_surat}/edit")->assertStatus(404);

        // Admin requests Perbaikan -> citizen can edit and resubmit
        $pengajuan->update([
            'status'     => 'Perbaikan',
            'keterangan' => 'Mohon perjelas nama instansi tujuan.',
        ]);

        $this->get("/pengajuan/{$pengajuan->id_pengajuan_surat}/edit")
            ->assertStatus(200)
            ->assertSee('Mohon perjelas nama instansi tujuan.');

        $this->put("/pengajuan/{$pengajuan->id_pengajuan_surat}", [
            'id_jenis_surat' => $skd->id_jenis_surat,
            'keperluan'      => 'Persyaratan melamar kerja di PT Tambora Mandiri',
        ])->assertRedirect(route('pengajuan.index'));

        $pengajuan->refresh();
        $this->assertSame('Menunggu', $pengajuan->status);
        $this->assertNull($pengajuan->keterangan);
        $this->assertSame('Persyaratan melamar kerja di PT Tambora Mandiri', $pengajuan->keperluan);
    }

    public function test_admin_can_configure_portal_and_portal_services_follow_templates(): void
    {
        $admin = AdminUser::where('role', 'admin')->firstOrFail();

        // Initially seeded templates appear on portal; if deleted or inactive, they disappear from portal
        $skdTemplate = TemplateSurat::whereHas('jenisSurat', fn ($q) => $q->where('kode_surat', 'SKD'))->first();
        if (!$skdTemplate) {
            $skd = JenisSurat::where('kode_surat', 'SKD')->firstOrFail();
            $skdTemplate = TemplateSurat::create([
                'id_jenis_surat' => $skd->id_jenis_surat,
                'nama_surat'     => 'Surat Keterangan Domisili Uji',
                'judul_surat'    => 'SURAT KETERANGAN DOMISILI',
                'keterangan'     => 'Keterangan domisili portal.',
                'status'         => 'Aktif',
            ]);
        }
        $namaSkd = $skdTemplate->nama_surat ?: $skdTemplate->jenisSurat->nama_surat;

        $this->get('/')
            ->assertStatus(200)
            ->assertSee($namaSkd);

        // Deleting all templates removes all service cards from the portal
        TemplateSurat::query()->delete();

        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee($namaSkd)
            ->assertSee('Belum ada layanan surat yang tersedia saat ini.');

        // Create one active template and verify only that one appears on portal
        $sku = JenisSurat::where('kode_surat', 'SKU')->firstOrFail();
        $skuTemplate = TemplateSurat::create([
            'id_jenis_surat' => $sku->id_jenis_surat,
            'nama_surat'     => 'Surat Keterangan Usaha Khusus',
            'judul_surat'    => 'SURAT KETERANGAN USAHA',
            'keterangan'     => 'Khusus pelaku UMKM desa.',
            'status'         => 'Aktif',
        ]);

        // Admin updates portal configuration (pengumuman, layanan heading, footer)
        $this->actingAs($admin, 'admin')
            ->get(route('admin.portal_setting.edit'))
            ->assertStatus(200)
            ->assertSee('Konfigurasi Portal')
            ->assertSee('Surat Keterangan Usaha Khusus');

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.portal_setting.update'), [
                'nama_desa'          => 'Desa Karombo Baru',
                'hero_judul'         => 'Portal Layanan Mandiri',
                'hero_deskripsi'     => 'Deskripsi portal terbaru.',
                'pengumuman_aktif'   => '1',
                'pengumuman_label'   => 'INFO PENTING',
                'pengumuman_judul'   => 'Pelayanan Tutup Hari Libur Nasional',
                'pengumuman_hari'    => 'Senin - Kamis',
                'pengumuman_waktu'   => '08:00 - 14:00 WITA',
                'pengumuman_catatan' => 'Bawa KTP asli saat pengambilan surat.',
                'layanan_aktif'      => '1',
                'layanan_judul'      => 'Layanan Tersedia',
                'layanan_subjudul'   => 'Daftar template surat yang aktif saat ini',
                'footer_aktif'       => '1',
                'footer_nama'        => 'Pemerintah Desa Karombo Baru',
                'footer_alamat'      => 'Jl. Raya Karombo No. 99',
                'footer_copyright'   => 'Hak Cipta Pemerintah Desa Karombo Baru.',
            ])
            ->assertRedirect(route('admin.portal_setting.edit'));

        // Verify portal reflects edited announcement, dynamic template list, and footer
        auth()->logout();
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Portal Layanan Mandiri')
            ->assertSee('Desa Karombo Baru')
            ->assertSee('INFO PENTING')
            ->assertSee('Pelayanan Tutup Hari Libur Nasional')
            ->assertSee('Bawa KTP asli saat pengambilan surat.')
            ->assertSee('Layanan Tersedia')
            ->assertSee('Surat Keterangan Usaha Khusus')
            ->assertSee('Khusus pelaku UMKM desa.')
            ->assertSee('Pemerintah Desa Karombo Baru')
            ->assertSee('Jl. Raya Karombo No. 99');

        // Delete remaining template -> disappears again from portal
        $skuTemplate->delete();
        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('Surat Keterangan Usaha Khusus')
            ->assertDontSee('layanan-toggle-btn')
            ->assertSee('Belum ada layanan surat yang tersedia saat ini.');
    }

    public function test_layanan_cards_show_more_toggle_renders_dynamically(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200)
            ->assertSee('id="layanan-grid"', false)
            ->assertSee('id="layanan-toggle-btn"', false)
            ->assertSee('Lihat Lebih Banyak')
            ->assertSee('Lihat Lebih Sedikit');

        // Seeded active templates > 3: first 3 are visible, remaining cards start hidden
        $html = $response->getContent();
        preg_match_all('/<div data-layanan-card class="([^"]*)"/', $html, $matches);
        $this->assertGreaterThan(3, count($matches[1]));
        for ($i = 0; $i < 3; $i++) {
            $this->assertStringNotContainsString('hidden ', $matches[1][$i]);
        }
        for ($i = 3; $i < count($matches[1]); $i++) {
            $this->assertStringContainsString('hidden ', $matches[1][$i]);
        }

        // When <= 3 active templates exist, toggle button should not appear
        $keepIds = TemplateSurat::where('status', 'Aktif')
            ->orderBy('id_template_surat')
            ->limit(3)
            ->pluck('id_template_surat');
        TemplateSurat::whereNotIn('id_template_surat', $keepIds)->delete();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('id="layanan-grid"', false)
            ->assertDontSee('id="layanan-toggle-btn"', false);
    }

    public function test_struktur_organisasi_pemerintah_desa_renders_with_hierarchy_and_placeholders(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200)
            ->assertSee('id="struktur-organisasi"', false)
            ->assertSee('Struktur Organisasi Pemerintah Desa')
            ->assertSee('Kepala Desa')
            ->assertSee('Sekretaris Desa')
            ->assertSee('Staf Desa')
            ->assertSee('Nama belum diisi')
            ->assertSee('Tentang Desa')
            ->assertSee('Lorem ipsum dolor sit amet')
            ->assertSeeInOrder([
                'Tentang Desa',
                'Struktur Organisasi Pemerintah Desa',
                'Jenis Layanan Surat',
                'Cara Pengajuan Surat',
            ]);

        // When an official name is saved in perangkat_desas, it renders dynamically on the portal
        PerangkatDesa::where('jabatan', 'Kepala Desa')->update([
            'nama_pegawai' => 'H. Ahmad Yani',
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('H. Ahmad Yani');
    }

    public function test_admin_can_manage_tentang_desa_cara_pengajuan_and_perangkat_desa(): void
    {
        Storage::fake('public');
        $admin = AdminUser::where('email', 'admin@desa.com')->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.portal_setting.edit'))
            ->assertStatus(200)
            ->assertSee('Seksi Tentang Desa')
            ->assertSee('Seksi Struktur Organisasi Pemerintah Desa')
            ->assertSee('Seksi Cara Pengajuan Surat')
            ->assertSee('Kelola Perangkat Desa (Struktur Organisasi)');

        // Update Tentang Desa, Struktur heading, and Cara Pengajuan steps with custom image
        $this->actingAs($admin, 'admin')
            ->patch(route('admin.portal_setting.update'), [
                'nama_desa'            => 'Desa Digital',
                'hero_judul'           => 'Sistem Informasi Layanan Desa',
                'hero_deskripsi'       => 'Deskripsi portal terbaru.',
                'tentang_present'      => '1',
                'tentang_aktif'        => '1',
                'tentang_label'        => 'Sejarah Singkat',
                'tentang_judul'        => 'Profil Desa Digital',
                'tentang_konten_kiri'  => 'Paragraf kiri profil desa resmi.',
                'tentang_konten_kanan' => 'Paragraf kanan visi misi desa.',
                'tentang_gambar'       => UploadedFile::fake()->image('desa.jpg'),
                'struktur_present'     => '1',
                'struktur_aktif'       => '1',
                'struktur_label'       => 'Susunan Pejabat',
                'struktur_judul'       => 'Perangkat Pemerintah Desa',
                'struktur_subjudul'    => 'Subjudul struktur desa terbaru.',
                'layanan_aktif'        => '1',
                'layanan_judul'        => 'Jenis Layanan Surat',
                'cara_present'         => '1',
                'cara_aktif'           => '1',
                'cara_judul'           => 'Alur Pengajuan Online',
                'cara_langkah'         => [
                    ['title' => 'Cek Data NIK', 'desc' => 'Pastikan NIK aktif di sistem desa.'],
                    ['title' => 'Masuk Akun', 'desc' => 'Login memakai NIK dan PIN.'],
                    ['title' => 'Isi Formulir', 'desc' => 'Lengkapi berkas pengajuan surat.'],
                    ['title' => 'Ambil Surat', 'desc' => 'Unduh dokumen ber-QR resmi.'],
                ],
                'footer_aktif'         => '1',
                'footer_nama'          => 'Kantor Desa Digital',
            ])
            ->assertRedirect(route('admin.portal_setting.edit'));

        // Add & update a Perangkat Desa with photo
        $this->actingAs($admin, 'admin')
            ->post(route('admin.portal_setting.perangkat.store'), [
                'kelompok'     => PerangkatDesa::KELOMPOK_STAF,
                'jabatan'      => 'Staf Pelayanan Tambahan',
                'wilayah'      => null,
                'nama_pegawai' => 'Budi Santoso',
                'nipd'         => '1988010101',
                'urutan'       => 8,
                'aktif'        => '1',
                'foto'         => UploadedFile::fake()->image('staf.jpg'),
            ])
            ->assertRedirect(route('admin.portal_setting.edit') . '#kelola-perangkat');

        $newPerangkat = PerangkatDesa::where('jabatan', 'Staf Pelayanan Tambahan')->firstOrFail();
        $this->assertNotNull($newPerangkat->foto);

        auth()->logout();
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Sejarah Singkat')
            ->assertSee('Profil Desa Digital')
            ->assertSee('Paragraf kiri profil desa resmi.')
            ->assertSee('Paragraf kanan visi misi desa.')
            ->assertSee('Susunan Pejabat')
            ->assertSee('Perangkat Pemerintah Desa')
            ->assertSee('Alur Pengajuan Online')
            ->assertSee('Cek Data NIK')
            ->assertSee('Staf Pelayanan Tambahan')
            ->assertSee('Budi Santoso')
            ->assertSee('NIPD. 1988010101');

        // Delete created perangkat
        $this->actingAs($admin, 'admin')
            ->delete(route('admin.portal_setting.perangkat.destroy', $newPerangkat->id_perangkat))
            ->assertRedirect(route('admin.portal_setting.edit') . '#kelola-perangkat');

        $this->assertDatabaseMissing('perangkat_desas', ['id_perangkat' => $newPerangkat->id_perangkat]);
    }
}
