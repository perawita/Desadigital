<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\PortalSetting;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $portal = PortalSetting::getSettings();
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $sort = trim((string) $request->query('sort', 'terbaru'));

        $query = Umkm::when($search !== '', function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('nama_usaha', 'like', "%{$search}%")
                    ->orWhere('pemilik_nama', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('produk', 'like', "%{$search}%");
            });
        })->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori));

        match ($sort) {
            'nama'    => $query->orderBy('nama_usaha'),
            'terlama' => $query->oldest('id_umkm'),
            default   => $query->latest('id_umkm'),
        };

        $umkms = $query->paginate(15)->withQueryString();
        $featuredUmkms = $umkms->getCollection()->values()->map(function (Umkm $u, int $idx) {
            $payload = $u->toShowcasePayload($idx);
            $payload['model'] = $u;
            return $payload;
        });

        $kategoris = Umkm::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $penduduks = Penduduk::orderBy('nama')->get(['id_penduduk', 'nama', 'no_nik']);

        return view('operator.umkm.index', compact('portal', 'umkms', 'featuredUmkms', 'search', 'kategori', 'sort', 'kategoris', 'penduduks'));
    }

    public function create()
    {
        $penduduks = Penduduk::orderBy('nama')->get(['id_penduduk', 'nama', 'no_nik']);

        return view('operator.umkm.form', ['umkm' => new Umkm(['is_published' => true, 'is_unggulan' => true]), 'penduduks' => $penduduks]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateUmkm($request);
        $penduduk = $this->resolvePenduduk($validated);

        $galeri = [];
        if ($request->hasFile('galeri_baru')) {
            foreach ($request->file('galeri_baru') as $file) {
                $galeri[] = $file->store('umkm/galeri', 'public');
            }
        }

        Umkm::create([
            'id_penduduk'    => $penduduk?->id_penduduk,
            'nama_usaha'     => $validated['nama_usaha'],
            'kategori'       => $validated['kategori'] ?? null,
            'pemilik_nama'   => $penduduk?->nama ?? $validated['pemilik_nama'],
            'pemilik_nik'    => $penduduk?->no_nik ?? $validated['pemilik_nik'],
            'lokasi'         => $validated['lokasi'],
            'kontak_penjual' => $validated['kontak_penjual'],
            'deskripsi'      => $validated['deskripsi'] ?? null,
            'produk'         => $this->extractProduk($request),
            'galeri'         => $galeri,
            'is_published'   => $request->boolean('is_published', true),
            'is_unggulan'    => $request->boolean('is_unggulan'),
        ]);

        return redirect()->route('operator.umkm.index')
            ->with('success', 'Data UMKM berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $umkm = Umkm::findOrFail($id);
        $penduduks = Penduduk::orderBy('nama')->get(['id_penduduk', 'nama', 'no_nik']);

        return view('operator.umkm.form', compact('umkm', 'penduduks'));
    }

    public function update(Request $request, int $id)
    {
        $umkm = Umkm::findOrFail($id);
        $validated = $this->validateUmkm($request);
        $penduduk = $this->resolvePenduduk($validated);

        $galeri = $umkm->galeri ?? [];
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
                $galeri[] = $file->store('umkm/galeri', 'public');
            }
        }

        $umkm->update([
            'id_penduduk'    => $penduduk?->id_penduduk,
            'nama_usaha'     => $validated['nama_usaha'],
            'kategori'       => $validated['kategori'] ?? null,
            'pemilik_nama'   => $penduduk?->nama ?? $validated['pemilik_nama'],
            'pemilik_nik'    => $penduduk?->no_nik ?? $validated['pemilik_nik'],
            'lokasi'         => $validated['lokasi'],
            'kontak_penjual' => $validated['kontak_penjual'],
            'deskripsi'      => $validated['deskripsi'] ?? null,
            'produk'         => $this->extractProduk($request),
            'galeri'         => $galeri,
            'is_published'   => $request->boolean('is_published'),
            'is_unggulan'    => $request->boolean('is_unggulan'),
        ]);

        return redirect()->route('operator.umkm.index')
            ->with('success', 'Data UMKM berhasil diperbarui.');
    }

    public function togglePublish(int $id)
    {
        $umkm = Umkm::findOrFail($id);
        $umkm->update(['is_published' => !$umkm->is_published]);

        return back()->with('success', 'Status publikasi UMKM diperbarui.');
    }

    public function destroy(int $id)
    {
        $umkm = Umkm::findOrFail($id);
        foreach ($umkm->galeri ?? [] as $path) {
            Storage::disk('public')->delete($path);
        }
        $umkm->delete();

        return redirect()->route('operator.umkm.index')
            ->with('success', 'Data UMKM berhasil dihapus.');
    }

    private function validateUmkm(Request $request): array
    {
        return $request->validate([
            'id_penduduk'        => 'nullable|integer',
            'nama_usaha'         => 'required|string|max:150',
            'kategori'           => 'nullable|string|max:80',
            'pemilik_nama'       => 'required|string|max:150',
            'pemilik_nik'        => 'required|string|max:32',
            'lokasi'             => 'required|string|max:255',
            'kontak_penjual'     => 'required|string|max:100',
            'deskripsi'          => 'nullable|string|max:3000',
            'produk_nama'        => 'nullable|array',
            'produk_nama.*'      => 'nullable|string|max:150',
            'produk_harga'       => 'nullable|array',
            'produk_harga.*'     => 'nullable|string|max:80',
            'produk_deskripsi'   => 'nullable|array',
            'produk_deskripsi.*' => 'nullable|string|max:300',
            'galeri_baru'        => 'nullable|array',
            'galeri_baru.*'      => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_galeri'       => 'nullable|array',
        ]);
    }

    private function resolvePenduduk(array $validated): ?Penduduk
    {
        if (!empty($validated['id_penduduk'])) {
            return Penduduk::find($validated['id_penduduk']);
        }

        return Penduduk::where('no_nik', $validated['pemilik_nik'])
            ->whereRaw('LOWER(TRIM(nama)) = ?', [mb_strtolower(trim($validated['pemilik_nama']))])
            ->first();
    }

    /**
     * @return array<int, array{nama: string, harga: string, deskripsi: string}>
     */
    private function extractProduk(Request $request): array
    {
        $list = [];
        foreach ($request->input('produk_nama', []) as $idx => $namaProduk) {
            $nama = trim((string) $namaProduk);
            if ($nama === '') {
                continue;
            }
            $list[] = [
                'nama'      => $nama,
                'harga'     => trim((string) ($request->input('produk_harga.' . $idx) ?? '')),
                'deskripsi' => trim((string) ($request->input('produk_deskripsi.' . $idx) ?? '')),
            ];
        }

        return $list;
    }
}
