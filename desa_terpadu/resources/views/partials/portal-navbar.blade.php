@php
    $isHome = $isHome ?? false;
    $inEditor = $inEditor ?? false;
    $navDesktopShowClass = $inEditor ? 'hidden 2xl:flex' : 'hidden xl:flex';
    $navMobileShowClass = $inEditor ? '2xl:hidden' : 'xl:hidden';
    $toggleId = $isHome ? 'mobile-nav-toggle' : 'portal-mobile-nav-toggle';
    $menuId = $isHome ? 'mobile-nav-menu' : 'portal-mobile-nav-menu';
    $openIconId = $isHome ? 'mobile-nav-icon-open' : 'portal-mobile-icon-open';
    $closeIconId = $isHome ? 'mobile-nav-icon-close' : 'portal-mobile-icon-close';

    $activeClass = 'text-[#FEC700] bg-white/10';
    $inactiveClass = 'text-white/90 hover:text-[#FEC700] hover:bg-white/10';
    $mobileActiveClass = 'text-[#FEC700] bg-white/10';
    $mobileInactiveClass = 'text-white/90 hover:text-[#FEC700] hover:bg-white/10';

    $navItems = [
        [
            'label' => 'Beranda',
            'href' => route('portal'),
            'active' => request()->routeIs('portal'),
            'home_anchor' => $isHome,
            'home_underline' => true,
        ],
        [
            'label' => 'Profil Desa',
            'href' => route('portal.desa'),
            'active' => request()->routeIs('portal.desa'),
        ],
    ];

    if (!isset($portal) || $portal->layanan_aktif) {
        $navItems[] = [
            'label' => 'Layanan',
            'href' => $isHome ? '#layanan-surat' : route('portal') . '#layanan-surat',
            'active' => false,
            'home_anchor' => $isHome,
        ];
    }

    $navItems[] = [
        'label' => 'Transparansi',
        'href' => route('portal.transparansi'),
        'active' => request()->routeIs('portal.transparansi'),
    ];

    $navItems[] = [
        'key' => 'potensi',
        'label' => 'Potensi Desa',
        'active' => request()->routeIs('portal.umkm.*', 'portal.pariwisata.*'),
        'children' => [
            ['label' => 'UMKM', 'href' => route('portal.umkm.index'), 'active' => request()->routeIs('portal.umkm.*')],
            ['label' => 'Pariwisata', 'href' => route('portal.pariwisata.index'), 'active' => request()->routeIs('portal.pariwisata.*')],
        ],
    ];

    $navItems[] = [
        'key' => 'informasi',
        'label' => 'Informasi',
        'active' => request()->routeIs('portal.mading.*', 'portal.galeri.*'),
        'children' => [
            ['label' => 'Mading Desa', 'href' => route('portal.mading.index'), 'active' => request()->routeIs('portal.mading.*')],
            ['label' => 'Galeri', 'href' => route('portal.galeri.index'), 'active' => request()->routeIs('portal.galeri.*')],
        ],
    ];

    $navItems[] = [
        'label' => 'Kontak Darurat',
        'href' => route('portal.kontak_darurat'),
        'active' => request()->routeIs('portal.kontak_darurat'),
    ];

    $ctaUrl = auth('admin')->check()
        ? route('admin.dashboard')
        : (auth('web')->check() ? route('dashboard') : route('login'));
    $ctaLabel = (auth('admin')->check() || auth('web')->check()) ? 'Dashboard' : 'Masuk';
@endphp

