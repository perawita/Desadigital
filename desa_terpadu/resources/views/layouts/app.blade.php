<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Sistem Desa Terpadu') }}</title>
    @include('partials.dynamic-favicon')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('dw_styles')

    <style>
        html {
            height: 100%;
            scroll-behavior: smooth;
            scroll-padding-top: 76px;
        }
        body {
            min-height: 100%;
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            background: var(--bg);
            color: #1e293b;
        }
        .skip-link {
            position: fixed; top: -100px; left: 16px; z-index: 9999;
            background: #0f4c2a; color: #fff; font-weight: 700; font-size: .82rem;
            padding: 10px 16px; border-radius: 10px; text-decoration: none;
            box-shadow: 0 4px 14px rgba(0,0,0,.2);
            transition: top .15s ease;
        }
        .skip-link:focus-visible {
            top: 12px;
            outline: 2px solid #fde047;
            outline-offset: 2px;
        }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible, [tabindex]:focus-visible {
            outline: 2px solid #0f4c2a;
            outline-offset: 2px;
        }
        #sidebar a:focus-visible, #sidebar button:focus-visible {
            outline: 2px solid #fde047;
            outline-offset: -2px;
        }
        .side-drawer-panel {
            position: relative;
            overscroll-behavior: contain;
            transition: max-width 220ms cubic-bezier(0.22, 1, 0.36, 1), width 220ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        .side-drawer-panel.is-resizing {
            transition: none !important;
            user-select: none;
        }
        .side-drawer-panel.is-expanded {
            max-width: min(96vw, 1200px) !important;
            width: min(96vw, 1200px) !important;
        }
        .sd-drag-handle {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 10px;
            cursor: ew-resize;
            z-index: 40;
            display: flex;
            align-items: center;
            justify-content: center;
            touch-action: none;
        }
        .sd-drag-handle::after {
            content: '';
            width: 3px;
            height: 44px;
            border-radius: 9999px;
            background: rgba(100, 116, 139, 0.35);
            transition: background-color 150ms ease, height 150ms ease;
        }
        .sd-drag-handle:hover::after,
        .side-drawer-panel.is-resizing .sd-drag-handle::after {
            background: #16a34a;
            height: 64px;
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* ── SIDEBAR ── */
        #sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--green-dark);
            display: flex; flex-direction: column;
            z-index: 40;
            transition: transform .25s ease;
        }
        #sidebar .brand {
            display: flex; align-items: center; gap: 10px;
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        #sidebar .brand-icon {
            width: 38px; height: 38px; background: var(--yellow);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        #sidebar .brand-name { color: #fff; font-weight: 800; font-size: .85rem; line-height: 1.3; }
        #sidebar .brand-sub { color: rgba(255,255,255,.55); font-size: .68rem; }

        #sidebar nav {
            flex: 1; overflow-y: auto; overscroll-behavior: contain; padding: 12px 10px;
            scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.22) transparent;
        }
        #sidebar nav::-webkit-scrollbar { width: 5px; }
        #sidebar nav::-webkit-scrollbar-track { background: transparent; }
        #sidebar nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.22); border-radius: 999px; }
        #sidebar nav::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,.38); }

        .nav-group-label {
            padding: 10px 12px 5px;
            font-size: .64rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .09em;
            color: rgba(255,255,255,.46);
            display: flex; align-items: center; justify-content: space-between;
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px;
            margin-bottom: 2px;
            border-radius: 10px;
            color: rgba(255,255,255,.78);
            text-decoration: none;
            font-size: .82rem; font-weight: 500;
            transition: background .15s ease, color .15s ease;
            cursor: pointer;
        }
        .nav-item:hover { color: #fff; background: rgba(255,255,255,.09); }
        .nav-item.active {
            color: #fff; background: rgba(255,255,255,.16);
            box-shadow: inset 3px 0 0 var(--yellow);
            font-weight: 700;
        }
        .nav-item svg { width: 17px; height: 17px; flex-shrink: 0; opacity: .9; }
        .nav-item .badge {
            margin-left: auto; background: var(--yellow);
            color: #713f12; font-size: .6rem; font-weight: 800;
            padding: 1px 6px; border-radius: 999px;
        }

        .nav-sep { border: none; border-top: 1px solid rgba(255,255,255,.09); margin: 8px 6px; }

        #sidebar .user-card {
            padding: 12px 16px;
            border-top: 1px solid rgba(255,255,255,.1);
            display: flex; align-items: center; gap: 10px;
        }
        #sidebar .user-avatar {
            width: 34px; height: 34px; background: var(--yellow);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: .85rem; font-weight: 800; color: var(--green-dark); flex-shrink: 0;
        }
        #sidebar .user-name { color: #fff; font-size: .78rem; font-weight: 600; }
        #sidebar .user-role { color: rgba(255,255,255,.48); font-size: .68rem; }
        #sidebar .logout-btn {
            margin-left: auto; color: rgba(255,255,255,.5);
            background: none; border: none; cursor: pointer; padding: 5px;
            border-radius: 6px; transition: color .15s, background .15s;
        }
        #sidebar .logout-btn:hover { color: #fca5a5; background: rgba(239,68,68,.15); }

        /* ── TOPBAR ── */
        #topbar {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0;
            height: 60px; background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex; align-items: center;
            padding: 0 28px;
            z-index: 30;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }
        #topbar .page-title {
            font-size: .95rem; font-weight: 700; color: #111827;
            display: flex; align-items: center; gap: 8px;
            min-width: 0; overflow: hidden;
        }
        #topbar .tb-breadcrumb {
            display: flex; align-items: center; gap: 8px;
            font-size: .82rem; line-height: 1.2;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        #topbar .tb-crumb-link {
            color: #6b7280; font-weight: 600; text-decoration: none;
            transition: color .15s ease;
        }
        #topbar .tb-crumb-link:hover { color: #0f4c2a; }
        #topbar .tb-crumb-sep { color: #d1d5db; font-weight: 500; user-select: none; }
        #topbar .tb-crumb-current {
            color: #0f4c2a; font-weight: 700;
            overflow: hidden; text-overflow: ellipsis;
        }
        #topbar .spacer { flex: 1; }
        #topbar .tb-actions {
            display: flex; align-items: center; gap: 10px; flex-shrink: 0;
        }
        #topbar .tb-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 12px; border-radius: 8px;
            background: var(--green-light);
            font-size: .72rem; font-weight: 700; color: var(--green-mid);
        }
        #topbar .tb-badge .dot { width: 7px; height: 7px; background: var(--green-mid); border-radius: 50%; }

        /* ── MAIN CONTENT ── */
        #main {
            margin-left: var(--sidebar-w);
            padding-top: 60px;
            min-height: 100vh;
        }
        .page-body { padding: 26px 28px; max-width: 1440px; }

        #mob-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 35; }
        @media (max-width: 767px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #mob-overlay.show { display: block; }
            #topbar { left: 0; padding: 0 16px; }
            #main { margin-left: 0; }
            .page-body { padding: 18px 16px; }
        }
    </style>
</head>
<body>
<a href="#main" class="skip-link">Langsung ke konten utama</a>

