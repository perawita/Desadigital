<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
            animation: marquee 25s linear infinite;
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
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Sticky Navbar + Pengumuman -->
    <header class="sticky-portal-navbar sticky top-0 z-50 w-full shadow-lg bg-green-800">
        <nav class="bg-green-800 text-white">
            <div class="w-full px-6 lg:px-12">
                <div class="flex items-center justify-between h-[72px]">
                    <a href="{{ route('portal') }}" class="flex items-center space-x-3 text-white hover:opacity-95 transition">
                        <div class="bg-yellow-400 rounded-full p-2 flex-shrink-0">
                            <svg class="w-6 h-6 text-green-800" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/></svg>
                        </div>
                        <div>
                            <span class="font-bold text-base sm:text-lg leading-tight block">{{ $portal->nama_desa }}</span>
                        </div>
                    </a>
                    <div class="ml-auto flex items-center gap-6 lg:gap-8">
                        <div class="hidden md:flex items-center gap-6 lg:gap-8" aria-label="Navigasi Halaman">
                            @if($portal->tentang_aktif)
                                <a href="#tentang-desa" data-nav-link class="py-2 text-sm lg:text-base font-semibold text-white/90 hover:text-yellow-300 transition duration-150">Tentang Desa</a>
                            @endif
                            @if($portal->struktur_aktif)
                                <a href="#struktur-organisasi" data-nav-link class="py-2 text-sm lg:text-base font-semibold text-white/90 hover:text-yellow-300 transition duration-150">Struktural</a>
                            @endif
                            @if($portal->layanan_aktif)
                                <a href="#layanan-surat" data-nav-link class="py-2 text-sm lg:text-base font-semibold text-white/90 hover:text-yellow-300 transition duration-150">Layanan</a>
                            @endif
                            @if($portal->cara_aktif)
                                <a href="#cara-pengajuan" data-nav-link class="py-2 text-sm lg:text-base font-semibold text-white/90 hover:text-yellow-300 transition duration-150">Cara Pengajuan</a>
                            @endif
                            <a href="{{ route('portal.desa') }}" class="py-2 text-sm lg:text-base font-semibold text-white/90 hover:text-yellow-300 transition duration-150">Profil Desa</a>
                            <a href="{{ route('portal.umkm.index') }}" class="py-2 text-sm lg:text-base font-semibold text-white/90 hover:text-yellow-300 transition duration-150">UMKM</a>
                            <a href="{{ route('portal.pariwisata.index') }}" class="py-2 text-sm lg:text-base font-semibold text-white/90 hover:text-yellow-300 transition duration-150">Pariwisata</a>
                            <a href="{{ route('portal.kontak_darurat') }}" class="py-2 text-sm lg:text-base font-semibold text-white/90 hover:text-yellow-300 transition duration-150">Kontak Darurat</a>
                            <a href="{{ route('portal.chat') }}" class="py-2 text-sm lg:text-base font-semibold text-white/90 hover:text-yellow-300 transition duration-150">Asisten Chat</a>
                        </div>

                        @if(auth('admin')->check())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 bg-yellow-400 text-green-950 px-6 py-2.5 rounded-xl text-sm lg:text-base font-bold hover:bg-yellow-300 active:scale-[0.98] transition shadow-md">
                                <span>Dashboard</span>
                                <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        @elseif(auth('web')->check())
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-yellow-400 text-green-950 px-6 py-2.5 rounded-xl text-sm lg:text-base font-bold hover:bg-yellow-300 active:scale-[0.98] transition shadow-md">
                                <span>Dashboard</span>
                                <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-yellow-400 text-green-950 px-6 py-2.5 rounded-xl text-sm lg:text-base font-bold hover:bg-yellow-300 active:scale-[0.98] transition shadow-md">
                                <span>Masuk</span>
                                <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            </a>
                        @endif

                        <button
                            type="button"
                            id="mobile-nav-toggle"
                            aria-expanded="false"
                            aria-controls="mobile-nav-menu"
                            aria-label="Buka menu navigasi"
                            class="md:hidden inline-flex items-center justify-center p-2 text-white/90 hover:text-yellow-300 transition cursor-pointer"
                        >
                            <svg id="mobile-nav-icon-open" class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            <svg id="mobile-nav-icon-close" class="w-7 h-7 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div id="mobile-nav-menu" class="hidden md:hidden border-t border-green-700/70 py-3 space-y-1">
                    @if($portal->tentang_aktif)
                        <a href="#tentang-desa" data-nav-link class="block px-2 py-2.5 text-base font-semibold text-white/90 hover:text-yellow-300 transition">Tentang Desa</a>
                    @endif
                    @if($portal->struktur_aktif)
                        <a href="#struktur-organisasi" data-nav-link class="block px-2 py-2.5 text-base font-semibold text-white/90 hover:text-yellow-300 transition">Struktural</a>
                    @endif
                    @if($portal->layanan_aktif)
                        <a href="#layanan-surat" data-nav-link class="block px-2 py-2.5 text-base font-semibold text-white/90 hover:text-yellow-300 transition">Layanan</a>
                    @endif
                    @if($portal->cara_aktif)
                        <a href="#cara-pengajuan" data-nav-link class="block px-2 py-2.5 text-base font-semibold text-white/90 hover:text-yellow-300 transition">Cara Pengajuan</a>
                    @endif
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
            <div class="bg-yellow-50 border-t border-yellow-300/60 border-b border-yellow-200 py-2 overflow-hidden flex items-center relative">
                <div class="flex items-center space-x-2 bg-yellow-400 text-green-900 font-bold px-4 py-1.5 rounded-r-lg shadow-sm z-10 flex-shrink-0 text-xs sm:text-sm uppercase tracking-wider">
                    <svg class="w-4 h-4 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                    <span>{{ $portal->pengumuman_label ?: 'Pengumuman' }}</span>
                </div>

                <div class="relative w-full overflow-hidden flex items-center">
                    <div class="animate-marquee whitespace-nowrap flex space-x-12 text-green-900 font-medium text-xs sm:text-sm">
                        @for($copy = 0; $copy < 2; $copy++)
                            <div class="flex items-center space-x-8 flex-shrink-0 {{ $copy === 1 ? 'pr-12' : '' }}">
                                @if($portal->pengumuman_judul)
                                    <span><strong>{{ $portal->pengumuman_judul }}</strong></span>
                                @endif
                                @if($portal->pengumuman_hari)
                                    <span>Hari Kerja: <strong>{{ $portal->pengumuman_hari }}</strong></span>
                                    <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full"></span>
                                @endif
                                @if($portal->pengumuman_waktu)
                                    <span>Waktu: <strong>{{ $portal->pengumuman_waktu }}</strong></span>
                                    <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full"></span>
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
    <div class="bg-gradient-to-br from-green-800 via-green-700 to-green-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-yellow-400 rounded-full mb-6 shadow-lg">
                <svg class="w-10 h-10 text-green-800" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
            </div>
            <h1 class="text-4xl font-bold mb-6 leading-tight">{{ $portal->hero_judul }}</h1>
            @if($portal->hero_deskripsi)
                <p class="text-green-100 text-lg max-w-2xl mx-auto mb-10">
                    {{ $portal->hero_deskripsi }}
                </p>
            @endif
            @if(!auth('web')->check() && !auth('admin')->check())
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('login') }}" class="bg-yellow-400 text-green-900 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-yellow-300 transition shadow-lg">
                        Masuk ke Layanan
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Tentang Desa -->
    @if($portal->tentang_aktif)
        <section id="tentang-desa" class="bg-white py-14 border-b border-green-100">
            <div class="w-full px-4 sm:px-6 lg:px-10">
                <div class="flex flex-col lg:flex-row items-center gap-6 lg:gap-10">
                    <div class="flex items-center justify-center flex-shrink-0 lg:w-80 xl:w-96 overflow-hidden">
                        @if(!empty($portal->tentang_gambar))
                            <img
                                src="{{ $portal->tentang_gambar_url }}"
                                alt="{{ $portal->tentang_judul ?: 'Tentang Desa' }}"
                                class="w-full h-64 sm:h-72 lg:h-80 object-cover rounded-2xl shadow-md"
                            >
                        @else
                            <img
                                src="{{ $portal->tentang_gambar_url }}"
                                alt="Ikon {{ $portal->nama_desa }}"
                                class="w-60 h-72 sm:w-72 sm:h-80 lg:w-80 lg:h-[400px] xl:w-96 xl:h-[440px] object-contain scale-x-110 scale-y-125"
                            >
                        @endif
                    </div>

                    <div class="flex-1 flex flex-col justify-center">
                        <div class="text-center lg:text-left mb-6">
                            @if($portal->tentang_label)
                                <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-3">
                                    {{ $portal->tentang_label }}
                                </span>
                            @endif
                            <h3 class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $portal->tentang_judul ?: 'Tentang Desa' }}</h3>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-6 sm:p-8 border border-gray-100 border-t-4 border-t-green-700 shadow-sm">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-600 text-sm sm:text-base leading-relaxed">
                                <div class="space-y-4">
                                    @foreach($portal->getTentangParagraphs('left') as $paragraph)
                                        <p>{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                                <div class="space-y-4">
                                    @foreach($portal->getTentangParagraphs('right') as $paragraph)
                                        <p>{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Struktur Organisasi Pemerintah Desa -->
    @if($portal->struktur_aktif)
        @include('partials.struktur-organisasi')
    @endif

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
        <div id="cara-pengajuan" class="bg-green-50 py-16 flex-grow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h3 class="text-2xl font-bold text-center text-gray-800 mb-10">{{ $portal->cara_judul ?: 'Cara Pengajuan Surat' }}</h3>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 text-center">
                    @foreach($portal->getCaraLangkahList() as $c)
                        <div>
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-green-700 text-white font-bold text-lg rounded-full mb-4">{{ $c['step'] }}</div>
                            <h4 class="font-semibold text-gray-800 mb-2">{{ $c['title'] }}</h4>
                            <p class="text-gray-500 text-sm">{{ $c['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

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

            const sectionIds = ['#tentang-desa', '#struktur-organisasi', '#layanan-surat', '#cara-pengajuan'];
            const sections = sectionIds
                .map((id) => document.querySelector(id))
                .filter(Boolean);

            function setActiveLink(activeHash) {
                navLinks.forEach((link) => {
                    const isActive = link.getAttribute('href') === activeHash;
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
                let current = '';

                sections.forEach((sec) => {
                    if (scrollPos >= sec.offsetTop) {
                        current = '#' + sec.id;
                    }
                });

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
