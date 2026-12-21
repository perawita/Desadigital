<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JenisSuratController;
use App\Http\Controllers\Admin\KopSuratController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PengajuanSuratController;
use App\Http\Controllers\Admin\PortalSettingController;
use App\Http\Controllers\Admin\RbacController;
use App\Http\Controllers\Admin\TandaTanganController;
use App\Http\Controllers\Admin\TemplateSuratController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\MasyarakatLoginController;
use App\Http\Controllers\Auth\MasyarakatPinController;
use App\Http\Controllers\Auth\SsoLoginController;
use App\Http\Controllers\DataWarga\DashboardController as WargaDashboardController;
use App\Http\Controllers\DataWarga\DatasetController as WargaDatasetController;
use App\Http\Controllers\DataWarga\ExportController as WargaExportController;
use App\Http\Controllers\DataWarga\ResidentController as WargaResidentController;
use App\Http\Controllers\DataWarga\UploadController as WargaUploadController;
use App\Http\Controllers\KepalaDesa\DashboardController as KadesDashboardController;
use App\Http\Controllers\KepalaDesa\KadesMvpController;
use App\Http\Controllers\KepalaDesa\LaporanController as KadesLaporanController;
use App\Http\Controllers\KepalaDesa\PendudukController as KadesPendudukController;
use App\Http\Controllers\KepalaDesa\PersetujuanController as KadesPersetujuanController;
use App\Http\Controllers\KepalaDesa\TandaTanganController as KadesTandaTanganController;
use App\Http\Controllers\KepalaDesa\TemplateSuratController as KadesTemplateSuratController;
use App\Http\Controllers\Masyarakat\InfoDesaController;
use App\Http\Controllers\Masyarakat\PariwisataSayaController;
use App\Http\Controllers\Masyarakat\PengajuanController;
use App\Http\Controllers\Masyarakat\ProfilWargaController;
use App\Http\Controllers\Masyarakat\UmkmSayaController;
use App\Http\Controllers\Operator\ChatController as OperatorChatController;
use App\Http\Controllers\Operator\DesaInfoController as OperatorDesaInfoController;
use App\Http\Controllers\Operator\KontakDaruratController as OperatorKontakDaruratController;
use App\Http\Controllers\Operator\MadingDesaController as OperatorMadingDesaController;
use App\Http\Controllers\Operator\PageHeaderController as OperatorPageHeaderController;
use App\Http\Controllers\Operator\PariwisataController as OperatorPariwisataController;
use App\Http\Controllers\Operator\UmkmController as OperatorUmkmController;
use App\Http\Controllers\Portal\PublicChatController;
use App\Http\Controllers\Portal\PublicPortalController;
use App\Http\Controllers\Sekdes\DashboardController as SekdesDashboardController;
use App\Http\Controllers\Sekdes\SekdesMvpController;
use App\Http\Controllers\StorageFileController;
use App\Http\Controllers\VerifikasiSuratController;
use App\Models\MadingDesa;
use App\Models\Pariwisata;
use App\Models\PengajuanSurat;
use App\Models\PerangkatDesa;
use App\Models\PortalSetting;
use App\Models\TemplateSurat;
use App\Models\Umkm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// ── Public Portal & Verifikasi QR ──
Route::get('/', function (\Illuminate\Http\Request $request) {
    if ($request->filled(['token', 'email', 'ts', 'sig'])) {
        return app(SsoLoginController::class)->login($request);
    }

    $portal = PortalSetting::getSettings();
    $layananTemplates = Schema::hasTable('template_surats')
        ? TemplateSurat::with('jenisSurat')
            ->where('status', 'Aktif')
            ->orderBy('id_template_surat')
            ->get()
        : collect();
    $strukturOrganisasi = PerangkatDesa::getStrukturOrganisasi();
    $pariwisataCount = Schema::hasTable('pariwisatas') ? Pariwisata::published()->count() : 0;
    $pariwisataPreview = Schema::hasTable('pariwisatas')
        ? Pariwisata::published()->orderByDesc('id_pariwisata')->take(3)->get()
        : collect();
    $umkmCount = Schema::hasTable('umkms') ? Umkm::published()->count() : 0;
    $umkmPreview = Schema::hasTable('umkms')
        ? Umkm::published()->orderByDesc('id_umkm')->take(3)->get()
        : collect();
    $madingCount = Schema::hasTable('mading_desas') ? MadingDesa::published()->count() : 0;
    $madingPreview = Schema::hasTable('mading_desas')
        ? MadingDesa::published()
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id_mading')
            ->take(4)
            ->get()
        : collect();
    $indeksDesa = PortalSetting::getIndeksDesaStats();

    return view('welcome', compact(
        'portal',
        'layananTemplates',
        'strukturOrganisasi',
        'pariwisataCount',
        'pariwisataPreview',
        'umkmCount',
        'umkmPreview',
        'madingCount',
        'madingPreview',
        'indeksDesa'
    ));
})->name('portal');

