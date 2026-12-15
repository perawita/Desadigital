<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UmkmSayaController extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();
        $umkms = Umkm::ownedByUser($user)->latest('id_umkm')->get();

        return view('masyarakat.umkm.index', compact('umkms'));
    }

    public function create()
    {
        $user = Auth::guard('web')->user();
        if (!$user->penduduk) {
            return redirect()->route('warga.umkm.index')
                ->with('error', 'Akun Anda belum tertaut dengan data NIK penduduk. Hubungi Operator/Admin Desa.');
        }

        return view('masyarakat.umkm.create', ['penduduk' => $user->penduduk]);
    }

    public function store(Request $request)
    {
        $user = Auth::guard('web')->user();
        $penduduk = $user->penduduk;
        if (!$penduduk) {
            return redirect()->route('warga.umkm.index')
                ->with('error', 'Akun Anda belum tertaut dengan data NIK penduduk.');
        }

        $validated = $request->validate([
            'nama_usaha'          => 'required|string|max:150',
            'kategori'            => 'nullable|string|max:80',
            'lokasi'              => 'required|string|max:255',
            'kontak_penjual'      => 'required|string|max:100',
            'deskripsi'           => 'nullable|string|max:3000',
            'produk_nama'         => 'nullable|array',
            'produk_nama.*'       => 'nullable|string|max:150',
            'produk_harga'        => 'nullable|array',
            'produk_harga.*'      => 'nullable|string|max:80',
            'produk_deskripsi'    => 'nullable|array',
            'produk_deskripsi.*'  => 'nullable|string|max:300',
            'galeri_baru'         => 'nullable|array',
            'galeri_baru.*'       => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $produkList = [];
        foreach ($request->input('produk_nama', []) as $idx => $namaProduk) {
            $nama = trim((string) $namaProduk);
            if ($nama === '') {
                continue;
            }
            $produkList[] = [
                'nama'      => $nama,
                'harga'     => trim((string) ($request->input('produk_harga.' . $idx) ?? '')),
                'deskripsi' => trim((string) ($request->input('produk_deskripsi.' . $idx) ?? '')),
            ];
        }

        $galeri = [];
        if ($request->hasFile('galeri_baru')) {
            foreach ($request->file('galeri_baru') as $file) {
                $galeri[] = $file->store('umkm/galeri', 'public');
            }
        }

        Umkm::create([
            'id_penduduk'    => $penduduk->id_penduduk,
            'nama_usaha'     => $validated['nama_usaha'],
            'kategori'       => $validated['kategori'] ?? null,
            'pemilik_nama'   => $penduduk->nama,
            'pemilik_nik'    => $penduduk->no_nik,
            'lokasi'         => $validated['lokasi'],
            'kontak_penjual' => $validated['kontak_penjual'],
            'deskripsi'      => $validated['deskripsi'] ?? null,
            'produk'         => $produkList,
            'galeri'         => $galeri,
            'is_published'   => false,
        ]);

        return redirect()->route('warga.umkm.index')
            ->with('success', 'Pengajuan UMKM baru berhasil dikirim dan menunggu verifikasi Operator Desa untuk dipublikasikan.');
    }

    public function edit(int $id)
    {
        $user = Auth::guard('web')->user();
        $umkm = Umkm::findOrFail($id);

        if (!$umkm->isOwnedByUser($user)) {
            abort(403, 'Anda hanya dapat mengelola UMKM milik Anda sendiri.');
        }

        return view('masyarakat.umkm.edit', compact('umkm'));
    }

    public function update(Request $request, int $id)
    {
        $user = Auth::guard('web')->user();
        $umkm = Umkm::findOrFail($id);

        if (!$umkm->isOwnedByUser($user)) {
            abort(403, 'Anda hanya dapat mengelola UMKM milik Anda sendiri.');
        }

        $validated = $request->validate([
            'nama_usaha'          => 'required|string|max:150',
            'kategori'            => 'nullable|string|max:80',
            'lokasi'              => 'required|string|max:255',
            'kontak_penjual'      => 'required|string|max:100',
            'deskripsi'           => 'nullable|string|max:3000',
            'produk_nama'         => 'nullable|array',
            'produk_nama.*'       => 'nullable|string|max:150',
            'produk_harga'        => 'nullable|array',
            'produk_harga.*'      => 'nullable|string|max:80',
            'produk_deskripsi'    => 'nullable|array',
            'produk_deskripsi.*'  => 'nullable|string|max:300',
            'galeri_baru'         => 'nullable|array',
            'galeri_baru.*'       => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_galeri'        => 'nullable|array',
        ]);

        $produkList = [];
        foreach ($request->input('produk_nama', []) as $idx => $namaProduk) {
            $nama = trim((string) $namaProduk);
            if ($nama === '') {
                continue;
            }
            $produkList[] = [
                'nama'      => $nama,
                'harga'     => trim((string) ($request->input('produk_harga.' . $idx) ?? '')),
                'deskripsi' => trim((string) ($request->input('produk_deskripsi.' . $idx) ?? '')),
            ];
        }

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
            'nama_usaha'     => $validated['nama_usaha'],
            'kategori'       => $validated['kategori'] ?? null,
            'lokasi'         => $validated['lokasi'],
            'kontak_penjual' => $validated['kontak_penjual'],
            'deskripsi'      => $validated['deskripsi'] ?? null,
            'produk'         => $produkList,
            'galeri'         => $galeri,
        ]);

        return redirect()->route('warga.umkm.index')
            ->with('success', 'Data UMKM Anda berhasil diperbarui.');
    }
}
