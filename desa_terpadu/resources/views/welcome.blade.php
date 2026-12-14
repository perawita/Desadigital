<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $portal->hero_judul }} — {{ $portal->nama_desa }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .pd-display {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            letter-spacing: -0.02em;
        }
        html {
            overflow-x: clip;
            scroll-behavior: smooth;
            scroll-padding-top: 7.25rem;
        }
        body { font-family: 'Poppins', system-ui, -apple-system, sans-serif; }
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
                        <div class="inline-flex items-center gap-1.5 bg-[#FEC700] text-[#052E16] font-extrabold px-3 sm:px-4 py-1 rounded-r-lg shadow-sm z-10 flex-shrink-0 text-xs uppercase tracking-wider">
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
    <div id="hero-section" class="relative w-full min-h-screen flex flex-col justify-center overflow-hidden bg-[#005A24] text-white pt-24 pb-20 sm:pt-28 sm:pb-24">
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
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 bg-[#FEC700] text-[#052E16] px-8 py-3.5 rounded-xl font-extrabold text-base sm:text-lg hover:bg-[#FFD426] hover:-translate-y-0.5 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-white transition shadow-lg">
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
                class="hidden sm:inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-black/20 hover:bg-black/45 border border-white/20 text-white/75 hover:text-[#FEC700] backdrop-blur-sm transition opacity-70 hover:opacity-100 absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 cursor-pointer">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button type="button"
                id="hero-next-btn"
                aria-label="Foto latar berikutnya"
                class="hidden sm:inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-black/20 hover:bg-black/45 border border-white/20 text-white/75 hover:text-[#FEC700] backdrop-blur-sm transition opacity-70 hover:opacity-100 absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 cursor-pointer">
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
                        class="h-2.5 rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-7 bg-[#FEC700] shadow-sm' : 'w-2.5 bg-white/45 hover:bg-white/80' }}">
                </button>
            @endforeach
        </div>
    </div>

    <!-- 0.5. Kata Sambutan Kepala Desa -->
    @include('partials.sambutan-indeks', ['showIndeks' => false])

    <!-- 1. Profil Desa: Tentang Desa (Editorial Layout ala Profil Desa) -->
    @if($portal->tentang_aktif)
        @php
            $tentangKiri  = collect($portal->getTentangParagraphs('left'));
            $tentangKanan = collect($portal->getTentangParagraphs('right'));
            $lead         = $tentangKiri->first();
            $kiriSisa     = $tentangKiri->slice(1);
        @endphp
        <section id="profil-desa" class="bg-white py-16 sm:py-24">
            <div id="tentang-desa" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-start">
                    <div class="lg:col-span-4 space-y-6">
                        <div>
                            <h2 class="pd-display text-4xl sm:text-5xl font-extrabold text-[#008035] leading-[1.02]">
                                {{ $portal->tentang_judul ?: 'Tentang Desa' }}
                            </h2>
                            @if($portal->tentang_label)
                                <p class="mt-3 text-sm text-slate-500">{{ $portal->tentang_label }}</p>
                            @endif
                        </div>

                        {{-- Clean Hairline Key Facts --}}
                        <div class="border-t border-slate-200 pt-4 divide-y divide-slate-200/80 text-sm">
                            <div class="flex items-center justify-between py-2.5">
                                <span class="text-slate-500">Luas Wilayah</span>
                                <span class="font-bold text-[#008035] tabular-nums">{{ $portal->geografis_luas ?: '-' }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2.5">
                                <span class="text-slate-500">Layanan Surat</span>
                                <span class="font-bold text-[#008035] tabular-nums">{{ $layananTemplates->count() }} Jenis</span>
                            </div>
                            @if($portal->geografis_aktif && $portal->geografis_batas_utara)
                                <div class="flex items-center justify-between py-2.5 gap-4">
                                    <span class="text-slate-500 shrink-0">Batas Utara</span>
                                    <span class="font-semibold text-slate-800 text-right truncate">{{ $portal->geografis_batas_utara }}</span>
                                </div>
                            @endif
                            <div class="pt-4">
                                <a href="{{ route('portal.kontak_darurat') }}" class="inline-flex items-center justify-between w-full px-4 py-3 rounded-xl bg-[#008035] text-white text-xs sm:text-sm font-bold hover:bg-[#006B2C] transition">
                                    <span>Kontak Darurat &amp; Bantuan</span>
                                    <span class="text-[#FEC700]" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-8">
                        @if(!empty($portal->tentang_gambar))
                            <div class="aspect-[16/9] w-full overflow-hidden rounded-2xl bg-slate-100 mb-8 shadow-[0_8px_28px_-8px_rgba(0, 128, 53,0.12)]">
                                <img src="{{ $portal->tentang_gambar_url }}" alt="{{ $portal->tentang_judul ?: 'Tentang Desa' }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                        @if($lead)
                            <p class="pd-display text-xl sm:text-[26px] font-semibold text-[#008035] leading-snug max-w-3xl">{{ $lead }}</p>
                        @endif
                        <div class="mt-8 pt-8 border-t border-slate-200 grid md:grid-cols-2 gap-x-10 gap-y-4 text-slate-600 text-[15px] leading-[1.8]">
                            <div class="space-y-4">
                                @foreach($kiriSisa as $p)<p>{{ $p }}</p>@endforeach
                            </div>
                            <div class="space-y-4">
                                @foreach($tentangKanan as $p)<p>{{ $p }}</p>@endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Terasering Sejarah (tepat di bawah Tentang Desa) -->
    <section id="sejarah-desa" class="bg-[#F6FBF7] pt-16 sm:pt-24 border-t border-[#008035]/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 pb-12 sm:pb-16">
                <h2 class="lg:col-span-5 pd-display text-4xl sm:text-5xl font-extrabold text-[#008035] leading-[1.02]">
                    Sejarah {{ $portal->nama_desa }}
                </h2>
                <div class="lg:col-span-7 space-y-4 text-[15px] text-slate-600 leading-[1.8] max-w-2xl">
                    <p>{{ $portal->nama_desa }} bermula dari permukiman agraris masyarakat yang tumbuh di kawasan subur lereng perbukitan dan persawahan. Nilai gotong royong, musyawarah, serta kearifan lokal menjadi fondasi utama kehidupan sosial warga sejak awal berdirinya desa.</p>
                    <p>Seiring perkembangan wilayah, masyarakat mulai mengembangkan sektor pertanian terpadu, perkebunan, perikanan, serta kerajinan dan wisata desa yang menjadi penggerak ekonomi keluarga.</p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <ol class="grid grid-cols-1 md:grid-cols-3 md:items-end">
                <li class="bg-[#E3EFE6] border-t-4 border-[#006B2C]/40 p-6 sm:p-8 md:min-h-[200px]">
                    <h3 class="pd-display text-xl font-bold text-[#008035]">Fase Awal</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">Pembentukan dusun-dusun perintis dan penguatan lembaga adat serta musyawarah desa.</p>
                </li>
                <li class="bg-[#006B2C] border-t-4 border-[#FEC700]/60 p-6 sm:p-8 md:min-h-[280px]">
                    <h3 class="pd-display text-xl font-bold text-white">Fase Pembangunan</h3>
                    <p class="mt-2 text-sm text-white/90 leading-relaxed">Penataan infrastruktur jalan desa, irigasi pertanian, dan fasilitas pelayanan warga.</p>
                </li>
                <li class="bg-[#008035] border-t-4 border-[#FEC700] p-6 sm:p-8 md:min-h-[360px]">
                    <h3 class="pd-display text-xl font-bold text-[#FEC700]">Era Digital</h3>
                    <p class="mt-2 text-sm text-white/90 leading-relaxed">Transformasi pelayanan surat online, katalog UMKM, pariwisata, dan informasi publik terpadu.</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- Visi & Misi: Blok Emerald Kontras -->
    @if($portal->visi_misi_aktif)
        <section id="visi-misi-desa" class="bg-[#008035] py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
                    <div class="lg:col-span-7">
                        <h2 class="pd-display text-lg font-bold text-[#FEC700]">Visi</h2>
                        <blockquote class="pd-display mt-4 text-2xl sm:text-4xl font-bold text-white leading-[1.2] whitespace-pre-line">{{ $portal->visi }}</blockquote>
                    </div>
                    <div class="lg:col-span-5 lg:border-l lg:border-white/15 lg:pl-12">
                        <h2 class="pd-display text-lg font-bold text-[#FEC700]">Misi</h2>
                        <div class="mt-4">
                            @include('partials.rich-text', ['text' => $portal->misi, 'tone' => 'dark', 'textClass' => 'text-white/95 text-[15px] leading-[1.8]'])
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Geografis -->
    @if($portal->geografis_aktif)
        <section id="geografis-desa" class="border-b border-[#008035]/10 bg-white py-16 sm:py-20 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-end gap-5 lg:gap-12 mb-8 sm:mb-10">
                    <div class="lg:col-span-5">
                        <p class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.18em] text-[#006B2C]">
                            <span class="h-px w-7 bg-[#FEC700]" aria-hidden="true"></span>
                            Profil Wilayah
                        </p>
                        <h2 class="pd-display mt-3 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.05]">
                            {{ $portal->geografis_judul ?: 'Geografis Desa' }}
                        </h2>
                    </div>
                    <div class="lg:col-span-7 lg:pb-1">
                        @if($portal->geografis_konten)
                            @include('partials.rich-text', [
                                'text' => $portal->geografis_konten,
                                'textClass' => 'text-slate-600 text-sm sm:text-[15px] leading-[1.8]',
                                'class' => 'max-w-3xl',
                            ])
                        @endif
                        <div class="pt-2">
                            <a href="{{ route('portal.desa') }}#geografis" class="inline-flex items-center gap-2 text-sm font-bold text-[#008035] hover:text-[#006B2C] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C] focus-visible:ring-offset-2 rounded-sm">
                                <span>Detail Wilayah</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="overflow-hidden rounded-2xl bg-white shadow-[0_12px_36px_-24px_rgba(0, 128, 53,0.35)] ring-1 ring-[#008035]/10">
                    @include('partials.geografis-maps', ['mapSuffix' => 'home', 'bleed' => false])
                </div>
            </div>
        </section>
    @endif

    <!-- Potensi & Perekonomian + Showcase Pariwisata & UMKM -->
    <section id="potensi-desa" class="bg-[#F6FBF7] py-16 sm:py-24 border-t border-[#008035]/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
            @if($portal->potensi_aktif || $portal->perekonomian_aktif)
                <div>
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8">
                        <h2 class="pd-display text-4xl sm:text-5xl font-extrabold text-[#008035] leading-[1.02] max-w-xl">
                            Potensi &amp; Perekonomian Desa
                        </h2>
                        <div class="grid sm:grid-cols-2 gap-3 w-full lg:w-auto lg:min-w-[480px]">
                            <x-portal-action-card
                                :href="route('portal.pariwisata.index')"
                                variant="pariwisata"
                                tone="dark"
                                title="Jelajahi Pariwisata"
                                subtitle="Destinasi & wisata unggulan desa"
                                :compact="true"
                            />
                            <x-portal-action-card
                                :href="route('portal.umkm.index')"
                                variant="umkm"
                                title="Lihat UMKM Desa"
                                subtitle="Produk & pelaku usaha lokal"
                                :compact="true"
                            />
                        </div>
                    </div>

                    <div class="mt-12 grid grid-cols-1 {{ ($portal->potensi_aktif && $portal->perekonomian_aktif) ? 'md:grid-cols-2 md:divide-x divide-[#008035]/15' : '' }} gap-12 md:gap-0 border-t-2 border-[#008035]">
                        @if($portal->potensi_aktif)
                            <div class="{{ $portal->perekonomian_aktif ? 'md:pr-12' : '' }} pt-8 space-y-4">
                                <h3 class="pd-display text-2xl font-bold text-[#008035]">{{ $portal->potensi_judul ?: 'Potensi Desa' }}</h3>
                                @include('partials.rich-text', ['text' => $portal->potensi_konten, 'textClass' => 'text-slate-600 text-[15px] leading-[1.8]'])
                            </div>
                        @endif

                        @if($portal->perekonomian_aktif)
                            <div class="{{ $portal->potensi_aktif ? 'md:pl-12' : '' }} pt-8 space-y-4">
                                <h3 class="pd-display text-2xl font-bold text-[#008035]">{{ $portal->perekonomian_judul ?: 'Perekonomian Desa' }}</h3>
                                @include('partials.rich-text', ['text' => $portal->perekonomian_konten, 'textClass' => 'text-slate-600 text-[15px] leading-[1.8]'])
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @php
                $wisataFallbacks = [
                    'images/galeri/wisata-alam.jpg',
                    'images/potensi/bukit-panorama.jpg',
                    'images/galeri/wisata-alam.jpg',
                ];
                $umkmFallbacks = [
                    'images/galeri/umkm-desa.jpg',
                    'images/potensi/kopi-robusta.jpg',
                    'images/potensi/tenun-bambu.jpg',
                ];
            @endphp

            {{-- Synced Pariwisata & UMKM Photo Showcases --}}
            @if((isset($pariwisataPreview) && $pariwisataPreview->isNotEmpty()) || (isset($umkmPreview) && $umkmPreview->isNotEmpty()))
                <div class="space-y-10 border-t border-slate-200 pt-10">
                    @if(isset($pariwisataPreview) && $pariwisataPreview->isNotEmpty())
                        <div class="space-y-5">
                            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#006B2C] mb-1">Pariwisata Desa</p>
                                    <h3 class="text-xl sm:text-2xl font-extrabold text-[#008035] tracking-tight">Destinasi Wisata yang Berperan</h3>
                                    <p class="text-xs sm:text-sm text-slate-600 mt-1">Destinasi wisata aktif yang menjadi daya tarik kunjungan dan penggerak ekonomi warga.</p>
                                </div>
                                <x-portal-action-card
                                    :href="route('portal.pariwisata.index')"
                                    variant="pariwisata"
                                    title="Semua Pariwisata"
                                    subtitle="Jelajahi seluruh destinasi desa"
                                    :count="$pariwisataCount ?? $pariwisataPreview->count()"
                                    countLabel="Wisata"
                                    :compact="true"
                                    class="shrink-0 w-full sm:w-auto"
                                />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                                @foreach($pariwisataPreview as $wisata)
                                    @php
                                        $wGaleri = is_array($wisata->galeri ?? null) ? $wisata->galeri : [];
                                        $wImg = !empty($wGaleri[0])
                                            ? (\Illuminate\Support\Str::startsWith($wGaleri[0], ['http://', 'https://', '/']) ? $wGaleri[0] : asset('storage/' . ltrim($wGaleri[0], '/')))
                                            : asset($wisataFallbacks[$loop->index % count($wisataFallbacks)]);
                                    @endphp
                                    <x-portal-card :href="route('portal.pariwisata.show', $wisata->id_pariwisata)" padding="p-0" class="group overflow-hidden flex flex-col">
                                        <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                                            <img src="{{ $wImg }}"
                                                 alt="{{ $wisata->nama_wisata }}"
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        </div>
                                        <div class="p-4 flex-1 flex flex-col justify-between">
                                            <div>
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $wisata->kategori ?: 'Wisata Desa' }}</p>
                                                <h4 class="font-bold text-sm sm:text-base text-[#008035] mt-1 leading-snug line-clamp-2 group-hover:underline">{{ $wisata->nama_wisata }}</h4>
                                            </div>
                                            @if(!empty($wisata->lokasi))
                                                <p class="text-xs text-slate-500 mt-2.5 line-clamp-1">{{ $wisata->lokasi }}</p>
                                            @endif
                                        </div>
                                    </x-portal-card>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(isset($umkmPreview) && $umkmPreview->isNotEmpty())
                        <div class="{{ isset($pariwisataPreview) && $pariwisataPreview->isNotEmpty() ? 'border-t border-slate-200 pt-10 ' : '' }}space-y-5">
                            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#006B2C] mb-1">Ekonomi Produktif</p>
                                    <h3 class="text-xl sm:text-2xl font-extrabold text-[#008035] tracking-tight">UMKM yang Berperan</h3>
                                    <p class="text-xs sm:text-sm text-slate-600 mt-1">Pelaku usaha mikro, kecil, dan menengah yang menopang ekonomi masyarakat desa.</p>
                                </div>
                                <x-portal-action-card
                                    :href="route('portal.umkm.index')"
                                    variant="umkm"
                                    title="Semua UMKM"
                                    subtitle="Katalog produk & usaha warga"
                                    :count="$umkmCount ?? $umkmPreview->count()"
                                    countLabel="UMKM"
                                    :compact="true"
                                    class="shrink-0 w-full sm:w-auto"
                                />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                                @foreach($umkmPreview as $umkm)
                                    @php
                                        $uGaleri = is_array($umkm->galeri ?? null) ? $umkm->galeri : [];
                                        $uImg = !empty($uGaleri[0])
                                            ? (\Illuminate\Support\Str::startsWith($uGaleri[0], ['http://', 'https://', '/']) ? $uGaleri[0] : asset('storage/' . ltrim($uGaleri[0], '/')))
                                            : asset($umkmFallbacks[$loop->index % count($umkmFallbacks)]);
                                    @endphp
                                    <x-portal-card :href="route('portal.umkm.show', $umkm->id_umkm)" padding="p-0" class="group overflow-hidden flex flex-col">
                                        <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                                            <img src="{{ $uImg }}"
                                                 alt="{{ $umkm->nama_usaha }}"
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        </div>
                                        <div class="p-4 flex-1 flex flex-col justify-between">
                                            <div>
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $umkm->kategori ?: 'UMKM Desa' }}</p>
                                                <h4 class="font-bold text-sm sm:text-base text-[#008035] mt-1 leading-snug line-clamp-2 group-hover:underline">{{ $umkm->nama_usaha }}</h4>
                                            </div>
                                            @if(!empty($umkm->lokasi))
                                                <p class="text-xs text-slate-500 mt-2.5 line-clamp-1">{{ $umkm->lokasi }}</p>
                                            @endif
                                        </div>
                                    </x-portal-card>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </section>

    <!-- 2. Informasi & Mading Desa -->
    @include('partials.mading-beranda')

    <!-- 3. Struktural: Struktur Organisasi Pemerintah Desa -->
    @if($portal->struktur_aktif)
        @include('partials.struktur-organisasi')
    @endif

    <!-- 4. Layanan: Layanan Surat & Cara Pengajuan -->
    @if($portal->cara_aktif)
        @php
            $stepHints = [
                1 => ['label' => 'Persiapan Data', 'note' => 'NIK 16 digit terdaftar'],
                2 => ['label' => 'Akses Fleksibel', 'note' => 'Bisa lewat HP & Laptop'],
                3 => ['label' => 'Tanpa Antre', 'note' => 'Kirim langsung dari rumah'],
                4 => ['label' => 'Dokumen Resmi', 'note' => 'Unduh PDF siap cetak'],
            ];
        @endphp
        <div id="cara-pengajuan" class="bg-white py-16 sm:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 pb-6 border-b border-slate-200/80 mb-10">
                    <div>
                        <h3 class="pd-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.04]">
                            {{ $portal->cara_judul ?: 'Cara Pengajuan Surat' }}
                        </h3>
                        <p class="text-sm sm:text-base text-slate-600 mt-3 max-w-2xl leading-relaxed">
                            Buat surat resmi desa dari mana saja—cukup lewat HP atau laptop, tanpa perlu antre di kantor desa.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <span class="text-xs font-mono font-semibold text-slate-500">
                            Akses Online 24 Jam
                        </span>
                        <a href="{{ auth()->check() ? route('pengajuan.create') : route('login') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-bold transition shadow-xs">
                            <span>Mulai Pengajuan</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                </div>

                <div class="relative">
                    {{-- Horizontal Process Connector Line (Desktop) --}}
                    <div class="hidden lg:block absolute top-5 left-6 right-6 h-0.5 bg-[#008035]/15" aria-hidden="true"></div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6 relative">
                        @foreach($portal->getCaraLangkahList() as $c)
                            @php
                                $stepNum = (int) ($c['step'] ?? $loop->iteration);
                                $hint = $stepHints[$stepNum] ?? ['label' => 'Langkah ' . $stepNum, 'note' => 'Proses online'];
                            @endphp
                            <div class="flex flex-col">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="relative z-10 inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#008035] text-[#FEC700] font-mono font-extrabold text-sm ring-4 ring-white shadow-xs tabular-nums">
                                        {{ str_pad((string) $c['step'], 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                        {{ $hint['label'] }}
                                    </span>
                                    <div class="h-px flex-1 bg-slate-200 lg:hidden" aria-hidden="true"></div>
                                </div>

                                <x-portal-card variant="soft" :interactive="true" padding="p-5" class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <h4 class="font-bold text-[#008035] text-base mb-1.5">{{ $c['title'] }}</h4>
                                        <p class="text-slate-600 text-sm leading-relaxed">{{ $c['desc'] }}</p>
                                    </div>
                                    <div class="mt-4 pt-3 border-t border-slate-200/70 text-[11px] font-semibold text-[#008035]/75">
                                        {{ $hint['note'] }}
                                    </div>
                                </x-portal-card>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Clear "Buat Surat Dari Mana Saja" Key Highlights --}}
                <div class="mt-8 rounded-xl bg-[#F6FBF7] border border-slate-200/80 px-5 py-4 grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                    <div class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#008035] text-[#FEC700] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </span>
                        <div>
                            <p class="font-bold text-[#008035]">Ajukan Dari Rumah</p>
                            <p class="text-slate-600 mt-0.5 leading-relaxed">Bisa diakses lewat ponsel atau komputer kapan saja tanpa perlu datang ke kantor desa.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#008035] text-[#FEC700] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                        <div>
                            <p class="font-bold text-[#008035]">Data Lengkap Tidak Perlu Berkas Dasar</p>
                            <p class="text-slate-600 mt-0.5 leading-relaxed">Jika data kependudukan (NIK, KK, &amp; biodata) sudah lengkap di sistem, Anda tidak perlu mengajukan ulang persyaratan dasar tertentu.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#008035] text-[#FEC700] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </span>
                        <div>
                            <p class="font-bold text-[#008035]">Pantau &amp; Unduh Langsung</p>
                            <p class="text-slate-600 mt-0.5 leading-relaxed">Lacak status persetujuan secara real-time dan unduh file PDF surat saat selesai.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($portal->layanan_aktif)
        <div id="layanan-surat" class="bg-[#F6FBF7] border-t py-16 sm:py-20 border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                {{-- Editorial Header Row --}}
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 pb-6 border-b border-slate-200 mb-10">
                    <div>
                        <h3 class="pd-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.04]">
                            {{ $portal->layanan_judul ?: 'Jenis Layanan Surat' }}
                        </h3>
                        @if($portal->layanan_subjudul)
                            <p class="text-slate-600 text-sm sm:text-base mt-3 max-w-2xl leading-relaxed">
                                {{ $portal->layanan_subjudul }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        @if($layananTemplates->isNotEmpty())
                            <span class="text-xs font-mono font-semibold text-slate-500">
                                {{ $layananTemplates->count() }} Layanan Tersedia
                            </span>
                        @endif
                        <a href="{{ auth()->check() ? route('pengajuan.create') : route('login') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-bold transition shadow-xs">
                            <span>Ajukan Surat</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                </div>

                @if($layananTemplates->isEmpty())
                    <div class="bg-[#F6FBF7] border border-dashed border-slate-300 rounded-xl p-10 text-center text-slate-500 text-sm">
                        Belum ada layanan surat yang tersedia saat ini.
                    </div>
                @else
                    <aside
                        role="note"
                        aria-labelledby="catatan-sistem-title"
                        class="mb-7 rounded-xl border border-slate-200 bg-white px-5 py-5 shadow-2xs"
                    >
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div class="flex items-start gap-3.5">
                                <span class="w-9 h-9 rounded-lg bg-[#008035] text-[#FEC700] flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </span>

                                <div class="space-y-1">
                                    <h4
                                        id="catatan-sistem-title"
                                        class="text-sm font-extrabold text-[#008035]"
                                    >
                                        Data Kependudukan Anda Sudah Tersimpan?
                                    </h4>

                                    <p class="text-sm leading-relaxed text-slate-600">
                                        Data identitas seperti KTP, Kartu Keluarga (KK), dan
                                        biodata warga yang telah lengkap serta terverifikasi
                                        dalam sistem desa dapat digunakan kembali saat
                                        mengajukan surat.
                                        <strong class="font-semibold text-[#008035]">
                                            Anda tidak perlu mengunggah ulang dokumen tersebut.
                                        </strong>
                                        Cukup lengkapi persyaratan tambahan sesuai jenis surat
                                        yang dibutuhkan.
                                    </p>
                                </div>
                            </div>

                            <a
                                href="{{ auth()->check() ? route('pengajuan.create') : route('login') }}"
                                class="inline-flex min-h-[40px] shrink-0 items-center justify-center gap-2 rounded-lg bg-[#F6FBF7] px-4 py-2.5 text-xs font-bold text-[#008035] border border-[#008035]/20 transition hover:bg-[#E8F3EC] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#008035] focus-visible:ring-offset-2"
                            >
                                <span>{{ auth()->check() ? 'Cek & Ajukan Surat' : 'Masuk Cek Data' }}</span>
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                    stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>

                        </div>
                    </aside>


                    <div id="layanan-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($layananTemplates as $template)
                            @php
                                $kode = $template->jenisSurat?->kode_surat ?? 'SURAT';
                                $nama = $template->nama_surat ?: ($template->jenisSurat?->nama_surat ?? $template->judul_surat);
                                $rawDesc = $template->keterangan
                                    ? trim(strip_tags($template->keterangan))
                                    : 'Layanan pembuatan ' . $nama . ' dari ' . $portal->nama_desa . '.';
                                $desc = \Illuminate\Support\Str::limit($rawDesc, 120);

                                $syaratItems = collect(preg_split('/\r\n|\r|\n/', strip_tags((string) ($template->persyaratan ?? ''))))
                                    ->map(fn ($line) => trim(preg_replace('/^(?:\d+[\.\)]\s*|[-•*]\s*)/', '', trim($line))))
                                    ->filter()
                                    ->values();
                                $syaratPreview = $syaratItems->take(3);
                                $syaratExtra = max(0, $syaratItems->count() - 3);
                            @endphp
                            <x-portal-card data-layanan-card
                                           :interactive="true"
                                           padding="p-5 sm:p-6"
                                           class="{{ $loop->index >= 3 ? 'hidden ' : '' }}group flex flex-col h-full">
                                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#008035]/80">
                                        {{ $kode }}
                                    </span>
                                    <span class="text-[11px] font-medium text-slate-400">
                                        {{ $syaratItems->count() > 0 ? $syaratItems->count() . ' Persyaratan' : 'Pengajuan Online' }}
                                    </span>
                                </div>

                                <h4 class="font-bold text-[#008035] mt-3.5 mb-1.5 leading-snug text-base">
                                    {{ $nama }}
                                </h4>
                                <p class="text-slate-600 text-sm leading-relaxed">{{ $desc }}</p>

                                {{-- Inline Persyaratan Preview --}}
                                <div class="mt-4 pt-3.5 border-t border-slate-100 flex-grow">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">
                                        Persyaratan Berkas
                                    </p>
                                    @if($syaratPreview->isNotEmpty())
                                        <ul class="space-y-1.5 text-xs text-slate-600">
                                            @foreach($syaratPreview as $syarat)
                                                <li class="flex items-start gap-2">
                                                    <svg class="w-3.5 h-3.5 text-[#008035]/70 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    <span class="line-clamp-1">{{ $syarat }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                        @if($syaratExtra > 0)
                                            <p class="text-[11px] font-semibold text-[#008035]/75 mt-1.5 pl-5">
                                                +{{ $syaratExtra }} persyaratan lainnya
                                            </p>
                                        @endif
                                    @else
                                        <p class="text-xs text-slate-500 italic">
                                            Siapkan KTP &amp; Kartu Keluarga (KK) yang masih berlaku.
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-3 text-xs">
                                    <button type="button"
                                            data-layanan-detail
                                            data-kode="{{ $kode }}"
                                            data-nama="{{ $nama }}"
                                            data-desc="{{ $rawDesc }}"
                                            data-syarat='@json($syaratItems->all())'
                                            class="font-semibold text-slate-600 hover:text-[#008035] underline decoration-slate-300 underline-offset-4 hover:decoration-[#008035] transition cursor-pointer">
                                        Detail Persyaratan
                                    </button>
                                    <a href="{{ auth()->check() ? route('pengajuan.create') : route('login') }}"
                                       class="inline-flex items-center gap-1 font-bold text-[#008035] hover:text-[#006B2C] group-hover:translate-x-0.5 transition">
                                        <span>Buat Surat</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </x-portal-card>
                        @endforeach
                    </div>

                    @if($layananTemplates->count() > 3)
                        <div class="mt-8 flex justify-center">
                            <button
                                type="button"
                                id="layanan-toggle-btn"
                                aria-expanded="false"
                                aria-controls="layanan-grid"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg border border-slate-300 hover:border-[#008035] bg-white text-[#008035] text-xs font-bold hover:bg-[#F6FBF7] transition shadow-2xs cursor-pointer"
                            >
                                <span id="layanan-toggle-label">Lihat Lebih Banyak (+{{ $layananTemplates->count() - 3 }})</span>
                                <svg id="layanan-icon-down" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                                <svg id="layanan-icon-up" class="w-3.5 h-3.5 hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                </svg>
                            </button>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        {{-- Side Drawer Detail Persyaratan Surat --}}
        <div id="layanan-detail-drawer"
             class="hidden fixed inset-0 z-[9999] flex justify-end bg-slate-950/55 backdrop-blur-[2px]"
             role="dialog"
             aria-modal="true"
             aria-labelledby="layanan-dr-nama">
            <div id="layanan-dr-backdrop" class="flex-1 cursor-pointer" aria-hidden="true"></div>
            <aside id="layanan-dr-panel"
                   style="width: 440px; max-width: 92vw; min-width: min(320px, 100vw);"
                   class="relative h-full bg-white shadow-2xl flex flex-col transform transition-transform duration-200 translate-x-full">
                <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0">
                    <div class="min-w-0">
                        <p id="layanan-dr-kode" class="text-[10px] font-mono font-bold uppercase tracking-widest text-[#FEC700]"></p>
                        <h4 id="layanan-dr-nama" class="font-extrabold text-base leading-snug mt-0.5"></h4>
                    </div>
                    <button type="button"
                            id="layanan-dr-close"
                            class="p-1.5 rounded-lg text-white/80 hover:text-white hover:bg-white/10 transition cursor-pointer shrink-0"
                            aria-label="Tutup detail persyaratan">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-5 space-y-5 bg-[#F6FBF7]/50">
                    <div class="rounded-2xl bg-white shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Keterangan Layanan</p>
                        <p id="layanan-dr-desc" class="text-sm text-slate-700 leading-relaxed"></p>
                    </div>

                    <div class="rounded-2xl bg-[#EBF5EC] p-3.5 flex items-start gap-2.5 text-xs text-slate-700">
                        <svg class="w-4 h-4 text-[#008035] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="leading-relaxed">
                            <strong class="text-[#008035]">Otomatis dari Sistem:</strong> Apabila data Anda (KTP, KK, &amp; biodata) sudah lengkap dan terverifikasi pada sistem, Anda tidak perlu melampirkan ulang persyaratan dasar tersebut.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-3">Persyaratan yang Perlu Disiapkan</p>
                        <ol id="layanan-dr-list" class="space-y-2.5 text-sm text-slate-700"></ol>
                    </div>
                </div>

                <div class="p-4 bg-white border-t border-slate-200 shrink-0">
                    <a href="{{ auth()->check() ? route('pengajuan.create') : route('login') }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold transition">
                        <span>Ajukan Surat Ini Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>
            </aside>
        </div>

        <script>
            (function () {
                const drawer = document.getElementById('layanan-detail-drawer');
                if (!drawer || drawer.dataset.bound === '1') return;
                drawer.dataset.bound = '1';

                const panel = document.getElementById('layanan-dr-panel');
                const backdrop = document.getElementById('layanan-dr-backdrop');
                const closeBtn = document.getElementById('layanan-dr-close');
                const kodeEl = document.getElementById('layanan-dr-kode');
                const namaEl = document.getElementById('layanan-dr-nama');
                const descEl = document.getElementById('layanan-dr-desc');
                const listEl = document.getElementById('layanan-dr-list');
                const chatWidget = document.getElementById('portal-chat-widget');

                function syncChat(isOpen) {
                    if (!chatWidget) return;
                    if (!isOpen) {
                        chatWidget.style.transform = '';
                        chatWidget.style.zIndex = '';
                        return;
                    }
                    const panelWidth = panel ? panel.getBoundingClientRect().width : 440;
                    const shiftLeft = Math.min(panelWidth, Math.max(0, window.innerWidth - 190));
                    chatWidget.style.transform = `translateX(-${shiftLeft}px)`;
                    chatWidget.style.zIndex = '10000';
                }

                function openDrawer() {
                    drawer.classList.remove('hidden');
                    document.documentElement.style.overflow = 'hidden';
                    document.body.style.overflow = 'hidden';
                    requestAnimationFrame(() => {
                        panel?.classList.remove('translate-x-full');
                        syncChat(true);
                    });
                }

                function closeDrawer() {
                    panel?.classList.add('translate-x-full');
                    syncChat(false);
                    setTimeout(() => {
                        drawer.classList.add('hidden');
                        document.documentElement.style.overflow = '';
                        document.body.style.overflow = '';
                    }, 180);
                }

                document.querySelectorAll('[data-layanan-detail]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        if (kodeEl) kodeEl.textContent = btn.getAttribute('data-kode') || 'SURAT';
                        if (namaEl) namaEl.textContent = btn.getAttribute('data-nama') || '';
                        if (descEl) descEl.textContent = btn.getAttribute('data-desc') || '';

                        if (listEl) {
                            listEl.innerHTML = '';
                            let items = [];
                            try {
                                items = JSON.parse(btn.getAttribute('data-syarat') || '[]');
                            } catch (e) {
                                items = [];
                            }
                            if (!Array.isArray(items) || items.length === 0) {
                                items = ['KTP yang masih berlaku', 'Kartu Keluarga (KK)', 'Surat pengantar RT/RW setempat'];
                            }
                            items.forEach((text, idx) => {
                                const li = document.createElement('li');
                                li.className = 'flex items-start gap-2.5';
                                li.innerHTML = '<span class="w-5 h-5 rounded-md bg-[#008035]/10 text-[#008035] font-mono font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">' + (idx + 1) + '</span><span></span>';
                                li.querySelector('span:last-child').textContent = text;
                                listEl.appendChild(li);
                            });
                        }
                        openDrawer();
                    });
                });

                closeBtn?.addEventListener('click', closeDrawer);
                backdrop?.addEventListener('click', closeDrawer);
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
                        closeDrawer();
                    }
                });
            })();
        </script>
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
                    nav.classList.toggle('bg-[#008035]', isNavSolid);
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
                        link.classList.toggle('text-[#FEC700]', isActive);
                        link.classList.toggle('bg-white/10', isActive);
                        link.classList.toggle('text-white/90', !isActive);
                        const dot = link.querySelector('[data-active-dot]');
                        if (dot) dot.classList.toggle('hidden', !isActive);
                        if (isActive) activeParents.add(parentKey);
                    } else {
                        link.classList.toggle('text-[#FEC700]', isActive);
                        link.classList.toggle('underline', isActive);
                        link.classList.toggle('decoration-[#FEC700]', isActive);
                        link.classList.toggle('decoration-2', isActive);
                        link.classList.toggle('underline-offset-8', isActive);
                        link.classList.toggle('text-white/90', !isActive);
                    }
                });

                document.querySelectorAll('[data-nav-dropdown-trigger]').forEach((trigger) => {
                    const key = trigger.getAttribute('data-nav-dropdown-trigger');
                    const parentActive = activeParents.has(key);
                    trigger.classList.toggle('text-[#FEC700]', parentActive);
                    trigger.classList.toggle('underline', parentActive);
                    trigger.classList.toggle('decoration-[#FEC700]', parentActive);
                    trigger.classList.toggle('decoration-2', parentActive);
                    trigger.classList.toggle('underline-offset-8', parentActive);
                    trigger.classList.toggle('text-white/90', !parentActive);
                });

                document.querySelectorAll('[data-mobile-dropdown-trigger]').forEach((trigger) => {
                    const key = trigger.getAttribute('data-mobile-dropdown-trigger');
                    const parentActive = activeParents.has(key);
                    trigger.classList.toggle('text-[#FEC700]', parentActive);
                    trigger.classList.toggle('bg-white/10', parentActive);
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
                    dot.classList.toggle('bg-[#FEC700]', active);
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
