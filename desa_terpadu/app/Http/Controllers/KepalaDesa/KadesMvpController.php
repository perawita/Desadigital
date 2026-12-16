<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\ApbdesAnggaran;
use App\Models\AsetDesa;
use App\Models\ChatSession;
use App\Models\KeuanganApproval;
use App\Models\KeuanganSpp;
use App\Models\KeuanganTransaction;
use App\Models\MadingDesa;
use App\Models\Pariwisata;
use App\Models\Penduduk;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\Umkm;
use App\Services\KeuanganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class KadesMvpController extends Controller
{
    public function keuangan()
    {
        $portal = PortalSetting::getSettings();
        $indeks = PortalSetting::getIndeksDesaStats();

        $umkms = Schema::hasTable('umkms')
            ? Umkm::orderByDesc('id_umkm')->limit(6)->get()
            : collect();

        $pariwisatas = Schema::hasTable('pariwisatas')
            ? Pariwisata::orderByDesc('id_pariwisata')->limit(6)->get()
            : collect();

        $anggarans = ApbdesAnggaran::orderBy('kode_rekening')->get();
        $spps = KeuanganSpp::with(['anggaran', 'verifierSekdes', 'approverKades', 'transactions'])
            ->orderByRaw("CASE status WHEN 'menunggu_kades' THEN 1 WHEN 'disetujui' THEN 2 WHEN 'menunggu_sekdes' THEN 3 WHEN 'dicairkan' THEN 4 ELSE 5 END")
            ->latest('id')
            ->get();
        $asetDesa = AsetDesa::orderBy('kode_aset')->get();
        $transactions = KeuanganTransaction::with(['anggaran', 'spp'])
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->limit(10)
            ->get();
        $approvals = KeuanganApproval::latest('acted_at')->limit(10)->get();

        $summary = [
            'total_pagu'      => (float) $anggarans->sum('pagu_anggaran'),
            'total_realisasi' => (float) $anggarans->sum('realisasi_anggaran'),
            'menunggu_kades'  => $spps->where('status', KeuanganSpp::STATUS_MENUNGGU_KADES)->count(),
            'siap_cair'       => $spps->where('status', KeuanganSpp::STATUS_DISETUJUI)->count(),
            'dicairkan'       => $spps->where('status', KeuanganSpp::STATUS_DICAIRKAN)->count(),
        ];

        return view('kades.keuangan.index', compact(
            'portal',
            'indeks',
            'umkms',
            'pariwisatas',
            'anggarans',
            'spps',
            'asetDesa',
            'transactions',
            'approvals',
            'summary'
        ));
    }

    public function sppDecision(Request $request, int $id, KeuanganService $keuangan)
    {
        $spp = KeuanganSpp::findOrFail($id);
        $validated = $request->validate([
            'decision'      => 'required|in:disetujui,revisi,ditolak',
            'catatan_kades' => 'nullable|string|max:1000',
        ]);

        try {
            $updated = $keuangan->approveSppByKades($spp, $validated['decision'], $validated['catatan_kades'] ?? null, auth()->user());
            $msg = match ($validated['decision']) {
                'disetujui' => "SPP {$updated->kode_spp} disetujui dan siap diproses pencairan oleh bendahara/PPKD.",
                'revisi'    => "SPP {$updated->kode_spp} dikembalikan untuk revisi.",
                default     => "SPP {$updated->kode_spp} ditolak.",
            };
            return redirect()->route('kades.keuangan.index')->with('success', $msg);
        } catch (InvalidArgumentException $e) {
            return redirect()->route('kades.keuangan.index')->with('error', $e->getMessage());
        }
    }

    public function pembangunan()
    {
        $portal = PortalSetting::getSettings();
        $isPonggok = stripos((string) ($portal->nama_desa ?? ''), 'ponggok') !== false;
        $baseLat = $isPonggok ? -7.614200 : -8.1813375;
        $baseLng = $isPonggok ? 110.635600 : 117.7172656;

        $proyeks = [
            [
                'nama' => 'Pengaspalan Jalan Usaha Tani Dusun Utara',
                'lokasi' => 'Dusun Utara, RT 02 / RW 01',
                'progres' => 82,
                'anggaran' => 'Rp 165.000.000',
                'sumber' => 'Dana Desa 2026',
                'status' => 'Berjalan',
                'koordinat' => number_format($baseLat + 0.0032, 5) . ', ' . number_format($baseLng - 0.0021, 5),
                'target' => '30 Des 2026',
            ],
            [
                'nama' => 'Normalisasi Saluran Irigasi Sekunder',
                'lokasi' => 'Blok Persawahan Timur',
                'progres' => 100,
                'anggaran' => 'Rp 92.400.000',
                'sumber' => 'Dana Desa 2026',
                'status' => 'Selesai',
                'koordinat' => number_format($baseLat - 0.0018, 5) . ', ' . number_format($baseLng + 0.0044, 5),
                'target' => '15 Nov 2026',
            ],
            [
                'nama' => 'Rehabilitasi Posyandu & Ruang Tunggu Lansia',
                'lokasi' => 'Dusun Tengah, RT 01 / RW 02',
                'progres' => 45,
                'anggaran' => 'Rp 74.000.000',
                'sumber' => 'ADD 2026',
                'status' => 'Berjalan',
                'koordinat' => number_format($baseLat + 0.0009, 5) . ', ' . number_format($baseLng + 0.0012, 5),
                'target' => '20 Jan 2027',
            ],
        ];

        $musrenbang = [
            ['dusun' => 'Dusun Krajan', 'usulan' => 'Pemasangan PJU Tenaga Surya di 12 titik gang', 'prioritas' => 'Tinggi', 'status' => 'Masuk RKPDes'],
            ['dusun' => 'Dusun Barat', 'usulan' => 'Pembangunan gorong-gorong jalan akses sekolah', 'prioritas' => 'Tinggi', 'status' => 'Verifikasi TPK'],
            ['dusun' => 'Dusun Timur', 'usulan' => 'Pelatihan pemasaran digital & kemasan produk UMKM', 'prioritas' => 'Sedang', 'status' => 'Diusulkan'],
            ['dusun' => 'Dusun Selatan', 'usulan' => 'Perluasan jaringan pipa air bersih 35 rumah', 'prioritas' => 'Tinggi', 'status' => 'Masuk RKPDes'],
        ];

        return view('kades.pembangunan.index', compact('portal', 'proyeks', 'musrenbang'));
    }

    public function bansos()
    {
        $portal = PortalSetting::getSettings();
        $indeks = PortalSetting::getIndeksDesaStats();

        $totalPenduduk = Schema::hasTable('penduduks') ? Penduduk::count() : 0;
        $totalLaki = Schema::hasTable('penduduks')
            ? Penduduk::whereIn('jenis_kelamin', ['L', 'Laki-laki', 'LAKI-LAKI'])->count()
            : 0;
        $totalPerempuan = max(0, $totalPenduduk - $totalLaki);

        $isPonggok = stripos((string) ($portal->nama_desa ?? ''), 'ponggok') !== false;
        $lat = $isPonggok ? -7.614200 : -8.1813375;
        $lng = $isPonggok ? 110.635600 : 117.7172656;

        $dtksKelompok = [
            ['kategori' => 'KPM BLT Dana Desa', 'jumlah' => $indeks['bansos']['blt_dd'] ?? 42, 'satuan' => 'Keluarga', 'status' => 'Terverifikasi'],
            ['kategori' => 'Penerima PKH / BPNT', 'jumlah' => $indeks['bansos']['pkh_bpnt'] ?? 86, 'satuan' => 'Keluarga', 'status' => 'Terverifikasi'],
            ['kategori' => 'Balita Pantauan Stunting', 'jumlah' => $indeks['stunting']['kasus'] ?? 4, 'satuan' => 'Balita', 'status' => 'Pendampingan Aktif'],
            ['kategori' => 'Total Balita Posyandu', 'jumlah' => $indeks['stunting']['balita'] ?? 142, 'satuan' => 'Balita', 'status' => 'Rutin Ditimbang'],
        ];

        return view('kades.bansos.index', compact(
            'portal',
            'indeks',
            'totalPenduduk',
            'totalLaki',
            'totalPerempuan',
            'dtksKelompok',
            'lat',
            'lng'
        ));
    }

    public function komunikasi()
    {
        $portal = PortalSetting::getSettings();

        $chats = Schema::hasTable('chat_sessions')
            ? ChatSession::with(['messages' => fn ($q) => $q->reorder('id_chat_message', 'desc')->limit(1)])
                ->latest('updated_at')
                ->limit(10)
                ->get()
            : collect();

        $madings = Schema::hasTable('mading_desas')
            ? MadingDesa::orderByDesc('tanggal_terbit')
                ->orderByDesc('id_mading')
                ->limit(10)
                ->get()
            : collect();

        return view('kades.komunikasi.index', compact('portal', 'chats', 'madings'));
    }

    public function perangkat()
    {
        $portal = PortalSetting::getSettings();

        $perangkats = Schema::hasTable('perangkat_desas')
            ? PerangkatDesa::orderBy('urutan')->orderBy('id_perangkat')->get()
            : collect();

        return view('kades.perangkat.index', compact('portal', 'perangkats'));
    }
}
