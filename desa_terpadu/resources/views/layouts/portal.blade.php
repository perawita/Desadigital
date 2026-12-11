<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($portal->nama_desa ?? 'Desa Digital') . ' — Sistem Terpadu')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Poppins', sans-serif; }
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
    <header class="sticky top-0 z-50 w-full shadow-md bg-green-800 text-white">
        <nav class="w-full px-4 sm:px-6 lg:px-10 border-b border-green-700/60">
            <div class="flex items-center justify-between h-[68px] gap-4">
                <a href="{{ route('portal') }}" class="flex items-center gap-3 text-white hover:opacity-95 transition flex-shrink-0">
                    <div class="bg-yellow-400 rounded-full p-2 flex-shrink-0 shadow-sm">
                        <svg class="w-5 h-5 text-green-900" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/></svg>
                    </div>
                    <span class="font-bold text-base sm:text-lg leading-tight whitespace-nowrap">{{ $portal->nama_desa ?? 'Desa Digital' }}</span>
                </a>

                <div class="ml-auto flex items-center gap-3 xl:gap-5">
                    <div class="hidden xl:flex items-center gap-1 2xl:gap-2 text-sm font-semibold whitespace-nowrap" aria-label="Navigasi Halaman">
                        <a href="{{ route('portal') }}" class="px-2.5 py-2 rounded-lg hover:text-yellow-300 hover:bg-white/10 transition duration-150 {{ request()->routeIs('portal') ? 'text-yellow-300 bg-white/10' : 'text-white/90' }}">Beranda</a>
                        @if(!isset($portal) || $portal->struktur_aktif)
                            <a href="{{ route('portal') }}#struktur-organisasi" class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Struktural</a>
                        @endif
                        @if(!isset($portal) || $portal->layanan_aktif)
                            <a href="{{ route('portal') }}#layanan-surat" class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Layanan</a>
                        @endif
                        @if(!isset($portal) || $portal->cara_aktif)
                            <a href="{{ route('portal') }}#cara-pengajuan" class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Cara Pengajuan</a>
                        @endif
                        <span class="h-4 w-px bg-green-600/70 mx-1" aria-hidden="true"></span>
                        <a href="{{ route('portal.desa') }}" class="px-2.5 py-2 rounded-lg hover:text-yellow-300 hover:bg-white/10 transition duration-150 {{ request()->routeIs('portal.desa', 'portal.mading.*') ? 'text-yellow-300 bg-white/10' : 'text-white/90' }}">Profil Desa</a>
                        <a href="{{ route('portal.umkm.index') }}" class="px-2.5 py-2 rounded-lg hover:text-yellow-300 hover:bg-white/10 transition duration-150 {{ request()->routeIs('portal.umkm.*') ? 'text-yellow-300 bg-white/10' : 'text-white/90' }}">UMKM</a>
                        <a href="{{ route('portal.pariwisata.index') }}" class="px-2.5 py-2 rounded-lg hover:text-yellow-300 hover:bg-white/10 transition duration-150 {{ request()->routeIs('portal.pariwisata.*') ? 'text-yellow-300 bg-white/10' : 'text-white/90' }}">Pariwisata</a>
                        <a href="{{ route('portal') }}#galeri-desa" class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">Galeri</a>
                        <a href="{{ route('portal.kontak_darurat') }}" class="px-2.5 py-2 rounded-lg hover:text-yellow-300 hover:bg-white/10 transition duration-150 {{ request()->routeIs('portal.kontak_darurat') ? 'text-yellow-300 bg-white/10' : 'text-white/90' }}">Kontak Darurat</a>
                    </div>

                    <div class="flex items-center gap-3">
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
                        id="portal-mobile-nav-toggle"
                        aria-expanded="false"
                        aria-controls="portal-mobile-nav-menu"
                        aria-label="Buka menu navigasi"
                        class="xl:hidden inline-flex items-center justify-center p-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-green-700/60 focus:outline-none focus:ring-2 focus:ring-yellow-300/70 transition cursor-pointer"
                    >
                        <svg id="portal-mobile-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg id="portal-mobile-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    </div>
                </div>
            </div>
            <div id="portal-mobile-nav-menu" class="hidden xl:hidden border-t border-green-700/70 py-3 grid grid-cols-1 sm:grid-cols-2 gap-1 text-sm font-semibold">
                <a href="{{ route('portal') }}" class="block px-3 py-2 rounded-lg hover:text-yellow-300 hover:bg-green-700/50 transition {{ request()->routeIs('portal') ? 'text-yellow-300 bg-green-700/40' : 'text-white/90' }}">Beranda</a>
                @if(!isset($portal) || $portal->struktur_aktif)
                    <a href="{{ route('portal') }}#struktur-organisasi" class="block px-3 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Struktural</a>
                @endif
                @if(!isset($portal) || $portal->layanan_aktif)
                    <a href="{{ route('portal') }}#layanan-surat" class="block px-3 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Layanan</a>
                @endif
                @if(!isset($portal) || $portal->cara_aktif)
                    <a href="{{ route('portal') }}#cara-pengajuan" class="block px-3 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Cara Pengajuan</a>
                @endif
                <a href="{{ route('portal.desa') }}" class="block px-3 py-2 rounded-lg hover:text-yellow-300 hover:bg-green-700/50 transition {{ request()->routeIs('portal.desa', 'portal.mading.*') ? 'text-yellow-300 bg-green-700/40' : 'text-white/90' }}">Profil Desa</a>
                <a href="{{ route('portal.umkm.index') }}" class="block px-3 py-2 rounded-lg hover:text-yellow-300 hover:bg-green-700/50 transition {{ request()->routeIs('portal.umkm.*') ? 'text-yellow-300 bg-green-700/40' : 'text-white/90' }}">UMKM</a>
                <a href="{{ route('portal.pariwisata.index') }}" class="block px-3 py-2 rounded-lg hover:text-yellow-300 hover:bg-green-700/50 transition {{ request()->routeIs('portal.pariwisata.*') ? 'text-yellow-300 bg-green-700/40' : 'text-white/90' }}">Pariwisata</a>
                <a href="{{ route('portal') }}#galeri-desa" class="block px-3 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">Galeri</a>
                <a href="{{ route('portal.kontak_darurat') }}" class="block px-3 py-2 rounded-lg hover:text-yellow-300 hover:bg-green-700/50 transition {{ request()->routeIs('portal.kontak_darurat') ? 'text-yellow-300 bg-green-700/40' : 'text-white/90' }}">Kontak Darurat</a>
            </div>
        </nav>

        @php
            $hasAnnouncementContent = isset($portal) && (
                $portal->pengumuman_judul
                || $portal->pengumuman_hari
                || $portal->pengumuman_waktu
                || $portal->pengumuman_catatan
            );
        @endphp
        @if(isset($portal) && $portal->pengumuman_aktif && $hasAnnouncementContent)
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

    <main class="flex-1">
        @yield('content')
    </main>

    @if(!request()->routeIs('portal.chat'))
        @include('partials.chat-popup')
    @endif

    @if(!isset($portal) || $portal->footer_aktif)
        <footer class="bg-green-900 text-green-100 py-8 mt-12">
            <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
                <div>
                    <p class="font-bold text-white">{{ $portal->footer_nama ?? ($portal->nama_desa ?? 'Desa Digital') }}</p>
                    <p class="text-green-200/80">{{ $portal->footer_alamat ?? '' }}</p>
                </div>
                <p class="text-green-200/75 text-xs">{{ $portal->footer_copyright ?? 'Sistem Terpadu Portal Desa v1.1.0' }}</p>
            </div>
        </footer>
    @endif

    <script>
        (function () {
            const btn = document.getElementById('portal-mobile-nav-toggle');
            const menu = document.getElementById('portal-mobile-nav-menu');
            const openIcon = document.getElementById('portal-mobile-icon-open');
            const closeIcon = document.getElementById('portal-mobile-icon-close');
            if (!btn || !menu) return;
            btn.addEventListener('click', function () {
                const isHidden = menu.classList.contains('hidden');
                menu.classList.toggle('hidden', !isHidden);
                btn.setAttribute('aria-expanded', String(isHidden));
                if (openIcon) openIcon.classList.toggle('hidden', isHidden);
                if (closeIcon) closeIcon.classList.toggle('hidden', !isHidden);
            });
        })();
    </script>
</body>
</html>
