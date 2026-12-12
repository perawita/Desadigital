@php
    $isHome = $isHome ?? false;
    $potensiActive = request()->routeIs('portal.umkm.*', 'portal.pariwisata.*');
    $informasiActive = request()->routeIs('portal.mading.*', 'portal.galeri.*');
    $toggleId = $isHome ? 'mobile-nav-toggle' : 'portal-mobile-nav-toggle';
    $menuId = $isHome ? 'mobile-nav-menu' : 'portal-mobile-nav-menu';
    $openIconId = $isHome ? 'mobile-nav-icon-open' : 'portal-mobile-icon-open';
    $closeIconId = $isHome ? 'mobile-nav-icon-close' : 'portal-mobile-icon-close';
    $subpageActiveClass = 'text-yellow-300 bg-white/10';
    $inactiveClass = 'text-white/90';
@endphp

<style>
    @keyframes portalDropdownIn {
        from {
            opacity: 0;
            transform: translateY(-6px) scale(0.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    .portal-nav-dropdown-panel {
        display: none;
    }
    .portal-nav-dropdown.is-open .portal-nav-dropdown-panel,
    .portal-nav-dropdown:not(.suppress-hover):hover .portal-nav-dropdown-panel {
        display: block;
        animation: portalDropdownIn 0.16s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .portal-nav-dropdown.is-open .portal-nav-chevron,
    .portal-nav-dropdown:not(.suppress-hover):hover .portal-nav-chevron {
        transform: rotate(180deg);
    }
    [data-portal-nav]:has(.portal-nav-dropdown:hover) .portal-nav-dropdown:not(:hover) .portal-nav-dropdown-panel {
        display: none !important;
    }
    [data-portal-nav]:has(.portal-nav-dropdown:hover) .portal-nav-dropdown:not(:hover) .portal-nav-chevron {
        transform: rotate(0deg) !important;
    }
</style>

<nav class="bg-[#07352D] text-white border-b border-white/10" data-portal-nav data-is-home="{{ $isHome ? '1' : '0' }}">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-[68px] gap-4">
            <a href="{{ route('portal') }}" class="flex items-center gap-3 text-white hover:opacity-95 transition flex-shrink-0">
                <div class="bg-[#A5CE58] rounded-xl p-2 flex-shrink-0 shadow-sm">
                    <svg class="w-5 h-5 text-[#07352D]" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1h-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/></svg>
                </div>
                <div class="leading-tight">
                    <span class="block font-extrabold text-base sm:text-[17px] tracking-tight whitespace-nowrap">{{ $portal->nama_desa ?? 'Desa Digital' }}</span>
                    <span class="hidden sm:block text-[10px] font-semibold uppercase tracking-widest text-[#A5CE58]/90">Portal Resmi Desa</span>
                </div>
            </a>

            <div class="ml-auto flex items-center gap-3 xl:gap-5">
                <div class="hidden xl:flex items-center gap-1 2xl:gap-2 text-sm font-semibold whitespace-nowrap" aria-label="Navigasi Halaman">
                    {{-- 1. Beranda --}}
                    <a href="{{ route('portal') }}"
                       @if($isHome) data-nav-link @endif
                       class="px-2.5 py-2 rounded-lg hover:text-yellow-300 hover:bg-white/10 transition duration-150 {{ $isHome ? (request()->routeIs('portal') ? 'text-yellow-300 underline decoration-yellow-400 decoration-2 underline-offset-8' : $inactiveClass) : (request()->routeIs('portal') ? $subpageActiveClass : $inactiveClass) }}">
                        Beranda
                    </a>

                    {{-- 2. Profil Desa --}}
                    <a href="{{ route('portal.desa') }}"
                       data-nav-profil
                       class="px-2.5 py-2 rounded-lg hover:text-yellow-300 hover:bg-white/10 transition duration-150 {{ request()->routeIs('portal.desa') ? $subpageActiveClass : $inactiveClass }}">
                        Profil Desa
                    </a>

                    {{-- 3. Struktural --}}
                    @if(!isset($portal) || $portal->struktur_aktif)
                        <a href="{{ $isHome ? '#struktur-organisasi' : route('portal') . '#struktur-organisasi' }}"
                           @if($isHome) data-nav-link @endif
                           class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">
                            Struktural
                        </a>
                    @endif

                    {{-- 4. Layanan --}}
                    @if(!isset($portal) || $portal->layanan_aktif)
                        <a href="{{ $isHome ? '#layanan-surat' : route('portal') . '#layanan-surat' }}"
                           @if($isHome) data-nav-link @endif
                           class="px-2.5 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-white/10 transition duration-150">
                            Layanan
                        </a>
                    @endif

                    {{-- 5. Potensi Desa (Dropdown: UMKM, Pariwisata) --}}
                    <div class="relative portal-nav-dropdown" data-dropdown="potensi">
                        <button type="button"
                                data-dropdown-toggle="potensi"
                                data-nav-dropdown-trigger="potensi"
                                aria-expanded="false"
                                aria-haspopup="true"
                                class="inline-flex items-center gap-1.5 px-2.5 py-2 rounded-lg hover:text-yellow-300 hover:bg-white/10 transition duration-150 cursor-pointer {{ $potensiActive ? $subpageActiveClass : $inactiveClass }}">
                            <span>Potensi Desa</span>
                            <svg class="w-4 h-4 portal-nav-chevron transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="portal-nav-dropdown-panel absolute left-0 top-full pt-2 w-48 z-50" data-dropdown-menu>
                            <div class="bg-[#052923] border border-white/15 rounded-xl shadow-2xl py-1.5 ring-1 ring-black/15">
                                <a href="{{ route('portal.umkm.index') }}"
                                   class="flex items-center justify-between px-3.5 py-2 mx-1.5 rounded-lg text-sm transition duration-150 {{ request()->routeIs('portal.umkm.*') ? 'text-yellow-300 bg-white/10 font-semibold' : 'text-white/90 font-medium hover:text-yellow-300 hover:bg-white/10' }}">
                                    <span>UMKM</span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 {{ request()->routeIs('portal.umkm.*') ? '' : 'hidden' }}" aria-hidden="true"></span>
                                </a>
                                <a href="{{ route('portal.pariwisata.index') }}"
                                   class="flex items-center justify-between px-3.5 py-2 mx-1.5 rounded-lg text-sm transition duration-150 {{ request()->routeIs('portal.pariwisata.*') ? 'text-yellow-300 bg-white/10 font-semibold' : 'text-white/90 font-medium hover:text-yellow-300 hover:bg-white/10' }}">
                                    <span>Pariwisata</span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 {{ request()->routeIs('portal.pariwisata.*') ? '' : 'hidden' }}" aria-hidden="true"></span>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 6. Informasi (Dropdown: Mading Desa, Galeri) --}}
                    <div class="relative portal-nav-dropdown" data-dropdown="informasi">
                        <button type="button"
                                data-dropdown-toggle="informasi"
                                data-nav-dropdown-trigger="informasi"
                                aria-expanded="false"
                                aria-haspopup="true"
                                class="inline-flex items-center gap-1.5 px-2.5 py-2 rounded-lg hover:text-yellow-300 hover:bg-white/10 transition duration-150 cursor-pointer {{ $informasiActive ? $subpageActiveClass : $inactiveClass }}">
                            <span>Informasi</span>
                            <svg class="w-4 h-4 portal-nav-chevron transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="portal-nav-dropdown-panel absolute left-0 top-full pt-2 w-48 z-50" data-dropdown-menu>
                            <div class="bg-[#052923] border border-white/15 rounded-xl shadow-2xl py-1.5 ring-1 ring-black/15">
                                <a href="{{ route('portal.mading.index') }}"
                                   class="flex items-center justify-between px-3.5 py-2 mx-1.5 rounded-lg text-sm transition duration-150 {{ request()->routeIs('portal.mading.*') ? 'text-yellow-300 bg-white/10 font-semibold' : 'text-white/90 font-medium hover:text-yellow-300 hover:bg-white/10' }}">
                                    <span>Mading Desa</span>
                                    <span data-active-dot class="w-1.5 h-1.5 rounded-full bg-yellow-400 {{ request()->routeIs('portal.mading.*') ? '' : 'hidden' }}" aria-hidden="true"></span>
                                </a>
                                <a href="{{ route('portal.galeri.index') }}"
                                   class="flex items-center justify-between px-3.5 py-2 mx-1.5 rounded-lg text-sm transition duration-150 {{ request()->routeIs('portal.galeri.*') ? 'text-yellow-300 bg-white/10 font-semibold' : 'text-white/90 font-medium hover:text-yellow-300 hover:bg-white/10' }}">
                                    <span>Galeri</span>
                                    <span data-active-dot class="w-1.5 h-1.5 rounded-full bg-yellow-400 {{ request()->routeIs('portal.galeri.*') ? '' : 'hidden' }}" aria-hidden="true"></span>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 7. Kontak Darurat --}}
                    <a href="{{ route('portal.kontak_darurat') }}"
                       class="px-2.5 py-2 rounded-lg hover:text-yellow-300 hover:bg-white/10 transition duration-150 {{ request()->routeIs('portal.kontak_darurat') ? $subpageActiveClass : $inactiveClass }}">
                        Kontak Darurat
                    </a>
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
                        id="{{ $toggleId }}"
                        aria-expanded="false"
                        aria-controls="{{ $menuId }}"
                        aria-label="Buka menu navigasi"
                        class="xl:hidden inline-flex items-center justify-center p-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-green-700/60 focus:outline-none focus:ring-2 focus:ring-yellow-300/70 transition cursor-pointer"
                    >
                        <svg id="{{ $openIconId }}" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg id="{{ $closeIconId }}" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Navigation Menu --}}
        <div id="{{ $menuId }}" class="hidden xl:hidden border-t border-green-700/70 py-3 flex flex-col gap-1 text-sm font-semibold">
            {{-- 1. Beranda --}}
            <a href="{{ route('portal') }}"
               @if($isHome) data-nav-link @endif
               class="block px-3 py-2 rounded-lg hover:text-yellow-300 hover:bg-green-700/50 transition {{ request()->routeIs('portal') ? 'text-yellow-300 bg-green-700/40' : 'text-white/90' }}">
                Beranda
            </a>

            {{-- 2. Profil Desa --}}
            <a href="{{ route('portal.desa') }}"
               data-nav-profil
               class="block px-3 py-2 rounded-lg hover:text-yellow-300 hover:bg-green-700/50 transition {{ request()->routeIs('portal.desa') ? 'text-yellow-300 bg-green-700/40' : 'text-white/90' }}">
                Profil Desa
            </a>

            {{-- 3. Struktural --}}
            @if(!isset($portal) || $portal->struktur_aktif)
                <a href="{{ $isHome ? '#struktur-organisasi' : route('portal') . '#struktur-organisasi' }}"
                   @if($isHome) data-nav-link @endif
                   class="block px-3 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">
                    Struktural
                </a>
            @endif

            {{-- 4. Layanan --}}
            @if(!isset($portal) || $portal->layanan_aktif)
                <a href="{{ $isHome ? '#layanan-surat' : route('portal') . '#layanan-surat' }}"
                   @if($isHome) data-nav-link @endif
                   class="block px-3 py-2 rounded-lg text-white/90 hover:text-yellow-300 hover:bg-green-700/50 transition">
                    Layanan
                </a>
            @endif

            {{-- 5. Potensi Desa (Accordion) --}}
            <div class="rounded-lg">
                <button type="button"
                        data-mobile-dropdown-toggle="potensi"
                        data-mobile-dropdown-trigger="potensi"
                        aria-expanded="{{ $potensiActive ? 'true' : 'false' }}"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:text-yellow-300 hover:bg-green-700/50 transition cursor-pointer {{ $potensiActive ? 'text-yellow-300 bg-green-700/40' : 'text-white/90' }}">
                    <span>Potensi Desa</span>
                    <svg class="w-4 h-4 transition-transform duration-200 {{ $potensiActive ? 'rotate-180' : '' }}" data-mobile-chevron fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div data-mobile-dropdown-panel="potensi" class="{{ $potensiActive ? '' : 'hidden' }} mt-1 ml-3 pl-3 border-l-2 border-yellow-400/50 space-y-1">
                    <a href="{{ route('portal.umkm.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition {{ request()->routeIs('portal.umkm.*') ? 'text-yellow-300 bg-green-700/50 font-semibold' : 'text-white/85 font-medium hover:text-yellow-300 hover:bg-green-700/40' }}">
                        <span>UMKM</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 {{ request()->routeIs('portal.umkm.*') ? '' : 'hidden' }}" aria-hidden="true"></span>
                    </a>
                    <a href="{{ route('portal.pariwisata.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition {{ request()->routeIs('portal.pariwisata.*') ? 'text-yellow-300 bg-green-700/50 font-semibold' : 'text-white/85 font-medium hover:text-yellow-300 hover:bg-green-700/40' }}">
                        <span>Pariwisata</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 {{ request()->routeIs('portal.pariwisata.*') ? '' : 'hidden' }}" aria-hidden="true"></span>
                    </a>
                </div>
            </div>

            {{-- 6. Informasi (Accordion) --}}
            <div class="rounded-lg">
                <button type="button"
                        data-mobile-dropdown-toggle="informasi"
                        data-mobile-dropdown-trigger="informasi"
                        aria-expanded="{{ $informasiActive ? 'true' : 'false' }}"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:text-yellow-300 hover:bg-green-700/50 transition cursor-pointer {{ $informasiActive ? 'text-yellow-300 bg-green-700/40' : 'text-white/90' }}">
                    <span>Informasi</span>
                    <svg class="w-4 h-4 transition-transform duration-200 {{ $informasiActive ? 'rotate-180' : '' }}" data-mobile-chevron fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div data-mobile-dropdown-panel="informasi" class="{{ $informasiActive ? '' : 'hidden' }} mt-1 ml-3 pl-3 border-l-2 border-yellow-400/50 space-y-1">
                    <a href="{{ route('portal.mading.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition {{ request()->routeIs('portal.mading.*') ? 'text-yellow-300 bg-green-700/50 font-semibold' : 'text-white/85 font-medium hover:text-yellow-300 hover:bg-green-700/40' }}">
                        <span>Mading Desa</span>
                        <span data-active-dot class="w-1.5 h-1.5 rounded-full bg-yellow-400 {{ request()->routeIs('portal.mading.*') ? '' : 'hidden' }}" aria-hidden="true"></span>
                    </a>
                    <a href="{{ route('portal.galeri.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition {{ request()->routeIs('portal.galeri.*') ? 'text-yellow-300 bg-green-700/50 font-semibold' : 'text-white/85 font-medium hover:text-yellow-300 hover:bg-green-700/40' }}">
                        <span>Galeri</span>
                        <span data-active-dot class="w-1.5 h-1.5 rounded-full bg-yellow-400 {{ request()->routeIs('portal.galeri.*') ? '' : 'hidden' }}" aria-hidden="true"></span>
                    </a>
                </div>
            </div>

            {{-- 7. Kontak Darurat --}}
            <a href="{{ route('portal.kontak_darurat') }}"
               class="block px-3 py-2 rounded-lg hover:text-yellow-300 hover:bg-green-700/50 transition {{ request()->routeIs('portal.kontak_darurat') ? 'text-yellow-300 bg-green-700/40' : 'text-white/90' }}">
                Kontak Darurat
            </a>
        </div>
    </div>