<aside id="sidebar">
    @php
        $globalPortal = \App\Models\PortalSetting::getSettings();
    @endphp
    <div class="brand">
        @if(!empty($globalPortal->logo_url))
            <x-village-logo :portal="$globalPortal" surface="dark" size="w-[38px] h-[38px]" rounded="rounded-[10px]" inline-size="38px" />
        @else
            <div class="brand-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="#15803d"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z"/></svg>
            </div>
        @endif
        <div>
            <div class="brand-name">{{ in_array(Auth::user()->role, ['admin', 'staf_desa'], true) ? 'Sistem Desa Terpadu' : ($globalPortal->nama_desa ?? 'Desa Karombo') }}</div>
            <div class="brand-sub">{{ match(Auth::user()->role) { 'admin' => 'Admin Layanan Surat', 'staf_desa' => 'Staf Desa · Warga & Surat', 'kepala_desa' => 'Panel Kepala Desa', 'sekretaris_desa' => 'Panel Sekretaris Desa', default => 'Layanan Surat Digital' } }}</div>
        </div>
    </div>

    <nav aria-label="Menu Utama">
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard Admin
        </a>

        <div class="nav-sep"></div>

        <div class="nav-group-label">Manajemen Surat (Karombo)</div>

        <a href="{{ route('admin.pengajuan_surat.index') }}"
           class="nav-item {{ request()->routeIs('admin.pengajuan_surat.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Pengajuan Surat
            @php
                $pendingAdmin = \App\Models\PengajuanSurat::where('status', 'Menunggu')->count();
            @endphp
            @if($pendingAdmin > 0)
                <span class="badge">{{ $pendingAdmin }}</span>
            @endif
        </a>

        <a href="{{ route('admin.template_surat.index') }}"
           class="nav-item {{ request()->routeIs('admin.template_surat.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Template Surat
        </a>

        <a href="{{ route('admin.jenis_surat.index') }}"
           class="nav-item {{ request()->routeIs('admin.jenis_surat.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5l4.586 4.586A2 2 0 0117 8.914V19a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
            Jenis Surat
        </a>

        <a href="{{ route('admin.kop_surat.edit') }}"
           class="nav-item {{ request()->routeIs('admin.kop_surat.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
            Kop Surat
        </a>

        <a href="{{ route('admin.tanda_tangan.edit') }}"
           class="nav-item {{ request()->routeIs('admin.tanda_tangan.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            Tanda Tangan &amp; QR
        </a>

        <a href="{{ route('admin.laporan.index') }}"
           class="nav-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Laporan Surat
        </a>

        <div class="nav-sep"></div>

        <div class="nav-group-label">Data Warga (Lihat Saja)</div>

        <a href="{{ route('admin.warga.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.warga.dashboard') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Beranda Data Warga
        </a>

        <a href="{{ route('admin.warga.list') }}"
           class="nav-item {{ request()->routeIs('admin.warga.list') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Data Penduduk
        </a>

        <a href="{{ route('admin.warga.export') }}" download
           class="nav-item" onclick="if(window.AppUtils) AppUtils.hideLoading();">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Unduh Data Excel
        </a>

        <div class="nav-sep"></div>
        <div class="nav-group-label">Portal Desa &amp; Mading</div>

        <a href="{{ route('admin.portal_setting.edit', ['page' => 'portal']) }}"
           class="nav-item {{ request()->routeIs('admin.portal_setting.edit', 'operator.desa.*') && request()->query('page', 'portal') !== 'profil' ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Portal Publik
        </a>
        <a href="{{ route('admin.portal_setting.edit', ['page' => 'profil']) }}"
           class="nav-item {{ request()->routeIs('admin.portal_setting.edit', 'operator.desa.*') && request()->query('page') === 'profil' ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Profil Desa
        </a>
        <a href="{{ route('admin.portal_setting.transparansi') }}"
           class="nav-item {{ request()->routeIs('admin.portal_setting.transparansi') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Transparansi Desa
        </a>
        <a href="{{ route('operator.mading.index') }}" class="nav-item {{ request()->routeIs('operator.mading.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            Mading Desa
        </a>
        <a href="{{ route('operator.umkm.index') }}" class="nav-item {{ request()->routeIs('operator.umkm.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            UMKM Desa
        </a>
        <a href="{{ route('operator.pariwisata.index') }}" class="nav-item {{ request()->routeIs('operator.pariwisata.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064"/></svg>
            Pariwisata Desa
        </a>
        <a href="{{ route('operator.kontak_darurat.index') }}" class="nav-item {{ request()->routeIs('operator.kontak_darurat.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            Kontak Darurat
        </a>
        <a href="{{ route('operator.chat.index') }}" class="nav-item {{ request()->routeIs('operator.chat.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            Halaman Chat Operator
            @php
                $openChatCount = \App\Models\ChatSession::where('status', 'open')->count();
            @endphp
            @if($openChatCount > 0)
                <span class="badge">{{ $openChatCount }}</span>
            @endif
        </a>

        <div class="nav-sep"></div>

        <div class="nav-group-label">Pengaturan &amp; Pengguna</div>

        <a href="{{ route('admin.users.index') }}"
           class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Kelola Pengguna
        </a>
        <a href="{{ route('admin.rbac.accounts.index') }}"
           class="nav-item {{ request()->routeIs('admin.rbac.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            RBAC &amp; Perangkat
        </a>
        @elseif(Auth::user()->role === 'kepala_desa')
        <a href="{{ route('kades.dashboard') }}"
           class="nav-item {{ request()->routeIs('kades.dashboard') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard Kades
        </a>

        <div class="nav-sep"></div>

        <div class="nav-group-label">Layanan &amp; Persetujuan</div>

        <a href="{{ route('kades.persetujuan.index') }}"
           class="nav-item {{ request()->routeIs('kades.persetujuan.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Persetujuan Surat
            @php
                $pendingKades = \App\Models\PengajuanSurat::where('status', 'Menunggu Kades')->count();
            @endphp
            @if($pendingKades > 0)
                <span class="badge">{{ $pendingKades }}</span>
            @endif
        </a>

        <a href="{{ route('kades.tanda_tangan.edit') }}"
           class="nav-item {{ request()->routeIs('kades.tanda_tangan.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            Pengaturan TTE
        </a>

        <a href="{{ route('kades.template_surat.index') }}"
           class="nav-item {{ request()->routeIs('kades.template_surat.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Template Surat
        </a>

        <a href="{{ route('kades.laporan.index') }}"
           class="nav-item {{ request()->routeIs('kades.laporan.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Laporan Surat
        </a>

        <div class="nav-sep"></div>

        <div class="nav-group-label">Pengawasan &amp; Manajemen</div>

        <a href="{{ route('kades.keuangan.index') }}"
           class="nav-item {{ request()->routeIs('kades.keuangan.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Keuangan &amp; Aset
        </a>

        <a href="{{ route('kades.pembangunan.index') }}"
           class="nav-item {{ request()->routeIs('kades.pembangunan.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Pembangunan
        </a>

        <a href="{{ route('kades.bansos.index') }}"
           class="nav-item {{ request()->routeIs('kades.bansos.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            Bansos &amp; GIS
        </a>

        <a href="{{ route('kades.komunikasi.index') }}"
           class="nav-item {{ request()->routeIs('kades.komunikasi.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            Aduan &amp; Mading
        </a>

        <a href="{{ route('kades.perangkat.index') }}"
           class="nav-item {{ request()->routeIs('kades.perangkat.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            Kinerja Perangkat
        </a>

        <div class="nav-sep"></div>

        <div class="nav-group-label">Data Kependudukan</div>

        <a href="{{ route('kades.warga.list') }}"
           class="nav-item {{ request()->routeIs('kades.warga.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Data Penduduk
        </a>
        @elseif(Auth::user()->role === 'staf_desa')
        @php
            $staffUser = Auth::user();
            $hasSekdesPanel = $staffUser->hasAnyStaffPermission(['verifikasi_surat.view', 'laporan_surat.view']);
            $hasWargaPanel = $staffUser->hasAnyStaffPermission(['warga_data.view', 'warga_upload.view', 'warga_data.export']);
            $hasMasterSurat = $staffUser->hasAnyStaffPermission(['template_surat.view', 'jenis_surat.view']);
            $canStafDash = $staffUser->hasStaffPermission('dashboard_staf.view');
            $canVerif = $staffUser->hasStaffPermission('verifikasi_surat.view');
            $canLaporan = $staffUser->hasStaffPermission('laporan_surat.view');
            $canWargaList = $staffUser->hasStaffPermission('warga_data.view');
            $canWargaUpload = $staffUser->hasStaffPermission('warga_upload.view');
            $canWargaExport = $staffUser->hasStaffPermission('warga_data.export');
            $canTemplate = $staffUser->hasStaffPermission('template_surat.view');
            $canJenis = $staffUser->hasStaffPermission('jenis_surat.view');
        @endphp

        @if($canVerif)
            <a href="{{ route('sekdes.dashboard') }}"
               class="nav-item {{ request()->routeIs('sekdes.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                {{ $staffUser->isSekdes() ? 'Dashboard Sekdes' : 'Dashboard Verifikasi' }}
            </a>
        @endif

        @if($canStafDash)
            <a href="{{ route('staf.dashboard') }}"
               class="nav-item {{ request()->routeIs('staf.dashboard') || request()->routeIs('staf.warga.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard Staf Desa
            </a>
        @endif

        @if($hasSekdesPanel)
            <div class="nav-sep"></div>
            <div class="nav-group-label">Verifikasi &amp; Laporan</div>

            @if($canVerif)
                <a href="{{ route('sekdes.pengajuan_surat.index') }}"
                   class="nav-item {{ request()->routeIs('sekdes.pengajuan_surat.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Verifikasi Pengajuan Surat
                    @php
                        $pendingSekdes = \App\Models\PengajuanSurat::where('status', 'Menunggu')->count();
                    @endphp
                    @if($pendingSekdes > 0)
                        <span class="badge">{{ $pendingSekdes }}</span>
                    @endif
                </a>
            @endif

            @if($canLaporan)
                <a href="{{ route('sekdes.laporan.index') }}"
                   class="nav-item {{ request()->routeIs('sekdes.laporan.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Laporan Surat
                </a>
            @endif

            @if($canVerif)
                <div class="nav-sep"></div>
                <div class="nav-group-label">Tata Usaha &amp; PPKD</div>

                <a href="{{ route('sekdes.eoffice.index') }}"
                   class="nav-item {{ request()->routeIs('sekdes.eoffice.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    E-Office &amp; Disposisi
                </a>

                <a href="{{ route('sekdes.perencanaan.index') }}"
                   class="nav-item {{ request()->routeIs('sekdes.perencanaan.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Perencanaan &amp; Regulasi
                </a>

                <a href="{{ route('sekdes.ppkd.index') }}"
                   class="nav-item {{ request()->routeIs('sekdes.ppkd.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    PPKD (SPP &amp; LPJ)
                </a>

                <a href="{{ route('sekdes.kepegawaian.index') }}"
                   class="nav-item {{ request()->routeIs('sekdes.kepegawaian.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    Kepegawaian &amp; Rapat
                </a>

                <a href="{{ route('sekdes.laporan_berkala.index') }}"
                   class="nav-item {{ request()->routeIs('sekdes.laporan_berkala.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Laporan Berkala (LPPD)
                </a>
            @endif
        @endif

        @if($hasWargaPanel)
            <div class="nav-sep"></div>
            <div class="nav-group-label">Manajemen Data Warga</div>

            @if($canWargaList)
                <a href="{{ route('staf.warga.list') }}"
                   class="nav-item {{ request()->routeIs('staf.warga.list') || request()->routeIs('sekdes.warga.list') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Data Penduduk
                </a>
            @endif

            @if($canWargaUpload)
                <a href="{{ route('staf.warga.upload') }}"
                   class="nav-item {{ request()->routeIs('staf.warga.upload') || request()->routeIs('staf.warga.dataset') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Unggah File Excel
                </a>
            @endif

            @if($canWargaExport)
                <a href="{{ route('staf.warga.export') }}" download
                   class="nav-item" onclick="if(window.AppUtils) AppUtils.hideLoading();">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Unduh Data Excel
                </a>
            @endif
        @endif

        @if($hasMasterSurat)
            <div class="nav-sep"></div>
            <div class="nav-group-label">Master Surat</div>

            @if($canTemplate)
                <a href="{{ route('staf.template_surat.index') }}"
                   class="nav-item {{ request()->routeIs('staf.template_surat.*') || request()->routeIs('sekdes.template_surat.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Template Surat
                </a>
            @endif

            @if($canJenis)
                <a href="{{ route('staf.jenis_surat.index') }}"
                   class="nav-item {{ request()->routeIs('staf.jenis_surat.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5l4.586 4.586A2 2 0 0117 8.914V19a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
                    Jenis Surat
                </a>
            @endif
        @endif

        @php
            $hasOperatorPanel = $staffUser->hasAnyStaffPermission(['profil_desa.view', 'umkm.view', 'pariwisata.view', 'kontak_darurat.view', 'asisten_chat.view']);
        @endphp
        @if($hasOperatorPanel)
            <div class="nav-sep"></div>
            <div class="nav-group-label">Portal Desa &amp; Mading</div>

            @if($staffUser->hasStaffPermission('profil_desa.view'))
                <a href="{{ route('operator.desa.edit') }}" class="nav-item {{ request()->routeIs('operator.desa.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                    Info Profil Desa
                </a>
                <a href="{{ route('operator.mading.index') }}" class="nav-item {{ request()->routeIs('operator.mading.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    Mading Desa
                </a>
            @endif
            @if($staffUser->hasStaffPermission('umkm.view'))
                <a href="{{ route('operator.umkm.index') }}" class="nav-item {{ request()->routeIs('operator.umkm.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    UMKM Desa
                </a>
            @endif
            @if($staffUser->hasStaffPermission('pariwisata.view'))
                <a href="{{ route('operator.pariwisata.index') }}" class="nav-item {{ request()->routeIs('operator.pariwisata.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945"/></svg>
                    Pariwisata Desa
                </a>
            @endif
            @if($staffUser->hasStaffPermission('kontak_darurat.view'))
                <a href="{{ route('operator.kontak_darurat.index') }}" class="nav-item {{ request()->routeIs('operator.kontak_darurat.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1"/></svg>
                    Kontak Darurat
                </a>
            @endif
            @if($staffUser->hasStaffPermission('asisten_chat.view'))
                <a href="{{ route('operator.chat.index') }}" class="nav-item {{ request()->routeIs('operator.chat.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    Halaman Chat Operator
                </a>
            @endif
        @endif
        @else
        <a href="{{ route('dashboard') }}"
           class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Beranda
        </a>
        <div class="nav-sep"></div>
        <a href="{{ route('warga.profil.index') }}"
           class="nav-item {{ request()->routeIs('warga.profil.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Profil Saya
        </a>
        <a href="{{ route('pengajuan.index') }}"
           class="nav-item {{ request()->routeIs('pengajuan.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Pengajuan Surat Saya
        </a>
        <a href="{{ route('warga.info-desa') }}"
           class="nav-item {{ request()->routeIs('warga.info-desa') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Info &amp; Perangkat Desa
        </a>
        <a href="{{ route('warga.umkm.index') }}"
           class="nav-item {{ request()->routeIs('warga.umkm.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            UMKM Saya
        </a>
        <a href="{{ route('warga.pariwisata.index') }}"
           class="nav-item {{ request()->routeIs('warga.pariwisata.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945"/></svg>
            Pariwisata Saya
        </a>
        @endif
    </nav>

    <div class="user-card">
        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
        <div style="overflow:hidden">
            <div class="user-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ Auth::user()->name ?? 'Administrator' }}</div>
            <div class="user-role">{{ Auth::user()->role === 'staf_desa' && Auth::user()->perangkat ? Auth::user()->perangkat->jabatan : match(Auth::user()->role) { 'admin' => 'Administrator', 'staf_desa' => 'Staf Desa', 'kepala_desa' => 'Kepala Desa', default => 'Masyarakat' } }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn" title="Keluar">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </button>
        </form>
    </div>
</aside>
<script>
(function () {
    var nav = document.querySelector('#sidebar nav');
    if (!nav) return;
    var KEY = 'desa_sidebar_scroll_{{ auth()->id() ?? "guest" }}';
    try {
        var saved = sessionStorage.getItem(KEY);
        if (saved !== null) {
            nav.scrollTop = parseInt(saved, 10) || 0;
        }
        var active = nav.querySelector('.nav-item.active');
        if (active) {
            var navRect = nav.getBoundingClientRect();
            var actRect = active.getBoundingClientRect();
            if (actRect.top < navRect.top || actRect.bottom > navRect.bottom) {
                active.scrollIntoView({ block: 'nearest' });
            }
        }
        var saveScroll = function () {
            try { sessionStorage.setItem(KEY, String(nav.scrollTop)); } catch (e) {}
        };
        nav.addEventListener('scroll', saveScroll, { passive: true });
        nav.querySelectorAll('.nav-item').forEach(function (item) {
            item.addEventListener('click', saveScroll);
        });
        window.addEventListener('pagehide', saveScroll);
    } catch (e) {}
})();
</script>

<header id="topbar">
    <button id="mob-toggle" type="button" class="btn btn-outline btn-sm mr-3" style="display:none"
            aria-label="Buka menu navigasi" aria-controls="sidebar"
            onclick="document.getElementById('sidebar').classList.toggle('open'); document.getElementById('mob-overlay').classList.toggle('show')">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    @php
        $tbDashboardUrl = auth()->check() && method_exists(auth()->user(), 'dashboardRoute')
            ? route(auth()->user()->dashboardRoute())
            : url('/');
        $tbIsMainDashboard = request()->routeIs('*.dashboard', 'dashboard');
    @endphp

    <div class="page-title flex items-center gap-2.5">
        <x-village-logo :portal="$globalPortal ?? null" surface="light" size="w-7 h-7" rounded="rounded-lg" inline-size="28px" />
        @isset($breadcrumb)
            <nav class="tb-breadcrumb" aria-label="Breadcrumb">
                {{ $breadcrumb }}
            </nav>
        @elseif(isset($header))
            @if(!$tbIsMainDashboard)
                <nav class="tb-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ $tbDashboardUrl }}" class="tb-crumb-link">Dashboard</a>
                    <span class="tb-crumb-sep">/</span>
                    <span class="tb-crumb-current">{{ $header }}</span>
                </nav>
            @else
                <span>{{ $header }}</span>
            @endif
        @endisset
    </div>
    <div class="spacer"></div>

    <div class="tb-actions">
        @isset($backUrl)
            <a href="{{ $backUrl }}" class="btn btn-secondary btn-sm">← Kembali</a>
        @endisset
        @isset($topbarActions)
            {{ $topbarActions }}
        @endisset
        <div class="tb-badge">
            <span class="dot"></span>
            Sistem Aktif
        </div>
    </div>
</header>

<div id="mob-overlay" onclick="document.getElementById('sidebar').classList.remove('open'); this.classList.remove('show')"></div>

<main id="main" tabindex="-1">
    <div class="page-body">
        {{ $slot ?? '' }}
        @yield('content')
    </div>
</main>

@stack('dw_scripts')

<script>
window.openSideDrawer = function(target) {
    const el = typeof target === 'string' ? document.getElementById(target) : target;
    if (!el) return;
    if (el._drawerTimer) {
        clearTimeout(el._drawerTimer);
        el._drawerTimer = null;
    }
    el.classList.remove('hidden', 'is-closing');
    if (el.style.display === 'none') {
        el.style.display = 'flex';
    }
    void el.offsetWidth;
    el.classList.add('is-open');
    if (window.syncCustomTextareas) {
        window.syncCustomTextareas(el);
    }
    if (window.ensureSideDrawerResizeToggle) {
        window.ensureSideDrawerResizeToggle(el);
    }
};

window.ensureSideDrawerResizeToggle = function(backdrop) {
    const panel = backdrop?.querySelector('.side-drawer-panel');
    if (!panel) return;

    // Left-edge draggable resize handle
    if (!panel.querySelector('.sd-drag-handle')) {
        const handle = document.createElement('div');
        handle.className = 'sd-drag-handle';
        handle.title = 'Geser kiri/kanan untuk mengubah ukuran pop-up';
        handle.setAttribute('aria-label', 'Geser untuk mengubah ukuran pop-up');

        handle.addEventListener('pointerdown', function(e) {
            e.preventDefault();
            handle.setPointerCapture(e.pointerId);
            const startX = e.clientX;
            const startWidth = panel.getBoundingClientRect().width;
            panel.classList.add('is-resizing');
            panel.classList.remove('is-expanded');

            const onMove = function(ev) {
                const delta = startX - ev.clientX;
                const minW = Math.min(360, window.innerWidth * 0.9);
                const maxW = Math.floor(window.innerWidth * 0.96);
                const nextW = Math.max(minW, Math.min(maxW, startWidth + delta));
                panel.style.width = nextW + 'px';
                panel.style.maxWidth = nextW + 'px';
            };

            const onUp = function() {
                panel.classList.remove('is-resizing');
                handle.removeEventListener('pointermove', onMove);
                handle.removeEventListener('pointerup', onUp);
                handle.removeEventListener('pointercancel', onUp);
                const toggleBtn = panel.querySelector('.sd-resize-toggle');
                if (toggleBtn) {
                    const isWide = panel.getBoundingClientRect().width >= Math.min(980, window.innerWidth * 0.85);
                    toggleBtn.title = isWide ? 'Perkecil pop-up' : 'Perbesar pop-up';
                    toggleBtn.innerHTML = isWide ? '&#x2750;' : '&#x26F6;';
                }
            };

            handle.addEventListener('pointermove', onMove);
            handle.addEventListener('pointerup', onUp);
            handle.addEventListener('pointercancel', onUp);
        });

        panel.insertBefore(handle, panel.firstChild);
    }

    if (panel.querySelector('.sd-resize-toggle')) return;
    const header = panel.querySelector('.g-card-header') || panel.children[1] || panel.firstElementChild;
    if (!header || header.classList.contains('sd-drag-handle')) return;

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'sd-resize-toggle inline-flex items-center justify-center w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-bold transition cursor-pointer shrink-0 mr-2';
    btn.title = 'Perbesar pop-up';
    btn.setAttribute('aria-label', 'Perbesar atau perkecil pop-up');
    btn.innerHTML = '&#x26F6;';
    btn.addEventListener('click', function() {
        panel.style.width = '';
        panel.style.maxWidth = '';
        const expanded = panel.classList.toggle('is-expanded');
        btn.title = expanded ? 'Perkecil pop-up' : 'Perbesar pop-up';
        btn.innerHTML = expanded ? '&#x2750;' : '&#x26F6;';
    });

    const firstEl = header.firstElementChild;
    if (firstEl) {
        const leftWrap = document.createElement('div');
        leftWrap.className = 'flex items-center gap-2 min-w-0';
        header.insertBefore(leftWrap, firstEl);
        leftWrap.appendChild(btn);
        leftWrap.appendChild(firstEl);
    } else {
        header.insertBefore(btn, header.firstChild);
    }
};

window.closeSideDrawer = function(target) {
    const el = typeof target === 'string' ? document.getElementById(target) : target;
    if (!el) return;
    if (el._drawerTimer) clearTimeout(el._drawerTimer);
    el.classList.remove('is-open');
    el.classList.add('is-closing');
    el._drawerTimer = setTimeout(function() {
        el.classList.remove('is-closing');
        if (el.hasAttribute('data-drawer-display')) {
            el.style.display = 'none';
        } else {
            el.classList.add('hidden');
        }
        el._drawerTimer = null;
    }, 260);
};

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.side-drawer-backdrop.is-open').forEach(function(el) {
            window.closeSideDrawer(el);
        });
        if (window.DesaDatePicker) window.DesaDatePicker.close();
        if (window.DesaSelectPicker) window.DesaSelectPicker.close();
    }
});

