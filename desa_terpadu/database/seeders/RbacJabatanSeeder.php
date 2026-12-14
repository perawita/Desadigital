<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use App\Models\PerangkatDesa;
use App\Models\PerangkatJabatanHistory;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RbacJabatanSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master Jabatan
        $jabatans = [
            ['kode_jabatan' => 'kepala_desa',        'nama_jabatan' => 'Kepala Desa',        'kelompok' => 'pimpinan',    'deskripsi' => 'Persetujuan akhir, TTE, pengawasan, dan evaluasi pemerintahan desa.'],
            ['kode_jabatan' => 'sekretaris_desa',    'nama_jabatan' => 'Sekretaris Desa',    'kelompok' => 'sekretariat', 'deskripsi' => 'Administrasi desa, koordinasi perangkat, verifikasi surat, dan koordinator PPKD.'],
            ['kode_jabatan' => 'kaur_keuangan',      'nama_jabatan' => 'Kaur Keuangan',      'kelompok' => 'sekretariat', 'deskripsi' => 'Pengelolaan anggaran, pengajuan SPP, dan penyusunan LPJ.'],
            ['kode_jabatan' => 'bendahara_desa',     'nama_jabatan' => 'Bendahara Desa',     'kelompok' => 'sekretariat', 'deskripsi' => 'Pelaksanaan pencairan dana, pencatatan transaksi kas, dan bukti pembayaran.'],
            ['kode_jabatan' => 'kaur_perencanaan',   'nama_jabatan' => 'Kaur Perencanaan',   'kelompok' => 'sekretariat', 'deskripsi' => 'Penyusunan RPJMDes, RKPDes, pagu APBDes, dan Musrenbang.'],
            ['kode_jabatan' => 'kaur_tu_umum',       'nama_jabatan' => 'Kaur Tata Usaha & Umum', 'kelompok' => 'sekretariat', 'deskripsi' => 'Pengelolaan e-office, surat masuk/keluar, arsip, dan inventarisasi aset desa.'],
            ['kode_jabatan' => 'kasi_pemerintahan',  'nama_jabatan' => 'Kasi Pemerintahan',  'kelompok' => 'staf',        'deskripsi' => 'Urusan pemerintahan, kependudukan, dan pelayanan administratif.'],
            ['kode_jabatan' => 'kasi_kesejahteraan', 'nama_jabatan' => 'Kasi Kesejahteraan', 'kelompok' => 'staf',        'deskripsi' => 'Pembangunan fisik, bansos, DTKS, stunting, dan pemberdayaan warga.'],
            ['kode_jabatan' => 'kasi_pelayanan',     'nama_jabatan' => 'Kasi Pelayanan',     'kelompok' => 'staf',        'deskripsi' => 'Pelayanan surat dan kebutuhan administrasi masyarakat.'],
            ['kode_jabatan' => 'kepala_dusun',       'nama_jabatan' => 'Kepala Dusun',       'kelompok' => 'staf',        'deskripsi' => 'Pendataan warga wilayah dusun, usulan Musrenbang, dan validasi lapangan.'],
            ['kode_jabatan' => 'staf_desa',          'nama_jabatan' => 'Staf Desa',          'kelompok' => 'staf',        'deskripsi' => 'Akses operasional terbatas sesuai penugasan & permission override.'],
        ];

        $jabatanMap = [];
        foreach ($jabatans as $j) {
            $jabatanMap[$j['kode_jabatan']] = Jabatan::updateOrCreate(
                ['kode_jabatan' => $j['kode_jabatan']],
                array_merge($j, ['is_active' => true])
            );
        }

        // 2. Master Permissions (Granular)
        $permissions = [
            ['kode' => 'keuangan.view',             'modul' => 'keuangan',    'nama' => 'Lihat Keuangan & APBDes'],
            ['kode' => 'keuangan.apbdes.manage',    'modul' => 'keuangan',    'nama' => 'Kelola Pagu APBDes'],
            ['kode' => 'keuangan.spp.create',       'modul' => 'keuangan',    'nama' => 'Buat Pengajuan SPP'],
            ['kode' => 'keuangan.spp.verify',       'modul' => 'keuangan',    'nama' => 'Verifikasi SPP (PPKD)'],
            ['kode' => 'keuangan.spp.approve',      'modul' => 'keuangan',    'nama' => 'Setujui / Tolak SPP (Kades)'],
            ['kode' => 'keuangan.spp.disburse',     'modul' => 'keuangan',    'nama' => 'Catat Pencairan Dana'],
            ['kode' => 'keuangan.lpj.create',       'modul' => 'keuangan',    'nama' => 'Ajukan LPJ'],
            ['kode' => 'keuangan.lpj.verify',       'modul' => 'keuangan',    'nama' => 'Verifikasi & Arsip LPJ'],
            ['kode' => 'keuangan.aset.manage',      'modul' => 'keuangan',    'nama' => 'Kelola Inventaris Aset Desa'],
            ['kode' => 'surat.verify',              'modul' => 'surat',       'nama' => 'Verifikasi Pengajuan Surat Warga'],
            ['kode' => 'surat.approve_tte',         'modul' => 'surat',       'nama' => 'Pengesahan TTE Surat Warga'],
            ['kode' => 'eoffice.manage',            'modul' => 'eoffice',     'nama' => 'Kelola E-Office & Disposisi'],
            ['kode' => 'perencanaan.manage',        'modul' => 'perencanaan', 'nama' => 'Kelola RPJMDes, RKPDes & Produk Hukum'],
            ['kode' => 'pembangunan.view',          'modul' => 'pembangunan', 'nama' => 'Lihat Proyek Pembangunan'],
            ['kode' => 'pembangunan.manage',        'modul' => 'pembangunan', 'nama' => 'Kelola Proyek Fisik & Progres'],
            ['kode' => 'pembangunan.usulan',        'modul' => 'pembangunan', 'nama' => 'Ajukan Usulan Musrenbang Dusun'],
            ['kode' => 'bansos.view',               'modul' => 'bansos',      'nama' => 'Lihat Data Agregat Bansos & Stunting'],
            ['kode' => 'bansos.manage',             'modul' => 'bansos',      'nama' => 'Kelola DTKS, Bansos & Stunting'],
            ['kode' => 'bansos.verifikasi_wilayah', 'modul' => 'bansos',      'nama' => 'Verifikasi Calon Penerima Wilayah'],
            ['kode' => 'kepegawaian.view',          'modul' => 'kepegawaian', 'nama' => 'Lihat Data & Kinerja Perangkat'],
            ['kode' => 'kepegawaian.manage',        'modul' => 'kepegawaian', 'nama' => 'Kelola Rapat, Absensi & Kepegawaian'],
            ['kode' => 'penduduk.view',             'modul' => 'penduduk',    'nama' => 'Lihat Data Penduduk'],
            ['kode' => 'laporan.view',              'modul' => 'laporan',     'nama' => 'Lihat & Ekspor Laporan'],
            ['kode' => 'komunikasi.disposisi',      'modul' => 'komunikasi',  'nama' => 'Disposisi Pengaduan Warga'],
        ];

        $permMap = [];
        foreach ($permissions as $p) {
            $permMap[$p['kode']] = Permission::updateOrCreate(
                ['kode' => $p['kode']],
                $p
            );
        }

        // 3. Pemetaan Permission per Jabatan (Separation of Duties)
        $matrix = [
            'kepala_desa' => [
                'keuangan.view', 'keuangan.spp.approve',
                'surat.approve_tte',
                'pembangunan.view', 'bansos.view', 'kepegawaian.view',
                'penduduk.view', 'laporan.view', 'komunikasi.disposisi',
            ],
            'sekretaris_desa' => [
                'keuangan.view', 'keuangan.apbdes.manage', 'keuangan.spp.create', 'keuangan.spp.verify', 'keuangan.spp.disburse', 'keuangan.lpj.create', 'keuangan.lpj.verify',
                'surat.verify', 'eoffice.manage', 'perencanaan.manage',
                'kepegawaian.view', 'kepegawaian.manage', 'penduduk.view', 'laporan.view',
            ],
            'kaur_keuangan' => [
                'keuangan.view', 'keuangan.apbdes.manage', 'keuangan.spp.create', 'keuangan.lpj.create', 'laporan.view',
            ],
            'bendahara_desa' => [
                'keuangan.view', 'keuangan.spp.create', 'keuangan.spp.disburse', 'keuangan.lpj.create',
            ],
            'kaur_perencanaan' => [
                'keuangan.view', 'keuangan.apbdes.manage', 'perencanaan.manage', 'pembangunan.view', 'pembangunan.manage', 'laporan.view',
            ],
            'kaur_tu_umum' => [
                'eoffice.manage', 'keuangan.aset.manage', 'kepegawaian.view', 'laporan.view',
            ],
            'kasi_pemerintahan' => [
                'surat.verify', 'eoffice.manage', 'penduduk.view', 'laporan.view',
            ],
            'kasi_kesejahteraan' => [
                'bansos.view', 'bansos.manage', 'pembangunan.view', 'pembangunan.manage',
                'keuangan.view', 'keuangan.spp.create', 'keuangan.lpj.create',
            ],
            'kasi_pelayanan' => [
                'surat.verify', 'penduduk.view',
            ],
            'kepala_dusun' => [
                'penduduk.view', 'pembangunan.usulan', 'bansos.verifikasi_wilayah',
            ],
            'staf_desa' => [
                'penduduk.view', 'surat.verify',
            ],
        ];

        foreach ($matrix as $kodeJabatan => $permCodes) {
            $jabatan = $jabatanMap[$kodeJabatan] ?? null;
            if (!$jabatan) {
                continue;
            }
            $ids = [];
            foreach ($permCodes as $pc) {
                if (isset($permMap[$pc])) {
                    $ids[] = $permMap[$pc]->id;
                }
            }
            $jabatan->permissions()->sync($ids);
        }

        // 4. Petakan seluruh perangkat_desas yang ada ke id_jabatan & buat histori penempatan awal
        $allPerangkat = PerangkatDesa::all();
        foreach ($allPerangkat as $p) {
            $kode = $this->resolveKodeJabatan($p->jabatan, $p->kelompok);
            $jabatan = $jabatanMap[$kode] ?? $jabatanMap['staf_desa'];

            if ((int) $p->id_jabatan !== (int) $jabatan->id) {
                $p->update(['id_jabatan' => $jabatan->id]);
            }

            PerangkatJabatanHistory::firstOrCreate(
                [
                    'id_perangkat' => $p->id_perangkat,
                    'jabatan_id'   => $jabatan->id,
                    'is_current'   => true,
                ],
                [
                    'jenis_penugasan' => 'definitif',
                    'mulai_tanggal'   => now()->startOfYear()->toDateString(),
                    'catatan'         => 'Pemetaan awal jabatan resmi perangkat desa.',
                ]
            );
        }
    }

    private function resolveKodeJabatan(string $namaJabatan, string $kelompok): string
    {
        $n = strtolower($namaJabatan);
        return match (true) {
            str_contains($n, 'kepala desa')        => 'kepala_desa',
            str_contains($n, 'sekretaris')         => 'sekretaris_desa',
            str_contains($n, 'bendahara')          => 'bendahara_desa',
            str_contains($n, 'kaur keuangan')      => 'kaur_keuangan',
            str_contains($n, 'kaur perencanaan')   => 'kaur_perencanaan',
            str_contains($n, 'tata usaha') || str_contains($n, 'kaur umum') => 'kaur_tu_umum',
            str_contains($n, 'kasi pemerintahan')  => 'kasi_pemerintahan',
            str_contains($n, 'kasi kesejahteraan') => 'kasi_kesejahteraan',
            str_contains($n, 'kasi pelayanan')     => 'kasi_pelayanan',
            str_contains($n, 'kepala dusun')       => 'kepala_dusun',
            $kelompok === 'pimpinan'               => 'kepala_desa',
            $kelompok === 'sekretariat'            => 'sekretaris_desa',
            default                                => 'staf_desa',
        };
    }
}
