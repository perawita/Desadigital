<?php

namespace Database\Seeders;

use App\Models\Umkm;
use Illuminate\Database\Seeder;

class UmkmSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_usaha'     => 'Kopi Robusta Karombo',
                'kategori'       => 'Kuliner',
                'pemilik_nama'   => 'Hendra Wijaya',
                'pemilik_nik'    => '5206010101880001',
                'lokasi'         => 'Dusun Sumber Rejeki RT 02/01, Desa Karombo',
                'kontak_penjual' => '081234567801',
                'deskripsi'      => 'Usaha pengolahan biji kopi robusta pilihan hasil panen petani lokal Desa Karombo yang disangrai secara tradisional.',
                'produk'         => [
                    ['nama' => 'Kopi Bubuk Robusta 250g', 'harga' => '35000', 'deskripsi' => 'Kopi bubuk murni sangrai medium-dark'],
                    ['nama' => 'Roasted Bean Robusta 500g', 'harga' => '65000', 'deskripsi' => 'Biji kopi sangrai siap giling'],
                ],
                'galeri'         => [],
                'is_published'   => true,
            ],
            [
                'nama_usaha'     => 'Tenun & Kerajinan Bambu Lestari',
                'kategori'       => 'Kerajinan',
                'pemilik_nama'   => 'Siti Aminah',
                'pemilik_nik'    => '5206014505900002',
                'lokasi'         => 'Dusun Krajan RT 04/02, Desa Karombo',
                'kontak_penjual' => '081234567802',
                'deskripsi'      => 'Kelompok perajin anyaman bambu dan kain tenun motif khas desa yang memproduksi perlengkapan rumah tangga dan suvenir.',
                'produk'         => [
                    ['nama' => 'Keranjang Anyaman Bambu', 'harga' => '45000', 'deskripsi' => 'Keranjang serbaguna ramah lingkungan'],
                    ['nama' => 'Selendang Tenun Motif Desa', 'harga' => '120000', 'deskripsi' => 'Tenun tangan benang katun alami'],
                ],
                'galeri'         => [],
                'is_published'   => true,
            ],
            [
                'nama_usaha'     => 'Madu Hutan Asli Karombo',
                'kategori'       => 'Olahan Pangan',
                'pemilik_nama'   => 'Ahmad Fauzi',
                'pemilik_nik'    => '5206011208850003',
                'lokasi'         => 'Dusun Bukit Sari RT 01/03, Desa Karombo',
                'kontak_penjual' => '081234567803',
                'deskripsi'      => 'Madu hutan murni hasil panen lestari dari kawasan perbukitan desa tanpa campuran pemanis buatan.',
                'produk'         => [
                    ['nama' => 'Madu Hutan Botol 350ml', 'harga' => '75000', 'deskripsi' => 'Madu murni kemasan botol kaca'],
                    ['nama' => 'Madu Hutan Botol 650ml', 'harga' => '135000', 'deskripsi' => 'Kemasan hemat keluarga'],
                ],
                'galeri'         => [],
                'is_published'   => true,
            ],
            [
                'nama_usaha'     => 'Keripik Pisang & Singkong Barokah',
                'kategori'       => 'Kuliner',
                'pemilik_nama'   => 'Dewi Kartika',
                'pemilik_nik'    => '5206015503920004',
                'lokasi'         => 'Dusun Tengah RT 03/01, Desa Karombo',
                'kontak_penjual' => '081234567804',
                'deskripsi'      => 'Camilan renyah berbahan pisang kepok dan singkong segar dari kebun warga dengan berbagai varian rasa.',
                'produk'         => [
                    ['nama' => 'Keripik Pisang Cokelat 200g', 'harga' => '18000', 'deskripsi' => 'Rasa cokelat lumer tanpa pengawet'],
                    ['nama' => 'Keripik Singkong Balado 200g', 'harga' => '15000', 'deskripsi' => 'Pedas manis gurih'],
                ],
                'galeri'         => [],
                'is_published'   => true,
            ],
        ];

        foreach ($items as $item) {
            Umkm::updateOrCreate(
                ['nama_usaha' => $item['nama_usaha']],
                $item
            );
        }
    }
}
