<?php

namespace Database\Seeders;

use App\Models\PortalSetting;
use Illuminate\Database\Seeder;

class PortalSettingSeeder extends Seeder
{
    public function run(): void
    {
        $data = array_merge(PortalSetting::defaults(), [
            'nama_desa'            => 'Desa Karombo',
            'hero_judul'           => 'Sistem Informasi Layanan Desa Karombo',
            'hero_deskripsi'       => 'Platform digital pelayanan administrasi, informasi publik, UMKM, dan pariwisata untuk masyarakat Desa Karombo. Mudah, cepat, dan transparan.',
            'tentang_aktif'        => true,
            'tentang_label'        => 'Profil Desa',
            'tentang_judul'        => 'Tentang Desa Karombo',
            'tentang_konten_kiri'  => "Desa Karombo merupakan salah satu desa berkembang yang mengedepankan pelayanan publik berbasis teknologi digital untuk mempermudah warga dalam mengurus administrasi kependudukan dan surat keterangan secara daring.\n\nDengan dukungan perangkat desa yang aktif dan partisipasi masyarakat, Desa Karombo terus berupaya menghadirkan tata kelola pemerintahan yang transparan, akuntabel, dan responsif terhadap kebutuhan warga.",
            'tentang_konten_kanan' => "Selain pelayanan administrasi surat, portal ini juga menjadi pusat informasi resmi desa yang memuat profil geografis, visi dan misi pembangunan, mading informasi kegiatan, direktori UMKM lokal, destinasi pariwisata, serta layanan kontak darurat.\n\nMasyarakat dapat memantau perkembangan desa serta berkomunikasi langsung dengan petugas melalui fitur Asisten Chat kapan saja dan dari mana saja.",
            'geografis_aktif'      => true,
            'geografis_judul'      => 'Geografis Desa Karombo',
            'geografis_konten'     => 'Wilayah Desa Karombo terdiri atas kawasan permukiman warga, lahan pertanian produktif, perkebunan, serta perbukitan yang terhubung oleh akses jalan utama desa.',
            'geografis_luas'       => '± 450 Ha',
            'geografis_batas_utara'   => 'Desa Mekar Jaya',
            'geografis_batas_selatan' => 'Desa Sumber Makmur',
            'geografis_batas_timur'   => 'Desa Bukit Indah',
            'geografis_batas_barat'   => 'Desa Harapan Baru',
            'visi_misi_aktif'      => true,
            'visi'                 => 'Terwujudnya Desa Karombo yang maju, mandiri, transparan, dan sejahtera berbasis pelayanan digital.',
            'misi'                 => "1. Meningkatkan kualitas pelayanan administrasi publik berbasis digital yang cepat dan transparan.\n2. Mengembangkan potensi UMKM, pertanian, dan pariwisata lokal untuk meningkatkan ekonomi warga.\n3. Memperkuat tata kelola pemerintahan desa yang akuntabel, partisipatif, dan responsif.\n4. Membangun sarana prasarana desa yang berkelanjutan serta menjaga kerukunan masyarakat.",
            'potensi_aktif'        => true,
            'potensi_judul'        => 'Potensi Desa Karombo',
            'potensi_konten'       => 'Desa Karombo memiliki potensi unggulan di sektor pertanian padi dan palawija, perkebunan rakyat, kerajinan UMKM lokal, serta wisata alam perbukitan dan budaya desa yang asri.',
            'perekonomian_aktif'   => true,
            'perekonomian_judul'   => 'Perekonomian Desa',
            'perekonomian_konten'  => 'Perekonomian masyarakat Desa Karombo ditopang oleh sektor pertanian, perdagangan hasil bumi, pelaku UMKM kuliner dan kerajinan, serta jasa wisata lokal yang terus bertumbuh.',
            'struktur_aktif'       => true,
            'struktur_label'       => 'Tata Kelola Pemerintahan',
            'struktur_judul'       => 'Struktur Organisasi Pemerintah Desa',
            'struktur_subjudul'    => 'Susunan organisasi Pemerintah Desa Karombo yang terdiri dari Kepala Desa, Sekretaris Desa, dan Staf Desa.',
            'pengumuman_aktif'     => true,
            'pengumuman_label'     => 'Pengumuman',
            'pengumuman_judul'     => 'Jam Operasional Pelayanan Kantor Desa Karombo:',
            'pengumuman_hari'      => 'Senin - Jumat',
            'pengumuman_waktu'     => '08:00 - 15:30 WITA',
            'pengumuman_catatan'   => 'Pengajuan surat online dapat dilakukan 24 jam via portal ini. Verifikasi berkas diproses pada jam operasional kantor.',
            'layanan_aktif'        => true,
            'layanan_judul'        => 'Jenis Layanan Surat',
            'layanan_subjudul'     => 'Kami menyediakan berbagai jenis surat keterangan resmi dari Pemerintah Desa Karombo.',
            'cara_aktif'           => true,
            'cara_judul'           => 'Cara Pengajuan Surat',
            'footer_aktif'         => true,
            'footer_nama'          => 'Kantor Desa Karombo',
            'footer_alamat'        => 'Jln. Lintas Persiapan Karombo, Desa Karombo, NTB',
            'footer_copyright'     => 'Sistem Informasi Layanan Desa Karombo - All rights reserved.',
        ]);

        $existing = PortalSetting::first();
        if ($existing) {
            $existing->update($data);
        } else {
            PortalSetting::create($data);
        }
    }
}
