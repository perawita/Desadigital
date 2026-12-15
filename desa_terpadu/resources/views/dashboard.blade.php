<x-app-layout>
    <x-slot name="header">Beranda Warga</x-slot>

    <style>
        .resident-dashboard { --rd-green: #166534; --rd-deep: #0f4c2a; --rd-muted: #64748b; color: #17231b; }
        .rd-toolbar { display:flex; align-items:flex-end; justify-content:space-between; gap:20px; margin-bottom:22px; }
        .rd-eyebrow { margin:0 0 5px; color:var(--rd-green); font-size:.72rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
        .rd-title { margin:0; color:#17231b; font-size:1.75rem; font-weight:800; letter-spacing:-.035em; line-height:1.15; }
        .rd-date { margin:7px 0 0; color:var(--rd-muted); font-size:.88rem; }
        .rd-search { display:flex; align-items:center; gap:10px; width:min(100%, 340px); padding:0 13px; border:1px solid #dce5de; border-radius:12px; background:#fff; box-shadow:0 2px 6px rgba(15,76,42,.04); }
        .rd-search:focus-within { border-color:#4b9b66; box-shadow:0 0 0 3px rgba(22,101,52,.12); }
        .rd-search svg { flex:none; color:#718078; }
        .rd-search input { width:100%; min-width:0; height:44px; border:0; outline:0; background:transparent; color:#17231b; font:inherit; font-size:.88rem; }
        .rd-search input::placeholder { color:#87928b; }
        .rd-sr-only { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
        .rd-hero { position:relative; isolation:isolate; display:grid; grid-template-columns:minmax(0,1fr) 275px; gap:28px; min-height:252px; overflow:hidden; padding:30px; border-radius:20px; background:var(--rd-deep); box-shadow:0 12px 30px rgba(15,76,42,.14); }
        .rd-hero::before { position:absolute; z-index:-1; inset:0; content:""; background:linear-gradient(90deg,rgba(15,76,42,.97) 0%,rgba(15,76,42,.88) 45%,rgba(15,76,42,.47) 100%),var(--rd-hero-image) center 48%/cover no-repeat; }
        .rd-hero-copy { align-self:center; max-width:620px; padding:8px 0; }
        .rd-hero-kicker { display:inline-flex; align-items:center; gap:8px; margin:0 0 13px; color:#b9e8c6; font-size:.74rem; font-weight:750; letter-spacing:.08em; text-transform:uppercase; }
        .rd-hero-kicker::before { width:7px; height:7px; border-radius:50%; background:#a7e5b7; content:""; }
        .rd-hero h2 { margin:0; color:#fff; font-size:clamp(1.55rem,2.4vw,2.15rem); font-weight:800; letter-spacing:-.035em; line-height:1.15; }
        .rd-hero-copy > p { max-width:520px; margin:12px 0 0; color:rgba(255,255,255,.82); font-size:.94rem; line-height:1.65; }
        .rd-hero-actions { display:flex; flex-wrap:wrap; gap:10px; margin-top:22px; }
        .rd-action { display:inline-flex; align-items:center; justify-content:center; min-height:42px; padding:0 15px; border:1px solid rgba(255,255,255,.35); border-radius:10px; color:#fff; font-size:.86rem; font-weight:750; text-decoration:none; transition:background .16s ease,transform .16s ease; }
        .rd-action:hover { transform:translateY(-1px); background:rgba(255,255,255,.14); }
        .rd-action-primary { border-color:#d6f1dc; background:#e9f8ed; color:#14532d; }
        .rd-action-primary:hover { background:#fff; }
        .rd-account { align-self:stretch; display:flex; flex-direction:column; justify-content:space-between; padding:20px; border:1px solid rgba(255,255,255,.42); border-radius:16px; background:rgba(255,255,255,.96); box-shadow:0 8px 24px rgba(0,0,0,.1); }
        .rd-account-label { margin:0; color:#65756a; font-size:.7rem; font-weight:800; letter-spacing:.08em; text-transform:uppercase; }
        .rd-account-person { display:flex; align-items:center; gap:12px; margin-top:16px; }
        .rd-avatar { display:grid; width:44px; height:44px; flex:none; place-items:center; border-radius:50%; background:#e7f4e9; color:#14532d; font-size:1rem; font-weight:800; }
        .rd-account-name { margin:0; color:#17231b; font-size:.97rem; font-weight:800; line-height:1.3; }
        .rd-account-nik { margin:4px 0 0; color:#647368; font-size:.78rem; font-variant-numeric:tabular-nums; }
        .rd-account-status { display:flex; align-items:center; gap:8px; margin-top:18px; padding-top:14px; border-top:1px solid #e8eee9; color:#376744; font-size:.78rem; font-weight:700; }
        .rd-status-dot { width:8px; height:8px; border-radius:50%; background:#2e8b4e; }
        .rd-account-unlinked { margin:14px 0 0; color:#6b5b2b; font-size:.82rem; line-height:1.55; }
        .rd-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin:18px 0; }
        .rd-stat { display:flex; align-items:center; gap:14px; min-width:0; padding:18px; border:1px solid #e5ece6; border-radius:15px; background:#fff; color:inherit; text-decoration:none; box-shadow:0 2px 8px rgba(15,76,42,.035); transition:transform .16s ease,border-color .16s ease,box-shadow .16s ease; }
        .rd-stat:hover { transform:translateY(-2px); border-color:#a8cfb2; box-shadow:0 8px 20px rgba(15,76,42,.08); }
        .rd-stat-icon { display:grid; width:44px; height:44px; flex:none; place-items:center; border-radius:12px; background:#edf7ef; color:#247342; }
        .rd-stat-icon svg { width:21px; height:21px; }
        .rd-stat-label { margin:0; color:#68776c; font-size:.76rem; font-weight:700; line-height:1.35; }
        .rd-stat-number { margin:5px 0 0; color:#17231b; font-size:1.55rem; font-weight:850; line-height:1; font-variant-numeric:tabular-nums; }
        .rd-content-grid { display:grid; grid-template-columns:minmax(0,1.35fr) minmax(270px,.85fr); gap:16px; }
        .rd-panel { min-width:0; overflow:hidden; border:1px solid #e5ece6; border-radius:16px; background:#fff; box-shadow:0 2px 8px rgba(15,76,42,.035); }
        .rd-panel-heading { display:flex; align-items:center; justify-content:space-between; gap:14px; padding:19px 20px 14px; }
        .rd-panel-heading h3 { margin:0; color:#17231b; font-size:1rem; font-weight:800; }
        .rd-panel-heading p { margin:5px 0 0; color:#748078; font-size:.79rem; }
        .rd-text-link { flex:none; color:#216c3b; font-size:.8rem; font-weight:750; text-decoration:none; }
        .rd-text-link:hover { text-decoration:underline; text-underline-offset:3px; }
        .rd-activity-list { padding:0 20px 8px; }
        .rd-activity { display:flex; align-items:center; justify-content:space-between; gap:14px; padding:14px 0; border-top:1px solid #edf1ed; color:inherit; text-decoration:none; }
        .rd-activity-main { display:flex; min-width:0; align-items:center; gap:12px; }
        .rd-activity-icon { display:grid; width:38px; height:38px; flex:none; place-items:center; border-radius:11px; background:#f0f7f1; color:#327448; }
        .rd-activity-icon svg { width:18px; height:18px; }
        .rd-activity-title { overflow:hidden; margin:0; color:#25352a; font-size:.86rem; font-weight:750; text-overflow:ellipsis; white-space:nowrap; }
        .rd-activity-date { margin:4px 0 0; color:#7a867d; font-size:.74rem; }
        .rd-badge { flex:none; padding:5px 9px; border-radius:999px; background:#eef4ef; color:#53665a; font-size:.68rem; font-weight:750; white-space:nowrap; }
        .rd-badge-pending { background:#fff6df; color:#8a6111; }
        .rd-badge-approved { background:#e8f6eb; color:#25683a; }
        .rd-badge-rejected { background:#fff0ee; color:#a03c32; }
        .rd-empty { margin:0 20px 18px; padding:18px; border-radius:12px; background:#f7faf7; color:#66756a; font-size:.83rem; line-height:1.55; }
        .rd-announcement { padding:0 20px 20px; }
        .rd-announcement-image { display:block; width:100%; height:145px; object-fit:cover; border-radius:11px; background:#edf3ee; }
        .rd-announcement-category { margin:14px 0 6px; color:#2b7744; font-size:.68rem; font-weight:800; letter-spacing:.07em; text-transform:uppercase; }
        .rd-announcement-title { margin:0; color:#1e2d22; font-size:1rem; font-weight:800; line-height:1.35; }
        .rd-announcement-summary { display:-webkit-box; overflow:hidden; margin:8px 0 12px; color:#67756b; font-size:.82rem; line-height:1.55; -webkit-box-orient:vertical; -webkit-line-clamp:3; }
        .rd-announcement-date { margin:0; color:#7a867d; font-size:.74rem; }
        .rd-services { margin-top:18px; padding:20px; border:1px solid #e5ece6; border-radius:16px; background:#fff; }
        .rd-services-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:16px; margin-bottom:14px; }
        .rd-services-heading h3 { margin:0; color:#17231b; font-size:1rem; font-weight:800; }
        .rd-services-heading p { margin:5px 0 0; color:#748078; font-size:.79rem; }
        .rd-service-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; }
        .rd-service-card { display:flex; min-height:92px; align-items:center; gap:12px; padding:14px; border:1px solid #e8eee9; border-radius:12px; color:inherit; text-decoration:none; transition:border-color .16s ease,background .16s ease; }
        .rd-service-card:hover { border-color:#a8cfb2; background:#f8fbf8; }
        .rd-service-card[hidden] { display:none; }
        .rd-service-icon { display:grid; width:38px; height:38px; flex:none; place-items:center; border-radius:11px; background:#edf7ef; color:#247342; }
        .rd-service-icon svg { width:19px; height:19px; }
        .rd-service-card strong { display:block; color:#26372b; font-size:.82rem; line-height:1.35; }
        .rd-service-card span { display:block; margin-top:4px; color:#7a867d; font-size:.72rem; line-height:1.35; }
        .rd-search-empty { display:none; margin:12px 0 0; color:#66756a; font-size:.82rem; }
        .rd-alert { display:flex; align-items:flex-start; gap:10px; margin-bottom:18px; padding:12px 14px; border-radius:10px; }
        .rd-alert svg { flex:none; }
        @media (max-width: 1050px) {
            .rd-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .rd-service-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
        }
        @media (max-width: 760px) {
            .rd-toolbar { align-items:stretch; flex-direction:column; gap:14px; }
            .rd-search { width:100%; }
            .rd-hero { grid-template-columns:1fr; gap:18px; padding:22px; }
            .rd-account { min-height:145px; }
            .rd-content-grid { grid-template-columns:1fr; }
        }
        @media (max-width: 480px) {
            .rd-title { font-size:1.55rem; }
            .rd-hero { padding:19px; border-radius:16px; }
            .rd-hero h2 { font-size:1.55rem; }
            .rd-stats { gap:9px; margin:12px 0; }
            .rd-stat { align-items:flex-start; flex-direction:column; gap:10px; padding:13px; }
            .rd-stat-icon { width:38px; height:38px; }
            .rd-stat-number { font-size:1.35rem; }
            .rd-panel-heading { align-items:flex-start; padding:17px 15px 12px; }
            .rd-activity-list { padding-right:15px; padding-left:15px; }
            .rd-badge { max-width:100px; overflow:hidden; text-overflow:ellipsis; }
            .rd-services { padding:16px; }
            .rd-service-grid { grid-template-columns:1fr; }
        }
    </style>

    <main class="resident-dashboard">
        @if(session('error'))
            <div class="alert-error rd-alert" role="alert">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
        @endif

        <div class="rd-toolbar">
            <div>
                <p class="rd-eyebrow">Portal Warga</p>
                <h1 class="rd-title">Beranda</h1>
                <p class="rd-date"><time datetime="{{ now()->toIso8601String() }}">{{ now()->translatedFormat('l, d F Y') }}</time></p>
            </div>
            <form class="rd-search" role="search" onsubmit="return false">
                <label class="rd-sr-only" for="dashboard-service-search">Cari layanan warga</label>
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m20 20-4-4"/></svg>
                <input id="dashboard-service-search" type="search" placeholder="Cari layanan warga..." autocomplete="off" aria-controls="dashboard-services">
            </form>
        </div>

        <section class="rd-hero" style="--rd-hero-image: url('{{ asset('images/hero/pelayanan-kantor.jpg') }}')" aria-labelledby="dashboard-welcome">
            <div class="rd-hero-copy">
                <p class="rd-hero-kicker">Sistem layanan digital Desa Karombo</p>
                <h2 id="dashboard-welcome">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p>Ajukan surat, pantau prosesnya, dan temukan layanan desa dari satu tempat.</p>
                <div class="rd-hero-actions">
                    @if(Auth::user()->id_penduduk)
                        <a href="{{ route('pengajuan.create') }}" class="rd-action rd-action-primary">+ Ajukan Surat Baru</a>
                    @endif
                    <a href="{{ route('pengajuan.index') }}" class="rd-action">Riwayat Pengajuan</a>
                </div>
            </div>

            <aside class="rd-account" aria-label="Informasi akun warga">
                <div>
                    <p class="rd-account-label">Informasi akun warga</p>
                    <div class="rd-account-person">
                        <div class="rd-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</div>
                        <div>
                            @if(Auth::user()->penduduk)
                                <p class="rd-account-name">{{ Auth::user()->penduduk->nama }}</p>
                                <p class="rd-account-nik">NIK: {{ Auth::user()->penduduk->no_nik }}</p>
                            @else
                                <p class="rd-account-name">{{ Auth::user()->name }}</p>
                                <p class="rd-account-unlinked">Akun belum tertaut ke data warga. Hubungi Admin Desa untuk bantuan.</p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="rd-account-status">
                    <span class="rd-status-dot" aria-hidden="true"></span>
                    {{ Auth::user()->penduduk ? 'Data warga tertaut' : 'Data warga belum tertaut' }}
                </div>
            </aside>
        </section>

        <section class="rd-stats" aria-label="Ringkasan layanan warga">
            <a class="rd-stat" href="{{ route('pengajuan.index') }}">
                <span class="rd-stat-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg></span>
                <span><span class="rd-stat-label">Total Pengajuan Surat</span><span class="rd-stat-number">{{ $stats['total'] }}</span></span>
            </a>
            <a class="rd-stat" href="{{ route('pengajuan.index') }}">
                <span class="rd-stat-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m5 12 4 4L19 6"/></svg></span>
                <span><span class="rd-stat-label">Pengajuan Disetujui</span><span class="rd-stat-number">{{ $stats['disetujui'] }}</span></span>
            </a>
            <a class="rd-stat" href="{{ route('pengajuan.index') }}">
                <span class="rd-stat-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2"/></svg></span>
                <span><span class="rd-stat-label">Menunggu Verifikasi</span><span class="rd-stat-number">{{ $stats['menunggu'] }}</span></span>
            </a>
            <a class="rd-stat" href="{{ route('warga.umkm.index') }}">
                <span class="rd-stat-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M5 10v10h14V10M4 10l1-6h14l1 6M9 20v-6h6v6"/></svg></span>
                <span><span class="rd-stat-label">UMKM Terdaftar</span><span class="rd-stat-number">{{ $stats['umkm'] }}</span></span>
            </a>
        </section>

        <div class="rd-content-grid">
            <section class="rd-panel" aria-labelledby="recent-activity-title">
                <div class="rd-panel-heading">
                    <div>
                        <h3 id="recent-activity-title">Aktivitas Pengajuan</h3>
                        <p>Perkembangan pengajuan surat terbaru</p>
                    </div>
                    <a class="rd-text-link" href="{{ route('pengajuan.index') }}">Lihat semua</a>
                </div>

                @if($recentApplications->isNotEmpty())
                    <div class="rd-activity-list">
                        @foreach($recentApplications as $application)
                            @php
                                $statusClass = match($application->status) {
                                    'Disetujui' => 'rd-badge-approved',
                                    'Ditolak' => 'rd-badge-rejected',
                                    'Menunggu', 'Menunggu Kades', 'Perbaikan' => 'rd-badge-pending',
                                    default => '',
                                };
                                $statusLabel = match($application->status) {
                                    'Menunggu Kades' => 'Tahap Kepala Desa',
                                    'Perbaikan' => 'Perlu Perbaikan',
                                    default => $application->status,
                                };
                            @endphp
                            <a class="rd-activity" href="{{ route('pengajuan.show', $application->id_pengajuan_surat) }}">
                                <span class="rd-activity-main">
                                    <span class="rd-activity-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/></svg></span>
                                    <span style="min-width:0">
                                        <span class="rd-activity-title">{{ $application->jenisSurat?->nama_surat ?? 'Pengajuan surat' }}</span>
                                        <span class="rd-activity-date">{{ $application->tanggal_pengajuan?->translatedFormat('d M Y, H:i') ?? 'Tanggal tidak tersedia' }}</span>
                                    </span>
                                </span>
                                <span class="rd-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="rd-empty">Belum ada pengajuan surat. Pengajuan yang dibuat akan muncul di sini.</p>
                @endif
            </section>

            <section class="rd-panel" aria-labelledby="announcement-title">
                <div class="rd-panel-heading">
                    <div>
                        <h3 id="announcement-title">Pengumuman Desa</h3>
                        <p>Informasi terbaru untuk warga</p>
                    </div>
                    <a class="rd-text-link" href="{{ route('portal.mading.index') }}">Lihat mading</a>
                </div>
                @if($latestAnnouncement)
                    <article class="rd-announcement">
                        <img class="rd-announcement-image" src="{{ $latestAnnouncement->resolveCoverUrl() }}" alt="" loading="lazy">
                        <p class="rd-announcement-category">{{ $latestAnnouncement->kategori }}</p>
                        <h4 class="rd-announcement-title">{{ $latestAnnouncement->judul }}</h4>
                        @if($latestAnnouncement->ringkasan)
                            <p class="rd-announcement-summary">{{ $latestAnnouncement->ringkasan }}</p>
                        @endif
                        <p class="rd-announcement-date">
                            {{ $latestAnnouncement->tanggal_terbit?->translatedFormat('d F Y') ?? 'Tanggal tidak tersedia' }}
                            <span aria-hidden="true"> · </span>
                            <a class="rd-text-link" href="{{ route('portal.mading.show', $latestAnnouncement->id_mading) }}">Baca informasi</a>
                        </p>
                    </article>
                @else
                    <p class="rd-empty">Belum ada pengumuman yang dipublikasikan.</p>
                @endif
            </section>
        </div>

        <section class="rd-services" id="dashboard-services" aria-labelledby="services-title">
            <div class="rd-services-heading">
                <div>
                    <h3 id="services-title">Akses Layanan</h3>
                    <p>Pilih layanan desa yang ingin Anda buka</p>
                </div>
            </div>
            <div class="rd-service-grid">
                <a class="rd-service-card" href="{{ route('pengajuan.index') }}" data-service-search="pengajuan surat riwayat status">
                    <span class="rd-service-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/></svg></span>
                    <span><strong>Pengajuan Surat</strong><span>Ajukan dan pantau surat</span></span>
                </a>
                <a class="rd-service-card" href="{{ route('warga.info-desa') }}" data-service-search="informasi desa perangkat kontak">
                    <span class="rd-service-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-4.4 7-11a7 7 0 1 0-14 0c0 6.6 7 11 7 11Z"/><circle cx="12" cy="10" r="2.2" stroke-width="1.8"/></svg></span>
                    <span><strong>Info Desa</strong><span>Perangkat dan informasi desa</span></span>
                </a>
                <a class="rd-service-card" href="{{ route('warga.umkm.index') }}" data-service-search="umkm usaha produk">
                    <span class="rd-service-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M5 10v10h14V10M4 10l1-6h14l1 6M9 20v-6h6v6"/></svg></span>
                    <span><strong>UMKM Saya</strong><span>Kelola informasi usaha</span></span>
                </a>
                <a class="rd-service-card" href="{{ route('warga.pariwisata.index') }}" data-service-search="pariwisata wisata destinasi">
                    <span class="rd-service-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 20 6-10 4 6 3-4 5 8H3Zm3-13 2-3 2 3M16 8h.01"/></svg></span>
                    <span><strong>Pariwisata Saya</strong><span>Kelola informasi wisata</span></span>
                </a>
            </div>
            <p class="rd-search-empty" id="dashboard-service-empty" role="status">Layanan yang cocok tidak ditemukan.</p>
        </section>
    </main>

    <script>
        (() => {
            const search = document.getElementById('dashboard-service-search');
            const serviceCards = Array.from(document.querySelectorAll('[data-service-search]'));
            const emptyMessage = document.getElementById('dashboard-service-empty');

            if (!search || !emptyMessage) return;

            search.addEventListener('input', () => {
                const query = search.value.trim().toLocaleLowerCase('id');
                let visibleCount = 0;

                serviceCards.forEach((card) => {
                    const matches = card.dataset.serviceSearch.includes(query);
                    card.hidden = !matches;
                    if (matches) visibleCount += 1;
                });

                emptyMessage.style.display = visibleCount === 0 ? 'block' : 'none';
            });
        })();
    </script>
</x-app-layout>
