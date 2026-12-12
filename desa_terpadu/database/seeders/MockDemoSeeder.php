<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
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

        $this->command?->info('MockDemoSeeder (desa_terpadu) selesai dijalankan.');
    }
}
