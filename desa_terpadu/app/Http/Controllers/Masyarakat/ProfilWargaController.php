<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\LaporanDataKurang;
use App\Services\KelengkapanDataWargaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilWargaController extends Controller
{
    public function index(KelengkapanDataWargaService $kelengkapanService)
    {
        $user = Auth::guard('web')->user();
        $penduduk = $user->penduduk;
        $kelengkapan = $kelengkapanService->check($penduduk);

        $laporans = LaporanDataKurang::where('id_user', $user->id_user)
            ->latest('id_laporan_data')
            ->take(10)
            ->get();

        return view('masyarakat.profil.index', compact('user', 'penduduk', 'kelengkapan', 'laporans'));
    }

    public function storePelengkapan(Request $request, KelengkapanDataWargaService $kelengkapanService)
    {
        $user = Auth::guard('web')->user();
        $penduduk = $user->penduduk;

        if (!$penduduk) {
            return redirect()->route('warga.profil.index')
                ->with('error', 'Akun Anda belum ditautkan dengan data NIK penduduk. Hubungi Admin Desa.');
        }

        $validated = $request->validate([
            'no_kk'               => 'required|digits:16',
            'alamat_usulan'       => 'nullable|string|max:255',
            'pekerjaan_usulan'    => 'nullable|string|max:120',
            'catatan_warga'       => 'required|string|min:5|max:2000',
            'dokumen_pendukung'   => 'nullable|array|max:5',
            'dokumen_pendukung.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'no_kk.required'            => 'Nomor KK (16 digit) wajib diisi untuk verifikasi keluarga.',
            'no_kk.digits'              => 'Nomor KK harus terdiri dari tepat 16 digit angka.',
            'catatan_warga.required'    => 'Keterangan pelengkapan data wajib diisi.',
            'catatan_warga.min'         => 'Keterangan minimal 5 karakter.',
            'dokumen_pendukung.*.mimes' => 'Format dokumen pendukung harus PDF, JPG, atau PNG.',
            'dokumen_pendukung.*.max'   => 'Ukuran setiap dokumen maksimal 5 MB.',
        ]);

        $kelengkapan = $kelengkapanService->check($penduduk, $validated['no_kk']);
        $fieldKurang = array_column($kelengkapan['missing_fields'], 'label');

        $uploadedFiles = [];
        if ($request->hasFile('dokumen_pendukung')) {
            foreach ($request->file('dokumen_pendukung') as $file) {
                $uploadedFiles[] = $file->store('pelengkapan-data', 'public');
            }
        }

        LaporanDataKurang::create([
            'id_user'           => $user->id_user,
            'id_penduduk'       => $penduduk->id_penduduk,
            'no_kk'             => $validated['no_kk'],
            'field_kurang'      => $fieldKurang,
            'data_usulan'       => [
                'no_kk'     => $validated['no_kk'],
                'alamat'    => $validated['alamat_usulan'] ?? null,
                'pekerjaan' => $validated['pekerjaan_usulan'] ?? null,
            ],
            'catatan_warga'     => $validated['catatan_warga'],
            'dokumen_pendukung' => $uploadedFiles,
            'status'            => 'menunggu',
        ]);

        return redirect()->route('warga.profil.index')
            ->with('success', 'Laporan data kurang & pengajuan pelengkapan data berhasil dikirim ke petugas desa.');
    }
}
