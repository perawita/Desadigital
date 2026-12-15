<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Pariwisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PariwisataSayaController extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();
        $pariwisatas = Pariwisata::ownedByUser($user)->latest('id_pariwisata')->get();

        return view('masyarakat.pariwisata.index', compact('pariwisatas'));
    }

    public function create()
    {
        $user = Auth::guard('web')->user();
        if (!$user->penduduk) {
            return redirect()->route('warga.pariwisata.index')
                ->with('error', 'Akun Anda belum tertaut dengan data NIK penduduk. Hubungi Operator/Admin Desa.');
        }

        return view('masyarakat.pariwisata.create', ['penduduk' => $user->penduduk]);
    }

    public function store(Request $request)
    {
        $user = Auth::guard('web')->user();
        $penduduk = $user->penduduk;
        if (!$penduduk) {
            return redirect()->route('warga.pariwisata.index')
                ->with('error', 'Akun Anda belum tertaut dengan data NIK penduduk.');
        }

        $validated = $request->validate([
            'nama_wisata'      => 'required|string|max:150',
            'kategori'         => 'nullable|string|max:80',
            'lokasi'           => 'required|string|max:255',
            'kontak_pengelola' => 'nullable|string|max:100',
            'jam_buka'         => 'nullable|string|max:100',
            'harga_tiket'      => 'nullable|string|max:100',
            'deskripsi'        => 'nullable|string|max:3000',
            'galeri_baru'      => 'nullable|array',
            'galeri_baru.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $galeri = [];
        if ($request->hasFile('galeri_baru')) {
            foreach ($request->file('galeri_baru') as $file) {
                $galeri[] = $file->store('pariwisata/galeri', 'public');
            }
        }

        Pariwisata::create([
            'id_penduduk'      => $penduduk->id_penduduk,
            'nama_wisata'      => $validated['nama_wisata'],
            'kategori'         => $validated['kategori'] ?? null,
            'pengelola_nama'   => $penduduk->nama,
            'pengelola_nik'    => $penduduk->no_nik,
            'lokasi'           => $validated['lokasi'],
            'kontak_pengelola' => $validated['kontak_pengelola'] ?? null,
            'jam_buka'         => $validated['jam_buka'] ?? null,
            'harga_tiket'      => $validated['harga_tiket'] ?? null,
            'deskripsi'        => $validated['deskripsi'] ?? null,
            'galeri'           => $galeri,
            'is_published'     => false,
        ]);

        return redirect()->route('warga.pariwisata.index')
            ->with('success', 'Pengajuan destinasi pariwisata berhasil dikirim dan menunggu verifikasi Operator Desa.');
    }

    public function edit(int $id)
    {
        $user = Auth::guard('web')->user();
        $pariwisata = Pariwisata::findOrFail($id);

        if (!$pariwisata->isOwnedByUser($user)) {
            abort(403, 'Anda hanya dapat mengelola pariwisata yang Anda kelola.');
        }

        return view('masyarakat.pariwisata.edit', compact('pariwisata'));
    }

    public function update(Request $request, int $id)
    {
        $user = Auth::guard('web')->user();
        $pariwisata = Pariwisata::findOrFail($id);

        if (!$pariwisata->isOwnedByUser($user)) {
            abort(403, 'Anda hanya dapat mengelola pariwisata yang Anda kelola.');
        }

        $validated = $request->validate([
            'nama_wisata'      => 'required|string|max:150',
            'kategori'         => 'nullable|string|max:80',
            'lokasi'           => 'required|string|max:255',
            'kontak_pengelola' => 'nullable|string|max:100',
            'jam_buka'         => 'nullable|string|max:100',
            'harga_tiket'      => 'nullable|string|max:100',
            'deskripsi'        => 'nullable|string|max:3000',
            'galeri_baru'      => 'nullable|array',
            'galeri_baru.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_galeri'     => 'nullable|array',
        ]);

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

        $pariwisata->update([
            'nama_wisata'      => $validated['nama_wisata'],
            'kategori'         => $validated['kategori'] ?? null,
            'lokasi'           => $validated['lokasi'],
            'kontak_pengelola' => $validated['kontak_pengelola'] ?? null,
            'jam_buka'         => $validated['jam_buka'] ?? null,
            'harga_tiket'      => $validated['harga_tiket'] ?? null,
            'deskripsi'        => $validated['deskripsi'] ?? null,
            'galeri'           => $galeri,
        ]);

        return redirect()->route('warga.pariwisata.index')
            ->with('success', 'Data pariwisata Anda berhasil diperbarui.');
    }
}
