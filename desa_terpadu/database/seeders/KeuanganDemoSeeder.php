<?php

namespace Database\Seeders;

use App\Models\ApbdesAnggaran;
use App\Models\AsetDesa;
use App\Models\KeuanganApproval;
use App\Models\KeuanganAuditLog;
use App\Models\KeuanganLpj;
use App\Models\KeuanganSpp;
use App\Models\KeuanganTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class KeuanganDemoSeeder extends Seeder
{
    public function run(): void
    {
        $sekdes = User::where('role', 'staf_desa')->first();
        $kades = User::where('role', 'kepala_desa')->first();
        $tahun = (int) date('Y');

        // 1. APBDes Anggaran (Pagu & Alokasi)
        $apbdesRows = [
            [
                'tahun'              => $tahun,
                'kode_rekening'      => '2.3.01',
                'bidang'             => 'Pelaksanaan Pembangunan Desa',
                'sumber_dana'        => 'DD',
                'nama_kegiatan'      => 'Pembangunan Saluran Irigasi Dusun Krajan',
                'pagu_anggaran'      => 120000000,
                'realisasi_anggaran' => 0,
                'status'             => 'aktif',
                'keterangan'         => 'Dana Desa untuk peningkatan irigasi pertanian.',
            ],
            [
                'tahun'              => $tahun,
                'kode_rekening'      => '2.2.04',
                'bidang'             => 'Pelaksanaan Pembangunan Desa',
                'sumber_dana'        => 'ADD',
                'nama_kegiatan'      => 'Operasional Posyandu, Honor Kader & PMT Balita',
                'pagu_anggaran'      => 45000000,
                'realisasi_anggaran' => 14200000,
                'status'             => 'aktif',
                'keterangan'         => 'Program kesehatan keluarga dan pencegahan stunting.',
            ],
            [
                'tahun'              => $tahun,
                'kode_rekening'      => '2.3.08',
                'bidang'             => 'Pelaksanaan Pembangunan Desa',
                'sumber_dana'        => 'PADes',
                'nama_kegiatan'      => 'Pemeliharaan Lampu Jalan Umum RT 01–04',
                'pagu_anggaran'      => 25000000,
                'realisasi_anggaran' => 9200000,
                'status'             => 'aktif',
                'keterangan'         => 'Bersumber dari PADes / kontribusi BUMDes.',
            ],
            [
                'tahun'              => $tahun,
                'kode_rekening'      => '2.3.12',
                'bidang'             => 'Pelaksanaan Pembangunan Desa',
                'sumber_dana'        => 'DD',
                'nama_kegiatan'      => 'Normalisasi Saluran Irigasi Sekunder',
                'pagu_anggaran'      => 92400000,
                'realisasi_anggaran' => 91850000,
                'status'             => 'selesai',
                'keterangan'         => 'Kegiatan fisik selesai 100%, menunggu arsip akhir LPJ.',
            ],
            [
                'tahun'              => $tahun,
                'kode_rekening'      => '4.1.01',
                'bidang'             => 'Pemberdayaan Masyarakat',
                'sumber_dana'        => 'BUMDes',
                'nama_kegiatan'      => 'Penguatan Wisata Tirta & Pelatihan UMKM Warga',
                'pagu_anggaran'      => 180000000,
                'realisasi_anggaran' => 145000000,
                'status'             => 'aktif',
                'keterangan'         => 'Pengembangan unit usaha desa dan ekonomi kerakyatan.',
            ],
        ];

        $anggaranMap = [];
        foreach ($apbdesRows as $row) {
            $anggaran = ApbdesAnggaran::updateOrCreate(
                ['tahun' => $row['tahun'], 'kode_rekening' => $row['kode_rekening']],
                array_merge($row, ['created_by_user_id' => $sekdes?->id_user])
            );
            $anggaranMap[$row['kode_rekening']] = $anggaran;
        }

        // 2. SPP (Konsisten 1 status untuk Kades & Sekdes)
        $spp14 = KeuanganSpp::updateOrCreate(
            ['kode_spp' => "SPP-{$tahun}-014"],
            [
                'apbdes_anggaran_id' => $anggaranMap['2.3.01']->id,
                'judul_kegiatan'     => 'Pembangunan Saluran Irigasi Dusun Krajan',
                'pengaju_label'      => 'TPK / Kasi Kesra',
                'pengaju_user_id'    => $sekdes?->id_user,
                'nominal'            => 48500000,
                'uraian_dokumen'     => 'RAB, Kwitansi, Foto 0%',
                'status'             => KeuanganSpp::STATUS_MENUNGGU_SEKDES,
            ]
        );

        $spp15 = KeuanganSpp::updateOrCreate(
            ['kode_spp' => "SPP-{$tahun}-015"],
            [
                'apbdes_anggaran_id'    => $anggaranMap['2.2.04']->id,
                'judul_kegiatan'        => 'Honorarium Kader Posyandu & PMT Balita',
                'pengaju_label'         => 'Kasi Kesejahteraan',
                'pengaju_user_id'       => $sekdes?->id_user,
                'nominal'               => 12750000,
                'uraian_dokumen'        => 'Daftar Hadir, SK Kader',
                'status'                => KeuanganSpp::STATUS_MENUNGGU_KADES,
                'catatan_sekdes'        => 'Berkas lengkap, sudah diverifikasi PPKD dan diteruskan ke Kades.',
                'verified_by_sekdes_id' => $sekdes?->id_user,
                'verified_at_sekdes'    => now()->subDay(),
            ]
        );

        $spp13 = KeuanganSpp::updateOrCreate(
            ['kode_spp' => "SPP-{$tahun}-013"],
            [
                'apbdes_anggaran_id'    => $anggaranMap['2.3.08']->id,
                'judul_kegiatan'        => 'Pemeliharaan Lampu Jalan Umum RT 01–04',
                'pengaju_label'         => 'Kaur Umum & Perencanaan',
                'pengaju_user_id'       => $sekdes?->id_user,
                'nominal'               => 9200000,
                'uraian_dokumen'        => 'Nota Toko, Berita Acara',
                'status'                => KeuanganSpp::STATUS_DICAIRKAN,
                'catatan_sekdes'        => 'Dokumen pendukung sesuai RAB.',
                'verified_by_sekdes_id' => $sekdes?->id_user,
                'verified_at_sekdes'    => now()->subDays(5),
                'catatan_kades'         => 'Disetujui untuk segera dipelihara.',
                'approved_by_kades_id'  => $kades?->id_user,
                'approved_at_kades'     => now()->subDays(4),
                'dicairkan_at'          => now()->subDays(3),
            ]
        );

        $spp11 = KeuanganSpp::updateOrCreate(
            ['kode_spp' => "SPP-{$tahun}-011"],
            [
                'apbdes_anggaran_id'    => $anggaranMap['2.3.12']->id,
                'judul_kegiatan'        => 'Normalisasi Saluran Irigasi Sekunder',
                'pengaju_label'         => 'TPK / Kasi Kesra',
                'pengaju_user_id'       => $sekdes?->id_user,
                'nominal'               => 92400000,
                'uraian_dokumen'        => 'RAB, Kontrak Kerja, Foto 0%–100%',
                'status'                => KeuanganSpp::STATUS_DICAIRKAN,
                'catatan_sekdes'        => 'Kelengkapan dokumen valid.',
                'verified_by_sekdes_id' => $sekdes?->id_user,
                'verified_at_sekdes'    => now()->subDays(25),
                'catatan_kades'         => 'Disetujui.',
                'approved_by_kades_id'  => $kades?->id_user,
                'approved_at_kades'     => now()->subDays(24),
                'dicairkan_at'          => now()->subDays(22),
            ]
        );

        // 3. Transaksi Pencairan (histori nyata untuk SPP yang sudah dicairkan)
        KeuanganTransaction::updateOrCreate(
            ['nomor_transaksi' => "TRX-{$tahun}-0001"],
            [
                'apbdes_anggaran_id'  => $anggaranMap['2.3.08']->id,
                'keuangan_spp_id'     => $spp13->id,
                'tipe'                => 'pengeluaran',
                'metode'              => 'transfer',
                'referensi_bukti'     => 'BNI-KASDESA-20261211-013',
                'nominal'             => 9200000,
                'tanggal_transaksi'   => now()->subDays(3)->toDateString(),
                'keterangan'          => "Pencairan SPP-{$tahun}-013 Pemeliharaan Lampu Jalan Umum RT 01–04",
                'recorded_by_user_id' => $sekdes?->id_user,
            ]
        );

        KeuanganTransaction::updateOrCreate(
            ['nomor_transaksi' => "TRX-{$tahun}-0002"],
            [
                'apbdes_anggaran_id'  => $anggaranMap['2.3.12']->id,
                'keuangan_spp_id'     => $spp11->id,
                'tipe'                => 'pengeluaran',
                'metode'              => 'transfer',
                'referensi_bukti'     => 'BNI-KASDESA-20261122-011',
                'nominal'             => 91850000,
                'tanggal_transaksi'   => now()->subDays(22)->toDateString(),
                'keterangan'          => "Pencairan realisasi SPP-{$tahun}-011 Normalisasi Saluran Irigasi Sekunder",
                'recorded_by_user_id' => $sekdes?->id_user,
            ]
        );

        // 4. LPJ (mengacu ke SPP nyata)
        KeuanganLpj::updateOrCreate(
            ['kode_lpj' => "LPJ-{$tahun}-011"],
            [
                'keuangan_spp_id'      => $spp11->id,
                'nominal_pagu'         => 92400000,
                'nominal_realisasi'    => 91850000,
                'selisih'              => 550000,
                'ringkasan'            => 'Pekerjaan selesai 100%, sisa SILPA Rp 550.000 dikembalikan ke rekening kas desa.',
                'status'               => KeuanganLpj::STATUS_MENUNGGU_CEK,
                'submitted_by_user_id' => $sekdes?->id_user,
            ]
        );

        KeuanganLpj::updateOrCreate(
            ['kode_lpj' => "LPJ-{$tahun}-010"],
            [
                'keuangan_spp_id'      => $spp13->id,
                'nominal_pagu'         => 9200000,
                'nominal_realisasi'    => 9200000,
                'selisih'              => 0,
                'ringkasan'            => 'Seluruh nota belanja dan berita acara pemeliharaan PJU lengkap.',
                'status'               => KeuanganLpj::STATUS_SESUAI,
                'catatan_sekdes'       => 'Bukti transaksi cocok dengan kas keluar dan sudah diarsipkan.',
                'submitted_by_user_id' => $sekdes?->id_user,
                'verified_by_user_id'  => $sekdes?->id_user,
                'verified_at'          => now()->subDay(),
            ]
        );

        // 5. Aset Desa
        $asetRows = [
            ['kode_aset' => 'AST-001', 'nama_aset' => 'Tanah Kas Desa (Sawah Produktif)', 'kategori' => 'Tanah Kas', 'luas_atau_jumlah' => '4,2 Ha', 'status' => 'Disewa Aktif', 'nilai_keterangan' => 'Rp 185 jt/thn', 'nilai_estimasi' => 185000000],
            ['kode_aset' => 'AST-002', 'nama_aset' => 'Gedung Balai & Kantor Desa', 'kategori' => 'Gedung', 'luas_atau_jumlah' => '420 m²', 'status' => 'Baik', 'nilai_keterangan' => 'Aset Tetap', 'nilai_estimasi' => 850000000],
            ['kode_aset' => 'AST-003', 'nama_aset' => 'Unit Usaha Wisata Tirta (BUMDes)', 'kategori' => 'BUMDes', 'luas_atau_jumlah' => '1,8 Ha', 'status' => 'Beroperasi', 'nilai_keterangan' => 'Profit Positif', 'nilai_estimasi' => 1200000000],
            ['kode_aset' => 'AST-004', 'nama_aset' => 'Kendaraan Operasional & Ambulans', 'kategori' => 'Kendaraan', 'luas_atau_jumlah' => '2 Unit', 'status' => 'Siaga', 'nilai_keterangan' => 'Baik', 'nilai_estimasi' => 380000000],
        ];
        foreach ($asetRows as $a) {
            AsetDesa::updateOrCreate(
                ['kode_aset' => $a['kode_aset']],
                array_merge($a, ['updated_by_user_id' => $kades?->id_user ?? $sekdes?->id_user])
            );
        }

        // 6. Histori Approval awal (idempotent)
        if (KeuanganApproval::count() === 0) {
            KeuanganApproval::create([
                'approvable_type' => KeuanganSpp::class,
                'approvable_id'   => $spp14->id,
                'tahap'           => 'pengajuan',
                'keputusan'       => 'diajukan',
                'catatan'         => 'Pengajuan awal SPP pembangunan irigasi Dusun Krajan.',
                'actor_user_id'   => $sekdes?->id_user,
                'actor_name'      => 'TPK / Kasi Kesra',
                'actor_role'      => 'staf_desa',
                'acted_at'        => now()->subDays(2),
            ]);
            KeuanganApproval::create([
                'approvable_type' => KeuanganSpp::class,
                'approvable_id'   => $spp15->id,
                'tahap'           => 'verifikasi_sekdes',
                'keputusan'       => 'terverifikasi',
                'catatan'         => 'Berkas lengkap, diteruskan ke Kepala Desa.',
                'actor_user_id'   => $sekdes?->id_user,
                'actor_name'      => $sekdes?->name ?? 'Sekretaris Desa',
                'actor_role'      => 'staf_desa',
                'acted_at'        => now()->subDay(),
            ]);
            KeuanganApproval::create([
                'approvable_type' => KeuanganSpp::class,
                'approvable_id'   => $spp13->id,
                'tahap'           => 'pencairan',
                'keputusan'       => 'dicairkan',
                'catatan'         => 'Dicairkan via transfer (Ref: BNI-KASDESA-20261211-013).',
                'actor_user_id'   => $sekdes?->id_user,
                'actor_name'      => $sekdes?->name ?? 'Sekretaris Desa',
                'actor_role'      => 'staf_desa',
                'acted_at'        => now()->subDays(3),
            ]);
        }

        // 7. Audit Log awal (idempotent)
        if (KeuanganAuditLog::count() === 0) {
            KeuanganAuditLog::create([
                'entity_type'   => 'keuangan_seed',
                'entity_id'     => null,
                'action'        => 'seeded',
                'description'   => 'Inisialisasi fondasi database keuangan terpadu (APBDes, SPP, LPJ, Transaksi, Aset).',
                'actor_user_id' => $sekdes?->id_user,
                'actor_name'    => $sekdes?->name ?? 'Sistem',
                'actor_role'    => 'system',
            ]);
        }
    }
}