Route::get('/verifikasi/{kode}', [VerifikasiSuratController::class, 'show'])->name('verifikasi.surat');

// ── Portal Informasi Publik (Desa, UMKM, Pariwisata, Galeri, Kontak Darurat, Asisten Chat) ──
Route::get('/profil-desa', [PublicPortalController::class, 'profilDesa'])->name('portal.desa');
Route::get('/transparansi', [PublicPortalController::class, 'transparansi'])->name('portal.transparansi');
Route::get('/mading', [PublicPortalController::class, 'madingIndex'])->name('portal.mading.index');
Route::get('/mading/{slug}', [PublicPortalController::class, 'madingShow'])->name('portal.mading.show');
Route::get('/galeri', [PublicPortalController::class, 'galeri'])->name('portal.galeri.index');
Route::get('/umkm', [PublicPortalController::class, 'umkmIndex'])->name('portal.umkm.index');
Route::get('/umkm/{slug}', [PublicPortalController::class, 'umkmShow'])->name('portal.umkm.show');
Route::get('/pariwisata', [PublicPortalController::class, 'pariwisataIndex'])->name('portal.pariwisata.index');
Route::get('/pariwisata/{slug}', [PublicPortalController::class, 'pariwisataShow'])->name('portal.pariwisata.show');
Route::get('/kontak-darurat', [PublicPortalController::class, 'kontakDarurat'])->name('portal.kontak_darurat');

Route::get('/chat', [PublicChatController::class, 'index'])->name('portal.chat');
Route::get('/chat/messages', [PublicChatController::class, 'messages'])->name('portal.chat.messages');
Route::post('/chat/send', [PublicChatController::class, 'send'])->name('portal.chat.send');
Route::post('/chat/mode', [PublicChatController::class, 'switchMode'])->name('portal.chat.mode');

// ── Fallback penyajian file storage/app/public jika symlink cPanel tidak aktif ──
Route::get('/storage/{path}', [StorageFileController::class, 'show'])
    ->where('path', '.*')
    ->name('storage.serve');

// ── SSO Handoff dari Portal SaaS (PESE) langsung ke Dashboard Admin ──
Route::get('/sso-login', [SsoLoginController::class, 'login'])->name('sso.login');

// ── Guest Authentication (Single Login Multi-Role: Warga, Admin, Staf Desa, Kepala Desa) ──
Route::middleware('guest:web,admin')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.post');

    // Alias URL lama diarahkan ke halaman login 1 pintu (/login)
    Route::get('/petugas', fn () => redirect()->route('login'))->name('landing.petugas');
    Route::get('/login/kades', fn () => redirect()->route('login'))->name('login.kades');
    Route::get('/login/masyarakat', [MasyarakatLoginController::class, 'showLoginForm'])->name('login.masyarakat');
    Route::post('/login/masyarakat', [MasyarakatLoginController::class, 'login'])->name('login.masyarakat.post');

    // Buat / Ubah PIN Masyarakat
    Route::get('/pin/verifikasi', [MasyarakatPinController::class, 'showVerifyIdentity'])->name('pin.verify-identity');
    Route::post('/pin/verifikasi', [MasyarakatPinController::class, 'verifyIdentity'])->name('pin.verify-identity.post');
    Route::get('/pin/buat', [MasyarakatPinController::class, 'showCreatePin'])->name('pin.create');
    Route::post('/pin/simpan', [MasyarakatPinController::class, 'savePin'])->name('pin.save');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth:web,admin')
    ->name('logout');

Route::post('/logout/masyarakat', [MasyarakatLoginController::class, 'logout'])
    ->middleware('auth:web,admin')
    ->name('logout.masyarakat');

// ── Dashboard & Pengajuan Surat Masyarakat ──
Route::get('/dashboard', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }

    if (Auth::guard('web')->user()->role === 'kepala_desa') {
        return redirect()->route('kades.dashboard');
    }

    if (Auth::guard('web')->user()->role === 'staf_desa') {
        return redirect()->route(Auth::guard('web')->user()->homeRouteName());
    }

    Auth::shouldUse('web');
    $user = Auth::guard('web')->user();
    $userId = Auth::guard('web')->id();
    $stats = [
        'total'     => PengajuanSurat::where('id_user', $userId)->count(),
        'disetujui' => PengajuanSurat::where('id_user', $userId)->where('status', 'Disetujui')->count(),
        'menunggu'  => PengajuanSurat::where('id_user', $userId)->where('status', 'Menunggu')->count(),
        'umkm'      => Umkm::ownedByUser($user)->count(),
    ];
    $recentApplications = PengajuanSurat::with('jenisSurat')
        ->where('id_user', $userId)
        ->latest('tanggal_pengajuan')
        ->take(4)
        ->get();
    $latestAnnouncement = MadingDesa::published()
        ->orderByDesc('tanggal_terbit')
        ->orderByDesc('id_mading')
        ->first();

    return view('dashboard', compact('stats', 'recentApplications', 'latestAnnouncement'));
})->middleware('auth:web,admin')->name('dashboard');

