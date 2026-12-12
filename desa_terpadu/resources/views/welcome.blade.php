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
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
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
        @keyframes heroKenBurns {
            0% { transform: scale(1); }
            100% { transform: scale(1.08); }
        }
        .hero-slide-bg {
            transform: scale(1);
            will-change: transform;
        }
        .hero-slide.is-active .hero-slide-bg {
            animation: heroKenBurns 6.5s ease-out forwards;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen antialiased">
    <!-- Fixed Transparent-to-Green Navbar + Scroll-Revealed Pengumuman -->
    <header id="portal-sticky-header" class="sticky-portal-navbar w-full bg-transparent transition-all duration-300">
        @include('partials.portal-navbar', ['isHome' => true])

        <!-- Running Text Pengumuman (tersembunyi di scroll 0, muncul halus di bawah navbar saat scroll) -->
        @php
            $hasAnnouncementContent = $portal->pengumuman_judul
                || $portal->pengumuman_hari
                || $portal->pengumuman_waktu
                || $portal->pengumuman_catatan;
        @endphp
        @if($portal->pengumuman_aktif && $hasAnnouncementContent)
            <div id="portal-pengumuman-bar"
                 class="grid grid-rows-[0fr] opacity-0 -translate-y-2 pointer-events-none transition-all duration-300 ease-out"
                 aria-hidden="true">
                <div class="overflow-hidden">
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
                </div>
            </div>
        @endif
    </header>

    <!-- Hero Section -->
    @php
        $heroSlides = [
            [
                'src' => asset('images/hero/kantor-desa-eksterior.jpg'),
                'alt' => 'Eksterior Bangunan Kantor ' . $portal->nama_desa,
            ],
            [
                'src' => asset('images/hero/pelayanan-kantor.jpg'),
                'alt' => 'Suasana Pelayanan Administrasi Kantor ' . $portal->nama_desa,
            ],
            [
                'src' => asset('images/galeri/gotong-royong.jpg'),
                'alt' => 'Aktivitas Masyarakat ' . $portal->nama_desa,
            ],
        ];
    @endphp
    <div id="hero-section" class="relative w-full min-h-screen flex flex-col justify-center overflow-hidden bg-green-950 text-white pt-24 pb-20 sm:pt-28 sm:pb-24">
        {{-- Automatic Horizontal Background Slider --}}
        <div id="hero-slider-viewport" class="absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
            <div id="hero-slider-track" class="flex h-full w-full will-change-transform" style="transition: transform 800ms cubic-bezier(0.22, 1, 0.36, 1);">
                @foreach($heroSlides as $idx => $slide)
                    <div class="hero-slide {{ $idx === 0 ? 'is-active' : '' }} w-full h-full flex-shrink-0 relative overflow-hidden" data-hero-slide="{{ $idx }}">
                        <div class="hero-slide-bg w-full h-full bg-cover bg-center bg-no-repeat"
                             style="background-image: url('{{ $slide['src'] }}'); background-size: cover; background-position: center;"
                             role="img"
                             aria-label="{{ $slide['alt'] }}"></div>
                    </div>
                @endforeach
                {{-- Clone slide pertama untuk loop kanan-ke-kiri yang mulus --}}
                <div class="hero-slide w-full h-full flex-shrink-0 relative overflow-hidden" data-hero-slide-clone="0">
                    <div class="hero-slide-bg w-full h-full bg-cover bg-center bg-no-repeat"
                         style="background-image: url('{{ $heroSlides[0]['src'] }}'); background-size: cover; background-position: center;"></div>
                </div>
            </div>
        </div>

        {{-- Overlay Gelap Tipis dengan Sedikit Gradient Hijau --}}
        <div class="absolute inset-0 pointer-events-none z-[1]"
             style="background: linear-gradient(180deg, rgba(0, 0, 0, 0.45) 0%, rgba(10, 38, 22, 0.36) 55%, rgba(5, 46, 22, 0.48) 100%);"
             aria-hidden="true"></div>

        {{-- Konten Hero Statis --}}
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-left relative z-10">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-5 leading-tight tracking-tight max-w-3xl drop-shadow-sm">{{ $portal->hero_judul }}</h1>
            @if($portal->hero_deskripsi)
                <p class="text-white/95 text-base sm:text-lg leading-relaxed max-w-2xl mb-8 sm:mb-10 drop-shadow-sm">
                    {{ $portal->hero_deskripsi }}
                </p>
            @endif
            @if(!auth('web')->check() && !auth('admin')->check())
                <div class="flex flex-col sm:flex-row gap-4 justify-start">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 bg-yellow-400 text-green-950 px-8 py-3.5 rounded-xl font-bold text-base sm:text-lg hover:bg-yellow-300 hover:-translate-y-0.5 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-yellow-300 transition shadow-lg">
                        <span>Masuk ke Layanan</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>
            @endif
        </div>

        {{-- Navigasi Panah Minimalis Kiri & Kanan --}}
        <button type="button"
                id="hero-prev-btn"
                aria-label="Foto latar sebelumnya"
                class="hidden sm:inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-black/20 hover:bg-black/45 border border-white/20 text-white/75 hover:text-yellow-300 backdrop-blur-sm transition opacity-70 hover:opacity-100 absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 cursor-pointer">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button type="button"
                id="hero-next-btn"
                aria-label="Foto latar berikutnya"
                class="hidden sm:inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-black/20 hover:bg-black/45 border border-white/20 text-white/75 hover:text-yellow-300 backdrop-blur-sm transition opacity-70 hover:opacity-100 absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 cursor-pointer">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        {{-- Indikator 3 Titik di Bawah Hero --}}
        <div id="hero-slider-dots" class="absolute bottom-6 sm:bottom-8 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2" role="group" aria-label="Pilih foto latar hero">
            @foreach($heroSlides as $idx => $slide)
                <button type="button"
                        data-hero-dot="{{ $idx }}"
                        aria-label="Tampilkan slide {{ $idx + 1 }}"
                        aria-current="{{ $idx === 0 ? 'true' : 'false' }}"
                        class="h-2.5 rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-7 bg-yellow-400 shadow-sm' : 'w-2.5 bg-white/45 hover:bg-white/80' }}">
                </button>
            @endforeach
        </div>
    </div>

    <!-- 1. Profil Desa (Clean Editorial Layout) -->
    <section id="profil-desa" class="bg-white py-16 sm:py-20 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- Header + Underline Navigation (no pill clutter) -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-slate-200 pb-5">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#0C4D41] mb-1.5">Informasi Desa</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#07352D] tracking-tight">Profil {{ $portal->nama_desa }}</h2>
                </div>
                <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm font-semibold text-slate-600" aria-label="Bagian Profil Desa">
                    @if($portal->tentang_aktif)
                        <a href="#tentang-desa" class="hover:text-[#07352D] transition">Tentang</a>
                    @endif
                    @if($portal->geografis_aktif)
                        <a href="#geografis-desa" class="hover:text-[#07352D] transition">Wilayah</a>
                    @endif
                    @if($portal->visi_misi_aktif)
                        <a href="#visi-misi-desa" class="hover:text-[#07352D] transition">Visi &amp; Misi</a>
                    @endif
                    <a href="#sejarah-desa" class="hover:text-[#07352D] transition">Sejarah</a>
                    <a href="{{ route('portal.desa') }}" class="text-[#07352D] font-bold hover:underline whitespace-nowrap">Selengkapnya &rarr;</a>
                </nav>
            </div>

            <!-- Row 1: Editorial Tentang Desa + Balanced Sidebar (no empty dark rectangle) -->
            @if($portal->tentang_aktif || $portal->visi_misi_aktif)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                    @if($portal->tentang_aktif)
                        <div id="tentang-desa" class="{{ $portal->visi_misi_aktif ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-5">
                            @if(!empty($portal->tentang_gambar))
                                <div class="aspect-[16/9] w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                                    <img src="{{ $portal->tentang_gambar_url }}" alt="{{ $portal->tentang_judul ?: 'Tentang Desa' }}" class="w-full h-full object-cover">
                                </div>
                            @endif
                            <div>
                                <h3 class="text-xl sm:text-2xl font-extrabold text-[#07352D] tracking-tight mb-4">{{ $portal->tentang_judul ?: 'Tentang Desa' }}</h3>
                                <div class="space-y-4 text-slate-600 text-[15px] leading-[1.75] max-w-prose">
                                    @foreach($portal->getTentangParagraphs('left') as $p)
                                        <p>{{ $p }}</p>
                                    @endforeach
                                    @foreach($portal->getTentangParagraphs('right') as $p)
                                        <p>{{ $p }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Compact Editorial Sidebar (no stretched void) -->
                    <aside id="visi-misi-desa" class="{{ $portal->tentang_aktif ? 'lg:col-span-5' : 'lg:col-span-12' }} lg:sticky lg:top-28 space-y-8">
                        @if($portal->visi_misi_aktif && $portal->visi)
                            <div class="border-l-[3px] border-[#07352D] pl-5 py-0.5">
                                <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#0C4D41] mb-2">Visi Pembangunan</p>
                                <blockquote class="text-lg sm:text-[21px] font-bold leading-snug text-[#07352D] tracking-tight">
                                    “{{ $portal->visi }}”
                                </blockquote>
                            </div>
                        @endif

                        <!-- Clean Hairline Key Facts -->
                        <div class="border-t border-slate-200 pt-5 space-y-0 divide-y divide-slate-200/80 text-sm">
                            <div class="flex items-center justify-between py-3">
                                <span class="text-slate-500">Luas Wilayah</span>
                                <span class="font-bold text-[#07352D] tabular-nums">{{ $portal->geografis_luas ?: '-' }}</span>
                            </div>
                            <div class="flex items-center justify-between py-3">
                                <span class="text-slate-500">Layanan Surat Aktif</span>
                                <span class="font-bold text-[#07352D] tabular-nums">{{ $layananTemplates->count() }} Jenis</span>
                            </div>
                            @if($portal->geografis_aktif && $portal->geografis_batas_utara)
                                <div class="flex items-center justify-between py-3 gap-4">
                                    <span class="text-slate-500 shrink-0">Batas Utara</span>
                                    <span class="font-semibold text-slate-800 text-right truncate">{{ $portal->geografis_batas_utara }}</span>
                                </div>
                            @endif
                            <div class="pt-4">
                                <a href="{{ route('portal.kontak_darurat') }}" class="inline-flex items-center justify-between w-full px-4 py-3 rounded-lg bg-[#07352D] text-white text-xs sm:text-sm font-bold hover:bg-[#0C4D41] transition">
                                    <span>Kontak Darurat &amp; Bantuan</span>
                                    <span class="text-[#A5CE58]" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </aside>
                </div>
            @endif

            <!-- Row 2: Geografis Full-Width (gives Leaflet maps room so badges never overlap zoom controls) -->
            @if($portal->geografis_aktif)
                <div id="geografis-desa" class="border-t border-slate-200 pt-10 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                        <div class="max-w-2xl">
                            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#0C4D41] mb-1.5">Wilayah Administratif</p>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-[#07352D] tracking-tight">{{ $portal->geografis_judul ?: 'Geografis Desa' }}</h3>
                            @if($portal->geografis_konten)
                                <div class="mt-2">
                                    @include('partials.rich-text', ['text' => $portal->geografis_konten, 'textClass' => 'text-slate-600 text-sm sm:text-[15px] leading-relaxed'])
                                </div>
                            @endif
                        </div>
                        <a href="{{ route('portal.desa') }}#geografis" class="text-xs sm:text-sm font-bold text-[#07352D] hover:underline whitespace-nowrap">Detail Wilayah &rarr;</a>
                    </div>

                    <!-- Clean Hairline Boundary Strip (no 4 mini boxes) -->
                    <dl class="grid grid-cols-2 lg:grid-cols-4 border-y border-slate-200 divide-y lg:divide-y-0 lg:divide-x divide-slate-200">
                        <div class="py-3.5 pr-4 lg:pr-6">
                            <dt class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">Utara</dt>
                            <dd class="font-bold text-[#07352D] text-sm mt-0.5">{{ $portal->geografis_batas_utara ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 pl-4 lg:px-6">
                            <dt class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">Selatan</dt>
                            <dd class="font-bold text-[#07352D] text-sm mt-0.5">{{ $portal->geografis_batas_selatan ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 pr-4 lg:px-6">
                            <dt class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">Timur</dt>
                            <dd class="font-bold text-[#07352D] text-sm mt-0.5">{{ $portal->geografis_batas_timur ?: '-' }}</dd>
                        </div>
                        <div class="py-3.5 pl-4 lg:pl-6">
                            <dt class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">Barat</dt>
                            <dd class="font-bold text-[#07352D] text-sm mt-0.5">{{ $portal->geografis_batas_barat ?: '-' }}</dd>
                        </div>
                    </dl>

                    <div>
                        @include('partials.geografis-maps', ['mapSuffix' => 'home'])
                    </div>
                </div>
            @endif

            <!-- Row 3: 3-Column Open Editorial Strip (Misi, Potensi, Perekonomian — zero card soup) -->
            @if(($portal->visi_misi_aktif && $portal->misi) || $portal->potensi_aktif || $portal->perekonomian_aktif)
                <div class="border-t border-slate-200 pt-10 grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
                    @if($portal->visi_misi_aktif && $portal->misi)
                        <div class="space-y-2.5">
                            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#0C4D41]">Misi Strategis</p>
                            <h3 class="text-lg font-extrabold text-[#07352D] tracking-tight">Program Prioritas</h3>
                            @include('partials.rich-text', ['text' => $portal->misi])
                        </div>
                    @endif

                    @if($portal->potensi_aktif)
                        <div class="space-y-2.5">
                            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#0C4D41]">Unggulan Daerah</p>
                            <h3 class="text-lg font-extrabold text-[#07352D] tracking-tight">{{ $portal->potensi_judul ?: 'Potensi Desa' }}</h3>
                            @include('partials.rich-text', ['text' => $portal->potensi_konten])
                        </div>
                    @endif

                    @if($portal->perekonomian_aktif)
                        <div class="space-y-2.5">
                            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#0C4D41]">Ekonomi Masyarakat</p>
                            <h3 class="text-lg font-extrabold text-[#07352D] tracking-tight">{{ $portal->perekonomian_judul ?: 'Perekonomian Desa' }}</h3>
                            @include('partials.rich-text', ['text' => $portal->perekonomian_konten])
                        </div>
                    @endif
                </div>
            @endif

            <!-- Row 4: Open Editorial Timeline (Sejarah) -->
            <div id="sejarah-desa" class="border-t border-slate-200 pt-10 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#0C4D41] mb-1.5">Jejak Langkah</p>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-[#07352D] tracking-tight">Sejarah {{ $portal->nama_desa }}</h3>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-md">Dari permukiman agraris berbasis gotong royong menuju pelayanan publik desa berbasis digital.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-10">
                    <div class="border-t-2 border-[#07352D] pt-4">
                        <span class="text-xs font-extrabold font-mono text-[#0C4D41]">01</span>
                        <h4 class="font-bold text-[#07352D] text-sm mt-1">Masa Perintisan</h4>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">Pembentukan dusun-dusun awal dan penguatan lembaga musyawarah desa.</p>
                    </div>
                    <div class="border-t-2 border-[#07352D]/60 pt-4">
                        <span class="text-xs font-extrabold font-mono text-[#0C4D41]">02</span>
                        <h4 class="font-bold text-[#07352D] text-sm mt-1">Pengembangan Wilayah</h4>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">Pembangunan akses jalan, irigasi pertanian, dan sarana pelayanan warga.</p>
                    </div>
                    <div class="border-t-2 border-[#A5CE58] pt-4">
                        <span class="text-xs font-extrabold font-mono text-[#0C4D41]">03</span>
                        <h4 class="font-bold text-[#07352D] text-sm mt-1">Era Desa Digital</h4>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">Layanan surat online, katalog UMKM, pariwisata, dan informasi desa terpadu.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Struktural: Struktur Organisasi Pemerintah Desa -->
    @if($portal->struktur_aktif)
        @include('partials.struktur-organisasi')
    @endif

    <!-- 3. Layanan: Layanan Surat & Cara Pengajuan -->
    @if($portal->layanan_aktif)
        <div id="layanan-surat" class="bg-white py-16 border-t border-emerald-950/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <span class="inline-block bg-[#07352D]/5 text-[#07352D] text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full border border-[#07352D]/10 mb-2">Layanan Digital</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-[#07352D] tracking-tight">{{ $portal->layanan_judul }}</h3>
                    @if($portal->layanan_subjudul)
                        <p class="text-slate-600 text-sm mt-2">{{ $portal->layanan_subjudul }}</p>
                    @endif
                </div>

                @if($layananTemplates->isEmpty())
                    <div class="bg-[#F6FBF7] border border-dashed border-emerald-950/20 rounded-2xl p-10 text-center text-slate-500 text-sm">
                        Belum ada layanan surat yang tersedia saat ini.
                    </div>
                @else
                    <div id="layanan-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($layananTemplates as $template)
                            @php
                                $kode = $template->jenisSurat?->kode_surat ?? 'SURAT';
                                $nama = $template->nama_surat ?: ($template->jenisSurat?->nama_surat ?? $template->judul_surat);
                                $desc = $template->keterangan
                                    ? \Illuminate\Support\Str::limit(strip_tags($template->keterangan), 140)
                                    : 'Layanan pembuatan ' . $nama . ' dari ' . $portal->nama_desa . '.';
                            @endphp
                            <div data-layanan-card class="{{ $loop->index >= 3 ? 'hidden ' : '' }}bg-[#F6FBF7] rounded-2xl p-6 border border-emerald-950/10 hover:bg-white hover:shadow-md hover:-translate-y-0.5 transition flex flex-col h-full">
                                <div>
                                    <span class="text-[11px] font-extrabold text-[#07352D] bg-[#A5CE58]/30 px-2.5 py-0.5 rounded-full uppercase tracking-wider">{{ $kode }}</span>
                                </div>
                                <h4 class="font-bold text-[#07352D] mt-3.5 mb-2 leading-snug text-base">{{ $nama }}</h4>
                                <p class="text-slate-600 text-sm flex-grow leading-relaxed">{{ $desc }}</p>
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

    @if($portal->cara_aktif)
        <div id="cara-pengajuan" class="bg-[#F6FBF7] py-14 sm:py-16 border-t border-emerald-950/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-xl mx-auto mb-10">
                    <span class="inline-block bg-[#07352D]/5 text-[#07352D] text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full border border-[#07352D]/10 mb-2">Alur Mudah</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-[#07352D] tracking-tight">{{ $portal->cara_judul ?: 'Cara Pengajuan Surat' }}</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($portal->getCaraLangkahList() as $c)
                        <div class="portal-bento-card p-6 hover:-translate-y-0.5 hover:shadow-md transition flex flex-col items-start text-left">
                            <div class="inline-flex items-center justify-center w-10 h-10 bg-[#07352D] text-[#A5CE58] font-extrabold text-sm rounded-xl mb-4 tabular-nums">{{ $c['step'] }}</div>
                            <h4 class="font-bold text-[#07352D] mb-1.5">{{ $c['title'] }}</h4>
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
    @include('partials.portal-footer')

    <script>
        (function () {
            const header = document.querySelector('.sticky-portal-navbar');
            const nav = document.querySelector('[data-portal-nav]');
            const pengumumanBar = document.getElementById('portal-pengumuman-bar');
            const mobileToggle = document.getElementById('mobile-nav-toggle');
            const mobileMenu = document.getElementById('mobile-nav-menu');
            const iconOpen = document.getElementById('mobile-nav-icon-open');
            const iconClose = document.getElementById('mobile-nav-icon-close');
            const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));

            function updateNavbarAppearance() {
                const isMobileOpen = mobileMenu && !mobileMenu.classList.contains('hidden');
                const scrolledDown = window.scrollY > 60;
                const isNavSolid = scrolledDown || isMobileOpen;

                if (nav) {
                    nav.classList.toggle('bg-green-800', isNavSolid);
                    nav.classList.toggle('border-green-700/60', isNavSolid);
                    nav.classList.toggle('shadow-sm', isNavSolid);
                    nav.classList.toggle('bg-transparent', !isNavSolid);
                    nav.classList.toggle('border-transparent', !isNavSolid);
                    nav.classList.toggle('shadow-none', !isNavSolid);
                }

                if (pengumumanBar) {
                    pengumumanBar.classList.toggle('grid-rows-[1fr]', scrolledDown);
                    pengumumanBar.classList.toggle('opacity-100', scrolledDown);
                    pengumumanBar.classList.toggle('translate-y-0', scrolledDown);
                    pengumumanBar.classList.toggle('pointer-events-auto', scrolledDown);
                    pengumumanBar.classList.toggle('grid-rows-[0fr]', !scrolledDown);
                    pengumumanBar.classList.toggle('opacity-0', !scrolledDown);
                    pengumumanBar.classList.toggle('-translate-y-2', !scrolledDown);
                    pengumumanBar.classList.toggle('pointer-events-none', !scrolledDown);
                    pengumumanBar.setAttribute('aria-hidden', String(!scrolledDown));
                }
            }

            function setMobileMenu(open) {
                if (!mobileMenu || !mobileToggle) return;
                mobileMenu.classList.toggle('hidden', !open);
                mobileToggle.setAttribute('aria-expanded', String(open));
                if (iconOpen) iconOpen.classList.toggle('hidden', open);
                if (iconClose) iconClose.classList.toggle('hidden', !open);
                updateNavbarAppearance();
            }

            if (mobileToggle && mobileMenu) {
                mobileToggle.addEventListener('click', function () {
                    setMobileMenu(mobileMenu.classList.contains('hidden'));
                });
            }

            const sectionIds = ['#struktur-organisasi', '#layanan-surat'];
            const sections = sectionIds
                .map((id) => document.querySelector(id))
                .filter(Boolean);
            const activeParents = new Set();

            function setActiveLink(activeHash) {
                activeParents.clear();

                navLinks.forEach((link) => {
                    const href = link.getAttribute('href');
                    const isHome = href === '{{ route('portal') }}';
                    const isActive = isHome ? activeHash === '' : href === activeHash;
                    const parentKey = link.getAttribute('data-dropdown-parent');

                    if (parentKey) {
                        link.classList.toggle('text-yellow-300', isActive);
                        link.classList.toggle('bg-white/10', isActive && Boolean(link.closest('[data-dropdown-menu]')));
                        link.classList.toggle('bg-green-700/50', isActive && !link.closest('[data-dropdown-menu]'));
                        link.classList.toggle('font-semibold', isActive);
                        link.classList.toggle('font-medium', !isActive);
                        link.classList.toggle('text-white/90', !isActive);
                        const dot = link.querySelector('[data-active-dot]');
                        if (dot) dot.classList.toggle('hidden', !isActive);
                        if (isActive) activeParents.add(parentKey);
                    } else {
                        link.classList.toggle('text-yellow-300', isActive);
                        link.classList.toggle('underline', isActive);
                        link.classList.toggle('decoration-yellow-400', isActive);
                        link.classList.toggle('decoration-2', isActive);
                        link.classList.toggle('underline-offset-8', isActive);
                        link.classList.toggle('text-white/90', !isActive);
                    }
                });

                document.querySelectorAll('[data-nav-dropdown-trigger]').forEach((trigger) => {
                    const key = trigger.getAttribute('data-nav-dropdown-trigger');
                    const parentActive = activeParents.has(key);
                    trigger.classList.toggle('text-yellow-300', parentActive);
                    trigger.classList.toggle('underline', parentActive);
                    trigger.classList.toggle('decoration-yellow-400', parentActive);
                    trigger.classList.toggle('decoration-2', parentActive);
                    trigger.classList.toggle('underline-offset-8', parentActive);
                    trigger.classList.toggle('text-white/90', !parentActive);
                });

                document.querySelectorAll('[data-mobile-dropdown-trigger]').forEach((trigger) => {
                    const key = trigger.getAttribute('data-mobile-dropdown-trigger');
                    const parentActive = activeParents.has(key);
                    trigger.classList.toggle('text-yellow-300', parentActive);
                    trigger.classList.toggle('bg-green-700/40', parentActive);
                    trigger.classList.toggle('text-white/90', !parentActive);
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

            window.addEventListener('scroll', function () {
                updateNavbarAppearance();
                updateActiveOnScroll();
            }, { passive: true });
            updateNavbarAppearance();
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

    <script>
        (function () {
            const hero = document.getElementById('hero-section');
            const track = document.getElementById('hero-slider-track');
            const dots = Array.from(document.querySelectorAll('[data-hero-dot]'));
            const slides = Array.from(document.querySelectorAll('[data-hero-slide]'));
            const cloneSlide = document.querySelector('[data-hero-slide-clone]');
            const prevBtn = document.getElementById('hero-prev-btn');
            const nextBtn = document.getElementById('hero-next-btn');

            if (!hero || !track || !slides.length) return;

            const total = slides.length;
            const INTERVAL_MS = 5000;
            const TRANSITION_MS = 800;
            const TRANSITION_STYLE = `transform ${TRANSITION_MS}ms cubic-bezier(0.22, 1, 0.36, 1)`;
            let current = 0;
            let timer = null;
            let snapTimer = null;

            function updateDots(activeIdx) {
                dots.forEach((dot, i) => {
                    const active = i === activeIdx;
                    dot.setAttribute('aria-current', String(active));
                    dot.classList.toggle('w-7', active);
                    dot.classList.toggle('bg-yellow-400', active);
                    dot.classList.toggle('shadow-sm', active);
                    dot.classList.toggle('w-2.5', !active);
                    dot.classList.toggle('bg-white/45', !active);
                    dot.classList.toggle('hover:bg-white/80', !active);
                });
            }

            function restartKenBurns(targetIdx) {
                slides.forEach((s, i) => {
                    s.classList.remove('is-active');
                    if (i === targetIdx) {
                        void s.offsetWidth;
                        s.classList.add('is-active');
                    }
                });
                if (cloneSlide) {
                    cloneSlide.classList.toggle('is-active', targetIdx === total);
                }
            }

            function snapToZero() {
                if (current < total) return;
                track.style.transition = 'none';
                track.style.transform = 'translateX(0%)';
                current = 0;
                void track.offsetWidth;
                restartKenBurns(0);
            }

            function goTo(index, withTransition = true) {
                if (snapTimer) {
                    clearTimeout(snapTimer);
                    snapTimer = null;
                }
                track.style.transition = withTransition ? TRANSITION_STYLE : 'none';
                track.style.transform = `translateX(-${index * 100}%)`;
                const normalized = ((index % total) + total) % total;
                current = index;
                updateDots(normalized);
                restartKenBurns(index === total ? total : normalized);

                if (index >= total) {
                    snapTimer = setTimeout(snapToZero, TRANSITION_MS + 30);
                }
            }

            function nextSlide() {
                if (current >= total) {
                    snapToZero();
                }
                goTo(current + 1, true);
            }

            function prevSlide() {
                if (current <= 0) {
                    track.style.transition = 'none';
                    track.style.transform = `translateX(-${total * 100}%)`;
                    void track.offsetWidth;
                    current = total;
                    goTo(total - 1, true);
                } else {
                    goTo(current - 1, true);
                }
            }

            track.addEventListener('transitionend', function (e) {
                if (e.target !== track || e.propertyName !== 'transform') return;
                if (current >= total) {
                    if (snapTimer) {
                        clearTimeout(snapTimer);
                        snapTimer = null;
                    }
                    snapToZero();
                }
            });

            function startAuto() {
                stopAuto();
                timer = setInterval(nextSlide, INTERVAL_MS);
            }

            function stopAuto() {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            }

            prevBtn?.addEventListener('click', function () {
                prevSlide();
                startAuto();
            });

            nextBtn?.addEventListener('click', function () {
                nextSlide();
                startAuto();
            });

            dots.forEach((dot) => {
                dot.addEventListener('click', function () {
                    const idx = Number(dot.getAttribute('data-hero-dot'));
                    if (Number.isNaN(idx) || idx === (current % total)) return;
                    if (current >= total) {
                        snapToZero();
                    }
                    goTo(idx, true);
                    startAuto();
                });
            });

            [prevBtn, nextBtn, document.getElementById('hero-slider-dots')].forEach((ctrl) => {
                if (!ctrl) return;
                ctrl.addEventListener('mouseenter', stopAuto);
                ctrl.addEventListener('mouseleave', startAuto);
            });

            let touchStartX = 0;
            let touchStartY = 0;
            hero.addEventListener('touchstart', function (e) {
                if (!e.touches || !e.touches.length) return;
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
            }, { passive: true });

            hero.addEventListener('touchend', function (e) {
                if (!e.changedTouches || !e.changedTouches.length) return;
                const dx = e.changedTouches[0].clientX - touchStartX;
                const dy = e.changedTouches[0].clientY - touchStartY;
                if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
                    if (dx < 0) {
                        nextSlide();
                    } else {
                        prevSlide();
                    }
                    startAuto();
                }
            }, { passive: true });

            startAuto();
        })();
    </script>
</body>
</html>
