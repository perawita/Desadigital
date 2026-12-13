<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PortalSetting extends Model
{
    protected $table = 'portal_settings';
    protected $primaryKey = 'id_portal_setting';

    protected $fillable = [
        'tenant_id',
        'nama_desa',
        'hero_judul',
        'hero_deskripsi',
        'tentang_aktif',
        'tentang_label',
        'tentang_judul',
        'tentang_konten_kiri',
        'tentang_konten_kanan',
        'tentang_gambar',
        'geografis_aktif',
        'geografis_judul',
        'geografis_konten',
        'geografis_luas',
        'geografis_batas_utara',
        'geografis_batas_selatan',
        'geografis_batas_timur',
        'geografis_batas_barat',
        'visi_misi_aktif',
        'visi',
        'misi',
        'potensi_aktif',
        'potensi_judul',
        'potensi_konten',
        'perekonomian_aktif',
        'perekonomian_judul',
        'perekonomian_konten',
        'struktur_aktif',
        'struktur_label',
        'struktur_judul',
        'struktur_subjudul',
        'pengumuman_aktif',
        'pengumuman_label',
        'pengumuman_judul',
        'pengumuman_hari',
        'pengumuman_waktu',
        'pengumuman_catatan',
        'layanan_aktif',
        'layanan_judul',
        'layanan_subjudul',
        'cara_aktif',
        'cara_judul',
        'cara_langkah',
        'footer_aktif',
        'footer_nama',
        'footer_alamat',
        'footer_copyright',
    ];

    protected $casts = [
        'tentang_aktif'      => 'boolean',
        'geografis_aktif'    => 'boolean',
        'visi_misi_aktif'    => 'boolean',
        'potensi_aktif'      => 'boolean',
        'perekonomian_aktif' => 'boolean',
        'struktur_aktif'     => 'boolean',
        'pengumuman_aktif'   => 'boolean',
        'layanan_aktif'      => 'boolean',
        'cara_aktif'         => 'boolean',
        'cara_langkah'       => 'array',
        'footer_aktif'       => 'boolean',
    ];

    public static function defaults(): array
    {
        return [
            'nama_desa'            => 'Desa Digital',
            'hero_judul'           => 'Sistem Informasi Layanan Desa',
            'hero_deskripsi'       => 'Platform digital pelayanan pembuatan surat untuk masyarakat Desa Karombo. Ajukan permohonan surat secara online, mudah, cepat, dan transparan.',
            'tentang_aktif'        => true,
            'tentang_label'        => 'Profil Desa',
            'tentang_judul'        => 'Tentang Desa',
            'tentang_konten_kiri'  => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Curabitur pretium tincidunt lacus, nulla gravida orci a odio, et tempor incididunt tortor dignissim.\n\nInteger in mauris eu nibh euismod gravida. Duis ac tellus et risus vulputate vehicula. Donec lobortis risus a elit, et tempor orci consequat. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Proin pharetra nonummy pede, mauris et orci nec augue.",
            'tentang_konten_kanan' => "Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.\n\nNemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt.",
            'tentang_gambar'       => null,
            'geografis_aktif'      => true,
            'geografis_judul'      => 'Geografis Desa',
            'geografis_konten'     => 'Wilayah desa terdiri dari kawasan permukiman, pertanian, dan perbukitan yang strategis dengan akses jalan utama desa.',
            'geografis_luas'       => '± 450 Ha',
            'geografis_batas_utara'   => 'Desa Sebelah Utara',
            'geografis_batas_selatan' => 'Desa Sebelah Selatan',
            'geografis_batas_timur'   => 'Desa Sebelah Timur',
            'geografis_batas_barat'   => 'Desa Sebelah Barat',
            'visi_misi_aktif'      => true,
            'visi'                 => 'Terwujudnya desa yang maju, mandiri, transparan, dan sejahtera berbasis pelayanan digital.',
            'misi'                 => "Meningkatkan kualitas pelayanan administrasi publik berbasis digital.\nMengembangkan potensi UMKM, pertanian, dan pariwisata lokal.\nMemperkuat tata kelola pemerintahan desa yang transparan dan partisipatif.",
            'potensi_aktif'        => true,
            'potensi_judul'        => 'Potensi Desa',
            'potensi_konten'       => 'Desa memiliki potensi unggulan pada sektor pertanian, perkebunan, kerajinan UMKM lokal, serta wisata alam dan budaya.',
            'perekonomian_aktif'   => true,
            'perekonomian_judul'   => 'Perekonomian Desa',
            'perekonomian_konten'  => 'Perekonomian masyarakat ditopang oleh sektor pertanian, perdagangan hasil bumi, pelaku UMKM, serta jasa pariwisata desa.',
            'struktur_aktif'       => true,
            'struktur_label'       => 'Tata Kelola Pemerintahan',
            'struktur_judul'       => 'Struktur Organisasi Pemerintah Desa',
            'struktur_subjudul'    => null,
            'pengumuman_aktif'     => true,
            'pengumuman_label'     => 'Pengumuman',
            'pengumuman_judul'     => 'Jam Operasional Pelayanan Kantor Desa Karombo:',
            'pengumuman_hari'      => 'Senin - Jumat',
            'pengumuman_waktu'     => '08:00 - 15:30 WITA',
            'pengumuman_catatan'   => 'Pengajuan surat online dapat dilakukan 24 jam via portal ini. Verifikasi berkas diproses pada jam operasional kantor.',
            'layanan_aktif'        => true,
            'layanan_judul'        => 'Jenis Layanan Surat',
            'layanan_subjudul'     => 'Kami menyediakan berbagai jenis surat keterangan resmi dari Desa Karombo',
            'cara_aktif'           => true,
            'cara_judul'           => 'Cara Pengajuan Surat',
            'cara_langkah'         => [
                ['step' => '1', 'title' => 'Siapkan NIK',     'desc' => 'Pastikan NIK Anda sudah terdaftar di Kantor Desa.'],
                ['step' => '2', 'title' => 'Login ke Portal', 'desc' => 'Masuk menggunakan NIK dan PIN 6 digit Anda.'],
                ['step' => '3', 'title' => 'Ajukan Surat',    'desc' => 'Pilih jenis surat dan isi formulir pengajuan online.'],
                ['step' => '4', 'title' => 'Unduh Surat',     'desc' => 'Surat resmi siap diunduh setelah disetujui petugas.'],
            ],
            'footer_aktif'         => true,
            'footer_nama'          => 'Kantor Desa Karombo',
            'footer_alamat'        => 'Jln. Lintas Persiapan Karombo, Desa Karombo, NTB',
            'footer_copyright'     => 'Sistem Informasi Layanan Surat Desa Karombo - All rights reserved.',
        ];
    }

    public function getTentangGambarUrlAttribute(): string
    {
        if (!empty($this->tentang_gambar)) {
            if (Str::startsWith($this->tentang_gambar, ['http://', 'https://', '/'])) {
                return $this->tentang_gambar;
            }

            return asset('storage/' . ltrim($this->tentang_gambar, '/'));
        }

        return asset('images/icon-tentang-desa.png');
    }

    /**
     * @return array<int, string>
     */
    public function getTentangParagraphs(string $side): array
    {
        $defaults = self::defaults();
        $raw = $side === 'left'
            ? ($this->tentang_konten_kiri ?: $defaults['tentang_konten_kiri'])
            : ($this->tentang_konten_kanan ?: $defaults['tentang_konten_kanan']);

        $parts = preg_split("/\r?\n\s*\r?\n/", trim((string) $raw)) ?: [];

        return array_values(array_filter(array_map('trim', $parts), static fn (string $p): bool => $p !== ''));
    }

    /**
     * @return array<int, array{step: string, title: string, desc: string}>
     */
    public function getCaraLangkahList(): array
    {
        $steps = is_array($this->cara_langkah) && count($this->cara_langkah) > 0
            ? $this->cara_langkah
            : self::defaults()['cara_langkah'];

        $normalized = [];
        foreach (array_values($steps) as $idx => $item) {
            $normalized[] = [
                'step'  => (string) ($item['step'] ?? ($idx + 1)),
                'title' => (string) ($item['title'] ?? ''),
                'desc'  => (string) ($item['desc'] ?? ''),
            ];
        }

        return $normalized;
    }

    public static function getSettings(): self
    {
        if (!Schema::hasTable('portal_settings')) {
            return new self(self::defaults());
        }

        return self::firstOrCreate([], self::defaults());
    }

    /**
     * Build village transparency & index stats (Penduduk synced live from DB + APBDes, Stunting, Bansos, IDM, SDGs).
     */
    public static function getIndeksDesaStats(): array
    {
        $hasPenduduk = Schema::hasTable('penduduks');

        return [
            'penduduk' => [
                'total' => $hasPenduduk ? Penduduk::count() : 0,
                'kk' => $hasPenduduk ? Penduduk::distinct('no_kk')->count('no_kk') : 0,
                'laki' => $hasPenduduk ? Penduduk::where('jenis_kelamin', 'Laki-laki')->count() : 0,
                'perempuan' => $hasPenduduk ? Penduduk::where('jenis_kelamin', 'Perempuan')->count() : 0,
            ],
            'apbdes' => [
                'tahun' => date('Y'),
                'pendapatan' => 'Rp 2,45 M',
                'belanja' => 'Rp 2,11 M',
                'realisasi' => 86,
            ],
            'stunting' => [
                'balita' => 142,
                'kasus' => 4,
                'prevalensi' => '2,8%',
                'cakupan_gizi' => 98,
            ],
            'bansos' => [
                'total_kpm' => 128,
                'blt_dd' => 42,
                'pkh_bpnt' => 86,
                'tersalur' => 94,
            ],
            'idm' => [
                'skor' => '0,8420',
                'status' => 'Desa Mandiri',
                'iks' => '0,89',
                'ike' => '0,82',
                'ikl' => '0,81',
                'persen' => 84,
            ],
            'sdgs' => [
                'skor' => '78,4',
                'target_tercapai' => '15 / 18 Tujuan',
                'prioritas' => 'Desa Layak Air & Ekonomi Merata',
                'persen' => 78,
            ],
        ];
    }
}