Route::middleware(['auth:web,admin', 'role:masyarakat'])->prefix('pengajuan')->name('pengajuan.')->group(function () {
    Route::get('/', [PengajuanController::class, 'index'])->name('index');
    Route::get('/create', [PengajuanController::class, 'create'])->name('create');
    Route::post('/', [PengajuanController::class, 'store'])->name('store');
    Route::get('/template/{jenisSuratId}', [PengajuanController::class, 'getTemplate'])->name('template');
    Route::get('/check/{jenisSuratId}', [PengajuanController::class, 'checkEligibility'])->name('check');
    Route::get('/{id}', [PengajuanController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [PengajuanController::class, 'edit'])->name('edit');
    Route::put('/{id}', [PengajuanController::class, 'update'])->name('update');
});

Route::middleware(['auth:web,admin', 'role:masyarakat'])->prefix('warga')->name('warga.')->group(function () {
    Route::get('/info-desa', [InfoDesaController::class, 'index'])->name('info-desa');
    Route::get('/profil', [ProfilWargaController::class, 'index'])->name('profil.index');
    Route::post('/profil/pelengkapan', [ProfilWargaController::class, 'storePelengkapan'])->name('profil.pelengkapan.store');

    // UMKM milik masyarakat (berdasarkan nama & NIK)
    Route::get('/umkm-saya', [UmkmSayaController::class, 'index'])->name('umkm.index');
    Route::get('/umkm-saya/create', [UmkmSayaController::class, 'create'])->name('umkm.create');
    Route::post('/umkm-saya', [UmkmSayaController::class, 'store'])->name('umkm.store');
    Route::get('/umkm-saya/{id}/edit', [UmkmSayaController::class, 'edit'])->whereNumber('id')->name('umkm.edit');
    Route::put('/umkm-saya/{id}', [UmkmSayaController::class, 'update'])->whereNumber('id')->name('umkm.update');

    // Pariwisata yang dikelola masyarakat (berdasarkan nama & NIK)
    Route::get('/pariwisata-saya', [PariwisataSayaController::class, 'index'])->name('pariwisata.index');
    Route::get('/pariwisata-saya/create', [PariwisataSayaController::class, 'create'])->name('pariwisata.create');
    Route::post('/pariwisata-saya', [PariwisataSayaController::class, 'store'])->name('pariwisata.store');
    Route::get('/pariwisata-saya/{id}/edit', [PariwisataSayaController::class, 'edit'])->whereNumber('id')->name('pariwisata.edit');
    Route::put('/pariwisata-saya/{id}', [PariwisataSayaController::class, 'update'])->whereNumber('id')->name('pariwisata.update');
});

// ── Panel Kepala Desa ──
Route::middleware(['auth:web,admin', 'role:kepala_desa'])->prefix('kepala-desa')->name('kades.')->group(function () {
    Route::get('/dashboard', [KadesDashboardController::class, 'index'])->name('dashboard');
    Route::get('/persetujuan', [KadesPersetujuanController::class, 'index'])->name('persetujuan.index');
    Route::get('/persetujuan/{id}', [KadesPersetujuanController::class, 'show'])->name('persetujuan.show');
    Route::patch('/persetujuan/{id}/setuju', [KadesPersetujuanController::class, 'setuju'])->name('persetujuan.setuju');
    Route::patch('/persetujuan/{id}/tolak', [KadesPersetujuanController::class, 'tolak'])->name('persetujuan.tolak');
    Route::get('/persetujuan/{id}/syarat/{index}', [KadesPersetujuanController::class, 'downloadSyarat'])->name('persetujuan.syarat.download');

    Route::get('/laporan', [KadesLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [KadesLaporanController::class, 'cetak'])->name('laporan.cetak');
    Route::get('/laporan/excel', [KadesLaporanController::class, 'eksporExcel'])->name('laporan.excel');

    // Data Penduduk (Read-Only + Export Excel seperti Admin)
    Route::get('/data-penduduk', [KadesPendudukController::class, 'index'])->name('warga.list');
    Route::get('/data-penduduk/export', [KadesPendudukController::class, 'export'])->name('warga.export');

    // Template Surat (Read-Only + Preview Dokumen seperti Admin)
    Route::get('/template-surat', [KadesTemplateSuratController::class, 'index'])->name('template_surat.index');
    Route::get('/template-surat/{id}', [KadesTemplateSuratController::class, 'show'])->name('template_surat.show');

    // Pengaturan Tanda Tangan Elektronik (TTE) oleh Kepala Desa
    Route::get('/tanda-tangan', [KadesTandaTanganController::class, 'edit'])->name('tanda_tangan.edit');
    Route::patch('/tanda-tangan', [KadesTandaTanganController::class, 'update'])->name('tanda_tangan.update');

    // MVP Modul Tugas Kepala Desa
    Route::get('/keuangan', [KadesMvpController::class, 'keuangan'])->name('keuangan.index');
    Route::patch('/keuangan/spp/{id}/decision', [KadesMvpController::class, 'sppDecision'])
        ->whereNumber('id')->middleware('jperm:keuangan.spp.approve')->name('keuangan.spp.decision');
    Route::get('/pembangunan', [KadesMvpController::class, 'pembangunan'])->name('pembangunan.index');
    Route::get('/bansos-gis', [KadesMvpController::class, 'bansos'])->name('bansos.index');
    Route::get('/komunikasi', [KadesMvpController::class, 'komunikasi'])->name('komunikasi.index');
    Route::get('/perangkat', [KadesMvpController::class, 'perangkat'])->name('perangkat.index');
});

// ── Panel Verifikasi & Laporan Surat (Sekdes / Staf Berizin) ──
Route::middleware(['auth:web,admin', 'role:staf_desa'])->prefix('sekdes')->name('sekdes.')->group(function () {
    Route::get('/dashboard', [SekdesDashboardController::class, 'index'])
        ->middleware('perm:verifikasi_surat.view')
        ->name('dashboard');

    Route::get('/pengajuan-surat', [PengajuanSuratController::class, 'index'])
        ->middleware('perm:verifikasi_surat.view')
        ->name('pengajuan_surat.index');
    Route::get('/pengajuan-surat/{id}', [PengajuanSuratController::class, 'show'])
        ->middleware('perm:verifikasi_surat.view')
        ->name('pengajuan_surat.show');
    Route::put('/pengajuan-surat/{id}/verify', [PengajuanSuratController::class, 'verify'])
        ->middleware('perm:verifikasi_surat.view')
        ->name('pengajuan_surat.verify');
    Route::get('/pengajuan-surat/{id}/syarat/{index}', [PengajuanSuratController::class, 'downloadSyarat'])
        ->middleware('perm:verifikasi_surat.view')
        ->name('pengajuan_surat.syarat.download');

    Route::get('/laporan', [AdminLaporanController::class, 'index'])
        ->middleware('perm:laporan_surat.view')
        ->name('laporan.index');
    Route::get('/laporan/cetak', [AdminLaporanController::class, 'cetak'])
        ->middleware('perm:laporan_surat.cetak')
        ->name('laporan.cetak');
    Route::get('/laporan/excel', [AdminLaporanController::class, 'eksporExcel'])
        ->middleware('perm:laporan_surat.export')
        ->name('laporan.excel');

    Route::get('/data-penduduk', [KadesPendudukController::class, 'index'])
        ->middleware('perm:warga_data.view')
        ->name('warga.list');
    Route::get('/data-penduduk/export', [KadesPendudukController::class, 'export'])
        ->middleware('perm:warga_data.export')
        ->name('warga.export');

    Route::get('/template-surat', [KadesTemplateSuratController::class, 'index'])
        ->middleware('perm:template_surat.view')
        ->name('template_surat.index');
    Route::get('/template-surat/{id}', [KadesTemplateSuratController::class, 'show'])
        ->middleware('perm:template_surat.view')
        ->name('template_surat.show');

    // MVP Modul Tugas Sekretaris Desa
    Route::get('/e-office', [SekdesMvpController::class, 'eOffice'])
        ->middleware('perm:verifikasi_surat.view')
        ->name('eoffice.index');
    Route::get('/perencanaan', [SekdesMvpController::class, 'perencanaan'])
        ->middleware('perm:verifikasi_surat.view')
        ->name('perencanaan.index');
    Route::get('/ppkd', [SekdesMvpController::class, 'ppkd'])
        ->middleware('jperm:keuangan.view')
        ->name('ppkd.index');
    Route::post('/ppkd/spp', [SekdesMvpController::class, 'storeSpp'])
        ->middleware('jperm:keuangan.spp.create')
        ->name('ppkd.spp.store');
    Route::patch('/ppkd/spp/{id}/verify', [SekdesMvpController::class, 'verifySpp'])
        ->whereNumber('id')->middleware('jperm:keuangan.spp.verify')
        ->name('ppkd.spp.verify');
    Route::post('/ppkd/spp/{id}/cairkan', [SekdesMvpController::class, 'disburseSpp'])
        ->whereNumber('id')->middleware('jperm:keuangan.spp.disburse')
        ->name('ppkd.spp.cairkan');
    Route::post('/ppkd/lpj', [SekdesMvpController::class, 'storeLpj'])
        ->middleware('jperm:keuangan.lpj.create')
        ->name('ppkd.lpj.store');
    Route::patch('/ppkd/lpj/{id}/verify', [SekdesMvpController::class, 'verifyLpj'])
        ->whereNumber('id')->middleware('jperm:keuangan.lpj.verify')
        ->name('ppkd.lpj.verify');
    Route::get('/kepegawaian', [SekdesMvpController::class, 'kepegawaian'])
        ->middleware('perm:verifikasi_surat.view')
        ->name('kepegawaian.index');
    Route::get('/laporan-berkala', [SekdesMvpController::class, 'laporanBerkala'])
        ->middleware('perm:verifikasi_surat.view')
        ->name('laporan_berkala.index');
});

// ── Panel Staf Desa (Hak Akses Halaman & Aksi Diatur oleh Admin) ──
Route::middleware(['auth:web,admin', 'role:staf_desa'])->prefix('staf-desa')->name('staf.')->group(function () {
    Route::view('/akses-terbatas', 'staf.no-access')->name('no-access');

    Route::get('/dashboard', [WargaDashboardController::class, 'index'])
        ->middleware('perm:dashboard_staf.view')
        ->name('dashboard');

    Route::prefix('warga')->name('warga.')->group(function () {
        Route::get('/', [WargaDashboardController::class, 'index'])
            ->middleware('perm:dashboard_staf.view')
            ->name('dashboard');
        Route::post('/', [WargaDashboardController::class, 'action'])->name('dashboard.action');

        Route::get('/data', [WargaResidentController::class, 'index'])
            ->middleware('perm:warga_data.view')
            ->name('list');
        Route::post('/data', [WargaResidentController::class, 'action'])->name('list.action');
        Route::post('/data/extract-document', [WargaResidentController::class, 'extractDocument'])
            ->middleware('perm:warga_data.create')
            ->name('list.extract_document');
        Route::post('/data/import-extracted', [WargaResidentController::class, 'importExtracted'])
            ->middleware('perm:warga_data.create')
            ->name('list.import_extracted');
        Route::post('/data/{id}/pindah', [WargaResidentController::class, 'tandaiPindah'])
            ->middleware('perm:warga_data.pindah')
            ->name('pindah');
        Route::patch('/data/{id}/batalkan-pindah', [WargaResidentController::class, 'batalkanPindah'])
            ->middleware('perm:warga_data.pindah')
            ->name('batalkan-pindah');

        Route::get('/upload', [WargaUploadController::class, 'index'])
            ->middleware('perm:warga_upload.view')
            ->name('upload');
        Route::post('/upload', [WargaUploadController::class, 'store'])
            ->middleware('perm:warga_upload.upload')
            ->name('upload.store');

        Route::get('/dataset', [WargaDatasetController::class, 'show'])
            ->middleware('perm:warga_upload.view')
            ->name('dataset');
        Route::post('/dataset', [WargaDatasetController::class, 'action'])->name('dataset.action');

        Route::get('/export', [WargaExportController::class, 'export'])
            ->middleware('perm:warga_data.export')
            ->name('export');
    });

    // ── Master Surat ──
    Route::get('/jenis_surat', [JenisSuratController::class, 'index'])
        ->middleware('perm:jenis_surat.view')
        ->name('jenis_surat.index');
    Route::get('/jenis_surat/create', [JenisSuratController::class, 'create'])
        ->middleware('perm:jenis_surat.create')
        ->name('jenis_surat.create');
    Route::post('/jenis_surat', [JenisSuratController::class, 'store'])
        ->middleware('perm:jenis_surat.create')
        ->name('jenis_surat.store');
    Route::get('/jenis_surat/{jenis_surat}/edit', [JenisSuratController::class, 'edit'])
        ->middleware('perm:jenis_surat.edit')
        ->name('jenis_surat.edit');
    Route::put('/jenis_surat/{jenis_surat}', [JenisSuratController::class, 'update'])
        ->middleware('perm:jenis_surat.edit')
        ->name('jenis_surat.update');
    Route::patch('/jenis_surat/{jenis_surat}', [JenisSuratController::class, 'update'])
        ->middleware('perm:jenis_surat.edit');
    Route::delete('/jenis_surat/{jenis_surat}', [JenisSuratController::class, 'destroy'])
        ->middleware('perm:jenis_surat.delete')
        ->name('jenis_surat.destroy');

    Route::get('/template_surat', [TemplateSuratController::class, 'index'])
        ->middleware('perm:template_surat.view')
        ->name('template_surat.index');
    Route::get('/template_surat/create', [TemplateSuratController::class, 'create'])
        ->middleware('perm:template_surat.create')
        ->name('template_surat.create');
    Route::post('/template_surat', [TemplateSuratController::class, 'store'])
        ->middleware('perm:template_surat.create')
        ->name('template_surat.store');
    Route::get('/template_surat/{id}', [TemplateSuratController::class, 'show'])
        ->whereNumber('id')
        ->middleware('perm:template_surat.view')
        ->name('template_surat.show');
    Route::get('/template_surat/{id}/edit', [TemplateSuratController::class, 'edit'])
        ->middleware('perm:template_surat.edit')
        ->name('template_surat.edit');
    Route::patch('/template_surat/{id}', [TemplateSuratController::class, 'update'])
        ->middleware('perm:template_surat.edit')
        ->name('template_surat.update');
    Route::delete('/template_surat/{id}', [TemplateSuratController::class, 'destroy'])
        ->middleware('perm:template_surat.delete')
        ->name('template_surat.destroy');
});

// ── Panel Admin (Autentikasi dari Database Admin Terpisah) ──
Route::middleware(['auth:web,admin', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // ── Dashboard Admin (Sistem Surat Karombo) ──
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // ── Data Warga (Admin & Staf Desa) ──
    Route::prefix('warga')->name('warga.')->group(function () {
        Route::get('/', [WargaDashboardController::class, 'index'])->name('dashboard');
        Route::post('/', [WargaDashboardController::class, 'action'])->name('dashboard.action');
        Route::get('/data', [WargaResidentController::class, 'index'])->name('list');
        Route::post('/data', [WargaResidentController::class, 'action'])->name('list.action');
        Route::post('/data/extract-document', [WargaResidentController::class, 'extractDocument'])->name('list.extract_document');
        Route::post('/data/import-extracted', [WargaResidentController::class, 'importExtracted'])->name('list.import_extracted');
        Route::post('/data/{id}/pindah', [WargaResidentController::class, 'tandaiPindah'])->name('pindah');
        Route::patch('/data/{id}/batalkan-pindah', [WargaResidentController::class, 'batalkanPindah'])->name('batalkan-pindah');
        Route::get('/upload', [WargaUploadController::class, 'index'])->name('upload');
        Route::post('/upload', [WargaUploadController::class, 'store'])->name('upload.store');
        Route::get('/dataset', [WargaDatasetController::class, 'show'])->name('dataset');
        Route::post('/dataset', [WargaDatasetController::class, 'action'])->name('dataset.action');
        Route::get('/export', [WargaExportController::class, 'export'])->name('export');
    });

    // ── Master Surat (Read-Only untuk Admin; Pengelolaan Penuh oleh Staf Desa) ──
    Route::get('/jenis_surat', [JenisSuratController::class, 'index'])->name('jenis_surat.index');

    Route::get('/kop_surat', [KopSuratController::class, 'edit'])->name('kop_surat.edit');
    Route::patch('/kop_surat', [KopSuratController::class, 'update'])->name('kop_surat.update');

    Route::get('/tanda_tangan', [TandaTanganController::class, 'edit'])->name('tanda_tangan.edit');
    Route::patch('/tanda_tangan', [TandaTanganController::class, 'update'])->name('tanda_tangan.update');

    Route::get('/portal_setting', [PortalSettingController::class, 'edit'])->name('portal_setting.edit');
    Route::patch('/portal_setting', [PortalSettingController::class, 'update'])->name('portal_setting.update');
    Route::get('/portal_setting/transparansi', [PortalSettingController::class, 'transparansi'])->name('portal_setting.transparansi');
    Route::patch('/portal_setting/indeks', [PortalSettingController::class, 'updateIndeks'])->name('portal_setting.indeks.update');
    Route::post('/portal_setting/apbdes', [PortalSettingController::class, 'storeApbdes'])->name('portal_setting.apbdes.store');
    Route::patch('/portal_setting/apbdes/{id}', [PortalSettingController::class, 'updateApbdes'])->whereNumber('id')->name('portal_setting.apbdes.update');
    Route::delete('/portal_setting/apbdes/{id}', [PortalSettingController::class, 'destroyApbdes'])->whereNumber('id')->name('portal_setting.apbdes.destroy');
    Route::post('/portal_setting/perangkat', [PortalSettingController::class, 'storePerangkat'])->name('portal_setting.perangkat.store');
    Route::patch('/portal_setting/perangkat/{id}', [PortalSettingController::class, 'updatePerangkat'])->name('portal_setting.perangkat.update');
    Route::delete('/portal_setting/perangkat/{id}', [PortalSettingController::class, 'destroyPerangkat'])->name('portal_setting.perangkat.destroy');

    // ── Manajemen Akun Perangkat Desa & RBAC ──
    Route::prefix('rbac')->name('rbac.')->group(function () {
        Route::get('/akun', [RbacController::class, 'accounts'])->name('accounts.index');
        Route::post('/akun', [RbacController::class, 'storeAccount'])->name('accounts.store');
        Route::get('/akun/{id}', [RbacController::class, 'showAccount'])->whereNumber('id')->name('accounts.show');
        Route::patch('/akun/{id}', [RbacController::class, 'updateAccount'])->whereNumber('id')->name('accounts.update');
        Route::patch('/akun/{id}/toggle', [RbacController::class, 'toggleAccount'])->whereNumber('id')->name('accounts.toggle');
        Route::patch('/akun/{id}/reset-password', [RbacController::class, 'resetPassword'])->whereNumber('id')->name('accounts.reset_password');
        Route::post('/akun/{id}/override', [RbacController::class, 'saveOverride'])->whereNumber('id')->name('accounts.override.save');
        Route::delete('/akun/{id}/override/{overrideId}', [RbacController::class, 'deleteOverride'])->whereNumber(['id', 'overrideId'])->name('accounts.override.delete');

        Route::get('/jabatan', [RbacController::class, 'jabatans'])->name('jabatans.index');
        Route::post('/jabatan', [RbacController::class, 'storeJabatan'])->name('jabatans.store');
        Route::patch('/jabatan/{id}', [RbacController::class, 'updateJabatan'])->whereNumber('id')->name('jabatans.update');
        Route::get('/jabatan/{id}/permissions', [RbacController::class, 'jabatanPermissions'])->whereNumber('id')->name('jabatans.permissions');
        Route::put('/jabatan/{id}/permissions', [RbacController::class, 'updateJabatanPermissions'])->whereNumber('id')->name('jabatans.permissions.update');

        Route::get('/penempatan', [RbacController::class, 'penempatan'])->name('penempatan.index');
        Route::post('/penempatan', [RbacController::class, 'assignJabatan'])->name('penempatan.assign');
    });

    Route::get('/template_surat', [TemplateSuratController::class, 'index'])->name('template_surat.index');
    Route::get('/template_surat/{id}', [TemplateSuratController::class, 'show'])->name('template_surat.show');

    // ── Pengajuan & Penerbitan Surat (Karombo) ──
    Route::get('/pengajuan_surat', [PengajuanSuratController::class, 'index'])->name('pengajuan_surat.index');
    Route::get('/pengajuan_surat/create', [PengajuanSuratController::class, 'create'])->name('pengajuan_surat.create');
    Route::post('/pengajuan_surat', [PengajuanSuratController::class, 'store'])->name('pengajuan_surat.store');
    Route::get('/pengajuan_surat/{id}', [PengajuanSuratController::class, 'show'])->name('pengajuan_surat.show');
    Route::put('/pengajuan_surat/{id}/verify', [PengajuanSuratController::class, 'verify'])->name('pengajuan_surat.verify');
    Route::get('/pengajuan_surat/{id}/syarat/{index}', [PengajuanSuratController::class, 'downloadSyarat'])->name('pengajuan_surat.syarat.download');

    // ── Kelola Pengguna (Karombo) ──
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/staf', [UserController::class, 'storeStaf'])->name('users.staf.store');
    Route::patch('/users/staf/{id}', [UserController::class, 'updateStaf'])->name('users.staf.update');
    Route::patch('/users/{id}/link', [UserController::class, 'linkPenduduk'])->name('users.link');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // ── Laporan Surat (Karombo) ──
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [AdminLaporanController::class, 'cetak'])->name('laporan.cetak');
    Route::get('/laporan/excel', [AdminLaporanController::class, 'eksporExcel'])->name('laporan.excel');
});

// ── Panel Operator Terpadu (Admin & Staf Desa Berizin) ──
Route::middleware(['auth:web,admin'])->prefix('operator')->name('operator.')->group(function () {
    // UMKM
    Route::get('/umkm', [OperatorUmkmController::class, 'index'])
        ->middleware('operator:umkm.view')->name('umkm.index');
    Route::get('/umkm/create', [OperatorUmkmController::class, 'create'])
        ->middleware('operator:umkm.manage')->name('umkm.create');
    Route::post('/umkm', [OperatorUmkmController::class, 'store'])
        ->middleware('operator:umkm.manage')->name('umkm.store');
    Route::get('/umkm/{id}/edit', [OperatorUmkmController::class, 'edit'])
        ->whereNumber('id')->middleware('operator:umkm.manage')->name('umkm.edit');
    Route::put('/umkm/{id}', [OperatorUmkmController::class, 'update'])
        ->whereNumber('id')->middleware('operator:umkm.manage')->name('umkm.update');
    Route::patch('/umkm/{id}/toggle-publish', [OperatorUmkmController::class, 'togglePublish'])
        ->whereNumber('id')->middleware('operator:umkm.manage')->name('umkm.toggle');
    Route::delete('/umkm/{id}', [OperatorUmkmController::class, 'destroy'])
        ->whereNumber('id')->middleware('operator:umkm.manage')->name('umkm.destroy');

    // Pariwisata
    Route::get('/pariwisata', [OperatorPariwisataController::class, 'index'])
        ->middleware('operator:pariwisata.view')->name('pariwisata.index');
    Route::get('/pariwisata/create', [OperatorPariwisataController::class, 'create'])
        ->middleware('operator:pariwisata.manage')->name('pariwisata.create');
    Route::post('/pariwisata', [OperatorPariwisataController::class, 'store'])
        ->middleware('operator:pariwisata.manage')->name('pariwisata.store');
    Route::get('/pariwisata/{id}/edit', [OperatorPariwisataController::class, 'edit'])
        ->whereNumber('id')->middleware('operator:pariwisata.manage')->name('pariwisata.edit');
    Route::put('/pariwisata/{id}', [OperatorPariwisataController::class, 'update'])
        ->whereNumber('id')->middleware('operator:pariwisata.manage')->name('pariwisata.update');
    Route::patch('/pariwisata/{id}/toggle-publish', [OperatorPariwisataController::class, 'togglePublish'])
        ->whereNumber('id')->middleware('operator:pariwisata.manage')->name('pariwisata.toggle');
    Route::delete('/pariwisata/{id}', [OperatorPariwisataController::class, 'destroy'])
        ->whereNumber('id')->middleware('operator:pariwisata.manage')->name('pariwisata.destroy');

    // Informasi Desa & Mading Desa
    Route::get('/desa', [OperatorDesaInfoController::class, 'edit'])
        ->middleware('operator:profil_desa.view')->name('desa.edit');
    Route::put('/desa', [OperatorDesaInfoController::class, 'update'])
        ->middleware('operator:profil_desa.manage')->name('desa.update');

    Route::get('/mading', [OperatorMadingDesaController::class, 'index'])
        ->middleware('operator:profil_desa.view')->name('mading.index');
    Route::get('/mading/create', [OperatorMadingDesaController::class, 'create'])
        ->middleware('operator:profil_desa.manage')->name('mading.create');
    Route::post('/mading', [OperatorMadingDesaController::class, 'store'])
        ->middleware('operator:profil_desa.manage')->name('mading.store');
    Route::get('/mading/{id}/edit', [OperatorMadingDesaController::class, 'edit'])
        ->whereNumber('id')->middleware('operator:profil_desa.manage')->name('mading.edit');
    Route::put('/mading/{id}', [OperatorMadingDesaController::class, 'update'])
        ->whereNumber('id')->middleware('operator:profil_desa.manage')->name('mading.update');
    Route::patch('/mading/{id}/toggle-publish', [OperatorMadingDesaController::class, 'togglePublish'])
        ->whereNumber('id')->middleware('operator:profil_desa.manage')->name('mading.toggle');
    Route::delete('/mading/{id}', [OperatorMadingDesaController::class, 'destroy'])
        ->whereNumber('id')->middleware('operator:profil_desa.manage')->name('mading.destroy');

    // Kontak Darurat
    Route::get('/kontak-darurat', [OperatorKontakDaruratController::class, 'index'])
        ->middleware('operator:kontak_darurat.view')->name('kontak_darurat.index');
    Route::post('/kontak-darurat', [OperatorKontakDaruratController::class, 'store'])
        ->middleware('operator:kontak_darurat.manage')->name('kontak_darurat.store');
    Route::put('/kontak-darurat/{id}', [OperatorKontakDaruratController::class, 'update'])
        ->whereNumber('id')->middleware('operator:kontak_darurat.manage')->name('kontak_darurat.update');
    Route::patch('/kontak-darurat/{id}/toggle-publish', [OperatorKontakDaruratController::class, 'togglePublish'])
        ->whereNumber('id')->middleware('operator:kontak_darurat.manage')->name('kontak_darurat.toggle');
    Route::delete('/kontak-darurat/{id}', [OperatorKontakDaruratController::class, 'destroy'])
        ->whereNumber('id')->middleware('operator:kontak_darurat.manage')->name('kontak_darurat.destroy');

    // Asisten Chat Operator (Operator hanya dapat merespons melalui halaman chat)
    Route::get('/chat', [OperatorChatController::class, 'index'])
        ->middleware('operator:asisten_chat.view')->name('chat.index');
    Route::post('/chat/{id}/reply', [OperatorChatController::class, 'reply'])
        ->whereNumber('id')->middleware('operator:asisten_chat.reply')->name('chat.reply');
    Route::patch('/chat/{id}/toggle-status', [OperatorChatController::class, 'toggleStatus'])
        ->whereNumber('id')->middleware('operator:asisten_chat.reply')->name('chat.toggle');

    // Visual Editor: Update Banner / Header Halaman (Mading, UMKM, Pariwisata, Kontak Darurat)
    Route::patch('/page-header/{module}', [OperatorPageHeaderController::class, 'update'])
        ->whereIn('module', ['mading', 'umkm', 'pariwisata', 'kontak_darurat'])
        ->name('page_header.update');
});
