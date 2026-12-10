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
}
