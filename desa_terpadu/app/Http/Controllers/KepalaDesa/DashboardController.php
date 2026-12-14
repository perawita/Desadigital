<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\ChatSession;
use App\Models\KeuanganSpp;
use App\Models\MadingDesa;
use App\Models\Pariwisata;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\Umkm;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $portal = PortalSetting::getSettings();
        $indeks = PortalSetting::getIndeksDesaStats();

        $stats = [
            'perlu_ttd'    => PengajuanSurat::where('status', 'Menunggu Kades')->count(),
            'masuk_baru'   => PengajuanSurat::whereIn('status', ['Menunggu', 'Menunggu Verifikasi', 'Diajukan'])->count(),
            'diproses'     => PengajuanSurat::whereIn('status', ['Diproses', 'Diverifikasi'])->count(),
            'disetujui'    => PengajuanSurat::where('status', 'Disetujui')->count(),
            'ditolak'      => PengajuanSurat::where('status', 'Ditolak')->count(),
            'hari_ini'     => PengajuanSurat::whereDate('created_at', today())->count(),
            'total_warga'  => Schema::hasTable('penduduks') ? Penduduk::count() : 0,
            'total_umkm'   => Schema::hasTable('umkms') ? Umkm::count() : 0,
            'total_wisata' => Schema::hasTable('pariwisatas') ? Pariwisata::count() : 0,
            'total_mading' => Schema::hasTable('mading_desas') ? MadingDesa::published()->count() : 0,
            'total_chat'   => Schema::hasTable('chat_sessions') ? ChatSession::count() : 0,
            'total_staf'   => Schema::hasTable('perangkat_desas') ? PerangkatDesa::where('aktif', true)->count() : 0,
            'spp_menunggu_kades' => Schema::hasTable('keuangan_spps') ? KeuanganSpp::where('status', KeuanganSpp::STATUS_MENUNGGU_KADES)->count() : 0,
        ];

        $recentPengajuan = PengajuanSurat::with(['user.penduduk', 'penduduk', 'jenisSurat'])
            ->where('status', 'Menunggu Kades')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $recentMading = Schema::hasTable('mading_desas')
            ? MadingDesa::published()->orderByDesc('tanggal_terbit')->orderByDesc('id_mading')->limit(3)->get()
            : collect();

        $recentChats = Schema::hasTable('chat_sessions')
            ? ChatSession::with('messages')->latest('updated_at')->limit(3)->get()
            : collect();

        return view('kades.dashboard', compact(
            'portal',
            'indeks',
            'stats',
            'recentPengajuan',
            'recentMading',
            'recentChats'
        ));
    }
}