</nav>

<script>
    (function () {
        const nav = document.querySelector('[data-portal-nav]');
        if (!nav || nav.dataset.navInitialized === '1') return;
        nav.dataset.navInitialized = '1';

        const isHome = nav.dataset.isHome === '1';
        const desktopDropdowns = Array.from(nav.querySelectorAll('.portal-nav-dropdown'));
        const mobileDropdownToggles = Array.from(nav.querySelectorAll('[data-mobile-dropdown-toggle]'));

        function closeAllDesktopDropdowns(except = null) {
            desktopDropdowns.forEach((dd) => {
                if (dd === except) return;
                dd.classList.remove('is-open', 'suppress-hover');
                const btn = dd.querySelector('[data-dropdown-toggle]');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
        }

        desktopDropdowns.forEach((dd) => {
            const btn = dd.querySelector('[data-dropdown-toggle]');
            if (!btn) return;

            dd.addEventListener('mouseenter', function () {
                closeAllDesktopDropdowns(dd);
            });

            dd.addEventListener('mouseleave', function () {
                dd.classList.remove('suppress-hover');
            });

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isAlreadyOpen = dd.classList.contains('is-open');
                closeAllDesktopDropdowns(dd);
                if (isAlreadyOpen) {
                    dd.classList.remove('is-open');
                    dd.classList.add('suppress-hover');
                    btn.setAttribute('aria-expanded', 'false');
                } else {
                    dd.classList.remove('suppress-hover');
                    dd.classList.add('is-open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });

            dd.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', function () {
                    closeAllDesktopDropdowns();
                    dd.classList.add('suppress-hover');
                });
            });
        });

        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target)) {
                closeAllDesktopDropdowns();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeAllDesktopDropdowns();
            }
        });

        mobileDropdownToggles.forEach((btn) => {
            const key = btn.getAttribute('data-mobile-dropdown-toggle');
            const panel = nav.querySelector(`[data-mobile-dropdown-panel="${key}"]`);
            const chevron = btn.querySelector('[data-mobile-chevron]');
            if (!panel) return;

            btn.addEventListener('click', function () {
                const willOpen = panel.classList.contains('hidden');
                panel.classList.toggle('hidden', !willOpen);
                btn.setAttribute('aria-expanded', String(willOpen));
                if (chevron) chevron.classList.toggle('rotate-180', willOpen);
            });
        });

        if (!isHome) {
            const mobileBtn = document.getElementById('{{ $toggleId }}');
            const mobileMenu = document.getElementById('{{ $menuId }}');
            const openIcon = document.getElementById('{{ $openIconId }}');
            const closeIcon = document.getElementById('{{ $closeIconId }}');

            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', function () {
                    const willOpen = mobileMenu.classList.contains('hidden');
                    mobileMenu.classList.toggle('hidden', !willOpen);
                    mobileBtn.setAttribute('aria-expanded', String(willOpen));
                    if (openIcon) openIcon.classList.toggle('hidden', willOpen);
                    if (closeIcon) closeIcon.classList.toggle('hidden', !willOpen);
                });

                mobileMenu.querySelectorAll('a').forEach((link) => {
                    link.addEventListener('click', function () {
                        mobileMenu.classList.add('hidden');
                        mobileBtn.setAttribute('aria-expanded', 'false');
                        if (openIcon) openIcon.classList.remove('hidden');
                        if (closeIcon) closeIcon.classList.add('hidden');
                    });
                });
            }
        }
    })();
</script>
