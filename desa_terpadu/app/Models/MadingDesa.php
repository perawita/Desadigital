<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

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

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