/* ── Custom Indonesian Calendar Date Picker ── */
(function() {
    const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const WEEKDAYS = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    let popup = null;
    let activeInput = null;
    let viewYear = new Date().getFullYear();
    let viewMonth = new Date().getMonth();
    let viewMode = 'days'; // days | months | years | decades

    function pad(n) { return n < 10 ? '0' + n : String(n); }
    function formatYmd(y, m, d) { return y + '-' + pad(m + 1) + '-' + pad(d); }

    function parseYmd(val) {
        if (!val || !/^\d{4}-\d{2}-\d{2}$/.test(val)) return null;
        const parts = val.split('-').map(Number);
        return { y: parts[0], m: parts[1] - 1, d: parts[2] };
    }

    function positionPopup() {
        if (!popup || !activeInput) return;
        const rect = activeInput.getBoundingClientRect();
        const popW = 296;
        const popH = popup.offsetHeight || 340;
        let left = rect.left;
        if (left + popW > window.innerWidth - 12) {
            left = Math.max(12, window.innerWidth - popW - 12);
        }
        let top = rect.bottom + 6;
        if (top + popH > window.innerHeight - 12 && rect.top - popH - 6 > 12) {
            top = rect.top - popH - 6;
        }
        popup.style.left = left + 'px';
        popup.style.top = top + 'px';
    }

    function selectDate(y, m, d) {
        if (!activeInput) return;
        activeInput.value = formatYmd(y, m, d);
        activeInput.dispatchEvent(new Event('input', { bubbles: true }));
        activeInput.dispatchEvent(new Event('change', { bubbles: true }));
        close();
    }

    function render() {
        if (!popup) return;
        const today = new Date();
        const selected = activeInput ? parseYmd(activeInput.value) : null;
        let bodyHtml = '';
        let headerCenterHtml = '';

        const decadeStart = Math.floor(viewYear / 10) * 10;
        const centuryStart = Math.floor(viewYear / 100) * 100;

        if (viewMode === 'decades') {
            headerCenterHtml = `<button type="button" class="custom-dp-title-btn is-active" data-mode="years">${centuryStart}–${centuryStart + 99}</button>`;
            let cells = '';
            for (let i = -1; i <= 10; i++) {
                const dStart = centuryStart + (i * 10);
                const dEnd = dStart + 9;
                const isMuted = i < 0 || i > 9;
                const isSel = viewYear >= dStart && viewYear <= dEnd;
                cells += `<button type="button" class="custom-dp-cell-lg ${isSel ? 'is-selected' : ''} ${isMuted ? 'opacity-50' : ''}" data-pick-decade="${dStart}" style="font-size:.72rem">${dStart}–${dEnd}</button>`;
            }
            bodyHtml = `<div class="custom-dp-grid-3">${cells}</div>`;
        } else if (viewMode === 'years') {
            headerCenterHtml = `<button type="button" class="custom-dp-title-btn is-active" data-mode="decades">${decadeStart}–${decadeStart + 9}</button>`;
            let cells = '';
            for (let y = decadeStart - 1; y <= decadeStart + 10; y++) {
                const isMuted = y < decadeStart || y > decadeStart + 9;
                const isSel = y === viewYear;
                cells += `<button type="button" class="custom-dp-cell-lg ${isSel ? 'is-selected' : ''} ${isMuted ? 'opacity-50' : ''}" data-pick-year="${y}">${y}</button>`;
            }
            bodyHtml = `<div class="custom-dp-grid-3">${cells}</div>`;
        } else if (viewMode === 'months') {
            headerCenterHtml = `<button type="button" class="custom-dp-title-btn" data-mode="years">${viewYear}</button>`;
            bodyHtml = `<div class="custom-dp-grid-3">` + MONTHS_SHORT.map((name, idx) =>
                `<button type="button" class="custom-dp-cell-lg ${idx === viewMonth ? 'is-selected' : ''}" data-pick-month="${idx}">${name}</button>`
            ).join('') + `</div>`;
        } else {
            headerCenterHtml = `
                <button type="button" class="custom-dp-title-btn" data-mode="months">${MONTHS[viewMonth]}</button>
                <button type="button" class="custom-dp-title-btn" data-mode="years">${viewYear}</button>
            `;
            const firstDay = new Date(viewYear, viewMonth, 1).getDay();
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
            const prevMonthDays = new Date(viewYear, viewMonth, 0).getDate();

            let daysHtml = '';
            for (let i = firstDay - 1; i >= 0; i--) {
                const d = prevMonthDays - i;
                const pm = viewMonth === 0 ? 11 : viewMonth - 1;
                const py = viewMonth === 0 ? viewYear - 1 : viewYear;
                daysHtml += `<button type="button" class="custom-dp-day is-muted" data-y="${py}" data-m="${pm}" data-d="${d}">${d}</button>`;
            }

            for (let d = 1; d <= daysInMonth; d++) {
                const isToday = d === today.getDate() && viewMonth === today.getMonth() && viewYear === today.getFullYear();
                const isSel = selected && d === selected.d && viewMonth === selected.m && viewYear === selected.y;
                const cls = ['custom-dp-day', isToday ? 'is-today' : '', isSel ? 'is-selected' : ''].filter(Boolean).join(' ');
                daysHtml += `<button type="button" class="${cls}" data-y="${viewYear}" data-m="${viewMonth}" data-d="${d}">${d}</button>`;
            }

            const totalCells = firstDay + daysInMonth;
            const trailing = (7 - (totalCells % 7)) % 7;
            for (let d = 1; d <= trailing; d++) {
                const nm = viewMonth === 11 ? 0 : viewMonth + 1;
                const ny = viewMonth === 11 ? viewYear + 1 : viewYear;
                daysHtml += `<button type="button" class="custom-dp-day is-muted" data-y="${ny}" data-m="${nm}" data-d="${d}">${d}</button>`;
            }

            bodyHtml = `
                <div class="custom-dp-weekdays">${WEEKDAYS.map(w => `<div>${w}</div>`).join('')}</div>
                <div class="custom-dp-days">${daysHtml}</div>
            `;
        }

        popup.innerHTML = `
            <div class="custom-dp-header">
                <button type="button" class="custom-dp-nav" data-nav="-1" title="Sebelumnya">&lsaquo;</button>
                <div class="custom-dp-selects">${headerCenterHtml}</div>
                <button type="button" class="custom-dp-nav" data-nav="1" title="Berikutnya">&rsaquo;</button>
            </div>
            ${bodyHtml}
            <div class="custom-dp-footer">
                <button type="button" class="custom-dp-foot-btn" data-act="today">Hari Ini</button>
                <button type="button" class="custom-dp-foot-btn" data-act="clear">Kosongkan</button>
            </div>
        `;

        positionPopup();
    }

    function ensurePopup() {
        if (popup) return;
        popup = document.createElement('div');
        popup.className = 'custom-datepicker';

        popup.addEventListener('mousedown', function(e) {
            e.stopPropagation();
        });

        popup.addEventListener('click', function(e) {
            e.stopPropagation();
            const btn = e.target.closest('button');
            if (!btn) return;

            if (btn.dataset.nav !== undefined) {
                const delta = Number(btn.dataset.nav);
                if (viewMode === 'decades') {
                    viewYear += delta * 100;
                } else if (viewMode === 'years') {
                    viewYear += delta * 10;
                } else if (viewMode === 'months') {
                    viewYear += delta;
                } else {
                    viewMonth += delta;
                    if (viewMonth < 0) { viewMonth = 11; viewYear--; }
                    if (viewMonth > 11) { viewMonth = 0; viewYear++; }
                }
                render();
                return;
            }

            if (btn.dataset.mode !== undefined) {
                viewMode = btn.dataset.mode;
                render();
                return;
            }

            if (btn.dataset.pickDecade !== undefined) {
                viewYear = Number(btn.dataset.pickDecade);
                viewMode = 'years';
                render();
                return;
            }

            if (btn.dataset.pickYear !== undefined) {
                viewYear = Number(btn.dataset.pickYear);
                viewMode = 'months';
                render();
                return;
            }

            if (btn.dataset.pickMonth !== undefined) {
                viewMonth = Number(btn.dataset.pickMonth);
                viewMode = 'days';
                render();
                return;
            }

            if (btn.dataset.y !== undefined) {
                selectDate(Number(btn.dataset.y), Number(btn.dataset.m), Number(btn.dataset.d));
                return;
            }

            if (btn.dataset.act === 'today') {
                const now = new Date();
                selectDate(now.getFullYear(), now.getMonth(), now.getDate());
                return;
            }

            if (btn.dataset.act === 'clear') {
                if (activeInput && !activeInput.required) {
                    activeInput.value = '';
                    activeInput.dispatchEvent(new Event('change', { bubbles: true }));
                }
                close();
            }
        });

        document.body.appendChild(popup);
    }

    function open(input) {
        if (!input || input.disabled || input.readOnly) return;
        activeInput = input;
        viewMode = 'days';
        const parsed = parseYmd(input.value);
        if (parsed) {
            viewYear = parsed.y;
            viewMonth = parsed.m;
        } else {
            const now = new Date();
            viewYear = now.getFullYear();
            viewMonth = now.getMonth();
        }
        ensurePopup();
        popup.style.display = 'block';
        render();
    }

    function close() {
        if (popup) popup.style.display = 'none';
        activeInput = null;
    }

    document.addEventListener('click', function(e) {
        if (popup && popup.contains(e.target)) return;
        const input = e.target.closest('input[type="date"]');
        if (input) {
            e.preventDefault();
            open(input);
            return;
        }
        if (popup && popup.style.display === 'block') {
            close();
        }
    });

    window.addEventListener('scroll', positionPopup, true);
    window.addEventListener('resize', positionPopup);
    window.DesaDatePicker = { open, close };
})();

