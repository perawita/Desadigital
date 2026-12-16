<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\KontakDarurat;
use App\Models\MadingDesa;
use App\Models\Pariwisata;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\Umkm;
use Illuminate\Http\Request;

class PublicPortalController extends Controller
{
    public function umkmIndex(Request $request)
    {
        $portal = PortalSetting::getSettings();
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $sort = trim((string) $request->query('sort', 'terbaru'));

        $query = Umkm::published()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_usaha', 'like', "%{$search}%")
                        ->orWhere('pemilik_nama', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('produk', 'like', "%{$search}%");
                });
            })
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori));

        match ($sort) {
            'nama'    => $query->orderBy('nama_usaha'),
            'terlama' => $query->oldest('id_umkm'),
            default   => $query->latest('id_umkm'),
        };

        $umkms = $query->paginate(12)->withQueryString();

        $allPublished = Umkm::published()->latest('id_umkm')->get();

        // Build showcase carousel directly from admin-marked UMKM Unggulan (respecting active search/filter).
        $carouselSource = ($search !== '' || $kategori !== '')
            ? (clone $query)->unggulan()->get()
            : Umkm::published()->unggulan()->latest('id_umkm')->get();
        $featuredUmkms = $carouselSource->values()->map(fn (Umkm $u, int $uIdx) => $u->toShowcasePayload($uIdx));

        // Dynamic category cards aggregated from published UMKMs
        $kategoriCards = $allPublished
            ->filter(fn ($u) => filled($u->kategori))
            ->groupBy('kategori')
            ->map(function ($group, $katName) {
                $first = $group->first();
                $produkCount = $group->sum(fn ($u) => is_array($u->produk) ? count($u->produk) : 0);

                return [
                    'nama'         => (string) $katName,
                    'umkm_count'   => $group->count(),
                    'produk_count' => $produkCount,
                    'cover'        => $first?->resolveCoverUrl(),
                ];
            })
            ->sortBy('nama')
            ->values();

        $kategoris = $kategoriCards->pluck('nama');
        $totalUmkmPublished = $allPublished->count();
        $totalProdukPublished = $allPublished->sum(fn ($u) => is_array($u->produk) ? count($u->produk) : 0);

        return view('portal.umkm.index', compact(
            'portal',
            'umkms',
            'kategoris',
            'kategoriCards',
            'featuredUmkms',
            'totalUmkmPublished',
            'totalProdukPublished',
            'search',
            'kategori',
            'sort'
        ));
    }

    public function umkmShow(int $id)
    {
        $portal = PortalSetting::getSettings();
        $umkm = Umkm::published()->findOrFail($id);

        return view('portal.umkm.show', compact('portal', 'umkm'));
    }

    public function pariwisataIndex(Request $request)
    {
        $portal = PortalSetting::getSettings();
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $sort = trim((string) $request->query('sort', 'terbaru'));

        $query = Pariwisata::published()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_wisata', 'like', "%{$search}%")
                        ->orWhere('pengelola_nama', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori));

        match ($sort) {
            'nama'    => $query->orderBy('nama_wisata'),
            'terlama' => $query->oldest('id_pariwisata'),
            default   => $query->latest('id_pariwisata'),
        };

        $pariwisatas = $query->paginate(12)->withQueryString();

        $allPublished = Pariwisata::published()->latest('id_pariwisata')->get();
        $heroDestinations = $allPublished->values()->map(fn (Pariwisata $w) => $w->toShowcasePayload());

        $kategoris = $allPublished
            ->pluck('kategori')
            ->filter(fn ($k) => filled($k))
            ->unique()
            ->sort()
            ->values();

        return view('portal.pariwisata.index', compact(
            'portal',
            'pariwisatas',
            'heroDestinations',
            'kategoris',
            'search',
            'kategori',
            'sort'
        ));
    }

    public function pariwisataShow(int $id)
    {
        $portal = PortalSetting::getSettings();
        $pariwisata = Pariwisata::published()->findOrFail($id);
        $otherDestinations = Pariwisata::published()
            ->where('id_pariwisata', '!=', $pariwisata->id_pariwisata)
            ->latest('id_pariwisata')
            ->take(3)
            ->get();

        return view('portal.pariwisata.show', compact('portal', 'pariwisata', 'otherDestinations'));
    }

    public function profilDesa()
    {
        $portal = PortalSetting::getSettings();
        $strukturOrganisasi = PerangkatDesa::getStrukturOrganisasi();
        $indeksDesa = PortalSetting::getIndeksDesaStats();

        return view('portal.desa.index', compact('portal', 'strukturOrganisasi', 'indeksDesa'));
    }

    public function transparansi(Request $request)
    {
        $portal = PortalSetting::getSettings();
        $requestedYear = $request->integer('tahun') ?: null;
        $indeksDesa = PortalSetting::getIndeksDesaStats($requestedYear);

        $sebaranDusun = \Illuminate\Support\Facades\Schema::hasTable('penduduks')
            ? \App\Models\Penduduk::selectRaw("COALESCE(NULLIF(TRIM(dusun), ''), 'Belum Terdata') as nama_dusun, COUNT(*) as total")
                ->groupBy('nama_dusun')
                ->orderByDesc('total')
                ->get()
            : collect();

        $sebaranPendidikan = \Illuminate\Support\Facades\Schema::hasTable('penduduks')
            ? \App\Models\Penduduk::selectRaw("COALESCE(NULLIF(TRIM(pendidikan), ''), 'Lainnya') as tingkat, COUNT(*) as total")
                ->groupBy('tingkat')
                ->orderByDesc('total')
                ->take(6)
                ->get()
            : collect();

        return view('portal.transparansi', compact(
            'portal',
            'indeksDesa',
            'sebaranDusun',
            'sebaranPendidikan'
        ));
    }

    public function madingIndex()
    {
        $portal = PortalSetting::getSettings();
        $madings = MadingDesa::published()
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id_mading')
            ->take(12)
            ->get();

        return view('portal.desa.mading-index', compact('portal', 'madings'));
    }

    public function madingShow(int $id)
    {
        $portal = PortalSetting::getSettings();
        $mading = MadingDesa::published()->findOrFail($id);

        return view('portal.desa.mading-show', compact('portal', 'mading'));
    }

    public function kontakDarurat()
    {
        $portal = PortalSetting::getSettings();
        $kontaks = KontakDarurat::published()
            ->orderBy('urutan')
            ->orderBy('id_kontak_darurat')
            ->get();

        return view('portal.kontak-darurat', compact('portal', 'kontaks'));
    }

    public function galeri()
    {
        $portal = PortalSetting::getSettings();
        $madings = MadingDesa::published()
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id_mading')
            ->take(12)
            ->get();
        $umkms = Umkm::published()->orderByDesc('id_umkm')->take(6)->get();
        $pariwisatas = Pariwisata::published()->orderByDesc('id_pariwisata')->take(6)->get();

        return view('portal.galeri', compact('portal', 'madings', 'umkms', 'pariwisatas'));
    }
}
