<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KontakDarurat extends Model
{
    protected $table = 'kontak_darurats';
    protected $primaryKey = 'id_kontak_darurat';

    public const KATEGORI_LIST = [
        'babinsa'         => 'Babinsa',
        'bhabinkamtibmas' => 'Bhabinkamtibmas',
        'ambulan'         => 'Ambulan',
        'damkar'          => 'Damkar',
        'lainnya'         => 'Lainnya',
    ];

    protected $fillable = [
        'kategori',
        'nama_instansi',
        'nama_petugas',
        'nomor_telepon',
        'alamat_pos',
        'keterangan',
        'urutan',
        'is_published',
    ];

    protected $casts = [
        'urutan'       => 'integer',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI_LIST[$this->kategori] ?? ucfirst((string) $this->kategori);
    }
}
