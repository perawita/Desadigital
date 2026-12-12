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

        $umkms = Umkm::published()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_usaha', 'like', "%{$search}%")
                        ->orWhere('pemilik_nama', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->latest('id_umkm')
            ->paginate(12)
            ->withQueryString();

        $kategoris = Umkm::published()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->pluck('kategori');

        return view('portal.umkm.index', compact('portal', 'umkms', 'kategoris', 'search', 'kategori'));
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

        $pariwisatas = Pariwisata::published()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_wisata', 'like', "%{$search}%")
                        ->orWhere('pengelola_nama', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->latest('id_pariwisata')
            ->paginate(12)
            ->withQueryString();

        return view('portal.pariwisata.index', compact('portal', 'pariwisatas', 'search'));
    }

    public function pariwisataShow(int $id)
    {
        $portal = PortalSetting::getSettings();
        $pariwisata = Pariwisata::published()->findOrFail($id);

        return view('portal.pariwisata.show', compact('portal', 'pariwisata'));
    }

    public function profilDesa()
    {
        $portal = PortalSetting::getSettings();
        $strukturOrganisasi = PerangkatDesa::getStrukturOrganisasi();

        return view('portal.desa.index', compact('portal', 'strukturOrganisasi'));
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
