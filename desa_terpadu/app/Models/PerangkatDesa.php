<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PerangkatDesa extends Model
{
    public const KELOMPOK_PIMPINAN = 'pimpinan';
    public const KELOMPOK_SEKRETARIAT = 'sekretariat';
    public const KELOMPOK_STAF = 'staf';

    public const KELOMPOK_VALUES = [
        self::KELOMPOK_PIMPINAN,
        self::KELOMPOK_SEKRETARIAT,
        self::KELOMPOK_STAF,
    ];

    public const KELOMPOK_LABELS = [
        self::KELOMPOK_PIMPINAN => 'Pimpinan',
        self::KELOMPOK_SEKRETARIAT => 'Sekretariat Desa',
        self::KELOMPOK_STAF => 'Staf Desa',
    ];

    protected $table = 'perangkat_desas';
    protected $primaryKey = 'id_perangkat';

    protected $fillable = [
        'kelompok',
        'id_jabatan',
        'jabatan',
        'wilayah',
        'nama_pegawai',
        'nipd',
        'foto',
        'parent_id',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    public function jabatanMaster(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id');
    }

    public function jabatanHistories(): HasMany
    {
        return $this->hasMany(PerangkatJabatanHistory::class, 'id_perangkat', 'id_perangkat')
            ->orderByDesc('is_current')
            ->orderByDesc('mulai_tanggal');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id_perangkat');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id_perangkat')
            ->orderBy('urutan')
            ->orderBy('id_perangkat');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_perangkat', 'id_perangkat');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (empty($this->foto)) {
            return null;
        }

        if (Str::startsWith($this->foto, ['http://', 'https://'])) {
            return $this->foto;
        }

        if (Str::startsWith($this->foto, '/')) {
            return File::exists(public_path(ltrim($this->foto, '/'))) ? $this->foto : null;
        }

        $relative = ltrim($this->foto, '/');
        if (!Storage::disk('public')->exists($relative)) {
            return null;
        }

        return asset('storage/' . $relative);
    }

    /**
     * Kembalikan URL foto asli perangkat, fallback foto sambutan Kades (untuk Pimpinan), atau kartun bawaan.
     */
    public function getDisplayFotoUrlAttribute(): ?string
    {
        if ($this->foto_url) {
            return $this->foto_url;
        }

        $jabatanLower = Str::lower(trim((string) $this->jabatan));
        if ($this->kelompok === self::KELOMPOK_PIMPINAN || str_contains($jabatanLower, 'kepala desa')) {
            if (Schema::hasTable('portal_settings')) {
                $sambutanFoto = PortalSetting::query()->value('sambutan_foto');
                $sambutanRel = ltrim((string) $sambutanFoto, '/');
                if ($sambutanRel !== '' && Storage::disk('public')->exists($sambutanRel)) {
                    return asset('storage/' . $sambutanRel);
                }
            }
            $rel = 'images/perangkat/kades.jpg';
        } elseif ($this->kelompok === self::KELOMPOK_SEKRETARIAT || str_contains($jabatanLower, 'sekretaris')) {
            $rel = 'images/perangkat/sekdes.jpg';
        } else {
            $stafAvatars = [
                'images/perangkat/staf-1.jpg',
                'images/perangkat/staf-2.jpg',
                'images/perangkat/staf-3.jpg',
            ];
            $seedIdx = max(0, ((int) ($this->urutan ?? 1)) - 1);
            if ($seedIdx === 0 && preg_match('/(\d+)/', $jabatanLower, $m)) {
                $seedIdx = max(0, ((int) $m[1]) - 1);
            }
            $rel = $stafAvatars[$seedIdx % count($stafAvatars)];
        }

        return File::exists(public_path($rel)) ? asset($rel) : null;
    }

    public function getKelompokLabelAttribute(): string
    {
        return self::KELOMPOK_LABELS[$this->kelompok] ?? Str::headline((string) $this->kelompok);
    }

    /**
     * Resolve distinct normalized dusun names from penduduks table (for Pelaksana Kewilayahan).
     *
     * @return array<int, string>
     */
    public static function resolveDusunNames(): array
    {
        if (!Schema::hasTable('penduduks')) {
            return ['I'];
        }

        $rawDusuns = Penduduk::query()
            ->selectRaw('dusun, COUNT(*) as total')
            ->whereNotNull('dusun')
            ->where('dusun', '!=', '')
            ->groupBy('dusun')
            ->orderBy('dusun')
            ->get();

        if ($rawDusuns->isEmpty()) {
            return ['I'];
        }

        // Deduplicate spacing typos (e.g. "JELATENGBARAT" vs "JELATENG BARAT"), keeping the canonical spaced/higher-count entry.
        $grouped = [];
        foreach ($rawDusuns as $row) {
            $rawName = trim((string) $row->dusun);
            if ($rawName === '') {
                continue;
            }
            $key = preg_replace('/\s+/', '', Str::upper($rawName));
            $hasSpace = str_contains($rawName, ' ');

            if (!isset($grouped[$key])) {
                $grouped[$key] = ['name' => $rawName, 'has_space' => $hasSpace, 'total' => (int) $row->total];
                continue;
            }

            $preferNew = ($hasSpace && !$grouped[$key]['has_space'])
                || ($hasSpace === $grouped[$key]['has_space'] && (int) $row->total > $grouped[$key]['total']);

            if ($preferNew) {
                $grouped[$key] = ['name' => $rawName, 'has_space' => $hasSpace, 'total' => (int) $row->total];
            }
        }

        $names = array_map(
            static fn (array $item): string => Str::title(Str::lower($item['name'])),
            array_values($grouped)
        );

        sort($names, SORT_NATURAL | SORT_FLAG_CASE);

        return $names;
    }

    /**
     * Default Indonesian village government structure definitions ready for seeding or fallback.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultDefinitions(): array
    {
        return [
            ['kelompok' => self::KELOMPOK_PIMPINAN, 'jabatan' => 'Kepala Desa', 'wilayah' => null, 'urutan' => 1],
            ['kelompok' => self::KELOMPOK_SEKRETARIAT, 'jabatan' => 'Sekretaris Desa', 'wilayah' => null, 'urutan' => 1],
            ['kelompok' => self::KELOMPOK_STAF, 'jabatan' => 'Staf Desa', 'wilayah' => null, 'urutan' => 1],
        ];
    }

    /**
     * Build the grouped organizational chart structure for the public portal and admin panel.
     *
     * @return array{
     *     pimpinan: ?self,
     *     sekretaris: ?self,
     *     urusan: Collection<int, self>,
     *     staf: Collection<int, self>
     * }
     */
    public static function getStrukturOrganisasi(): array
    {
        $records = Schema::hasTable('perangkat_desas')
            ? self::query()->where('aktif', true)->orderBy('urutan')->orderBy('id_perangkat')->get()
            : collect();

        if ($records->isEmpty()) {
            $records = collect(self::defaultDefinitions())->map(
                static fn (array $def): self => new self($def)
            );
        }

        $sekretariatAll = $records->where('kelompok', self::KELOMPOK_SEKRETARIAT)->values();
        $sekretaris = $sekretariatAll->first(
            static fn (self $item): bool => Str::contains(Str::lower($item->jabatan), 'sekretaris')
        ) ?? $sekretariatAll->first();
        $urusan = $sekretaris
            ? $sekretariatAll->reject(
                static fn (self $item): bool => $item->id_perangkat === $sekretaris->id_perangkat && $item->jabatan === $sekretaris->jabatan
            )->values()
            : collect();

        return [
            'pimpinan'   => $records->firstWhere('kelompok', self::KELOMPOK_PIMPINAN),
            'sekretaris' => $sekretaris,
            'urusan'     => $urusan,
            'staf'       => $records->where('kelompok', self::KELOMPOK_STAF)->values(),
        ];
    }

    public static function resolveParentIdFor(string $kelompok): ?int
    {
        if ($kelompok === self::KELOMPOK_PIMPINAN) {
            return null;
        }

        if ($kelompok === self::KELOMPOK_STAF) {
            return self::where('kelompok', self::KELOMPOK_SEKRETARIAT)->value('id_perangkat')
                ?? self::where('kelompok', self::KELOMPOK_PIMPINAN)->value('id_perangkat');
        }

        return self::where('kelompok', self::KELOMPOK_PIMPINAN)->value('id_perangkat');
    }

    public function defaultEmail(): string
    {
        $jabatanLower = Str::lower(trim((string) $this->jabatan));

        if ($this->kelompok === self::KELOMPOK_PIMPINAN || str_contains($jabatanLower, 'kepala desa')) {
            return 'kades@desa.com';
        }
        if ($this->kelompok === self::KELOMPOK_SEKRETARIAT || str_contains($jabatanLower, 'sekretaris')) {
            return 'sekdes@desa.com';
        }
        if ($this->kelompok === self::KELOMPOK_STAF || $jabatanLower === 'staf desa') {
            return 'stafdesa@desa.com';
        }

        $slug = Str::slug((string) $this->jabatan, '.');

        return ($slug !== '' ? $slug : 'perangkat.' . $this->id_perangkat) . '@desa.com';
    }

    public function ensureLoginAccount(string $defaultPassword = 'password123'): User
    {
        $existingLinked = User::where('id_perangkat', $this->id_perangkat)->first();
        if ($existingLinked) {
            return $existingLinked;
        }

        $role = $this->kelompok === self::KELOMPOK_PIMPINAN ? 'kepala_desa' : 'staf_desa';

        if ($role === 'kepala_desa') {
            $kadesUser = User::where('role', 'kepala_desa')->whereNull('id_perangkat')->first();
            if ($kadesUser) {
                $kadesUser->update(['id_perangkat' => $this->id_perangkat]);

                return $kadesUser;
            }
        }

        $email = $this->defaultEmail();
        $existingByEmail = User::whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
        if ($existingByEmail) {
            if ($existingByEmail->id_perangkat === null && $existingByEmail->role === $role) {
                $existingByEmail->update(['id_perangkat' => $this->id_perangkat]);

                return $existingByEmail;
            }

            $localPart = Str::before($email, '@');
            $domain = Str::after($email, '@');
            $email = $localPart . '.' . $this->id_perangkat . '@' . $domain;
        }

        return User::create([
            'name'         => $this->nama_pegawai ?: $this->jabatan,
            'email'        => $email,
            'password'     => Hash::make($defaultPassword),
            'role'         => $role,
            'id_perangkat' => $this->id_perangkat,
        ]);
    }

    /**
     * Sinkronkan foto Pimpinan (Kepala Desa) di struktural saat foto Sambutan Kepala Desa diubah/dihapus.
     */
    public static function syncPimpinanFotoFromSambutan(?string $sambutanFotoPath, bool $deleted = false): void
    {
        if (!Schema::hasTable('perangkat_desas')) {
            return;
        }

        $pimpinans = self::where('kelompok', self::KELOMPOK_PIMPINAN)->get();
        if ($pimpinans->isEmpty()) {
            return;
        }

        $disk = Storage::disk('public');
        foreach ($pimpinans as $pimpinan) {
            if ($deleted) {
                if (!empty($pimpinan->foto) && $disk->exists($pimpinan->foto)) {
                    $disk->delete($pimpinan->foto);
                }
                $pimpinan->update(['foto' => null]);
                continue;
            }

            $src = ltrim((string) $sambutanFotoPath, '/');
            if ($src === '' || !$disk->exists($src)) {
                continue;
            }

            $dest = 'perangkat_desa/kades-' . basename($src);
            if ($dest !== $src) {
                if ($disk->exists($dest)) {
                    $disk->delete($dest);
                }
                $disk->copy($src, $dest);
            }
            if (!empty($pimpinan->foto) && $pimpinan->foto !== $dest && $disk->exists($pimpinan->foto)) {
                $disk->delete($pimpinan->foto);
            }
            $pimpinan->update(['foto' => $dest]);
        }
    }

    /**
     * Sinkronkan foto Sambutan Kepala Desa di portal_settings saat foto Pimpinan di struktural diubah/dihapus.
     */
    public static function syncSambutanFotoFromPimpinan(?string $pimpinanFotoPath, bool $deleted = false): void
    {
        if (!Schema::hasTable('portal_settings')) {
            return;
        }

        $portal = PortalSetting::getSettings();
        $disk = Storage::disk('public');

        if ($deleted) {
            if (!empty($portal->sambutan_foto) && $disk->exists($portal->sambutan_foto)) {
                $disk->delete($portal->sambutan_foto);
            }
            $portal->update(['sambutan_foto' => null]);
            return;
        }

        $src = ltrim((string) $pimpinanFotoPath, '/');
        if ($src === '' || !$disk->exists($src)) {
            return;
        }

        $dest = 'portal/sambutan/kades-' . basename($src);
        if ($dest !== $src) {
            if ($disk->exists($dest)) {
                $disk->delete($dest);
            }
            $disk->copy($src, $dest);
        }
        if (!empty($portal->sambutan_foto) && $portal->sambutan_foto !== $dest && $disk->exists($portal->sambutan_foto)) {
            $disk->delete($portal->sambutan_foto);
        }
        $portal->update(['sambutan_foto' => $dest]);
    }
}
