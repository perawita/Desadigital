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
    </style>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">
    <header class="sticky top-0 z-50 w-full shadow-lg bg-green-800 text-white">
        <nav class="w-full px-6 lg:px-12">
            <div class="flex items-center justify-between h-[72px] gap-4">
                <a href="{{ route('portal') }}" class="flex items-center space-x-3 text-white hover:opacity-95 transition">
                    <div class="bg-yellow-400 rounded-full p-2 flex-shrink-0">
                        <svg class="w-6 h-6 text-green-800" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/></svg>
                    </div>
                    <span class="font-bold text-base sm:text-lg leading-tight">{{ $portal->nama_desa ?? 'Desa Digital' }}</span>
                </a>

                <div class="hidden md:flex items-center gap-6 text-sm font-semibold">
                    <a href="{{ route('portal') }}" class="hover:text-yellow-300 transition {{ request()->routeIs('portal') ? 'text-yellow-300' : 'text-white/90' }}">Beranda</a>
                    <a href="{{ route('portal.desa') }}" class="hover:text-yellow-300 transition {{ request()->routeIs('portal.desa', 'portal.mading.*') ? 'text-yellow-300' : 'text-white/90' }}">Profil Desa</a>
                    <a href="{{ route('portal.umkm.index') }}" class="hover:text-yellow-300 transition {{ request()->routeIs('portal.umkm.*') ? 'text-yellow-300' : 'text-white/90' }}">UMKM</a>
                    <a href="{{ route('portal.pariwisata.index') }}" class="hover:text-yellow-300 transition {{ request()->routeIs('portal.pariwisata.*') ? 'text-yellow-300' : 'text-white/90' }}">Pariwisata</a>
                    <a href="{{ route('portal.kontak_darurat') }}" class="hover:text-yellow-300 transition {{ request()->routeIs('portal.kontak_darurat') ? 'text-yellow-300' : 'text-white/90' }}">Kontak Darurat</a>
                    <a href="{{ route('portal.chat') }}" class="hover:text-yellow-300 transition {{ request()->routeIs('portal.chat') ? 'text-yellow-300' : 'text-white/90' }}">Asisten Chat</a>
                </div>

                <div class="flex items-center gap-3">
                    @if(auth('admin')->check())
                        <a href="{{ route('admin.dashboard') }}" class="bg-yellow-400 text-green-950 px-5 py-2 rounded-xl text-sm font-bold hover:bg-yellow-300 transition">Dashboard</a>
                    @elseif(auth('web')->check())
                        <a href="{{ route('dashboard') }}" class="bg-yellow-400 text-green-950 px-5 py-2 rounded-xl text-sm font-bold hover:bg-yellow-300 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="bg-yellow-400 text-green-950 px-5 py-2 rounded-xl text-sm font-bold hover:bg-yellow-300 transition">Masuk</a>
                    @endif
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    @if(!request()->routeIs('portal.chat'))
        <a href="{{ route('portal.chat') }}"
           class="fixed bottom-6 right-6 z-40 inline-flex items-center gap-2 bg-green-700 hover:bg-green-800 text-white px-4 py-3 rounded-full shadow-xl font-semibold text-sm transition">
            <svg class="w-5 h-5 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            <span>Asisten Chat</span>
        </a>
    @endif

    <footer class="bg-green-900 text-green-100 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
            <div>
                <p class="font-bold text-white">{{ $portal->footer_nama ?? ($portal->nama_desa ?? 'Desa Digital') }}</p>
                <p class="text-green-200/80">{{ $portal->footer_alamat ?? '' }}</p>
            </div>
            <p class="text-green-200/75 text-xs">{{ $portal->footer_copyright ?? 'Sistem Terpadu Portal Desa v1.1.0' }}</p>
        </div>
    </footer>
</body>
</html>
