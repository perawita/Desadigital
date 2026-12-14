<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';

    public const STAFF_PERMISSION_CATALOG = [
        'dashboard_staf' => [
            'label'       => 'Dashboard Staf Desa',
            'description' => 'Ringkasan statistik penduduk, grafik demografi, dan status dataset.',
            'actions'     => [
                'view' => 'Buka Halaman Dashboard',
            ],
        ],
        'warga_data' => [
            'label'       => 'Data Penduduk',
            'description' => 'Daftar warga terpadu, filter wilayah/duplikat, serta mutasi warga.',
            'actions'     => [
                'view'   => 'Buka Halaman Data Penduduk',
                'create' => 'Tambah Warga Baru',
                'edit'   => 'Edit Data Warga',
                'delete' => 'Hapus Data Warga',
                'pindah' => 'Tandai Pindah / Aktifkan',
                'export' => 'Unduh Excel Data Warga',
            ],
        ],
        'warga_upload' => [
            'label'       => 'Unggah & Impor Excel Warga',
            'description' => 'Unggah berkas Excel kependudukan dan sinkronisasi ke database.',
            'actions'     => [
                'view'   => 'Buka Halaman Unggah / Dataset',
                'upload' => 'Unggah & Hapus File Excel',
                'import' => 'Impor / Sinkronkan ke Database',
            ],
        ],
        'jenis_surat' => [
            'label'       => 'Master Jenis Surat',
            'description' => 'Daftar kode dan nama jenis layanan surat desa.',
            'actions'     => [
                'view'   => 'Buka Halaman Jenis Surat',
                'create' => 'Tambah Jenis Surat',
                'edit'   => 'Edit Jenis Surat',
                'delete' => 'Hapus Jenis Surat',
            ],
        ],
        'template_surat' => [
            'label'       => 'Master Template Surat',
            'description' => 'Daftar template isi surat resmi dan pratinjau dokumen.',
            'actions'     => [
                'view'   => 'Buka Daftar & Pratinjau Template',
                'create' => 'Tambah Template Surat',
                'edit'   => 'Edit Template Surat',
                'delete' => 'Hapus Template Surat',
            ],
        ],
        'verifikasi_surat' => [
            'label'       => 'Verifikasi Pengajuan Surat',
            'description' => 'Pemeriksaan berkas permohonan surat warga sebelum TTD Kepala Desa.',
            'actions'     => [
                'view'          => 'Buka Daftar & Detail Pengajuan',
                'forward_kades' => 'Teruskan ke Kepala Desa',
                'return_fix'    => 'Kembalikan untuk Perbaikan',
                'reject'        => 'Tolak Pengajuan Surat',
            ],
        ],
        'laporan_surat' => [
            'label'       => 'Laporan Surat',
            'description' => 'Rekapitulasi pengajuan surat per periode beserta daftar pemohon.',
            'actions'     => [
                'view'   => 'Buka Halaman Laporan Surat',
                'cetak'  => 'Cetak / PDF Laporan',
                'export' => 'Ekspor Excel Laporan',
            ],
        ],
        'umkm' => [
            'label'       => 'Operator UMKM Desa',
            'description' => 'Kelola data UMKM, produk, lokasi, kontak, dan galeri penjual.',
            'actions'     => [
                'view'   => 'Buka Halaman Operator UMKM',
                'manage' => 'Tambah, Edit, Publikasi & Hapus UMKM',
            ],
        ],
        'pariwisata' => [
            'label'       => 'Operator Pariwisata Desa',
            'description' => 'Kelola destinasi pariwisata, pengelola, lokasi, dan galeri.',
            'actions'     => [
                'view'   => 'Buka Halaman Operator Pariwisata',
                'manage' => 'Tambah, Edit, Publikasi & Hapus Pariwisata',
            ],
        ],
        'profil_desa' => [
            'label'       => 'Operator Informasi & Mading Desa',
            'description' => 'Kelola profil desa (geografis, visi misi, potensi, perekonomian) dan mading desa.',
            'actions'     => [
                'view'   => 'Buka Halaman Operator Desa & Mading',
                'manage' => 'Ubah Profil Desa & Kelola Mading',
            ],
        ],
        'asisten_chat' => [
            'label'       => 'Operator Asisten Chat',
            'description' => 'Merespons pesan warga/pengunjung melalui halaman chat operator.',
            'actions'     => [
                'view'  => 'Buka Halaman Chat Operator',
                'reply' => 'Balas Pesan di Halaman Chat',
            ],
        ],
        'kontak_darurat' => [
            'label'       => 'Operator Kontak Darurat',
            'description' => 'Kelola kontak darurat desa (Babinsa, Bhabinkamtibmas, Ambulan, Damkar).',
            'actions'     => [
                'view'   => 'Buka Halaman Kontak Darurat',
                'manage' => 'Tambah, Edit, Publikasi & Hapus Kontak Darurat',
            ],
        ],
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'id_penduduk',
        'id_perangkat',
        'permissions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'permissions'       => 'array',
        ];
    }

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }

    public function perangkat()
    {
        return $this->belongsTo(PerangkatDesa::class, 'id_perangkat', 'id_perangkat');
    }

    public function permissionOverrides()
    {
        return $this->hasMany(UserPermissionOverride::class, 'user_id', 'id_user');
    }

    public function jabatanResmi(): ?Jabatan
    {
        $this->loadMissing('perangkat.jabatanMaster');
        return $this->perangkat?->jabatanMaster;
    }

    /**
     * Cek permission granular berbasis Role + Jabatan + Override per user.
     * - User nonaktif (is_active === false) selalu ditolak.
     * - Override per user (user_permission_overrides) memiliki prioritas tertinggi.
     * - Default mengikuti permission milik Jabatan resmi perangkat.
     */
    public function hasJabatanPermission(string $permissionKode): bool
    {
        if ($this->is_active === false) {
            return false;
        }

        $this->loadMissing(['permissionOverrides.permission', 'perangkat.jabatanMaster.permissions']);

        $override = $this->permissionOverrides
            ->first(fn ($ov) => $ov->permission?->kode === $permissionKode);
        if ($override !== null) {
            return (bool) $override->granted;
        }

        $jabatan = $this->perangkat?->jabatanMaster;
        if ($jabatan && $jabatan->is_active) {
            return $jabatan->permissions->contains('kode', $permissionKode);
        }

        return false;
    }

    public function pengajuanSurats()
    {
        return $this->hasMany(PengajuanSurat::class, 'id_user', 'id_user');
    }

    /**
     * @return array<int, string>
     */
    public static function allStaffPermissionKeys(): array
    {
        $keys = [];
        foreach (self::STAFF_PERMISSION_CATALOG as $module => $meta) {
            foreach (array_keys($meta['actions']) as $action) {
                $keys[] = "{$module}.{$action}";
            }
        }

        return $keys;
    }

    /**
     * @return array<int, string>
     */
    public static function defaultPermissionsForKelompok(?string $kelompok): array
    {
        if ($kelompok === PerangkatDesa::KELOMPOK_SEKRETARIAT) {
            return [
                'verifikasi_surat.view',
                'verifikasi_surat.forward_kades',
                'verifikasi_surat.return_fix',
                'verifikasi_surat.reject',
                'laporan_surat.view',
                'laporan_surat.cetak',
                'laporan_surat.export',
                'warga_data.view',
                'warga_data.export',
                'template_surat.view',
            ];
        }

        return [
            'dashboard_staf.view',
            'warga_data.view',
            'warga_data.create',
            'warga_data.edit',
            'warga_data.delete',
            'warga_data.pindah',
            'warga_data.export',
            'warga_upload.view',
            'warga_upload.upload',
            'warga_upload.import',
            'jenis_surat.view',
            'jenis_surat.create',
            'jenis_surat.edit',
            'jenis_surat.delete',
            'template_surat.view',
            'template_surat.create',
            'template_surat.edit',
            'template_surat.delete',
        ];
    }

    /**
     * @return array<int, string>
     */
    public function resolvedPermissions(): array
    {
        if ($this->role !== 'staf_desa') {
            return [];
        }

        if ($this->permissions !== null) {
            return array_values(array_intersect($this->permissions, self::allStaffPermissionKeys()));
        }

        $this->loadMissing('perangkat');

        return self::defaultPermissionsForKelompok($this->perangkat?->kelompok);
    }

    public function hasStaffPermission(string $permission): bool
    {
        if ($this->role !== 'staf_desa') {
            return false;
        }

        return in_array($permission, $this->resolvedPermissions(), true);
    }

    /**
     * @param  array<int, string>  $permissions
     */
    public function hasAnyStaffPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasStaffPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    public function isSekdes(): bool
    {
        if ($this->role !== 'staf_desa') {
            return false;
        }

        $this->loadMissing('perangkat');

        return $this->perangkat?->kelompok === PerangkatDesa::KELOMPOK_SEKRETARIAT;
    }

    public function homeRouteName(): string
    {
        if ($this->role === 'kepala_desa') {
            return 'kades.dashboard';
        }

        if ($this->role === 'staf_desa') {
            if ($this->isSekdes() && $this->hasStaffPermission('verifikasi_surat.view')) {
                return 'sekdes.dashboard';
            }

            if ($this->hasStaffPermission('dashboard_staf.view')) {
                return 'staf.dashboard';
            }

            $candidates = [
                'verifikasi_surat.view' => 'sekdes.dashboard',
                'warga_data.view'       => 'staf.warga.list',
                'warga_upload.view'     => 'staf.warga.upload',
                'jenis_surat.view'      => 'staf.jenis_surat.index',
                'template_surat.view'   => 'staf.template_surat.index',
                'laporan_surat.view'    => 'sekdes.laporan.index',
                'umkm.view'             => 'operator.umkm.index',
                'pariwisata.view'       => 'operator.pariwisata.index',
                'profil_desa.view'      => 'operator.desa.edit',
                'asisten_chat.view'     => 'operator.chat.index',
                'kontak_darurat.view'   => 'operator.kontak_darurat.index',
            ];

            foreach ($candidates as $perm => $routeName) {
                if ($this->hasStaffPermission($perm)) {
                    return $routeName;
                }
            }

            return 'staf.no-access';
        }

        return 'dashboard';
    }
}
