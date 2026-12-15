<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\PerangkatDesa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MockDemoSeeder extends Seeder
{
    public function run(): void
    {
        $pinHash = Hash::make('123456');

        $mockPenduduks = [
            [
                'no_urut' => 101,
                'no_kk' => '3201010101000001',
                'jumlah_jiwa' => 4,
                'nama' => 'Ananda Pratama',
                'tempat_lahir' => 'Bandung',
                'no_nik' => '3201010101900001',
                'umur' => 36,
                'tgl_lahir' => '1990-01-12',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'golongan_darah' => 'O',
                'status_perkawinan' => 'Kawin',
                'kewarganegaraan' => 'WNI',
                'jenis_kelamin' => 'Laki-laki',
                'status_dalam_keluarga' => 'KEPALA KELUARGA',
                'pekerjaan' => 'Wiraswasta',
                'dusun' => 'Dusun Krajan',
                'desa' => 'Desa Sukamaju',
                'kecamatan' => 'Sukamaju',
                'alamat' => 'Jl. Merdeka No. 10, RT 01/RW 02',
                'status_warga' => 'Aktif',
            ],
            [
                'no_urut' => 102,
                'no_kk' => '3201010101000001',
                'jumlah_jiwa' => 4,
                'nama' => 'Siti Rahmawati',
                'tempat_lahir' => 'Garut',
                'no_nik' => '3201010101920002',
                'umur' => 34,
                'tgl_lahir' => '1992-05-19',
                'agama' => 'Islam',
                'pendidikan' => 'D3',
                'golongan_darah' => 'A',
                'status_perkawinan' => 'Kawin',
                'kewarganegaraan' => 'WNI',
                'jenis_kelamin' => 'Perempuan',
                'status_dalam_keluarga' => 'ISTRI',
                'pekerjaan' => 'Guru',
                'dusun' => 'Dusun Krajan',
                'desa' => 'Desa Sukamaju',
                'kecamatan' => 'Sukamaju',
                'alamat' => 'Jl. Merdeka No. 10, RT 01/RW 02',
                'status_warga' => 'Aktif',
            ],
            [
                'no_urut' => 103,
                'no_kk' => '3201010101000002',
                'jumlah_jiwa' => 3,
                'nama' => 'Budi Santoso',
                'tempat_lahir' => 'Bogor',
                'no_nik' => '3201010101850003',
                'umur' => 41,
                'tgl_lahir' => '1985-08-22',
                'agama' => 'Islam',
                'pendidikan' => 'SMA',
                'golongan_darah' => 'B',
                'status_perkawinan' => 'Kawin',
                'kewarganegaraan' => 'WNI',
                'jenis_kelamin' => 'Laki-laki',
                'pekerjaan' => 'Petani',
                'dusun' => 'Dusun Mekar',
                'desa' => 'Desa Sukamaju',
                'kecamatan' => 'Sukamaju',
                'alamat' => 'Jl. Raya Desa No. 45, RT 03/RW 01',
                'status_warga' => 'Aktif',
            ],
            [
                'no_urut' => 104,
                'no_kk' => '3201010101000003',
                'jumlah_jiwa' => 2,
                'nama' => 'Ni Komang Ayu',
                'tempat_lahir' => 'Denpasar',
                'no_nik' => '3201010101980004',
                'umur' => 28,
                'tgl_lahir' => '1998-03-14',
                'agama' => 'Hindu',
                'pendidikan' => 'S1',
                'golongan_darah' => 'AB',
                'status_perkawinan' => 'Belum Kawin',
                'kewarganegaraan' => 'WNI',
                'jenis_kelamin' => 'Perempuan',
                'pekerjaan' => 'Pengusaha UMKM',
                'dusun' => 'Dusun Sari',
                'desa' => 'Desa Sukamaju',
                'kecamatan' => 'Sukamaju',
                'alamat' => 'Jl. Melati No. 7, RT 02/RW 04',
                'status_warga' => 'Aktif',
            ],
            [
                'no_urut' => 105,
                'no_kk' => '3201010101000004',
                'jumlah_jiwa' => 5,
                'nama' => 'Hendrawan Kusuma',
                'tempat_lahir' => 'Semarang',
                'no_nik' => '3201010101780005',
                'umur' => 48,
                'tgl_lahir' => '1978-11-03',
                'agama' => 'Kristen',
                'pendidikan' => 'SMA',
                'golongan_darah' => 'O',
                'status_perkawinan' => 'Kawin',
                'kewarganegaraan' => 'WNI',
                'jenis_kelamin' => 'Laki-laki',
                'pekerjaan' => 'Karyawan Swasta',
                'dusun' => 'Dusun Harapan',
                'desa' => 'Desa Sukamaju',
                'kecamatan' => 'Sukamaju',
                'alamat' => 'Jl. Kenanga No. 18, RT 04/RW 03',
                'status_warga' => 'Aktif',
            ],
            [
                'no_urut' => 106,
                'no_kk' => '3201010101000005',
                'jumlah_jiwa' => 1,
                'nama' => 'Super Ananda',
                'tempat_lahir' => 'Yogyakarta',
                'no_nik' => '3201010101990006',
                'umur' => 27,
                'tgl_lahir' => '1999-09-09',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'golongan_darah' => 'O',
                'status_perkawinan' => 'Belum Kawin',
                'kewarganegaraan' => 'WNI',
                'jenis_kelamin' => 'Laki-laki',
                'pekerjaan' => 'Mahasiswa',
                'dusun' => 'Dusun Krajan',
                'desa' => 'Desa Sukamaju',
                'kecamatan' => 'Sukamaju',
                'alamat' => 'Jl. Ahmad Yani No. 2, RT 01/RW 01',
                'status_warga' => 'Aktif',
            ],
            [
                'no_urut' => 107,
                'no_kk' => '3201010101000001',
                'jumlah_jiwa' => 4,
                'nama' => 'Nabila Pratama',
                'tempat_lahir' => 'Sukamaju',
                'no_nik' => '3201010101150007',
                'umur' => 11,
                'tgl_lahir' => '2015-06-08',
                'agama' => 'Islam',
                'pendidikan' => 'SD',
                'golongan_darah' => 'A',
                'status_perkawinan' => 'Belum Kawin',
                'kewarganegaraan' => 'WNI',
                'ayah' => 'Ananda Pratama',
                'ibu' => 'Siti Rahmawati',
                'status_dalam_keluarga' => 'ANAK',
                'jenis_kelamin' => 'Perempuan',
                'pekerjaan' => 'Pelajar',
                'dusun' => 'Dusun Krajan',
                'desa' => 'Desa Sukamaju',
                'kecamatan' => 'Sukamaju',
                'alamat' => 'Jl. Merdeka No. 10, RT 01/RW 02',
                'status_warga' => 'Aktif',
            ],
            [
                'no_urut' => 108,
                'no_kk' => '3201010101000001',
                'jumlah_jiwa' => 4,
                'nama' => 'Raka Pratama',
                'tempat_lahir' => 'Sukamaju',
                'no_nik' => '3201010101180008',
                'umur' => 8,
                'tgl_lahir' => '2018-02-14',
                'agama' => 'Islam',
                'pendidikan' => 'SD',
                'golongan_darah' => 'O',
                'status_perkawinan' => 'Belum Kawin',
                'kewarganegaraan' => 'WNI',
                'ayah' => 'Ananda Pratama',
                'ibu' => 'Siti Rahmawati',
                'status_dalam_keluarga' => 'ANAK',
                'jenis_kelamin' => 'Laki-laki',
                'pekerjaan' => 'Pelajar',
                'dusun' => 'Dusun Krajan',
                'desa' => 'Desa Sukamaju',
                'kecamatan' => 'Sukamaju',
                'alamat' => 'Jl. Merdeka No. 10, RT 01/RW 02',
                'status_warga' => 'Aktif',
            ],
        ];

        $seededPenduduk = [];
        foreach ($mockPenduduks as $row) {
            $p = Penduduk::updateOrCreate(
                ['no_nik' => $row['no_nik']],
                array_merge($row, [
                    'pin'            => $pinHash,
                    'login_attempts' => 0,
                    'locked_until'   => null,
                ])
            );
            $seededPenduduk[] = $p;

            User::updateOrCreate(
                ['email' => $p->no_nik . '@desa.com'],
                [
                    'name'        => $p->nama,
                    'password'    => Hash::make($p->no_nik . '_secure_token'),
                    'role'        => 'masyarakat',
                    'id_penduduk' => $p->id_penduduk,
                ]
            );
        }

        // Mock Pengajuan Surat di berbagai status
        $jenisList = JenisSurat::orderBy('id_jenis_surat')->get();
        if ($jenisList->isNotEmpty() && !PengajuanSurat::where('keperluan', 'like', '[DEMO]%')->exists()) {
            $scenarios = [
                [0, 'Menunggu', '[DEMO] Pengajuan surat keterangan domisili untuk pendaftaran kerja', null],
                [1, 'Menunggu Kades', '[DEMO] Pengajuan surat keterangan usaha untuk pengajuan KUR bank', 'Berkas lengkap, diteruskan ke Kades'],
                [2, 'Perbaikan', '[DEMO] Pengajuan surat pengantar SKCK', 'Mohon unggah ulang foto KTP yang lebih jelas'],
                [3, 'Ditolak', '[DEMO] Pengajuan surat keterangan tidak mampu', 'Data belum memenuhi kriteria verifikasi RT/RW'],
                [4, 'Disetujui', '[DEMO] Pengajuan surat pengantar nikah / keterangan belum menikah', 'Disetujui oleh Kepala Desa'],
            ];

            foreach ($scenarios as $i => [$pIdx, $status, $keperluan, $ket]) {
                $p = $seededPenduduk[$pIdx] ?? $seededPenduduk[0];
                $js = $jenisList[$i % $jenisList->count()];
                $u = User::where('id_penduduk', $p->id_penduduk)->first();

                PengajuanSurat::create([
                    'id_user'           => $u?->id_user,
                    'id_penduduk'       => $p->id_penduduk,
                    'id_jenis_surat'    => $js->id_jenis_surat,
                    'keperluan'         => $keperluan,
                    'data_pemohon'      => [
                        'nama'              => $p->nama,
                        'nik'               => $p->no_nik,
                        'tempat_lahir'      => $p->tempat_lahir,
                        'tanggal_lahir'     => $p->tgl_lahir?->format('Y-m-d'),
                        'jenis_kelamin'     => $p->jenis_kelamin,
                        'status_perkawinan' => $p->status_perkawinan,
                        'kewarganegaraan'   => $p->kewarganegaraan,
                        'agama'             => $p->agama,
                        'pekerjaan'         => $p->pekerjaan,
                        'alamat'            => $p->alamat,
                    ],
                    'status'            => $status,
                    'keterangan'        => $ket,
                    'tanggal_pengajuan' => now()->subDays(5 - $i),
                ]);
            }
        }

        $this->seedMockPerangkatDesa();

        $this->command?->info('MockDemoSeeder (desa_terpadu) selesai dijalankan.');
    }

    private function seedMockPerangkatDesa(): void
    {
        $kades = PerangkatDesa::firstOrCreate(
            ['kelompok' => PerangkatDesa::KELOMPOK_PIMPINAN, 'jabatan' => 'Kepala Desa'],
            ['nama_pegawai' => 'Wayan Sudarmawan', 'nipd' => '19780412 201901 1 001', 'urutan' => 1, 'aktif' => true]
        );
        if (empty($kades->nama_pegawai) || empty($kades->nipd)) {
            $kades->update([
                'nama_pegawai' => $kades->nama_pegawai ?: 'Wayan Sudarmawan',
                'nipd' => $kades->nipd ?: '19780412 201901 1 001',
                'aktif' => true,
            ]);
        }

        $sekdes = PerangkatDesa::firstOrCreate(
            ['kelompok' => PerangkatDesa::KELOMPOK_SEKRETARIAT, 'jabatan' => 'Sekretaris Desa'],
            ['nama_pegawai' => 'Andi Pratama, S.Sos', 'nipd' => '19860315 201502 1 001', 'parent_id' => $kades->id_perangkat, 'urutan' => 1, 'aktif' => true]
        );
        $sekdes->update([
            'nama_pegawai' => $sekdes->nama_pegawai ?: 'Andi Pratama, S.Sos',
            'nipd' => $sekdes->nipd ?: '19860315 201502 1 001',
            'parent_id' => $kades->id_perangkat,
            'urutan' => 1,
            'aktif' => true,
        ]);

        $mockEntries = [
            // Sekretariat / Kepala Urusan & Staf Sekretariat
            ['kelompok' => PerangkatDesa::KELOMPOK_SEKRETARIAT, 'jabatan' => 'Kaur Tata Usaha & Umum', 'nama_pegawai' => 'Siti Aminah, S.AP', 'nipd' => '19900722 201803 2 002', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 2],
            ['kelompok' => PerangkatDesa::KELOMPOK_SEKRETARIAT, 'jabatan' => 'Kaur Keuangan', 'nama_pegawai' => 'Budi Santoso, S.E.', 'nipd' => '19891104 201701 1 003', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 3],
            ['kelompok' => PerangkatDesa::KELOMPOK_SEKRETARIAT, 'jabatan' => 'Kaur Perencanaan', 'nama_pegawai' => 'Rina Kusumawati, S.T.', 'nipd' => '19920518 201904 2 004', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 4],
            ['kelompok' => PerangkatDesa::KELOMPOK_SEKRETARIAT, 'jabatan' => 'Bendahara Desa', 'nama_pegawai' => 'Dian Permatasari, A.Md', 'nipd' => '19910812 201902 2 016', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 5],
            ['kelompok' => PerangkatDesa::KELOMPOK_SEKRETARIAT, 'jabatan' => 'Staf Sekretariat & Persuratan', 'nama_pegawai' => 'Fajar Nugroho', 'nipd' => '19950219 202006 1 017', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 6],
            ['kelompok' => PerangkatDesa::KELOMPOK_SEKRETARIAT, 'jabatan' => 'Staf Perencanaan & Musrenbang', 'nama_pegawai' => 'Nadia Safitri, S.PWK', 'nipd' => '19960708 202104 2 018', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 7],
            ['kelompok' => PerangkatDesa::KELOMPOK_SEKRETARIAT, 'jabatan' => 'Staf Umum & Perlengkapan', 'nama_pegawai' => 'Bagus Prasetyo', 'nipd' => '19931127 201909 1 019', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 8],

            // Pelaksana Teknis (Kasi), Kewilayahan (Kepala Dusun), & Staf Desa
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Staf Desa', 'nama_pegawai' => 'Dewi Lestari, A.Md', 'nipd' => '19940810 202001 2 005', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 1],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Kasi Pemerintahan', 'nama_pegawai' => 'Hendra Wijaya, S.IP', 'nipd' => '19870914 201602 1 006', 'wilayah' => null, 'parent_id' => $kades->id_perangkat, 'urutan' => 2],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Kasi Kesejahteraan', 'nama_pegawai' => 'Nurul Hidayah, S.Pd', 'nipd' => '19910228 201805 2 007', 'wilayah' => null, 'parent_id' => $kades->id_perangkat, 'urutan' => 3],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Kasi Pelayanan', 'nama_pegawai' => 'Agus Setiawan, S.Kom', 'nipd' => '19930611 201908 1 008', 'wilayah' => null, 'parent_id' => $kades->id_perangkat, 'urutan' => 4],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Kepala Dusun I', 'nama_pegawai' => 'Slamet Riyadi', 'nipd' => '19820403 201201 1 009', 'wilayah' => 'Dusun Krajan', 'parent_id' => $kades->id_perangkat, 'urutan' => 5],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Kepala Dusun II', 'nama_pegawai' => 'Supriyanto', 'nipd' => '19841219 201403 1 010', 'wilayah' => 'Dusun Ponggok', 'parent_id' => $kades->id_perangkat, 'urutan' => 6],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Kepala Dusun III', 'nama_pegawai' => 'Eko Prasetyo', 'nipd' => '19880825 201607 1 011', 'wilayah' => 'Dusun Jeblog', 'parent_id' => $kades->id_perangkat, 'urutan' => 7],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Kepala Dusun IV', 'nama_pegawai' => 'Hartono', 'nipd' => '19850117 201501 1 012', 'wilayah' => 'Dusun Umbul', 'parent_id' => $kades->id_perangkat, 'urutan' => 8],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Kepala Dusun V', 'nama_pegawai' => 'Mulyono', 'nipd' => '19830614 201305 1 020', 'wilayah' => 'Dusun Kradenan', 'parent_id' => $kades->id_perangkat, 'urutan' => 9],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Kepala Dusun VI', 'nama_pegawai' => 'Sutrisno', 'nipd' => '19861029 201508 1 021', 'wilayah' => 'Dusun Sidorejo', 'parent_id' => $kades->id_perangkat, 'urutan' => 10],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Staf Administrasi & Arsip', 'nama_pegawai' => 'Putri Wulandari', 'nipd' => '19960421 202102 2 013', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 11],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Staf Operator SID & Layanan', 'nama_pegawai' => 'Rizky Ramadhan, S.Kom', 'nipd' => '19971009 202201 1 014', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 12],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Staf Keuangan & Aset', 'nama_pegawai' => 'Fitri Handayani, A.Md', 'nipd' => '19950312 202106 2 015', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 13],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Staf Pelayanan Kependudukan', 'nama_pegawai' => 'Wahyu Kurniawan', 'nipd' => '19940507 202003 1 022', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 14],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Staf Pemberdayaan & UMKM', 'nama_pegawai' => 'Lilis Suryani, S.E.', 'nipd' => '19930916 202101 2 023', 'wilayah' => null, 'parent_id' => $sekdes->id_perangkat, 'urutan' => 15],
            ['kelompok' => PerangkatDesa::KELOMPOK_STAF, 'jabatan' => 'Staf Keamanan & Linmas', 'nama_pegawai' => 'Ahmad Fauzi', 'nipd' => '19890425 201807 1 024', 'wilayah' => null, 'parent_id' => $kades->id_perangkat, 'urutan' => 16],
        ];

        foreach ($mockEntries as $entry) {
            $record = PerangkatDesa::firstOrCreate(
                ['kelompok' => $entry['kelompok'], 'jabatan' => $entry['jabatan']],
                [
                    'nama_pegawai' => $entry['nama_pegawai'],
                    'nipd' => $entry['nipd'],
                    'wilayah' => $entry['wilayah'],
                    'parent_id' => $entry['parent_id'],
                    'urutan' => $entry['urutan'],
                    'aktif' => true,
                ]
            );
            $record->update([
                'nama_pegawai' => $record->nama_pegawai ?: $entry['nama_pegawai'],
                'nipd' => $record->nipd ?: $entry['nipd'],
                'wilayah' => $record->wilayah ?: $entry['wilayah'],
                'parent_id' => $entry['parent_id'],
                'urutan' => $entry['urutan'],
                'aktif' => true,
            ]);
        }
    }
}
