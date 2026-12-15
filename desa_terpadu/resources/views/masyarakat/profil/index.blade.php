<x-app-layout>
    <x-slot name="header">Profil Saya</x-slot>

    <style>
        .resident-profile { --rp-deep:#0f4c2a; --rp-green:#166534; --rp-muted:#68786c; color:#17231b; }
        .rp-alert { display:flex; align-items:flex-start; gap:10px; margin-bottom:16px; padding:12px 15px; border-radius:11px; }
        .rp-alert svg { flex:none; }
        .rp-hero { position:relative; isolation:isolate; display:grid; grid-template-columns:minmax(0,1fr) 260px; gap:22px; min-height:210px; overflow:hidden; padding:24px 26px; border-radius:18px; background:var(--rp-deep); box-shadow:0 10px 24px rgba(15,76,42,.14); }
        .rp-hero::before { position:absolute; z-index:-1; inset:0; content:""; background:linear-gradient(90deg,rgba(15,76,42,.97) 0%,rgba(15,76,42,.88) 54%,rgba(15,76,42,.58) 100%),var(--rp-hero-image) center 52%/cover no-repeat; }
        .rp-identity { display:flex; align-items:center; gap:20px; min-width:0; }
        .rp-avatar { display:grid; width:104px; height:104px; flex:none; place-items:center; border:5px solid rgba(255,255,255,.92); border-radius:50%; background:#dcefe1; color:#14532d; font-size:2rem; font-weight:850; box-shadow:0 3px 12px rgba(0,0,0,.18); }
        .rp-identity-content { min-width:0; }
        .rp-name { margin:0; color:#fff; font-size:clamp(1.35rem,2.2vw,1.9rem); font-weight:850; letter-spacing:-.03em; line-height:1.15; }
        .rp-verified { display:inline-flex; align-items:center; gap:6px; margin-top:10px; padding:5px 10px; border-radius:999px; background:#d7f4df; color:#14532d; font-size:.72rem; font-weight:800; }
        .rp-verified svg { width:14px; height:14px; }
        .rp-verified-warning { background:#fff3ce; color:#79540b; }
        .rp-identity-meta { display:flex; flex-wrap:wrap; gap:12px 18px; margin-top:18px; }
        .rp-meta-item { display:flex; align-items:flex-start; gap:8px; min-width:120px; max-width:260px; color:rgba(255,255,255,.92); }
        .rp-meta-item + .rp-meta-item { padding-left:16px; border-left:1px solid rgba(255,255,255,.35); }
        .rp-meta-item svg { width:18px; height:18px; flex:none; margin-top:1px; color:#d5efdc; }
        .rp-meta-label { display:block; margin-bottom:2px; color:rgba(255,255,255,.72); font-size:.68rem; }
        .rp-meta-value { display:block; font-size:.78rem; font-weight:700; line-height:1.4; overflow-wrap:anywhere; }
        .rp-completeness { align-self:center; padding:17px 18px; border:1px solid rgba(255,255,255,.72); border-radius:14px; background:rgba(255,255,255,.96); box-shadow:0 7px 20px rgba(0,0,0,.09); }
        .rp-completeness-title { margin:0; color:#203329; font-size:.84rem; font-weight:800; }
        .rp-progress-row { display:flex; align-items:center; gap:10px; margin-top:12px; }
        .rp-progress { width:100%; height:10px; overflow:hidden; border-radius:99px; background:#e4ece6; }
        .rp-progress-value { height:100%; border-radius:inherit; background:linear-gradient(90deg,#159447,#36b86a); transition:width .2s ease; }
        .rp-progress-number { flex:none; color:#14532d; font-size:.85rem; font-weight:850; font-variant-numeric:tabular-nums; }
        .rp-completeness-note { display:flex; align-items:center; gap:7px; margin:9px 0 0; color:#52675a; font-size:.73rem; line-height:1.45; }
        .rp-completeness-note svg { width:15px; height:15px; flex:none; color:#178447; }
        .rp-completeness-note-warning { color:#79540b; }
        .rp-completeness-note-warning svg { color:#b7791f; }
        .rp-incomplete { margin-top:14px; padding:14px 17px; border:1px solid #f2d795; border-radius:13px; background:#fff9e9; }
        .rp-incomplete-title { margin:0; color:#775712; font-size:.84rem; font-weight:800; }
        .rp-incomplete-list { display:flex; flex-wrap:wrap; gap:7px; margin:10px 0 0; padding:0; list-style:none; }
        .rp-incomplete-list li { padding:5px 9px; border:1px solid #f1dfb5; border-radius:999px; background:#fff; color:#755c24; font-size:.72rem; }
        .rp-columns { display:grid; grid-template-columns:minmax(0,1.55fr) minmax(280px,.85fr); gap:15px; margin-top:15px; align-items:start; }
        .rp-card { min-width:0; overflow:hidden; border:1px solid #e3ebe5; border-radius:16px; background:#fff; box-shadow:0 3px 10px rgba(15,76,42,.045); }
        .rp-card-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:17px 19px 13px; }
        .rp-heading-start { display:flex; align-items:center; gap:10px; min-width:0; }
        .rp-heading-icon { display:grid; width:34px; height:34px; flex:none; place-items:center; border-radius:10px; background:#eaf6ed; color:#257341; }
        .rp-heading-icon svg { width:19px; height:19px; }
        .rp-card-heading h2 { margin:0; color:#1e3324; font-size:.98rem; font-weight:850; line-height:1.3; }
        .rp-card-heading p { margin:4px 0 0; color:#718075; font-size:.75rem; }
        .rp-kk-badge { flex:none; padding:6px 9px; border-radius:9px; background:#e7f6ec; color:#276b3e; font-size:.69rem; font-weight:800; font-variant-numeric:tabular-nums; }
        .rp-kk-content { padding:0 19px 18px; }
        .rp-family-notice { display:flex; align-items:center; gap:10px; margin-bottom:14px; padding:10px 12px; border-radius:11px; background:#edf5ff; color:#34577c; font-size:.76rem; line-height:1.45; }
        .rp-family-notice svg { width:19px; height:19px; flex:none; color:#3474be; }
        .rp-family-notice-warning { background:#fff7e6; color:#795b1e; }
        .rp-family-notice-warning svg { color:#a87616; }
        .rp-kk-details { margin:0; }
        .rp-kk-row { display:grid; grid-template-columns:minmax(130px,.55fr) minmax(0,1fr); gap:8px; padding:7px 5px; border-bottom:1px solid #edf1ed; font-size:.77rem; line-height:1.4; }
        .rp-kk-row dt { color:#334238; font-weight:700; }
        .rp-kk-colon { width:14px; flex:none; color:#91a096; text-align:center; }
        .rp-kk-row dd { display:flex; min-width:0; gap:8px; margin:0; color:#3e5044; overflow-wrap:anywhere; }
        .rp-family-subheading { display:flex; align-items:center; gap:8px; margin:15px 0 10px; color:#304637; font-size:.82rem; font-weight:850; }
        .rp-family-subheading svg { width:17px; height:17px; color:#31804d; }
        .rp-family-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:9px; }
        .rp-member { min-width:0; padding:12px 8px 11px; border:1px solid #e6ece7; border-radius:12px; background:#fff; text-align:center; }
        .rp-member-avatar { display:grid; width:46px; height:46px; margin:0 auto 8px; place-items:center; border-radius:50%; background:#e5f0ff; color:#235ba0; font-size:1rem; font-weight:850; }
        .rp-member-avatar-1 { background:#fce8e7; color:#9a413c; }
        .rp-member-avatar-2 { background:#e1f4eb; color:#28714a; }
        .rp-member-avatar-3 { background:#f3eafd; color:#704ba2; }
        .rp-member-name { display:block; overflow:hidden; color:#26382c; font-size:.73rem; font-weight:800; line-height:1.35; text-overflow:ellipsis; white-space:nowrap; }
        .rp-member-role { display:inline-block; max-width:100%; margin-top:6px; overflow:hidden; padding:4px 8px; border-radius:999px; background:#edf4ff; color:#35669c; font-size:.64rem; font-weight:750; text-overflow:ellipsis; text-transform:capitalize; white-space:nowrap; }
        .rp-member-role-spouse { background:#fff0ef; color:#9c4a45; }
        .rp-member-role-child { background:#e8f7ef; color:#34734c; }
        .rp-side { display:flex; flex-direction:column; gap:13px; }
        .rp-report-cta { display:flex; align-items:center; gap:13px; min-height:74px; padding:13px 15px; border-radius:14px; background:linear-gradient(110deg,#168047,#39a968); color:#fff; text-decoration:none; box-shadow:0 7px 16px rgba(22,101,52,.16); transition:filter .15s ease,transform .15s ease; }
        .rp-report-cta:hover { filter:brightness(1.04); transform:translateY(-1px); }
        .rp-report-cta:focus-visible { outline:3px solid #a7e8ba; outline-offset:3px; }
        .rp-report-cta-icon { display:grid; width:42px; height:42px; flex:none; place-items:center; border-radius:50%; background:rgba(255,255,255,.2); }
        .rp-report-cta-icon svg { width:21px; height:21px; }
        .rp-report-cta-copy { min-width:0; flex:1; }
        .rp-report-cta-copy strong { display:block; font-size:.84rem; font-weight:850; }
        .rp-report-cta-copy span { display:block; margin-top:4px; color:rgba(255,255,255,.85); font-size:.69rem; line-height:1.4; }
        .rp-report-cta-arrow { flex:none; font-size:1.45rem; line-height:1; }
        .rp-side-card { padding:15px; }
        .rp-side-heading { display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:12px; }
        .rp-side-heading-title { display:flex; align-items:center; gap:8px; margin:0; color:#23382a; font-size:.86rem; font-weight:850; }
        .rp-side-heading-title svg { width:18px; height:18px; color:#297644; }
        .rp-history-link { flex:none; color:#246c3c; font-size:.69rem; font-weight:800; text-decoration:none; }
        .rp-report-state { display:flex; align-items:center; gap:11px; padding:13px 12px; border-radius:12px; background:#e8f7ef; }
        .rp-report-state-icon { display:grid; width:36px; height:36px; flex:none; place-items:center; border-radius:50%; background:#c7efda; color:#18814a; }
        .rp-report-state-icon svg { width:20px; height:20px; }
        .rp-report-state strong { display:block; color:#266340; font-size:.77rem; font-weight:850; }
        .rp-report-state span { display:block; margin-top:3px; color:#587363; font-size:.68rem; line-height:1.4; }
        .rp-report-list { margin:0; padding:0; list-style:none; }
        .rp-report-item { position:relative; display:grid; grid-template-columns:12px minmax(0,1fr) auto; gap:9px; padding:10px 0; border-top:1px solid #edf1ed; }
        .rp-report-item:first-child { border-top:0; }
        .rp-report-dot { width:9px; height:9px; margin-top:4px; border-radius:50%; background:#27834d; box-shadow:0 0 0 3px #e4f4e9; }
        .rp-report-dot-pending { background:#2574c8; box-shadow:0 0 0 3px #e6f0fc; }
        .rp-report-dot-progress { background:#d08a1e; box-shadow:0 0 0 3px #fff3dc; }
        .rp-report-item strong { display:block; color:#334439; font-size:.72rem; font-weight:800; line-height:1.35; }
        .rp-report-item time { display:block; margin-top:3px; color:#77847a; font-size:.66rem; }
        .rp-report-status { align-self:start; padding:4px 7px; border-radius:999px; background:#e6f5eb; color:#34734c; font-size:.62rem; font-weight:800; white-space:nowrap; }
        .rp-report-status-pending { background:#e8f1ff; color:#2c65a4; }
        .rp-report-status-progress { background:#fff3dc; color:#956516; }
        .rp-report-empty { padding:15px 12px; border-radius:11px; background:#f4faf5; color:#557060; font-size:.73rem; line-height:1.5; }
        .rp-form-card { margin-top:15px; }
        .rp-form-card .rp-card-heading { padding-bottom:15px; border-bottom:1px solid #edf1ed; }
        .rp-form { display:flex; flex-direction:column; gap:14px; padding:17px 19px 19px; }
        .rp-form label { display:block; margin-bottom:6px; color:#34443a; font-size:.76rem; font-weight:750; }
        .rp-required { color:#b42318; }
        .rp-input { display:block; width:100%; min-height:42px; padding:9px 11px; border:1px solid #d5dfd7; border-radius:9px; background:#fff; color:#233329; font:inherit; font-size:.81rem; }
        .rp-input:focus { border-color:#438b59; outline:3px solid rgba(22,101,52,.13); }
        textarea.rp-input { min-height:92px; resize:vertical; }
        .rp-input-hint { margin:5px 0 0; color:#78857b; font-size:.68rem; line-height:1.4; }
        .rp-form-row { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
        .rp-form-actions { display:flex; justify-content:flex-end; }
        .rp-unlinked { max-width:720px; margin:24px auto; padding:32px; border:1px solid #e3ebe5; border-radius:16px; background:#fff; text-align:center; }
        .rp-unlinked-icon { display:grid; width:54px; height:54px; margin:0 auto 14px; place-items:center; border-radius:50%; background:#fff3d4; color:#9a6814; }
        .rp-unlinked-icon svg { width:24px; height:24px; }
        .rp-unlinked h2 { margin:0; color:#25362b; font-size:1.1rem; font-weight:850; }
        .rp-unlinked p { max-width:500px; margin:8px auto 0; color:#68776c; font-size:.86rem; line-height:1.55; }
        .rp-unlinked a { display:inline-flex; margin-top:18px; }
        @media (max-width: 1050px) {
            .rp-hero { grid-template-columns:minmax(0,1fr) 230px; padding:21px; }
            .rp-columns { grid-template-columns:minmax(0,1.2fr) minmax(260px,.8fr); gap:12px; }
            .rp-family-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }
        }
        @media (max-width: 760px) {
            .rp-hero { grid-template-columns:1fr; gap:16px; }
            .rp-completeness { width:100%; }
            .rp-columns { grid-template-columns:1fr; }
            .rp-side { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); align-items:start; }
            .rp-report-cta { grid-column:1 / -1; }
        }
        @media (max-width: 540px) {
            .rp-hero { padding:18px; border-radius:15px; }
            .rp-identity { align-items:flex-start; gap:13px; }
            .rp-avatar { width:76px; height:76px; border-width:4px; font-size:1.6rem; }
            .rp-identity-meta { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-top:14px; }
            .rp-meta-item { min-width:0; }
            .rp-meta-item + .rp-meta-item { padding-left:0; border-left:0; }
            .rp-meta-item:last-child { grid-column:1 / -1; }
            .rp-columns { margin-top:12px; }
            .rp-card-heading { align-items:flex-start; padding:15px 14px 12px; }
            .rp-kk-content { padding:0 14px 15px; }
            .rp-kk-badge { max-width:120px; overflow:hidden; text-overflow:ellipsis; }
            .rp-kk-row { grid-template-columns:minmax(105px,.55fr) minmax(0,1fr); gap:5px; padding:7px 2px; font-size:.72rem; }
            .rp-family-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .rp-side { grid-template-columns:1fr; }
            .rp-report-cta { grid-column:auto; }
            .rp-side-card { padding:14px; }
            .rp-form { padding:15px 14px; }
            .rp-form-row { grid-template-columns:1fr; }
        }
        @media (prefers-reduced-motion: reduce) {
            .rp-progress-value, .rp-report-cta { transition:none; }
            .rp-report-cta:hover { transform:none; }
        }
    </style>

    <main class="resident-profile">
        @if(session('success'))
            <div class="alert-success rp-alert" role="status">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-error rp-alert" role="alert">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error rp-alert" role="alert">{{ $errors->first() }}</div>
        @endif

        @if(!$penduduk)
            <section class="rp-unlinked" aria-labelledby="profile-unlinked-title">
                <span class="rp-unlinked-icon" aria-hidden="true">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/></svg>
                </span>
                <h2 id="profile-unlinked-title">Data warga belum tertaut</h2>
                <p>Akun Anda belum terhubung dengan data NIK penduduk. Hubungi Admin Desa agar profil dan informasi Kartu Keluarga dapat ditampilkan.</p>
                <a class="btn btn-primary" href="{{ route('warga.info-desa') }}">Lihat Informasi Desa</a>
            </section>
        @else
            @php
                $checksCount = count($kelengkapan['checks']);
                $completeCount = collect($kelengkapan['checks'])->where('ok', true)->count();
                $completionPercent = $checksCount > 0 ? (int) round(($completeCount / $checksCount) * 100) : 0;
                $familyHead = $kelengkapan['family_members']->first(
                    fn ($member) => mb_strtolower(trim((string) $member->status_dalam_keluarga)) === 'kepala keluarga'
                );
                $noKk = (string) $kelengkapan['no_kk'];
                $maskedNoKk = strlen($noKk) === 16 ? substr($noKk, 0, 10) . 'xxxxxx' : ($noKk !== '' ? $noKk : '-');
                $latestReport = $laporans->first();
            @endphp

            <section class="rp-hero" style="--rp-hero-image:url('{{ asset('images/hero/kantor-desa-eksterior.jpg') }}')" aria-labelledby="profile-name">
                <div class="rp-identity">
                    <div class="rp-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($penduduk->nama ?: $user->name, 0, 1)) }}</div>
                    <div class="rp-identity-content">
                        <h1 class="rp-name" id="profile-name">{{ $penduduk->nama }}</h1>
                        @if($kelengkapan['is_complete'])
                            <span class="rp-verified">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m5 12 4 4L19 6"/></svg>
                                Data terverifikasi
                            </span>
                        @else
                            <span class="rp-verified rp-verified-warning">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                Perlu pelengkapan data
                            </span>
                        @endif
                        <div class="rp-identity-meta">
                            <div class="rp-meta-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-5h4m-2-2v4"/></svg>
                                <span><span class="rp-meta-label">NIK</span><span class="rp-meta-value">{{ $penduduk->no_nik ?: '-' }}</span></span>
                            </div>
                            <div class="rp-meta-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M16 3v4M8 3v4M3 10h18"/></svg>
                                <span><span class="rp-meta-label">Tanggal lahir</span><span class="rp-meta-value">{{ $penduduk->tgl_lahir?->translatedFormat('d F Y') ?? '-' }}</span></span>
                            </div>
                            <div class="rp-meta-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5" stroke-width="1.8"/></svg>
                                <span><span class="rp-meta-label">Alamat</span><span class="rp-meta-value">{{ $penduduk->alamat_lengkap }}</span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="rp-completeness" aria-label="Kelengkapan data warga">
                    <h2 class="rp-completeness-title">Kelengkapan Data</h2>
                    <div class="rp-progress-row">
                        <div class="rp-progress" role="progressbar" aria-label="Kelengkapan data" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $completionPercent }}">
                            <div class="rp-progress-value" style="width:{{ $completionPercent }}%"></div>
                        </div>
                        <span class="rp-progress-number">{{ $completionPercent }}%</span>
                    </div>
                    <p class="rp-completeness-note {{ $kelengkapan['is_complete'] ? '' : 'rp-completeness-note-warning' }}">
                        @if($kelengkapan['is_complete'])
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m5 12 4 4L19 6"/></svg>
                            Data Anda sudah lengkap
                        @else
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            {{ count($kelengkapan['missing_fields']) }} bagian perlu diperiksa
                        @endif
                    </p>
                </section>
            </section>

            @if(!$kelengkapan['is_complete'])
                <section class="rp-incomplete" aria-labelledby="missing-data-title">
                    <h2 class="rp-incomplete-title" id="missing-data-title">Data yang perlu dilengkapi</h2>
                    <ul class="rp-incomplete-list">
                        @foreach($kelengkapan['missing_fields'] as $missingField)
                            <li>{{ $missingField['label'] }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <div class="rp-columns">
                <section class="rp-card" aria-labelledby="family-info-title">
                    <div class="rp-card-heading">
                        <div class="rp-heading-start">
                            <span class="rp-heading-icon" aria-hidden="true">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 20v-1.5A4.5 4.5 0 0 1 7.5 14h3a4.5 4.5 0 0 1 4.5 4.5V20M16 5.2a3 3 0 0 1 0 5.6m2 3.4a4.5 4.5 0 0 1 3 4.3V20"/></svg>
                            </span>
                            <div>
                                <h2 id="family-info-title">Informasi Keluarga (KK)</h2>
                                <p>Data keluarga yang tercatat di desa</p>
                            </div>
                        </div>
                        <span class="rp-kk-badge">KK No. {{ $maskedNoKk }}</span>
                    </div>

                    <div class="rp-kk-content">
                        <div class="rp-family-notice {{ $kelengkapan['family_members']->isEmpty() ? 'rp-family-notice-warning' : '' }}" role="status">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 11v5m0-8h.01"/></svg>
                            @if($kelengkapan['family_members']->isNotEmpty())
                                Data keluarga Anda telah terdaftar dalam sistem desa.
                            @else
                                Anggota keluarga belum dapat diverifikasi. Periksa kembali Nomor KK atau kirim laporan.
                            @endif
                        </div>

                        <dl class="rp-kk-details">
                            <div class="rp-kk-row">
                                <dt>Nama Kepala Keluarga</dt>
                                <dd><span class="rp-kk-colon" aria-hidden="true">:</span>{{ $familyHead?->nama ?? 'Belum tercatat' }}</dd>
                            </div>
                            <div class="rp-kk-row">
                                <dt>Nomor KK</dt>
                                <dd><span class="rp-kk-colon" aria-hidden="true">:</span>{{ $maskedNoKk }}</dd>
                            </div>
                            <div class="rp-kk-row">
                                <dt>Alamat</dt>
                                <dd><span class="rp-kk-colon" aria-hidden="true">:</span>{{ $penduduk->alamat_lengkap }}</dd>
                            </div>
                            <div class="rp-kk-row">
                                <dt>Jumlah anggota keluarga</dt>
                                <dd><span class="rp-kk-colon" aria-hidden="true">:</span>{{ $kelengkapan['family_members']->count() }} orang</dd>
                            </div>
                        </dl>

                        <h3 class="rp-family-subheading">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 20v-1a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v1m2-11a3 3 0 0 0 0-6m1 9a4 4 0 0 1 3 4v1"/></svg>
                            Daftar Anggota Keluarga
                        </h3>
                        @if($kelengkapan['family_members']->isNotEmpty())
                            <div class="rp-family-grid">
                                @foreach($kelengkapan['family_members'] as $member)
                                    @php
                                        $memberRole = trim((string) $member->status_dalam_keluarga);
                                        $memberRoleLower = mb_strtolower($memberRole);
                                        $memberRoleLabel = $memberRole !== '' ? ucwords($memberRoleLower) : 'Anggota Keluarga';
                                        $memberRoleClass = str_contains($memberRoleLower, 'istri') || str_contains($memberRoleLower, 'suami')
                                            ? 'rp-member-role-spouse'
                                            : (str_contains($memberRoleLower, 'anak') ? 'rp-member-role-child' : '');
                                    @endphp
                                    <article class="rp-member">
                                        <span class="rp-member-avatar rp-member-avatar-{{ $loop->index % 4 }}" aria-hidden="true">{{ mb_strtoupper(mb_substr($member->nama, 0, 1)) }}</span>
                                        <span class="rp-member-name" title="{{ $member->nama }}">{{ $member->nama }}</span>
                                        <span class="rp-member-role {{ $memberRoleClass }}">{{ $memberRoleLabel }}</span>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="rp-report-empty">Belum ada anggota keluarga yang terdaftar untuk Nomor KK ini.</p>
                        @endif
                    </div>
                </section>

                <aside class="rp-side" aria-label="Laporan dan riwayat data warga">
                    <a class="rp-report-cta" href="#data-report-form">
                        <span class="rp-report-cta-icon" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/></svg>
                        </span>
                        <span class="rp-report-cta-copy">
                            <strong>Laporkan data yang salah</strong>
                            <span>Ajukan koreksi atau pelengkapan data warga</span>
                        </span>
                        <span class="rp-report-cta-arrow" aria-hidden="true">›</span>
                    </a>

                    <section class="rp-card rp-side-card" aria-labelledby="report-status-title">
                        <div class="rp-side-heading">
                            <h2 class="rp-side-heading-title" id="report-status-title">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8.5 12 2.2 2.2 4.8-4.8"/></svg>
                                Status Laporan
                            </h2>
                            <a class="rp-history-link" href="#report-history">Lihat riwayat</a>
                        </div>
                        @if($latestReport)
                            @php
                                $latestReportStatus = match($latestReport->status) {
                                    'menunggu' => 'Menunggu ditinjau',
                                    'diproses' => 'Sedang diproses',
                                    'selesai' => 'Selesai',
                                    default => ucfirst($latestReport->status),
                                };
                                $latestReportDescription = match($latestReport->status) {
                                    'menunggu' => 'Laporan Anda sudah dikirim dan menunggu pemeriksaan petugas.',
                                    'diproses' => 'Petugas sedang meninjau laporan data Anda.',
                                    'selesai' => 'Laporan data Anda telah ditindaklanjuti.',
                                    default => 'Status laporan terakhir Anda.',
                                };
                            @endphp
                            <div class="rp-report-state">
                                <span class="rp-report-state-icon" aria-hidden="true">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m5 12 4 4L19 6"/></svg>
                                </span>
                                <span>
                                    <strong>{{ $latestReportStatus }}</strong>
                                    <span>{{ $latestReportDescription }}</span>
                                </span>
                            </div>
                        @else
                            <div class="rp-report-empty">
                                <strong>{{ $kelengkapan['is_complete'] ? 'Belum ada laporan' : 'Belum ada laporan terkirim' }}</strong><br>
                                {{ $kelengkapan['is_complete'] ? 'Belum ada laporan data warga yang perlu ditinjau.' : 'Anda dapat mengirim laporan jika data perlu diperbaiki.' }}
                            </div>
                        @endif
                    </section>

                    <section class="rp-card rp-side-card" id="report-history" aria-labelledby="report-history-title">
                        <div class="rp-side-heading">
                            <h2 class="rp-side-heading-title" id="report-history-title">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12a9 9 0 1 0 2.6-6.4L3 8m0-5v5h5m4-1v5l3 2"/></svg>
                                Riwayat Laporan Data
                            </h2>
                        </div>
                        @if($laporans->isNotEmpty())
                            <ul class="rp-report-list">
                                @foreach($laporans as $report)
                                    @php
                                        $reportStatusClass = match($report->status) {
                                            'menunggu' => 'rp-report-status-pending',
                                            'diproses' => 'rp-report-status-progress',
                                            default => '',
                                        };
                                        $reportDotClass = match($report->status) {
                                            'menunggu' => 'rp-report-dot-pending',
                                            'diproses' => 'rp-report-dot-progress',
                                            default => '',
                                        };
                                        $reportStatusLabel = match($report->status) {
                                            'menunggu' => 'Menunggu',
                                            'diproses' => 'Diproses',
                                            'selesai' => 'Selesai',
                                            default => ucfirst($report->status),
                                        };
                                    @endphp
                                    <li class="rp-report-item">
                                        <span class="rp-report-dot {{ $reportDotClass }}" aria-hidden="true"></span>
                                        <span>
                                            <strong>{{ \Illuminate\Support\Str::limit($report->catatan_warga ?: 'Laporan pelengkapan data', 58) }}</strong>
                                            <time datetime="{{ $report->created_at?->toIso8601String() }}">{{ $report->created_at?->translatedFormat('d F Y · H:i') ?? 'Tanggal tidak tersedia' }}</time>
                                        </span>
                                        <span class="rp-report-status {{ $reportStatusClass }}">{{ $reportStatusLabel }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="rp-report-empty">Belum ada riwayat laporan data.</p>
                        @endif
                    </section>
                </aside>
            </div>

            <section class="rp-card rp-form-card" id="data-report-form" aria-labelledby="data-report-title">
                <div class="rp-card-heading">
                    <div class="rp-heading-start">
                        <span class="rp-heading-icon" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
                        </span>
                        <div>
                            <h2 id="data-report-title">Ajukan Perbaikan Data</h2>
                            <p>Data usulan dikirim ke petugas untuk ditinjau, tidak langsung mengubah data kependudukan.</p>
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('warga.profil.pelengkapan.store') }}" enctype="multipart/form-data" class="rp-form">
                    @csrf
                    <div>
                        <label for="profile-no-kk">Nomor KK (16 digit) <span class="rp-required" aria-hidden="true">*</span></label>
                        <input id="profile-no-kk" type="text" name="no_kk" maxlength="16" pattern="\d{16}" inputmode="numeric" class="rp-input" value="{{ old('no_kk', $penduduk->no_kk) }}" placeholder="Masukkan 16 digit Nomor KK" required aria-describedby="profile-no-kk-hint">
                        <p class="rp-input-hint" id="profile-no-kk-hint">Digunakan untuk memeriksa anggota keluarga dalam Kartu Keluarga yang sama.</p>
                    </div>
                    <div class="rp-form-row">
                        <div>
                            <label for="profile-address">Usulan alamat lengkap</label>
                            <input id="profile-address" type="text" name="alamat_usulan" maxlength="255" class="rp-input" value="{{ old('alamat_usulan', $penduduk->alamat) }}" placeholder="Dusun / RT / RW">
                        </div>
                        <div>
                            <label for="profile-job">Usulan pekerjaan</label>
                            <input id="profile-job" type="text" name="pekerjaan_usulan" maxlength="120" class="rp-input" value="{{ old('pekerjaan_usulan', $penduduk->pekerjaan) }}" placeholder="Contoh: Petani atau Wiraswasta">
                        </div>
                    </div>
                    <div>
                        <label for="profile-report-note">Keterangan data yang perlu diperbaiki <span class="rp-required" aria-hidden="true">*</span></label>
                        <textarea id="profile-report-note" name="catatan_warga" rows="4" class="rp-input" minlength="5" maxlength="2000" required placeholder="Jelaskan bagian data diri atau anggota keluarga yang belum sesuai...">{{ old('catatan_warga') }}</textarea>
                    </div>
                    <div>
                        <label for="profile-supporting-docs">Dokumen pendukung (opsional)</label>
                        <input id="profile-supporting-docs" type="file" name="dokumen_pendukung[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="rp-input">
                        <p class="rp-input-hint">Format PDF, JPG, atau PNG. Maksimal 5 file, masing-masing 5 MB.</p>
                    </div>
                    <div class="rp-form-actions">
                        <button type="submit" class="btn btn-primary">Kirim Laporan</button>
                    </div>
                </form>
            </section>
        @endif
    </main>
</x-app-layout>
