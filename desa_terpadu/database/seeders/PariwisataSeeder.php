<?php

namespace Database\Seeders;

use App\Models\Pariwisata;
use Illuminate\Database\Seeder;

class PariwisataSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_wisata'      => 'Bukit Panorama Karombo',
                'kategori'         => 'Wisata Alam',
                'pengelola_nama'   => 'Pokdarwis Pesona Karombo',
                'pengelola_nik'    => '5206010204870011',
                'lokasi'           => 'Dusun Bukit Sari, Desa Karombo',
                'kontak_pengelola' => '081298765401',
                'jam_buka'         => '05:30 - 18:00 WITA',
                'harga_tiket'      => 'Rp 10.000 / orang',
                'deskripsi'        => 'Destinasi wisata perbukitan dengan pemandangan matahari terbit, gardu pandang bambu, serta area berkemah keluarga yang sejuk dan asri.',
                'galeri'           => [],
                'is_published'     => true,
            ],
            [
                'nama_wisata'      => 'Air Terjun Tirta Lestari',
                'kategori'         => 'Wisata Air',
                'pengelola_nama'   => 'BUMDes Karombo Mandiri',
                'pengelola_nik'    => '5206011406840012',
                'lokasi'           => 'Kawasan Hutan Lindung Utara, Desa Karombo',
                'kontak_pengelola' => '081298765402',
                'jam_buka'         => '07:00 - 17:00 WITA',
                'harga_tiket'      => 'Rp 15.000 / orang',
                'deskripsi'        => 'Air terjun alami dengan kolam pemandian jernih, jalur trekking aman, gazebo istirahat, dan warung kuliner warga.',
                'galeri'           => [],
                'is_published'     => true,
            ],
            [
                'nama_wisata'      => 'Kampung Budaya & Agrowisata Kopi',
                'kategori'         => 'Wisata Edukasi',
                'pengelola_nama'   => 'Komunitas Tani & Budaya Desa',
                'pengelola_nik'    => '5206012009890013',
                'lokasi'           => 'Dusun Krajan, Desa Karombo',
                'kontak_pengelola' => '081298765403',
                'jam_buka'         => '08:00 - 17:00 WITA',
                'harga_tiket'      => 'Rp 20.000 / paket edukasi',
                'deskripsi'        => 'Wisata edukasi petik kopi, proses sangrai tradisional, serta pengenalan seni tenun dan kuliner khas Desa Karombo.',
                'galeri'           => [],
                'is_published'     => true,
            ],
        ];

        foreach ($items as $item) {
            Pariwisata::updateOrCreate(
                ['nama_wisata' => $item['nama_wisata']],
                $item
            );
        }
    }
}
