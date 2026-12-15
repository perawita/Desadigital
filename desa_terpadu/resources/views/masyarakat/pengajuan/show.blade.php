<x-app-layout>
    <x-slot name="header">Detail Pengajuan</x-slot>

    <style>
        .submission-detail { --sd-green:#166534; --sd-deep:#0f4c2a; --sd-muted:#6b7980; color:#172331; }
        .sd-hero { position:relative; isolation:isolate; display:flex; align-items:center; justify-content:space-between; gap:20px; min-height:112px; overflow:hidden; padding:22px 24px; border-radius:16px; background:var(--sd-deep); box-shadow:0 8px 20px rgba(15,76,42,.13); }
        .sd-hero::before { position:absolute; z-index:-1; inset:0; content:""; background:linear-gradient(90deg,rgba(15,76,42,.97) 0%,rgba(15,76,42,.9) 42%,rgba(15,76,42,.4) 100%),var(--sd-hero-image) center 52%/cover no-repeat; }
        .sd-hero-copy { display:flex; align-items:center; gap:16px; min-width:0; }
        .sd-hero-icon { display:grid; width:60px; height:60px; flex:none; place-items:center; border-radius:15px; background:rgba(255,255,255,.17); color:#fff; }
        .sd-hero-icon svg { width:32px; height:32px; }
        .sd-hero h1 { margin:0; color:#fff; font-size:clamp(1.2rem,2vw,1.55rem); font-weight:850; letter-spacing:-.025em; line-height:1.2; }
        .sd-hero p { margin:5px 0 0; color:rgba(255,255,255,.8); font-size:.82rem; }
        .sd-back-link { display:inline-flex; align-items:center; gap:7px; flex:none; padding:9px 13px; border:1px solid rgba(255,255,255,.55); border-radius:999px; background:rgba(255,255,255,.1); color:#fff; font-size:.75rem; font-weight:750; text-decoration:none; transition:background .15s ease; }
        .sd-back-link:hover { background:rgba(255,255,255,.2); }
        .sd-back-link:focus-visible { outline:3px solid #bce7c7; outline-offset:3px; }
        .sd-back-link svg { width:15px; height:15px; }
        .sd-layout { display:grid; grid-template-columns:minmax(0,1.55fr) minmax(290px,.85fr); gap:14px; align-items:start; margin-top:14px; }
        .sd-main-column,.sd-side-column { display:flex; min-width:0; flex-direction:column; gap:13px; }
        .sd-card { min-width:0; overflow:hidden; border:1px solid #e3eaf0; border-radius:15px; background:#fff; box-shadow:0 3px 10px rgba(25,55,85,.045); }
        .sd-card-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:16px 18px 13px; border-bottom:1px solid #edf1f4; }
        .sd-heading-start { display:flex; align-items:center; gap:10px; min-width:0; }
        .sd-heading-icon { display:grid; width:34px; height:34px; flex:none; place-items:center; border-radius:10px; background:#e9f1ff; color:#2d6fce; }
        .sd-heading-icon svg { width:19px; height:19px; }
        .sd-card-heading h2 { margin:0; color:#17263a; font-size:.95rem; font-weight:850; line-height:1.3; }
        .sd-card-heading p { margin:4px 0 0; color:#788591; font-size:.73rem; }
        .sd-date-chip { display:inline-flex; align-items:center; gap:6px; flex:none; padding:6px 9px; border-radius:999px; background:#edf4ff; color:#2b5f9e; font-size:.68rem; font-weight:750; }
        .sd-date-chip svg { width:14px; height:14px; }
        .sd-summary-body { display:grid; grid-template-columns:minmax(0,1fr) 205px; gap:15px; align-items:center; padding:16px 18px 18px; }
        .sd-summary-rows { min-width:0; margin:0; }
        .sd-summary-row { display:grid; grid-template-columns:minmax(115px,.56fr) minmax(0,1fr); gap:8px; padding:7px 0; border-bottom:1px solid #f0f3f5; font-size:.77rem; line-height:1.4; }
        .sd-summary-row:last-child { border-bottom:0; }
        .sd-summary-row dt { color:#506171; font-weight:700; }
        .sd-summary-row dd { display:flex; min-width:0; gap:8px; margin:0; color:#243246; font-weight:700; overflow-wrap:anywhere; }
        .sd-colon { width:10px; flex:none; color:#95a3af; text-align:center; }
        .sd-current-status { position:relative; display:flex; min-height:116px; flex-direction:column; align-items:center; justify-content:center; padding:13px; border:1px solid #ccebd9; border-radius:13px; background:#eaf8f0; text-align:center; }
        .sd-status-symbol { display:grid; width:34px; height:34px; place-items:center; border-radius:50%; background:#1b9654; color:#fff; }
        .sd-status-symbol svg { width:19px; height:19px; }
        .sd-current-label { margin:8px 0 0; color:#557263; font-size:.68rem; font-weight:750; }
        .sd-current-value { margin:2px 0 0; color:#187244; font-size:1.2rem; font-weight:900; line-height:1.2; }
        .sd-current-description { max-width:210px; margin:6px 0 0; color:#587468; font-size:.68rem; line-height:1.45; }
        .sd-current-status-pending { border-color:#d4e4fb; background:#eff6ff; }
        .sd-current-status-pending .sd-status-symbol { background:#3277ce; }
        .sd-current-status-pending .sd-current-value { color:#2b65ac; }
        .sd-current-status-pending .sd-current-description { color:#55708e; }
        .sd-current-status-warning { border-color:#f5dfb3; background:#fff8e9; }
        .sd-current-status-warning .sd-status-symbol { background:#bd7a17; }
        .sd-current-status-warning .sd-current-value { color:#8a5c14; }
        .sd-current-status-warning .sd-current-description { color:#816737; }
        .sd-current-status-danger { border-color:#f1d0cd; background:#fff2f1; }
        .sd-current-status-danger .sd-status-symbol { background:#c3423b; }
        .sd-current-status-danger .sd-current-value { color:#a4352e; }
        .sd-current-status-danger .sd-current-description { color:#895d59; }
        .sd-status-note { margin:0 18px 16px; padding:11px 13px; border-left:3px solid #d88a19; border-radius:0 9px 9px 0; background:#fff8e9; color:#73531c; font-size:.76rem; line-height:1.5; }
        .sd-status-note-danger { border-left-color:#c4453e; background:#fff2f1; color:#8d3732; }
        .sd-status-note strong { display:block; margin-bottom:3px; font-size:.77rem; }
        .sd-inline-action { display:inline-flex; margin-top:8px; color:#875d16; font-weight:800; text-decoration:underline; text-underline-offset:2px; }
        .sd-inline-action-danger { color:#963a34; }
        .sd-process-body { padding:19px 17px 16px; }
        .sd-process { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); margin:0; padding:0; list-style:none; }
        .sd-process-step { position:relative; min-width:0; text-align:center; }
        .sd-process-step:not(:last-child)::after { position:absolute; top:15px; left:calc(50% + 17px); width:calc(100% - 34px); height:2px; background:#e2e8ef; content:""; }
        .sd-process-step.is-done:not(:last-child)::after { background:linear-gradient(90deg,#2c9b5b,#7ecba0); }
        .sd-process-node { position:relative; z-index:1; display:grid; width:32px; height:32px; margin:0 auto 8px; place-items:center; border:3px solid #e2e8ef; border-radius:50%; background:#f7f9fb; color:#748395; }
        .sd-process-node svg { width:16px; height:16px; }
        .sd-process-step.is-done .sd-process-node { border-color:#bfe8ce; background:#16834b; color:#fff; }
        .sd-process-step.is-active .sd-process-node { border-color:#cbdfff; background:#fff; color:#3477d1; box-shadow:0 0 0 3px #edf4ff; }
        .sd-process-step.is-warning .sd-process-node { border-color:#f2d89e; background:#fff8e8; color:#b7791f; }
        .sd-process-step.is-danger .sd-process-node { border-color:#f0cbc8; background:#fff3f2; color:#bd4840; }
        .sd-process-title { display:block; color:#35475a; font-size:.69rem; font-weight:800; line-height:1.35; }
        .sd-process-caption { display:block; margin-top:4px; color:#7b8997; font-size:.65rem; line-height:1.35; }
        .sd-process-step.is-active .sd-process-title { color:#2e67ad; }
        .sd-process-step.is-warning .sd-process-title { color:#916417; }
        .sd-process-step.is-danger .sd-process-title { color:#a44039; }
        .sd-timeline { margin:0; padding:1px 17px 10px; list-style:none; }
        .sd-timeline-item { position:relative; display:grid; grid-template-columns:27px minmax(0,1fr); gap:10px; min-height:77px; }
        .sd-timeline-item:not(:last-child)::before { position:absolute; top:29px; bottom:0; left:13px; width:2px; background:#e4eaf0; content:""; }
        .sd-timeline-item.is-done:not(:last-child)::before { background:#badbc6; }
        .sd-timeline-node { position:relative; z-index:1; display:grid; width:27px; height:27px; place-items:center; border-radius:50%; background:#edf1f5; color:#728295; }
        .sd-timeline-node svg { width:14px; height:14px; }
        .sd-timeline-item.is-done .sd-timeline-node { background:#258650; color:#fff; }
        .sd-timeline-item.is-active .sd-timeline-node { background:#3277ce; color:#fff; box-shadow:0 0 0 4px #eaf2ff; }
        .sd-timeline-item.is-warning .sd-timeline-node { background:#c48622; color:#fff; box-shadow:0 0 0 4px #fff4df; }
        .sd-timeline-item.is-danger .sd-timeline-node { background:#be4840; color:#fff; }
        .sd-timeline-title-row { display:flex; align-items:center; flex-wrap:wrap; gap:7px; }
        .sd-timeline-title { color:#2b3b4e; font-size:.76rem; font-weight:850; line-height:1.35; }
        .sd-timeline-description { margin:4px 0 0; color:#6f7e8e; font-size:.68rem; line-height:1.45; }
        .sd-timeline-date { display:block; margin-top:4px; color:#7d8a98; font-size:.65rem; }
        .sd-timeline-badge { padding:4px 7px; border-radius:999px; background:#edf2f7; color:#637284; font-size:.61rem; font-weight:800; }
        .sd-timeline-item.is-active .sd-timeline-badge { background:#e9f1ff; color:#2f68b2; }
        .sd-timeline-item.is-warning .sd-timeline-badge { background:#fff3db; color:#946317; }
        .sd-timeline-item.is-danger .sd-timeline-badge { background:#fff0ee; color:#a33e36; }
        .sd-document-body { padding:13px 17px 16px; }
        .sd-document-row { display:flex; align-items:center; gap:12px; padding:11px; border:1px solid #edf1f4; border-radius:12px; background:#fbfcfe; }
        .sd-document-icon { display:grid; width:44px; height:44px; flex:none; place-items:center; border-radius:10px; background:#eaf2ff; color:#3674c6; }
        .sd-document-icon svg { width:21px; height:21px; }
        .sd-document-copy { min-width:0; flex:1; }
        .sd-document-name { display:block; overflow:hidden; color:#2d3e51; font-size:.76rem; font-weight:800; text-overflow:ellipsis; white-space:nowrap; }
        .sd-document-type { display:block; margin-top:4px; color:#7a8794; font-size:.65rem; }
        .sd-document-link { display:inline-flex; align-items:center; justify-content:center; gap:6px; min-height:34px; padding:0 11px; border:1px solid #bdd2f0; border-radius:9px; background:#fff; color:#2868bb; font-size:.7rem; font-weight:800; text-decoration:none; white-space:nowrap; }
        .sd-document-link:hover { border-color:#7da9e3; background:#f4f8ff; }
        .sd-document-link svg { width:15px; height:15px; }
        .sd-empty { margin:0; padding:15px; border-radius:10px; background:#f6f8fa; color:#708091; font-size:.75rem; line-height:1.5; }
        .sd-important { position:relative; overflow:hidden; padding:15px; border:1px solid #dce9fa; border-radius:14px; background:linear-gradient(120deg,#edf5ff,#e7f0ff); }
        .sd-important-heading { display:flex; align-items:center; gap:8px; margin:0; color:#27476e; font-size:.82rem; font-weight:850; }
        .sd-important-heading svg { width:18px; height:18px; flex:none; color:#3474c3; }
        .sd-important p { margin:8px 0 0; color:#526a85; font-size:.7rem; line-height:1.55; }
        .sd-full-details { margin-top:13px; }
        .sd-full-details summary { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:14px 17px; color:#2d4155; cursor:pointer; font-size:.8rem; font-weight:800; list-style:none; }
        .sd-full-details summary::-webkit-details-marker { display:none; }
        .sd-full-details summary::after { color:#617487; content:"+"; font-size:1.2rem; line-height:1; }
        .sd-full-details[open] summary::after { content:"−"; }
        .sd-full-details-content { padding:0 17px 16px; border-top:1px solid #edf1f4; }
        .sd-detail-group-title { margin:14px 0 6px; color:#536578; font-size:.72rem; font-weight:850; text-transform:uppercase; letter-spacing:.04em; }
        .sd-detail-row { display:grid; grid-template-columns:minmax(140px,.45fr) minmax(0,1fr); gap:12px; padding:8px 0; border-bottom:1px solid #f0f3f5; font-size:.75rem; line-height:1.45; }
        .sd-detail-row dt { color:#657588; font-weight:700; }
        .sd-detail-row dd { min-width:0; margin:0; color:#304155; overflow-wrap:anywhere; }
        .sd-requirements { display:flex; flex-direction:column; gap:7px; margin:8px 0 0; padding:0; list-style:none; }
        .sd-requirements li { display:flex; align-items:flex-start; gap:8px; color:#46596d; font-size:.74rem; line-height:1.45; }
        .sd-requirements svg { width:15px; height:15px; flex:none; color:#22824b; }
        .sd-letter-card { display:flex; align-items:center; justify-content:space-between; gap:14px; padding:16px 18px; border:1px solid #c9e8d3; border-radius:14px; background:#effaf2; }
        .sd-letter-copy { display:flex; min-width:0; align-items:center; gap:11px; }
        .sd-letter-icon { display:grid; width:39px; height:39px; flex:none; place-items:center; border-radius:11px; background:#18864c; color:#fff; }
        .sd-letter-icon svg { width:20px; height:20px; }
        .sd-letter-copy strong { display:block; color:#216b3d; font-size:.81rem; font-weight:850; }
        .sd-letter-copy span { display:block; margin-top:3px; color:#5f7968; font-size:.68rem; line-height:1.4; }
        .sd-letter-download { display:inline-flex; align-items:center; justify-content:center; gap:7px; min-height:38px; padding:0 12px; border-radius:9px; background:#16834b; color:#fff; font-size:.72rem; font-weight:800; text-decoration:none; white-space:nowrap; }
        .sd-letter-download:hover { background:#116c3e; }
        .sd-letter-download svg { width:15px; height:15px; }
        @media (max-width: 1050px) {
            .sd-layout { grid-template-columns:minmax(0,1.25fr) minmax(270px,.75fr); gap:11px; }
            .sd-summary-body { grid-template-columns:minmax(0,1fr) 175px; gap:11px; padding-right:14px; padding-left:14px; }
        }
        @media (max-width: 760px) {
            .sd-layout { grid-template-columns:1fr; }
            .sd-side-column { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); align-items:start; }
            .sd-side-column .sd-timeline-card { grid-column:1 / -1; }
        }
        @media (max-width: 540px) {
            .sd-hero { align-items:flex-start; flex-direction:column; padding:18px; }
            .sd-hero-copy { align-items:flex-start; gap:12px; }
            .sd-hero-icon { width:48px; height:48px; border-radius:12px; }
            .sd-hero-icon svg { width:26px; height:26px; }
            .sd-hero p { font-size:.75rem; }
            .sd-back-link { align-self:flex-start; }
            .sd-layout { margin-top:11px; }
            .sd-side-column { grid-template-columns:1fr; }
            .sd-side-column .sd-timeline-card { grid-column:auto; }
            .sd-card-heading { align-items:flex-start; flex-direction:column; padding:14px; }
            .sd-date-chip { max-width:100%; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
            .sd-summary-body { grid-template-columns:1fr; padding:13px 14px 14px; }
            .sd-current-status { min-height:0; align-items:flex-start; text-align:left; }
            .sd-current-status > .sd-status-symbol { position:absolute; top:12px; right:12px; margin:0; }
            .sd-current-label { margin-top:0; }
            .sd-current-description { max-width:none; }
            .sd-summary-row { grid-template-columns:minmax(100px,.52fr) minmax(0,1fr); gap:5px; font-size:.73rem; }
            .sd-process-body { overflow-x:auto; padding:17px 12px 14px; }
            .sd-process { min-width:480px; }
            .sd-timeline { padding-right:14px; padding-left:14px; }
            .sd-document-body { padding:12px; }
            .sd-document-row { flex-wrap:wrap; }
            .sd-document-link { margin-left:56px; }
            .sd-detail-row { grid-template-columns:minmax(110px,.45fr) minmax(0,1fr); gap:8px; }
            .sd-letter-card { align-items:flex-start; flex-direction:column; }
            .sd-letter-download { align-self:flex-start; }
        }
        @media (prefers-reduced-motion: reduce) {
            .sd-back-link,.sd-document-link { transition:none; }
        }
    </style>

    @php
        $penduduk = $pengajuan->resolved_penduduk;
        $pemohon = $pengajuan->data_pemohon ?? [];
        $status = $pengajuan->status;
        $jenisSurat = $pengajuan->jenisSurat;
        $tanggalPengajuan = $pengajuan->tanggal_pengajuan;
        $alamatPemohon = $pemohon['alamat'] ?? ($penduduk?->alamat_lengkap ?? '-');
        $namaPemohon = $pemohon['nama'] ?? ($penduduk?->nama ?? '-');
        $tanggalLahirSource = !empty($pemohon['tanggal_lahir'])
            ? $pemohon['tanggal_lahir']
            : $penduduk?->tgl_lahir?->format('Y-m-d');
        $tanggalLahir = $tanggalLahirSource
            ? \Carbon\Carbon::parse($tanggalLahirSource)->translatedFormat('d F Y')
            : '-';
        $statusView = match($status) {
            'Menunggu' => [
                'label' => 'Menunggu',
                'class' => 'sd-current-status-pending',
                'description' => 'Pengajuan Anda menunggu pemeriksaan petugas desa.',
            ],
            'Menunggu Kades' => [
                'label' => 'Diproses',
                'class' => 'sd-current-status-pending',
                'description' => 'Pengajuan telah diteruskan untuk persetujuan Kepala Desa.',
            ],
            'Perbaikan' => [
                'label' => 'Perlu Perbaikan',
                'class' => 'sd-current-status-warning',
                'description' => 'Ada bagian pengajuan yang perlu diperbaiki.',
            ],
            'Disetujui' => [
                'label' => 'Disetujui',
                'class' => '',
                'description' => $pengajuan->surat ? 'Surat Anda telah diterbitkan.' : 'Pengajuan disetujui; surat belum tersedia.',
            ],
            'Ditolak' => [
                'label' => 'Ditolak',
                'class' => 'sd-current-status-danger',
                'description' => 'Pengajuan ini tidak dapat dilanjutkan.',
            ],
            default => [
                'label' => $status ?: 'Status belum tersedia',
                'class' => 'sd-current-status-pending',
                'description' => 'Periksa kembali status pengajuan secara berkala.',
            ],
        };
        $verificationStep = match($status) {
            'Menunggu' => 'active',
            'Perbaikan' => 'warning',
            'Ditolak' => 'danger',
            'Menunggu Kades', 'Disetujui' => 'done',
            default => 'upcoming',
        };
        $approvalStep = match($status) {
            'Menunggu Kades' => 'active',
            'Disetujui' => 'done',
            'Ditolak' => 'skipped',
            default => 'upcoming',
        };
        $letterStep = $status === 'Disetujui'
            ? ($pengajuan->surat ? 'done' : 'active')
            : (in_array($status, ['Ditolak', 'Perbaikan'], true) ? 'skipped' : 'upcoming');
        $timeline = [
            [
                'title' => 'Pengajuan dibuat',
                'description' => 'Pengajuan diterima oleh sistem.',
                'state' => 'done',
                'date' => $tanggalPengajuan,
            ],
            [
                'title' => 'Verifikasi petugas',
                'description' => match($status) {
                    'Menunggu' => 'Menunggu pemeriksaan berkas pengajuan.',
                    'Menunggu Kades' => 'Pemeriksaan petugas telah selesai.',
                    'Perbaikan' => 'Petugas meminta perbaikan data atau berkas.',
                    'Ditolak' => 'Pengajuan berakhir dengan status ditolak.',
                    'Disetujui' => 'Pengajuan telah melewati tahap pemeriksaan.',
                    default => 'Menunggu pembaruan status.',
                },
                'state' => $verificationStep,
                'date' => null,
            ],
            [
                'title' => 'Persetujuan Kepala Desa',
                'description' => match($status) {
                    'Menunggu Kades' => 'Menunggu persetujuan Kepala Desa.',
                    'Disetujui' => 'Persetujuan pengajuan telah diberikan.',
                    'Ditolak' => 'Tahap ini tidak dilanjutkan.',
                    'Perbaikan' => 'Menunggu pengajuan diperbaiki sebelum proses berlanjut.',
                    default => 'Menunggu hasil verifikasi petugas.',
                },
                'state' => $approvalStep,
                'date' => null,
            ],
            [
                'title' => 'Surat diterbitkan',
                'description' => $pengajuan->surat
                    ? 'Surat hasil pengajuan tersedia untuk diunduh.'
                    : ($status === 'Disetujui' ? 'Persetujuan tercatat; dokumen belum tersedia.' : 'Surat tersedia setelah pengajuan disetujui dan diterbitkan.'),
                'state' => $letterStep,
                'date' => null,
            ],
        ];
        $dataRows = [
            'NIK' => $pemohon['nik'] ?? ($penduduk?->no_nik ?? '-'),
            'Nama pemohon' => $namaPemohon,
            'Tempat lahir' => $pemohon['tempat_lahir'] ?? ($penduduk?->tempat_lahir ?? '-'),
            'Tanggal lahir' => $tanggalLahir,
            'Jenis kelamin' => $pemohon['jenis_kelamin'] ?? ($penduduk?->jenis_kelamin ?? '-'),
            'Agama' => $pemohon['agama'] ?? ($penduduk?->agama ?? '-'),
            'Pekerjaan' => $pemohon['pekerjaan'] ?? ($penduduk?->pekerjaan ?? '-'),
            'Alamat' => $alamatPemohon,
            'Keperluan' => $pengajuan->keperluan ?: '-',
            'Tanggal pengajuan' => $tanggalPengajuan?->translatedFormat('d F Y, H:i') ?? 'Tanggal tidak tersedia',
        ];
        $isSuratKematian = $pengajuan->id_jenis_surat == 4 || strtoupper($jenisSurat?->kode_surat ?? '') === 'SKM';
        $dataKematian = [
            'Hari meninggal' => $pemohon['kematian_hari'] ?? '-',
            'Tanggal meninggal' => !empty($pemohon['kematian_tanggal'])
                ? \Carbon\Carbon::parse($pemohon['kematian_tanggal'])->translatedFormat('d F Y')
                : '-',
            'Jam kematian' => $pemohon['kematian_jam'] ?? '-',
            'Tempat meninggal' => $pemohon['kematian_tempat'] ?? '-',
            'Penyebab kematian' => $pemohon['kematian_penyebab'] ?? '-',
            'Nama pelapor' => $pemohon['pelapor_nama'] ?? '-',
            'NIK pelapor' => $pemohon['pelapor_nik'] ?? '-',
            'TTL / umur pelapor' => $pemohon['pelapor_ttl'] ?? '-',
            'Pekerjaan pelapor' => $pemohon['pelapor_pekerjaan'] ?? '-',
            'Alamat pelapor' => $pemohon['pelapor_alamat'] ?? '-',
            'Hubungan pelapor' => $pemohon['pelapor_hubungan'] ?? '-',
        ];
        $requirements = collect(explode("\n", (string) ($jenisSurat?->templateSurat?->persyaratan ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values();
    @endphp

    <div class="submission-detail">
        <section class="sd-hero" style="--sd-hero-image:url('{{ asset('images/hero/kantor-desa-eksterior.jpg') }}')" aria-labelledby="submission-detail-title">
            <div class="sd-hero-copy">
                <span class="sd-hero-icon" aria-hidden="true">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="m15.5 18 1.5 1.5 3-3"/></svg>
                </span>
                <div>
                    <h1 id="submission-detail-title">Detail Pengajuan Surat</h1>
                    <p>Informasi lengkap mengenai pengajuan surat Anda</p>
                </div>
            </div>
            <a class="sd-back-link" href="{{ route('pengajuan.index') }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7-7-7 7-7"/></svg>
                Kembali ke daftar
            </a>
        </section>

        <div class="sd-layout">
            <div class="sd-main-column">
                <section class="sd-card" aria-labelledby="application-info-title">
                    <div class="sd-card-heading">
                        <div class="sd-heading-start">
                            <span class="sd-heading-icon" aria-hidden="true">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/></svg>
                            </span>
                            <div>
                                <h2 id="application-info-title">Informasi Pengajuan</h2>
                                <p>Nomor pengajuan #{{ $pengajuan->id_pengajuan_surat }}</p>
                            </div>
                        </div>
                        @if($tanggalPengajuan)
                            <span class="sd-date-chip">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M16 3v4M8 3v4M3 10h18"/></svg>
                                Diajukan pada {{ $tanggalPengajuan->translatedFormat('d F Y, H:i') }}
                            </span>
                        @endif
                    </div>

                    <div class="sd-summary-body">
                        <dl class="sd-summary-rows">
                            <div class="sd-summary-row">
                                <dt>Jenis surat</dt>
                                <dd><span class="sd-colon" aria-hidden="true">:</span>{{ $jenisSurat?->nama_surat ?? 'Jenis surat tidak tersedia' }}</dd>
                            </div>
                            <div class="sd-summary-row">
                                <dt>Nama pemohon</dt>
                                <dd><span class="sd-colon" aria-hidden="true">:</span>{{ $namaPemohon }}</dd>
                            </div>
                            <div class="sd-summary-row">
                                <dt>Alamat</dt>
                                <dd><span class="sd-colon" aria-hidden="true">:</span>{{ $alamatPemohon }}</dd>
                            </div>
                            <div class="sd-summary-row">
                                <dt>Keperluan</dt>
                                <dd><span class="sd-colon" aria-hidden="true">:</span>{{ $pengajuan->keperluan ?: '-' }}</dd>
                            </div>
                        </dl>

                        <div class="sd-current-status {{ $statusView['class'] }}" aria-label="Status saat ini: {{ $statusView['label'] }}">
                            <span class="sd-status-symbol" aria-hidden="true">
                                @if($status === 'Disetujui')
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.6" d="m5 12 4 4L19 6"/></svg>
                                @elseif($status === 'Ditolak')
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m7 7 10 10M17 7 7 17"/></svg>
                                @elseif($status === 'Perbaikan')
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                @else
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 7v5l3 2"/></svg>
                                @endif
                            </span>
                            <p class="sd-current-label">Status saat ini</p>
                            <p class="sd-current-value">{{ $statusView['label'] }}</p>
                            <p class="sd-current-description">{{ $statusView['description'] }}</p>
                        </div>
                    </div>

                    @if(in_array($status, ['Perbaikan', 'Ditolak'], true) && $pengajuan->keterangan)
                        <div class="sd-status-note {{ $status === 'Ditolak' ? 'sd-status-note-danger' : '' }}" role="status">
                            <strong>{{ $status === 'Perbaikan' ? 'Catatan perbaikan' : 'Alasan penolakan' }}</strong>
                            {{ $pengajuan->keterangan }}
                            @if($status === 'Perbaikan')
                                <br><a class="sd-inline-action" href="{{ route('pengajuan.edit', $pengajuan->id_pengajuan_surat) }}">Perbaiki pengajuan ini</a>
                            @endif
                        </div>
                    @elseif($status === 'Perbaikan')
                        <p class="sd-status-note">
                            Pengajuan perlu diperbaiki sebelum dapat dilanjutkan.
                            <br><a class="sd-inline-action" href="{{ route('pengajuan.edit', $pengajuan->id_pengajuan_surat) }}">Perbaiki pengajuan ini</a>
                        </p>
                    @endif
                </section>

                <section class="sd-card" aria-labelledby="process-title">
                    <div class="sd-card-heading">
                        <div class="sd-heading-start">
                            <span class="sd-heading-icon" aria-hidden="true">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="6" cy="12" r="2" stroke-width="1.8"/><circle cx="18" cy="6" r="2" stroke-width="1.8"/><circle cx="18" cy="18" r="2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="m8 11 8-4M8 13l8 4"/></svg>
                            </span>
                            <div>
                                <h2 id="process-title">Proses Pengajuan</h2>
                                <p>Tahapan berdasarkan status pengajuan saat ini</p>
                            </div>
                        </div>
                    </div>
                    <div class="sd-process-body">
                        <ol class="sd-process" aria-label="Tahapan pengajuan surat">
                            @foreach($timeline as $step)
                                @php
                                    $stepState = $step['state'];
                                    $stepClass = match($stepState) {
                                        'done' => 'is-done',
                                        'active' => 'is-active',
                                        'warning' => 'is-warning',
                                        'danger' => 'is-danger',
                                        default => '',
                                    };
                                    $stepCaption = match($stepState) {
                                        'done' => 'Selesai',
                                        'active' => 'Sedang diproses',
                                        'warning' => 'Perlu perbaikan',
                                        'danger' => 'Status akhir',
                                        'skipped' => 'Tidak dilanjutkan',
                                        default => 'Menunggu',
                                    };
                                @endphp
                                <li class="sd-process-step {{ $stepClass }}">
                                    <span class="sd-process-node" aria-hidden="true">
                                        @if($stepState === 'done')
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m5 12 4 4L19 6"/></svg>
                                        @elseif($loop->iteration === 2)
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l2.5 1.5"/></svg>
                                        @elseif($loop->iteration === 3)
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8.5 12 2.2 2.2 4.8-4.8"/></svg>
                                        @else
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12m-5-5 5 5 5-5M5 19h14"/></svg>
                                        @endif
                                    </span>
                                    <span class="sd-process-title">{{ $step['title'] }}</span>
                                    <span class="sd-process-caption">{{ $stepCaption }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </section>

                <section class="sd-card" aria-labelledby="documents-title">
                    <div class="sd-card-heading">
                        <div class="sd-heading-start">
                            <span class="sd-heading-icon" aria-hidden="true">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21.4 11.1-8.5 8.5a5 5 0 0 1-7.1-7.1l9.2-9.2a3.3 3.3 0 0 1 4.7 4.7l-9.2 9.2a1.7 1.7 0 0 1-2.4-2.4l8.5-8.5"/></svg>
                            </span>
                            <div>
                                <h2 id="documents-title">Dokumen Lampiran</h2>
                                <p>Berkas persyaratan yang disertakan pada pengajuan</p>
                            </div>
                        </div>
                    </div>
                    <div class="sd-document-body">
                        @if($pengajuan->file_persyaratan)
                            @php
                                $documentPath = $pengajuan->file_persyaratan;
                                $documentName = basename($documentPath);
                                $documentExtension = strtoupper(pathinfo($documentName, PATHINFO_EXTENSION) ?: 'FILE');
                            @endphp
                            <div class="sd-document-row">
                                <span class="sd-document-icon" aria-hidden="true">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/></svg>
                                </span>
                                <span class="sd-document-copy">
                                    <span class="sd-document-name" title="{{ $documentName }}">{{ $documentName }}</span>
                                    <span class="sd-document-type">{{ $documentExtension }} · Dokumen pengajuan</span>
                                </span>
                                <a class="sd-document-link" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($documentPath) }}" target="_blank" rel="noopener noreferrer">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5" stroke-width="2"/></svg>
                                    Lihat file
                                </a>
                            </div>
                        @else
                            <p class="sd-empty">Tidak ada dokumen lampiran pada pengajuan ini.</p>
                        @endif
                    </div>
                </section>

                <details class="sd-card sd-full-details">
                    <summary>Data lengkap pemohon dan persyaratan surat</summary>
                    <div class="sd-full-details-content">
                        <h3 class="sd-detail-group-title">Data yang diajukan</h3>
                        <dl>
                            @foreach($dataRows as $label => $value)
                                <div class="sd-detail-row">
                                    <dt>{{ $label }}</dt>
                                    <dd>{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        @if($isSuratKematian)
                            <h3 class="sd-detail-group-title">Data kematian dan pelapor</h3>
                            <dl>
                                @foreach($dataKematian as $label => $value)
                                    <div class="sd-detail-row">
                                        <dt>{{ $label }}</dt>
                                        <dd>{{ $value }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @endif

                        <h3 class="sd-detail-group-title">Keterangan surat</h3>
                        <p style="margin:0;color:#46596d;font-size:.75rem;line-height:1.55">
                            {{ $jenisSurat?->templateSurat?->keterangan ?: 'Tidak ada keterangan khusus.' }}
                        </p>

                        <h3 class="sd-detail-group-title">Persyaratan surat</h3>
                        @if($requirements->isNotEmpty())
                            <ul class="sd-requirements">
                                @foreach($requirements as $requirement)
                                    <li>
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m5 12 4 4L19 6"/></svg>
                                        {{ $requirement }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p style="margin:0;color:#748293;font-size:.75rem">Tidak ada persyaratan khusus.</p>
                        @endif
                    </div>
                </details>

                @if($status === 'Disetujui' && $pengajuan->surat)
                    <section class="sd-letter-card" aria-label="Surat telah diterbitkan">
                        <span class="sd-letter-copy">
                            <span class="sd-letter-icon" aria-hidden="true">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/></svg>
                            </span>
                            <span>
                                <strong>Surat telah diterbitkan</strong>
                                <span>Unduh dokumen resmi pengajuan Anda.</span>
                            </span>
                        </span>
                        <a class="sd-letter-download" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($pengajuan->surat->file_pdf) }}" target="_blank" rel="noopener noreferrer">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12m-5-5 5 5 5-5M5 19h14"/></svg>
                            Unduh surat PDF
                        </a>
                    </section>
                @endif
            </div>

            <aside class="sd-side-column" aria-label="Informasi proses pengajuan">
                <section class="sd-card sd-timeline-card" aria-labelledby="timeline-title">
                    <div class="sd-card-heading">
                        <div class="sd-heading-start">
                            <span class="sd-heading-icon" aria-hidden="true">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2"/></svg>
                            </span>
                            <div>
                                <h2 id="timeline-title">Timeline Pengajuan</h2>
                                <p>Perkembangan tahapan pengajuan</p>
                            </div>
                        </div>
                    </div>
                    <ol class="sd-timeline">
                        @foreach($timeline as $step)
                            @php
                                $timelineClass = match($step['state']) {
                                    'done' => 'is-done',
                                    'active' => 'is-active',
                                    'warning' => 'is-warning',
                                    'danger' => 'is-danger',
                                    default => '',
                                };
                                $timelineStatus = match($step['state']) {
                                    'done' => 'Selesai',
                                    'active' => 'Sedang diproses',
                                    'warning' => 'Perlu perbaikan',
                                    'danger' => 'Status akhir',
                                    'skipped' => 'Belum dilanjutkan',
                                    default => 'Menunggu',
                                };
                            @endphp
                            <li class="sd-timeline-item {{ $timelineClass }}">
                                <span class="sd-timeline-node" aria-hidden="true">
                                    @if($step['state'] === 'done')
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m5 12 4 4L19 6"/></svg>
                                    @elseif($step['state'] === 'active' || $step['state'] === 'warning')
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l2.5 1.5"/></svg>
                                    @else
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0"/></svg>
                                    @endif
                                </span>
                                <div>
                                    <div class="sd-timeline-title-row">
                                        <span class="sd-timeline-title">{{ $step['title'] }}</span>
                                        @if($step['state'] !== 'upcoming' && $step['state'] !== 'skipped')
                                            <span class="sd-timeline-badge">{{ $timelineStatus }}</span>
                                        @endif
                                    </div>
                                    <p class="sd-timeline-description">{{ $step['description'] }}</p>
                                    @if($step['date'])
                                        <time class="sd-timeline-date" datetime="{{ $step['date']->toIso8601String() }}">{{ $step['date']->translatedFormat('d F Y · H:i') }}</time>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>

                <section class="sd-important" aria-labelledby="important-info-title">
                    <h2 class="sd-important-heading" id="important-info-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 11v2a1 1 0 0 0 1 1h2l5 4V6l-5 4H4a1 1 0 0 0-1 1Zm8-5 8-3v18l-8-3m5-9a4 4 0 0 1 0 6"/></svg>
                        Informasi penting
                    </h2>
                    <p>Pastikan data yang diajukan sudah benar. Jika perlu perbaikan, ikuti catatan petugas pada detail pengajuan ini atau hubungi perangkat desa.</p>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
