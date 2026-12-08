<?php

namespace App\Http\Controllers\Sekdes;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'menunggu'       => PengajuanSurat::where('status', 'Menunggu')->count(),
            'menunggu_kades' => PengajuanSurat::where('status', 'Menunggu Kades')->count(),
            'disetujui'      => PengajuanSurat::where('status', 'Disetujui')->count(),
            'perbaikan'      => PengajuanSurat::where('status', 'Perbaikan')->count(),
            'total_warga'    => Penduduk::count(),
        ];

        $recentPengajuan = PengajuanSurat::with(['user', 'user.penduduk', 'penduduk', 'jenisSurat'])
            ->where('status', 'Menunggu')
            ->latest('id_pengajuan_surat')
            ->limit(10)
            ->get();

        return view('sekdes.dashboard', compact('stats', 'recentPengajuan'));
    }
}
