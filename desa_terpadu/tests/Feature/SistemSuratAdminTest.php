<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\PerangkatDesa;
use App\Models\Surat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SistemSuratAdminTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $admin;
    private User $stafDesa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = AdminUser::where('email', 'admin@desa.com')->firstOrFail();
        $this->stafDesa = User::where('email', 'stafdesa@desa.com')->firstOrFail();
    }

    public function test_admin_can_access_all_karombo_master_pages(): void
    {
        $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.jenis_surat.index'))->assertOk()->assertSee('SKD');
        $this->actingAs($this->admin, 'admin')->get(route('admin.template_surat.index'))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.kop_surat.edit'))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.tanda_tangan.edit'))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.users.index'))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.pengajuan_surat.index'))->assertOk();
        $this->actingAs($this->admin, 'admin')->get(route('admin.laporan.index'))->assertOk();
    }

    public function test_admin_can_create_and_approve_letter_generating_pdf_and_qr_verification(): void
    {
        Storage::fake('public');

        $penduduk = Penduduk::create([
            'no_nik'            => '5201010101900099',
            'nama'              => 'Siti Aminah',
            'tempat_lahir'      => 'Dompu',
            'tgl_lahir'         => '1990-04-12',
            'jenis_kelamin'     => 'Perempuan',
            'status_perkawinan' => 'Kawin',
            'kewarganegaraan'   => 'WNI',
            'agama'             => 'Islam',
            'pekerjaan'         => 'Wiraswasta',
            'dusun'             => 'Karombo',
            'desa'              => 'Karombo',
            'kecamatan'         => 'Pekat',
            'alamat'            => 'Dusun Karombo, Desa Karombo, Kec. Pekat',
        ]);

        $jenisSkd = JenisSurat::where('kode_surat', 'SKD')->firstOrFail();

        $this->actingAs($this->admin, 'admin')->post(route('admin.pengajuan_surat.store'), [
            'id_penduduk'        => $penduduk->id_penduduk,
            'id_jenis_surat'     => $jenisSkd->id_jenis_surat,
            'nama'               => $penduduk->nama,
            'nik'                => $penduduk->no_nik,
            'tempat_lahir'       => $penduduk->tempat_lahir,
            'tanggal_lahir'      => '1990-04-12',
            'jenis_kelamin'      => $penduduk->jenis_kelamin,
            'status_perkawinan'  => $penduduk->status_perkawinan,
            'kewarganegaraan'    => $penduduk->kewarganegaraan,
            'agama'              => $penduduk->agama,
            'pekerjaan'          => $penduduk->pekerjaan,
            'alamat'             => $penduduk->alamat,
            'keperluan'          => 'Persyaratan Administrasi Bank',
            'terbitkan_langsung' => '1',
        ])->assertRedirect();

        $pengajuan = PengajuanSurat::firstOrFail();
        $this->assertSame('Disetujui', $pengajuan->status);

        $surat = Surat::where('id_pengajuan_surat', $pengajuan->id_pengajuan_surat)->firstOrFail();
        $this->assertStringContainsString('/Pem.DSK/', $surat->nomor_surat);
        Storage::disk('public')->assertExists($surat->file_pdf);

        $pdfBytes = Storage::disk('public')->get($surat->file_pdf);
        $this->assertStringStartsWith('%PDF-', $pdfBytes);

        // Halaman verifikasi publik QR code harus valid
        $this->get(route('verifikasi.surat', $surat->kode_verifikasi))
            ->assertOk()
            ->assertSee('Surat Terverifikasi')
            ->assertSee('Siti Aminah')
            ->assertSee($surat->nomor_surat);
    }

    public function test_laporan_cetak_and_excel_csv_output_match_karombo_reference(): void
    {
        $penduduk = Penduduk::create([
            'no_nik'        => '5201010505950003',
            'nama'          => 'Rahmat Hidayat',
            'tempat_lahir'  => 'Bima',
            'tgl_lahir'     => '1995-05-05',
            'jenis_kelamin' => 'Laki-laki',
            'agama'         => 'Islam',
            'pekerjaan'     => 'Petani',
            'alamat'        => 'Desa Karombo',
        ]);

        $jenis = JenisSurat::where('kode_surat', 'SKU')->firstOrFail();
        PengajuanSurat::create([
            'id_user'           => $this->admin->id_user,
            'id_penduduk'       => $penduduk->id_penduduk,
            'id_jenis_surat'    => $jenis->id_jenis_surat,
            'keperluan'         => 'Izin Usaha Dagang',
            'data_pemohon'      => ['nama' => 'Rahmat Hidayat', 'nik' => '5201010505950003'],
            'status'            => 'Menunggu',
            'tanggal_pengajuan' => now(),
        ]);

        $bulan = now()->month;
        $tahun = now()->year;

        // Verifikasi Cetak Laporan Print View
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.laporan.cetak', ['bulan' => $bulan, 'tahun' => $tahun]))
            ->assertOk()
            ->assertSee('Laporan Bulanan Pengajuan Surat')
            ->assertSee('Rahmat Hidayat')
            ->assertSee(str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) . '/LAP-SURAT/' . $tahun);

        // Verifikasi Ekspor Excel/CSV Laporan
        $csvResponse = $this->actingAs($this->admin, 'admin')
            ->get(route('admin.laporan.excel', ['bulan' => $bulan, 'tahun' => $tahun]));

        $csvResponse->assertOk();
        $csv = $csvResponse->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBFsep=;\n", $csv);
        $this->assertStringContainsString("No;\"Tanggal Pengajuan\";\"Nama Pemohon\";\"NIK Pemohon\";\"Jenis Surat\";Keperluan;Status", $csv);
        $this->assertStringContainsString("'5201010505950003", $csv);
        $this->assertStringContainsString('Rahmat Hidayat', $csv);
    }

    public function test_admin_login_skm_pdf_and_crud_master_surat(): void
    {
        Storage::fake('public');

        // Login flow Admin via Single Login 1 Pintu
        $this->post(route('login.post'), [
            'identifier' => 'admin@desa.com',
            'secret'     => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        // CRUD Jenis Surat & Template Surat oleh Staf Desa (Admin read-only)
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.jenis_surat.index'))
            ->assertOk()
            ->assertDontSee('Tambah Jenis Surat');

        $this->actingAs($this->stafDesa)
            ->get(route('staf.jenis_surat.create'))
            ->assertOk();

        $this->actingAs($this->stafDesa)->post(route('staf.jenis_surat.store'), [
            'kode_surat' => 'SK-TEST',
            'nama_surat' => 'Surat Keterangan Pengujian',
        ])->assertRedirect(route('staf.jenis_surat.index'));
        $this->assertDatabaseHas('jenis_surats', ['kode_surat' => 'SK-TEST']);

        $jenisBaru = JenisSurat::where('kode_surat', 'SK-TEST')->firstOrFail();

        $this->actingAs($this->stafDesa)->post(route('staf.template_surat.store'), [
            'nama_surat'     => 'Template Uji Staf',
            'judul_surat'    => 'SURAT UJI',
            'id_jenis_surat' => $jenisBaru->id_jenis_surat,
            'isi_pembuka'    => 'Dengan ini menerangkan bahwa:',
            'isi_penutup'    => 'Demikian surat uji ini.',
            'status'         => 'Aktif',
        ])->assertRedirect(route('staf.template_surat.index'));
        $this->assertDatabaseHas('template_surats', ['nama_surat' => 'Template Uji Staf']);

        $templateBaru = \App\Models\TemplateSurat::where('nama_surat', 'Template Uji Staf')->firstOrFail();

        // Admin hanya bisa melihat daftar dan detail pratinjau template (read-only)
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.template_surat.index'))
            ->assertOk()
            ->assertDontSee('Tambah Template')
            ->assertSee('Lihat Detail');

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.template_surat.show', $templateBaru->id_template_surat))
            ->assertOk()
            ->assertSee('Template Uji Staf');

        // Admin tidak bisa mengakses form/aksi mutasi milik Staf Desa
        $this->actingAs($this->admin, 'admin')
            ->get(route('staf.template_surat.create'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->admin, 'admin')->patch(route('admin.kop_surat.update'), [
            'baris_1' => 'PEMERINTAH KABUPATEN DOMPU',
            'baris_2' => 'KECAMATAN PEKAT',
            'baris_3' => 'KANTOR DESA KAROMBO',
            'baris_4' => 'Jalan Lintas Tambora',
        ])->assertRedirect(route('admin.kop_surat.edit'));

        $this->actingAs($this->admin, 'admin')->patch(route('admin.tanda_tangan.update'), [
            'nama' => 'H. Ahmad Karombo',
            'nipd' => '198001012010011001',
        ])->assertRedirect(route('admin.tanda_tangan.edit'));

        // SKM PDF generation via verify()
        $penduduk = Penduduk::create([
            'no_nik'        => '5201010808800001',
            'nama'          => 'Almarhum Fulani',
            'tempat_lahir'  => 'Dompu',
            'tgl_lahir'     => '1980-08-08',
            'jenis_kelamin' => 'Laki-laki',
            'agama'         => 'Islam',
            'alamat'        => 'Dusun Karombo',
        ]);
        $skm = JenisSurat::where('kode_surat', 'SKM')->firstOrFail();

        $this->actingAs($this->admin, 'admin')->post(route('admin.pengajuan_surat.store'), [
            'id_penduduk'        => $penduduk->id_penduduk,
            'id_jenis_surat'     => $skm->id_jenis_surat,
            'nama'               => $penduduk->nama,
            'nik'                => $penduduk->no_nik,
            'keperluan'          => 'Pembuatan Akta Kematian',
            'kematian_hari'      => 'Senin',
            'kematian_tanggal'   => '2026-11-30',
            'kematian_jam'       => '10:00 WITA',
            'kematian_tempat'    => 'Rumah Duka',
            'kematian_penyebab'  => 'Sakit',
            'pelapor_nama'       => 'Putra Fulani',
            'pelapor_nik'        => '5201010101010002',
            'pelapor_hubungan'   => 'Anak Kandung',
            'terbitkan_langsung' => '0',
        ])->assertRedirect();

        $pengajuan = PengajuanSurat::where('id_jenis_surat', $skm->id_jenis_surat)->firstOrFail();
        $this->assertSame('Menunggu', $pengajuan->status);

        $this->actingAs($this->admin, 'admin')->put(route('admin.pengajuan_surat.verify', $pengajuan->id_pengajuan_surat), [
            'status' => 'Disetujui',
        ])->assertRedirect();

        $pengajuan->refresh();
        $this->assertSame('Disetujui', $pengajuan->status);
        $this->assertNotNull($pengajuan->surat);
        Storage::disk('public')->assertExists($pengajuan->surat->file_pdf);
    }

    public function test_admin_can_view_and_manage_staf_desa_accounts_above_masyarakat_list(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('stafdesa@desa.com')
            ->assertSee('Kelompok &amp; Akses Role', false)
            ->assertSee('Nama Jabatan')
            ->assertSee('NIPD')
            ->assertSee('Akun Kepala Desa (Pimpinan)')
            ->assertDontSee('Pimpinan (Kepala Desa)')
            ->assertDontSee('Wilayah / Bagian')
            ->assertSeeInOrder([
                'Akun Kepala Desa (Pimpinan)',
                'Daftar Akun Staf Desa',
                'Daftar Akun Masyarakat',
            ]);

        // Tambah Staf Desa dengan kelompok pimpinan ditolak karena Kades memiliki role terpisah
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.users.staf.store'), [
                'perangkat_present'     => '1',
                'kelompok'              => PerangkatDesa::KELOMPOK_PIMPINAN,
                'jabatan'               => 'Kepala Desa',
                'email'                 => 'duplikat.kades@desa.com',
                'password'              => 'secret123',
                'password_confirmation' => 'secret123',
            ])
            ->assertSessionHasErrors('kelompok');

        $existingStafPerangkatId = User::where('email', 'stafdesa@desa.com')->value('id_perangkat');

        // Create new Staf Desa account with Perangkat Desa fields (tidak menimpa slot stafdesa@desa.com)
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.users.staf.store'), [
                'perangkat_present'     => '1',
                'kelompok'              => PerangkatDesa::KELOMPOK_STAF,
                'urutan'                => 2,
                'jabatan'               => 'Staf Desa',
                'nama_pegawai'          => 'Rina Marlina',
                'nipd'                  => '1991050501',
                'aktif'                 => '1',
                'foto'                  => UploadedFile::fake()->image('staf.jpg'),
                'email'                 => 'stafbaru@desa.com',
                'password'              => 'secret123',
                'password_confirmation' => 'secret123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $staf = User::where('email', 'stafbaru@desa.com')->firstOrFail();
        $this->assertSame('staf_desa', $staf->role);
        $this->assertSame('Rina Marlina', $staf->name);
        $this->assertNotNull($staf->id_perangkat);
        $this->assertNotSame($existingStafPerangkatId, $staf->id_perangkat);
        $this->assertDatabaseHas('perangkat_desas', [
            'id_perangkat' => $staf->id_perangkat,
            'jabatan'      => 'Staf Desa',
            'nama_pegawai' => 'Rina Marlina',
            'nipd'         => '1991050501',
        ]);

        // Update Staf Desa account & synced Perangkat Desa fields
        $this->actingAs($this->admin, 'admin')
            ->patch(route('admin.users.staf.update', $staf->id_user), [
                'perangkat_present' => '1',
                'kelompok'          => PerangkatDesa::KELOMPOK_STAF,
                'urutan'            => 2,
                'jabatan'           => 'Staf Desa',
                'nama_pegawai'      => 'Rina Marlina, S.E.',
                'nipd'              => '1991050502',
                'aktif'             => '1',
                'email'             => 'stafbaru@desa.com',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id_user' => $staf->id_user,
            'name'    => 'Rina Marlina, S.E.',
            'role'    => 'staf_desa',
        ]);
        $this->assertDatabaseHas('perangkat_desas', [
            'id_perangkat' => $staf->id_perangkat,
            'nama_pegawai' => 'Rina Marlina, S.E.',
            'nipd'         => '1991050502',
        ]);

        // Delete Staf Desa account (preserves org chart slot)
        $this->actingAs($this->admin, 'admin')
            ->delete(route('admin.users.destroy', $staf->id_user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id_user' => $staf->id_user]);
    }

    public function test_masyarakat_accounts_list_orders_cleanly(): void
    {
        $penduduk = Penduduk::create([
            'no_nik'       => '5201099988771234',
            'nama'         => 'Andi Tertaut',
            'tempat_lahir' => 'Dompu',
            'tgl_lahir'    => '1991-01-01',
            'status_warga' => 'Aktif',
        ]);

        User::create([
            'name'        => 'Andi Tertaut',
            'email'       => 'andi@desa.com',
            'password'    => bcrypt('secret123'),
            'role'        => 'masyarakat',
            'id_penduduk' => $penduduk->id_penduduk,
        ]);

        User::create([
            'name'     => 'Zainab Belum Tertaut',
            'email'    => 'zainab@desa.com',
            'password' => bcrypt('secret123'),
            'role'     => 'masyarakat',
        ]);

        User::create([
            'name'     => 'Budi Belum Tertaut',
            'email'    => 'budi@desa.com',
            'password' => bcrypt('secret123'),
            'role'     => 'masyarakat',
        ]);

        // Default order: Belum Tertaut first (A-Z), then Tertaut (A-Z)
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertDontSee('andi@desa.com')
            ->assertSeeInOrder([
                'Budi Belum Tertaut',
                'Zainab Belum Tertaut',
                'Andi Tertaut',
            ]);

        // Sort A-Z regardless of NIK link status
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.users.index', ['urutan_warga' => 'nama_asc']))
            ->assertOk()
            ->assertSeeInOrder([
                'Andi Tertaut',
                'Budi Belum Tertaut',
                'Zainab Belum Tertaut',
            ]);
    }

    public function test_admin_can_assign_and_update_granular_page_and_action_permissions_for_staf(): void
    {
        // 1. Admin membuat akun Staf Desa yang HANYA boleh membuka halaman Data Warga & menambah data (tanpa edit/hapus/export/master surat)
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.users.staf.store'), [
                'perangkat_present'     => '1',
                'permissions_present'   => '1',
                'kelompok'              => PerangkatDesa::KELOMPOK_STAF,
                'urutan'                => 3,
                'jabatan'               => 'Staf Pendataan',
                'nama_pegawai'          => 'Siti Operator',
                'email'                 => 'staf.pendataan@desa.com',
                'password'              => 'secret123',
                'password_confirmation' => 'secret123',
                'permissions'           => [
                    'warga_data.create', // otomatis menormalisasi warga_data.view
                ],
            ])
            ->assertRedirect(route('admin.users.index'));

        $stafPendataan = User::where('email', 'staf.pendataan@desa.com')->firstOrFail();
        $this->assertEqualsCanonicalizing(
            ['warga_data.view', 'warga_data.create'],
            $stafPendataan->permissions ?? []
        );
        $this->assertSame('staf.warga.list', $stafPendataan->homeRouteName());

        // Boleh membuka Data Warga, tetapi tidak melihat menu/tombol edit & hapus
        $this->actingAs($stafPendataan)
            ->get(route('staf.warga.list'))
            ->assertOk()
            ->assertSee('Tambah Data')
            ->assertDontSee('Master Jenis Surat');

        // Boleh melakukan aksi Tambah Warga
        $this->actingAs($stafPendataan)
            ->post(route('staf.warga.list.action'), [
                'action'       => 'add',
                'no_nik'       => '5201012233445566',
                'nama'         => 'Warga Baru Izin',
                'jenis_kelamin' => 'Laki-laki',
                'status_warga' => 'Aktif',
            ])
            ->assertRedirect(route('staf.warga.list'));

        $createdResident = Penduduk::where('no_nik', '5201012233445566')->firstOrFail();

        // Ditolak (403) melakukan Edit & Hapus Data Warga
        $this->actingAs($stafPendataan)
            ->post(route('staf.warga.list.action'), [
                'action' => 'update',
                'id'     => $createdResident->id_penduduk,
                'no_nik' => '5201012233445566',
                'nama'   => 'Coba Edit Tanpa Izin',
            ])
            ->assertForbidden();

        $this->actingAs($stafPendataan)
            ->get(route('staf.warga.list', [
                'action' => 'delete',
                'id'     => $createdResident->id_penduduk,
            ]))
            ->assertForbidden();

        // Halaman yang tidak diizinkan (Jenis Surat & Dashboard Staf) diarahkan kembali ke halaman beranda staf
        $this->actingAs($stafPendataan)
            ->get(route('staf.jenis_surat.index'))
            ->assertRedirect(route('staf.warga.list'));

        $this->actingAs($stafPendataan)
            ->get(route('staf.dashboard'))
            ->assertRedirect(route('staf.warga.list'));

        // 2. Admin memperbarui akun menjadi memiliki akses Verifikasi Surat (hanya Teruskan ke Kades, tanpa Tolak)
        $warga = User::create([
            'name'     => 'Warga Uji Verifikasi',
            'email'    => 'warga.verif.test@desa.com',
            'password' => bcrypt('secret123'),
            'role'     => 'masyarakat',
        ]);
        $jenisSurat = JenisSurat::firstOrFail();
        $pengajuan = PengajuanSurat::create([
            'id_user'           => $warga->id_user,
            'id_jenis_surat'    => $jenisSurat->id_jenis_surat,
            'keperluan'         => 'Tes Verifikasi Kustom',
            'tanggal_pengajuan' => now(),
            'status'            => 'Menunggu',
            'data_pemohon'      => ['nama' => 'Warga Uji Verifikasi'],
        ]);

        $this->actingAs($this->admin, 'admin')
            ->patch(route('admin.users.staf.update', $stafPendataan->id_user), [
                'perangkat_present'   => '1',
                'permissions_present' => '1',
                'kelompok'            => PerangkatDesa::KELOMPOK_STAF,
                'urutan'              => 3,
                'jabatan'             => 'Staf Verifikator',
                'nama_pegawai'        => 'Siti Operator',
                'email'               => 'staf.pendataan@desa.com',
                'permissions'         => [
                    'verifikasi_surat.view',
                    'verifikasi_surat.forward_kades',
                ],
            ])
            ->assertRedirect(route('admin.users.index'));

        $stafPendataan->refresh();

        $this->actingAs($stafPendataan)
            ->get(route('sekdes.pengajuan_surat.show', $pengajuan->id_pengajuan_surat))
            ->assertOk()
            ->assertSee('Data Benar, Teruskan ke Kepala Desa')
            ->assertDontSee('Tolak Pengajuan (Fatal)');

        // Aksi Tolak ditolak (403)
        $this->actingAs($stafPendataan)
            ->put(route('sekdes.pengajuan_surat.verify', $pengajuan->id_pengajuan_surat), [
                'status'     => 'Ditolak',
                'keterangan' => 'Coba tolak tanpa izin',
            ])
            ->assertForbidden();

        // Aksi Teruskan ke Kades diizinkan
        $this->actingAs($stafPendataan)
            ->put(route('sekdes.pengajuan_surat.verify', $pengajuan->id_pengajuan_surat), [
                'status'     => 'Menunggu Kades',
                'keterangan' => 'Sudah lengkap',
            ])
            ->assertRedirect();

        $pengajuan->refresh();
        $this->assertSame('Menunggu Kades', $pengajuan->status);

        // 3. Admin mengosongkan seluruh hak akses -> diarahkan ke halaman akses terbatas
        $this->actingAs($this->admin, 'admin')
            ->patch(route('admin.users.staf.update', $stafPendataan->id_user), [
                'perangkat_present'   => '1',
                'permissions_present' => '1',
                'kelompok'            => PerangkatDesa::KELOMPOK_STAF,
                'urutan'              => 3,
                'jabatan'             => 'Staf Non-Akses',
                'nama_pegawai'        => 'Siti Operator',
                'email'               => 'staf.pendataan@desa.com',
            ])
            ->assertRedirect(route('admin.users.index'));

        $stafPendataan->refresh();
        $this->assertSame([], $stafPendataan->permissions);
        $this->assertSame('staf.no-access', $stafPendataan->homeRouteName());

        $this->actingAs($stafPendataan)
            ->get(route('staf.warga.list'))
            ->assertRedirect(route('staf.no-access'));

        $this->actingAs($stafPendataan)
            ->get(route('staf.no-access'))
            ->assertOk();
    }
}
