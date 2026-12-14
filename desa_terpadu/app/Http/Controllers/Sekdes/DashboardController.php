<?php

namespace App\Http\Controllers\Sekdes;

use App\Http\Controllers\Controller;
use App\Models\KeuanganLpj;
use App\Models\KeuanganSpp;
use App\Models\MadingDesa;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $portal = PortalSetting::getSettings();
        $indeks = PortalSetting::getIndeksDesaStats();

        $stats = [
            'menunggu'       => PengajuanSurat::where('status', 'Menunggu')->count(),
            'menunggu_kades' => PengajuanSurat::where('status', 'Menunggu Kades')->count(),
            'disetujui'      => PengajuanSurat::where('status', 'Disetujui')->count(),
            'perbaikan'      => PengajuanSurat::where('status', 'Perbaikan')->count(),
            'hari_ini'       => PengajuanSurat::whereDate('created_at', today())->count(),
            'total_warga'    => Schema::hasTable('penduduks') ? Penduduk::count() : 0,
            'total_staf'     => Schema::hasTable('perangkat_desas') ? PerangkatDesa::where('aktif', true)->count() : 0,
            'total_mading'   => Schema::hasTable('mading_desas') ? MadingDesa::published()->count() : 0,
            'spp_sekdes'     => Schema::hasTable('keuangan_spps') ? KeuanganSpp::where('status', KeuanganSpp::STATUS_MENUNGGU_SEKDES)->count() : 0,
            'spp_siap_cair'  => Schema::hasTable('keuangan_spps') ? KeuanganSpp::where('status', KeuanganSpp::STATUS_DISETUJUI)->count() : 0,
            'lpj_menunggu'   => Schema::hasTable('keuangan_lpjs') ? KeuanganLpj::where('status', KeuanganLpj::STATUS_MENUNGGU_CEK)->count() : 0,
        ];

        $recentPengajuan = PengajuanSurat::with(['user', 'user.penduduk', 'penduduk', 'jenisSurat'])
            ->where('status', 'Menunggu')
            ->latest('id_pengajuan_surat')
            ->limit(8)
            ->get();

        return view('sekdes.dashboard', compact('portal', 'indeks', 'stats', 'recentPengajuan'));
    }
}
