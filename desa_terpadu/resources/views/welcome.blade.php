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
    <!-- Sticky Navbar + Pengumuman -->
    <header class="sticky-portal-navbar sticky top-0 z-50 w-full shadow-md bg-green-800">
        @include('partials.portal-navbar', ['isHome' => true])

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
    <div id="hero-section" class="relative overflow-hidden bg-green-900 text-white py-16 sm:py-20 lg:py-24">
        {{-- Automatic Horizontal Background Slider --}}
        <div id="hero-slider-viewport" class="absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
            <div id="hero-slider-track" class="flex h-full w-full will-change-transform" style="transition: transform 800ms cubic-bezier(0.22, 1, 0.36, 1);">
                @foreach($heroSlides as $idx => $slide)
                    <div class="hero-slide {{ $idx === 0 ? 'is-active' : '' }} w-full h-full flex-shrink-0 relative overflow-hidden" data-hero-slide="{{ $idx }}">
                        <div class="hero-slide-bg w-full h-full bg-cover bg-center bg-no-repeat"
                             style="background-image: url('{{ $slide['src'] }}');"
                             role="img"
                             aria-label="{{ $slide['alt'] }}"></div>
                    </div>
                @endforeach
                {{-- Clone slide pertama untuk loop kanan-ke-kiri yang mulus --}}
                <div class="hero-slide w-full h-full flex-shrink-0 relative overflow-hidden" data-hero-slide-clone="0">
                    <div class="hero-slide-bg w-full h-full bg-cover bg-center bg-no-repeat"
                         style="background-image: url('{{ $heroSlides[0]['src'] }}');"></div>
                </div>
            </div>
        </div>

        {{-- Overlay Gradient Hijau Tua Transparan --}}
        <div class="absolute inset-0 pointer-events-none z-[1]"
             style="background: linear-gradient(135deg, rgba(5, 46, 22, 0.86) 0%, rgba(20, 83, 45, 0.72) 52%, rgba(22, 101, 52, 0.56) 100%);"
             aria-hidden="true"></div>

        {{-- Konten Hero Statis --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-left relative z-10">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-5 leading-tight tracking-tight max-w-3xl">{{ $portal->hero_judul }}</h1>
            @if($portal->hero_deskripsi)
                <p class="text-green-100/95 text-base sm:text-lg leading-relaxed max-w-2xl mb-8 sm:mb-10">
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
        <div id="hero-slider-dots" class="absolute bottom-4 sm:bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2" role="group" aria-label="Pilih foto latar hero">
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

    <!-- 1. Profil Desa -->
    <section id="profil-desa" class="bg-gray-50 py-14 sm:py-16 border-b border-green-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-green-200/70 pb-5">
                <div>
                    <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">Informasi Desa</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Profil {{ $portal->nama_desa }}</h2>
                    <p class="text-slate-600 text-sm mt-1">Mengenal lebih dekat tentang desa, wilayah geografis, visi misi, potensi, perekonomian, dan sejarah desa.</p>
                </div>
                <a href="{{ route('portal.desa') }}" class="text-sm font-semibold text-green-700 hover:text-green-900 whitespace-nowrap">Lihat Halaman Profil Desa &rarr;</a>
            </div>

            @if($portal->tentang_aktif)
                <div id="tentang-desa" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                    <div class="flex flex-col lg:flex-row items-center gap-6 lg:gap-8">
                        <div class="flex-shrink-0 w-full lg:w-72 flex justify-center">
                            @if(!empty($portal->tentang_gambar))
                                <img src="{{ $portal->tentang_gambar_url }}" alt="{{ $portal->tentang_judul ?: 'Tentang Desa' }}" class="w-full h-56 lg:h-64 object-cover rounded-xl shadow-sm">
                            @else
                                <img src="{{ $portal->tentang_gambar_url }}" alt="Ikon {{ $portal->nama_desa }}" class="w-48 h-56 object-contain">
                            @endif
                        </div>
                        <div class="flex-1">
                            @if($portal->tentang_label)
                                <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">
                                    {{ $portal->tentang_label }}
                                </span>
                            @endif
                            <h2 class="text-2xl font-bold text-green-900 mb-4">{{ $portal->tentang_judul ?: 'Tentang Desa' }}</h2>
                            <div class="grid md:grid-cols-2 gap-6 text-gray-700 leading-relaxed">
                                <div class="space-y-3">
                                    @foreach($portal->getTentangParagraphs('left') as $p)
                                        <p>{{ $p }}</p>
                                    @endforeach
                                </div>
                                <div class="space-y-3">
                                    @foreach($portal->getTentangParagraphs('right') as $p)
                                        <p>{{ $p }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($portal->geografis_aktif)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                        <div>
                            <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">Wilayah Desa</span>
                            <h3 class="text-2xl font-bold text-gray-800">{{ $portal->geografis_judul ?: 'Geografis Desa' }}</h3>
                        </div>
                        <a href="{{ route('portal.desa') }}#geografis" class="text-sm font-semibold text-green-700 hover:text-green-900">Lihat Geografis Lengkap &rarr;</a>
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
                <div class="pt-4 border-t border-slate-200/80">
                    <div class="mb-6">
                        <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">Arah Pembangunan</span>
                        <h3 class="text-2xl font-bold text-gray-800">Visi &amp; Misi Desa</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                        <div class="border-l-4 border-green-700 pl-5 py-1">
                            <h4 class="font-bold text-green-900 text-lg mb-2">Visi</h4>
                            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $portal->visi ?: '-' }}</p>
                        </div>
                        <div class="border-l-4 border-yellow-400 pl-5 py-1">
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

            <div id="sejarah-desa" class="pt-6 border-t border-slate-200/80">
                <div class="mb-6">
                    <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">Jejak Langkah</span>
                    <h3 class="text-2xl font-bold text-slate-900">Sejarah {{ $portal->nama_desa }}</h3>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <div class="lg:col-span-7 space-y-4 text-slate-700 leading-relaxed text-base">
                        <p>{{ $portal->nama_desa }} tumbuh dari permukiman agraris masyarakat yang menjunjung tinggi nilai gotong royong, musyawarah mufakat, serta pelestarian alam dan budaya lokal.</p>
                        <p>Dari generasi ke generasi, warga mengembangkan potensi pertanian, perkebunan, kerajinan rakyat, serta wisata alam desa hingga bertransformasi menuju tata kelola pemerintahan dan pelayanan publik berbasis digital.</p>
                    </div>
                    <div class="lg:col-span-5 border-l-2 border-green-200 pl-6 space-y-5">
                        <div class="relative">
                            <span class="absolute -left-[31px] top-1 w-3 h-3 rounded-full bg-green-700 ring-4 ring-gray-50"></span>
                            <h4 class="font-bold text-green-900 text-sm">Masa Perintisan</h4>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Pembentukan dusun-dusun awal dan penguatan lembaga musyawarah desa.</p>
                        </div>
                        <div class="relative">
                            <span class="absolute -left-[31px] top-1 w-3 h-3 rounded-full bg-green-700 ring-4 ring-gray-50"></span>
                            <h4 class="font-bold text-green-900 text-sm">Pengembangan Wilayah</h4>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Pembangunan akses jalan, irigasi pertanian, dan sarana pelayanan warga.</p>
                        </div>
                        <div class="relative">
                            <span class="absolute -left-[31px] top-1 w-3 h-3 rounded-full bg-yellow-400 ring-4 ring-gray-50"></span>
                            <h4 class="font-bold text-green-900 text-sm">Era Desa Digital</h4>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Layanan surat online, katalog UMKM, pariwisata, dan informasi desa terpadu.</p>
                        </div>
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

    @if($portal->cara_aktif)
        <div id="cara-pengajuan" class="bg-green-50/70 py-14 sm:py-16 border-t border-green-100">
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
    @include('partials.portal-footer')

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
