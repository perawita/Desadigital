<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\MadingDesa;
use App\Models\PortalSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MadingDesaController extends Controller
{
    public function index()
    {
        $portal = PortalSetting::getSettings();
        $madings = MadingDesa::orderByDesc('tanggal_terbit')
            ->orderByDesc('id_mading')
            ->paginate(15);

        return view('operator.mading.index', compact('portal', 'madings'));
    }

    public function create()
    {
        return view('operator.mading.form', [
            'mading' => new MadingDesa(['is_published' => true, 'tanggal_terbit' => now()->toDateString()]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'          => 'required|string|max:200',
            'kategori'       => 'required|string|max:80',
            'ringkasan'      => 'nullable|string|max:400',
            'konten'         => 'required|string|max:10000',
            'tanggal_terbit' => 'nullable|date',
            'gambar'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('mading', 'public');
        }

        $user = Auth::guard('admin')->user() ?? Auth::guard('web')->user();

        MadingDesa::create([
            'judul'          => $validated['judul'],
            'kategori'       => $validated['kategori'],
            'ringkasan'      => $validated['ringkasan'] ?? null,
            'konten'         => $validated['konten'],
            'gambar'         => $gambarPath,
            'tanggal_terbit' => $validated['tanggal_terbit'] ?? now()->toDateString(),
            'penulis'        => $user?->name ?? 'Operator Desa',
            'is_published'   => $request->boolean('is_published', true),
        ]);

        return redirect()->route('operator.mading.index')
            ->with('success', 'Mading desa berhasil dipublikasikan.');
    }

    public function edit(int $id)
    {
        $mading = MadingDesa::findOrFail($id);

        return view('operator.mading.form', compact('mading'));
    }

    public function update(Request $request, int $id)
    {
        $mading = MadingDesa::findOrFail($id);

        $validated = $request->validate([
            'judul'          => 'required|string|max:200',
            'kategori'       => 'required|string|max:80',
            'ringkasan'      => 'nullable|string|max:400',
            'konten'         => 'required|string|max:10000',
            'tanggal_terbit' => 'nullable|date',
            'gambar'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambarPath = $mading->gambar;
        if ($request->hasFile('gambar')) {
            if ($gambarPath) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('mading', 'public');
        }

        $mading->update([
            'judul'          => $validated['judul'],
            'kategori'       => $validated['kategori'],
            'ringkasan'      => $validated['ringkasan'] ?? null,
            'konten'         => $validated['konten'],
            'gambar'         => $gambarPath,
            'tanggal_terbit' => $validated['tanggal_terbit'] ?? $mading->tanggal_terbit,
            'is_published'   => $request->boolean('is_published'),
        ]);

        return redirect()->route('operator.mading.index')
            ->with('success', 'Mading desa berhasil diperbarui.');
    }

    public function togglePublish(int $id)
    {
        $mading = MadingDesa::findOrFail($id);
        $mading->update(['is_published' => !$mading->is_published]);

        return back()->with('success', 'Status publikasi mading diperbarui.');
    }

    public function destroy(int $id)
    {
        $mading = MadingDesa::findOrFail($id);
        if ($mading->gambar) {
            Storage::disk('public')->delete($mading->gambar);
        }
        $mading->delete();

        return redirect()->route('operator.mading.index')
            ->with('success', 'Mading desa berhasil dihapus.');
    }
}
