<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $table = 'umkms';
    protected $primaryKey = 'id_umkm';

    protected $fillable = [
        'id_penduduk',
        'nama_usaha',
        'kategori',
        'pemilik_nama',
        'pemilik_nik',
        'lokasi',
        'kontak_penjual',
        'deskripsi',
        'produk',
        'galeri',
        'is_published',
    ];

    protected $hidden = [
        'pemilik_nik',
    ];

    protected $casts = [
        'produk'       => 'array',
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
                  $sub->where('pemilik_nik', $penduduk->no_nik)
                      ->whereRaw('LOWER(TRIM(pemilik_nama)) = ?', [mb_strtolower(trim((string) $penduduk->nama))]);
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

        return $this->pemilik_nik === $penduduk->no_nik
            && mb_strtolower(trim((string) $this->pemilik_nama)) === mb_strtolower(trim((string) $penduduk->nama));
    }

    /**
     * Kembalikan daftar URL foto galeri yang valid, atau foto kurasi fallback bila belum ada unggahan.
     */
    public function resolveGaleriItems(): array
    {
        $items = [];
        foreach (($this->galeri ?? []) as $idx => $path) {
            if (!empty($path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                $items[] = [
                    'src'   => asset('storage/' . $path),
                    'title' => $this->nama_usaha . ' — Foto ' . ($idx + 1),
                    'tag'   => $this->kategori ?: 'UMKM Desa',
                ];
            }
        }
        if (!empty($items)) {
            return $items;
        }

        $haystack = mb_strtolower(($this->nama_usaha ?? '') . ' ' . ($this->kategori ?? ''));
        $primary = 'images/galeri/umkm-desa.jpg';
        if (str_contains($haystack, 'kopi')) {
            $primary = 'images/potensi/kopi-robusta.jpg';
        } elseif (str_contains($haystack, 'tenun') || str_contains($haystack, 'bambu') || str_contains($haystack, 'kerajinan')) {
            $primary = 'images/potensi/tenun-bambu.jpg';
        }

        $candidates = [
            ['path' => $primary, 'title' => $this->nama_usaha, 'tag' => $this->kategori ?: 'UMKM Unggulan'],
            ['path' => 'images/galeri/umkm-desa.jpg', 'title' => 'Ragam Produk ' . $this->nama_usaha, 'tag' => 'Produk Lokal'],
            ['path' => 'images/potensi/tenun-bambu.jpg', 'title' => 'Karya & Kemasan UMKM Desa', 'tag' => 'Kerajinan'],
            ['path' => 'images/potensi/kopi-robusta.jpg', 'title' => 'Olahan Hasil Bumi Desa', 'tag' => 'Kuliner'],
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