/* ── Custom Select Option Popover ── */
(function() {
    let spPopup = null;
    let activeSelect = null;
    let filterText = '';

    function positionSp() {
        if (!spPopup || !activeSelect) return;
        const rect = activeSelect.getBoundingClientRect();
        const width = Math.max(rect.width, 200);
        spPopup.style.width = Math.min(width, window.innerWidth - 24) + 'px';
        const popH = spPopup.offsetHeight || 260;
        let left = rect.left;
        if (left + width > window.innerWidth - 12) {
            left = Math.max(12, window.innerWidth - width - 12);
        }
        let top = rect.bottom + 5;
        if (top + popH > window.innerHeight - 12 && rect.top - popH - 5 > 12) {
            top = rect.top - popH - 5;
        }
        spPopup.style.left = left + 'px';
        spPopup.style.top = top + 'px';
    }

    function renderOptions() {
        if (!spPopup || !activeSelect) return;
        const listEl = spPopup.querySelector('.custom-select-list');
        if (!listEl) return;
        const q = filterText.trim().toLowerCase();
        const opts = Array.from(activeSelect.options);
        const filtered = opts.filter(o => q === '' || o.text.toLowerCase().includes(q));

        if (filtered.length === 0) {
            listEl.innerHTML = '<div class="custom-select-empty">Tidak ada pilihan yang cocok</div>';
            positionSp();
            return;
        }

        listEl.innerHTML = filtered.map((opt) => {
            const origIndex = opts.indexOf(opt);
            const isSel = opt.value === activeSelect.value;
            return `<button type="button" class="custom-select-option ${isSel ? 'is-selected' : ''}" data-idx="${origIndex}" ${opt.disabled ? 'disabled' : ''}>
                <span>${opt.text.replace(/</g, '&lt;')}</span>
                ${isSel ? '<span style="font-weight:800">&#10003;</span>' : ''}
            </button>`;
        }).join('');

        positionSp();
    }

    function ensureSpPopup() {
        if (spPopup) return;
        spPopup = document.createElement('div');
        spPopup.className = 'custom-select-popover';

        spPopup.addEventListener('mousedown', function(e) {
            e.stopPropagation();
        });

        spPopup.addEventListener('click', function(e) {
            e.stopPropagation();
            const optBtn = e.target.closest('.custom-select-option');
            if (!optBtn || optBtn.disabled || !activeSelect) return;

            const idx = Number(optBtn.dataset.idx);
            activeSelect.selectedIndex = idx;
            activeSelect.dispatchEvent(new Event('input', { bubbles: true }));
            activeSelect.dispatchEvent(new Event('change', { bubbles: true }));
            close();
        });

        spPopup.addEventListener('input', function(e) {
            if (e.target.classList.contains('custom-select-search')) {
                filterText = e.target.value;
                renderOptions();
            }
        });

        document.body.appendChild(spPopup);
    }

    function open(selectEl) {
        if (!selectEl || selectEl.disabled || selectEl.multiple) return;
        if (activeSelect === selectEl && spPopup && spPopup.style.display === 'block') {
            close();
            return;
        }
        activeSelect = selectEl;
        filterText = '';
        ensureSpPopup();

        const showSearch = selectEl.options.length > 7 || selectEl.hasAttribute('data-searchable');
        spPopup.innerHTML = (showSearch
            ? '<div class="custom-select-search-wrap"><input type="text" class="custom-select-search" placeholder="Cari pilihan..."></div>'
            : '') + '<div class="custom-select-list"></div>';

        spPopup.style.display = 'block';
        renderOptions();

        const selBtn = spPopup.querySelector('.custom-select-option.is-selected');
        if (selBtn) selBtn.scrollIntoView({ block: 'nearest' });

        if (showSearch) {
            const searchInput = spPopup.querySelector('.custom-select-search');
            if (searchInput) setTimeout(() => searchInput.focus(), 20);
        }
    }

    function close() {
        if (spPopup) spPopup.style.display = 'none';
        activeSelect = null;
    }

    document.addEventListener('mousedown', function(e) {
        if (spPopup && spPopup.contains(e.target)) return;
        const sel = e.target.closest('select.f-input, select.form-control, select.form-select');
        if (sel && !sel.hasAttribute('data-native-select') && !sel.multiple) {
            e.preventDefault();
            open(sel);
            return;
        }
        if (spPopup && spPopup.style.display === 'block') {
            close();
        }
    });

    window.addEventListener('scroll', positionSp, true);
    window.addEventListener('resize', positionSp);
    window.DesaSelectPicker = { open, close };
})();

