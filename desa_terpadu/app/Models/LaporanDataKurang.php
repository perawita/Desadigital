<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanDataKurang extends Model
{
    protected $table = 'laporan_data_kurangs';
    protected $primaryKey = 'id_laporan_data';

    protected $fillable = [
        'id_user',
        'id_penduduk',
        'id_pengajuan_surat',
        'no_kk',
        'field_kurang',
        'data_usulan',
        'catatan_warga',
        'dokumen_pendukung',
        'status',
    ];

    protected $casts = [
        'field_kurang'      => 'array',
        'data_usulan'       => 'array',
        'dokumen_pendukung' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }

    public function pengajuanSurat()
    {
        return $this->belongsTo(PengajuanSurat::class, 'id_pengajuan_surat', 'id_pengajuan_surat');
    }
}
