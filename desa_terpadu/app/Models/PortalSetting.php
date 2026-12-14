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
            'apbdes' => (function () {
                $tahun = (int) date('Y');
                if (Schema::hasTable('apbdes_anggarans')) {
                    $pagu = (float) ApbdesAnggaran::where('tahun', $tahun)->sum('pagu_anggaran');
                    $realisasi = (float) ApbdesAnggaran::where('tahun', $tahun)->sum('realisasi_anggaran');
                    if ($pagu > 0) {
                        $fmt = static fn (float $v): string => $v >= 1_000_000_000
                            ? 'Rp ' . number_format($v / 1_000_000_000, 2, ',', '.') . ' M'
                            : 'Rp ' . number_format($v / 1_000_000, 1, ',', '.') . ' jt';
                        return [
                            'tahun'      => $tahun,
                            'pendapatan' => $fmt($pagu),
                            'belanja'    => $fmt($realisasi),
                            'realisasi'  => (int) min(100, round(($realisasi / $pagu) * 100)),
                        ];
                    }
                }
                return [
                    'tahun'      => $tahun,
                    'pendapatan' => 'Rp 2,45 M',
                    'belanja'    => 'Rp 2,11 M',
                    'realisasi'  => 86,
                ];
            })(),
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
        for ($i = 0; $i < 3; $i++) {
            $title = trim((string) ($raw[$i]['title'] ?? ''));
            $desc = trim((string) ($raw[$i]['desc'] ?? ''));
            $result[] = [
                'title' => $title !== '' ? $title : $defaults[$i]['title'],
                'desc'  => $desc !== '' ? $desc : $defaults[$i]['desc'],
            ];
        }

        return $result;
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