/* ── Custom File Upload Enhancer ── */
(function() {
    function formatBytes(bytes) {
        if (!bytes) return '0 B';
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1048576).toFixed(1) + ' MB';
    }

    function enhanceFileInput(input) {
        if (!input || input.dataset.fileEnhanced === '1') return;
        if (input.classList.contains('dropzone-input') || input.style.display === 'none') return;
        input.dataset.fileEnhanced = '1';

        const wrap = document.createElement('div');
        wrap.className = 'custom-file-wrap';

        const box = document.createElement('div');
        box.className = 'custom-file-box';

        const acceptText = input.getAttribute('accept')
            ? 'Format: ' + input.getAttribute('accept').replace(/image\//g, '').toUpperCase()
            : (input.multiple ? 'Seret atau klik untuk memilih beberapa file' : 'Seret atau klik untuk memilih file');

        box.innerHTML = `
            <div class="custom-file-icon">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
            </div>
            <div class="custom-file-body">
                <div class="custom-file-title">${input.multiple ? 'Pilih atau seret beberapa file ke sini' : 'Pilih atau seret file ke sini'}</div>
                <div class="custom-file-sub">${acceptText}</div>
            </div>
            <span class="custom-file-action">${input.multiple ? 'Pilih File' : 'Unggah'}</span>
        `;

        const chips = document.createElement('div');
        chips.className = 'custom-file-chips';
        chips.style.display = 'none';

        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(box);
        wrap.appendChild(chips);
        wrap.appendChild(input);

        input.style.position = 'absolute';
        input.style.width = '1px';
        input.style.height = '1px';
        input.style.opacity = '0';
        input.style.pointerEvents = 'none';
        input.style.padding = '0';

        function syncDisplay() {
            const files = Array.from(input.files || []);
            const titleEl = box.querySelector('.custom-file-title');
            if (files.length === 0) {
                titleEl.textContent = input.multiple ? 'Pilih atau seret beberapa file ke sini' : 'Pilih atau seret file ke sini';
                chips.style.display = 'none';
                chips.innerHTML = '';
                return;
            }
            titleEl.textContent = files.length === 1 ? files[0].name : files.length + ' file dipilih';
            chips.style.display = 'flex';
            chips.innerHTML = files.map(f =>
                `<span class="custom-file-chip">${f.name.replace(/</g, '&lt;')} <span style="opacity:.7">(${formatBytes(f.size)})</span></span>`
            ).join('') + '<button type="button" class="custom-file-clear">Hapus pilihan</button>';

            chips.querySelector('.custom-file-clear').addEventListener('click', function(e) {
                e.stopPropagation();
                input.value = '';
                syncDisplay();
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }

        box.addEventListener('click', function() {
            input.click();
        });
        box.addEventListener('dragover', function(e) {
            e.preventDefault();
            box.classList.add('is-dragover');
        });
        box.addEventListener('dragleave', function() {
            box.classList.remove('is-dragover');
        });
        box.addEventListener('drop', function(e) {
            e.preventDefault();
            box.classList.remove('is-dragover');
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                input.files = e.dataTransfer.files;
                syncDisplay();
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        input.addEventListener('change', syncDisplay);
        input._syncCustomFile = syncDisplay;
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('input[type="file"].f-input, input[type="file"].form-control').forEach(enhanceFileInput);
    });
})();

/* ── Custom Textarea Enhancer (Auto-Grow + Character Counter) ── */
(function() {
    function enhanceTextarea(ta) {
        if (!ta || ta.dataset.taEnhanced === '1' || ta.classList.contains('sr-only')) return;
        ta.dataset.taEnhanced = '1';

        const wrap = document.createElement('div');
        wrap.className = 'custom-textarea-wrap';

        const meta = document.createElement('div');
        meta.className = 'custom-textarea-meta';

        ta.parentNode.insertBefore(wrap, ta);
        wrap.appendChild(ta);
        wrap.appendChild(meta);

        const maxLen = ta.getAttribute('maxlength');

        function sync() {
            const len = (ta.value || '').length;
            meta.textContent = maxLen ? (len + ' / ' + maxLen + ' karakter') : (len + ' karakter');
            ta.style.overflowY = 'hidden';
            ta.style.height = 'auto';
            if (ta.offsetParent !== null) {
                const nextH = Math.max(ta.scrollHeight, 84);
                ta.style.height = nextH + 'px';
            }
        }

        ta._syncTextarea = sync;
        ta.addEventListener('input', sync);
        sync();
    }

    window.syncCustomTextareas = function(scope) {
        const root = scope || document;
        root.querySelectorAll('textarea.f-input, textarea.form-control').forEach(function(ta) {
            if (typeof ta._syncTextarea === 'function') {
                ta._syncTextarea();
            } else {
                enhanceTextarea(ta);
            }
        });
    };

    document.addEventListener('DOMContentLoaded', function() {
        window.syncCustomTextareas(document);
    });
})();

/* ── Warga Select + Isi Sendiri Helper ── */
window.onWargaComboSelect = function(fieldId, selectedVal) {
    const hidden = document.getElementById(fieldId);
    const customInput = document.getElementById(fieldId + '_custom');
    if (!hidden || !customInput) return;

    if (selectedVal === '__custom__') {
        customInput.style.display = 'block';
        hidden.value = customInput.value;
        customInput.focus();
    } else {
        customInput.style.display = 'none';
        hidden.value = selectedVal;
    }
    hidden.dispatchEvent(new Event('input', { bubbles: true }));
    hidden.dispatchEvent(new Event('change', { bubbles: true }));
};

window.onWargaComboCustomInput = function(fieldId, val) {
    const hidden = document.getElementById(fieldId);
    if (!hidden) return;
    hidden.value = val;
    hidden.dispatchEvent(new Event('input', { bubbles: true }));
    hidden.dispatchEvent(new Event('change', { bubbles: true }));
};

window.setWargaFieldValue = function(fieldId, value) {
    const hidden = document.getElementById(fieldId);
    const select = document.getElementById(fieldId + '_select');
    const customInput = document.getElementById(fieldId + '_custom');
    if (!hidden || !select || !customInput) {
        if (hidden) hidden.value = value || '';
        return;
    }

    const val = String(value || '').trim();
    if (val === '') {
        select.value = '';
        customInput.value = '';
        customInput.style.display = 'none';
        hidden.value = '';
        return;
    }

    const matchedOpt = Array.from(select.options).find(opt =>
        opt.value !== '' && opt.value !== '__custom__' && opt.value.toLowerCase() === val.toLowerCase()
    );

    if (matchedOpt) {
        select.value = matchedOpt.value;
        customInput.value = '';
        customInput.style.display = 'none';
        hidden.value = matchedOpt.value;
    } else {
        select.value = '__custom__';
        customInput.value = val;
        customInput.style.display = 'block';
        hidden.value = val;
    }
    hidden.dispatchEvent(new Event('input', { bubbles: true }));
    hidden.dispatchEvent(new Event('change', { bubbles: true }));
};

if (window.innerWidth < 768) {
    const mobBtn = document.getElementById('mob-toggle');
    if (mobBtn) mobBtn.style.display = 'flex';
}
window.addEventListener('resize', function() {
    const btn = document.getElementById('mob-toggle');
    if (window.innerWidth < 768) {
        if (btn) btn.style.display = 'flex';
    } else {
        if (btn) btn.style.display = 'none';
        document.getElementById('sidebar')?.classList.remove('open');
        document.getElementById('mob-overlay')?.classList.remove('show');
    }
});

window.openSideDrawer = function(target) {
    const el = typeof target === 'string' ? document.getElementById(target) : target;
    if (!el) return;
    if (el._drawerTimer) {
        clearTimeout(el._drawerTimer);
        el._drawerTimer = null;
    }
    el.classList.remove('hidden', 'is-closing');
    if (el.style.display === 'none') {
        el.style.display = 'flex';
    }
    void el.offsetWidth;
    el.classList.add('is-open');
    if (window.syncCustomTextareas) {
        window.syncCustomTextareas(el);
    }
    if (window.ensureSideDrawerResizeToggle) {
        window.ensureSideDrawerResizeToggle(el);
    }
};

window.ensureSideDrawerResizeToggle = function(backdrop) {
    const panel = backdrop?.querySelector('.side-drawer-panel');
    if (!panel) return;

    // Left-edge draggable resize handle
    if (!panel.querySelector('.sd-drag-handle')) {
        const handle = document.createElement('div');
        handle.className = 'sd-drag-handle';
        handle.title = 'Geser kiri/kanan untuk mengubah ukuran pop-up';
        handle.setAttribute('aria-label', 'Geser untuk mengubah ukuran pop-up');

        handle.addEventListener('pointerdown', function(e) {
            e.preventDefault();
            handle.setPointerCapture(e.pointerId);
            const startX = e.clientX;
            const startWidth = panel.getBoundingClientRect().width;
            panel.classList.add('is-resizing');
            panel.classList.remove('is-expanded');

            const onMove = function(ev) {
                const delta = startX - ev.clientX;
                const minW = Math.min(360, window.innerWidth * 0.9);
                const maxW = Math.floor(window.innerWidth * 0.96);
                const nextW = Math.max(minW, Math.min(maxW, startWidth + delta));
                panel.style.width = nextW + 'px';
                panel.style.maxWidth = nextW + 'px';
            };

            const onUp = function() {
                panel.classList.remove('is-resizing');
                handle.removeEventListener('pointermove', onMove);
                handle.removeEventListener('pointerup', onUp);
                handle.removeEventListener('pointercancel', onUp);
                const toggleBtn = panel.querySelector('.sd-resize-toggle');
                if (toggleBtn) {
                    const isWide = panel.getBoundingClientRect().width >= Math.min(980, window.innerWidth * 0.85);
                    toggleBtn.title = isWide ? 'Perkecil pop-up' : 'Perbesar pop-up';
                    toggleBtn.innerHTML = isWide ? '&#x2750;' : '&#x26F6;';
                }
            };

            handle.addEventListener('pointermove', onMove);
            handle.addEventListener('pointerup', onUp);
            handle.addEventListener('pointercancel', onUp);
        });

        panel.insertBefore(handle, panel.firstChild);
    }

    if (panel.querySelector('.sd-resize-toggle')) return;
    const header = panel.querySelector('.g-card-header') || panel.children[1] || panel.firstElementChild;
    if (!header || header.classList.contains('sd-drag-handle')) return;

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'sd-resize-toggle inline-flex items-center justify-center w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-bold transition cursor-pointer shrink-0 mr-2';
    btn.title = 'Perbesar pop-up';
    btn.setAttribute('aria-label', 'Perbesar atau perkecil pop-up');
    btn.innerHTML = '&#x26F6;';
    btn.addEventListener('click', function() {
        panel.style.width = '';
        panel.style.maxWidth = '';
        const expanded = panel.classList.toggle('is-expanded');
        btn.title = expanded ? 'Perkecil pop-up' : 'Perbesar pop-up';
        btn.innerHTML = expanded ? '&#x2750;' : '&#x26F6;';
    });

    const firstEl = header.firstElementChild;
    if (firstEl) {
        const leftWrap = document.createElement('div');
        leftWrap.className = 'flex items-center gap-2 min-w-0';
        header.insertBefore(leftWrap, firstEl);
        leftWrap.appendChild(btn);
        leftWrap.appendChild(firstEl);
    } else {
        header.insertBefore(btn, header.firstChild);
    }
};

window.closeSideDrawer = function(target) {
    const el = typeof target === 'string' ? document.getElementById(target) : target;
    if (!el) return;
    if (el._drawerTimer) clearTimeout(el._drawerTimer);
    el.classList.remove('is-open');
    el.classList.add('is-closing');
    el._drawerTimer = setTimeout(function() {
        el.classList.remove('is-closing');
        if (el.hasAttribute('data-drawer-display')) {
            el.style.display = 'none';
        } else {
            el.classList.add('hidden');
        }
        el._drawerTimer = null;
    }, 260);
};

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.side-drawer-backdrop.is-open').forEach(function(el) {
            window.closeSideDrawer(el);
        });
        if (window.DesaDatePicker) window.DesaDatePicker.close();
        if (window.DesaSelectPicker) window.DesaSelectPicker.close();
    }
});

