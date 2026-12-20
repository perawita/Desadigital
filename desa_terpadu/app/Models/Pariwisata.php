<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Pariwisata extends Model
{
    protected $table = 'pariwisatas';
    protected $primaryKey = 'id_pariwisata';

    protected $fillable = [
        'id_penduduk',
        'nama_wisata',
        'kategori',
        'pengelola_nama',
        'pengelola_nik',
        'lokasi',
        'kontak_pengelola',
        'jam_buka',
        'harga_tiket',
        'deskripsi_singkat',
        'deskripsi',
        'sejarah',
        'daya_tarik',
        'fasilitas',
        'galeri',
        'video_url',
        'latitude',
        'longitude',
        'is_published',
    ];

    protected $hidden = [
        'pengelola_nik',
    ];

    protected $casts = [
        'galeri'       => 'array',
        'is_published' => 'boolean',
        'latitude'     => 'float',
        'longitude'    => 'float',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOwnedByUser(Builder $query, User $user): Builder
    {
        $penduduk = $user->penduduk;
        if (!$penduduk) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $q) use ($penduduk) {
            $q->where('id_penduduk', $penduduk->id_penduduk)
              ->orWhere(function (Builder $sub) use ($penduduk) {
                  $sub->where('pengelola_nik', $penduduk->no_nik)
                      ->whereRaw('LOWER(TRIM(pengelola_nama)) = ?', [mb_strtolower(trim((string) $penduduk->nama))]);
              });
        });
    }

    public function isOwnedByUser(?User $user): bool
    {
        if (!$user || $user->role !== 'masyarakat') {
            return false;
        }

        $penduduk = $user->penduduk;
        if (!$penduduk) {
            return false;
        }

        if ($this->id_penduduk && (int) $this->id_penduduk === (int) $penduduk->id_penduduk) {
            return true;
        }

        return $this->pengelola_nik === $penduduk->no_nik
            && mb_strtolower(trim((string) $this->pengelola_nama)) === mb_strtolower(trim((string) $penduduk->nama));
    }

    /**
     * Kembalikan daftar URL foto galeri wisata yang valid, atau foto kurasi fallback bila belum ada unggahan.
     */
    public function resolveGaleriItems(): array
    {
        $items = [];
        foreach (($this->galeri ?? []) as $idx => $path) {
            if (!empty($path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                $items[] = [
                    'src'   => asset('storage/' . $path),
                    'title' => $this->nama_wisata . ' — Foto ' . ($idx + 1),
                    'tag'   => $this->kategori ?: 'Pariwisata',
                ];
            }
        }
        if (!empty($items)) {
            return $items;
        }

        $haystack = mb_strtolower(($this->nama_wisata ?? '') . ' ' . ($this->kategori ?? ''));
        $primary = 'images/tentang-desa.jpg';
        if (str_contains($haystack, 'terjun') || str_contains($haystack, 'air')) {
            $primary = 'images/galeri/wisata-alam.jpg';
        } elseif (str_contains($haystack, 'bukit') || str_contains($haystack, 'panorama') || str_contains($haystack, 'alam')) {
            $primary = 'images/potensi/bukit-panorama.jpg';
        }

        $candidates = [
            ['path' => $primary, 'title' => $this->nama_wisata, 'tag' => $this->kategori ?: 'Destinasi Wisata'],
            ['path' => 'images/potensi/bukit-panorama.jpg', 'title' => 'Panorama Kawasan ' . $this->nama_wisata, 'tag' => 'Pemandangan'],
            ['path' => 'images/galeri/wisata-alam.jpg', 'title' => 'Pesona Alam Desa', 'tag' => 'Wisata Alam'],
            ['path' => 'images/tentang-desa.jpg', 'title' => 'Suasana Lingkungan Desa', 'tag' => 'Lanskap Desa'],
        ];

        $seen = [];
        foreach ($candidates as $c) {
            if (isset($seen[$c['path']]) || !File::exists(public_path($c['path']))) {
                continue;
            }
            $seen[$c['path']] = true;
            $items[] = [
                'src'   => asset($c['path']),
                'title' => $c['title'],
                'tag'   => $c['tag'],
            ];
            if (count($items) >= 3) {
                break;
            }
        }

        return $items;
    }

    public function resolveCoverUrl(): ?string
    {
        return $this->resolveGaleriItems()[0]['src'] ?? null;
    }

    /**
     * Build public hero destination showcase payload without sensitive NIK fields.
     *
     * @return array<string, mixed>
     */
    public function getSlugAttribute(): string
    {
        $slug = \Illuminate\Support\Str::slug((string) ($this->nama_wisata ?? ''));
        return $slug !== '' ? $slug : (string) $this->id_pariwisata;
    }

    public function toShowcasePayload(): array
    {
        return [
            'id'        => $this->id_pariwisata,
            'nama'      => $this->nama_wisata,
            'kategori'  => $this->kategori ?: 'Destinasi Desa',
            'lokasi'    => $this->lokasi,
            'deskripsi' => $this->getShortDescription(),
            'cover'     => $this->resolveCoverUrl(),
            'video_url' => $this->resolveVideoUrl(),
            'jam_buka'  => $this->jam_buka ?: 'Buka setiap hari',
            'tiket'     => $this->harga_tiket ?: 'Gratis',
            'url'       => route('portal.pariwisata.show', $this->slug),
        ];
    }

    public function resolveVideoUrl(): ?string
    {
        $raw = trim((string) ($this->video_url ?? ''));
        if ($raw === '') {
            return null;
        }
        if (\Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/'])) {
            return $raw;
        }
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($raw)) {
            return asset('storage/' . ltrim($raw, '/'));
        }

        return null;
    }

    public function getShortDescription(): string
    {
        $short = trim((string) ($this->deskripsi_singkat ?? ''));
        if ($short !== '') {
            return $short;
        }

        return \Illuminate\Support\Str::limit(strip_tags((string) ($this->deskripsi ?? '')), 175);
    }

    /**
     * @return array<int, string>
     */
    public function getDayaTarikList(): array
    {
        return self::splitLinesOrCommas($this->daya_tarik);
    }

    /**
     * @return array<int, string>
     */
    public function getFasilitasList(): array
    {
        return self::splitLinesOrCommas($this->fasilitas);
    }

    /**
     * @return array{lat: float, lng: float, has_custom: bool}
     */
    public function getCoordinates(): array
    {
        $hasCustom = $this->latitude !== null && $this->longitude !== null
            && ((float) $this->latitude !== 0.0 || (float) $this->longitude !== 0.0);

        return [
            'lat'        => $hasCustom ? (float) $this->latitude : -8.1813375,
            'lng'        => $hasCustom ? (float) $this->longitude : 117.7172656,
            'has_custom' => $hasCustom,
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function splitLinesOrCommas(?string $raw): array
    {
        $text = trim((string) $raw);
        if ($text === '') {
            return [];
        }

        $parts = explode("\n", str_replace(["\r\n", "\r"], "\n", $text));
        if (count($parts) === 1 && str_contains($parts[0], ',')) {
            $parts = explode(',', $parts[0]);
        }

        return array_values(array_filter(array_map(
            fn ($item) => trim(ltrim(trim((string) $item), "-•* \t")),
            $parts
        ), fn (string $item) => $item !== ''));
    }
}
