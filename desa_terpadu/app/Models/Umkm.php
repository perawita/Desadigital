<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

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
        'is_unggulan',
    ];

    protected $hidden = [
        'pemilik_nik',
    ];

    protected $casts = [
        'produk'       => 'array',
        'galeri'       => 'array',
        'is_published' => 'boolean',
        'is_unggulan'  => 'boolean',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk', 'id_penduduk');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeUnggulan(Builder $query): Builder
    {
        return $query->where('is_unggulan', true);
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
            if (isset($seen[$c['path']]) || !File::exists(public_path($c['path']))) {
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

    /**
     * Build public showcase & quick-detail drawer payload without sensitive NIK fields.
     *
     * @return array<string, mixed>
     */
    public function getSlugAttribute(): string
    {
        $slug = \Illuminate\Support\Str::slug((string) ($this->nama_usaha ?? ''));
        return $slug !== '' ? $slug : (string) $this->id_umkm;
    }

    public function toShowcasePayload(int $index = 0): array
    {
        $prods = is_array($this->produk) ? array_values($this->produk) : [];
        $galeri = $this->resolveGaleriItems();
        $produkNames = collect($prods)->pluck('nama')->filter()->implode(' ');

        $formattedProds = collect($prods)->map(function ($p) {
            $rawH = $p['harga'] ?? '';
            $hLabel = is_numeric($rawH)
                ? ('Rp ' . number_format((int) $rawH, 0, ',', '.'))
                : (trim((string) $rawH) ?: null);
            $pNama = trim((string) ($p['nama'] ?? '')) ?: 'Produk UMKM';

            return [
                'nama'      => $pNama,
                'harga'     => $hLabel,
                'deskripsi' => trim((string) ($p['deskripsi'] ?? '')),
                'wa_url'    => PortalSetting::formatWhatsAppUrl(
                    $this->kontak_penjual,
                    "Halo {$this->pemilik_nama}, saya ingin memesan {$pNama} dari {$this->nama_usaha}."
                ),
            ];
        })->values()->all();

        $numericPrices = collect($prods)
            ->map(fn ($p) => is_numeric($p['harga'] ?? null) ? (int) $p['harga'] : null)
            ->filter(fn ($v) => $v !== null && $v > 0)
            ->values();

        $hargaLabel = null;
        if ($numericPrices->isNotEmpty()) {
            $minPrice = $numericPrices->min();
            $hargaLabel = ($numericPrices->count() > 1 ? 'Mulai ' : '')
                . 'Rp ' . number_format((int) $minPrice, 0, ',', '.');
        } elseif (!empty($prods[0]['harga'])) {
            $hargaLabel = trim((string) $prods[0]['harga']);
        }

        return [
            'umkm_id'      => $this->id_umkm,
            'nama'         => $this->nama_usaha,
            'pemilik'      => $this->pemilik_nama,
            'lokasi'       => $this->lokasi,
            'kategori'     => $this->kategori ?: 'UMKM Desa',
            'kontak'       => $this->kontak_penjual,
            'tel_href'     => Str::replaceMatches('/[^0-9+]/', '', (string) $this->kontak_penjual),
            'wa_url'       => PortalSetting::formatWhatsAppUrl(
                $this->kontak_penjual,
                "Halo {$this->pemilik_nama}, saya tertarik dengan produk dari {$this->nama_usaha}."
            ),
            'produk_count' => count($prods),
            'produk_items' => $formattedProds,
            'harga_mulai'  => $hargaLabel,
            'deskripsi'    => $this->deskripsi,
            'gambar'       => $this->resolveCoverUrl(),
            'galeri_items' => collect($galeri)->map(fn ($g) => [
                'src'   => $g['src'] ?? null,
                'title' => $g['title'] ?? $this->nama_usaha,
            ])->filter(fn ($g) => !empty($g['src']))->values()->all(),
            'foto_count'   => count($galeri),
            'search_text'  => mb_strtolower(trim("{$this->nama_usaha} {$this->pemilik_nama} {$this->kategori} {$this->lokasi} {$produkNames}")),
            'is_unggulan'  => (bool) ($this->is_unggulan ?? false),
            'label'        => ($this->is_unggulan ?? false)
                ? 'UMKM Unggulan'
                : match ($index) {
                    0       => 'Unggulan',
                    1       => 'Populer',
                    default => 'Terbaru',
                },
            'url'          => route('portal.umkm.show', $this->slug),
        ];
    }
}
