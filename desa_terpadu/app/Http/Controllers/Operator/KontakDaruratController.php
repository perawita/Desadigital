<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\KontakDarurat;
use App\Models\PortalSetting;
use Illuminate\Http\Request;

class KontakDaruratController extends Controller
{
    public function index()
    {
        $portal = PortalSetting::getSettings();
        $kontaks = KontakDarurat::orderBy('urutan')
            ->orderBy('id_kontak_darurat')
            ->get();

        $kategoriList = KontakDarurat::KATEGORI_LIST;

        return view('operator.kontak_darurat.index', compact('portal', 'kontaks', 'kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori'      => 'required|string|in:babinsa,bhabinkamtibmas,ambulan,damkar,lainnya',
            'nama_instansi' => 'required|string|max:150',
            'nama_petugas'  => 'nullable|string|max:150',
            'nomor_telepon' => 'required|string|max:60',
            'alamat_pos'    => 'nullable|string|max:255',
            'keterangan'    => 'nullable|string|max:255',
            'urutan'        => 'nullable|integer|min:1|max:999',
        ]);

        KontakDarurat::create([
            'kategori'      => $validated['kategori'],
            'nama_instansi' => $validated['nama_instansi'],
            'nama_petugas'  => $validated['nama_petugas'] ?? null,
            'nomor_telepon' => $validated['nomor_telepon'],
            'alamat_pos'    => $validated['alamat_pos'] ?? null,
            'keterangan'    => $validated['keterangan'] ?? null,
            'urutan'        => $validated['urutan'] ?? (KontakDarurat::max('urutan') + 1),
            'is_published'  => $request->boolean('is_published', true),
        ]);

        return redirect()->route('operator.kontak_darurat.index')
            ->with('success', 'Kontak darurat berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $kontak = KontakDarurat::findOrFail($id);

        $validated = $request->validate([
            'kategori'      => 'required|string|in:babinsa,bhabinkamtibmas,ambulan,damkar,lainnya',
            'nama_instansi' => 'required|string|max:150',
            'nama_petugas'  => 'nullable|string|max:150',
            'nomor_telepon' => 'required|string|max:60',
            'alamat_pos'    => 'nullable|string|max:255',
            'keterangan'    => 'nullable|string|max:255',
            'urutan'        => 'nullable|integer|min:1|max:999',
        ]);

        $kontak->update([
            'kategori'      => $validated['kategori'],
            'nama_instansi' => $validated['nama_instansi'],
            'nama_petugas'  => $validated['nama_petugas'] ?? null,
            'nomor_telepon' => $validated['nomor_telepon'],
            'alamat_pos'    => $validated['alamat_pos'] ?? null,
            'keterangan'    => $validated['keterangan'] ?? null,
            'urutan'        => $validated['urutan'] ?? $kontak->urutan,
            'is_published'  => $request->boolean('is_published'),
        ]);

        return redirect()->route('operator.kontak_darurat.index')
            ->with('success', 'Kontak darurat berhasil diperbarui.');
    }

    public function togglePublish(int $id)
    {
        $kontak = KontakDarurat::findOrFail($id);
        $kontak->update(['is_published' => !$kontak->is_published]);

        return back()->with('success', 'Status publikasi kontak darurat diperbarui.');
    }

    public function destroy(int $id)
    {
        $kontak = KontakDarurat::findOrFail($id);
        $kontak->delete();

        return redirect()->route('operator.kontak_darurat.index')
            ->with('success', 'Kontak darurat berhasil dihapus.');
    }
}
