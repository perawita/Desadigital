<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($portal->nama_desa ?? 'Desa Digital') . ' — Sistem Terpadu')</title>
    @include('partials.dynamic-favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .pd-display {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            letter-spacing: -0.02em;
        }
        :root {
            --portal-forest: #008035;
            --portal-forest-mid: #006B2C;
            --portal-lime: #FEC700;
            --portal-mint: #F4FBF6;
            --portal-border: rgba(0, 128, 53, 0.10);
        }
        html {
            overflow-x: clip;
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            background-color: #F6FBF7;
            color: #1E293B;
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
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .animate-marquee { animation: none; }
        }
        .portal-bento-card {
            background: #ffffff;
            border: 1px solid var(--portal-border);
            border-radius: 1.25rem;
            box-shadow: 0 2px 12px -4px rgba(0, 128, 53, 0.06);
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
<body class="bg-[#F6FBF7] text-[#1E293B] flex flex-col min-h-screen antialiased">
    <header class="sticky top-0 z-50 w-full bg-[#008035]/95 backdrop-blur-md text-white shadow-sm border-b border-white/10">
        @include('partials.portal-navbar', ['isHome' => false])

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

    @include('partials.portal-footer')

</body>
</html>