/* ── Custom Indonesian Calendar Date Picker ── */
(function() {
    const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const WEEKDAYS = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    let popup = null;
    let activeInput = null;
    let viewYear = new Date().getFullYear();
    let viewMonth = new Date().getMonth();
    let viewMode = 'days'; // days | months | years | decades

    function pad(n) { return n < 10 ? '0' + n : String(n); }
    function formatYmd(y, m, d) { return y + '-' + pad(m + 1) + '-' + pad(d); }

    function parseYmd(val) {
        if (!val || !/^\d{4}-\d{2}-\d{2}$/.test(val)) return null;
        const parts = val.split('-').map(Number);
        return { y: parts[0], m: parts[1] - 1, d: parts[2] };
    }

    function positionPopup() {
        if (!popup || !activeInput) return;
        const rect = activeInput.getBoundingClientRect();
        const popW = 296;
        const popH = popup.offsetHeight || 340;
        let left = rect.left;
        if (left + popW > window.innerWidth - 12) {
            left = Math.max(12, window.innerWidth - popW - 12);
        }
        let top = rect.bottom + 6;
        if (top + popH > window.innerHeight - 12 && rect.top - popH - 6 > 12) {
            top = rect.top - popH - 6;
        }
        popup.style.left = left + 'px';
        popup.style.top = top + 'px';
    }

    function selectDate(y, m, d) {
        if (!activeInput) return;
        activeInput.value = formatYmd(y, m, d);
        activeInput.dispatchEvent(new Event('input', { bubbles: true }));
        activeInput.dispatchEvent(new Event('change', { bubbles: true }));
        close();
    }

    function render() {
        if (!popup) return;
        const today = new Date();
        const selected = activeInput ? parseYmd(activeInput.value) : null;
        let bodyHtml = '';
        let headerCenterHtml = '';

        const decadeStart = Math.floor(viewYear / 10) * 10;
        const centuryStart = Math.floor(viewYear / 100) * 100;

        if (viewMode === 'decades') {
            headerCenterHtml = `<button type="button" class="custom-dp-title-btn is-active" data-mode="years">${centuryStart}–${centuryStart + 99}</button>`;
            let cells = '';
            for (let i = -1; i <= 10; i++) {
                const dStart = centuryStart + (i * 10);
                const dEnd = dStart + 9;
                const isMuted = i < 0 || i > 9;
                const isSel = viewYear >= dStart && viewYear <= dEnd;
                cells += `<button type="button" class="custom-dp-cell-lg ${isSel ? 'is-selected' : ''} ${isMuted ? 'opacity-50' : ''}" data-pick-decade="${dStart}" style="font-size:.72rem">${dStart}–${dEnd}</button>`;
            }
            bodyHtml = `<div class="custom-dp-grid-3">${cells}</div>`;
        } else if (viewMode === 'years') {
            headerCenterHtml = `<button type="button" class="custom-dp-title-btn is-active" data-mode="decades">${decadeStart}–${decadeStart + 9}</button>`;
            let cells = '';
            for (let y = decadeStart - 1; y <= decadeStart + 10; y++) {
                const isMuted = y < decadeStart || y > decadeStart + 9;
                const isSel = y === viewYear;
                cells += `<button type="button" class="custom-dp-cell-lg ${isSel ? 'is-selected' : ''} ${isMuted ? 'opacity-50' : ''}" data-pick-year="${y}">${y}</button>`;
            }
            bodyHtml = `<div class="custom-dp-grid-3">${cells}</div>`;
        } else if (viewMode === 'months') {
            headerCenterHtml = `<button type="button" class="custom-dp-title-btn" data-mode="years">${viewYear}</button>`;
            bodyHtml = `<div class="custom-dp-grid-3">` + MONTHS_SHORT.map((name, idx) =>
                `<button type="button" class="custom-dp-cell-lg ${idx === viewMonth ? 'is-selected' : ''}" data-pick-month="${idx}">${name}</button>`
            ).join('') + `</div>`;
        } else {
            headerCenterHtml = `
                <button type="button" class="custom-dp-title-btn" data-mode="months">${MONTHS[viewMonth]}</button>
                <button type="button" class="custom-dp-title-btn" data-mode="years">${viewYear}</button>
            `;
            const firstDay = new Date(viewYear, viewMonth, 1).getDay();
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
            const prevMonthDays = new Date(viewYear, viewMonth, 0).getDate();

            let daysHtml = '';
            for (let i = firstDay - 1; i >= 0; i--) {
                const d = prevMonthDays - i;
                const pm = viewMonth === 0 ? 11 : viewMonth - 1;
                const py = viewMonth === 0 ? viewYear - 1 : viewYear;
                daysHtml += `<button type="button" class="custom-dp-day is-muted" data-y="${py}" data-m="${pm}" data-d="${d}">${d}</button>`;
            }

            for (let d = 1; d <= daysInMonth; d++) {
                const isToday = d === today.getDate() && viewMonth === today.getMonth() && viewYear === today.getFullYear();
                const isSel = selected && d === selected.d && viewMonth === selected.m && viewYear === selected.y;
                const cls = ['custom-dp-day', isToday ? 'is-today' : '', isSel ? 'is-selected' : ''].filter(Boolean).join(' ');
                daysHtml += `<button type="button" class="${cls}" data-y="${viewYear}" data-m="${viewMonth}" data-d="${d}">${d}</button>`;
            }

            const totalCells = firstDay + daysInMonth;
            const trailing = (7 - (totalCells % 7)) % 7;
            for (let d = 1; d <= trailing; d++) {
                const nm = viewMonth === 11 ? 0 : viewMonth + 1;
                const ny = viewMonth === 11 ? viewYear + 1 : viewYear;
                daysHtml += `<button type="button" class="custom-dp-day is-muted" data-y="${ny}" data-m="${nm}" data-d="${d}">${d}</button>`;
            }

            bodyHtml = `
                <div class="custom-dp-weekdays">${WEEKDAYS.map(w => `<div>${w}</div>`).join('')}</div>
                <div class="custom-dp-days">${daysHtml}</div>
            `;
        }

        popup.innerHTML = `
            <div class="custom-dp-header">
                <button type="button" class="custom-dp-nav" data-nav="-1" title="Sebelumnya">&lsaquo;</button>
                <div class="custom-dp-selects">${headerCenterHtml}</div>
                <button type="button" class="custom-dp-nav" data-nav="1" title="Berikutnya">&rsaquo;</button>
            </div>
            ${bodyHtml}
            <div class="custom-dp-footer">
                <button type="button" class="custom-dp-foot-btn" data-act="today">Hari Ini</button>
                <button type="button" class="custom-dp-foot-btn" data-act="clear">Kosongkan</button>
            </div>
        `;

        positionPopup();
    }

    function ensurePopup() {
        if (popup) return;
        popup = document.createElement('div');
        popup.className = 'custom-datepicker';

        popup.addEventListener('mousedown', function(e) {
            e.stopPropagation();
        });

        popup.addEventListener('click', function(e) {
            e.stopPropagation();
            const btn = e.target.closest('button');
            if (!btn) return;

            if (btn.dataset.nav !== undefined) {
                const delta = Number(btn.dataset.nav);
                if (viewMode === 'decades') {
                    viewYear += delta * 100;
                } else if (viewMode === 'years') {
                    viewYear += delta * 10;
                } else if (viewMode === 'months') {
                    viewYear += delta;
                } else {
                    viewMonth += delta;
                    if (viewMonth < 0) { viewMonth = 11; viewYear--; }
                    if (viewMonth > 11) { viewMonth = 0; viewYear++; }
                }
                render();
                return;
            }

            if (btn.dataset.mode !== undefined) {
                viewMode = btn.dataset.mode;
                render();
                return;
            }

            if (btn.dataset.pickDecade !== undefined) {
                viewYear = Number(btn.dataset.pickDecade);
                viewMode = 'years';
                render();
                return;
            }

            if (btn.dataset.pickYear !== undefined) {
                viewYear = Number(btn.dataset.pickYear);
                viewMode = 'months';
                render();
                return;
            }

            if (btn.dataset.pickMonth !== undefined) {
                viewMonth = Number(btn.dataset.pickMonth);
                viewMode = 'days';
                render();
                return;
            }

            if (btn.dataset.y !== undefined) {
                selectDate(Number(btn.dataset.y), Number(btn.dataset.m), Number(btn.dataset.d));
                return;
            }

            if (btn.dataset.act === 'today') {
                const now = new Date();
                selectDate(now.getFullYear(), now.getMonth(), now.getDate());
                return;
            }

            if (btn.dataset.act === 'clear') {
                if (activeInput && !activeInput.required) {
                    activeInput.value = '';
                    activeInput.dispatchEvent(new Event('change', { bubbles: true }));
                }
                close();
            }
        });

        document.body.appendChild(popup);
    }

    function open(input) {
        if (!input || input.disabled || input.readOnly) return;
        activeInput = input;
        viewMode = 'days';
        const parsed = parseYmd(input.value);
        if (parsed) {
            viewYear = parsed.y;
            viewMonth = parsed.m;
        } else {
            const now = new Date();
            viewYear = now.getFullYear();
            viewMonth = now.getMonth();
        }
        ensurePopup();
        popup.style.display = 'block';
        render();
    }

    function close() {
        if (popup) popup.style.display = 'none';
        activeInput = null;
    }

    document.addEventListener('click', function(e) {
        if (popup && popup.contains(e.target)) return;
        const input = e.target.closest('input[type="date"]');
        if (input) {
            e.preventDefault();
            open(input);
            return;
        }
        if (popup && popup.style.display === 'block') {
            close();
        }
    });

    window.addEventListener('scroll', positionPopup, true);
    window.addEventListener('resize', positionPopup);
    window.DesaDatePicker = { open, close };
})();

