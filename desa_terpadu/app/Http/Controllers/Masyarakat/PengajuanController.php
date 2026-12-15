<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\KopSurat;
use App\Models\LaporanDataKurang;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\TandaTangan;
use App\Models\TemplateSurat;
use App\Services\KelengkapanDataWargaService;
use App\Services\ValidasiSuratService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $penduduk = Auth::user()->penduduk;
        $residentPreviewData = $penduduk ? [
            'nama' => $penduduk->nama ?: 'Belum tercatat',
            'nik' => $penduduk->no_nik ?: 'Belum tercatat',
            'no_kk' => $penduduk->no_kk ?: 'Belum tercatat',
            'tempat_lahir' => $penduduk->tempat_lahir ?: 'Belum tercatat',
            'tanggal_lahir' => $penduduk->tgl_lahir?->translatedFormat('d F Y') ?: 'Belum tercatat',
            'jenis_kelamin' => $penduduk->jenis_kelamin ?: 'Belum tercatat',
            'status_perkawinan' => $penduduk->status_perkawinan ?: 'Belum tercatat',
            'kewarganegaraan' => $penduduk->kewarganegaraan ?: 'WNI',
            'agama' => $penduduk->agama ?: 'Belum tercatat',
            'pekerjaan' => $penduduk->pekerjaan ?: 'Belum tercatat',
            'alamat' => $penduduk->alamat_lengkap !== '-' ? $penduduk->alamat_lengkap : 'Belum tercatat',
            'keperluan' => 'Diisi pada formulir pengajuan',
        ] : [];
        $pengajuans = PengajuanSurat::with(['jenisSurat', 'surat'])
            ->where('id_user', $userId)
            ->latest('id_pengajuan_surat')
            ->paginate(10);
        $recentApplications = PengajuanSurat::with(['jenisSurat', 'surat'])
            ->where('id_user', $userId)
            ->latest('id_pengajuan_surat')
            ->take(3)
            ->get();
        $jenisSurats = JenisSurat::with([
            'templateSurat' => fn ($query) => $query->where('status', 'Aktif'),
        ])->orderBy('nama_surat')->get();
        $kop = KopSurat::getSettings();
        $ttd = TandaTangan::getSettings();

        return view('masyarakat.pengajuan.index', compact(
            'pengajuans',
            'recentApplications',
            'jenisSurats',
            'penduduk',
            'residentPreviewData',
            'kop',
            'ttd'
        ));
    }

    public function create(Request $request, KelengkapanDataWargaService $kelengkapanService)
    {
        if (!Auth::user()->id_penduduk) {
            return redirect()->route('dashboard')
                ->with('error', 'Silakan hubungi Admin Desa untuk menautkan akun Anda dengan data NIK sebelum mengajukan surat.');
        }

        $jenisSurats = JenisSurat::all();
        $selectedJenisSuratId = null;
        if ($request->query('jenis_surat_id') !== null) {
            $queryJenisSuratId = $request->query('jenis_surat_id');
            $selectedJenisSuratId = is_scalar($queryJenisSuratId)
                ? filter_var((string) $queryJenisSuratId, FILTER_VALIDATE_INT)
                : false;
            if (
                $selectedJenisSuratId === false
                || !$jenisSurats->contains(fn (JenisSurat $jenisSurat) => (int) $jenisSurat->id_jenis_surat === $selectedJenisSuratId)
            ) {
                return redirect()->route('pengajuan.index')
                    ->with('error', 'Jenis surat yang dipilih tidak tersedia. Silakan pilih jenis surat kembali.');
            }
        }
        $kop = KopSurat::getSettings();
        $ttd = TandaTangan::getSettings();
        $kelengkapan = $kelengkapanService->check(Auth::user()->penduduk);
        $documentPaths = LaporanDataKurang::where('id_user', Auth::id())
            ->whereNotNull('dokumen_pendukung')
            ->latest('id_laporan_data')
            ->take(20)
            ->get()
            ->flatMap(fn (LaporanDataKurang $laporan) => $laporan->dokumen_pendukung ?? [])
            ->merge(
                PengajuanSurat::where('id_user', Auth::id())
                    ->whereNotNull('file_persyaratan')
                    ->latest('id_pengajuan_surat')
                    ->take(20)
                    ->pluck('file_persyaratan')
            );
        $previousDocuments = $documentPaths
            ->filter(fn ($path) => is_string($path) && $path !== '' && Storage::disk('public')->exists($path))
            ->unique()
            ->map(function (string $path) {
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

                return [
                    'name'      => basename($path),
                    'url'       => Storage::disk('public')->url($path),
                    'extension' => $extension,
                    'is_image'  => in_array($extension, ['jpg', 'jpeg', 'png'], true),
                ];
            })
            ->values();

        return view('masyarakat.pengajuan.create', compact('jenisSurats', 'selectedJenisSuratId', 'kop', 'ttd', 'kelengkapan', 'previousDocuments'));
    }

    public function getTemplate($jenisSuratId)
    {
        $template = TemplateSurat::with('jenisSurat')
            ->where('id_jenis_surat', $jenisSuratId)
            ->where('status', 'Aktif')
            ->first();

        if (!$template) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'       => true,
            'kode_surat'  => $template->jenisSurat?->kode_surat,
            'judul_surat' => $template->judul_surat,
            'isi_surat'   => $template->isi_surat,
            'isi_pembuka' => $template->isi_pembuka,
            'isi_penutup' => $template->isi_penutup,
            'persyaratan' => implode("\n", $this->manualPersyaratan($template->persyaratan)),
        ]);
    }

    public function checkEligibility($jenisSuratId)
    {
        if (!Auth::user()->id_penduduk) {
            return response()->json([
                'valid'    => false,
                'errors'   => ['Akun Anda belum ditautkan dengan data NIK. Hubungi admin desa.'],
                'warnings' => [],
                'info'     => [],
                'status'   => 'Tidak Memenuhi Syarat',
            ]);
        }

        $jenisSurat = JenisSurat::find($jenisSuratId);
        if (!$jenisSurat) {
            return response()->json([
                'valid'    => true,
                'errors'   => [],
                'warnings' => [],
                'info'     => [],
                'status'   => 'OK',
            ]);
        }

        $penduduk = Auth::user()->penduduk;
        $service  = new ValidasiSuratService();
        $result   = $service->validate($penduduk, $jenisSurat->kode_surat);
        $result['status']     = $service->getStatusLabel($result);
        $result['kode_surat'] = $jenisSurat->kode_surat;

        return response()->json($result);
    }

    public function store(Request $request, KelengkapanDataWargaService $kelengkapanService)
    {
        if (!Auth::user()->id_penduduk) {
            return redirect()->route('dashboard')
                ->with('error', 'Akun belum ditautkan dengan NIK.');
        }

        $penduduk = Auth::user()->penduduk;
        $kelengkapan = $kelengkapanService->check($penduduk, $request->input('no_kk'));
        $isComplete = $kelengkapan['is_complete'];

        $request->validate([
            'id_jenis_surat'      => 'required|exists:jenis_surats,id_jenis_surat',
            'keperluan'           => 'required|string|min:5',
            'nik'                 => 'required|digits:16',
            'no_kk'               => 'required|digits:16',
            'catatan_pelengkapan' => 'nullable|string|max:2000',
            'file_persyaratan'    => 'nullable|array|max:5',
            'file_persyaratan.*'  => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'keperluan.min'             => 'Keperluan minimal harus 5 karakter.',
            'nik.required'              => 'NIK wajib diisi.',
            'nik.digits'                => 'NIK harus terdiri dari tepat 16 digit angka.',
            'no_kk.required'            => 'Nomor KK (16 digit) wajib diisi.',
            'no_kk.digits'              => 'Nomor KK harus terdiri dari tepat 16 digit angka.',
            'file_persyaratan.*.mimes'  => 'Format berkas harus PDF, JPG, atau PNG.',
            'file_persyaratan.*.max'    => 'Ukuran setiap berkas maksimal 5 MB.',
        ]);

        $jenisSurat = JenisSurat::findOrFail($request->id_jenis_surat);
        $template = TemplateSurat::where('id_jenis_surat', $jenisSurat->id_jenis_surat)
            ->where('status', 'Aktif')
            ->first();
        $manualPersyaratan = $this->manualPersyaratan($template?->persyaratan);

        if ($manualPersyaratan !== []) {
            $request->validate([
                'file_persyaratan' => 'required|array|min:1|max:5',
            ], [
                'file_persyaratan.required' => 'Unggah berkas persyaratan selain KTP/KK untuk surat ini.',
                'file_persyaratan.min'      => 'Unggah minimal satu berkas persyaratan selain KTP/KK.',
            ]);
        }

        $service    = new ValidasiSuratService();
        $validasi   = $service->validate($penduduk, $jenisSurat->kode_surat);

        if (!$validasi['valid']) {
            return redirect()->back()
                ->withInput()
                ->with('validasi_errors', $validasi['errors'])
                ->with('error', 'Pengajuan ditolak: ' . implode(' ', $validasi['errors']));
        }

        $dataPemohon = $this->buildDataPemohon($request, $penduduk, $jenisSurat);

        $filePath = $request->hasFile('file_persyaratan')
            ? $this->storePersyaratanFiles($request->file('file_persyaratan'))
            : null;

        $pengajuan = PengajuanSurat::create([
            'id_user'           => Auth::id(),
            'id_penduduk'       => $penduduk?->id_penduduk,
            'id_jenis_surat'    => $request->id_jenis_surat,
            'keperluan'         => $request->keperluan,
            'data_pemohon'      => $dataPemohon,
            'file_persyaratan'  => $filePath,
            'status'            => 'Menunggu',
            'tanggal_pengajuan' => now(),
        ]);

        if (!$isComplete) {
            LaporanDataKurang::create([
                'id_user'            => Auth::id(),
                'id_penduduk'        => $penduduk?->id_penduduk,
                'id_pengajuan_surat' => $pengajuan->id_pengajuan_surat,
                'no_kk'              => $request->input('no_kk'),
                'field_kurang'       => array_column($kelengkapan['missing_fields'], 'label'),
                'data_usulan'        => [
                    'no_kk'     => $request->input('no_kk'),
                    'alamat'    => $request->input('alamat'),
                    'pekerjaan' => $request->input('pekerjaan'),
                ],
                'catatan_warga'      => $request->input('catatan_pelengkapan')
                    ?: 'Laporan otomatis saat pengajuan surat: ' . implode(', ', array_column($kelengkapan['missing_fields'], 'label')),
                'dokumen_pendukung'  => $filePath ? [$filePath] : [],
                'status'             => 'menunggu',
            ]);
        }

        return redirect()->route('pengajuan.index')
            ->with('success', $isComplete
                ? 'Pengajuan surat berhasil dikirim (persyaratan otomatis terverifikasi dari data kependudukan).'
                : 'Pengajuan surat berhasil dikirim beserta upload manual dan laporan pelengkapan data kurang.');
    }

    public function show($id)
    {
        $pengajuan = PengajuanSurat::with(['jenisSurat.templateSurat', 'surat', 'penduduk', 'user.penduduk'])
            ->where('id_user', Auth::id())
            ->findOrFail($id);

        return view('masyarakat.pengajuan.show', compact('pengajuan'));
    }

    public function edit($id)
    {
        $pengajuan = PengajuanSurat::where('id_user', Auth::id())
            ->where('status', 'Perbaikan')
            ->findOrFail($id);

        $jenisSurats = JenisSurat::all();
        $kop = KopSurat::getSettings();
        $ttd = TandaTangan::getSettings();

        return view('masyarakat.pengajuan.edit', compact('pengajuan', 'jenisSurats', 'kop', 'ttd'));
    }

    public function update(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::where('id_user', Auth::id())
            ->where('status', 'Perbaikan')
            ->findOrFail($id);

        $request->validate([
            'id_jenis_surat'     => 'required|exists:jenis_surats,id_jenis_surat',
            'keperluan'          => 'required|string|min:5',
            'file_persyaratan'   => 'nullable|array|max:5',
            'file_persyaratan.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'keperluan.min'            => 'Keperluan minimal harus 5 karakter.',
            'file_persyaratan.*.mimes' => 'Format berkas harus PDF, JPG, atau PNG.',
            'file_persyaratan.*.max'   => 'Ukuran setiap berkas maksimal 5 MB.',
        ]);

        if (!Auth::user()->id_penduduk) {
            return redirect()->route('dashboard')->with('error', 'Akun belum ditautkan dengan NIK.');
        }

        $jenisSurat = JenisSurat::findOrFail($request->id_jenis_surat);
        $penduduk   = Auth::user()->penduduk;
        $service    = new ValidasiSuratService();
        $validasi   = $service->validate($penduduk, $jenisSurat->kode_surat);

        if (!$validasi['valid']) {
            return redirect()->back()
                ->withInput()
                ->with('validasi_errors', $validasi['errors'])
                ->with('error', 'Pengajuan ditolak: ' . implode(' ', $validasi['errors']));
        }

        $dataPemohonBaru = $this->buildDataPemohon($request, $penduduk, $jenisSurat, $pengajuan->data_pemohon ?? []);

        $filePath = $pengajuan->file_persyaratan;
        if ($request->hasFile('file_persyaratan')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $this->storePersyaratanFiles($request->file('file_persyaratan'));
        }

        $pengajuan->update([
            'id_penduduk'       => $penduduk?->id_penduduk,
            'id_jenis_surat'    => $request->id_jenis_surat,
            'keperluan'         => $request->keperluan,
            'data_pemohon'      => $dataPemohonBaru,
            'file_persyaratan'  => $filePath,
            'status'            => 'Menunggu',
            'keterangan'        => null,
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->route('pengajuan.index')
            ->with('success', 'Perbaikan pengajuan berhasil dikirim kembali untuk diverifikasi admin.');
    }

    private function buildDataPemohon(Request $request, ?Penduduk $penduduk, JenisSurat $jenisSurat, array $fallback = []): array
    {
        $defaultAlamat = $penduduk?->alamat ?: ($penduduk && $penduduk->alamat_lengkap !== '-' ? $penduduk->alamat_lengkap : null);
        $defaultTgl    = $penduduk?->tgl_lahir?->format('Y-m-d');

        $data = [
            'nama'              => $request->input('nama', $fallback['nama'] ?? $penduduk?->nama),
            'nik'               => $request->input('nik', $fallback['nik'] ?? $penduduk?->no_nik),
            'no_kk'             => $request->input('no_kk', $fallback['no_kk'] ?? $penduduk?->no_kk),
            'tempat_lahir'      => $request->input('tempat_lahir', $fallback['tempat_lahir'] ?? $penduduk?->tempat_lahir),
            'tanggal_lahir'     => $request->input('tanggal_lahir', $fallback['tanggal_lahir'] ?? $defaultTgl),
            'jenis_kelamin'     => $request->input('jenis_kelamin', $fallback['jenis_kelamin'] ?? $penduduk?->jenis_kelamin),
            'status_perkawinan' => $request->input('status_perkawinan', $fallback['status_perkawinan'] ?? $penduduk?->status_perkawinan ?? 'Belum Kawin'),
            'kewarganegaraan'   => $request->input('kewarganegaraan', $fallback['kewarganegaraan'] ?? $penduduk?->kewarganegaraan ?? 'WNI'),
            'agama'             => $request->input('agama', $fallback['agama'] ?? $penduduk?->agama),
            'pekerjaan'         => $request->input('pekerjaan', $fallback['pekerjaan'] ?? $penduduk?->pekerjaan),
            'alamat'            => $request->input('alamat', $fallback['alamat'] ?? $defaultAlamat),
        ];

        $isSkm = strtoupper($jenisSurat->kode_surat ?? '') === 'SKM'
            || (int) $jenisSurat->id_jenis_surat === 4;

        if ($isSkm) {
            $data['kematian_hari']     = $request->input('kematian_hari');
            $data['kematian_tanggal']  = $request->input('kematian_tanggal');
            $data['kematian_tempat']   = $request->input('kematian_tempat');
            $data['kematian_penyebab'] = $request->input('kematian_penyebab');
            $data['kematian_jam']      = $request->input('kematian_jam');

            $data['pelapor_nama'] = $penduduk?->nama ?? Auth::user()->name;
            $data['pelapor_nik']  = $penduduk?->no_nik;

            $ttl = '-';
            if ($penduduk) {
                $tglLahir = $penduduk->tgl_lahir
                    ? Carbon::parse($penduduk->tgl_lahir)->translatedFormat('d F Y')
                    : '';
                $ttl = trim(($penduduk->tempat_lahir ? $penduduk->tempat_lahir . ', ' : '') . $tglLahir);
            }

            $data['pelapor_ttl']       = $ttl ?: '-';
            $data['pelapor_pekerjaan'] = $penduduk?->pekerjaan ?? '-';
            $data['pelapor_alamat']    = $defaultAlamat ?? '-';
            $data['pelapor_hubungan']  = $request->input('pelapor_hubungan', 'Keluarga');
        }

        return $data;
    }

    /**
     * KTP/KK data is confirmed in the form, so only other document requirements need uploads.
     *
     * @return array<int, string>
     */
    private function manualPersyaratan(?string $persyaratan): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $persyaratan ?? '') ?: [];
        $requirements = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (!preg_match('/\b(?:ktp|kk|kartu\s+tanda\s+penduduk|kartu\s+keluarga)\b/i', $line)) {
                $requirements[] = $line;
                continue;
            }

            $lineWithoutIdentity = preg_replace(
                '/\b(?:kartu\s+tanda\s+penduduk|kartu\s+keluarga|ktp|kk)\b/i',
                ' ',
                $line
            ) ?? $line;
            $lineWithoutIdentity = preg_replace('/\b(?:dan|atau|serta)\b/i', ' ', $lineWithoutIdentity) ?? $lineWithoutIdentity;
            $lineWithoutIdentity = preg_replace('/\s*[,;\/&+]\s*/', ' ', $lineWithoutIdentity) ?? $lineWithoutIdentity;
            $lineWithoutIdentity = trim(preg_replace('/\s+/', ' ', $lineWithoutIdentity) ?? $lineWithoutIdentity);

            $remaining = preg_replace(
                '/\b(?:fotokopi|fotocopy|foto\s+copy|salinan|copy|scan|lampiran|lampirkan|berkas|dokumen|wajib|harus|sertakan|menyertakan|menyerahkan|kartu|tanda|penduduk|keluarga|identitas|terbaru|asli|masing-masing|masih|berlaku|yang|lembar|lembaran|buah|eksemplar)\b/i',
                '',
                $lineWithoutIdentity
            ) ?? $lineWithoutIdentity;
            $remaining = preg_replace('/[\p{P}\p{S}\d\s]+/u', '', $remaining) ?? $remaining;

            if ($remaining !== '') {
                $requirements[] = $lineWithoutIdentity;
            }
        }

        return $requirements;
    }

    private function storePersyaratanFiles(array $files): string
    {
        if (count($files) === 1) {
            return $files[0]->store('persyaratan', 'public');
        }

        $zipName = 'persyaratan/' . uniqid('syarat_', true) . '.zip';
        $zipPath = storage_path('app/public/' . $zipName);

        if (!file_exists(dirname($zipPath))) {
            mkdir(dirname($zipPath), 0775, true);
        }

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
            foreach ($files as $file) {
                $zip->addFile($file->getRealPath(), $file->getClientOriginalName());
            }
            $zip->close();
            return $zipName;
        }

        return $files[0]->store('persyaratan', 'public');
    }
}
