@php
    $isProfilPage = ($editorPage ?? 'portal') === 'profil';
    $publicPreviewUrl = $isProfilPage ? route('portal.desa') : route('portal');
    $heroSlides = $portal->getHeroSlides();
    $ctaText = trim((string) ($portal->hero_cta_text ?? '')) ?: 'Masuk ke Layanan';
    $ctaHref = trim((string) ($portal->hero_cta_url ?? '')) ?: route('login');
@endphp
<x-app-layout>
    <x-slot name="header">Visual Website Editor ({{ $isProfilPage ? 'Profil Desa' : 'Portal Publik' }})</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('admin.dashboard') }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">Konfigurasi Portal &amp; {{ $isProfilPage ? 'Profil Desa' : 'Portal Publik' }}</span>
    </x-slot>

    @push('dw_styles')
    <style>
        /* Biarkan canvas visual editor mengisi area kerja kanan secara penuh sambil mempertahankan sidebar admin */
        #main .page-body {
            padding: 0 !important;
            max-width: none !important;
        }
        .pd-display { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
        html { overflow-x: clip; scroll-behavior: smooth; scroll-padding-top: 8.5rem; }
        .sticky-portal-navbar { position: sticky; top: 7.25rem; left: 0; right: 0; z-index: 25; }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .animate-marquee { display: inline-flex; animation: marquee 32s linear infinite; }
        @keyframes heroKenBurns { 0% { transform: scale(1); } 100% { transform: scale(1.08); } }
        .hero-slide-bg { transform: scale(1); will-change: transform; }
        .hero-slide.is-active .hero-slide-bg { animation: heroKenBurns 6.5s ease-out forwards; }
        /* Org chart styles */
        .org-vline { width: 2px; background-color: #4ade80; margin-left: auto; margin-right: auto; }
        .org-vdrop { position: absolute; top: 0; left: 50%; width: 2px; height: 1.5rem; background-color: #4ade80; transform: translateX(-50%); }
        .org-hline { position: absolute; top: 0; height: 2px; background-color: #4ade80; }
        .org-h-left { left: 50%; right: 0; } .org-h-full { left: 0; right: 0; } .org-h-right { left: 0; right: 50%; }

        /* WYSIWYG Edit Mode Styling (hidden cleanly in Preview Mode) */
        #wy-editor-root.wy-edit-mode [data-wy-section] {
            position: relative;
            transition: outline-color .15s ease, filter .15s ease;
        }
        #wy-editor-root.wy-edit-mode [data-wy-section]:hover {
            outline: 2px dashed rgba(254, 199, 0, 0.9);
            outline-offset: -2px;
        }
        #wy-editor-root.wy-edit-mode [data-wy-section].is-wy-selected {
            outline: 3px solid #FEC700;
            outline-offset: -3px;
        }
        #wy-editor-root.wy-edit-mode [data-wy-badge] {
            display: inline-flex;
        }
        #wy-editor-root.wy-preview-mode [data-wy-badge],
        #wy-editor-root.wy-preview-mode [data-wy-hidden-notice] {
            display: none !important;
        }
        #wy-editor-root.wy-preview-mode [data-wy-section].is-wy-disabled {
            display: none !important;
        }
        #wy-editor-root.wy-edit-mode [data-wy-section].is-wy-disabled > .wy-section-content {
            display: none;
        }
        #wy-editor-root.wy-edit-mode [data-wy-section]:not(.is-wy-disabled) > [data-wy-hidden-notice] {
            display: none;
        }
        #wy-editor-root.wy-edit-mode [data-wy-click-hint]:hover {
            cursor: pointer;
            box-shadow: 0 0 0 2px rgba(254, 199, 0, 0.65);
            border-radius: 6px;
        }
        /* Helper styles for embedded _perangkat_crud */
        #wy-perangkat-modal .f-label { display: block; font-size: .74rem; font-weight: 700; color: #008035; margin-bottom: 4px; }
        #wy-perangkat-modal .f-input { width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; font-size: .84rem; color: #0f172a; background: #fff; }
        #wy-perangkat-modal .badge-green { background: #dcfce7; color: #166534; font-size: .68rem; font-weight: 700; padding: 2px 8px; border-radius: 999px; }
        #wy-perangkat-modal .badge-gray { background: #f1f5f9; color: #475569; font-size: .68rem; font-weight: 700; padding: 2px 8px; border-radius: 999px; }
        #wy-perangkat-modal .btn-secondary { background: #fff; border: 1px solid #cbd5e1; color: #008035; font-size: .75rem; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer; }
        /* Checkerboard background for transparent PNG preview */
        .ai-checkerboard {
            background-color: #f8fafc;
            background-image:
                linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
                linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
            background-size: 16px 16px;
            background-position: 0 0, 0 8px, 8px -8px, -8px 0;
        }
    </style>
    @vite('resources/js/ai-portrait-studio.js')
    @endpush

    <div id="wy-editor-root" class="wy-edit-mode bg-slate-50 text-slate-800 flex flex-col min-h-[calc(100vh-60px)] w-full overflow-x-clip">

        {{-- Sticky Visual Editor Studio Toolbar (di bawah topbar admin, di kanan sidebar admin, di atas kanvas) --}}
        <div id="wy-studio-bar" class="sticky top-[60px] z-[29] min-h-14 py-2 bg-[#005A24] text-white border-b border-[#FEC700]/30 shadow-md px-3 sm:px-5 flex flex-wrap items-center justify-between gap-2 sm:gap-4">
            {{-- Left: Mode Label + Page Switcher --}}
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <div class="hidden xl:block leading-tight pr-3 border-r border-white/15">
                    <span class="block text-[10px] font-extrabold uppercase tracking-wider text-[#FEC700]">Konfigurasi Portal</span>
                    <span class="block text-xs font-semibold text-white/85">Visual Website Editor (WYSIWYG)</span>
                </div>

                {{-- Page Switcher: Portal Publik vs Profil Desa vs Transparansi --}}
                <nav class="inline-flex items-center rounded-xl bg-black/25 p-1 border border-white/10 shrink-0" aria-label="Pilih Halaman Edit">
                    <a href="{{ route('admin.portal_setting.edit', ['page' => 'portal']) }}"
                       class="px-3 py-1 rounded-lg text-xs font-bold transition {{ !$isProfilPage ? 'bg-[#FEC700] text-[#052E16] shadow-xs' : 'text-white/85 hover:text-[#FEC700]' }}">
                        Portal Publik
                    </a>
                    <a href="{{ route('admin.portal_setting.edit', ['page' => 'profil']) }}"
                       class="px-3 py-1 rounded-lg text-xs font-bold transition {{ $isProfilPage ? 'bg-[#FEC700] text-[#052E16] shadow-xs' : 'text-white/85 hover:text-[#FEC700]' }}">
                        Profil Desa
                    </a>
                    <a href="{{ route('admin.portal_setting.transparansi') }}"
                       class="px-3 py-1 rounded-lg text-xs font-bold transition text-white/85 hover:text-[#FEC700]">
                        Transparansi
                    </a>
                </nav>
            </div>

        {{-- Center: Active Section Indicator + Unsaved Badge --}}
        <div class="hidden lg:flex items-center gap-2 min-w-0">
            <span id="wy-active-indicator" class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-white/90 truncate max-w-[260px]">
                <span class="w-2 h-2 rounded-full bg-[#FEC700] shrink-0"></span>
                <span id="wy-active-indicator-text">Klik bagian mana saja untuk edit</span>
            </span>
            <span id="wy-dirty-badge" class="hidden inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-400 text-[#052E16] text-[10px] font-extrabold uppercase tracking-wider shrink-0">
                Belum Disimpan
            </span>
        </div>

        {{-- Right: Edit/Preview Switch + SID Status + Batal / Simpan / Publikasikan --}}
        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            {{-- Mode Edit / Preview --}}
            <div class="inline-flex items-center rounded-xl bg-black/25 p-1 border border-white/10" role="group" aria-label="Mode tampilan editor">
                <button type="button" id="btn-mode-edit"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold transition cursor-pointer bg-[#FEC700] text-[#052E16]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    <span class="hidden md:inline">Mode Edit</span>
                </button>
                <button type="button" id="btn-mode-preview"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold transition cursor-pointer text-white/85 hover:text-[#FEC700]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span class="hidden md:inline">Preview</span>
                </button>
            </div>

            {{-- Compact SID Control Info Popover --}}
            @if(!empty($controlSummary))
                <div class="relative hidden sm:block">
                    <button type="button" id="btn-sid-toggle" title="Status Relasi Platform SID Control"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-[11px] font-semibold text-white/90 cursor-pointer transition">
                        <span class="w-2 h-2 rounded-full {{ $controlSummary['linked'] ? 'bg-[#FEC700]' : 'bg-slate-400' }}"></span>
                        <span class="hidden 2xl:inline">SID Control</span>
                    </button>
                    <div id="sid-popover" class="hidden absolute right-0 top-full mt-2 w-72 rounded-xl bg-white text-slate-800 shadow-2xl border border-slate-200 p-4 z-[160] text-xs space-y-2">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                            <span class="font-extrabold text-[#008035]">Relasi Master Platform</span>
                            <span class="font-bold text-[10px] px-2 py-0.5 rounded bg-[#E3EFE6] text-[#008035]">{{ $controlSummary['label'] }}</span>
                        </div>
                        <p><span class="text-slate-500">Tenant:</span> <strong class="text-[#008035]">{{ $controlSummary['nama_desa'] }}</strong></p>
                        <p><span class="text-slate-500">Operator:</span> <strong>{{ $controlSummary['operator_email'] }}</strong></p>
                        <p><span class="text-slate-500">Paket:</span> <strong>{{ $controlSummary['plan_name'] }}</strong></p>
                        <p><span class="text-slate-500">Faktur:</span> <strong>{{ strtoupper((string) $controlSummary['subscription_status']) }} · {{ $controlSummary['invoice_number'] }}</strong></p>
                    </div>
                </div>
            @endif

            <button type="button" id="btn-wy-cancel"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-bold text-white/90 transition cursor-pointer">
                Batal
            </button>
            <button type="button" id="btn-wy-save" data-wy-action="save"
                    class="px-3 sm:px-3.5 py-1.5 rounded-lg bg-[#008035] hover:bg-[#006B2C] border border-white/25 text-xs font-bold text-white transition cursor-pointer shadow-xs">
                <span class="hidden sm:inline">Simpan Perubahan</span>
                <span class="sm:hidden">Simpan</span>
            </button>
            <button type="button" id="btn-wy-publish" data-wy-action="publish"
                    class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-1.5 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition cursor-pointer shadow-xs">
                <span>Publikasikan</span>
            </button>
        </div>
        </div>

        {{-- Floating Notification Toast --}}
        <div id="wy-toast-wrap" class="fixed top-[124px] right-4 z-[170] max-w-md space-y-2 pointer-events-none">
            @if(session('success'))
                <div class="pointer-events-auto rounded-xl bg-[#008035] text-white px-4 py-3 shadow-xl border border-[#FEC700]/40 text-xs sm:text-sm font-semibold flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full bg-[#FEC700] shrink-0"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="pointer-events-auto rounded-xl bg-red-700 text-white px-4 py-3 shadow-xl border border-red-300 text-xs sm:text-sm font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif
        </div>

        {{-- Unified Form Wrapping Editor Canvas + Slide-Over Inspector --}}
        <form id="wy-master-form" method="POST" action="{{ route('admin.portal_setting.update') }}" enctype="multipart/form-data" class="flex-1 flex flex-col">
        @csrf
        @method('PATCH')
        <input type="hidden" name="_section" value="wysiwyg">
        <input type="hidden" name="_page" value="{{ $editorPage }}">
        <input type="hidden" name="_mode" id="wy-submit-mode" value="save">

        <main id="wy-canvas" class="relative z-10 flex-1 flex flex-col">
            {{-- 1. PORTAL BRAND BAR HIJAU POLOS (Logo & Nama Desa tetap bisa diedit tanpa menu navbar yang tidak bisa diedit) --}}
            <div data-wy-section="brand" data-wy-title="Navbar & Logo Desa" class="relative z-20 bg-[#008035] border-b border-white/10">
                <div class="w-full px-4 sm:px-6 lg:px-10 h-[68px] flex items-center justify-between gap-4">
                    <button type="button" data-wy-open="brand" data-wy-click-hint
                            class="inline-flex items-center gap-3 text-white text-left cursor-pointer focus:outline-none">
                        <x-village-logo :portal="$portal" surface="dark" size="w-9 h-9" rounded="rounded-xl" :wy-bind="true" />
                        <span data-wy-bind="nama_desa" class="font-extrabold text-base sm:text-lg leading-tight tracking-tight whitespace-nowrap">{{ $portal->nama_desa ?? 'Desa Digital' }}</span>
                    </button>

                    <div data-wy-badge class="hidden items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/40 shadow-md text-[11px] font-bold shrink-0">
                        <span>Logo &amp; Nama Desa</span>
                        <button type="button" data-wy-open="brand" class="px-2 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                    </div>
                </div>
            </div>

            @if(!$isProfilPage)
                {{-- BAR PENGUMUMAN --}}
                <div data-wy-section="pengumuman" data-wy-title="Bar Pengumuman Berjalan" class="{{ $portal->pengumuman_aktif ? '' : 'is-wy-disabled' }}">
                    <div data-wy-badge class="hidden absolute top-1.5 right-4 z-20 items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/40 shadow-md text-[11px] font-bold">
                        <span>Pengumuman</span>
                        <button type="button" data-wy-open="pengumuman" class="px-2 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                    </div>
                    <div data-wy-hidden-notice class="bg-amber-50 border-b border-amber-200 px-4 py-2 text-xs text-amber-900 flex items-center justify-between">
                        <span>Bar Pengumuman sedang disembunyikan dari Portal Publik.</span>
                        <button type="button" data-wy-open="pengumuman" class="px-2.5 py-1 rounded bg-[#008035] text-[#FEC700] font-bold cursor-pointer">Aktifkan &amp; Edit</button>
                    </div>
                    <div class="wy-section-content">
                        <div class="bg-yellow-50/95 border-t border-yellow-300/60 border-b border-yellow-200 py-1.5 overflow-hidden flex items-center relative">
                            <div class="inline-flex items-center gap-1.5 bg-[#FEC700] text-[#052E16] font-extrabold px-3 sm:px-4 py-1 rounded-r-lg shadow-sm z-10 flex-shrink-0 text-xs uppercase tracking-wider">
                                <span data-wy-bind="pengumuman_label">{{ $portal->pengumuman_label ?: 'Pengumuman' }}</span>
                            </div>
                            <div class="relative w-full overflow-hidden flex items-center px-4">
                                <div class="animate-marquee whitespace-nowrap flex items-center gap-8 text-[#052E16] font-medium text-xs sm:text-sm">
                                    <span><strong data-wy-bind="pengumuman_judul">{{ $portal->pengumuman_judul }}</strong></span>
                                    <span>Hari Kerja: <strong data-wy-bind="pengumuman_hari">{{ $portal->pengumuman_hari }}</strong></span>
                                    <span>Waktu: <strong data-wy-bind="pengumuman_waktu">{{ $portal->pengumuman_waktu }}</strong></span>
                                    <span><em data-wy-bind="pengumuman_catatan">{{ $portal->pengumuman_catatan }}</em></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. HERO SECTION (Identik Website Publik + Klik Langsung untuk Edit) --}}
                <div data-wy-section="hero" data-wy-title="Hero Section & Slideshow" id="hero-section"
                     class="relative w-full min-h-[82vh] flex flex-col justify-center overflow-hidden bg-[#005A24] text-white py-20">
                    <div data-wy-badge class="hidden absolute top-4 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                        <span>Hero Section</span>
                        <button type="button" data-wy-open="hero" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit Konten &amp; Foto</button>
                    </div>

                    <div id="hero-slider-viewport" class="absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
                        <div id="hero-slider-track" class="flex h-full w-full will-change-transform">
                            @foreach($heroSlides as $idx => $slide)
                                <div class="hero-slide {{ $idx === 0 ? 'is-active' : '' }} w-full h-full flex-shrink-0 relative overflow-hidden">
                                    <div class="hero-slide-bg w-full h-full bg-cover bg-center bg-no-repeat"
                                         @if($idx === 0) id="wy-hero-bg-first" @endif
                                         style="background-image: url('{{ $slide['src'] }}'); background-size: cover; background-position: center;"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="absolute inset-0 pointer-events-none z-[1]"
                         style="background: linear-gradient(180deg, rgba(0, 0, 0, 0.45) 0%, rgba(10, 38, 22, 0.36) 55%, rgba(5, 46, 22, 0.48) 100%);"
                         aria-hidden="true"></div>

                    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-left relative z-10">
                        <h1 data-wy-open="hero" data-wy-click-hint data-wy-bind="hero_judul"
                            class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-5 leading-tight tracking-tight max-w-3xl drop-shadow-sm">{{ $portal->hero_judul }}</h1>
                        <p data-wy-open="hero" data-wy-click-hint data-wy-bind="hero_deskripsi"
                           class="text-white/95 text-base sm:text-lg leading-relaxed max-w-2xl mb-8 sm:mb-10 drop-shadow-sm">{{ $portal->hero_deskripsi }}</p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-start">
                            <a href="{{ $ctaHref }}" data-wy-open="hero" data-wy-click-hint
                               class="inline-flex items-center justify-center gap-2 bg-[#FEC700] text-[#052E16] px-8 py-3.5 rounded-xl font-extrabold text-base sm:text-lg hover:bg-[#FFD426] transition shadow-lg w-fit">
                                <span data-wy-bind="hero_cta_text">{{ $ctaText }}</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @else
                {{-- HALAMAN PROFIL DESA HERO --}}
                <div data-wy-section="brand" data-wy-title="Header Profil Desa" class="relative">
                    <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                        <span>Header Profil Desa</span>
                        <button type="button" data-wy-open="brand" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit Identitas</button>
                    </div>
                    <x-portal-page-hero
                        eyebrow="Informasi Desa"
                        :title="$portal->nama_desa"
                        description="Profil lengkap desa meliputi sambutan pimpinan, tentang desa, sejarah, visi misi, struktural pengurus, geografis, serta potensi dan perekonomian."
                        :breadcrumbs="[['label' => 'Beranda', 'url' => route('portal')], ['label' => 'Profil Desa']]"
                        :flush-bottom="true"
                    />
                </div>
            @endif

            {{-- 3. KATA SAMBUTAN KEPALA DESA (Portal & Profil Desa) --}}
            @php
                $kadesObj = $strukturOrganisasi['pimpinan'] ?? null;
                $kadesNama = trim((string) ($kadesObj?->nama_pegawai ?? '')) ?: ('Kepala Desa ' . $portal->nama_desa);
                $kadesJabatan = $kadesObj?->jabatan ?: 'Kepala Desa';
                $kadesFotoUrl = !empty($portal->sambutan_foto)
                    ? asset('storage/' . ltrim($portal->sambutan_foto, '/'))
                    : ($kadesObj?->display_foto_url ?: asset('images/perangkat/kades.jpg'));
                $sambutanJudul = $portal->sambutan_judul ?: ('Kata Sambutan Kepala ' . ($portal->nama_desa ?? 'Desa'));
                $sambutanKutipan = $portal->sambutan_kutipan ?: ('Transparansi data, kemudahan layanan administrasi dari rumah, dan penguatan ekonomi warga adalah fondasi utama membangun ' . ($portal->nama_desa ?? 'desa') . ' yang mandiri dan berdaya saing.');
                $sambutanIsi = $portal->sambutan_isi ?: "Selamat datang di Portal Resmi {$portal->nama_desa}. Kehadiran portal digital terpadu ini merupakan komitmen Pemerintah Desa untuk menghadirkan pelayanan publik yang cepat, terbuka, dan dapat diakses warga kapan saja tanpa harus mengantre di kantor desa.";
            @endphp
            <div data-wy-section="sambutan" data-wy-title="Kata Sambutan Kepala Desa" class="{{ ($portal->sambutan_aktif ?? true) ? '' : 'is-wy-disabled' }}">
                <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                    <span>Kata Sambutan</span>
                    <button type="button" data-wy-open="sambutan" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                </div>
                <div data-wy-hidden-notice class="bg-[#F6FBF7] border-y border-slate-200 px-6 py-4 text-xs text-slate-600 flex items-center justify-between">
                    <span>Seksi Kata Sambutan Kepala Desa sedang disembunyikan.</span>
                    <button type="button" data-wy-open="sambutan" class="px-3 py-1.5 rounded-lg bg-[#008035] text-[#FEC700] font-bold cursor-pointer">Aktifkan &amp; Edit</button>
                </div>
                <section class="wy-section-content bg-[#F6FBF7] py-16 sm:py-24 border-t border-[#008035]/10">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                            <div class="lg:col-span-5 flex justify-center lg:justify-start">
                                <div data-wy-open="sambutan" data-wy-click-hint class="relative w-full max-w-[380px] sm:max-w-[420px] lg:max-w-[440px] aspect-[4/5]">
                                    <img id="wy-sambutan-foto-preview" data-wy-kades-foto="1" src="{{ $kadesFotoUrl }}" alt="{{ $kadesNama }}" class="w-full h-full object-cover object-top">
                                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#F6FBF7] via-[#F6FBF7]/45 to-transparent" aria-hidden="true"></div>
                                </div>
                            </div>
                            <div class="lg:col-span-7 space-y-5">
                                <h2 data-wy-open="sambutan" data-wy-click-hint data-wy-bind="sambutan_judul"
                                    class="pd-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.04]">{{ $sambutanJudul }}</h2>
                                <blockquote data-wy-open="sambutan" data-wy-click-hint data-wy-bind="sambutan_kutipan"
                                            class="pd-display border-l-4 border-[#FEC700] pl-4 sm:pl-5 py-1 text-lg sm:text-xl font-bold text-[#008035] leading-snug">&ldquo;{{ $sambutanKutipan }}&rdquo;</blockquote>
                                <div data-wy-open="sambutan" data-wy-click-hint data-wy-bind="sambutan_isi"
                                     class="text-sm sm:text-[15px] text-slate-600 leading-relaxed whitespace-pre-line">{{ $sambutanIsi }}</div>
                                <div class="pt-3 border-t border-slate-200/80 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs">
                                    <span @if($kadesObj) data-wy-bind="perangkat_nama_{{ $kadesObj->id_perangkat }}" @endif class="font-extrabold text-sm text-[#008035]">{{ $kadesNama }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="font-semibold text-slate-600">{{ $kadesJabatan }} {{ $portal->nama_desa }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- 4. TENTANG DESA (Seksi Tentang Desa) --}}
            @php
                $tentangKiri  = collect($portal->getTentangParagraphs('left'));
                $tentangKanan = collect($portal->getTentangParagraphs('right'));
                $lead = $tentangKiri->first();
                $kiriSisa = $tentangKiri->slice(1);
            @endphp
            <div data-wy-section="tentang" data-wy-title="Seksi Tentang Desa" class="{{ $portal->tentang_aktif ? '' : 'is-wy-disabled' }}">
                <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                    <span>Seksi Tentang Desa</span>
                    <button type="button" data-wy-open="tentang" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                </div>
                <div data-wy-hidden-notice class="bg-white border-y border-slate-200 px-6 py-4 text-xs text-slate-600 flex items-center justify-between">
                    <span>Seksi Tentang Desa sedang disembunyikan dari Portal Publik.</span>
                    <button type="button" data-wy-open="tentang" class="px-3 py-1.5 rounded-lg bg-[#008035] text-[#FEC700] font-bold cursor-pointer">Aktifkan &amp; Edit</button>
                </div>
                <section id="profil-desa" class="wy-section-content bg-white py-16 sm:py-24">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-start">
                            <div class="lg:col-span-4 space-y-6">
                                <div>
                                    <h2 data-wy-open="tentang" data-wy-click-hint data-wy-bind="tentang_judul"
                                        class="pd-display text-4xl sm:text-5xl font-extrabold text-[#008035] leading-[1.02]">{{ $portal->tentang_judul ?: 'Tentang Desa' }}</h2>
                                    <p data-wy-open="tentang" data-wy-click-hint data-wy-bind="tentang_label"
                                       class="mt-3 text-sm text-slate-500">{{ $portal->tentang_label }}</p>
                                </div>
                                <div class="border-t border-slate-200 pt-4 divide-y divide-slate-200/80 text-sm">
                                    <div class="flex items-center justify-between py-2.5">
                                        <span class="text-slate-500">Luas Wilayah</span>
                                        <span data-wy-bind="geografis_luas" class="font-bold text-[#008035] tabular-nums">{{ $portal->geografis_luas ?: '-' }}</span>
                                    </div>
                                    <div class="flex items-center justify-between py-2.5">
                                        <span class="text-slate-500">Layanan Surat</span>
                                        <span class="font-bold text-[#008035] tabular-nums">{{ $layananTemplates->count() }} Jenis</span>
                                    </div>
                                </div>
                            </div>
                            <div class="lg:col-span-8">
                                <div data-wy-open="tentang" data-wy-click-hint class="{{ !empty($portal->tentang_gambar) ? '' : 'hidden' }} aspect-[16/9] w-full overflow-hidden rounded-2xl bg-slate-100 mb-8 shadow-sm" id="wy-tentang-img-wrap">
                                    <img id="wy-tentang-img-preview" src="{{ $portal->tentang_gambar_url }}" alt="{{ $portal->tentang_judul ?: 'Tentang Desa' }}" class="w-full h-full object-cover">
                                </div>
                                <p data-wy-open="tentang" data-wy-click-hint data-wy-bind="tentang_konten_kiri"
                                   class="pd-display text-xl sm:text-[22px] font-semibold text-[#008035] leading-snug max-w-3xl whitespace-pre-line">{{ $portal->tentang_konten_kiri }}</p>
                                <div data-wy-open="tentang" data-wy-click-hint data-wy-bind="tentang_konten_kanan"
                                     class="mt-6 pt-6 border-t border-slate-200 text-slate-600 text-[15px] leading-[1.8] whitespace-pre-line">{{ $portal->tentang_konten_kanan }}</div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- 5. SEJARAH DESA (Terasering 3 Fase) --}}
            @php
                $sejarahJudul = $portal->sejarah_judul ?: ('Sejarah ' . $portal->nama_desa);
                $sejarahParagraf = $portal->getSejarahParagraphs();
                $sejarahFase = $portal->getSejarahFaseList();
                $faseStyles = [
                    ['li' => 'bg-[#E3EFE6] border-t-4 border-[#006B2C]/40 p-6 sm:p-8 md:min-h-[200px]', 'h3' => 'pd-display text-xl font-bold text-[#008035]', 'p' => 'mt-2 text-sm text-slate-600 leading-relaxed'],
                    ['li' => 'bg-[#006B2C] border-t-4 border-[#FEC700]/60 p-6 sm:p-8 md:min-h-[280px]', 'h3' => 'pd-display text-xl font-bold text-white', 'p' => 'mt-2 text-sm text-white/90 leading-relaxed'],
                    ['li' => 'bg-[#008035] border-t-4 border-[#FEC700] p-6 sm:p-8 md:min-h-[360px]', 'h3' => 'pd-display text-xl font-bold text-[#FEC700]', 'p' => 'mt-2 text-sm text-white/90 leading-relaxed'],
                ];
            @endphp
            <div data-wy-section="sejarah" data-wy-title="Sejarah Desa & 3 Fase" class="{{ ($portal->sejarah_aktif ?? true) ? '' : 'is-wy-disabled' }}">
                <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                    <span>Sejarah Desa</span>
                    <button type="button" data-wy-open="sejarah" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                </div>
                <div data-wy-hidden-notice class="bg-[#F6FBF7] border-y border-slate-200 px-6 py-4 text-xs text-slate-600 flex items-center justify-between">
                    <span>Seksi Sejarah Desa sedang disembunyikan.</span>
                    <button type="button" data-wy-open="sejarah" class="px-3 py-1.5 rounded-lg bg-[#008035] text-[#FEC700] font-bold cursor-pointer">Aktifkan &amp; Edit</button>
                </div>
                <section id="sejarah-desa" class="wy-section-content bg-[#F6FBF7] pt-16 sm:pt-24 border-t border-[#008035]/10">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 pb-12 sm:pb-16">
                            <h2 data-wy-open="sejarah" data-wy-click-hint data-wy-bind="sejarah_judul"
                                class="lg:col-span-5 pd-display text-4xl sm:text-5xl font-extrabold text-[#008035] leading-[1.02]">{{ $sejarahJudul }}</h2>
                            <div data-wy-open="sejarah" data-wy-click-hint data-wy-bind="sejarah_konten"
                                 class="lg:col-span-7 space-y-4 text-[15px] text-slate-600 leading-[1.8] max-w-2xl whitespace-pre-line">{{ implode("\n\n", $sejarahParagraf) }}</div>
                        </div>
                        <ol id="wy-sejarah-fase-ol" class="grid grid-cols-1 md:grid-cols-3 md:items-end">
                            @foreach($sejarahFase as $fIdx => $fase)
                                @php $fs = $faseStyles[$fIdx % 3]; @endphp
                                <li data-wy-open="sejarah" data-wy-click-hint data-wy-fase-item="{{ $fIdx }}" class="{{ $fs['li'] }}">
                                    <h3 data-wy-bind="sejarah_fase_{{ $fIdx }}_title" class="{{ $fs['h3'] }}">{{ $fase['title'] }}</h3>
                                    <p data-wy-bind="sejarah_fase_{{ $fIdx }}_desc" class="{{ $fs['p'] }}">{{ $fase['desc'] }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </section>
            </div>

            {{-- 6. VISI & MISI --}}
            <div data-wy-section="visi_misi" data-wy-title="Visi & Misi Desa" class="{{ $portal->visi_misi_aktif ? '' : 'is-wy-disabled' }}">
                <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                    <span>Visi &amp; Misi</span>
                    <button type="button" data-wy-open="visi_misi" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                </div>
                <div data-wy-hidden-notice class="bg-white border-y border-slate-200 px-6 py-4 text-xs text-slate-600 flex items-center justify-between">
                    <span>Seksi Visi &amp; Misi sedang disembunyikan.</span>
                    <button type="button" data-wy-open="visi_misi" class="px-3 py-1.5 rounded-lg bg-[#008035] text-[#FEC700] font-bold cursor-pointer">Aktifkan &amp; Edit</button>
                </div>
                <section id="visi-misi-desa" class="wy-section-content bg-[#008035] py-16 sm:py-24">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
                            <div class="lg:col-span-7">
                                <h2 class="pd-display text-lg font-bold text-[#FEC700]">Visi</h2>
                                <blockquote data-wy-open="visi_misi" data-wy-click-hint data-wy-bind="visi"
                                            class="pd-display mt-4 text-2xl sm:text-4xl font-bold text-white leading-[1.2] whitespace-pre-line">{{ $portal->visi ?: (\App\Models\PortalSetting::defaults()['visi'] ?? '') }}</blockquote>
                            </div>
                            <div class="lg:col-span-5 lg:border-l lg:border-white/15 lg:pl-12">
                                <h2 class="pd-display text-lg font-bold text-[#FEC700]">Misi</h2>
                                <div data-wy-open="visi_misi" data-wy-click-hint data-wy-bind="misi" class="mt-4">
                                    @include('partials.rich-text', ['text' => $portal->misi ?: (\App\Models\PortalSetting::defaults()['misi'] ?? ''), 'tone' => 'dark', 'textClass' => 'text-white/95 text-[15px] leading-[1.8]'])
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- 7. GEOGRAFIS & WILAYAH --}}
            <div data-wy-section="geografis" data-wy-title="Kondisi Geografis" class="{{ $portal->geografis_aktif ? '' : 'is-wy-disabled' }}">
                <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                    <span>Geografis</span>
                    <button type="button" data-wy-open="geografis" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                </div>
                <div data-wy-hidden-notice class="bg-white border-y border-slate-200 px-6 py-4 text-xs text-slate-600 flex items-center justify-between">
                    <span>Seksi Geografis sedang disembunyikan.</span>
                    <button type="button" data-wy-open="geografis" class="px-3 py-1.5 rounded-lg bg-[#008035] text-[#FEC700] font-bold cursor-pointer">Aktifkan &amp; Edit</button>
                </div>
                <section id="geografis-desa" class="wy-section-content border-b border-[#008035]/10 bg-white py-16 sm:py-20 lg:py-24">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 lg:grid-cols-12 items-end gap-5 lg:gap-12 mb-8 sm:mb-10">
                            <div class="lg:col-span-5">
                                <p class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.18em] text-[#006B2C]">
                                    <span class="h-px w-7 bg-[#FEC700]" aria-hidden="true"></span>
                                    Profil Wilayah
                                </p>
                                <h2 data-wy-open="geografis" data-wy-click-hint data-wy-bind="geografis_judul"
                                    class="pd-display mt-3 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.05]">{{ $portal->geografis_judul ?: 'Geografis Desa' }}</h2>
                            </div>
                            <div class="lg:col-span-7 lg:pb-1">
                                <div data-wy-open="geografis" data-wy-click-hint data-wy-bind="geografis_konten"
                                     class="text-slate-600 text-sm sm:text-[15px] leading-[1.8] max-w-3xl whitespace-pre-line">{{ $portal->geografis_konten }}</div>
                            </div>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-[#008035]/10">
                            @include('partials.geografis-maps', ['mapSuffix' => 'editor', 'bleed' => false])
                        </div>
                    </div>
                </section>
            </div>

            {{-- 8. POTENSI & PEREKONOMIAN DESA --}}
            <div data-wy-section="potensi" data-wy-title="Potensi & Perekonomian Desa">
                <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                    <span>Potensi &amp; Ekonomi</span>
                    <button type="button" data-wy-open="potensi" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                </div>
                <section id="potensi-desa" class="bg-[#F6FBF7] py-16 sm:py-24 border-t border-[#008035]/10">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8">
                            <h2 class="pd-display text-4xl sm:text-5xl font-extrabold text-[#008035] leading-[1.02] max-w-xl">
                                Potensi &amp; Perekonomian Desa
                            </h2>
                            <div class="grid sm:grid-cols-2 gap-3 w-full lg:w-auto lg:min-w-[480px]">
                                <x-portal-action-card :href="route('portal.pariwisata.index')" variant="pariwisata" tone="dark" title="Jelajahi Pariwisata" subtitle="Destinasi & wisata unggulan desa" :compact="true" />
                                <x-portal-action-card :href="route('portal.umkm.index')" variant="umkm" title="Lihat UMKM Desa" subtitle="Produk & pelaku usaha lokal" :compact="true" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 border-t-2 border-[#008035] pt-8">
                            <div class="space-y-4">
                                <h3 data-wy-open="potensi" data-wy-click-hint data-wy-bind="potensi_judul"
                                    class="pd-display text-2xl font-bold text-[#008035]">{{ $portal->potensi_judul ?: 'Potensi Desa' }}</h3>
                                <div data-wy-open="potensi" data-wy-click-hint data-wy-bind="potensi_konten"
                                     class="text-slate-600 text-[15px] leading-[1.8] whitespace-pre-line">{{ $portal->potensi_konten }}</div>
                            </div>
                            <div class="space-y-4 md:border-l md:border-[#008035]/15 md:pl-10">
                                <h3 data-wy-open="potensi" data-wy-click-hint data-wy-bind="perekonomian_judul"
                                    class="pd-display text-2xl font-bold text-[#008035]">{{ $portal->perekonomian_judul ?: 'Perekonomian Desa' }}</h3>
                                <div data-wy-open="potensi" data-wy-click-hint data-wy-bind="perekonomian_konten"
                                     class="text-slate-600 text-[15px] leading-[1.8] whitespace-pre-line">{{ $portal->perekonomian_konten }}</div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            @if(!$isProfilPage)
                {{-- 9. MADING & BERITA (Portal Publik) --}}
                <div data-wy-section="mading" data-wy-title="Mading & Informasi">
                    <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                        <span>Mading Desa</span>
                        <button type="button" data-wy-open="mading" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Kelola</button>
                    </div>
                    @include('partials.mading-beranda')
                </div>
            @else
                {{-- 9B. DEMOGRAFI & STATISTIK PENDUDUK (Profil Desa) --}}
                <div data-wy-section="demografi" data-wy-title="Demografi & Statistik Desa">
                    <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                        <span>Demografi &amp; Kependudukan</span>
                        <button type="button" data-wy-open="demografi" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Info Data</button>
                    </div>
                    <section class="bg-white py-14 border-t border-[#008035]/10">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#006B2C]">Transparansi &amp; Demografi</p>
                                    <h3 class="text-2xl sm:text-3xl font-extrabold text-[#008035]">Statistik Kependudukan Desa</h3>
                                </div>
                                <a href="{{ route('portal.transparansi') }}" class="text-xs font-bold text-[#008035] hover:underline">Halaman Transparansi &rarr;</a>
                            </div>
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                                <div class="rounded-xl bg-[#F6FBF7] border border-slate-200 p-5">
                                    <span class="text-xs text-slate-500">Total Penduduk</span>
                                    <p class="text-2xl font-extrabold font-mono text-[#008035] mt-1">{{ number_format((int) ($indeksDesa['penduduk']['total'] ?? 0), 0, ',', '.') }}</p>
                                </div>
                                <div class="rounded-xl bg-[#F6FBF7] border border-slate-200 p-5">
                                    <span class="text-xs text-slate-500">Kepala Keluarga</span>
                                    <p class="text-2xl font-extrabold font-mono text-[#008035] mt-1">{{ number_format((int) ($indeksDesa['penduduk']['kk'] ?? 0), 0, ',', '.') }}</p>
                                </div>
                                <div class="rounded-xl bg-[#F6FBF7] border border-slate-200 p-5">
                                    <span class="text-xs text-slate-500">Laki-laki</span>
                                    <p class="text-2xl font-extrabold font-mono text-[#008035] mt-1">{{ number_format((int) ($indeksDesa['penduduk']['laki'] ?? 0), 0, ',', '.') }}</p>
                                </div>
                                <div class="rounded-xl bg-[#F6FBF7] border border-slate-200 p-5">
                                    <span class="text-xs text-slate-500">Perempuan</span>
                                    <p class="text-2xl font-extrabold font-mono text-[#008035] mt-1">{{ number_format((int) ($indeksDesa['penduduk']['perempuan'] ?? 0), 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            @endif

            {{-- 10. STRUKTUR ORGANISASI PEMERINTAH DESA (Portal & Profil Desa) --}}
            <div data-wy-section="struktur" data-wy-title="Seksi Struktur Organisasi Pemerintah Desa" class="{{ $portal->struktur_aktif ? '' : 'is-wy-disabled' }}">
                <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                    <span>Seksi Struktur Organisasi Pemerintah Desa</span>
                    <button type="button" data-wy-open="struktur" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit &amp; Pejabat</button>
                </div>
                <div data-wy-hidden-notice class="bg-white border-y border-slate-200 px-6 py-4 text-xs text-slate-600 flex items-center justify-between">
                    <span>Seksi Struktur Organisasi Pemerintah Desa sedang disembunyikan.</span>
                    <button type="button" data-wy-open="struktur" class="px-3 py-1.5 rounded-lg bg-[#008035] text-[#FEC700] font-bold cursor-pointer">Aktifkan &amp; Edit</button>
                </div>
                <div class="wy-section-content">
                    @include('partials.struktur-organisasi')
                </div>
            </div>

            @if(!$isProfilPage)
                {{-- 11. CARA PENGAJUAN SURAT --}}
                <div data-wy-section="cara" data-wy-title="Seksi Cara Pengajuan Surat" class="{{ $portal->cara_aktif ? '' : 'is-wy-disabled' }}">
                    <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                        <span>Seksi Cara Pengajuan Surat</span>
                        <button type="button" data-wy-open="cara" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                    </div>
                    <div data-wy-hidden-notice class="bg-white border-y border-slate-200 px-6 py-4 text-xs text-slate-600 flex items-center justify-between">
                        <span>Seksi Cara Pengajuan Surat sedang disembunyikan.</span>
                        <button type="button" data-wy-open="cara" class="px-3 py-1.5 rounded-lg bg-[#008035] text-[#FEC700] font-bold cursor-pointer">Aktifkan &amp; Edit</button>
                    </div>
                    <div id="cara-pengajuan" class="wy-section-content bg-white py-16 sm:py-20">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                            <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 pb-6 border-b border-slate-200/80 mb-10">
                                <h3 data-wy-open="cara" data-wy-click-hint data-wy-bind="cara_judul"
                                    class="pd-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.04]">{{ $portal->cara_judul ?: 'Cara Pengajuan Surat' }}</h3>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
                                @foreach($portal->getCaraLangkahList() as $cIdx => $c)
                                    <div data-wy-open="cara" data-wy-click-hint class="flex flex-col">
                                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#008035] text-[#FEC700] font-mono font-extrabold text-sm mb-4">
                                            {{ str_pad((string) $c['step'], 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <x-portal-card variant="soft" :interactive="true" padding="p-5" class="flex-1">
                                            <h4 data-wy-bind="cara_step_{{ $cIdx }}_title" class="font-bold text-[#008035] text-base mb-1.5">{{ $c['title'] }}</h4>
                                            <p data-wy-bind="cara_step_{{ $cIdx }}_desc" class="text-slate-600 text-sm leading-relaxed">{{ $c['desc'] }}</p>
                                        </x-portal-card>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 12. JENIS LAYANAN SURAT --}}
                <div data-wy-section="layanan" data-wy-title="Jenis Layanan Surat" class="{{ $portal->layanan_aktif ? '' : 'is-wy-disabled' }}">
                    <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                        <span>Jenis Layanan Surat</span>
                        <button type="button" data-wy-open="layanan" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                    </div>
                    <div data-wy-hidden-notice class="bg-[#F6FBF7] border-y border-slate-200 px-6 py-4 text-xs text-slate-600 flex items-center justify-between">
                        <span>Seksi Jenis Layanan Surat sedang disembunyikan.</span>
                        <button type="button" data-wy-open="layanan" class="px-3 py-1.5 rounded-lg bg-[#008035] text-[#FEC700] font-bold cursor-pointer">Aktifkan &amp; Edit</button>
                    </div>
                    <div id="layanan-surat" class="wy-section-content bg-[#F6FBF7] border-t py-16 sm:py-20 border-slate-200/80">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                            <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 pb-6 border-b border-slate-200 mb-10">
                                <div>
                                    <h3 data-wy-open="layanan" data-wy-click-hint data-wy-bind="layanan_judul"
                                        class="pd-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.04]">{{ $portal->layanan_judul ?: 'Jenis Layanan Surat' }}</h3>
                                    <p data-wy-open="layanan" data-wy-click-hint data-wy-bind="layanan_subjudul"
                                       class="text-slate-600 text-sm sm:text-base mt-3 max-w-2xl leading-relaxed">{{ $portal->layanan_subjudul }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                                @forelse($layananTemplates as $template)
                                    <x-portal-card padding="p-5 sm:p-6" class="flex flex-col h-full">
                                        <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#008035]/80">{{ $template->jenisSurat?->kode_surat ?? 'SURAT' }}</span>
                                        <h4 class="font-bold text-[#008035] mt-2 mb-1.5 text-base">{{ $template->nama_surat ?: ($template->jenisSurat?->nama_surat ?? $template->judul_surat) }}</h4>
                                        <p class="text-slate-600 text-sm leading-relaxed">{{ \Illuminate\Support\Str::limit(strip_tags((string) $template->keterangan), 110) ?: 'Layanan pengajuan online.' }}</p>
                                    </x-portal-card>
                                @empty
                                    <div class="col-span-full bg-white border border-dashed border-slate-300 rounded-xl p-10 text-center text-slate-500 text-sm">
                                        Belum ada layanan surat yang tersedia saat ini.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- 13. FOOTER PORTAL --}}
            <div data-wy-section="footer" data-wy-title="Footer Website" class="{{ $portal->footer_aktif ? '' : 'is-wy-disabled' }}">
                <div data-wy-badge class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-bold">
                    <span>Footer Website</span>
                    <button type="button" data-wy-open="footer" class="px-2.5 py-0.5 rounded bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426] font-extrabold cursor-pointer">✎ Edit</button>
                </div>
                <div data-wy-hidden-notice class="bg-slate-100 border-t border-slate-200 px-6 py-4 text-xs text-slate-600 flex items-center justify-between">
                    <span>Footer Website sedang disembunyikan.</span>
                    <button type="button" data-wy-open="footer" class="px-3 py-1.5 rounded-lg bg-[#008035] text-[#FEC700] font-bold cursor-pointer">Aktifkan &amp; Edit</button>
                </div>
                <div class="wy-section-content">
                    @include('partials.portal-footer')
                </div>
            </div>
        </main>

        {{-- Floating Slide-Over Inspector Drawer (inside master form!) --}}
        @include('admin.portal_setting._wysiwyg_drawer')
    </form>

    {{-- Modal Pengelola Perangkat Desa (outside master form to avoid nested forms) --}}
    <div id="wy-perangkat-modal"
         class="hidden fixed inset-0 z-[150] bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6">
        <div class="relative w-full max-w-5xl max-h-[90vh] bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden">
            <div class="px-5 py-3.5 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0">
                <span class="font-extrabold text-sm">Struktur Pemerintahan &amp; Perangkat Desa</span>
                <button type="button" id="wy-perangkat-close" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer" aria-label="Tutup modal perangkat">&times;</button>
            </div>
            <div class="flex-1 overflow-y-auto p-4 sm:p-5 bg-[#F6FBF7]">
                @include('admin.portal_setting._perangkat_crud', [
                    'perangkatList' => $perangkatList,
                    'wysiwygRedirect' => route('admin.portal_setting.edit', ['page' => $editorPage]),
                ])
            </div>
        </div>
    </div>

    {{-- Modal AI Automatic Background Removal & Half-Body Portrait Studio --}}
    @include('admin.portal_setting._ai_portrait_modal')
    @include('admin.portal_setting._ai_logo_modal')

    @push('dw_scripts')
    <script>
        (function () {
            const editorRoot = document.getElementById('wy-editor-root');
            const form = document.getElementById('wy-master-form');
            const submitModeInput = document.getElementById('wy-submit-mode');
            const drawer = document.getElementById('wy-drawer');
            const backdrop = document.getElementById('wy-drawer-backdrop');
            const drawerTitle = document.getElementById('wy-drawer-title');
            const drawerClose = document.getElementById('wy-drawer-close');
            const drawerDone = document.getElementById('wy-drawer-done');
            const indicatorText = document.getElementById('wy-active-indicator-text');
            const dirtyBadge = document.getElementById('wy-dirty-badge');
            const btnEditMode = document.getElementById('btn-mode-edit');
            const btnPreviewMode = document.getElementById('btn-mode-preview');
            const btnCancel = document.getElementById('btn-wy-cancel');
            const sidBtn = document.getElementById('btn-sid-toggle');
            const sidPop = document.getElementById('sid-popover');
            const perangkatModal = document.getElementById('wy-perangkat-modal');
            const openPerangkatBtn = document.getElementById('btn-open-perangkat-modal');
            const closePerangkatBtn = document.getElementById('wy-perangkat-close');
            const toastWrap = document.getElementById('wy-toast-wrap');
            const publicUrl = @json($publicPreviewUrl);

            let isEditMode = true;
            let isDirty = false;
            let activeSectionKey = null;

            const sectionLabels = {
                brand: 'Identitas, Navbar & Logo Desa',
                pengumuman: 'Bar Pengumuman Berjalan',
                hero: 'Hero Section, Tombol & Slideshow',
                sambutan: 'Kata Sambutan Kepala Desa',
                tentang: 'Seksi Tentang Desa',
                sejarah: 'Sejarah Desa & 3 Fase',
                visi_misi: 'Visi & Misi Desa',
                geografis: 'Kondisi Geografis',
                potensi: 'Potensi & Perekonomian Desa',
                mading: 'Mading Informasi & Berita',
                struktur: 'Seksi Struktur Organisasi Pemerintah Desa',
                cara: 'Seksi Cara Pengajuan Surat',
                layanan: 'Jenis Layanan Surat',
                demografi: 'Demografi & Kependudukan',
                footer: 'Footer Website',
            };

            let toastTimer = null;

            function showToast(message, type = 'success', withPublicLink = false) {
                if (!toastWrap) return;
                if (toastTimer) {
                    clearTimeout(toastTimer);
                    toastTimer = null;
                }
                // Tampilkan maksimal 1 notifikasi pada satu waktu agar tidak menumpuk
                toastWrap.innerHTML = '';

                const el = document.createElement('div');
                const cls = type === 'error'
                    ? 'bg-red-700 border-red-300 text-white'
                    : 'bg-[#008035] border-[#FEC700]/45 text-white';
                el.className = `pointer-events-auto rounded-xl px-4 py-3 shadow-xl border text-xs sm:text-sm font-semibold flex items-center justify-between gap-3 ${cls}`;

                const msgSpan = document.createElement('span');
                msgSpan.textContent = message;
                el.appendChild(msgSpan);

                const actionsWrap = document.createElement('div');
                actionsWrap.className = 'flex items-center gap-2 shrink-0';

                if (withPublicLink && type === 'success') {
                    const a = document.createElement('a');
                    a.href = publicUrl;
                    a.target = '_blank';
                    a.className = 'px-2.5 py-1 rounded bg-[#FEC700] text-[#052E16] text-[11px] font-extrabold hover:bg-[#FFD426]';
                    a.textContent = 'Lihat Web ↗';
                    actionsWrap.appendChild(a);
                }

                const closeBtn = document.createElement('button');
                closeBtn.type = 'button';
                closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
                closeBtn.className = 'w-6 h-6 rounded-md bg-white/10 hover:bg-white/25 text-white inline-flex items-center justify-center font-bold leading-none cursor-pointer';
                closeBtn.textContent = '×';
                closeBtn.addEventListener('click', () => el.remove());
                actionsWrap.appendChild(closeBtn);

                el.appendChild(actionsWrap);
                toastWrap.appendChild(el);
                toastTimer = setTimeout(() => el.remove(), 5000);
            }

            function markDirty(state = true) {
                isDirty = state;
                dirtyBadge?.classList.toggle('hidden', !state);
            }

            function setMode(edit) {
                isEditMode = edit;
                editorRoot?.classList.toggle('wy-edit-mode', edit);
                editorRoot?.classList.toggle('wy-preview-mode', !edit);

                btnEditMode?.classList.toggle('bg-[#FEC700]', edit);
                btnEditMode?.classList.toggle('text-[#052E16]', edit);
                btnEditMode?.classList.toggle('text-white/85', !edit);

                btnPreviewMode?.classList.toggle('bg-[#FEC700]', !edit);
                btnPreviewMode?.classList.toggle('text-[#052E16]', !edit);
                btnPreviewMode?.classList.toggle('text-white/85', edit);

                if (!edit) {
                    closeDrawer();
                    if (indicatorText) indicatorText.textContent = 'Mode Preview (Tampilan Pengunjung)';
                } else if (indicatorText) {
                    indicatorText.textContent = activeSectionKey ? `Mengedit: ${sectionLabels[activeSectionKey] || activeSectionKey}` : 'Klik bagian mana saja untuk edit';
                }
            }

            function openDrawer(sectionKey) {
                if (!isEditMode) return;
                activeSectionKey = sectionKey;

                document.querySelectorAll('[data-wy-panel]').forEach((p) => {
                    p.classList.toggle('hidden', p.getAttribute('data-wy-panel') !== sectionKey);
                });
                document.querySelectorAll('[data-wy-section]').forEach((s) => {
                    s.classList.toggle('is-wy-selected', s.getAttribute('data-wy-section') === sectionKey);
                });

                const label = sectionLabels[sectionKey] || sectionKey;
                if (drawerTitle) drawerTitle.textContent = label;
                if (indicatorText) indicatorText.textContent = `Mengedit: ${label}`;

                backdrop?.classList.remove('hidden');
                drawer?.classList.remove('translate-x-full');
            }

            function closeDrawer() {
                drawer?.classList.add('translate-x-full');
                backdrop?.classList.add('hidden');
                document.querySelectorAll('[data-wy-section]').forEach((s) => s.classList.remove('is-wy-selected'));
                activeSectionKey = null;
                if (isEditMode && indicatorText) {
                    indicatorText.textContent = 'Klik bagian mana saja untuk edit';
                }
            }

            // Capture initial form & DOM snapshot for instant Batal (revert)
            const initialInputs = {};
            form?.querySelectorAll('[data-wy-input], [data-wy-toggle], [data-wy-check]').forEach((el) => {
                if (el.type === 'checkbox') {
                    initialInputs[el.name] = el.checked;
                } else {
                    initialInputs[el.name] = el.value;
                }
            });

            // Intercept links inside canvas while in Edit Mode
            document.getElementById('wy-canvas')?.addEventListener('click', function (e) {
                if (!isEditMode) return;
                const perangkatTrigger = e.target.closest('[data-wy-perangkat-id]');
                if (perangkatTrigger && !e.target.closest('[data-wy-badge]')) {
                    e.preventDefault();
                    e.stopPropagation();
                    const pid = perangkatTrigger.getAttribute('data-wy-perangkat-id');
                    openDrawer('struktur');
                    const targetInput = document.getElementById(`wy-perangkat-nama-${pid}`);
                    const targetRow = document.querySelector(`[data-wy-perangkat-row="${pid}"]`);
                    if (targetInput) {
                        setTimeout(() => {
                            targetInput.focus();
                            targetInput.select?.();
                            targetRow?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }, 80);
                    }
                    return;
                }
                const openTrigger = e.target.closest('[data-wy-open]');
                if (openTrigger) {
                    e.preventDefault();
                    e.stopPropagation();
                    openDrawer(openTrigger.getAttribute('data-wy-open'));
                    return;
                }
                const anchor = e.target.closest('a');
                if (anchor) {
                    e.preventDefault();
                    const sec = anchor.closest('[data-wy-section]');
                    if (sec) openDrawer(sec.getAttribute('data-wy-section'));
                }
            });

            // Live 2-way text sync
            function syncFieldToCanvas(fieldKey, value) {
                document.querySelectorAll(`[data-wy-bind="${fieldKey}"]`).forEach((target) => {
                    if (fieldKey === 'sambutan_kutipan') {
                        target.textContent = `“${value}”`;
                    } else if (value.trim() === '' && target.dataset.wyEmptyFallback) {
                        target.textContent = target.dataset.wyEmptyFallback;
                    } else {
                        target.textContent = value;
                    }
                });
            }

            form?.addEventListener('input', function (e) {
                const input = e.target.closest('[data-wy-input]');
                if (!input) return;
                const key = input.getAttribute('data-wy-input');
                syncFieldToCanvas(key, input.value);
                const kadesSyncEl = form.querySelector('[data-wy-kades-name-sync]');
                if (kadesSyncEl && key === `perangkat_nama_${kadesSyncEl.getAttribute('data-wy-kades-name-sync')}`) {
                    kadesSyncEl.value = input.value;
                }
                markDirty(true);
            });

            // Dynamic Sejarah Fase Add / Remove
            const faseListEl = document.getElementById('wy-sejarah-fase-list');
            const faseOlEl = document.getElementById('wy-sejarah-fase-ol');
            const faseStylesJs = [
                { li: 'bg-[#E3EFE6] border-t-4 border-[#006B2C]/40 p-6 sm:p-8 md:min-h-[200px]', h3: 'pd-display text-xl font-bold text-[#008035]', p: 'mt-2 text-sm text-slate-600 leading-relaxed' },
                { li: 'bg-[#006B2C] border-t-4 border-[#FEC700]/60 p-6 sm:p-8 md:min-h-[280px]', h3: 'pd-display text-xl font-bold text-white', p: 'mt-2 text-sm text-white/90 leading-relaxed' },
                { li: 'bg-[#008035] border-t-4 border-[#FEC700] p-6 sm:p-8 md:min-h-[360px]', h3: 'pd-display text-xl font-bold text-[#FEC700]', p: 'mt-2 text-sm text-white/90 leading-relaxed' },
            ];
            let nextFaseIdx = faseListEl ? faseListEl.querySelectorAll('.wy-sejarah-fase-card').length : 3;

            function refreshFaseLabels() {
                if (!faseListEl) return;
                const cards = faseListEl.querySelectorAll('.wy-sejarah-fase-card');
                cards.forEach((card, i) => {
                    const lbl = card.querySelector('.wy-sejarah-fase-label');
                    if (lbl) lbl.textContent = `Fase ${i + 1}`;
                    const rm = card.querySelector('.wy-sejarah-fase-remove');
                    if (rm) rm.classList.toggle('hidden', cards.length <= 1);
                });
            }
            refreshFaseLabels();

            document.getElementById('wy-sejarah-fase-add')?.addEventListener('click', () => {
                if (!faseListEl) return;
                const idx = nextFaseIdx++;
                const card = document.createElement('div');
                card.className = 'wy-sejarah-fase-card p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 space-y-2';
                card.setAttribute('data-fase-idx', String(idx));
                card.innerHTML = `
                    <div class="flex items-center justify-between gap-2">
                        <span class="wy-sejarah-fase-label text-[10px] font-extrabold uppercase tracking-wider text-[#006B2C]">Fase</span>
                        <button type="button" class="wy-sejarah-fase-remove text-[10px] font-bold text-rose-600 hover:text-rose-800 px-2 py-0.5 rounded bg-rose-50 hover:bg-rose-100 transition cursor-pointer">Hapus</button>
                    </div>
                    <input type="text" name="sejarah_fase[${idx}][title]" data-wy-input="sejarah_fase_${idx}_title" value="" placeholder="Judul fase baru" class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs font-bold text-slate-800 focus:outline-none focus:border-[#008035]">
                    <textarea name="sejarah_fase[${idx}][desc]" data-wy-input="sejarah_fase_${idx}_desc" rows="3" placeholder="Uraian singkat fase sejarah..." class="w-full p-2.5 rounded-lg border border-slate-300 bg-white text-xs text-slate-700 focus:outline-none focus:border-[#008035]"></textarea>
                `;
                faseListEl.appendChild(card);

                if (faseOlEl) {
                    const st = faseStylesJs[faseOlEl.children.length % 3];
                    const li = document.createElement('li');
                    li.setAttribute('data-wy-open', 'sejarah');
                    li.setAttribute('data-wy-click-hint', '');
                    li.setAttribute('data-wy-fase-item', String(idx));
                    li.className = st.li;
                    li.innerHTML = `<h3 data-wy-bind="sejarah_fase_${idx}_title" class="${st.h3}">Fase Baru</h3><p data-wy-bind="sejarah_fase_${idx}_desc" class="${st.p}"></p>`;
                    faseOlEl.appendChild(li);
                }

                refreshFaseLabels();
                markDirty(true);
            });

            faseListEl?.addEventListener('click', (e) => {
                const rmBtn = e.target.closest('.wy-sejarah-fase-remove');
                if (!rmBtn) return;
                if (faseListEl.querySelectorAll('.wy-sejarah-fase-card').length <= 1) return;
                const card = rmBtn.closest('.wy-sejarah-fase-card');
                const idx = card?.getAttribute('data-fase-idx');
                card?.remove();
                if (idx && faseOlEl) {
                    faseOlEl.querySelector(`[data-wy-fase-item="${idx}"]`)?.remove();
                }
                refreshFaseLabels();
                markDirty(true);
            });

            form?.querySelectorAll('[data-wy-kades-name-sync]').forEach((kadesInput) => {
                kadesInput.addEventListener('input', function () {
                    const kId = kadesInput.getAttribute('data-wy-kades-name-sync');
                    const mainInput = document.getElementById(`wy-perangkat-nama-${kId}`);
                    if (mainInput) {
                        mainInput.value = kadesInput.value;
                        syncFieldToCanvas(`perangkat_nama_${kId}`, kadesInput.value);
                    }
                    markDirty(true);
                });
            });

            // Live section visibility toggles
            form?.querySelectorAll('[data-wy-toggle]').forEach((toggle) => {
                toggle.addEventListener('change', function () {
                    const secKey = toggle.getAttribute('data-wy-toggle');
                    document.querySelectorAll(`[data-wy-section="${secKey}"]`).forEach((sec) => {
                        sec.classList.toggle('is-wy-disabled', !toggle.checked);
                    });
                    markDirty(true);
                });
            });

            form?.querySelectorAll('[data-wy-check]').forEach((chk) => {
                chk.addEventListener('change', () => markDirty(true));
            });

            // Live image previews
            form?.querySelectorAll('[data-wy-image]').forEach((fileInput) => {
                fileInput.addEventListener('change', function () {
                    const file = fileInput.files && fileInput.files[0];
                    if (!file) return;
                    const kind = fileInput.getAttribute('data-wy-image');
                    const objUrl = URL.createObjectURL(file);

                    if (kind === 'logo') {
                        const thumb = document.getElementById('wy-logo-thumb');
                        const thumbFb = document.getElementById('wy-logo-thumb-fallback');
                        if (thumb) { thumb.src = objUrl; thumb.classList.remove('hidden'); }
                        if (thumbFb) thumbFb.classList.add('hidden');
                        document.querySelectorAll('[data-wy-logo-img]').forEach((img) => img.src = objUrl);
                    } else if (kind === 'sambutan') {
                        document.querySelectorAll('[data-wy-kades-foto="1"]').forEach((img) => { img.src = objUrl; });
                    } else if (kind === 'tentang') {
                        const wrap = document.getElementById('wy-tentang-img-wrap');
                        const img = document.getElementById('wy-tentang-img-preview');
                        if (wrap) wrap.classList.remove('hidden');
                        if (img) img.src = objUrl;
                    } else if (kind === 'hero') {
                        const bg = document.getElementById('wy-hero-bg-first');
                        if (bg) bg.style.backgroundImage = `url('${objUrl}')`;
                    }
                    markDirty(true);
                });
            });

            let isSubmitting = false;

            // Save / Publish via AJAX FormData
            async function submitVisualChanges(mode) {
                if (!form || isSubmitting) return;
                isSubmitting = true;
                if (submitModeInput) submitModeInput.value = mode;
                const btns = Array.from(document.querySelectorAll('[data-wy-action]'));
                btns.forEach((b) => { b.disabled = true; b.style.opacity = '0.7'; });

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                        },
                        body: new FormData(form),
                    });

                    if (res.status === 413) {
                        showToast('Ukuran total berkas foto melebihi batas unggahan server (maks 2 MB).', 'error');
                        return;
                    }
                    if (res.status === 419) {
                        showToast('Sesi halaman berakhir. Silakan muat ulang halaman lalu simpan kembali.', 'error');
                        return;
                    }

                    const rawText = await res.text();
                    let data = null;
                    try {
                        data = JSON.parse(rawText);
                    } catch (_) {
                        showToast(`Server mengembalikan respons tidak terduga (HTTP ${res.status}).`, 'error');
                        return;
                    }

                    if (!res.ok || !data.ok) {
                        const errMsg = data?.message || (data?.errors ? Object.values(data.errors)[0][0] : 'Gagal menyimpan perubahan.');
                        showToast(errMsg, 'error');
                    } else {
                        if (kadesFileInput) { isApplyingAi = true; kadesFileInput.value = ''; isApplyingAi = false; }
                        if (kadesOriginalInput) kadesOriginalInput.value = '';
                        if (logoFileInput) { isApplyingLogoAi = true; logoFileInput.value = ''; isApplyingLogoAi = false; }
                        if (logoOriginalInput) logoOriginalInput.value = '';
                        if (reprocessBtn && data.sambutan_foto_original_url) {
                            reprocessBtn.setAttribute('data-original-url', data.sambutan_foto_original_url);
                        }
                        if (reprocessLogoBtn && data.logo_original_url) {
                            reprocessLogoBtn.setAttribute('data-original-url', data.logo_original_url);
                        }
                        if (data.sambutan_foto_url) {
                            document.querySelectorAll('[data-wy-kades-foto="1"]').forEach((img) => {
                                img.src = data.sambutan_foto_url;
                            });
                        }
                        if (data.logo_url) {
                            document.querySelectorAll('[data-village-logo="1"], [data-wy-logo-img]').forEach((img) => {
                                img.src = data.logo_url;
                            });
                            const thumb = document.getElementById('wy-logo-thumb');
                            if (thumb) { thumb.src = data.logo_url; thumb.classList.remove('hidden'); }
                        }
                        markDirty(false);
                        showToast(data.message, 'success', mode === 'publish');
                    }
                } catch (err) {
                    showToast('Koneksi terputus atau ukuran unggahan ditolak server saat menyimpan.', 'error');
                } finally {
                    isSubmitting = false;
                    btns.forEach((b) => { b.disabled = false; b.style.opacity = ''; });
                }
            }

            document.querySelectorAll('[data-wy-action]').forEach((btn) => {
                btn.addEventListener('click', () => submitVisualChanges(btn.getAttribute('data-wy-action') || 'save'));
            });

            // Batal (revert unsaved edits or reload cleanly if files selected)
            btnCancel?.addEventListener('click', function () {
                if (!isDirty) {
                    closeDrawer();
                    return;
                }
                const hasFiles = Array.from(form.querySelectorAll('input[type="file"]')).some((i) => i.files && i.files.length > 0);
                if (hasFiles) {
                    window.location.reload();
                    return;
                }
                form.querySelectorAll('[data-wy-input]').forEach((el) => {
                    if (Object.prototype.hasOwnProperty.call(initialInputs, el.name)) {
                        el.value = initialInputs[el.name];
                        syncFieldToCanvas(el.getAttribute('data-wy-input'), el.value);
                    }
                });
                form.querySelectorAll('[data-wy-toggle]').forEach((el) => {
                    if (Object.prototype.hasOwnProperty.call(initialInputs, el.name)) {
                        el.checked = initialInputs[el.name];
                        const secKey = el.getAttribute('data-wy-toggle');
                        document.querySelectorAll(`[data-wy-section="${secKey}"]`).forEach((sec) => {
                            sec.classList.toggle('is-wy-disabled', !el.checked);
                        });
                    }
                });
                form.querySelectorAll('[data-wy-check]').forEach((el) => {
                    el.checked = Object.prototype.hasOwnProperty.call(initialInputs, el.name)
                        ? Boolean(initialInputs[el.name])
                        : false;
                });
                markDirty(false);
                closeDrawer();
                showToast('Perubahan yang belum disimpan telah dibatalkan.');
            });

            btnEditMode?.addEventListener('click', () => setMode(true));
            btnPreviewMode?.addEventListener('click', () => setMode(false));
            drawerClose?.addEventListener('click', closeDrawer);
            drawerDone?.addEventListener('click', closeDrawer);
            backdrop?.addEventListener('click', closeDrawer);

            sidBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                sidPop?.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (sidPop && !sidPop.classList.contains('hidden') && !sidPop.contains(e.target) && e.target !== sidBtn) {
                    sidPop.classList.add('hidden');
                }
            });

            openPerangkatBtn?.addEventListener('click', () => perangkatModal?.classList.remove('hidden'));
            closePerangkatBtn?.addEventListener('click', () => perangkatModal?.classList.add('hidden'));
            perangkatModal?.addEventListener('click', (e) => {
                if (e.target === perangkatModal) perangkatModal.classList.add('hidden');
            });

            // ── AI Automatic Background Removal & Half Body Portrait Studio ──
            const kadesFileInput = document.getElementById('wy-sambutan-file');
            const kadesOriginalInput = document.getElementById('wy-sambutan-original-file');
            const reprocessBtn = document.getElementById('btn-reprocess-kades-original');
            const aiModal = document.getElementById('ai-portrait-modal');
            const aiClose = document.getElementById('ai-portrait-close');
            const aiLoading = document.getElementById('ai-state-loading');
            const aiError = document.getElementById('ai-state-error');
            const aiReady = document.getElementById('ai-state-ready');
            const aiFooter = document.getElementById('ai-modal-footer');
            const aiErrMsg = document.getElementById('ai-error-message');
            const aiProgLabel = document.getElementById('ai-progress-label');
            const aiProgBar = document.getElementById('ai-progress-bar');
            const aiProgPct = document.getElementById('ai-progress-pct');
            const aiPrevOrig = document.getElementById('ai-prev-original');
            const aiPrevBg = document.getElementById('ai-prev-bgremoved');
            const aiPrevCrop = document.getElementById('ai-prev-cropped');
            const aiClassBadge = document.getElementById('ai-classification-badge');
            const aiTransBadge = document.getElementById('ai-transparency-badge');
            const aiCropPanel = document.getElementById('ai-crop-panel');
            const aiCropBox = document.getElementById('ai-crop-preview-box');
            const aiRangeZoom = document.getElementById('ai-range-zoom');
            const aiRangePanX = document.getElementById('ai-range-panx');
            const aiRangePanY = document.getElementById('ai-range-pany');
            const aiValZoom = document.getElementById('ai-val-zoom');
            const aiValPanX = document.getElementById('ai-val-panx');
            const aiValPanY = document.getElementById('ai-val-pany');

            let currentAiResult = null;
            let currentSourceFile = null;
            let currentCropAdj = { zoom: 1, panX: 0, panY: 0 };
            let isApplyingAi = false;

            function showAiState(state) {
                aiLoading?.classList.toggle('hidden', state !== 'loading');
                aiError?.classList.toggle('hidden', state !== 'error');
                aiReady?.classList.toggle('hidden', state !== 'ready');
                aiFooter?.classList.toggle('hidden', state !== 'ready');
            }

            function closeAiModal(clearPendingFile = false) {
                aiModal?.classList.add('hidden');
                aiCropPanel?.classList.add('hidden');
                if (clearPendingFile && kadesFileInput) {
                    kadesFileInput.value = '';
                }
            }

            function resetCropSliders() {
                currentCropAdj = { zoom: 1, panX: 0, panY: 0 };
                if (aiRangeZoom) aiRangeZoom.value = '1';
                if (aiRangePanX) aiRangePanX.value = '0';
                if (aiRangePanY) aiRangePanY.value = '0';
                if (aiValZoom) aiValZoom.textContent = '1.00x';
                if (aiValPanX) aiValPanX.textContent = '0';
                if (aiValPanY) aiValPanY.textContent = '0';
            }

            async function refreshAdjustedCropPreview() {
                if (!currentAiResult || !window.AiPortraitStudio) return;
                const exported = await window.AiPortraitStudio.exportAdjustedPortrait(
                    currentAiResult.bgRemovedCanvas,
                    currentAiResult.baseCrop,
                    currentCropAdj
                );
                currentAiResult.finalBlob = exported.blob;
                currentAiResult.croppedUrl = exported.url;
                if (aiPrevCrop) aiPrevCrop.src = exported.url;
            }

            async function startAiPortraitPipeline(sourceFileOrUrl, originalFileObj = null) {
                if (!window.AiPortraitStudio) {
                    showToast('Modul AI Portrait Studio belum siap. Muat ulang halaman dan coba lagi.', 'error');
                    return;
                }
                currentSourceFile = originalFileObj;
                currentAiResult = null;
                resetCropSliders();
                aiModal?.classList.remove('hidden');
                showAiState('loading');
                if (aiProgBar) aiProgBar.style.width = '10%';
                if (aiProgPct) aiProgPct.textContent = '10%';

                try {
                    const result = await window.AiPortraitStudio.processKadesPortrait(sourceFileOrUrl, (msg, pct) => {
                        if (aiProgLabel) aiProgLabel.textContent = msg;
                        if (aiProgBar) aiProgBar.style.width = `${pct}%`;
                        if (aiProgPct) aiProgPct.textContent = `${pct}%`;
                    });
                    currentAiResult = result;
                    if (aiPrevOrig) aiPrevOrig.src = result.originalUrl;
                    if (aiPrevBg) aiPrevBg.src = result.bgRemovedUrl;
                    if (aiPrevCrop) aiPrevCrop.src = result.croppedUrl;
                    if (aiClassBadge) aiClassBadge.textContent = result.classificationLabel;
                    if (aiTransBadge) {
                        aiTransBadge.textContent = result.alreadyTransparent
                            ? 'Foto Sudah Transparan (Dipertahankan)'
                            : 'AI Background Removal (PNG Transparan)';
                    }
                    showAiState('ready');
                } catch (err) {
                    if (aiErrMsg) aiErrMsg.textContent = err?.message || 'Gagal memproses foto dengan AI Background Removal.';
                    showAiState('error');
                }
            }

            kadesFileInput?.addEventListener('change', function () {
                if (isApplyingAi) return;
                const file = kadesFileInput.files && kadesFileInput.files[0];
                if (!file) return;
                startAiPortraitPipeline(file, file);
            });

            reprocessBtn?.addEventListener('click', function () {
                const url = reprocessBtn.getAttribute('data-original-url');
                if (url) startAiPortraitPipeline(url, null);
            });

            document.getElementById('ai-btn-adjust')?.addEventListener('click', () => {
                aiCropPanel?.classList.toggle('hidden');
            });

            document.getElementById('ai-crop-reset')?.addEventListener('click', async () => {
                resetCropSliders();
                await refreshAdjustedCropPreview();
            });

            [aiRangeZoom, aiRangePanX, aiRangePanY].forEach((rng) => {
                rng?.addEventListener('input', async () => {
                    currentCropAdj.zoom = parseFloat(aiRangeZoom?.value || '1');
                    currentCropAdj.panX = parseFloat(aiRangePanX?.value || '0');
                    currentCropAdj.panY = parseFloat(aiRangePanY?.value || '0');
                    if (aiValZoom) aiValZoom.textContent = `${currentCropAdj.zoom.toFixed(2)}x`;
                    if (aiValPanX) aiValPanX.textContent = currentCropAdj.panX.toFixed(2);
                    if (aiValPanY) aiValPanY.textContent = currentCropAdj.panY.toFixed(2);
                    await refreshAdjustedCropPreview();
                });
            });

            // Drag to pan inside 4:5 crop box
            let dragStart = null;
            aiCropBox?.addEventListener('pointerdown', (e) => {
                if (!currentAiResult || aiCropPanel?.classList.contains('hidden')) return;
                dragStart = { x: e.clientX, y: e.clientY, panX: currentCropAdj.panX, panY: currentCropAdj.panY };
                aiCropBox.setPointerCapture(e.pointerId);
            });
            aiCropBox?.addEventListener('pointermove', async (e) => {
                if (!dragStart) return;
                const dx = (e.clientX - dragStart.x) / (aiCropBox.clientWidth || 260);
                const dy = (e.clientY - dragStart.y) / (aiCropBox.clientHeight || 320);
                currentCropAdj.panX = Math.max(-1, Math.min(1, dragStart.panX + dx * 2));
                currentCropAdj.panY = Math.max(-1, Math.min(1, dragStart.panY + dy * 2));
                if (aiRangePanX) aiRangePanX.value = String(currentCropAdj.panX);
                if (aiRangePanY) aiRangePanY.value = String(currentCropAdj.panY);
                if (aiValPanX) aiValPanX.textContent = currentCropAdj.panX.toFixed(2);
                if (aiValPanY) aiValPanY.textContent = currentCropAdj.panY.toFixed(2);
                await refreshAdjustedCropPreview();
            });
            aiCropBox?.addEventListener('pointerup', () => { dragStart = null; });
            aiCropBox?.addEventListener('pointercancel', () => { dragStart = null; });

            document.getElementById('ai-btn-apply')?.addEventListener('click', () => {
                if (!currentAiResult || !currentAiResult.finalBlob || !kadesFileInput) return;
                const baseName = (currentSourceFile?.name || 'kades-portrait').replace(/\.[^.]+$/, '');
                const processedFile = new File([currentAiResult.finalBlob], `${baseName}-portrait.png`, { type: 'image/png' });

                const dtProcessed = new DataTransfer();
                dtProcessed.items.add(processedFile);
                isApplyingAi = true;
                kadesFileInput.files = dtProcessed.files;
                isApplyingAi = false;

                if (kadesOriginalInput && currentSourceFile) {
                    const origBlob = currentAiResult.optimizedOriginalFile || currentSourceFile;
                    const origExt = origBlob.type === 'image/png' ? 'png' : 'jpg';
                    const origFile = new File([origBlob], `${baseName}-original.${origExt}`, { type: origBlob.type || 'image/jpeg' });
                    const dtOrig = new DataTransfer();
                    dtOrig.items.add(origFile);
                    kadesOriginalInput.files = dtOrig.files;
                }

                document.querySelectorAll('[data-wy-kades-foto="1"]').forEach((img) => { img.src = currentAiResult.croppedUrl; });

                const delChk = form?.querySelector('input[name="hapus_sambutan_foto"]');
                if (delChk) delChk.checked = false;

                markDirty(true);
                closeAiModal(false);
                showToast('Hasil foto AI Portrait siap. Klik Simpan Perubahan atau Publikasikan untuk menyimpan.');
            });

            document.getElementById('ai-btn-use-nocrop')?.addEventListener('click', () => {
                if (!currentAiResult || !currentAiResult.bgRemovedBlob || !kadesFileInput) return;
                const baseName = (currentSourceFile?.name || 'kades-portrait').replace(/\.[^.]+$/, '');
                const noCropFile = new File([currentAiResult.bgRemovedBlob], `${baseName}-nobg.png`, { type: 'image/png' });

                const dtNoCrop = new DataTransfer();
                dtNoCrop.items.add(noCropFile);
                isApplyingAi = true;
                kadesFileInput.files = dtNoCrop.files;
                isApplyingAi = false;

                if (kadesOriginalInput && currentSourceFile) {
                    const origBlob = currentAiResult.optimizedOriginalFile || currentSourceFile;
                    const origExt = origBlob.type === 'image/png' ? 'png' : 'jpg';
                    const origFile = new File([origBlob], `${baseName}-original.${origExt}`, { type: origBlob.type || 'image/jpeg' });
                    const dtOrig = new DataTransfer();
                    dtOrig.items.add(origFile);
                    kadesOriginalInput.files = dtOrig.files;
                }

                document.querySelectorAll('[data-wy-kades-foto="1"]').forEach((img) => { img.src = currentAiResult.bgRemovedUrl; });

                const delChk = form?.querySelector('input[name="hapus_sambutan_foto"]');
                if (delChk) delChk.checked = false;

                markDirty(true);
                closeAiModal(false);
                showToast('Foto tanpa crop (background dihapus) siap. Klik Simpan Perubahan untuk menyimpan.');
            });

            document.getElementById('ai-btn-use-original')?.addEventListener('click', () => {
                if (!kadesFileInput) return;
                if (currentSourceFile) {
                    const dt = new DataTransfer();
                    dt.items.add(currentSourceFile);
                    isApplyingAi = true;
                    kadesFileInput.files = dt.files;
                    isApplyingAi = false;

                    if (kadesOriginalInput) {
                        const dtOrig = new DataTransfer();
                        dtOrig.items.add(currentSourceFile);
                        kadesOriginalInput.files = dtOrig.files;
                    }
                }

                if (currentAiResult?.originalUrl) {
                    document.querySelectorAll('[data-wy-kades-foto="1"]').forEach((img) => { img.src = currentAiResult.originalUrl; });
                }

                const delChk = form?.querySelector('input[name="hapus_sambutan_foto"]');
                if (delChk) delChk.checked = false;

                markDirty(true);
                closeAiModal(false);
                showToast('Foto asli dipertahankan tanpa crop & tanpa hapus background.');
            });

            document.getElementById('ai-err-use-original')?.addEventListener('click', () => {
                if (!currentSourceFile || !kadesFileInput) {
                    closeAiModal(true);
                    return;
                }
                const dt = new DataTransfer();
                dt.items.add(currentSourceFile);
                isApplyingAi = true;
                kadesFileInput.files = dt.files;
                isApplyingAi = false;

                if (kadesOriginalInput) {
                    const dtOrig = new DataTransfer();
                    dtOrig.items.add(currentSourceFile);
                    kadesOriginalInput.files = dtOrig.files;
                }

                const origPreviewUrl = URL.createObjectURL(currentSourceFile);
                document.querySelectorAll('[data-wy-kades-foto="1"]').forEach((img) => { img.src = origPreviewUrl; });

                markDirty(true);
                closeAiModal(false);
                showToast('Menggunakan foto asli tanpa pemrosesan AI. Klik Simpan Perubahan atau Publikasikan.');
            });

            const triggerReupload = () => {
                closeAiModal(true);
                kadesFileInput?.click();
            };
            document.getElementById('ai-btn-reupload')?.addEventListener('click', triggerReupload);
            document.getElementById('ai-err-reupload')?.addEventListener('click', triggerReupload);
            document.getElementById('ai-btn-cancel')?.addEventListener('click', () => closeAiModal(true));
            document.getElementById('ai-err-cancel')?.addEventListener('click', () => closeAiModal(true));
            aiClose?.addEventListener('click', () => closeAiModal(true));

            // ── AI Automatic Logo Background Removal & Global Sync Studio ──
            const logoFileInput = document.getElementById('wy-logo-file');
            const logoOriginalInput = document.getElementById('wy-logo-original-file');
            const reprocessLogoBtn = document.getElementById('btn-reprocess-logo-original');
            const aiLogoModal = document.getElementById('ai-logo-modal');
            const aiLogoClose = document.getElementById('ai-logo-close');
            const aiLogoLoading = document.getElementById('ai-logo-loading');
            const aiLogoError = document.getElementById('ai-logo-error');
            const aiLogoReady = document.getElementById('ai-logo-ready');
            const aiLogoFooter = document.getElementById('ai-logo-footer');
            const aiLogoErrMsg = document.getElementById('ai-logo-err-msg');
            const aiLogoProgLabel = document.getElementById('ai-logo-prog-label');
            const aiLogoProgBar = document.getElementById('ai-logo-prog-bar');
            const aiLogoProgPct = document.getElementById('ai-logo-prog-pct');
            const aiLogoPrevOrig = document.getElementById('ai-logo-prev-orig');
            const aiLogoPrevClean = document.getElementById('ai-logo-prev-clean');
            const aiLogoPrevLight = document.getElementById('ai-logo-prev-light');
            const aiLogoPrevDark = document.getElementById('ai-logo-prev-dark');
            const aiLogoMethodBadge = document.getElementById('ai-logo-method-badge');

            let currentLogoResult = null;
            let currentLogoSourceFile = null;
            let isApplyingLogoAi = false;

            function showLogoAiState(state) {
                aiLogoLoading?.classList.toggle('hidden', state !== 'loading');
                aiLogoError?.classList.toggle('hidden', state !== 'error');
                aiLogoReady?.classList.toggle('hidden', state !== 'ready');
                aiLogoFooter?.classList.toggle('hidden', state !== 'ready');
            }

            function closeLogoAiModal(clearPending = false) {
                aiLogoModal?.classList.add('hidden');
                if (clearPending && logoFileInput) {
                    logoFileInput.value = '';
                }
            }

            async function startLogoAiPipeline(sourceFileOrUrl, originalFileObj = null) {
                if (!window.AiPortraitStudio?.processLogoBackground) {
                    showToast('Modul AI Logo belum siap. Muat ulang halaman dan coba lagi.', 'error');
                    return;
                }
                currentLogoSourceFile = originalFileObj;
                currentLogoResult = null;
                aiLogoModal?.classList.remove('hidden');
                showLogoAiState('loading');
                if (aiLogoProgBar) aiLogoProgBar.style.width = '12%';
                if (aiLogoProgPct) aiLogoProgPct.textContent = '12%';

                try {
                    const result = await window.AiPortraitStudio.processLogoBackground(sourceFileOrUrl, (msg, pct) => {
                        if (aiLogoProgLabel) aiLogoProgLabel.textContent = msg;
                        if (aiLogoProgBar) aiLogoProgBar.style.width = `${pct}%`;
                        if (aiLogoProgPct) aiLogoProgPct.textContent = `${pct}%`;
                    });
                    currentLogoResult = result;
                    if (aiLogoPrevOrig) aiLogoPrevOrig.src = result.originalUrl;
                    if (aiLogoPrevClean) aiLogoPrevClean.src = result.processedUrl;
                    if (aiLogoPrevLight) aiLogoPrevLight.src = result.processedUrl;
                    if (aiLogoPrevDark) aiLogoPrevDark.src = result.processedUrl;
                    if (aiLogoMethodBadge) aiLogoMethodBadge.textContent = result.methodLabel;
                    showLogoAiState('ready');
                } catch (err) {
                    if (aiLogoErrMsg) aiLogoErrMsg.textContent = err?.message || 'Gagal menghapus background logo secara otomatis.';
                    showLogoAiState('error');
                }
            }

            logoFileInput?.addEventListener('change', function () {
                if (isApplyingLogoAi) return;
                const file = logoFileInput.files && logoFileInput.files[0];
                if (!file) return;
                startLogoAiPipeline(file, file);
            });

            reprocessLogoBtn?.addEventListener('click', function () {
                const url = reprocessLogoBtn.getAttribute('data-original-url');
                if (url) startLogoAiPipeline(url, null);
            });

            document.getElementById('ai-logo-btn-apply')?.addEventListener('click', () => {
                if (!currentLogoResult || !currentLogoResult.finalBlob || !logoFileInput) return;
                const baseName = (currentLogoSourceFile?.name || 'logo-desa').replace(/\.[^.]+$/, '');
                const isSvg = currentLogoResult.finalBlob.type === 'image/svg+xml';
                const processedFile = new File(
                    [currentLogoResult.finalBlob],
                    `${baseName}.${isSvg ? 'svg' : 'png'}`,
                    { type: isSvg ? 'image/svg+xml' : 'image/png' }
                );

                const dtLogo = new DataTransfer();
                dtLogo.items.add(processedFile);
                isApplyingLogoAi = true;
                logoFileInput.files = dtLogo.files;
                isApplyingLogoAi = false;

                if (logoOriginalInput && currentLogoSourceFile) {
                    const origBlob = currentLogoResult.optimizedOriginalFile || currentLogoSourceFile;
                    const origExt = origBlob.type === 'image/svg+xml' ? 'svg' : (origBlob.type === 'image/png' ? 'png' : 'jpg');
                    const origFile = new File([origBlob], `${baseName}-original.${origExt}`, { type: origBlob.type || 'image/png' });
                    const dtOrig = new DataTransfer();
                    dtOrig.items.add(origFile);
                    logoOriginalInput.files = dtOrig.files;
                }

                // Live preview across thumbnail & canvas logos
                const thumb = document.getElementById('wy-logo-thumb');
                const thumbFb = document.getElementById('wy-logo-thumb-fallback');
                if (thumb) { thumb.src = currentLogoResult.processedUrl; thumb.classList.remove('hidden'); }
                if (thumbFb) thumbFb.classList.add('hidden');
                document.querySelectorAll('[data-wy-logo-img]').forEach((img) => { img.src = currentLogoResult.processedUrl; });

                const delLogoChk = form?.querySelector('input[name="hapus_logo_desa"]');
                if (delLogoChk) delLogoChk.checked = false;

                markDirty(true);
                closeLogoAiModal(false);
                showToast('Logo transparan siap. Klik Simpan Perubahan atau Publikasikan untuk menerapkan ke seluruh sistem.');
            });

            document.getElementById('ai-logo-btn-use-original')?.addEventListener('click', () => {
                if (!logoFileInput) return;
                if (currentLogoSourceFile) {
                    const dt = new DataTransfer();
                    dt.items.add(currentLogoSourceFile);
                    isApplyingLogoAi = true;
                    logoFileInput.files = dt.files;
                    isApplyingLogoAi = false;

                    if (logoOriginalInput) {
                        const dtOrig = new DataTransfer();
                        dtOrig.items.add(currentLogoSourceFile);
                        logoOriginalInput.files = dtOrig.files;
                    }
                }

                if (currentLogoResult?.originalUrl) {
                    const thumb = document.getElementById('wy-logo-thumb');
                    const thumbFb = document.getElementById('wy-logo-thumb-fallback');
                    if (thumb) { thumb.src = currentLogoResult.originalUrl; thumb.classList.remove('hidden'); }
                    if (thumbFb) thumbFb.classList.add('hidden');
                    document.querySelectorAll('[data-wy-logo-img]').forEach((img) => { img.src = currentLogoResult.originalUrl; });
                }

                const delLogoChk = form?.querySelector('input[name="hapus_logo_desa"]');
                if (delLogoChk) delLogoChk.checked = false;

                markDirty(true);
                closeLogoAiModal(false);
                showToast('Logo asli dipertahankan tanpa crop & tanpa hapus background.');
            });

            const triggerLogoReupload = () => {
                closeLogoAiModal(true);
                logoFileInput?.click();
            };
            document.getElementById('ai-logo-btn-reupload')?.addEventListener('click', triggerLogoReupload);
            document.getElementById('ai-logo-err-reupload')?.addEventListener('click', triggerLogoReupload);
            document.getElementById('ai-logo-btn-cancel')?.addEventListener('click', () => closeLogoAiModal(true));
            document.getElementById('ai-logo-err-cancel')?.addEventListener('click', () => closeLogoAiModal(true));
            aiLogoClose?.addEventListener('click', () => closeLogoAiModal(true));
        })();
    </script>
    @endpush
    </div>
    <div style="margin-top:24px">
        @include('admin.portal_setting._indeks_form', ['indeksStat' => $indeksStat ?? null])
    </div>
</x-app-layout>
