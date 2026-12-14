<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class AsetDesa extends Model
{
    protected $table = 'aset_desas';

    protected $fillable = [
        'kode_aset',
        'nama_aset',
        'kategori',
        'luas_atau_jumlah',
        'status',
        'nilai_keterangan',
        'nilai_estimasi',
        'keterangan',
        'updated_by_user_id',
    ];

    protected $casts = [
        'nilai_estimasi' => 'decimal:2',
    ];

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id', 'id_user');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(KeuanganAttachment::class, 'attachable');
    }
}
