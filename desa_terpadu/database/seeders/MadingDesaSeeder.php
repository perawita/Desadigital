<?php

namespace Database\Seeders;

use App\Models\MadingDesa;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MadingDesaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'judul'          => 'Jadwal Pelayanan Administrasi Surat Online & Tatap Muka',
                'kategori'       => 'Pengumuman',
                'gambar'         => 'mading/pengumuman.svg',
                'ringkasan'      => 'Informasi jam operasional pelayanan kantor desa serta pengajuan surat keterangan secara online selama 24 jam.',
                'konten'         => "Pemerintah Desa menginformasikan bahwa pelayanan tatap muka di Kantor Desa dibuka setiap hari Senin hingga Jumat pukul 08.00 – 15.30 WITA.\n\nSementara itu, warga tetap dapat mengajukan permohonan surat keterangan secara online melalui Portal Desa selama 24 jam. Berkas yang masuk di luar jam kerja akan diverifikasi pada hari kerja berikutnya.",
                'tanggal_terbit' => Carbon::now()->subDays(1)->toDateString(),
                'penulis'        => 'Sekretariat Desa',
                'is_published'   => true,
            ],
            [
                'judul'          => 'Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) Tahun Anggaran Baru',
                'kategori'       => 'Berita Desa',
                'gambar'         => 'mading/berita-desa.svg',
                'ringkasan'      => 'Pemerintah Desa bersama BPD dan tokoh masyarakat membahas prioritas pembangunan infrastruktur dan pemberdayaan ekonomi.',
                'konten'         => "Bertempat di Aula Kantor Desa, telah dilaksanakan Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) yang dihadiri oleh Kepala Desa, perangkat desa, BPD, ketua RT/RW, serta perwakilan tokoh masyarakat.\n\nFokus pembahasan meliputi perbaikan jalan usaha tani, penguatan jaringan air bersih, serta dukungan modal dan promosi bagi pelaku UMKM lokal melalui portal digital desa.",
                'tanggal_terbit' => Carbon::now()->subDays(3)->toDateString(),
                'penulis'        => 'Admin Desa',
                'is_published'   => true,
            ],
            [
                'judul'          => 'Kegiatan Gotong Royong Bersih Lingkungan & Saluran Drainase',
                'kategori'       => 'Kegiatan',
                'gambar'         => 'mading/kegiatan.svg',
                'ringkasan'      => 'Warga bersama perangkat desa melaksanakan kerja bakti membersihkan saluran air dan area fasilitas umum.',
                'konten'         => "Dalam rangka menjaga kebersihan lingkungan dan mengantisipasi genangan air saat musim hujan, Pemerintah Desa mengajak seluruh warga untuk berpartisipasi dalam kegiatan gotong royong pada hari Minggu pagi pukul 07.00 WITA.\n\nTitik kumpul berada di halaman Kantor Desa dan masing-masing pos dusun. Diharapkan warga membawa peralatan kebersihan masing-masing.",
                'tanggal_terbit' => Carbon::now()->subDays(5)->toDateString(),
                'penulis'        => 'Kasi Kesejahteraan',
                'is_published'   => true,
            ],
            [
                'judul'          => 'Posyandu Balita & Lansia Rutin Bulan Ini',
                'kategori'       => 'Kesehatan',
                'gambar'         => 'mading/kesehatan.svg',
                'ringkasan'      => 'Pemeriksaan kesehatan gratis, penimbangan balita, serta pemberian makanan tambahan di Polindes Desa.',
                'konten'         => "Kader Posyandu bersama bidan desa akan menyelenggarakan kegiatan Posyandu Balita dan Lansia di Polindes Desa mulai pukul 08.30 WITA.\n\nLayanan yang tersedia meliputi penimbangan berat badan, pengukuran tinggi badan, imunisasi dasar, pemeriksaan tekanan darah, serta konsultasi gizi keluarga.",
                'tanggal_terbit' => Carbon::now()->subDays(7)->toDateString(),
                'penulis'        => 'Kader Kesehatan Desa',
                'is_published'   => true,
            ],
            [
                'judul'          => 'Pendaftaran Direktori UMKM & Produk Unggulan Desa Dibuka',
                'kategori'       => 'UMKM',
                'gambar'         => 'mading/umkm.svg',
                'ringkasan'      => 'Pelaku usaha mikro dan menengah di desa dapat mendaftarkan profil usahanya agar tampil di katalog resmi portal desa.',
                'konten'         => "Bagi warga yang memiliki usaha kuliner, kerajinan tangan, hasil pertanian olahan, maupun jasa, kini dapat mendaftarkan usahanya ke Operator Desa untuk ditampilkan pada halaman UMKM Portal Desa.\n\nCukup siapkan nama usaha, kategori, alamat lokasi, nomor WhatsApp aktif, serta foto produk terbaik Anda.",
                'tanggal_terbit' => Carbon::now()->subDays(10)->toDateString(),
                'penulis'        => 'Operator Desa',
                'is_published'   => true,
            ],
            [
                'judul'          => 'Pembaruan Nomor Kontak Darurat Desa Siaga 24 Jam',
                'kategori'       => 'Informasi',
                'gambar'         => 'mading/informasi.svg',
                'ringkasan'      => 'Daftar nomor telepon darurat Babinsa, Bhabinkamtibmas, Ambulans Desa, dan Damkar kini dapat diakses di portal.',
                'konten'         => "Untuk mempercepat penanganan kondisi darurat di wilayah desa, masyarakat dapat mengakses menu Kontak Darurat di Portal Desa.\n\nTersedia nomor kontak langsung petugas siaga, layanan ambulans desa, keamanan lingkungan, serta pemadam kebakaran terdekat yang dapat dihubungi langsung dari ponsel.",
                'tanggal_terbit' => Carbon::now()->subDays(12)->toDateString(),
                'penulis'        => 'Perangkat Desa',
                'is_published'   => true,
            ],
        ];

        foreach ($items as $item) {
            MadingDesa::updateOrCreate(
                ['judul' => $item['judul']],
                $item
            );
        }
    }
}
