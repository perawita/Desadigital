<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Pariwisata;
use App\Models\Penduduk;
use App\Models\PortalSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PariwisataController extends Controller
{
    public function index(Request $request)
    {
        $portal = PortalSetting::getSettings();
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $sort = trim((string) $request->query('sort', 'terbaru'));

        $query = Pariwisata::when($search !== '', function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('nama_wisata', 'like', "%{$search}%")
                    ->orWhere('pengelola_nama', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        })->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori));

        match ($sort) {
            'nama'    => $query->orderBy('nama_wisata'),
            'terlama' => $query->oldest('id_pariwisata'),
            default   => $query->latest('id_pariwisata'),
        };

        $pariwisatas = $query->paginate(15)->withQueryString();
        $heroDestinations = Pariwisata::latest('id_pariwisata')->get()->map(fn (Pariwisata $w) => $w->toShowcasePayload());

        $kategoris = Pariwisata::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $penduduks = Penduduk::orderBy('nama')->get(['id_penduduk', 'nama', 'no_nik']);

        return view('operator.pariwisata.index', compact('portal', 'pariwisatas', 'heroDestinations', 'kategoris', 'search', 'kategori', 'sort', 'penduduks'));
    }

    public function create()
    {
        $penduduks = Penduduk::orderBy('nama')->get(['id_penduduk', 'nama', 'no_nik']);

        return view('operator.pariwisata.form', ['pariwisata' => new Pariwisata(['is_published' => true]), 'penduduks' => $penduduks]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatePariwisata($request);
        $penduduk = $this->resolvePenduduk($validated);

        $galeri = [];
        if ($request->hasFile('galeri_baru')) {
            foreach ($request->file('galeri_baru') as $file) {
                $galeri[] = $file->store('pariwisata/galeri', 'public');
            }
        }

        $videoPath = null;
        if ($request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('pariwisata/video', 'public');
        } elseif (!empty($validated['video_url'])) {
            $videoPath = trim((string) $validated['video_url']);
        }

        Pariwisata::create([
            'id_penduduk'       => $penduduk?->id_penduduk,
            'nama_wisata'       => $validated['nama_wisata'],
            'kategori'          => $validated['kategori'] ?? null,
            'pengelola_nama'    => $penduduk?->nama ?? $validated['pengelola_nama'],
            'pengelola_nik'     => $penduduk?->no_nik ?? $validated['pengelola_nik'],
            'lokasi'            => $validated['lokasi'],
            'kontak_pengelola'  => $validated['kontak_pengelola'] ?? null,
            'jam_buka'          => $validated['jam_buka'] ?? null,
            'harga_tiket'       => $validated['harga_tiket'] ?? null,
            'deskripsi_singkat' => $validated['deskripsi_singkat'] ?? null,
            'deskripsi'         => $validated['deskripsi'] ?? null,
            'sejarah'           => $validated['sejarah'] ?? null,
            'daya_tarik'        => $validated['daya_tarik'] ?? null,
            'fasilitas'         => $validated['fasilitas'] ?? null,
            'galeri'            => $galeri,
            'video_url'         => $videoPath,
            'latitude'          => $validated['latitude'] ?? null,
            'longitude'         => $validated['longitude'] ?? null,
            'is_published'      => $request->boolean('is_published', true),
        ]);

        return redirect()->route('operator.pariwisata.index')
            ->with('success', 'Data pariwisata berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $pariwisata = Pariwisata::findOrFail($id);
        $penduduks = Penduduk::orderBy('nama')->get(['id_penduduk', 'nama', 'no_nik']);

        return view('operator.pariwisata.form', compact('pariwisata', 'penduduks'));
    }

    public function update(Request $request, int $id)
    {
        $pariwisata = Pariwisata::findOrFail($id);
        $validated = $this->validatePariwisata($request);
        $penduduk = $this->resolvePenduduk($validated);

        $galeri = $pariwisata->galeri ?? [];
        $hapus = $request->input('hapus_galeri', []);
        if (!empty($hapus)) {
            $galeri = array_values(array_filter($galeri, function ($path) use ($hapus) {
                if (in_array($path, $hapus, true)) {
                    Storage::disk('public')->delete($path);
                    return false;
                }
                return true;
            }));
        }

        if ($request->hasFile('galeri_baru')) {
            foreach ($request->file('galeri_baru') as $file) {
                $galeri[] = $file->store('pariwisata/galeri', 'public');
            }
        }

        $videoPath = $pariwisata->video_url;
        if ($request->boolean('hapus_video') && $videoPath && !str_starts_with($videoPath, 'http')) {
            Storage::disk('public')->delete($videoPath);
            $videoPath = null;
        }
        if ($request->hasFile('video_file')) {
            if ($videoPath && !str_starts_with($videoPath, 'http')) {
                Storage::disk('public')->delete($videoPath);
            }
            $videoPath = $request->file('video_file')->store('pariwisata/video', 'public');
        } elseif ($request->has('video_url')) {
            $trimmedVideo = trim((string) ($validated['video_url'] ?? ''));
            $videoPath = $trimmedVideo !== '' ? $trimmedVideo : ($request->boolean('hapus_video') ? null : $videoPath);
        }

        $pariwisata->update([
            'id_penduduk'       => $penduduk?->id_penduduk,
            'nama_wisata'       => $validated['nama_wisata'],
            'kategori'          => $validated['kategori'] ?? null,
            'pengelola_nama'    => $penduduk?->nama ?? $validated['pengelola_nama'],
            'pengelola_nik'     => $penduduk?->no_nik ?? $validated['pengelola_nik'],
            'lokasi'            => $validated['lokasi'],
            'kontak_pengelola'  => $validated['kontak_pengelola'] ?? null,
            'jam_buka'          => $validated['jam_buka'] ?? null,
            'harga_tiket'       => $validated['harga_tiket'] ?? null,
            'deskripsi_singkat' => $validated['deskripsi_singkat'] ?? null,
            'deskripsi'         => $validated['deskripsi'] ?? null,
            'sejarah'           => $validated['sejarah'] ?? null,
            'daya_tarik'        => $validated['daya_tarik'] ?? null,
            'fasilitas'         => $validated['fasilitas'] ?? null,
            'galeri'            => $galeri,
            'video_url'         => $videoPath,
            'latitude'          => $validated['latitude'] ?? null,
            'longitude'         => $validated['longitude'] ?? null,
            'is_published'      => $request->boolean('is_published'),
        ]);

        return redirect()->route('operator.pariwisata.index')
            ->with('success', 'Data pariwisata berhasil diperbarui.');
    }

    public function togglePublish(int $id)
    {
        $pariwisata = Pariwisata::findOrFail($id);
        $pariwisata->update(['is_published' => !$pariwisata->is_published]);

        return back()->with('success', 'Status publikasi pariwisata diperbarui.');
    }

    public function destroy(int $id)
    {
        $pariwisata = Pariwisata::findOrFail($id);
        foreach ($pariwisata->galeri ?? [] as $path) {
            Storage::disk('public')->delete($path);
        }
        $pariwisata->delete();

        return redirect()->route('operator.pariwisata.index')
            ->with('success', 'Data pariwisata berhasil dihapus.');
    }

    private function validatePariwisata(Request $request): array
    {
        return $request->validate([
            'id_penduduk'       => 'nullable|integer',
            'nama_wisata'       => 'required|string|max:150',
            'kategori'          => 'nullable|string|max:80',
            'pengelola_nama'    => 'required|string|max:150',
            'pengelola_nik'     => 'required|string|max:32',
            'lokasi'            => 'required|string|max:255',
            'kontak_pengelola'  => 'nullable|string|max:100',
            'jam_buka'          => 'nullable|string|max:100',
            'harga_tiket'       => 'nullable|string|max:100',
            'deskripsi_singkat' => 'nullable|string|max:400',
            'deskripsi'         => 'nullable|string|max:5000',
            'sejarah'           => 'nullable|string|max:4000',
            'daya_tarik'        => 'nullable|string|max:3000',
            'fasilitas'         => 'nullable|string|max:2000',
            'video_url'         => 'nullable|string|max:500',
            'video_file'        => 'nullable|file|mimetypes:video/mp4,video/webm|max:20480',
            'latitude'          => 'nullable|numeric|between:-90,90',
            'longitude'         => 'nullable|numeric|between:-180,180',
            'galeri_baru'       => 'nullable|array',
            'galeri_baru.*'     => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_galeri'      => 'nullable|array',
        ]);
    }

    private function resolvePenduduk(array $validated): ?Penduduk
    {
        if (!empty($validated['id_penduduk'])) {
            return Penduduk::find($validated['id_penduduk']);
        }

        return Penduduk::where('no_nik', $validated['pengelola_nik'])
            ->whereRaw('LOWER(TRIM(nama)) = ?', [mb_strtolower(trim($validated['pengelola_nama']))])
            ->first();
    }
}