/* ── Custom Select Option Popover ── */
(function() {
    let spPopup = null;
    let activeSelect = null;
    let filterText = '';

    function positionSp() {
        if (!spPopup || !activeSelect) return;
        const rect = activeSelect.getBoundingClientRect();
        const width = Math.max(rect.width, 200);
        spPopup.style.width = Math.min(width, window.innerWidth - 24) + 'px';
        const popH = spPopup.offsetHeight || 260;
        let left = rect.left;
        if (left + width > window.innerWidth - 12) {
            left = Math.max(12, window.innerWidth - width - 12);
        }
        let top = rect.bottom + 5;
        if (top + popH > window.innerHeight - 12 && rect.top - popH - 5 > 12) {
            top = rect.top - popH - 5;
        }
        spPopup.style.left = left + 'px';
        spPopup.style.top = top + 'px';
    }

    function renderOptions() {
        if (!spPopup || !activeSelect) return;
        const listEl = spPopup.querySelector('.custom-select-list');
        if (!listEl) return;
        const q = filterText.trim().toLowerCase();
        const opts = Array.from(activeSelect.options);
        const filtered = opts.filter(o => q === '' || o.text.toLowerCase().includes(q));

        if (filtered.length === 0) {
            listEl.innerHTML = '<div class="custom-select-empty">Tidak ada pilihan yang cocok</div>';
            positionSp();
            return;
        }

        listEl.innerHTML = filtered.map((opt) => {
            const origIndex = opts.indexOf(opt);
            const isSel = opt.value === activeSelect.value;
            return `<button type="button" class="custom-select-option ${isSel ? 'is-selected' : ''}" data-idx="${origIndex}" ${opt.disabled ? 'disabled' : ''}>
                <span>${opt.text.replace(/</g, '&lt;')}</span>
                ${isSel ? '<span style="font-weight:800">&#10003;</span>' : ''}
            </button>`;
        }).join('');

        positionSp();
    }

    function ensureSpPopup() {
        if (spPopup) return;
        spPopup = document.createElement('div');
        spPopup.className = 'custom-select-popover';

        spPopup.addEventListener('mousedown', function(e) {
            e.stopPropagation();
        });

        spPopup.addEventListener('click', function(e) {
            e.stopPropagation();
            const optBtn = e.target.closest('.custom-select-option');
            if (!optBtn || optBtn.disabled || !activeSelect) return;

            const idx = Number(optBtn.dataset.idx);
            activeSelect.selectedIndex = idx;
            activeSelect.dispatchEvent(new Event('input', { bubbles: true }));
            activeSelect.dispatchEvent(new Event('change', { bubbles: true }));
            close();
        });

        spPopup.addEventListener('input', function(e) {
            if (e.target.classList.contains('custom-select-search')) {
                filterText = e.target.value;
                renderOptions();
            }
        });

        document.body.appendChild(spPopup);
    }

    function open(selectEl) {
        if (!selectEl || selectEl.disabled || selectEl.multiple) return;
        if (activeSelect === selectEl && spPopup && spPopup.style.display === 'block') {
            close();
            return;
        }
        activeSelect = selectEl;
        filterText = '';
        ensureSpPopup();

        const showSearch = selectEl.options.length > 7 || selectEl.hasAttribute('data-searchable');
        spPopup.innerHTML = (showSearch
            ? '<div class="custom-select-search-wrap"><input type="text" class="custom-select-search" placeholder="Cari pilihan..."></div>'
            : '') + '<div class="custom-select-list"></div>';

        spPopup.style.display = 'block';
        renderOptions();

        const selBtn = spPopup.querySelector('.custom-select-option.is-selected');
        if (selBtn) selBtn.scrollIntoView({ block: 'nearest' });

        if (showSearch) {
            const searchInput = spPopup.querySelector('.custom-select-search');
            if (searchInput) setTimeout(() => searchInput.focus(), 20);
        }
    }

    function close() {
        if (spPopup) spPopup.style.display = 'none';
        activeSelect = null;
    }

    document.addEventListener('mousedown', function(e) {
        if (spPopup && spPopup.contains(e.target)) return;
        const sel = e.target.closest('select.f-input, select.form-control, select.form-select');
        if (sel && !sel.hasAttribute('data-native-select') && !sel.multiple) {
            e.preventDefault();
            open(sel);
            return;
        }
        if (spPopup && spPopup.style.display === 'block') {
            close();
        }
    });

    window.addEventListener('scroll', positionSp, true);
    window.addEventListener('resize', positionSp);
    window.DesaSelectPicker = { open, close };
})();

