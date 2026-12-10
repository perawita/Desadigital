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
}
