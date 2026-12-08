<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\PerangkatDesa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoleFiturTambahanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_core_roles_and_warga_info_desa_work_cleanly(): void
    {
        $this->assertSame(['pimpinan', 'sekretariat', 'staf'], PerangkatDesa::KELOMPOK_VALUES);

        $perangkats = PerangkatDesa::with('users')->where('aktif', true)->get();
        $this->assertSame(3, $perangkats->count());

        foreach ($perangkats as $p) {
            $this->assertTrue($p->users->isNotEmpty(), "Jabatan {$p->jabatan} harus memiliki akun login.");
        }

        // Masyarakat Info & Perangkat Desa page
        $penduduk = Penduduk::create([
            'no_nik'       => '5201050505050001',
            'nama'         => 'Warga Info Desa',
            'tempat_lahir' => 'Dompu',
            'tgl_lahir'    => '1992-05-05',
            'dusun'        => 'Ketapang',
            'status_warga' => 'Aktif',
            'pin'          => Hash::make('482910'),
        ]);
        $wargaUser = User::create([
            'name'        => 'Warga Info Desa',
            'email'       => 'warga.info@desa.com',
            'password'    => Hash::make('secret123'),
            'role'        => 'masyarakat',
            'id_penduduk' => $penduduk->id_penduduk,
        ]);

        $this->actingAs($wargaUser, 'web')
            ->get(route('warga.info-desa'))
            ->assertOk()
            ->assertSee('Jam Operasional Kantor Desa')
            ->assertSee('Daftar Pimpinan & Perangkat Desa');
    }

    public function test_all_core_roles_login_cleanly_without_tugas_ruang_jabatan_menus(): void
    {
        Penduduk::create([
            'no_nik'       => '5201020304050999',
            'nama'         => 'Warga Uji Login',
            'tempat_lahir' => 'Dompu',
            'tgl_lahir'    => '1993-02-14',
            'dusun'        => 'Karombo',
            'status_warga' => 'Aktif',
            'pin'          => Hash::make('482910'),
        ]);

        $roleExpectations = [
            ['kades@desa.com', 'password123', route('kades.dashboard', [], false), 'Persetujuan Surat'],
            ['sekdes@desa.com', 'password123', route('sekdes.dashboard', [], false), 'Verifikasi Pengajuan Surat'],
            ['stafdesa@desa.com', 'password123', route('staf.dashboard', [], false), 'Dashboard Staf Desa'],
            ['5201020304050999', '482910', route('dashboard', [], false), 'Pengajuan Surat'],
        ];

        foreach ($roleExpectations as [$identifier, $secret, $expectedRedirect, $expectedText]) {
            $this->post(route('login.post'), [
                'identifier' => $identifier,
                'password'   => $secret,
            ])->assertRedirect($expectedRedirect);

            $this->get($expectedRedirect)
                ->assertOk()
                ->assertSee($expectedText, false)
                ->assertDontSee('Tugas &amp; Ruang Jabatan', false)
                ->assertDontSee('Tugas &amp; Monitoring Desa', false);

            $this->post(route('logout'));
        }
    }

    public function test_sekdes_verification_to_kades_and_access_separation_from_staf(): void
    {
        Storage::fake('public');

        $sekdes = User::where('email', 'sekdes@desa.com')->firstOrFail();
        $staf = User::where('email', 'stafdesa@desa.com')->firstOrFail();
        $kades = User::where('email', 'kades@desa.com')->firstOrFail();

        $this->assertTrue($sekdes->isSekdes());
        $this->assertFalse($staf->isSekdes());

        // Staf Desa tidak bisa mengakses panel Sekdes
        $this->actingAs($staf, 'web')
            ->get(route('sekdes.dashboard'))
            ->assertRedirect(route('staf.dashboard'));

        $penduduk = Penduduk::create([
            'no_nik'       => '5201020304050777',
            'nama'         => 'Warga Uji Sekdes',
            'tempat_lahir' => 'Dompu',
            'tgl_lahir'    => '1991-07-07',
            'dusun'        => 'Karombo',
            'status_warga' => 'Aktif',
        ]);

        $skd = JenisSurat::where('kode_surat', 'SKD')->firstOrFail();
        $pengajuan = PengajuanSurat::create([
            'id_user'           => null,
            'id_penduduk'       => $penduduk->id_penduduk,
            'id_jenis_surat'    => $skd->id_jenis_surat,
            'keperluan'         => 'Verifikasi pengajuan melalui Sekdes',
            'status'            => 'Menunggu',
            'tanggal_pengajuan' => now(),
        ]);

        // Sekdes membuka daftar & detail pengajuan, melihat laporan, penduduk, dan template
        $this->actingAs($sekdes, 'web')
            ->get(route('sekdes.dashboard'))
            ->assertOk()
            ->assertSee('Warga Uji Sekdes')
            ->assertDontSee('Buat Pengajuan Surat');
        $this->actingAs($sekdes, 'web')
            ->get(route('sekdes.pengajuan_surat.index'))
            ->assertOk()
            ->assertSee('Warga Uji Sekdes')
            ->assertDontSee('Buat / Terbitkan Surat');
        $this->actingAs($sekdes, 'web')->get('/sekdes/pengajuan-surat/create')->assertNotFound();
        $this->actingAs($sekdes, 'web')->get(route('sekdes.pengajuan_surat.show', $pengajuan->id_pengajuan_surat))->assertOk();
        $this->actingAs($sekdes, 'web')->get(route('sekdes.laporan.index'))->assertOk();
        $this->actingAs($sekdes, 'web')->get(route('sekdes.warga.list'))->assertOk();
        $this->actingAs($sekdes, 'web')->get(route('sekdes.template_surat.index'))->assertOk();

        // Sekdes tidak boleh langsung menerbitkan PDF (Disetujui ditolak oleh validasi Sekdes)
        $this->actingAs($sekdes, 'web')
            ->put(route('sekdes.pengajuan_surat.verify', $pengajuan->id_pengajuan_surat), [
                'status' => 'Disetujui',
            ])
            ->assertSessionHasErrors('status');

        // Sekdes memverifikasi & meneruskan pengajuan ke Kepala Desa
        $this->actingAs($sekdes, 'web')
            ->put(route('sekdes.pengajuan_surat.verify', $pengajuan->id_pengajuan_surat), [
                'status' => 'Menunggu Kades',
            ])
            ->assertRedirect(route('sekdes.pengajuan_surat.index'));

        $this->assertSame('Menunggu Kades', $pengajuan->fresh()->status);

        // Kepala Desa menyetujui & menandatangani surat yang diteruskan Sekdes
        $this->actingAs($kades, 'web')
            ->patch(route('kades.persetujuan.setuju', $pengajuan->id_pengajuan_surat))
            ->assertRedirect(route('kades.persetujuan.index'));

        $this->assertSame('Disetujui', $pengajuan->fresh()->status);
        $this->assertNotNull($pengajuan->fresh()->surat);
    }
}
