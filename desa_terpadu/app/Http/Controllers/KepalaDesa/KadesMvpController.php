<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\ChatSession;
use App\Models\MadingDesa;
use App\Models\Pariwisata;
use App\Models\Penduduk;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\Umkm;
use Illuminate\Support\Facades\Schema;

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

        $pencairanQueue = [
            [
                'kode' => 'SPP-2026-014',
                'kegiatan' => 'Pembangunan Saluran Irigasi Dusun Krajan',
                'pengaju' => 'Kaur Keuangan / TPK',
                'nominal' => 'Rp 48.500.000',
                'sumber' => 'Dana Desa (DD)',
                'status' => 'Menunggu Persetujuan',
            ],
            [
                'kode' => 'SPP-2026-015',
                'kegiatan' => 'Honorarium Kader Posyandu & PMT Balita',
                'pengaju' => 'Kasi Kesejahteraan',
                'nominal' => 'Rp 12.750.000',
                'sumber' => 'Alokasi Dana Desa (ADD)',
                'status' => 'Menunggu Persetujuan',
            ],
            [
                'kode' => 'SPP-2026-013',
                'kegiatan' => 'Pemeliharaan Lampu Jalan Umum RT 01–04',
                'pengaju' => 'Kaur Umum & Perencanaan',
                'nominal' => 'Rp 9.200.000',
                'sumber' => 'PADes / BUMDes',
                'status' => 'Disetujui',
            ],
        ];

        $asetDesa = [
            ['nama' => 'Tanah Kas Desa (Sawah Produktif)', 'luas' => '4,2 Ha', 'status' => 'Disewa Aktif', 'nilai' => 'Rp 185 jt/thn'],
            ['nama' => 'Gedung Balai & Kantor Desa', 'luas' => '420 m²', 'status' => 'Baik', 'nilai' => 'Aset Tetap'],
            ['nama' => 'Unit Usaha Wisata Tirta (BUMDes)', 'luas' => '1,8 Ha', 'status' => 'Beroperasi', 'nilai' => 'Profit Positif'],
            ['nama' => 'Kendaraan Operasional & Ambulans', 'luas' => '2 Unit', 'status' => 'Siaga', 'nilai' => 'Baik'],
        ];

        return view('kades.keuangan.index', compact(
            'portal',
            'indeks',
            'umkms',
            'pariwisatas',
            'pencairanQueue',
            'asetDesa'
        ));
    }

    public function pembangunan()
    {
        $portal = PortalSetting::getSettings();
        $isPonggok = stripos((string) ($portal->nama_desa ?? ''), 'ponggok') !== false;
        $baseLat = $isPonggok ? -7.614200 : -8.352500;
        $baseLng = $isPonggok ? 110.635600 : 117.916500;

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
        $lat = $isPonggok ? -7.614200 : -8.352500;
        $lng = $isPonggok ? 110.635600 : 117.916500;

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
