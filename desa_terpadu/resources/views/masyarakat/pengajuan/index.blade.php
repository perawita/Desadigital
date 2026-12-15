<x-app-layout>
    <x-slot name="header">Pengajuan Surat</x-slot>

    <style>
        .citizen-submissions { --cs-green:#166534; --cs-deep:#0f4c2a; color:#172331; }
        .cs-hero { position:relative; isolation:isolate; display:flex; align-items:center; min-height:116px; overflow:hidden; padding:22px 24px; border-radius:16px; background:var(--cs-deep); box-shadow:0 8px 20px rgba(15,76,42,.13); }
        .cs-hero::before { position:absolute; z-index:-1; inset:0; content:""; background:linear-gradient(90deg,rgba(15,76,42,.97) 0%,rgba(15,76,42,.88) 45%,rgba(15,76,42,.28) 100%),var(--cs-hero-image) center 53%/cover no-repeat; }
        .cs-hero-copy { display:flex; align-items:center; gap:16px; }
        .cs-hero-icon { display:grid; width:60px; height:60px; flex:none; place-items:center; border-radius:16px; background:rgba(255,255,255,.17); color:#fff; }
        .cs-hero-icon svg { width:32px; height:32px; }
        .cs-hero h1 { margin:0; color:#fff; font-size:clamp(1.3rem,2.1vw,1.65rem); font-weight:850; letter-spacing:-.03em; line-height:1.2; }
        .cs-hero p { margin:5px 0 0; color:rgba(255,255,255,.82); font-size:.82rem; }
        .cs-alert { display:flex; align-items:flex-start; gap:10px; margin:13px 0 0; padding:12px 14px; border-radius:11px; font-size:.8rem; line-height:1.45; }
        .cs-alert svg { width:18px; height:18px; flex:none; }
        .cs-layout { display:grid; grid-template-columns:minmax(285px,.82fr) minmax(0,1.58fr); gap:14px; margin-top:14px; align-items:start; }
        .cs-column { display:flex; min-width:0; flex-direction:column; gap:13px; }
        .cs-card { min-width:0; overflow:hidden; border:1px solid #e3eaf0; border-radius:15px; background:#fff; box-shadow:0 3px 10px rgba(25,55,85,.045); }
        .cs-card-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:16px 17px 13px; border-bottom:1px solid #edf1f4; }
        .cs-heading-start { display:flex; align-items:center; gap:9px; min-width:0; }
        .cs-heading-icon { display:grid; width:34px; height:34px; flex:none; place-items:center; border-radius:10px; background:#e9f1ff; color:#2d6fce; }
        .cs-heading-icon svg { width:19px; height:19px; }
        .cs-card-heading h2 { margin:0; color:#17263a; font-size:.94rem; font-weight:850; line-height:1.3; }
        .cs-card-heading p { margin:4px 0 0; color:#788591; font-size:.72rem; }
        .cs-apply-body { padding:15px 16px 17px; }
        .cs-apply-intro { margin:0 0 15px; color:#607184; font-size:.78rem; line-height:1.5; }
        .cs-resident-summary { margin:0 0 15px; padding:12px; border:1px solid #dcebe1; border-radius:12px; background:#f7fbf8; }
        .cs-resident-head { display:flex; align-items:flex-start; justify-content:space-between; gap:8px; margin-bottom:10px; }
        .cs-resident-head h3 { margin:0; color:#244a35; font-size:.78rem; font-weight:850; }
        .cs-resident-head p { margin:4px 0 0; color:#6b7b70; font-size:.67rem; line-height:1.4; }
        .cs-resident-link { flex:none; color:#267544; font-size:.66rem; font-weight:800; text-decoration:underline; text-underline-offset:2px; }
        .cs-resident-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px 10px; margin:0; }
        .cs-resident-item { min-width:0; }
        .cs-resident-item dt { color:#718075; font-size:.62rem; font-weight:700; }
        .cs-resident-item dd { margin:3px 0 0; color:#273a2e; font-size:.69rem; font-weight:750; line-height:1.4; overflow-wrap:anywhere; }
        .cs-resident-address { grid-column:1 / -1; }
        .cs-label { display:block; margin-bottom:7px; color:#344659; font-size:.75rem; font-weight:800; }
        .cs-required { color:#b42318; }
        .cs-select { display:block; width:100%; min-height:44px; padding:9px 36px 9px 12px; border:1px solid #d5dfe8; border-radius:10px; background-color:#fff; color:#25374b; font:inherit; font-size:.8rem; }
        .cs-select:focus { border-color:#4b88cc; outline:3px solid rgba(47,111,196,.13); }
        .cs-help { margin:6px 0 0; color:#7a8794; font-size:.68rem; line-height:1.45; }
        .cs-preview-card-body { padding:14px 16px 16px; }
        .cs-preview-card-status { margin:0; color:#6f7e8d; font-size:.72rem; line-height:1.5; }
        .cs-letter-inline { margin-top:12px; }
        .cs-letter-scroll[hidden] { display:none; }
        .cs-letter-scroll { max-height:760px; overflow:auto; padding:8px; }
        .cs-letter-paper { width:min(100%,760px); min-height:650px; margin:0 auto; padding:42px 48px; background:#fff; color:#111827; box-shadow:0 4px 18px rgba(15,23,42,.12); font-family:"Times New Roman",serif; font-size:10pt; line-height:1.75; }
        .cs-letter-kop { margin-bottom:18px; padding-bottom:12px; border-bottom:3px solid #111; color:#111; text-align:center; }
        .cs-letter-kop p { margin:0; }
        .cs-letter-kop p:first-child { font-size:11.5pt; font-weight:700; letter-spacing:.04em; }
        .cs-letter-kop p:nth-child(2) { font-size:11pt; font-weight:700; }
        .cs-letter-kop p:nth-child(3) { margin-top:2px; font-size:14pt; font-weight:700; text-transform:uppercase; }
        .cs-letter-kop p:nth-child(4) { margin-top:5px; color:#444; font-size:8pt; }
        .cs-letter-title { margin:16px 0 20px; text-align:center; }
        .cs-letter-title h3 { margin:0; color:#111; font-size:12pt; font-weight:700; text-decoration:underline; text-transform:uppercase; }
        .cs-letter-number { margin-top:5px; color:#555; font-size:9pt; }
        .cs-letter-body { color:#111; text-align:justify; }
        .cs-letter-body p { margin:8px 0; }
        .cs-letter-body table { width:100%; margin:12px 0; border-collapse:collapse; text-align:left; }
        .cs-letter-body td, .cs-letter-body th { padding:3px 5px; vertical-align:top; }
        .cs-letter-signature { display:flex; justify-content:flex-end; margin-top:22px; }
        .cs-letter-signature > div { min-width:200px; text-align:center; }
        .cs-letter-signature p { margin:0; }
        .cs-letter-signature-name { display:inline-block; margin-top:70px !important; border-bottom:1px solid #111; font-weight:700; }
        .cs-letter-footnote { margin:0; padding:10px 18px; border-top:1px solid #e2e8ef; background:#fff; color:#718091; font-size:.68rem; line-height:1.45; }
        .cs-requirements { margin:15px 0 0; }
        .cs-requirements ul { margin:0; padding:0; list-style:none; }
        .cs-requirements h3 { display:flex; align-items:center; gap:8px; margin:0 0 10px; color:#31465a; font-size:.78rem; font-weight:850; }
        .cs-requirements h3 svg { width:17px; height:17px; color:#287548; }
        .cs-requirements li { display:flex; align-items:flex-start; gap:8px; margin-top:8px; color:#5f7081; font-size:.72rem; line-height:1.45; }
        .cs-template-requirements { margin-top:13px; padding-top:11px; border-top:1px solid #e8edf1; }
        .cs-template-requirements h4 { margin:0; color:#31465a; font-size:.72rem; font-weight:850; }
        .cs-template-status { margin:6px 0 0; color:#718091; font-size:.68rem; line-height:1.45; }
        .cs-template-status[data-state="error"] { color:#a43d37; }
        .cs-template-list { margin:7px 0 0 !important; padding:0 !important; list-style:none; }
        .cs-template-list li { display:flex; gap:8px; margin-top:6px; color:#5f7081; font-size:.7rem; line-height:1.45; }
        .cs-template-list li::before { width:7px; height:7px; flex:none; margin:5px 1px 0 4px; border-radius:50%; background:#2a8150; content:""; }
        .cs-requirement-note { margin:9px 0 0; color:#728092; font-size:.65rem; line-height:1.45; }
        .cs-check { display:grid; width:16px; height:16px; flex:none; place-items:center; margin-top:1px; border-radius:50%; background:#e4f5ea; color:#22834b; }
        .cs-check svg { width:11px; height:11px; }
        .cs-submit { display:flex; width:100%; min-height:44px; align-items:center; justify-content:space-between; gap:10px; margin-top:17px; padding:0 14px; border:0; border-radius:10px; background:linear-gradient(100deg,#116536,#24874c); color:#fff; cursor:pointer; font:inherit; font-size:.78rem; font-weight:850; box-shadow:0 5px 12px rgba(22,101,52,.15); transition:filter .15s ease,transform .15s ease; }
        .cs-submit:hover { filter:brightness(1.06); transform:translateY(-1px); }
        .cs-submit:focus-visible { outline:3px solid #a9deb8; outline-offset:3px; }
        .cs-submit:disabled { cursor:not-allowed; filter:grayscale(.4); opacity:.55; transform:none; }
        .cs-submit span { display:flex; align-items:center; gap:8px; }
        .cs-submit svg { width:17px; height:17px; }
        .cs-unlinked { padding:18px 16px; border:1px solid #f0dfb6; border-radius:12px; background:#fff9e9; color:#76591e; }
        .cs-unlinked strong { display:block; font-size:.8rem; }
        .cs-unlinked p { margin:6px 0 0; font-size:.72rem; line-height:1.5; }
        .cs-unlinked a { display:inline-flex; margin-top:11px; color:#17643a; font-size:.72rem; font-weight:800; text-decoration:underline; text-underline-offset:2px; }
        .cs-history-head { align-items:center; }
        .cs-link { display:inline-flex; align-items:center; gap:5px; flex:none; color:#267544; font-size:.71rem; font-weight:800; text-decoration:none; }
        .cs-link:hover { text-decoration:underline; text-underline-offset:3px; }
        .cs-link svg { width:14px; height:14px; }
        .cs-recent-list { padding:0 16px; }
        .cs-request-row { display:grid; grid-template-columns:42px minmax(0,1fr) auto auto; align-items:center; gap:11px; padding:11px 0; border-bottom:1px solid #edf1f4; }
        .cs-request-row:last-child { border-bottom:0; }
        .cs-request-icon { display:grid; width:42px; height:42px; place-items:center; border-radius:50%; background:#e9f2ff; color:#3475c8; }
        .cs-request-icon svg { width:20px; height:20px; }
        .cs-request-icon-approved { background:#e6f6ec; color:#27814c; }
        .cs-request-icon-waiting { background:#fff2df; color:#ba7516; }
        .cs-request-icon-fix { background:#fff1e8; color:#b95c1d; }
        .cs-request-copy { min-width:0; }
        .cs-request-copy strong { display:block; overflow:hidden; color:#26384d; font-size:.78rem; font-weight:850; text-overflow:ellipsis; white-space:nowrap; }
        .cs-request-copy time { display:block; margin-top:4px; color:#778594; font-size:.68rem; }
        .cs-status-pill { display:inline-flex; align-items:center; justify-content:center; gap:5px; padding:5px 9px; border-radius:999px; background:#eaf2ff; color:#2d68b1; font-size:.66rem; font-weight:800; white-space:nowrap; }
        .cs-status-pill::before { width:6px; height:6px; border-radius:50%; background:currentColor; content:""; }
        .cs-status-approved { background:#e8f6ec; color:#267544; }
        .cs-status-waiting { background:#fff3df; color:#9a6517; }
        .cs-status-fix { background:#fff0e7; color:#a9531c; }
        .cs-status-rejected { background:#fff0ef; color:#a43d37; }
        .cs-row-actions { display:flex; align-items:center; gap:6px; }
        .cs-action-link { display:inline-flex; min-height:32px; align-items:center; justify-content:center; gap:5px; padding:0 9px; border:1px solid #cfddf1; border-radius:9px; background:#fff; color:#2d68b1; font-size:.67rem; font-weight:800; text-decoration:none; white-space:nowrap; }
        .cs-action-link:hover { background:#f3f7ff; }
        .cs-action-link svg { width:14px; height:14px; }
        .cs-empty { margin:14px 16px 16px; padding:17px; border-radius:11px; background:#f6f8fa; color:#718091; font-size:.75rem; line-height:1.5; }
        .cs-all-history { margin:0 16px 15px; border-top:1px solid #edf1f4; }
        .cs-all-history summary { display:flex; align-items:center; justify-content:space-between; gap:8px; padding:11px 0 0; color:#2c7145; cursor:pointer; font-size:.72rem; font-weight:850; list-style:none; }
        .cs-all-history summary::-webkit-details-marker { display:none; }
        .cs-all-history summary::after { content:"＋"; font-size:.82rem; }
        .cs-all-history[open] summary::after { content:"−"; }
        .cs-full-list { display:flex; flex-direction:column; gap:0; margin-top:8px; }
        .cs-full-row { display:grid; grid-template-columns:minmax(0,1fr) auto; gap:8px; padding:10px 0; border-top:1px solid #edf1f4; }
        .cs-full-row strong { display:block; color:#33465b; font-size:.73rem; font-weight:800; }
        .cs-full-row time { display:block; margin-top:4px; color:#788695; font-size:.65rem; }
        .cs-full-row p { margin:5px 0 0; color:#9a4a42; font-size:.66rem; line-height:1.4; }
        .cs-full-actions { display:flex; align-items:flex-start; flex-wrap:wrap; justify-content:flex-end; gap:5px; }
        .cs-full-action { display:inline-flex; align-items:center; min-height:28px; padding:0 8px; border:1px solid #d8e1e9; border-radius:8px; color:#426078; font-size:.63rem; font-weight:800; text-decoration:none; white-space:nowrap; }
        .cs-full-action:hover { background:#f7f9fb; }
        .cs-pagination { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; padding:10px 0 0; border-top:1px solid #edf1f4; color:#788695; font-size:.68rem; }
        .cs-pagination nav { margin-left:auto; }
        .cs-process-body { padding:19px 15px 14px; }
        .cs-process { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); margin:0; padding:0; list-style:none; }
        .cs-step { position:relative; min-width:0; text-align:center; }
        .cs-step:not(:last-child)::after { position:absolute; top:15px; left:calc(50% + 17px); width:calc(100% - 34px); height:2px; background:#e1e7ee; content:""; }
        .cs-step.is-done:not(:last-child)::after { background:linear-gradient(90deg,#2c9b5b,#7ecba0); }
        .cs-step-node { position:relative; z-index:1; display:grid; width:32px; height:32px; margin:0 auto 8px; place-items:center; border:3px solid #e2e8ef; border-radius:50%; background:#f7f9fb; color:#7a8898; }
        .cs-step-node svg { width:16px; height:16px; }
        .cs-step.is-done .cs-step-node { border-color:#bfe8ce; background:#16834b; color:#fff; }
        .cs-step.is-active .cs-step-node { border-color:#cbdfff; background:#fff; color:#3477d1; box-shadow:0 0 0 3px #edf4ff; }
        .cs-step.is-warning .cs-step-node { border-color:#f2d89e; background:#fff8e8; color:#b7791f; }
        .cs-step.is-danger .cs-step-node { border-color:#f0cbc8; background:#fff3f2; color:#bd4840; }
        .cs-step-title { display:block; color:#384b60; font-size:.68rem; font-weight:850; line-height:1.35; }
        .cs-step-caption { display:block; margin-top:4px; color:#7e8b99; font-size:.63rem; line-height:1.35; }
        .cs-step.is-active .cs-step-title { color:#2e67ad; }
        .cs-step.is-warning .cs-step-title { color:#916417; }
        .cs-step.is-danger .cs-step-title { color:#a44039; }
        .cs-process-empty { margin:0 16px 15px; padding:10px 12px; border-radius:10px; background:#f6f8fa; color:#6f7e8d; font-size:.7rem; line-height:1.45; }
        .cs-important { display:flex; align-items:center; gap:11px; margin-top:14px; padding:14px 16px; border:1px solid #dce9fa; border-radius:14px; background:linear-gradient(110deg,#edf5ff,#e7f0ff); }
        .cs-important-icon { display:grid; width:38px; height:38px; flex:none; place-items:center; border-radius:50%; background:#d8e9ff; color:#3474c3; }
        .cs-important-icon svg { width:20px; height:20px; }
        .cs-important h2 { margin:0; color:#2c4d74; font-size:.78rem; font-weight:850; }
        .cs-important p { margin:4px 0 0; color:#58708c; font-size:.69rem; line-height:1.45; }
        @media (max-width: 1050px) {
            .cs-layout { grid-template-columns:minmax(260px,.78fr) minmax(0,1.22fr); gap:11px; }
            .cs-request-row { grid-template-columns:38px minmax(0,1fr) auto; gap:9px; }
            .cs-request-icon { width:38px; height:38px; }
            .cs-row-actions { grid-column:2 / -1; justify-content:flex-end; }
        }
        @media (max-width: 760px) {
            .cs-layout { grid-template-columns:1fr; }
            .cs-right-column { display:grid; grid-template-columns:1fr; }
            .cs-important { align-items:flex-start; }
        }
        @media (max-width: 520px) {
            .cs-hero { min-height:105px; padding:18px; }
            .cs-hero-copy { align-items:flex-start; gap:12px; }
            .cs-hero-icon { width:48px; height:48px; border-radius:12px; }
            .cs-hero-icon svg { width:25px; height:25px; }
            .cs-hero p { max-width:260px; font-size:.74rem; line-height:1.45; }
            .cs-card-heading { padding:14px; }
            .cs-apply-body { padding:14px; }
            .cs-request-row { grid-template-columns:38px minmax(0,1fr) auto; gap:8px; }
            .cs-request-copy strong { max-width:190px; }
            .cs-request-row > .cs-status-pill { grid-column:2; justify-self:start; }
            .cs-row-actions { grid-column:3; grid-row:1 / span 2; }
            .cs-action-link { padding:0 7px; }
            .cs-process-body { overflow-x:auto; padding:17px 12px 13px; }
            .cs-process { min-width:460px; }
            .cs-full-row { grid-template-columns:1fr; }
            .cs-full-actions { justify-content:flex-start; }
            .cs-pagination { align-items:flex-start; flex-direction:column; }
            .cs-pagination nav { margin-left:0; }
            .cs-letter-scroll { max-height:620px; padding:4px; }
            .cs-letter-paper { min-height:560px; padding:26px 18px; font-size:9pt; }
            .cs-letter-kop p:first-child { font-size:10pt; }
            .cs-letter-kop p:nth-child(2) { font-size:9.5pt; }
            .cs-letter-kop p:nth-child(3) { font-size:12pt; }
            .cs-letter-footnote { padding:10px 14px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .cs-submit { transition:none; }
            .cs-submit:hover { transform:none; }
        }
    </style>

    @php
        $latestApplication = $recentApplications->first();
        $latestStatus = $latestApplication?->status;
        $verificationStep = match($latestStatus) {
            'Menunggu' => 'active',
            'Menunggu Kades', 'Disetujui' => 'done',
            'Perbaikan' => 'warning',
            'Ditolak' => 'danger',
            default => 'upcoming',
        };
        $approvalStep = match($latestStatus) {
            'Menunggu Kades' => 'active',
            'Disetujui' => 'done',
            'Ditolak', 'Perbaikan' => 'skipped',
            default => 'upcoming',
        };
        $letterStep = $latestStatus === 'Disetujui'
            ? ($latestApplication?->surat ? 'done' : 'active')
            : (in_array($latestStatus, ['Ditolak', 'Perbaikan'], true) ? 'skipped' : 'upcoming');
        $processSteps = [
            ['title' => 'Pengajuan dibuat', 'state' => $latestApplication ? 'done' : 'upcoming'],
            ['title' => 'Verifikasi petugas', 'state' => $verificationStep],
            ['title' => 'Persetujuan Kepala Desa', 'state' => $approvalStep],
            ['title' => 'Surat diterbitkan', 'state' => $letterStep],
        ];
    @endphp

    <div class="citizen-submissions">
        <section class="cs-hero" style="--cs-hero-image:url('{{ asset('images/hero/kantor-desa-eksterior.jpg') }}')" aria-labelledby="submissions-title">
            <div class="cs-hero-copy">
                <span class="cs-hero-icon" aria-hidden="true">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="m15.5 18 1.5 1.5 3-3"/></svg>
                </span>
                <div>
                    <h1 id="submissions-title">Pengajuan Surat</h1>
                    <p>Ajukan surat keterangan yang Anda butuhkan dengan mudah dan cepat.</p>
                </div>
            </div>
        </section>

        @if(session('success'))
            <div class="alert-success cs-alert" role="status">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="m5 12 4 4L19 6"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert-error cs-alert" role="alert">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                {{ session('error') }}
            </div>
        @endif

        <div class="cs-layout">
            <section class="cs-card" aria-labelledby="new-application-title">
                <div class="cs-card-heading">
                    <div class="cs-heading-start">
                        <span class="cs-heading-icon" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 11 18-8-8 18-2-8-8-2Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m11 13 5-5"/></svg>
                        </span>
                        <div>
                            <h2 id="new-application-title">Ajukan Surat Baru</h2>
                            <p>Pilih jenis surat untuk memulai</p>
                        </div>
                    </div>
                </div>

                <div class="cs-apply-body">
                    @if($penduduk)
                        <section class="cs-resident-summary" aria-labelledby="resident-summary-title">
                            <div class="cs-resident-head">
                                <div>
                                    <h3 id="resident-summary-title">Data diri warga</h3>
                                    <p>Diambil dari data kependudukan yang tertaut ke akun ini.</p>
                                </div>
                                <a class="cs-resident-link" href="{{ route('warga.profil.index') }}">Periksa profil</a>
                            </div>
                            <dl class="cs-resident-grid">
                                <div class="cs-resident-item">
                                    <dt>Nama lengkap</dt>
                                    <dd>{{ $penduduk->nama ?: 'Belum tercatat' }}</dd>
                                </div>
                                <div class="cs-resident-item">
                                    <dt>NIK</dt>
                                    <dd>{{ $penduduk->no_nik ?: 'Belum tercatat' }}</dd>
                                </div>
                                <div class="cs-resident-item">
                                    <dt>Nomor KK</dt>
                                    <dd>{{ $penduduk->no_kk ?: 'Belum tercatat' }}</dd>
                                </div>
                                <div class="cs-resident-item">
                                    <dt>Tempat, tanggal lahir</dt>
                                    <dd>{{ $penduduk->tempat_lahir ?: 'Belum tercatat' }}{{ $penduduk->tgl_lahir ? ', ' . $penduduk->tgl_lahir->translatedFormat('d F Y') : '' }}</dd>
                                </div>
                                <div class="cs-resident-item">
                                    <dt>Jenis kelamin</dt>
                                    <dd>{{ $penduduk->jenis_kelamin ?: 'Belum tercatat' }}</dd>
                                </div>
                                <div class="cs-resident-item">
                                    <dt>Agama</dt>
                                    <dd>{{ $penduduk->agama ?: 'Belum tercatat' }}</dd>
                                </div>
                                <div class="cs-resident-item">
                                    <dt>Status perkawinan</dt>
                                    <dd>{{ $penduduk->status_perkawinan ?: 'Belum tercatat' }}</dd>
                                </div>
                                <div class="cs-resident-item">
                                    <dt>Pekerjaan</dt>
                                    <dd>{{ $penduduk->pekerjaan ?: 'Belum tercatat' }}</dd>
                                </div>
                                <div class="cs-resident-item cs-resident-address">
                                    <dt>Alamat</dt>
                                    <dd>{{ $penduduk->alamat_lengkap !== '-' ? $penduduk->alamat_lengkap : 'Belum tercatat' }}</dd>
                                </div>
                            </dl>
                        </section>
                        <p class="cs-apply-intro">Pilih layanan yang dibutuhkan. Anda akan melanjutkan ke formulir untuk memeriksa data dan melengkapi persyaratan.</p>
                        @if($jenisSurats->isNotEmpty())
                            <form method="GET" action="{{ route('pengajuan.create') }}">
                                <label class="cs-label" for="jenis-surat-pilihan">Jenis surat <span class="cs-required" aria-hidden="true">*</span></label>
                                <select class="cs-select" id="jenis-surat-pilihan" name="jenis_surat_id" required>
                                    <option value="">Pilih jenis surat</option>
                                    @foreach($jenisSurats as $jenisSurat)
                                        <option value="{{ $jenisSurat->id_jenis_surat }}">{{ $jenisSurat->nama_surat }}</option>
                                    @endforeach
                                </select>
                                <p class="cs-help">Pilihan ini akan diteruskan ke formulir pengajuan.</p>

                                <section class="cs-requirements" aria-labelledby="before-submission-title">
                                    <h3>
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14"/></svg>
                                        <span id="before-submission-title">Sebelum mengajukan</span>
                                    </h3>
                                    <ul>
                                        <li><span class="cs-check" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.8" d="m4 8 3 3 6-6"/></svg></span>Pastikan data diri dan Nomor KK di atas sudah benar. Perubahan data warga dapat diajukan melalui halaman Profil &amp; KK.</li>
                                        <li><span class="cs-check" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.8" d="m4 8 3 3 6-6"/></svg></span>Isi keperluan surat dengan jelas (minimal 5 karakter) pada formulir berikutnya.</li>
                                        <li><span class="cs-check" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.8" d="m4 8 3 3 6-6"/></svg></span>Siapkan dokumen pendukung dalam format PDF, JPG, JPEG, atau PNG; maksimal 5 MB per berkas.</li>
                                    </ul>
                                    <div class="cs-template-requirements" aria-busy="false">
                                        <h4>Dokumen tambahan sesuai jenis surat</h4>
                                        <p class="cs-template-status" id="surat-requirements-status" role="status" aria-live="polite">Pilih jenis surat untuk melihat dokumen yang perlu disiapkan.</p>
                                        <ul class="cs-template-list" id="surat-requirements-list" aria-label="Dokumen tambahan yang perlu disiapkan" hidden></ul>
                                        <p class="cs-requirement-note">KTP dan KK akan dicocokkan dengan data warga di atas, sehingga tidak perlu diunggah ulang.</p>
                                    </div>
                                </section>

                                <button class="cs-submit" type="submit">
                                    <span>
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m3 11 18-8-8 18-2-8-8-2Z"/></svg>
                                        Ajukan sekarang
                                    </span>
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                </button>
                            </form>
                        @else
                            <p class="cs-empty">Jenis surat belum tersedia. Silakan hubungi petugas desa.</p>
                        @endif
                    @else
                        <div class="cs-unlinked">
                            <strong>Akun belum tertaut dengan data warga</strong>
                            <p>Hubungi Admin Desa untuk menautkan akun dengan NIK sebelum mengajukan surat.</p>
                            <a href="{{ route('warga.profil.index') }}">Lihat profil warga</a>
                        </div>
                    @endif
                </div>
            </section>

            <div class="cs-column cs-right-column">
                <section class="cs-card" aria-labelledby="recent-applications-title">
                    <div class="cs-card-heading cs-history-head">
                        <div class="cs-heading-start">
                            <span class="cs-heading-icon" aria-hidden="true">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12a9 9 0 1 0 2.6-6.4L3 8m0-5v5h5m4-1v5l3 2"/></svg>
                            </span>
                            <div>
                                <h2 id="recent-applications-title">Riwayat Pengajuan Anda</h2>
                                <p>Pengajuan surat terbaru</p>
                            </div>
                        </div>
                        @if($pengajuans->total() > 0)
                            <a class="cs-link" href="#full-application-history">
                                Lihat semua
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </a>
                        @endif
                    </div>

                    @if($recentApplications->isNotEmpty())
                        <div class="cs-recent-list">
                            @foreach($recentApplications as $application)
                                @php
                                    $applicationStatusLabel = match($application->status) {
                                        'Menunggu' => 'Menunggu',
                                        'Menunggu Kades' => 'Diproses',
                                        'Disetujui' => 'Disetujui',
                                        'Perbaikan' => 'Perlu Perbaikan',
                                        'Ditolak' => 'Ditolak',
                                        default => $application->status ?: 'Status belum tersedia',
                                    };
                                    $applicationStatusClass = match($application->status) {
                                        'Disetujui' => 'cs-status-approved',
                                        'Menunggu' => 'cs-status-waiting',
                                        'Perbaikan' => 'cs-status-fix',
                                        'Ditolak' => 'cs-status-rejected',
                                        default => '',
                                    };
                                    $applicationIconClass = match($application->status) {
                                        'Disetujui' => 'cs-request-icon-approved',
                                        'Menunggu' => 'cs-request-icon-waiting',
                                        'Perbaikan' => 'cs-request-icon-fix',
                                        default => '',
                                    };
                                @endphp
                                <article class="cs-request-row">
                                    <span class="cs-request-icon {{ $applicationIconClass }}" aria-hidden="true">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/></svg>
                                    </span>
                                    <span class="cs-request-copy">
                                        <strong title="{{ $application->jenisSurat?->nama_surat ?? 'Pengajuan surat' }}">{{ $application->jenisSurat?->nama_surat ?? 'Pengajuan surat' }}</strong>
                                        <time datetime="{{ $application->tanggal_pengajuan?->toIso8601String() }}">{{ $application->tanggal_pengajuan?->translatedFormat('d F Y · H:i') ?? 'Tanggal tidak tersedia' }}</time>
                                    </span>
                                    <span class="cs-status-pill {{ $applicationStatusClass }}">{{ $applicationStatusLabel }}</span>
                                    <span class="cs-row-actions">
                                        <a class="cs-action-link" href="{{ route('pengajuan.show', $application->id_pengajuan_surat) }}">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5" stroke-width="2"/></svg>
                                            Detail
                                        </a>
                                    </span>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="cs-empty">Belum ada pengajuan surat. Pilih jenis surat di samping untuk memulai pengajuan.</p>
                    @endif

                    @if($pengajuans->total() > 0)
                        <details class="cs-all-history" id="full-application-history" @if(request()->has('page')) open @endif>
                            <summary>Lihat riwayat lengkap ({{ $pengajuans->total() }} pengajuan)</summary>
                            <div class="cs-full-list">
                                @foreach($pengajuans as $application)
                                    @php
                                        $fullStatusLabel = match($application->status) {
                                            'Menunggu' => 'Menunggu',
                                            'Menunggu Kades' => 'Diproses',
                                            'Disetujui' => 'Disetujui',
                                            'Perbaikan' => 'Perlu Perbaikan',
                                            'Ditolak' => 'Ditolak',
                                            default => $application->status ?: 'Status belum tersedia',
                                        };
                                        $fullStatusClass = match($application->status) {
                                            'Disetujui' => 'cs-status-approved',
                                            'Menunggu' => 'cs-status-waiting',
                                            'Perbaikan' => 'cs-status-fix',
                                            'Ditolak' => 'cs-status-rejected',
                                            default => '',
                                        };
                                    @endphp
                                    <article class="cs-full-row">
                                        <div>
                                            <strong>{{ $application->jenisSurat?->nama_surat ?? 'Pengajuan surat' }}</strong>
                                            <time datetime="{{ $application->tanggal_pengajuan?->toIso8601String() }}">{{ $application->tanggal_pengajuan?->translatedFormat('d F Y, H:i') ?? 'Tanggal tidak tersedia' }}</time>
                                            @if($application->status === 'Ditolak' && $application->keterangan)
                                                <p>Alasan: {{ \Illuminate\Support\Str::limit($application->keterangan, 90) }}</p>
                                            @endif
                                        </div>
                                        <div class="cs-full-actions">
                                            <span class="cs-status-pill {{ $fullStatusClass }}">{{ $fullStatusLabel }}</span>
                                            <a class="cs-full-action" href="{{ route('pengajuan.show', $application->id_pengajuan_surat) }}">Detail</a>
                                            @if($application->status === 'Perbaikan')
                                                <a class="cs-full-action" href="{{ route('pengajuan.edit', $application->id_pengajuan_surat) }}">Perbaiki</a>
                                            @endif
                                            @if($application->status === 'Disetujui' && $application->surat)
                                                <a class="cs-full-action" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($application->surat->file_pdf) }}" target="_blank" rel="noopener noreferrer">Unduh PDF</a>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            @if($pengajuans->hasPages())
                                <div class="cs-pagination">
                                    <span>Menampilkan {{ $pengajuans->firstItem() }}–{{ $pengajuans->lastItem() }} dari {{ $pengajuans->total() }} pengajuan</span>
                                    {{ $pengajuans->links() }}
                                </div>
                            @endif
                        </details>
                    @endif
                </section>

                <section class="cs-card" aria-labelledby="application-status-title">
                    <div class="cs-card-heading">
                        <div class="cs-heading-start">
                            <span class="cs-heading-icon" aria-hidden="true">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V9m5 10V5m5 14v-7m5 7V3"/></svg>
                            </span>
                            <div>
                                <h2 id="application-status-title">Status Pengajuan</h2>
                                <p>
                                    @if($latestApplication)
                                        {{ $latestApplication->jenisSurat?->nama_surat ?? 'Pengajuan terbaru' }}
                                    @else
                                        Pantau tahapan pengajuan surat
                                    @endif
                                </p>
                            </div>
                        </div>
                        @if($latestApplication)
                            <a class="cs-link" href="{{ route('pengajuan.show', $latestApplication->id_pengajuan_surat) }}">
                                Detail status
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </a>
                        @endif
                    </div>
                    <div class="cs-process-body">
                        <ol class="cs-process" aria-label="Tahapan pengajuan terbaru">
                            @foreach($processSteps as $step)
                                @php
                                    $stepClass = match($step['state']) {
                                        'done' => 'is-done',
                                        'active' => 'is-active',
                                        'warning' => 'is-warning',
                                        'danger' => 'is-danger',
                                        default => '',
                                    };
                                    $stepCaption = match($step['state']) {
                                        'done' => 'Selesai',
                                        'active' => 'Sedang diproses',
                                        'warning' => 'Perlu perbaikan',
                                        'danger' => 'Status akhir',
                                        'skipped' => 'Tidak dilanjutkan',
                                        default => $latestApplication ? 'Menunggu' : 'Belum dimulai',
                                    };
                                @endphp
                                <li class="cs-step {{ $stepClass }}">
                                    <span class="cs-step-node" aria-hidden="true">
                                        @if($step['state'] === 'done')
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m5 12 4 4L19 6"/></svg>
                                        @elseif($step['state'] === 'active' || $step['state'] === 'warning')
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l2.5 1.5"/></svg>
                                        @else
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2"/></svg>
                                        @endif
                                    </span>
                                    <span class="cs-step-title">{{ $step['title'] }}</span>
                                    <span class="cs-step-caption">{{ $stepCaption }}</span>
                                    @if($loop->first && $latestApplication?->tanggal_pengajuan)
                                        <time class="cs-step-caption" datetime="{{ $latestApplication->tanggal_pengajuan->toIso8601String() }}">{{ $latestApplication->tanggal_pengajuan->translatedFormat('d M, H:i') }}</time>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </div>
                    @if(!$latestApplication)
                        <p class="cs-process-empty">Status proses akan tampil setelah Anda mengirim pengajuan surat.</p>
                    @endif
                </section>

                @if($penduduk)
                    <section class="cs-card" aria-labelledby="letter-preview-card-title">
                        <div class="cs-card-heading">
                            <div class="cs-heading-start">
                                <span class="cs-heading-icon" aria-hidden="true">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/></svg>
                                </span>
                                <div>
                                    <h2 id="letter-preview-card-title">Preview Surat</h2>
                                    <p>Pratinjau template dengan data warga tertaut</p>
                                </div>
                            </div>
                        </div>
                        <div class="cs-preview-card-body">
                            <p class="cs-preview-card-status" id="surat-preview-card-status" role="status" aria-live="polite">Pilih jenis surat untuk menampilkan preview.</p>
                            <div class="cs-letter-inline" id="surat-preview-inline">
                                <p class="cs-preview-card-status" id="surat-preview-subtitle"></p>
                                <div class="cs-letter-scroll" id="surat-preview-paper" hidden>
                                    <article class="cs-letter-paper">
                                        <header class="cs-letter-kop">
                                            <p>{{ $kop->baris_1 }}</p>
                                            <p>{{ $kop->baris_2 }}</p>
                                            <p>{{ $kop->baris_3 }}</p>
                                            <p>{{ $kop->baris_4 }}</p>
                                        </header>
                                        <div class="cs-letter-title">
                                            <h3 id="surat-preview-letter-title"></h3>
                                            <p class="cs-letter-number">Nomor: diterbitkan setelah pengajuan diverifikasi</p>
                                        </div>
                                        <div class="cs-letter-body" id="surat-preview-opening"></div>
                                        <div class="cs-letter-body" id="surat-preview-body"></div>
                                        <div class="cs-letter-body" id="surat-preview-closing"></div>
                                        <footer class="cs-letter-signature">
                                            <div>
                                                <p>Karombo, {{ now()->translatedFormat('d F Y') }}</p>
                                                <p>{{ $ttd->jabatan ?? 'Kepala Desa Karombo' }},</p>
                                                <p class="cs-letter-signature-name">{{ $ttd->nama ?: 'Nama pejabat belum diatur' }}</p>
                                                @if($ttd->nipd)
                                                    <p style="font-size:8.5pt">NIP. {{ $ttd->nipd }}</p>
                                                @endif
                                            </div>
                                        </footer>
                                    </article>
                                </div>
                                <p class="cs-letter-footnote" id="surat-preview-note">Preview belum menjadi surat resmi. Data keperluan dan detail khusus dapat dilengkapi pada formulir pengajuan.</p>
                            </div>
                        </div>
                    </section>
                @endif
            </div>
        </div>

        <aside class="cs-important" aria-labelledby="important-submission-title">
            <span class="cs-important-icon" aria-hidden="true">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 11v2a1 1 0 0 0 1 1h2l5 4V6l-5 4H4a1 1 0 0 0-1 1Zm8-5 8-3v18l-8-3m5-9a4 4 0 0 1 0 6"/></svg>
            </span>
            <div>
                <h2 id="important-submission-title">Informasi penting</h2>
                <p>Pastikan data dan dokumen yang Anda kirim sudah benar. Persyaratan dapat berbeda untuk setiap jenis surat.</p>
            </div>
        </aside>

    </div>

    @if($penduduk)
        <script>
            (() => {
                const suratSelect = document.getElementById('jenis-surat-pilihan');
                const requirementsPanel = document.querySelector('.cs-template-requirements');
                const requirementsStatus = document.getElementById('surat-requirements-status');
                const requirementsList = document.getElementById('surat-requirements-list');
                const previewCardStatus = document.getElementById('surat-preview-card-status');
                const previewPaper = document.getElementById('surat-preview-paper');
                const templateUrl = @json(route('pengajuan.template', ['jenisSuratId' => '__SURAT_ID__']));
                const residentData = @json($residentPreviewData);
                let activeRequest = 0;
                const safeTemplateTags = new Set(['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th', 'ul', 'ol', 'li', 'div', 'span']);
                const blockedTemplateTags = new Set(['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'svg', 'img']);

                if (!suratSelect || !requirementsPanel || !requirementsStatus || !requirementsList || !previewCardStatus || !previewPaper) return;

                function appendSafeTemplateNode(sourceNode, target, values) {
                    if (sourceNode.nodeType === Node.TEXT_NODE) {
                        const text = sourceNode.nodeValue || '';
                        const populatedText = text.replace(/\{\$([a-zA-Z0-9_]+)\}/g, (placeholder, key) => {
                            return Object.prototype.hasOwnProperty.call(values, key) ? String(values[key]) : '[Diisi saat pengajuan]';
                        });
                        target.appendChild(document.createTextNode(populatedText));
                        return;
                    }

                    if (sourceNode.nodeType === Node.DOCUMENT_FRAGMENT_NODE) {
                        Array.from(sourceNode.childNodes).forEach((child) => appendSafeTemplateNode(child, target, values));
                        return;
                    }

                    if (sourceNode.nodeType !== Node.ELEMENT_NODE) return;

                    const tagName = sourceNode.tagName.toLowerCase();
                    if (blockedTemplateTags.has(tagName)) return;

                    if (!safeTemplateTags.has(tagName)) {
                        Array.from(sourceNode.childNodes).forEach((child) => appendSafeTemplateNode(child, target, values));
                        return;
                    }

                    const safeElement = document.createElement(tagName);
                    if (tagName === 'td' || tagName === 'th') {
                        ['colspan', 'rowspan'].forEach((attribute) => {
                            const value = sourceNode.getAttribute(attribute);
                            if (value && /^\d{1,2}$/.test(value)) safeElement.setAttribute(attribute, value);
                        });
                    }
                    Array.from(sourceNode.childNodes).forEach((child) => appendSafeTemplateNode(child, safeElement, values));
                    target.appendChild(safeElement);
                }

                function setSafeTemplateMarkup(target, markup, values) {
                    target.replaceChildren();
                    const parsedTemplate = new DOMParser().parseFromString(markup || '', 'text/html');
                    Array.from(parsedTemplate.body.childNodes).forEach((node) => appendSafeTemplateNode(node, target, values));
                }

                function renderLetterPreview(template) {
                    const values = { ...residentData };
                    const isDeathCertificate = String(template.kode_surat || '').toUpperCase() === 'SKM';
                    if (isDeathCertificate) {
                        ['nama', 'nik', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'alamat'].forEach((key) => {
                            values[key] = 'Diisi pada formulir pengajuan';
                        });
                    }

                    document.getElementById('surat-preview-letter-title').textContent = template.judul_surat || 'Preview surat';
                    document.getElementById('surat-preview-subtitle').textContent = isDeathCertificate
                        ? `Data pemohon diambil dari profil ${residentData.nama}; detail almarhum diisi pada formulir.`
                        : `Pratinjau untuk ${residentData.nama}, menggunakan data warga yang tertaut.`;
                    setSafeTemplateMarkup(document.getElementById('surat-preview-opening'), template.isi_pembuka, values);
                    setSafeTemplateMarkup(document.getElementById('surat-preview-body'), template.isi_surat, values);
                    setSafeTemplateMarkup(document.getElementById('surat-preview-closing'), template.isi_penutup, values);
                }

                suratSelect.addEventListener('change', async () => {
                    const selectedId = suratSelect.value;
                    const requestId = ++activeRequest;
                    previewPaper.hidden = true;
                    document.getElementById('surat-preview-subtitle').textContent = '';

                    requirementsList.replaceChildren();
                    requirementsList.hidden = true;

                    if (!selectedId) {
                        requirementsPanel.setAttribute('aria-busy', 'false');
                        requirementsStatus.removeAttribute('data-state');
                        requirementsStatus.textContent = 'Pilih jenis surat untuk melihat dokumen yang perlu disiapkan.';
                        previewCardStatus.textContent = 'Pilih jenis surat untuk menampilkan preview.';
                        return;
                    }

                    requirementsPanel.setAttribute('aria-busy', 'true');
                    requirementsStatus.removeAttribute('data-state');
                    requirementsStatus.textContent = 'Memuat persyaratan surat...';
                    previewCardStatus.textContent = 'Memuat preview surat...';

                    try {
                        const response = await fetch(templateUrl.replace('__SURAT_ID__', encodeURIComponent(selectedId)), {
                            headers: { Accept: 'application/json' },
                        });
                        if (!response.ok) throw new Error(`Permintaan persyaratan gagal (${response.status}).`);

                        const template = await response.json();
                        if (requestId !== activeRequest || selectedId !== suratSelect.value) return;

                        if (!template.found) {
                            requirementsStatus.dataset.state = 'error';
                            requirementsStatus.textContent = 'Persyaratan khusus belum tersedia. Hubungi petugas desa untuk konfirmasi.';
                            previewCardStatus.textContent = 'Preview belum tersedia untuk jenis surat ini.';
                            document.getElementById('surat-preview-subtitle').textContent = '';
                            return;
                        }

                        if (!template.isi_surat && !template.isi_pembuka && !template.isi_penutup) {
                            previewCardStatus.textContent = 'Isi template preview belum tersedia.';
                            document.getElementById('surat-preview-subtitle').textContent = '';
                        } else {
                            renderLetterPreview(template);
                            previewPaper.hidden = false;
                            previewCardStatus.textContent = `Preview siap: ${template.judul_surat || 'template surat terpilih'}.`;
                        }

                        const requirements = typeof template.persyaratan === 'string'
                            ? template.persyaratan.split(/\r\n|\r|\n/).map((item) => item.trim()).filter(Boolean)
                            : [];

                        if (requirements.length === 0) {
                            requirementsStatus.textContent = 'Tidak ada dokumen tambahan yang perlu diunggah untuk jenis surat ini.';
                            return;
                        }

                        requirements.forEach((requirement) => {
                            const item = document.createElement('li');
                            item.textContent = requirement;
                            requirementsList.append(item);
                        });
                        requirementsList.hidden = false;
                        requirementsStatus.textContent = 'Siapkan dokumen berikut untuk dilampirkan:';
                    } catch (error) {
                        if (requestId !== activeRequest) return;
                        requirementsStatus.dataset.state = 'error';
                        requirementsStatus.textContent = 'Persyaratan belum berhasil dimuat. Coba pilih ulang atau periksa kembali pada formulir berikutnya.';
                        previewCardStatus.textContent = 'Preview gagal dimuat. Coba pilih ulang jenis surat.';
                        document.getElementById('surat-preview-subtitle').textContent = '';
                        console.error('Gagal memuat persyaratan jenis surat.', error);
                    } finally {
                        if (requestId === activeRequest) {
                            requirementsPanel.setAttribute('aria-busy', 'false');
                        }
                    }
                });

                if (suratSelect.value) {
                    suratSelect.dispatchEvent(new Event('change'));
                }
            })();
        </script>
    @endif
</x-app-layout>
