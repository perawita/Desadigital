<?php

namespace Database\Seeders;

use App\Models\KontakDarurat;
use Illuminate\Database\Seeder;

class KontakDaruratSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kategori'      => 'babinsa',
                'nama_instansi' => 'Pos Babinsa Desa Karombo',
                'nama_petugas'  => 'Serda Budi Santoso',
                'nomor_telepon' => '081122334401',
                'alamat_pos'    => 'Kantor Koramil / Pos Babinsa Desa Karombo',
                'keterangan'    => 'Siaga keamanan wilayah & penanganan bencana desa 24 jam.',
                'urutan'        => 1,
                'is_published'  => true,
            ],
            [
                'kategori'      => 'bhabinkamtibmas',
                'nama_instansi' => 'Bhabinkamtibmas Polsek Karombo',
                'nama_petugas'  => 'Aiptu Rahmat Hidayat',
                'nomor_telepon' => '081122334402',
                'alamat_pos'    => 'Pos Kamtibmas Desa Karombo',
                'keterangan'    => 'Layanan pengaduan kamtibmas dan ketertiban masyarakat.',
                'urutan'        => 2,
                'is_published'  => true,
            ],
            [
                'kategori'      => 'ambulan',
                'nama_instansi' => 'Ambulans Siaga & Puskesmas Pembantu',
                'nama_petugas'  => 'Tim Medis Siaga Desa',
                'nomor_telepon' => '081122334403',
                'alamat_pos'    => 'Polindes / Pustu Desa Karombo',
                'keterangan'    => 'Layanan darurat medis dan rujukan ambulans desa 24 jam.',
                'urutan'        => 3,
                'is_published'  => true,
            ],
            [
                'kategori'      => 'damkar',
                'nama_instansi' => 'Pos Pemadam Kebakaran Kecamatan',
                'nama_petugas'  => 'Regu Piket Damkar',
                'nomor_telepon' => '081122334404',
                'alamat_pos'    => 'Pos Damkar Wilayah Karombo',
                'keterangan'    => 'Penanganan darurat kebakaran rumah, lahan, dan penyelamatan.',
                'urutan'        => 4,
                'is_published'  => true,
            ],
        ];

        foreach ($items as $item) {
            KontakDarurat::updateOrCreate(
                [
                    'kategori'      => $item['kategori'],
                    'nama_instansi' => $item['nama_instansi'],
                ],
                $item
            );
        }
    }
}
