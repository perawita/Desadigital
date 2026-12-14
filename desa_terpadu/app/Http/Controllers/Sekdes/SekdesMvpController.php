<?php

namespace App\Http\Controllers\Sekdes;

use App\Http\Controllers\Controller;
use App\Models\ApbdesAnggaran;
use App\Models\KeuanganApproval;
use App\Models\KeuanganAuditLog;
use App\Models\KeuanganLpj;
use App\Models\KeuanganSpp;
use App\Models\KeuanganTransaction;
use App\Models\MadingDesa;
use App\Models\Pariwisata;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\Umkm;
use App\Services\KeuanganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class SekdesMvpController extends Controller
{
    public function eOffice()
    {
        $portal = PortalSetting::getSettings();
        $tahun = date('Y');
        $kodeDesa = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', (string) ($portal->nama_desa ?? 'DS')), 0, 3));

        $suratKeluar = PengajuanSurat::with(['penduduk', 'user.penduduk', 'jenisSurat'])
            ->latest('id_pengajuan_surat')
            ->limit(10)
            ->get();

        $nextUrut = str_pad((string) (PengajuanSurat::count() + 1), 3, '0', STR_PAD_LEFT);
        $previewNomor = "470/{$nextUrut}/{$kodeDesa}/{$tahun}";

        $suratMasuk = [
            [
                'nomor' => '005/112/Kec/2026',
                'asal' => 'Kantor Kecamatan',
                'perihal' => 'Undangan Rapat Koordinasi Evaluasi Dana Desa Triwulan IV',
                'tanggal' => '12 Des 2026',
                'disposisi' => 'Kaur Keuangan & Kasi Pemerintahan',
                'status' => 'Didisposisikan',
            ],
            [
                'nomor' => '440/089/Dinkes/2026',
                'asal' => 'Dinas Kesehatan Kabupaten',
                'perihal' => 'Permintaan Pemutakhiran Data Balita Stunting Semester II',
                'tanggal' => '10 Des 2026',
                'disposisi' => 'Kasi Kesejahteraan',
                'status' => 'Diproses',
            ],
            [
                'nomor' => '141/045/PMD/2026',
                'asal' => 'Dinas PMD Kabupaten',
                'perihal' => 'Batas Waktu Pengumpulan Draf LPPD & LKPPD Akhir Tahun',
                'tanggal' => '08 Des 2026',
                'disposisi' => 'Sekretaris Desa',
                'status' => 'Menunggu Tindak Lanjut',
            ],
        ];

        $klasifikasi = [
            ['kode' => '470', 'label' => 'Kependudukan & Catatan Sipil'],
            ['kode' => '140', 'label' => 'Pemerintahan Desa'],
            ['kode' => '900', 'label' => 'Keuangan & Anggaran'],
            ['kode' => '005', 'label' => 'Undangan & Rapat Dinas'],
        ];

        return view('sekdes.eoffice.index', compact(
            'portal',
            'suratKeluar',
            'suratMasuk',
            'previewNomor',
            'klasifikasi'
        ));
    }

    public function perencanaan()
    {
        $portal = PortalSetting::getSettings();
        $indeks = PortalSetting::getIndeksDesaStats();

        $dokumenRencana = [
            ['jenis' => 'RPJMDes', 'periode' => '2021–2029', 'judul' => 'Rencana Pembangunan Jangka Menengah Desa', 'status' => 'Ditetapkan', 'catatan' => 'Selaras visi misi Kepala Desa'],
            ['jenis' => 'RKPDes', 'periode' => 'Tahun 2027', 'judul' => 'Rencana Kerja Pemerintah Desa', 'status' => 'Penyusunan Draf', 'catatan' => 'Penggabungan usulan 4 dusun'],
            ['jenis' => 'APBDes', 'periode' => 'Tahun ' . ($indeks['apbdes']['tahun'] ?? date('Y')), 'judul' => 'Anggaran Pendapatan & Belanja Desa', 'status' => 'Berjalan', 'catatan' => 'Realisasi ' . ($indeks['apbdes']['realisasi'] ?? 86) . '%'],
        ];

        $produkHukum = [
            ['nomor' => 'Perdes No. 04/2026', 'kategori' => 'Perdes', 'tentang' => 'Perubahan APBDes Tahun Anggaran 2026', 'tanggal' => '20 Okt 2026', 'status' => 'Berlaku'],
            ['nomor' => 'Perkades No. 09/2026', 'kategori' => 'Perkades', 'tentang' => 'Penetapan Keluarga Penerima Manfaat BLT Dana Desa', 'tanggal' => '05 Sep 2026', 'status' => 'Berlaku'],
            ['nomor' => 'SK Kades No. 18/2026', 'kategori' => 'SK Kades', 'tentang' => 'Pembentukan Tim Pelaksana Kegiatan (TPK) Infrastruktur', 'tanggal' => '12 Agu 2026', 'status' => 'Berlaku'],
            ['nomor' => 'Draf Perdes No. 05/2026', 'kategori' => 'Perdes', 'tentang' => 'Pengelolaan & Tarif Sewa Tanah Kas Desa', 'tanggal' => 'Draf', 'status' => 'Pembahasan BPD'],
        ];

        return view('sekdes.perencanaan.index', compact('portal', 'indeks', 'dokumenRencana', 'produkHukum'));
    }

    public function ppkd()
    {
        $portal = PortalSetting::getSettings();
        $indeks = PortalSetting::getIndeksDesaStats();

        $anggarans = ApbdesAnggaran::orderBy('kode_rekening')->get();
        $spps = KeuanganSpp::with(['anggaran', 'verifierSekdes', 'approverKades', 'lpj', 'transactions', 'attachments'])
            ->latest('id')
            ->get();
        $lpjs = KeuanganLpj::with(['spp.anggaran', 'verifier', 'attachments'])
            ->latest('id')
            ->get();
        $transactions = KeuanganTransaction::with(['anggaran', 'spp', 'recorder'])
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->limit(15)
            ->get();
        $approvals = KeuanganApproval::latest('acted_at')->limit(15)->get();
        $auditLogs = KeuanganAuditLog::latest('id')->limit(15)->get();

        $summary = [
            'total_pagu'      => (float) $anggarans->sum('pagu_anggaran'),
            'total_realisasi' => (float) $anggarans->sum('realisasi_anggaran'),
            'spp_sekdes'      => $spps->where('status', KeuanganSpp::STATUS_MENUNGGU_SEKDES)->count(),
            'spp_kades'       => $spps->where('status', KeuanganSpp::STATUS_MENUNGGU_KADES)->count(),
            'spp_siap_cair'   => $spps->where('status', KeuanganSpp::STATUS_DISETUJUI)->count(),
            'lpj_menunggu'    => $lpjs->where('status', KeuanganLpj::STATUS_MENUNGGU_CEK)->count(),
        ];

        $sppsForLpj = $spps->where('status', KeuanganSpp::STATUS_DICAIRKAN)->filter(fn ($s) => !$s->lpj);

        return view('sekdes.ppkd.index', compact(
            'portal',
            'indeks',
            'anggarans',
            'spps',
            'lpjs',
            'transactions',
            'approvals',
            'auditLogs',
            'summary',
            'sppsForLpj'
        ));
    }

    public function storeSpp(Request $request, KeuanganService $keuangan)
    {
        $validated = $request->validate([
            'apbdes_anggaran_id' => 'required|exists:apbdes_anggarans,id',
            'judul_kegiatan'     => 'required|string|max:255',
            'pengaju_label'      => 'nullable|string|max:150',
            'nominal'            => 'required|numeric|min:1000',
            'uraian_dokumen'     => 'nullable|string|max:500',
            'keterangan'         => 'nullable|string|max:1000',
            'lampiran'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        try {
            $spp = $keuangan->createSpp($validated, auth()->user(), $request->file('lampiran'));
            return redirect()->route('sekdes.ppkd.index')
                ->with('success', "SPP {$spp->kode_spp} berhasil dibuat dan menunggu verifikasi Sekdes.");
        } catch (InvalidArgumentException $e) {
            return redirect()->route('sekdes.ppkd.index')->with('error', $e->getMessage());
        }
    }

    public function verifySpp(Request $request, int $id, KeuanganService $keuangan)
    {
        $spp = KeuanganSpp::findOrFail($id);
        $validated = $request->validate([
            'decision'       => 'required|in:terverifikasi,revisi',
            'catatan_sekdes' => 'nullable|string|max:1000',
        ]);

        try {
            $updated = $keuangan->verifySppBySekdes($spp, $validated['decision'], $validated['catatan_sekdes'] ?? null, auth()->user());
            $msg = $validated['decision'] === 'terverifikasi'
                ? "SPP {$updated->kode_spp} terverifikasi dan diteruskan ke Kepala Desa."
                : "SPP {$updated->kode_spp} dikembalikan untuk revisi.";
            return redirect()->route('sekdes.ppkd.index')->with('success', $msg);
        } catch (InvalidArgumentException $e) {
            return redirect()->route('sekdes.ppkd.index')->with('error', $e->getMessage());
        }
    }

    public function disburseSpp(Request $request, int $id, KeuanganService $keuangan)
    {
        $spp = KeuanganSpp::findOrFail($id);
        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'metode'            => 'required|in:transfer,tunai',
            'referensi_bukti'   => 'nullable|string|max:120',
            'keterangan'        => 'nullable|string|max:1000',
            'bukti_file'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        try {
            $trx = $keuangan->disburseSpp(
                $spp,
                $validated['tanggal_transaksi'],
                $validated['metode'],
                $validated['referensi_bukti'] ?? null,
                $validated['keterangan'] ?? null,
                auth()->user(),
                $request->file('bukti_file')
            );
            return redirect()->route('sekdes.ppkd.index')
                ->with('success', "Pencairan {$spp->kode_spp} dicatat ({$trx->nomor_transaksi}) dan realisasi APBDes diperbarui.");
        } catch (InvalidArgumentException $e) {
            return redirect()->route('sekdes.ppkd.index')->with('error', $e->getMessage());
        }
    }

    public function storeLpj(Request $request, KeuanganService $keuangan)
    {
        $validated = $request->validate([
            'keuangan_spp_id'   => 'required|exists:keuangan_spps,id',
            'nominal_realisasi' => 'required|numeric|min:0',
            'ringkasan'         => 'nullable|string|max:1500',
            'bukti_file'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        $spp = KeuanganSpp::findOrFail($validated['keuangan_spp_id']);
        try {
            $lpj = $keuangan->submitLpj($spp, $validated, auth()->user(), $request->file('bukti_file'));
            return redirect()->route('sekdes.ppkd.index')
                ->with('success', "LPJ {$lpj->kode_lpj} berhasil diajukan untuk pemeriksaan bukti.");
        } catch (InvalidArgumentException $e) {
            return redirect()->route('sekdes.ppkd.index')->with('error', $e->getMessage());
        }
    }

    public function verifyLpj(Request $request, int $id, KeuanganService $keuangan)
    {
        $lpj = KeuanganLpj::findOrFail($id);
        $validated = $request->validate([
            'decision'       => 'required|in:sesuai,revisi',
            'catatan_sekdes' => 'nullable|string|max:1000',
        ]);

        try {
            $updated = $keuangan->verifyLpjBySekdes($lpj, $validated['decision'], $validated['catatan_sekdes'] ?? null, auth()->user());
            $msg = $validated['decision'] === 'sesuai'
                ? "LPJ {$updated->kode_lpj} dinyatakan sesuai dan diarsipkan."
                : "LPJ {$updated->kode_lpj} dikembalikan untuk perbaikan.";
            return redirect()->route('sekdes.ppkd.index')->with('success', $msg);
        } catch (InvalidArgumentException $e) {
            return redirect()->route('sekdes.ppkd.index')->with('error', $e->getMessage());
        }
    }

    public function kepegawaian()
    {
        $portal = PortalSetting::getSettings();

        $perangkats = Schema::hasTable('perangkat_desas')
            ? PerangkatDesa::orderBy('urutan')->orderBy('id_perangkat')->get()
            : collect();

        $rapats = [
            ['tanggal' => '18 Des 2026', 'waktu' => '09:00 WITA', 'agenda' => 'Evaluasi Akhir Tahun & Penyusunan Draf LPPD 2026', 'peserta' => 'Kades, Sekdes, Kaur, Kasi & Kadus', 'status' => 'Terjadwal'],
            ['tanggal' => '05 Des 2026', 'waktu' => '13:30 WITA', 'agenda' => 'Musyawarah Perencanaan Draf RKPDes 2027', 'peserta' => 'Perangkat Desa & BPD', 'status' => 'Notulensi Tersimpan'],
            ['tanggal' => '22 Nov 2026', 'waktu' => '10:00 WITA', 'agenda' => 'Koordinasi Pemutakhiran Data DTKS & Stunting', 'peserta' => 'Kasi Kesra, Kader Posyandu & Kadus', 'status' => 'Notulensi Tersimpan'],
        ];

        return view('sekdes.kepegawaian.index', compact('portal', 'perangkats', 'rapats'));
    }

    public function laporanBerkala()
    {
        $portal = PortalSetting::getSettings();
        $indeks = PortalSetting::getIndeksDesaStats();

        $rekap = [
            'warga'     => Schema::hasTable('penduduks') ? Penduduk::count() : 0,
            'surat_all' => PengajuanSurat::count(),
            'surat_ok'  => PengajuanSurat::where('status', 'Disetujui')->count(),
            'umkm'      => Schema::hasTable('umkms') ? Umkm::count() : 0,
            'wisata'    => Schema::hasTable('pariwisatas') ? Pariwisata::count() : 0,
            'mading'    => Schema::hasTable('mading_desas') ? MadingDesa::published()->count() : 0,
            'staf'      => Schema::hasTable('perangkat_desas') ? PerangkatDesa::where('aktif', true)->count() : 0,
        ];

        $dokumenLaporan = [
            ['kode' => 'LPPD', 'nama' => 'Laporan Penyelenggaraan Pemerintahan Desa', 'periode' => 'Akhir Tahun ' . date('Y'), 'tujuan' => 'Bupati / Wali Kota melalui Camat', 'progress' => 78],
            ['kode' => 'LKPPD', 'nama' => 'Laporan Keterangan Penyelenggaraan Pemerintahan Desa', 'periode' => 'Akhir Tahun ' . date('Y'), 'tujuan' => 'Badan Permusyawaratan Desa (BPD)', 'progress' => 72],
            ['kode' => 'IPPD', 'nama' => 'Informasi Penyelenggaraan Pemerintahan Desa', 'periode' => 'Publik ' . date('Y'), 'tujuan' => 'Masyarakat Desa (Portal & Mading)', 'progress' => 90],
        ];

        return view('sekdes.laporan_berkala.index', compact('portal', 'indeks', 'rekap', 'dokumenLaporan'));
    }
}
