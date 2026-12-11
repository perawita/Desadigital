<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $portal->hero_judul }} — {{ $portal->nama_desa }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html {
            overflow-x: clip;
            scroll-behavior: smooth;
            scroll-padding-top: 7.25rem;
        }
        body { font-family: 'Poppins', sans-serif; }
        .sticky-portal-navbar {
            position: sticky;
            top: 0;
            z-index: 50;
        }
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: inline-flex;
            animation: marquee 32s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
        @keyframes layananCardIn {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .layanan-card-enter {
            animation: layananCardIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .layanan-card-leave {
            opacity: 0;
            transform: translateY(8px);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        /* Organizational Chart Connectors */
        .org-vline {
            width: 2px;
            background-color: #4ade80;
            margin-left: auto;
            margin-right: auto;
        }
        .org-vdrop {
            position: absolute;
            top: 0;
            left: 50%;
            width: 2px;
            height: 1.5rem;
            background-color: #4ade80;
            transform: translateX(-50%);
        }
        .org-hline {
            position: absolute;
            top: 0;
            height: 2px;
            background-color: #4ade80;
        }
        .org-h-left { left: 50%; right: 0; }
        .org-h-full { left: 0; right: 0; }
        .org-h-right { left: 0; right: 50%; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen antialiased">
    <!-- Sticky Navbar + Pengumuman -->
    <header class="sticky-portal-navbar sticky top-0 z-50 w-full shadow-md bg-green-800">
        <nav class="bg-green-800 text-white border-b border-green-700/60">
            <div class="w-full px-4 sm:px-6 lg:px-10">
                <div class="flex items-center justify-between h-[68px] gap-4">
                    <a href="{{ route('portal') }}" class="flex items-center gap-3 text-white hover:opacity-95 transition flex-shrink-0">
                        <div class="bg-yellow-400 rounded-full p-2 flex-shrink-0 shadow-sm">
                            <svg class="w-5 h-5 text-green-900" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1h-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/></svg>
                        </div>
                        <span class="font-bold text-base sm:text-lg leading-tight whitespace-nowrap">{{ $portal->nama_desa }}</span>
                    </a>
                    <div class="ml-auto flex items-center gap-3 xl:gap-5">
                        <div class="hidden xl:flex items-center gap-1 2xl:gap-2 text-sm font-semibold whitespace-nowrap" aria-label="Navigasi Halaman">
                            <a href="{{ route('portal') }}" data-nav-link class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Beranda</a>
                            @if($portal->struktur_aktif)
                                <a href="#struktur-organisasi" data-nav-link class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Struktural</a>
                            @endif
                            @if($portal->layanan_aktif)
                                <a href="#layanan-surat" data-nav-link class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Layanan</a>
                            @endif
                            @if($portal->cara_aktif)
                                <a href="#cara-pengajuan" data-nav-link class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Cara Pengajuan</a>
                            @endif
                            <span class="h-4 w-px bg-green-600/70 mx-1" aria-hidden="true"></span>
                            <a href="{{ route('portal.desa') }}" class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Profil Desa</a>
                            <a href="{{ route('portal.umkm.index') }}" class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">UMKM</a>
                            <a href="{{ route('portal.pariwisata.index') }}" class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Pariwisata</a>
                            <a href="#galeri-desa" data-nav-link class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Galeri</a>
                            <a href="{{ route('portal.kontak_darurat') }}" class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Kontak Darurat</a>
                        </div>

                        @if(auth('admin')->check())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 bg-yellow-400 text-green-950 px-4 sm:px-5 py-2 rounded-xl text-sm font-bold hover:bg-yellow-300 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-yellow-300/80 transition shadow-sm whitespace-nowrap">
                                <span>Dashboard</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        @elseif(auth('web')->check())
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-yellow-400 text-green-950 px-4 sm:px-5 py-2 rounded-xl text-sm font-bold hover:bg-yellow-300 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-yellow-300/80 transition shadow-sm whitespace-nowrap">
                                <span>Dashboard</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-yellow-400 text-green-950 px-4 sm:px-5 py-2 rounded-xl text-sm font-bold hover:bg-yellow-300 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-yellow-300/80 transition shadow-sm whitespace-nowrap">
                                <span>Masuk</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            </a>
                        @endif

                        <button
                            type="button"
                            id="mobile-nav-toggle"
                            aria-expanded="false"
                            aria-controls="mobile-nav-menu"
                            aria-label="Buka menu navigasi"
                            class="xl:hidden inline-flex items-center justify-center p-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-green-700/60 focus:outline-none focus:ring-2 focus:ring-yellow-300/70 transition cursor-pointer"
                        >
                            <svg id="mobile-nav-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            <svg id="mobile-nav-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div id="mobile-nav-menu" class="hidden xl:hidden border-t border-green-700/70 py-3 grid grid-cols-1 sm:grid-cols-2 gap-1">
                    <a href="{{ route('portal') }}" data-nav-link class="block px-3 py-2 rounded-lg text-sm font-semibold text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Beranda</a>
                    @if($portal->struktur_aktif)
                        <a href="#struktur-organisasi" data-nav-link class="block px-3 py-2 rounded-lg text-sm font-semibold text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Struktural</a>
                    @endif
                    @if($portal->layanan_aktif)
                        <a href="#layanan-surat" data-nav-link class="block px-3 py-2 rounded-lg text-sm font-semibold text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Layanan</a>
                    @endif
                    @if($portal->cara_aktif)
                        <a href="#cara-pengajuan" data-nav-link class="block px-3 py-2 rounded-lg text-sm font-semibold text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Cara Pengajuan</a>
                    @endif
                    <a href="{{ route('portal.desa') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Profil Desa</a>
                    <a href="{{ route('portal.umkm.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">UMKM</a>
                    <a href="{{ route('portal.pariwisata.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Pariwisata</a>
                    <a href="#galeri-desa" data-nav-link class="block px-3 py-2 rounded-lg text-sm font-semibold text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Galeri</a>
                    <a href="{{ route('portal.kontak_darurat') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Kontak Darurat</a>
                </div>
            </div>
        </nav>

        <!-- Running Text Pengumuman (bagian bawah navbar sticky) -->
        @php
            $hasAnnouncementContent = $portal->pengumuman_judul
                || $portal->pengumuman_hari
                || $portal->pengumuman_waktu
                || $portal->pengumuman_catatan;
        @endphp
        @if($portal->pengumuman_aktif && $hasAnnouncementContent)
            <div class="bg-yellow-50/95 border-t border-yellow-300/60 border-b border-yellow-200 py-1.5 overflow-hidden flex items-center relative">
                <div class="inline-flex items-center gap-1.5 bg-yellow-400 text-green-950 font-bold px-3 sm:px-4 py-1 rounded-r-lg shadow-sm z-10 flex-shrink-0 text-xs uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                    <span>{{ $portal->pengumuman_label ?: 'Pengumuman' }}</span>
                </div>

                <div class="relative w-full overflow-hidden flex items-center">
                    <div class="animate-marquee whitespace-nowrap flex items-center gap-12 text-green-950 font-medium text-xs sm:text-sm">
                        @for($copy = 0; $copy < 2; $copy++)
                            <div class="flex items-center gap-6 sm:gap-8 flex-shrink-0 {{ $copy === 1 ? 'pr-12' : '' }}">
                                @if($portal->pengumuman_judul)
                                    <span><strong>{{ $portal->pengumuman_judul }}</strong></span>
                                @endif
                                @if($portal->pengumuman_hari)
                                    <span>Hari Kerja: <strong>{{ $portal->pengumuman_hari }}</strong></span>
                                    <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full flex-shrink-0"></span>
                                @endif
                                @if($portal->pengumuman_waktu)
                                    <span>Waktu: <strong>{{ $portal->pengumuman_waktu }}</strong></span>
                                    <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full flex-shrink-0"></span>
                                @endif
                                @if($portal->pengumuman_catatan)
                                    <span><em>{{ $portal->pengumuman_catatan }}</em></span>
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        @endif
    </header>

    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-gradient-to-br from-green-900 via-green-800 to-green-700 text-white py-16 sm:py-20 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative">
            <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 bg-yellow-400 rounded-2xl mb-6 shadow-lg ring-4 ring-yellow-300/25">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-green-900" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-5 leading-tight tracking-tight max-w-4xl mx-auto">{{ $portal->hero_judul }}</h1>
            @if($portal->hero_deskripsi)
                <p class="text-green-100/95 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto mb-8 sm:mb-10">
                    {{ $portal->hero_deskripsi }}
                </p>
            @endif
            @if(!auth('web')->check() && !auth('admin')->check())
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 bg-yellow-400 text-green-950 px-8 py-3.5 rounded-xl font-bold text-base sm:text-lg hover:bg-yellow-300 hover:-translate-y-0.5 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-yellow-300 transition shadow-lg">
                        <span>Masuk ke Layanan</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Struktur Organisasi Pemerintah Desa -->
    @if($portal->struktur_aktif)
        @include('partials.struktur-organisasi')
    @endif

    <!-- Geografis, Visi & Misi, Potensi, dan Perekonomian Desa -->
    @if($portal->geografis_aktif || $portal->visi_misi_aktif || $portal->potensi_aktif || $portal->perekonomian_aktif)
        <section id="profil-lengkap-desa" class="bg-gray-50 py-16 border-b border-green-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                @if($portal->geografis_aktif)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                            <div>
                                <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">Wilayah Desa</span>
                                <h3 class="text-2xl font-bold text-gray-800">{{ $portal->geografis_judul ?: 'Geografis Desa' }}</h3>
                            </div>
                            <a href="{{ route('portal.desa') }}#geografis" class="text-sm font-semibold text-green-700 hover:text-green-900">Lihat Profil Lengkap &rarr;</a>
                        </div>
                        @if($portal->geografis_konten)
                            <p class="text-gray-600 leading-relaxed mb-6 whitespace-pre-line">{{ $portal->geografis_konten }}</p>
                        @endif
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                            <div class="p-4 rounded-xl bg-green-50 border border-green-200">
                                <div class="text-xs font-bold text-green-700 uppercase tracking-wider">Luas Wilayah</div>
                                <div class="font-bold text-gray-900 mt-1">{{ $portal->geografis_luas ?: '-' }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                                <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Batas Utara</div>
                                <div class="font-semibold text-gray-900 mt-1">{{ $portal->geografis_batas_utara ?: '-' }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                                <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Batas Selatan</div>
                                <div class="font-semibold text-gray-900 mt-1">{{ $portal->geografis_batas_selatan ?: '-' }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                                <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Batas Timur</div>
                                <div class="font-semibold text-gray-900 mt-1">{{ $portal->geografis_batas_timur ?: '-' }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                                <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Batas Barat</div>
                                <div class="font-semibold text-gray-900 mt-1">{{ $portal->geografis_batas_barat ?: '-' }}</div>
                            </div>
                        </div>
                        @include('partials.geografis-maps', ['mapSuffix' => 'home'])
                    </div>
                @endif

                @if($portal->visi_misi_aktif)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                        <div class="mb-6">
                            <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">Arah Pembangunan</span>
                            <h3 class="text-2xl font-bold text-gray-800">Visi &amp; Misi Desa</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="p-6 rounded-xl bg-green-50 border border-green-200 border-t-4 border-t-green-700">
                                <h4 class="font-bold text-green-900 text-lg mb-2">Visi</h4>
                                <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $portal->visi ?: '-' }}</p>
                            </div>
                            <div class="p-6 rounded-xl bg-yellow-50 border border-yellow-200 border-t-4 border-t-yellow-500">
                                <h4 class="font-bold text-yellow-900 text-lg mb-2">Misi</h4>
                                <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $portal->misi ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($portal->potensi_aktif || $portal->perekonomian_aktif)
                    <div class="grid grid-cols-1 {{ ($portal->potensi_aktif && $portal->perekonomian_aktif) ? 'md:grid-cols-2' : '' }} gap-6">
                        @if($portal->potensi_aktif)
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 border-t-4 border-t-green-700 p-6 sm:p-8">
                                <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-3">Unggulan Daerah</span>
                                <h3 class="text-xl font-bold text-gray-800 mb-3">{{ $portal->potensi_judul ?: 'Potensi Desa' }}</h3>
                                <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $portal->potensi_konten ?: '-' }}</p>
                            </div>
                        @endif

                        @if($portal->perekonomian_aktif)
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 border-t-4 border-t-yellow-500 p-6 sm:p-8">
                                <span class="inline-block bg-yellow-100 text-yellow-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-yellow-200 mb-3">Ekonomi Masyarakat</span>
                                <h3 class="text-xl font-bold text-gray-800 mb-3">{{ $portal->perekonomian_judul ?: 'Perekonomian Desa' }}</h3>
                                <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $portal->perekonomian_konten ?: '-' }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    @endif

    <!-- Layanan Publik & Mading Desa -->
    <section class="bg-green-50/40 py-14 border-b border-green-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('portal.umkm.index') }}" class="group bg-white rounded-2xl p-6 border border-gray-200 hover:border-green-400 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-green-800 bg-green-100 px-3 py-1 rounded-full">Ekonomi Lokal</span>
                        <h4 class="text-lg font-bold text-gray-900 mt-3 group-hover:text-green-800 transition">UMKM Desa</h4>
                        <p class="text-sm text-gray-600 mt-1">Jelajahi produk dan usaha masyarakat {{ $portal->nama_desa }}.</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-xs font-semibold text-green-700">
                        <span>{{ $umkmCount ?? 0 }} UMKM Terdaftar</span>
                        <span>Lihat Semua &rarr;</span>
                    </div>
                </a>

                <a href="{{ route('portal.pariwisata.index') }}" class="group bg-white rounded-2xl p-6 border border-gray-200 hover:border-green-400 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-yellow-900 bg-yellow-100 px-3 py-1 rounded-full">Wisata Daerah</span>
                        <h4 class="text-lg font-bold text-gray-900 mt-3 group-hover:text-green-800 transition">Pariwisata Desa</h4>
                        <p class="text-sm text-gray-600 mt-1">Temukan destinasi wisata alam, budaya, dan kuliner desa.</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-xs font-semibold text-green-700">
                        <span>{{ $pariwisataCount ?? 0 }} Destinasi Wisata</span>
                        <span>Jelajahi &rarr;</span>
                    </div>
                </a>

                <a href="{{ route('portal.kontak_darurat') }}" class="group bg-white rounded-2xl p-6 border border-gray-200 hover:border-red-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-red-800 bg-red-100 px-3 py-1 rounded-full">Layanan Cepat</span>
                        <h4 class="text-lg font-bold text-gray-900 mt-3 group-hover:text-red-700 transition">Kontak Darurat</h4>
                        <p class="text-sm text-gray-600 mt-1">Nomor penting puskesmas, keamanan, pemadam, dan perangkat siaga.</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-xs font-semibold text-red-700">
                        <span>{{ $kontakDaruratCount ?? 0 }} Kontak Aktif</span>
                        <span>Buka Direktori &rarr;</span>
                    </div>
                </a>
            </div>

            @if(isset($madings) && $madings->isNotEmpty())
                <div>
                    <div class="flex items-end justify-between gap-4 mb-6 pb-4 border-b border-green-200/70">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-green-800 mb-1">Papan Informasi</p>
                            <h3 class="text-2xl font-bold text-slate-900">Mading Desa</h3>
                        </div>
                        <a href="{{ route('portal.desa') }}#mading" class="inline-flex items-center gap-1 text-sm font-semibold text-green-800 hover:text-green-950 transition-colors duration-150 whitespace-nowrap">
                            <span>Semua Berita</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($madings as $mading)
                            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col hover:border-green-700/40 transition-colors duration-150" style="box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                                @if($mading->gambar)
                                    <img src="{{ asset('storage/' . $mading->gambar) }}" alt="{{ $mading->judul }}" class="w-full h-40 object-cover border-b border-slate-100">
                                @endif
                                <div class="p-5 flex-1 flex flex-col">
                                    <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-2.5">
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200 font-semibold">{{ $mading->kategori }}</span>
                                        <span class="tabular-nums">{{ $mading->tanggal_terbit?->format('d M Y') }}</span>
                                    </div>
                                    <h4 class="font-bold text-slate-900 text-base leading-snug mb-2">{{ $mading->judul }}</h4>
                                    <p class="text-sm text-slate-600 leading-relaxed flex-1">{{ $mading->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($mading->konten), 110) }}</p>
                                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                        <span class="text-slate-400 truncate max-w-[55%]">{{ $mading->penulis ?: 'Admin Desa' }}</span>
                                        <a href="{{ route('portal.mading.show', $mading->id_mading) }}" class="inline-flex items-center gap-1 font-semibold text-green-800 hover:text-green-950 transition-colors duration-150">
                                            <span>Baca selengkapnya</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Sejarah Desa -->
    <section id="sejarah-desa" class="bg-white py-14 sm:py-16 border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">Jejak Langkah</span>
                <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">Sejarah {{ $portal->nama_desa }}</h3>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <div class="lg:col-span-7 bg-slate-50 rounded-2xl p-6 sm:p-8 border border-slate-200/80 border-t-4 border-t-green-700 space-y-4 text-slate-700 leading-relaxed">
                    <p>{{ $portal->nama_desa }} tumbuh dari permukiman agraris masyarakat yang menjunjung tinggi nilai gotong royong, musyawarah mufakat, serta pelestarian alam dan budaya lokal.</p>
                    <p>Dari generasi ke generasi, warga mengembangkan potensi pertanian, perkebunan, kerajinan rakyat, serta wisata alam desa hingga bertransformasi menuju tata kelola pemerintahan dan pelayanan publik berbasis digital.</p>
                </div>
                <div class="lg:col-span-5 bg-green-50/70 rounded-2xl p-6 sm:p-8 border border-green-100 flex flex-col justify-center space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-green-700 mt-1.5 flex-shrink-0"></span>
                        <div>
                            <h4 class="font-bold text-green-900 text-sm">Masa Perintisan</h4>
                            <p class="text-xs sm:text-sm text-slate-600">Pembentukan dusun-dusun awal dan penguatan lembaga musyawarah desa.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-green-700 mt-1.5 flex-shrink-0"></span>
                        <div>
                            <h4 class="font-bold text-green-900 text-sm">Pengembangan Wilayah</h4>
                            <p class="text-xs sm:text-sm text-slate-600">Pembangunan akses jalan, irigasi pertanian, dan sarana pelayanan warga.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-yellow-500 mt-1.5 flex-shrink-0"></span>
                        <div>
                            <h4 class="font-bold text-green-900 text-sm">Era Desa Digital</h4>
                            <p class="text-xs sm:text-sm text-slate-600">Layanan surat online, katalog UMKM, pariwisata, dan informasi desa terpadu.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Galeri Desa -->
    <section id="galeri-desa" class="bg-slate-50 py-14 sm:py-16 border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">Dokumentasi</span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">Galeri {{ $portal->nama_desa }}</h3>
                    <p class="text-slate-600 text-sm mt-1">Potret kegiatan masyarakat, potensi alam, UMKM, dan pelayanan desa.</p>
                </div>
                <a href="{{ route('portal.pariwisata.index') }}" class="text-sm font-semibold text-green-700 hover:text-green-900 whitespace-nowrap">Lihat Wisata &amp; UMKM &rarr;</a>
            </div>
            @php
                $galeriItems = collect();
                if (!empty($portal->tentang_gambar)) {
                    $galeriItems->push([
                        'src' => $portal->tentang_gambar_url,
                        'title' => $portal->nama_desa,
                        'tag' => 'Profil Desa',
                    ]);
                }
                if (isset($madings)) {
                    foreach ($madings as $m) {
                        if (!empty($m->gambar)) {
                            $galeriItems->push([
                                'src' => asset('storage/' . $m->gambar),
                                'title' => $m->judul,
                                'tag' => $m->kategori ?: 'Kegiatan',
                            ]);
                        }
                    }
                }
                if ($galeriItems->isEmpty()) {
                    $galeriItems = collect([
                        ['src' => asset('images/icon-tentang-desa.png'), 'title' => 'Pelayanan Kantor ' . $portal->nama_desa, 'tag' => 'Pemerintahan'],
                        ['src' => asset('images/icon-tentang-desa.png'), 'title' => 'Gotong Royong & Kegiatan Warga', 'tag' => 'Kemasyarakatan'],
                        ['src' => asset('images/icon-tentang-desa.png'), 'title' => 'Produk Unggulan UMKM Lokal', 'tag' => 'UMKM Desa'],
                        ['src' => asset('images/icon-tentang-desa.png'), 'title' => 'Pesona Alam & Wisata Desa', 'tag' => 'Pariwisata'],
                    ]);
                }
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($galeriItems->take(8) as $g)
                    <div class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition">
                        <div class="h-44 bg-green-50 overflow-hidden flex items-center justify-center">
                            <img src="{{ $g['src'] }}" alt="{{ $g['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="p-4">
                            <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-green-800 bg-green-100 px-2.5 py-0.5 rounded-full">{{ $g['tag'] }}</span>
                            <h4 class="font-semibold text-slate-900 text-sm mt-2 line-clamp-2">{{ $g['title'] }}</h4>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Layanan Cards (Dinamis berdasarkan Template Surat Aktif) -->
    @if($portal->layanan_aktif)
        <div id="layanan-surat" class="bg-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h3 class="text-2xl font-bold text-center text-gray-800 mb-3">{{ $portal->layanan_judul }}</h3>
                @if($portal->layanan_subjudul)
                    <p class="text-gray-500 text-center mb-10">{{ $portal->layanan_subjudul }}</p>
                @endif

                @if($layananTemplates->isEmpty())
                    <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl p-10 text-center text-gray-500 text-sm">
                        Belum ada layanan surat yang tersedia saat ini.
                    </div>
                @else
                    <div id="layanan-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($layananTemplates as $template)
                            @php
                                $kode = $template->jenisSurat?->kode_surat ?? 'SURAT';
                                $nama = $template->nama_surat ?: ($template->jenisSurat?->nama_surat ?? $template->judul_surat);
                                $desc = $template->keterangan
                                    ? \Illuminate\Support\Str::limit(strip_tags($template->keterangan), 140)
                                    : 'Layanan pembuatan ' . $nama . ' dari ' . $portal->nama_desa . '.';
                            @endphp
                            <div data-layanan-card class="{{ $loop->index >= 3 ? 'hidden ' : '' }}bg-gray-50 rounded-xl p-6 border border-gray-100 hover:shadow-md hover:border-green-200 transition flex flex-col h-full">
                                <div>
                                    <span class="text-xs font-bold text-green-700 bg-green-100 px-2 py-0.5 rounded-full uppercase">{{ $kode }}</span>
                                </div>
                                <h4 class="font-semibold text-gray-800 mt-3 mb-2 leading-snug">{{ $nama }}</h4>
                                <p class="text-gray-500 text-sm flex-grow leading-relaxed">{{ $desc }}</p>
                            </div>
                        @endforeach
                    </div>

                    @if($layananTemplates->count() > 3)
                        <div class="mt-8 flex justify-center">
                            <button
                                type="button"
                                id="layanan-toggle-btn"
                                aria-expanded="false"
                                aria-controls="layanan-grid"
                                class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg border border-green-700 bg-white text-green-800 text-sm font-semibold hover:bg-green-50 transition shadow-sm cursor-pointer"
                            >
                                <span id="layanan-toggle-label">Lihat Lebih Banyak</span>
                                <svg id="layanan-icon-down" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                                <svg id="layanan-icon-up" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                </svg>
                            </button>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @endif

    <!-- Cara Pengajuan -->
    @if($portal->cara_aktif)
        <div id="cara-pengajuan" class="bg-green-50/70 py-14 sm:py-16 flex-grow border-t border-green-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h3 class="text-2xl sm:text-3xl font-bold text-center text-slate-900 mb-10">{{ $portal->cara_judul ?: 'Cara Pengajuan Surat' }}</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-center">
                    @foreach($portal->getCaraLangkahList() as $c)
                        <div class="bg-white rounded-2xl p-6 border border-green-100 shadow-sm hover:shadow-md transition">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-green-700 text-white font-bold text-lg rounded-full mb-4 shadow-sm">{{ $c['step'] }}</div>
                            <h4 class="font-semibold text-slate-900 mb-2">{{ $c['title'] }}</h4>
                            <p class="text-slate-600 text-sm leading-relaxed">{{ $c['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Floating Asisten Chat Popup -->
    @include('partials.chat-popup')

    <!-- Footer -->
    @if($portal->footer_aktif)
        <footer class="bg-green-900 text-white py-8 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="font-semibold">{{ $portal->footer_nama }}</p>
                @if($portal->footer_alamat)
                    <p class="text-green-300 text-sm mt-1">{{ $portal->footer_alamat }}</p>
                @endif
                @if($portal->footer_copyright)
                    <p class="text-green-400 text-xs mt-3">&copy; {{ date('Y') }} {{ $portal->footer_copyright }}</p>
                @endif
            </div>
        </footer>
    @endif

    <script>
        (function () {
            const header = document.querySelector('.sticky-portal-navbar');
            const mobileToggle = document.getElementById('mobile-nav-toggle');
            const mobileMenu = document.getElementById('mobile-nav-menu');
            const iconOpen = document.getElementById('mobile-nav-icon-open');
            const iconClose = document.getElementById('mobile-nav-icon-close');
            const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));

            function setMobileMenu(open) {
                if (!mobileMenu || !mobileToggle) return;
                mobileMenu.classList.toggle('hidden', !open);
                mobileToggle.setAttribute('aria-expanded', String(open));
                if (iconOpen) iconOpen.classList.toggle('hidden', open);
                if (iconClose) iconClose.classList.toggle('hidden', !open);
            }

            if (mobileToggle && mobileMenu) {
                mobileToggle.addEventListener('click', function () {
                    setMobileMenu(mobileMenu.classList.contains('hidden'));
                });
            }

            const sectionIds = ['#struktur-organisasi', '#galeri-desa', '#layanan-surat', '#cara-pengajuan'];
            const sections = sectionIds
                .map((id) => document.querySelector(id))
                .filter(Boolean);

            function setActiveLink(activeHash) {
                navLinks.forEach((link) => {
                    const href = link.getAttribute('href');
                    const isHome = href === '{{ route('portal') }}';
                    const isActive = isHome ? activeHash === '' : href === activeHash;
                    link.classList.toggle('text-yellow-300', isActive);
                    link.classList.toggle('underline', isActive);
                    link.classList.toggle('decoration-yellow-400', isActive);
                    link.classList.toggle('decoration-2', isActive);
                    link.classList.toggle('underline-offset-8', isActive);
                    link.classList.toggle('text-white/90', !isActive);
                });
            }

            function updateActiveOnScroll() {
                const headerHeight = header ? header.getBoundingClientRect().height : 0;
                const scrollPos = window.scrollY + headerHeight + 36;
                const atBottom = (window.innerHeight + Math.ceil(window.scrollY)) >= (document.documentElement.scrollHeight - 8);
                let current = '';

                if (atBottom && sections.length > 0) {
                    current = '#' + sections[sections.length - 1].id;
                } else {
                    sections.forEach((sec) => {
                        const secTop = sec.getBoundingClientRect().top + window.scrollY;
                        if (scrollPos >= secTop) {
                            current = '#' + sec.id;
                        }
                    });
                }

                setActiveLink(current);
            }

            navLinks.forEach((link) => {
                link.addEventListener('click', function (e) {
                    const targetId = link.getAttribute('href');
                    if (!targetId || !targetId.startsWith('#')) return;
                    const target = document.querySelector(targetId);
                    if (!target) return;

                    e.preventDefault();
                    setMobileMenu(false);
                    setActiveLink(targetId);

                    const headerHeight = header ? header.getBoundingClientRect().height : 0;
                    const top = target.getBoundingClientRect().top + window.scrollY - headerHeight;
                    window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
                });
            });

            window.addEventListener('scroll', updateActiveOnScroll, { passive: true });
            updateActiveOnScroll();
        })();
    </script>

    @if($portal->layanan_aktif && $layananTemplates->count() > 3)
        <script>
            (function () {
                const grid = document.getElementById('layanan-grid');
                const toggleBtn = document.getElementById('layanan-toggle-btn');
                if (!grid || !toggleBtn) return;

                const label = document.getElementById('layanan-toggle-label');
                const iconDown = document.getElementById('layanan-icon-down');
                const iconUp = document.getElementById('layanan-icon-up');

                const INITIAL_COUNT = 3;
                const allCards = Array.from(grid.querySelectorAll('[data-layanan-card]'));
                const initialCards = allCards.slice(0, INITIAL_COUNT);
                const extraCards = allCards.slice(INITIAL_COUNT);

                let isExpanded = false;
                let hideTimer = null;

                function renderCards() {
                    const visibleCards = isExpanded ? allCards : initialCards;

                    if (hideTimer) {
                        clearTimeout(hideTimer);
                        hideTimer = null;
                    }

                    if (isExpanded) {
                        extraCards.forEach((card, idx) => {
                            card.classList.remove('hidden', 'layanan-card-leave');
                            card.style.animationDelay = Math.min(idx * 35, 210) + 'ms';
                            card.classList.add('layanan-card-enter');
                        });
                    } else {
                        extraCards.forEach((card) => {
                            card.classList.remove('layanan-card-enter');
                            card.style.animationDelay = '';
                            card.classList.add('layanan-card-leave');
                        });

                        hideTimer = setTimeout(() => {
                            extraCards.forEach((card) => {
                                if (!visibleCards.includes(card)) {
                                    card.classList.add('hidden');
                                    card.classList.remove('layanan-card-leave');
                                }
                            });
                            hideTimer = null;
                        }, 200);
                    }

                    label.textContent = isExpanded ? 'Lihat Lebih Sedikit' : 'Lihat Lebih Banyak';
                    iconDown.classList.toggle('hidden', isExpanded);
                    iconUp.classList.toggle('hidden', !isExpanded);
                    toggleBtn.setAttribute('aria-expanded', String(isExpanded));
                }

                toggleBtn.addEventListener('click', function () {
                    isExpanded = !isExpanded;
                    renderCards();
                });
            })();
        </script>
    @endif
</body>
</html>
