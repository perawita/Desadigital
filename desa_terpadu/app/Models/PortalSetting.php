<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PortalSetting extends Model
{
    protected $table = 'portal_settings';
    protected $primaryKey = 'id_portal_setting';

    protected $fillable = [
        'tenant_id',
        'nama_desa',
        'logo_desa',
        'logo_desa_original',
        'hero_judul',
        'hero_deskripsi',
        'hero_cta_text',
        'hero_cta_url',
        'hero_images',
        'sambutan_aktif',
        'sambutan_judul',
        'sambutan_kutipan',
        'sambutan_isi',
        'sambutan_foto',
        'sambutan_foto_original',
        'tentang_aktif',
        'tentang_label',
        'tentang_judul',
        'tentang_konten_kiri',
        'tentang_konten_kanan',
        'tentang_gambar',
        'sejarah_aktif',
        'sejarah_judul',
        'sejarah_konten',
        'sejarah_fase',
        'geografis_aktif',
        'geografis_judul',
        'geografis_konten',
        'geografis_luas',
        'lokasi_latitude',
        'lokasi_longitude',
        'lokasi_nama',
        'lokasi_alamat',
        'peta_animasi_aktif',
        'peta_animasi_kecepatan',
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
        'page_headers',
    ];

    protected $casts = [
        'hero_images'        => 'array',
        'sambutan_aktif'     => 'boolean',
        'tentang_aktif'      => 'boolean',
        'sejarah_aktif'      => 'boolean',
        'sejarah_fase'       => 'array',
        'geografis_aktif'    => 'boolean',
        'lokasi_latitude'    => 'float',
        'lokasi_longitude'   => 'float',
        'peta_animasi_aktif' => 'boolean',
        'visi_misi_aktif'    => 'boolean',
        'potensi_aktif'      => 'boolean',
        'perekonomian_aktif' => 'boolean',
        'struktur_aktif'     => 'boolean',
        'pengumuman_aktif'   => 'boolean',
        'layanan_aktif'      => 'boolean',
        'cara_aktif'         => 'boolean',
        'cara_langkah'       => 'array',
        'footer_aktif'       => 'boolean',
        'page_headers'       => 'array',
    ];

    public static function defaults(): array
    {
        return [
            'nama_desa'            => 'Desa Digital',
            'logo_desa'            => null,
            'hero_judul'           => 'Sistem Informasi Layanan Desa',
            'hero_deskripsi'       => 'Platform digital pelayanan pembuatan surat untuk masyarakat Desa Karombo. Ajukan permohonan surat secara online, mudah, cepat, dan transparan.',
            'hero_cta_text'        => 'Masuk ke Layanan',
            'hero_cta_url'         => '/login',
            'tentang_aktif'        => true,
            'tentang_label'        => 'Profil Desa',
            'tentang_judul'        => 'Tentang Desa',
            'tentang_konten_kiri'  => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Curabitur pretium tincidunt lacus, nulla gravida orci a odio, et tempor incididunt tortor dignissim.\n\nInteger in mauris eu nibh euismod gravida. Duis ac tellus et risus vulputate vehicula. Donec lobortis risus a elit, et tempor orci consequat. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Proin pharetra nonummy pede, mauris et orci nec augue.",
            'tentang_konten_kanan' => "Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.\n\nNemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt.",
            'tentang_gambar'       => null,
            'sejarah_aktif'        => true,
            'sejarah_judul'        => null,
            'sejarah_konten'       => null,
            'sejarah_fase'         => [
                ['title' => 'Fase Awal', 'desc' => 'Pembentukan dusun-dusun perintis dan penguatan lembaga adat serta musyawarah desa.'],
                ['title' => 'Fase Pembangunan', 'desc' => 'Penataan infrastruktur jalan desa, irigasi pertanian, dan fasilitas pelayanan warga.'],
                ['title' => 'Era Digital', 'desc' => 'Transformasi pelayanan surat online, katalog UMKM, pariwisata, dan informasi publik terpadu.'],
            ],
            'geografis_aktif'      => true,
            'geografis_judul'      => 'Geografis Desa',
            'geografis_konten'     => 'Wilayah desa terdiri dari kawasan permukiman, pertanian, dan perbukitan yang strategis dengan akses jalan utama desa.',
            'geografis_luas'       => '± 450 Ha',
            'lokasi_latitude'      => -8.1813375,
            'lokasi_longitude'     => 117.7172656,
            'lokasi_nama'          => 'Kantor Desa Karombo',
            'lokasi_alamat'        => 'RP98+FW6, Persiapan Karombo, Kec. Pekat, Kabupaten Dompu, Nusa Tenggara Bar. 84261',
            'peta_animasi_aktif'   => true,
            'peta_animasi_kecepatan' => 'normal',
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
            'footer_alamat'        => 'RP98+FW6, Persiapan Karombo, Kec. Pekat, Kabupaten Dompu, Nusa Tenggara Bar. 84261',
            'footer_copyright'     => 'Sistem Informasi Layanan Surat Desa Karombo - All rights reserved.',
        ];
    }

    protected static function booted(): void
    {
        $flush = static function (): void {
            Cache::forget('portal_settings_global');
        };
        static::saved($flush);
        static::deleted($flush);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (!empty($this->logo_desa)) {
            if (Str::startsWith($this->logo_desa, ['http://', 'https://', '/'])) {
                return $this->logo_desa;
            }

            $ver = substr(md5((string) $this->logo_desa . '|' . ($this->updated_at?->timestamp ?? 0)), 0, 10);

            return asset('storage/' . ltrim($this->logo_desa, '/')) . '?v=' . $ver;
        }

        return null;
    }

    public function getLogoOriginalUrlAttribute(): ?string
    {
        if (!empty($this->logo_desa_original)) {
            if (Str::startsWith($this->logo_desa_original, ['http://', 'https://', '/'])) {
                return $this->logo_desa_original;
            }

            return asset('storage/' . ltrim($this->logo_desa_original, '/'));
        }

        return null;
    }

    /**
     * Returns resolved public/editor hero & header text for sub-pages (mading, umkm, pariwisata, kontak_darurat).
     *
     * @return array<string, string>
     */
    public function getPageHeader(string $module): array
    {
        $desa = trim((string) ($this->nama_desa ?? '')) ?: 'Desa Digital';
        $defaults = [
            'mading' => [
                'eyebrow'        => 'Informasi • Kabar & Pengumuman',
                'title'          => 'Mading ' . $desa,
                'description'    => 'Berita kegiatan, pengumuman resmi pemerintah desa, serta agenda kemasyarakatan terbaru.',
                'aside_title'    => 'Lihat Galeri Desa',
                'aside_subtitle' => 'Dokumentasi kegiatan & foto desa',
                'wall_title'     => 'Kabar & Pengumuman Terbaru',
                'wall_subtitle'  => 'Informasi resmi pemerintah desa, agenda kegiatan, dan layanan warga.',
            ],
            'umkm' => [
                'eyebrow'        => 'Ekonomi Masyarakat',
                'title'          => 'UMKM ' . $desa,
                'description'    => 'Temukan produk unggulan, lokasi usaha, kontak penjual, dan galeri UMKM masyarakat desa.',
                'aside_title'    => 'Lihat Pariwisata Desa',
                'aside_subtitle' => 'Destinasi & wisata unggulan desa',
                'wall_title'     => '',
                'wall_subtitle'  => '',
            ],
            'pariwisata' => [
                'eyebrow'        => 'Unggulan Daerah',
                'title'          => 'Pariwisata ' . $desa,
                'description'    => 'Jelajahi destinasi wisata, informasi pengelola, lokasi, serta galeri wisata desa.',
                'aside_title'    => 'Lihat UMKM Desa',
                'aside_subtitle' => 'Produk & pelaku usaha warga',
                'wall_title'     => '',
                'wall_subtitle'  => '',
            ],
            'kontak_darurat' => [
                'eyebrow'        => 'Layanan Tanggap Darurat • Siaga 24 Jam',
                'title'          => 'Kontak Darurat ' . $desa,
                'description'    => 'Akses cepat nomor telepon resmi petugas keamanan, layanan medis ambulans, dan pemadam kebakaran wilayah ' . $desa . '.',
                'aside_title'    => 'Panggilan Darurat Nasional',
                'aside_subtitle' => '',
                'wall_title'     => '',
                'wall_subtitle'  => '',
            ],
        ];

        $base = $defaults[$module] ?? [
            'eyebrow' => '', 'title' => $desa, 'description' => '',
            'aside_title' => '', 'aside_subtitle' => '', 'wall_title' => '', 'wall_subtitle' => '',
        ];

        $savedAll = is_array($this->page_headers) ? $this->page_headers : [];
        $saved = is_array($savedAll[$module] ?? null) ? $savedAll[$module] : [];

        $merged = $base;
        foreach ($base as $k => $v) {
            if (isset($saved[$k]) && trim((string) $saved[$k]) !== '') {
                $merged[$k] = trim((string) $saved[$k]);
            }
        }

        return $merged;
    }

    /**
     * Returns database-backed Village Office map coordinates, info, and satellite animation settings.
     *
     * @return array{lat: float, lng: float, nama: string, alamat: string, animasi_aktif: bool, kecepatan: string}
     */
    public function getMapConfig(): array
    {
        $isPonggok = stripos((string) ($this->nama_desa ?? ''), 'ponggok') !== false;
        $fallbackLat = $isPonggok ? -7.614200 : -8.1813375;
        $fallbackLng = $isPonggok ? 110.635600 : 117.7172656;

        $lat = ($this->lokasi_latitude !== null && (float) $this->lokasi_latitude !== 0.0)
            ? (float) $this->lokasi_latitude
            : $fallbackLat;
        $lng = ($this->lokasi_longitude !== null && (float) $this->lokasi_longitude !== 0.0)
            ? (float) $this->lokasi_longitude
            : $fallbackLng;

        $namaDesa = trim((string) ($this->nama_desa ?? '')) ?: 'Desa Karombo';
        $namaLokasi = trim((string) ($this->lokasi_nama ?? '')) ?: ('Kantor ' . $namaDesa);
        $alamat = trim((string) ($this->lokasi_alamat ?? ''))
            ?: (trim((string) ($this->footer_alamat ?? '')) ?: 'RP98+FW6, Persiapan Karombo, Kec. Pekat, Kabupaten Dompu, Nusa Tenggara Bar. 84261');

        $kecepatan = in_array((string) $this->peta_animasi_kecepatan, ['lambat', 'normal', 'cepat'], true)
            ? (string) $this->peta_animasi_kecepatan
            : 'normal';

        return [
            'lat'           => $lat,
            'lng'           => $lng,
            'nama'          => $namaLokasi,
            'alamat'        => $alamat,
            'animasi_aktif' => (bool) ($this->peta_animasi_aktif ?? true),
            'kecepatan'     => $kecepatan,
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
     * Format a rupiah amount into compact Miliar / Juta notation for public transparency cards.
     */
    private static function formatRupiahRingkas(float $amount): string
    {
        if ($amount >= 1_000_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000_000, 2, ',', '.') . ' M';
        }
        if ($amount >= 1_000_000) {
            $decimals = $amount >= 100_000_000 ? 0 : 1;
            return 'Rp ' . number_format($amount / 1_000_000, $decimals, ',', '.') . ' Jt';
        }

        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Format an Indonesian phone number into a wa.me deep link (or null if invalid).
     */
    public static function formatWhatsAppUrl(?string $phone, string $message = ''): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (strlen($digits) < 9) {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }

        $url = 'https://wa.me/' . $digits;
        if ($message !== '') {
            $url .= '?text=' . rawurlencode($message);
        }

        return $url;
    }

    /**
     * Build per-year APBDes summaries & breakdowns keyed descending by fiscal year.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getApbdesPerTahun(): array
    {
        $currentYear = (int) date('Y');
        $colors = ['bg-[#008035]', 'bg-[#006B2C]', 'bg-[#FEC700]', 'bg-amber-300', 'bg-emerald-500'];
        $sumberLabels = [
            'DD'      => 'Dana Desa (APBN)',
            'ADD'     => 'Alokasi Dana Desa (ADD)',
            'PADes'   => 'Pendapatan Asli Desa (PADes)',
            'BUMDes'  => 'Kontribusi BUMDes & Usaha Desa',
            'Bantuan' => 'Bantuan Keuangan Provinsi/Kab.',
            'Lainnya' => 'Sumber Pendapatan Lainnya',
        ];

        $dbRowsByYear = collect();
        if (Schema::hasTable('apbdes_anggarans')) {
            $dbRowsByYear = ApbdesAnggaran::query()
                ->orderByDesc('tahun')
                ->orderBy('kode_rekening')
                ->get()
                ->groupBy('tahun');
        }

        // Reference yearly breakdown used when a fiscal year has no itemized DB entries yet.
        $buildFallbackYear = static function (int $year, float $dd, float $add, float $pades, float $bagiHasil, array $belanjaRatios): array {
            $totalPagu = $dd + $add + $pades + $bagiHasil;
            $sources = [
                ['label' => 'Dana Desa (APBN)',             'val' => $dd,        'color' => 'bg-[#008035]'],
                ['label' => 'Alokasi Dana Desa (ADD)',      'val' => $add,       'color' => 'bg-[#006B2C]'],
                ['label' => 'Pendapatan Asli Desa (BUMDes)','val' => $pades,     'color' => 'bg-[#FEC700]'],
                ['label' => 'Bagi Hasil Pajak & Retribusi', 'val' => $bagiHasil, 'color' => 'bg-amber-300'],
            ];

            $pendapatanItems = [];
            foreach ($sources as $src) {
                $pendapatanItems[] = [
                    'label'   => $src['label'],
                    'ringkas' => self::formatRupiahRingkas($src['val']),
                    'nominal' => 'Rp ' . number_format($src['val'], 0, ',', '.'),
                    'persen'  => (int) round(($src['val'] / max(1, $totalPagu)) * 100),
                    'color'   => $src['color'],
                ];
            }

            $totalBelanja = 0.0;
            $belanjaItems = [];
            foreach ($belanjaRatios as $bItem) {
                $totalBelanja += (float) $bItem['val'];
                $belanjaItems[] = [
                    'label'   => $bItem['label'],
                    'ringkas' => self::formatRupiahRingkas((float) $bItem['val']),
                    'nominal' => 'Rp ' . number_format((float) $bItem['val'], 0, ',', '.'),
                    'persen'  => (int) $bItem['persen'],
                ];
            }

            return [
                'tahun'            => $year,
                'source'           => 'referensi',
                'pendapatan'       => self::formatRupiahRingkas($totalPagu),
                'belanja'          => self::formatRupiahRingkas($totalBelanja),
                'realisasi'        => (int) min(100, round(($totalBelanja / max(1, $totalPagu)) * 100)),
                'pendapatan_items' => $pendapatanItems,
                'belanja_items'    => $belanjaItems,
            ];
        };

        $fallbackProfiles = [
            $currentYear => $buildFallbackYear($currentYear, 1_180_000_000, 640_000_000, 450_000_000, 180_000_000, [
                ['label' => 'Pembangunan Infrastruktur & Fasilitas Desa', 'val' => 920_000_000, 'persen' => 89],
                ['label' => 'Penyelenggaraan Pemerintahan & Layanan',     'val' => 610_000_000, 'persen' => 88],
                ['label' => 'Pemberdayaan Ekonomi & UMKM Warga',          'val' => 360_000_000, 'persen' => 82],
                ['label' => 'Pembinaan Kemasyarakatan & Pemuda',          'val' => 145_000_000, 'persen' => 79],
                ['label' => 'Tanggap Bencana & Keadaan Mendesak',         'val' => 75_000_000,  'persen' => 75],
            ]),
            $currentYear - 1 => $buildFallbackYear($currentYear - 1, 1_120_000_000, 605_000_000, 390_000_000, 165_000_000, [
                ['label' => 'Pembangunan Infrastruktur & Fasilitas Desa', 'val' => 940_000_000, 'persen' => 96],
                ['label' => 'Penyelenggaraan Pemerintahan & Layanan',     'val' => 590_000_000, 'persen' => 95],
                ['label' => 'Pemberdayaan Ekonomi & UMKM Warga',          'val' => 340_000_000, 'persen' => 92],
                ['label' => 'Pembinaan Kemasyarakatan & Pemuda',          'val' => 150_000_000, 'persen' => 90],
                ['label' => 'Tanggap Bencana & Keadaan Mendesak',         'val' => 92_000_000,  'persen' => 88],
            ]),
            $currentYear - 2 => $buildFallbackYear($currentYear - 2, 1_050_000_000, 560_000_000, 320_000_000, 150_000_000, [
                ['label' => 'Pembangunan Infrastruktur & Fasilitas Desa', 'val' => 885_000_000, 'persen' => 95],
                ['label' => 'Penyelenggaraan Pemerintahan & Layanan',     'val' => 545_000_000, 'persen' => 94],
                ['label' => 'Pemberdayaan Ekonomi & UMKM Warga',          'val' => 295_000_000, 'persen' => 91],
                ['label' => 'Pembinaan Kemasyarakatan & Pemuda',          'val' => 140_000_000, 'persen' => 89],
                ['label' => 'Tanggap Bencana & Keadaan Mendesak',         'val' => 85_000_000,  'persen' => 85],
            ]),
        ];

        $allYears = collect([$currentYear, $currentYear - 1, $currentYear - 2])
            ->merge($dbRowsByYear->keys()->map(fn ($y) => (int) $y))
            ->unique()
            ->sortDesc()
            ->values();

        $perTahun = [];
        foreach ($allYears as $year) {
            $rows = $dbRowsByYear->get($year);
            if ($rows && $rows->isNotEmpty()) {
                $totalPagu = (float) $rows->sum('pagu_anggaran');
                $totalRealisasi = (float) $rows->sum('realisasi_anggaran');

                if ($totalPagu > 0) {
                    $pendapatanItems = [];
                    $idx = 0;
                    foreach ($rows->groupBy('sumber_dana') as $kode => $group) {
                        $sumPagu = (float) $group->sum('pagu_anggaran');
                        if ($sumPagu <= 0) {
                            continue;
                        }
                        $pendapatanItems[] = [
                            'label'   => $sumberLabels[$kode] ?? (string) $kode,
                            'ringkas' => self::formatRupiahRingkas($sumPagu),
                            'nominal' => 'Rp ' . number_format($sumPagu, 0, ',', '.'),
                            'persen'  => (int) round(($sumPagu / $totalPagu) * 100),
                            'color'   => $colors[$idx % count($colors)],
                        ];
                        $idx++;
                    }

                    $belanjaItems = [];
                    foreach ($rows->groupBy('bidang') as $bidang => $group) {
                        $bPagu = (float) $group->sum('pagu_anggaran');
                        $bRealisasi = (float) $group->sum('realisasi_anggaran');
                        $belanjaItems[] = [
                            'label'   => (string) $bidang,
                            'ringkas' => self::formatRupiahRingkas($bRealisasi > 0 ? $bRealisasi : $bPagu),
                            'nominal' => 'Rp ' . number_format($bRealisasi > 0 ? $bRealisasi : $bPagu, 0, ',', '.'),
                            'persen'  => $bPagu > 0 ? (int) min(100, round(($bRealisasi / $bPagu) * 100)) : 0,
                        ];
                    }

                    $perTahun[$year] = [
                        'tahun'            => $year,
                        'source'           => 'database',
                        'pendapatan'       => self::formatRupiahRingkas($totalPagu),
                        'belanja'          => self::formatRupiahRingkas($totalRealisasi),
                        'realisasi'        => (int) min(100, round(($totalRealisasi / $totalPagu) * 100)),
                        'pendapatan_items' => $pendapatanItems,
                        'belanja_items'    => $belanjaItems,
                    ];
                    continue;
                }
            }

            if (isset($fallbackProfiles[$year])) {
                $perTahun[$year] = $fallbackProfiles[$year];
            }
        }

        return $perTahun;
    }

    /**
     * Build village transparency & index stats (Penduduk synced live from DB + APBDes, Stunting, Bansos, IDM, SDGs).
     */
    public static function getIndeksDesaStats(?int $apbdesYear = null): array
    {
        $hasPenduduk = Schema::hasTable('penduduks');
        $apbdesPerTahun = self::getApbdesPerTahun();
        $selectedYear = ($apbdesYear !== null && isset($apbdesPerTahun[$apbdesYear]))
            ? $apbdesYear
            : (int) array_key_first($apbdesPerTahun);
        $activeApbdes = $apbdesPerTahun[$selectedYear] ?? reset($apbdesPerTahun);

        return [
            'penduduk' => [
                'total' => $hasPenduduk ? Penduduk::count() : 0,
                'kk' => $hasPenduduk ? Penduduk::distinct('no_kk')->count('no_kk') : 0,
                'laki' => $hasPenduduk ? Penduduk::where('jenis_kelamin', 'Laki-laki')->count() : 0,
                'perempuan' => $hasPenduduk ? Penduduk::where('jenis_kelamin', 'Perempuan')->count() : 0,
            ],
            'apbdes'           => $activeApbdes,
            'apbdes_per_tahun' => $apbdesPerTahun,
            'stunting' => (function () {
                if (Schema::hasTable('desa_indeks_stats')) {
                    $st = DesaIndeksStat::current();
                    return [
                        'balita'       => (int) $st->stunting_balita,
                        'kasus'        => (int) $st->stunting_kasus,
                        'prevalensi'   => $st->stunting_prevalensi,
                        'cakupan_gizi' => (int) $st->stunting_cakupan_gizi,
                    ];
                }
                return [
                    'balita'       => 142,
                    'kasus'        => 4,
                    'prevalensi'   => '2,8%',
                    'cakupan_gizi' => 98,
                ];
            })(),
            'bansos' => (function () {
                if (Schema::hasTable('desa_indeks_stats')) {
                    $st = DesaIndeksStat::current();
                    return [
                        'total_kpm' => $st->total_kpm,
                        'blt_dd'    => (int) $st->bansos_blt_dd,
                        'pkh_bpnt'  => (int) $st->bansos_pkh_bpnt,
                        'tersalur'  => (int) $st->bansos_tersalur,
                    ];
                }
                return [
                    'total_kpm' => 128,
                    'blt_dd'    => 42,
                    'pkh_bpnt'  => 86,
                    'tersalur'  => 94,
                ];
            })(),
            'idm' => (function () {
                if (Schema::hasTable('desa_indeks_stats')) {
                    $st = DesaIndeksStat::current();
                    $skorFloat = (float) $st->idm_skor;
                    return [
                        'skor'   => number_format($skorFloat, 4, ',', '.'),
                        'status' => $st->idm_status ?: 'Desa Mandiri',
                        'iks'    => number_format((float) $st->idm_iks, 2, ',', '.'),
                        'ike'    => number_format((float) $st->idm_ike, 2, ',', '.'),
                        'ikl'    => number_format((float) $st->idm_ikl, 2, ',', '.'),
                        'persen' => (int) min(100, round($skorFloat * 100)),
                    ];
                }
                return [
                    'skor'   => '0,8420',
                    'status' => 'Desa Mandiri',
                    'iks'    => '0,89',
                    'ike'    => '0,82',
                    'ikl'    => '0,81',
                    'persen' => 84,
                ];
            })(),
            'sdgs' => (function () {
                if (Schema::hasTable('desa_indeks_stats')) {
                    $st = DesaIndeksStat::current();
                    $skorFloat = (float) $st->sdgs_skor;
                    return [
                        'skor'            => number_format($skorFloat, 1, ',', '.'),
                        'target_tercapai' => "{$st->sdgs_target_tercapai} / {$st->sdgs_total_target} Tujuan",
                        'prioritas'       => $st->sdgs_prioritas ?: 'Desa Layak Air & Ekonomi Merata',
                        'persen'          => (int) min(100, round($skorFloat)),
                    ];
                }
                return [
                    'skor'            => '78,4',
                    'target_tercapai' => '15 / 18 Tujuan',
                    'prioritas'       => 'Desa Layak Air & Ekonomi Merata',
                    'persen'          => 78,
                ];
            })(),
        ];
    }

    /**
     * Build shared view payload for both Public Transparansi and Admin Transparansi Visual Editor.
     *
     * @return array<string, mixed>
     */
    public static function getTransparansiViewData(?int $apbdesYear = null): array
    {
        $portal = self::getSettings();
        $indeksDesa = self::getIndeksDesaStats($apbdesYear);
        $hasPenduduks = Schema::hasTable('penduduks');

        $sebaranDusun = $hasPenduduks
            ? Penduduk::selectRaw("COALESCE(NULLIF(TRIM(dusun), ''), 'Belum Terdata') as nama_dusun, COUNT(*) as total")
                ->groupBy('nama_dusun')
                ->orderByDesc('total')
                ->get()
            : collect();

        $sebaranPendidikan = $hasPenduduks
            ? Penduduk::selectRaw("COALESCE(NULLIF(TRIM(pendidikan), ''), 'Lainnya') as tingkat, COUNT(*) as total")
                ->groupBy('tingkat')
                ->orderByDesc('total')
                ->take(6)
                ->get()
            : collect();

        return compact('portal', 'indeksDesa', 'sebaranDusun', 'sebaranPendidikan');
    }

    /**
     * @return array<int, string>
     */
    public function getSejarahParagraphs(): array
    {
        $raw = trim((string) ($this->sejarah_konten ?? ''));
        if ($raw === '') {
            $nama = $this->nama_desa ?: 'Desa';
            return [
                "{$nama} bermula dari permukiman agraris masyarakat yang tumbuh di kawasan subur lereng perbukitan dan persawahan. Nilai gotong royong, musyawarah, serta kearifan lokal menjadi fondasi utama kehidupan sosial warga sejak awal berdirinya desa.",
                "Seiring perkembangan wilayah, masyarakat mulai mengembangkan sektor pertanian terpadu, perkebunan, perikanan, serta kerajinan dan wisata desa yang menjadi penggerak ekonomi keluarga.",
            ];
        }

        $parts = preg_split('/\R{2,}/', $raw) ?: [];
        return array_values(array_filter(array_map('trim', $parts), fn (string $p) => $p !== ''));
    }

    /**
     * @return array<int, array{title: string, desc: string}>
     */
    public function getSejarahFaseList(): array
    {
        $defaults = self::defaults()['sejarah_fase'];
        $raw = is_array($this->sejarah_fase) ? array_values($this->sejarah_fase) : [];

        $result = [];
        foreach ($raw as $i => $item) {
            $title = trim((string) ($item['title'] ?? ''));
            $desc = trim((string) ($item['desc'] ?? ''));
            if ($title === '' && $desc === '') {
                continue;
            }
            $result[] = [
                'title' => $title !== '' ? $title : ($defaults[$i]['title'] ?? ('Fase ' . (count($result) + 1))),
                'desc'  => $desc !== '' ? $desc : ($defaults[$i]['desc'] ?? ''),
            ];
        }

        if (empty($result)) {
            return $defaults;
        }

        return $result;
    }

    public function getDefaultDesaName(): string
    {
        $raw = trim((string) ($this->nama_desa ?? ''));
        $clean = preg_replace('/^(kantor\s+desa|pemerintah\s+desa|desa)\s+/i', '', $raw) ?? $raw;
        $clean = trim($clean);
        return $clean !== '' ? mb_strtoupper($clean) : 'DESA';
    }

    public function getDefaultKecamatanName(): string
    {
        try {
            $kop = KopSurat::getSettings();
            $b2 = trim((string) ($kop->baris_2 ?? ''));
            if ($b2 !== '') {
                $clean = preg_replace('/^kecamatan\s+/i', '', $b2) ?? $b2;
                $clean = trim($clean);
                if ($clean !== '' && !str_contains(mb_strtoupper($clean), 'CONTOH')) {
                    return mb_strtoupper($clean);
                }
            }
        } catch (\Throwable) {
            // Abaikan jika tabel kop_surats belum tersedia
        }

        foreach ([$this->lokasi_alamat ?? '', $this->footer_alamat ?? ''] as $addr) {
            if (preg_match('/Kec(?:amatan)?\.?\s+([^,\n]+)/i', (string) $addr, $m)) {
                $cand = trim($m[1]);
                if ($cand !== '') {
                    return mb_strtoupper($cand);
                }
            }
        }

        return '';
    }

    public function getHeroSlides(): array
    {
        $namaDesa = $this->nama_desa ?: 'Desa';
        $custom = is_array($this->hero_images) ? array_values(array_filter($this->hero_images)) : [];

        if (!empty($custom)) {
            $slides = [];
            foreach ($custom as $idx => $path) {
                if (Str::startsWith($path, ['http://', 'https://', '/'])) {
                    $src = $path;
                } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                    $src = asset('storage/' . ltrim($path, '/'));
                } else {
                    continue;
                }
                $slides[] = [
                    'path'   => $path,
                    'src'    => $src,
                    'alt'    => 'Foto Hero ' . ($idx + 1) . ' ' . $namaDesa,
                    'custom' => true,
                ];
            }
            if (!empty($slides)) {
                return $slides;
            }
        }

        return [
            [
                'path'   => null,
                'src'    => asset('images/hero/kantor-desa-eksterior.jpg'),
                'alt'    => 'Eksterior Bangunan Kantor ' . $namaDesa,
                'custom' => false,
            ],
            [
                'path'   => null,
                'src'    => asset('images/hero/pelayanan-kantor.jpg'),
                'alt'    => 'Suasana Pelayanan Administrasi Kantor ' . $namaDesa,
                'custom' => false,
            ],
            [
                'path'   => null,
                'src'    => asset('images/galeri/gotong-royong.jpg'),
                'alt'    => 'Aktivitas Masyarakat ' . $namaDesa,
                'custom' => false,
            ],
        ];
    }
}
