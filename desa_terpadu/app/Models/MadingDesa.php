<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MadingDesa extends Model
{
    protected $table = 'mading_desas';
    protected $primaryKey = 'id_mading';

    protected $fillable = [
        'judul',
        'kategori',
        'ringkasan',
        'konten',
        'gambar',
        'tanggal_terbit',
        'penulis',
        'is_published',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'is_published'   => 'boolean',
    ];

    public function getSlugAttribute(): string
    {
        $slug = Str::slug((string) ($this->judul ?? ''));
        return $slug !== '' ? $slug : (string) $this->id_mading;
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Resolve cover photo URL, falling back to curated village photography
     * when no uploaded file exists in public storage.
     */
    public function resolveCoverUrl(): string
    {
        $path = trim((string) ($this->gambar ?? ''));

        if ($path !== '') {
            if (Str::startsWith($path, ['http://', 'https://', '/'])) {
                return $path;
            }
            if (Storage::disk('public')->exists($path)) {
                return asset('storage/' . ltrim($path, '/'));
            }
        }

        $kategori = mb_strtolower(trim((string) ($this->kategori ?? '')));
        $fallbackPath = match (true) {
            str_contains($kategori, 'pengumuman') || str_contains($kategori, 'layanan') => 'images/hero/pelayanan-kantor.jpg',
            str_contains($kategori, 'kegiatan') => 'images/galeri/gotong-royong.jpg',
            str_contains($kategori, 'umkm') => 'images/galeri/umkm-desa.jpg',
            str_contains($kategori, 'wisata') => 'images/galeri/wisata-alam.jpg',
            str_contains($kategori, 'kesehatan') => 'images/tentang-desa.jpg',
            default => 'images/hero/kantor-desa-eksterior.jpg',
        };

        return asset($fallbackPath);
    }
}