<style>
    @keyframes portalDropdownIn {
        from { opacity: 0; transform: translateY(-6px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .portal-nav-dropdown-panel { display: none; }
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

<nav class="{{ $isHome ? 'bg-transparent border-b border-transparent shadow-none' : 'bg-[#008035] border-b border-white/10' }} text-white transition-all duration-300"
     data-portal-nav
     data-is-home="{{ $isHome ? '1' : '0' }}">
    <div class="w-full px-4 sm:px-6 lg:px-10">
        <div class="flex items-center justify-between h-[68px] gap-4">
            {{-- Brand (Global VillageLogo) --}}
            <a href="{{ route('portal') }}" class="flex items-center gap-3 text-white hover:opacity-95 transition flex-shrink-0">
                <x-village-logo :portal="$portal ?? null" surface="dark" size="w-9 h-9" rounded="rounded-xl" :wy-bind="true" />
                <span data-wy-bind="nama_desa" class="font-extrabold text-base sm:text-lg leading-tight tracking-tight whitespace-nowrap">{{ $portal->nama_desa ?? 'Desa Digital' }}</span>
            </a>

            <div class="ml-auto flex items-center gap-3 xl:gap-5">
                {{-- Desktop Navigation (Single Source of Truth) --}}
                <div class="{{ $navDesktopShowClass }} items-center gap-1 2xl:gap-1.5 text-sm font-semibold whitespace-nowrap" aria-label="Navigasi Halaman">
                    @foreach($navItems as $item)
                        @if(!empty($item['children']))
                            <div class="relative portal-nav-dropdown" data-dropdown="{{ $item['key'] }}">
                                <button type="button"
                                        data-dropdown-toggle="{{ $item['key'] }}"
                                        data-nav-dropdown-trigger="{{ $item['key'] }}"
                                        aria-expanded="false"
                                        aria-haspopup="true"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-2 rounded-lg transition duration-150 cursor-pointer {{ $item['active'] ? $activeClass : $inactiveClass }}">
                                    <span>{{ $item['label'] }}</span>
                                    <svg class="w-4 h-4 portal-nav-chevron transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                <div class="portal-nav-dropdown-panel absolute left-0 top-full pt-2 w-48 z-50" data-dropdown-menu>
                                    <div class="bg-[#005A24] border border-[#FEC700]/25 rounded-xl shadow-2xl py-1.5">
                                        @foreach($item['children'] as $child)
                                            <a href="{{ $child['href'] }}"
                                               class="flex items-center justify-between px-3.5 py-2 mx-1.5 rounded-lg text-sm font-medium transition duration-150 {{ $child['active'] ? 'text-[#FEC700] bg-white/10' : 'text-white/90 hover:text-[#FEC700] hover:bg-white/10' }}">
                                                <span>{{ $child['label'] }}</span>
                                                <span data-active-dot class="w-1.5 h-1.5 rounded-full bg-[#FEC700] {{ $child['active'] ? '' : 'hidden' }}" aria-hidden="true"></span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ $item['href'] }}"
                               @if(!empty($item['home_anchor'])) data-nav-link @endif
                               class="px-2.5 py-2 rounded-lg transition duration-150 {{ ($isHome && !empty($item['home_underline']) && $item['active']) ? 'text-[#FEC700] underline decoration-[#FEC700] decoration-2 underline-offset-8' : ($item['active'] ? $activeClass : $inactiveClass) }}">
                                {{ $item['label'] }}
                            </a>
                        @endif
                    @endforeach
                </div>

                {{-- Action Button & Mobile Toggle --}}
                <div class="flex items-center gap-2.5">
                    <a href="{{ $ctaUrl }}"
                       class="inline-flex items-center gap-2 bg-[#FEC700] text-[#052E16] px-4 sm:px-5 py-2 rounded-xl text-sm font-extrabold hover:bg-[#FFD426] active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-white transition shadow-xs whitespace-nowrap">
                        <span>{{ $ctaLabel }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>

                    <button type="button"
                            id="{{ $toggleId }}"
                            aria-expanded="false"
                            aria-controls="{{ $menuId }}"
                            aria-label="Buka menu navigasi"
                            class="{{ $navMobileShowClass }} inline-flex items-center justify-center p-2 rounded-lg text-white/90 hover:text-[#FEC700] hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700] transition cursor-pointer">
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

        {{-- Mobile Navigation Menu (Same Single Source of Truth) --}}
        <div id="{{ $menuId }}" class="hidden {{ $navMobileShowClass }} border-t border-white/10 py-3 flex flex-col gap-1 text-sm font-semibold">
            @foreach($navItems as $item)
                @if(!empty($item['children']))
                    <div class="rounded-lg">
                        <button type="button"
                                data-mobile-dropdown-toggle="{{ $item['key'] }}"
                                data-mobile-dropdown-trigger="{{ $item['key'] }}"
                                aria-expanded="{{ $item['active'] ? 'true' : 'false' }}"
                                class="w-full flex items-center justify-between px-3 py-2 rounded-lg transition cursor-pointer {{ $item['active'] ? $mobileActiveClass : $mobileInactiveClass }}">
                            <span>{{ $item['label'] }}</span>
                            <svg class="w-4 h-4 transition-transform duration-200 {{ $item['active'] ? 'rotate-180' : '' }}" data-mobile-chevron fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div data-mobile-dropdown-panel="{{ $item['key'] }}" class="{{ $item['active'] ? '' : 'hidden' }} mt-1 ml-3 pl-3 border-l-2 border-[#FEC700]/45 space-y-1">
                            @foreach($item['children'] as $child)
                                <a href="{{ $child['href'] }}"
                                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition {{ $child['active'] ? 'text-[#FEC700] bg-white/10' : 'text-white/85 hover:text-[#FEC700] hover:bg-white/10' }}">
                                    <span>{{ $child['label'] }}</span>
                                    <span data-active-dot class="w-1.5 h-1.5 rounded-full bg-[#FEC700] {{ $child['active'] ? '' : 'hidden' }}" aria-hidden="true"></span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $item['href'] }}"
                       @if(!empty($item['home_anchor'])) data-nav-link @endif
                       class="block px-3 py-2 rounded-lg transition {{ $item['active'] ? $mobileActiveClass : $mobileInactiveClass }}">
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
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

            dd.addEventListener('mouseenter', () => closeAllDesktopDropdowns(dd));
            dd.addEventListener('mouseleave', () => dd.classList.remove('suppress-hover'));
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isAlreadyOpen = dd.classList.contains('is-open');
                closeAllDesktopDropdowns(dd);
                dd.classList.toggle('is-open', !isAlreadyOpen);
                dd.classList.toggle('suppress-hover', isAlreadyOpen);
                btn.setAttribute('aria-expanded', String(!isAlreadyOpen));
            });

            dd.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    closeAllDesktopDropdowns();
                    dd.classList.add('suppress-hover');
                });
            });
        });

        document.addEventListener('click', (e) => {
            if (!nav.contains(e.target)) closeAllDesktopDropdowns();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeAllDesktopDropdowns();
        });

        mobileDropdownToggles.forEach((btn) => {
            const key = btn.getAttribute('data-mobile-dropdown-toggle');
            const panel = nav.querySelector(`[data-mobile-dropdown-panel="${key}"]`);
            const chevron = btn.querySelector('[data-mobile-chevron]');
            if (!panel) return;

            btn.addEventListener('click', () => {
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
                mobileBtn.addEventListener('click', () => {
                    const willOpen = mobileMenu.classList.contains('hidden');
                    mobileMenu.classList.toggle('hidden', !willOpen);
                    mobileBtn.setAttribute('aria-expanded', String(willOpen));
                    if (openIcon) openIcon.classList.toggle('hidden', willOpen);
                    if (closeIcon) closeIcon.classList.toggle('hidden', !willOpen);
                });

                mobileMenu.querySelectorAll('a').forEach((link) => {
                    link.addEventListener('click', () => {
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
