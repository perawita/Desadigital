<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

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
        'deskripsi',
        'galeri',
        'is_published',
    ];

    protected $hidden = [
        'pengelola_nik',
    ];

    protected $casts = [
        'galeri'       => 'array',
        'is_published' => 'boolean',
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
            if (isset($seen[$c['path']]) || !file_exists(public_path($c['path']))) {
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
}