/* ── Custom File Upload Enhancer ── */
(function() {
    function formatBytes(bytes) {
        if (!bytes) return '0 B';
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1048576).toFixed(1) + ' MB';
    }

    function enhanceFileInput(input) {
        if (!input || input.dataset.fileEnhanced === '1') return;
        if (input.classList.contains('dropzone-input') || input.style.display === 'none') return;
        input.dataset.fileEnhanced = '1';

        const wrap = document.createElement('div');
        wrap.className = 'custom-file-wrap';

        const box = document.createElement('div');
        box.className = 'custom-file-box';

        const acceptText = input.getAttribute('accept')
            ? 'Format: ' + input.getAttribute('accept').replace(/image\//g, '').toUpperCase()
            : (input.multiple ? 'Seret atau klik untuk memilih beberapa file' : 'Seret atau klik untuk memilih file');

        box.innerHTML = `
            <div class="custom-file-icon">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
            </div>
            <div class="custom-file-body">
                <div class="custom-file-title">${input.multiple ? 'Pilih atau seret beberapa file ke sini' : 'Pilih atau seret file ke sini'}</div>
                <div class="custom-file-sub">${acceptText}</div>
            </div>
            <span class="custom-file-action">${input.multiple ? 'Pilih File' : 'Unggah'}</span>
        `;

        const chips = document.createElement('div');
        chips.className = 'custom-file-chips';
        chips.style.display = 'none';

        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(box);
        wrap.appendChild(chips);
        wrap.appendChild(input);

        input.style.position = 'absolute';
        input.style.width = '1px';
        input.style.height = '1px';
        input.style.opacity = '0';
        input.style.pointerEvents = 'none';
        input.style.padding = '0';

        function syncDisplay() {
            const files = Array.from(input.files || []);
            const titleEl = box.querySelector('.custom-file-title');
            if (files.length === 0) {
                titleEl.textContent = input.multiple ? 'Pilih atau seret beberapa file ke sini' : 'Pilih atau seret file ke sini';
                chips.style.display = 'none';
                chips.innerHTML = '';
                return;
            }
            titleEl.textContent = files.length === 1 ? files[0].name : files.length + ' file dipilih';
            chips.style.display = 'flex';
            chips.innerHTML = files.map(f =>
                `<span class="custom-file-chip">${f.name.replace(/</g, '&lt;')} <span style="opacity:.7">(${formatBytes(f.size)})</span></span>`
            ).join('') + '<button type="button" class="custom-file-clear">Hapus pilihan</button>';

            chips.querySelector('.custom-file-clear').addEventListener('click', function(e) {
                e.stopPropagation();
                input.value = '';
                syncDisplay();
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }

        box.addEventListener('click', function() {
            input.click();
        });
        box.addEventListener('dragover', function(e) {
            e.preventDefault();
            box.classList.add('is-dragover');
        });
        box.addEventListener('dragleave', function() {
            box.classList.remove('is-dragover');
        });
        box.addEventListener('drop', function(e) {
            e.preventDefault();
            box.classList.remove('is-dragover');
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                input.files = e.dataTransfer.files;
                syncDisplay();
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        input.addEventListener('change', syncDisplay);
        input._syncCustomFile = syncDisplay;
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('input[type="file"].f-input, input[type="file"].form-control').forEach(enhanceFileInput);
    });
})();

/* ── Custom Textarea Enhancer (Auto-Grow + Character Counter) ── */
(function() {
    function enhanceTextarea(ta) {
        if (!ta || ta.dataset.taEnhanced === '1' || ta.classList.contains('sr-only')) return;
        ta.dataset.taEnhanced = '1';

        const wrap = document.createElement('div');
        wrap.className = 'custom-textarea-wrap';

        const meta = document.createElement('div');
        meta.className = 'custom-textarea-meta';

        ta.parentNode.insertBefore(wrap, ta);
        wrap.appendChild(ta);
        wrap.appendChild(meta);

        const maxLen = ta.getAttribute('maxlength');

        function sync() {
            const len = (ta.value || '').length;
            meta.textContent = maxLen ? (len + ' / ' + maxLen + ' karakter') : (len + ' karakter');
            ta.style.overflowY = 'hidden';
            ta.style.height = 'auto';
            if (ta.offsetParent !== null) {
                const nextH = Math.max(ta.scrollHeight, 84);
                ta.style.height = nextH + 'px';
            }
        }

        ta._syncTextarea = sync;
        ta.addEventListener('input', sync);
        sync();
    }

    window.syncCustomTextareas = function(scope) {
        const root = scope || document;
        root.querySelectorAll('textarea.f-input, textarea.form-control').forEach(function(ta) {
            if (typeof ta._syncTextarea === 'function') {
                ta._syncTextarea();
            } else {
                enhanceTextarea(ta);
            }
        });
    };

    document.addEventListener('DOMContentLoaded', function() {
        window.syncCustomTextareas(document);
    });
})();

/* ── Warga Select + Isi Sendiri Helper ── */
window.onWargaComboSelect = function(fieldId, selectedVal) {
    const hidden = document.getElementById(fieldId);
    const customInput = document.getElementById(fieldId + '_custom');
    if (!hidden || !customInput) return;

    if (selectedVal === '__custom__') {
        customInput.style.display = 'block';
        hidden.value = customInput.value;
        customInput.focus();
    } else {
        customInput.style.display = 'none';
        hidden.value = selectedVal;
    }
    hidden.dispatchEvent(new Event('input', { bubbles: true }));
    hidden.dispatchEvent(new Event('change', { bubbles: true }));
};

window.onWargaComboCustomInput = function(fieldId, val) {
    const hidden = document.getElementById(fieldId);
    if (!hidden) return;
    hidden.value = val;
    hidden.dispatchEvent(new Event('input', { bubbles: true }));
    hidden.dispatchEvent(new Event('change', { bubbles: true }));
};

window.setWargaFieldValue = function(fieldId, value) {
    const hidden = document.getElementById(fieldId);
    const select = document.getElementById(fieldId + '_select');
    const customInput = document.getElementById(fieldId + '_custom');
    if (!hidden || !select || !customInput) {
        if (hidden) hidden.value = value || '';
        return;
    }

    const val = String(value || '').trim();
    if (val === '') {
        select.value = '';
        customInput.value = '';
        customInput.style.display = 'none';
        hidden.value = '';
        return;
    }

    const matchedOpt = Array.from(select.options).find(opt =>
        opt.value !== '' && opt.value !== '__custom__' && opt.value.toLowerCase() === val.toLowerCase()
    );

    if (matchedOpt) {
        select.value = matchedOpt.value;
        customInput.value = '';
        customInput.style.display = 'none';
        hidden.value = matchedOpt.value;
    } else {
        select.value = '__custom__';
        customInput.value = val;
        customInput.style.display = 'block';
        hidden.value = val;
    }
    hidden.dispatchEvent(new Event('input', { bubbles: true }));
    hidden.dispatchEvent(new Event('change', { bubbles: true }));
};
</script>

</body>
</html>
