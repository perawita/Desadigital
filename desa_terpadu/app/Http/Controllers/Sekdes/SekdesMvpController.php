<?php

namespace App\Http\Controllers\Sekdes;

use App\Http\Controllers\Controller;
use App\Models\MadingDesa;
use App\Models\Pariwisata;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\Umkm;
use Illuminate\Support\Facades\Schema;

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

        $verifikasiSpp = [
            ['kode' => 'SPP-2026-014', 'kegiatan' => 'Pembangunan Saluran Irigasi Dusun Krajan', 'pengaju' => 'TPK / Kasi Kesra', 'nominal' => 'Rp 48.500.000', 'dokumen' => 'RAB, Kwitansi, Foto 0%', 'status' => 'Perlu Verifikasi Sekdes'],
            ['kode' => 'SPP-2026-015', 'kegiatan' => 'Honorarium Kader Posyandu & PMT Balita', 'pengaju' => 'Kasi Kesejahteraan', 'nominal' => 'Rp 12.750.000', 'dokumen' => 'Daftar Hadir, SK Kader', 'status' => 'Diteruskan ke Kades'],
            ['kode' => 'SPP-2026-013', 'kegiatan' => 'Pemeliharaan Lampu Jalan Umum RT 01–04', 'pengaju' => 'Kaur Umum', 'nominal' => 'Rp 9.200.000', 'dokumen' => 'Nota Toko, Berita Acara', 'status' => 'Terverifikasi'],
        ];

        $verifikasiLpj = [
            ['kode' => 'LPJ-2026-011', 'kegiatan' => 'Normalisasi Saluran Irigasi Sekunder', 'realisasi' => 'Rp 91.850.000', 'pagu' => 'Rp 92.400.000', 'status' => 'Menunggu Cek Bukti'],
            ['kode' => 'LPJ-2026-010', 'kegiatan' => 'Operasional Posyandu Balita & Lansia Triwulan III', 'realisasi' => 'Rp 14.200.000', 'pagu' => 'Rp 14.500.000', 'status' => 'Sesuai & Arsip'],
        ];

        return view('sekdes.ppkd.index', compact('portal', 'indeks', 'verifikasiSpp', 'verifikasiLpj'));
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
