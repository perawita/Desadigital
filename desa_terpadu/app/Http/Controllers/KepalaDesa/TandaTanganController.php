<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\TandaTangan;
use App\Models\User;
use App\Services\ControlSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TandaTanganController extends Controller
{
    public function edit()
    {
        $tandaTangan = TandaTangan::getSettings();
        $portal = PortalSetting::getSettings();

        return view('kades.tanda_tangan.edit', compact('tandaTangan', 'portal'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nipd'      => 'nullable|string|max:50',
            'nama'      => 'required|string|max:100',
            'gambar_qr' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'hapus_qr'  => 'nullable|boolean',
        ]);

        $tandaTangan = TandaTangan::getSettings();
        $data = [
            'nipd' => $request->nipd,
            'nama' => $request->nama,
        ];

        if ($request->boolean('hapus_qr') && $tandaTangan->gambar_qr) {
            Storage::disk('public')->delete($tandaTangan->gambar_qr);
            $data['gambar_qr'] = null;
        }

        if ($request->hasFile('gambar_qr')) {
            if ($tandaTangan->gambar_qr) {
                Storage::disk('public')->delete($tandaTangan->gambar_qr);
            }
            $data['gambar_qr'] = $request->file('gambar_qr')->store('tanda_tangan', 'public');
        }

        $tandaTangan->update($data);

        PerangkatDesa::where('kelompok', PerangkatDesa::KELOMPOK_PIMPINAN)
            ->update([
                'nama_pegawai' => $request->nama,
                'nipd'         => $request->nipd,
            ]);
        User::where('role', 'kepala_desa')->update(['name' => $request->nama]);

        $syncService = app(ControlSyncService::class);
        $syncService->pushToControl(null, [
            'kades_name' => $request->nama,
        ]);
        $syncService->logActivity(
            'KADES_UPDATE_TTE',
            "Kepala Desa memperbarui pengaturan TTE: {$request->nama}"
        );

        return redirect()
            ->route('kades.tanda_tangan.edit')
            ->with('success', 'Pengaturan Tanda Tangan Elektronik (TTE) berhasil diperbarui.');
    }
}
