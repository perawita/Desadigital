@php
    $heroDestinations = ($heroDestinations ?? collect())->values();
    $firstDest        = $heroDestinations->first();
    $wisataHdr        = $wisataHdr ?? $portal->getPageHeader('pariwisata');
    $rawNamaDesa      = trim((string) ($portal->nama_desa ?? ''));
    $displayNamaDesa  = ($rawNamaDesa === '' || strcasecmp($rawNamaDesa, 'Desa Digital') === 0) ? 'Desa Karombo' : $rawNamaDesa;
    $inEditor         = $inEditor ?? false;
@endphp

@once
<style>
    .pd-display { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
    .pd-no-scrollbar { scrollbar-width: none; -ms-overflow-style: none; }
    .pd-no-scrollbar::-webkit-scrollbar { display: none; }
    @keyframes wisataBgZoom {
        0%   { transform: scale(1.06); }
        100% { transform: scale(1.0); }
    }
    .wisata-bg-animate {
        animation: wisataBgZoom 1.1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    @media (prefers-reduced-motion: reduce) {
        .wisata-bg-animate { animation: none !important; }
    }
</style>
@endonce

<section data-wisata-hero
         class="relative w-full min-h-[calc(100vh-72px)] flex items-center overflow-hidden bg-[#052E16] text-white">

    {{-- Full-Viewport Background Media Layer (Video or Cover Photo + Graceful Fallback) --}}
    <div class="absolute inset-0 z-0 overflow-hidden bg-[#005A24]">
        <img id="wisata-hero-bg-img"
             src="{{ $firstDest['cover'] ?? asset('images/tentang-desa.jpg') }}"
             alt="{{ $firstDest['nama'] ?? ('Pariwisata ' . $displayNamaDesa) }}"
             onerror="this.src='{{ asset('images/tentang-desa.jpg') }}'"
             class="w-full h-full object-cover wisata-bg-animate transition-opacity duration-500">

        <video id="wisata-hero-bg-video"
               autoplay
               muted
               loop
               playsinline
               poster="{{ $firstDest['cover'] ?? asset('images/tentang-desa.jpg') }}"
               class="{{ !empty($firstDest['video_url']) ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover transition-opacity duration-500">
            @if(!empty($firstDest['video_url']))
                <source src="{{ $firstDest['video_url'] }}" type="video/mp4">
            @endif
        </video>

        <div class="absolute inset-0 bg-gradient-to-r from-[#052E16]/92 via-[#052E16]/62 to-[#052E16]/35" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#052E16]/90 via-transparent to-[#052E16]/45" aria-hidden="true"></div>
    </div>

    {{-- Foreground Full-Width Showcase Container --}}
    <div class="relative z-10 w-full px-4 sm:px-8 lg:px-12 xl:px-16 py-12 sm:py-16">
        @if($heroDestinations->isEmpty())
            <div class="max-w-2xl py-12 space-y-5">
                <h1 class="pd-display text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.04]">
                    {{ $wisataHdr['title'] ?: 'Eksplorasi Wisata ' . $displayNamaDesa }}
                </h1>
                <p class="text-base text-white/85 leading-relaxed">
                    {{ $wisataHdr['description'] ?: 'Belum ada destinasi wisata yang dipublikasikan.' }}
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-end">

                {{-- LEFT COLUMN: Only Destination Name + Explore Button --}}
                <div class="lg:col-span-5 space-y-6">
                    <h1 id="wisata-hero-title"
                        class="pd-display text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.05] transition-opacity duration-300">
                        {{ $firstDest['nama'] }}
                    </h1>

                    <div>
                        <a id="wisata-hero-cta"
                           href="{{ $firstDest['url'] }}"
                           @if($inEditor) target="_blank" @else data-cinematic-trigger @endif
                           data-dest-title="{{ $firstDest['nama'] }}"
                           data-dest-cover="{{ $firstDest['cover'] }}"
                           class="inline-flex items-center gap-2.5 h-12 px-7 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-sm font-extrabold shadow-[0_12px_28px_-6px_rgba(254,199,0,0.45)] active:scale-[0.98] transition">
                            <span>Jelajahi Wisata</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- RIGHT COLUMN: Full-Span Horizontal Destination Showcase Cards --}}
                <div class="lg:col-span-7 space-y-4 min-w-0">
                    @if($heroDestinations->count() > 1)
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" id="wisata-hero-prev" aria-label="Destinasi sebelumnya"
                                    class="w-10 h-10 rounded-full bg-white/15 hover:bg-[#FEC700] text-white hover:text-[#052E16] border border-white/25 inline-flex items-center justify-center transition cursor-pointer backdrop-blur-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>
                            <button type="button" id="wisata-hero-next" aria-label="Destinasi berikutnya"
                                    class="w-10 h-10 rounded-full bg-white/15 hover:bg-[#FEC700] text-white hover:text-[#052E16] border border-white/25 inline-flex items-center justify-center transition cursor-pointer backdrop-blur-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    @endif

                    @php $fitCardsInView = $heroDestinations->count() <= 3; @endphp
                    <div id="wisata-hero-cards"
                         class="pd-no-scrollbar {{ $fitCardsInView ? 'grid grid-cols-1 sm:grid-cols-3 gap-4 py-2 px-1' : 'flex items-stretch gap-4 overflow-x-auto py-2 px-1 lg:-mr-12 xl:-mr-16 lg:pr-12 xl:pr-16 snap-x snap-mandatory scroll-smooth' }}">
                        @foreach($heroDestinations as $idx => $dest)
                            <a href="{{ $dest['url'] }}"
                               data-hero-card="{{ $idx }}"
                               @if($inEditor) target="_blank" @else data-cinematic-trigger @endif
                               data-dest-title="{{ $dest['nama'] }}"
                               data-dest-cover="{{ $dest['cover'] }}"
                               class="group relative rounded-2xl overflow-hidden bg-[#006B2C] shadow-2xl transition-all duration-300 {{ $fitCardsInView ? 'w-full aspect-[3/4]' : 'snap-start shrink-0 w-[210px] sm:w-[235px] aspect-[3/4]' }} {{ $idx === 0 ? 'ring-2 ring-[#FEC700] -translate-y-1' : 'ring-1 ring-white/20 opacity-90 hover:opacity-100 hover:-translate-y-1' }}">
                                @if($dest['cover'])
                                    <img src="{{ $dest['cover'] }}"
                                         alt="{{ $dest['nama'] }}"
                                         loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                                         onerror="this.src='{{ asset('images/tentang-desa.jpg') }}'"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-[#052E16]/95 via-[#052E16]/25 to-black/20"></div>

                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $idx === 0 ? 'bg-[#FEC700] text-[#052E16]' : 'bg-white/90 text-[#008035]' }}">
                                        {{ $dest['kategori'] }}
                                    </span>
                                </div>

                                <div class="absolute bottom-3.5 left-3.5 right-3.5 space-y-1">
                                    <h2 class="pd-display text-base font-extrabold text-white leading-snug line-clamp-2 group-hover:text-[#FEC700] transition-colors">
                                        {{ $dest['nama'] }}
                                    </h2>
                                    <p class="flex items-center gap-1 text-[11px] text-white/80 truncate">
                                        <svg class="w-3 h-3 text-[#FEC700] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        </svg>
                                        <span class="truncate">{{ $dest['lokasi'] }}</span>
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    @if($heroDestinations->count() > 1)
                        <div class="flex items-center gap-2 pt-1" role="tablist" aria-label="Indikator slide pariwisata">
                            @foreach($heroDestinations as $idx => $dest)
                                <button type="button"
                                        data-hero-dot="{{ $idx }}"
                                        aria-label="Tampilkan {{ $dest['nama'] }}"
                                        class="h-2 rounded-full transition-all cursor-pointer {{ $idx === 0 ? 'w-7 bg-[#FEC700]' : 'w-2 bg-white/35 hover:bg-white/65' }}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>

@if(!$inEditor)
<div id="cinematic-portal-curtain"
     aria-hidden="true"
     class="hidden fixed inset-0 z-[90] pointer-events-none opacity-0 bg-[#052E16] flex items-center justify-center overflow-hidden transition-opacity duration-300">
    <img id="cinematic-curtain-img" src="" alt="" class="absolute inset-0 w-full h-full object-cover scale-100 transition-transform duration-500 ease-out opacity-55">
    <div class="absolute inset-0 bg-gradient-to-t from-[#052E16] via-[#052E16]/55 to-[#052E16]/60"></div>
    <div class="relative text-center px-6 space-y-2">
        <p class="text-[11px] font-mono font-bold uppercase tracking-[0.22em] text-[#FEC700]">Membuka Destinasi</p>
        <p id="cinematic-curtain-title" class="pd-display text-3xl sm:text-5xl font-extrabold text-white"></p>
    </div>
</div>
@endif

@if($heroDestinations->isNotEmpty())
<script>
    (function () {
        const items = @json($heroDestinations->values());
        const fallbackImg = @json(asset('images/tentang-desa.jpg'));
        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const elBgImg = document.getElementById('wisata-hero-bg-img');
        const elBgVideo = document.getElementById('wisata-hero-bg-video');
        const elTitle = document.getElementById('wisata-hero-title');
        const elCta = document.getElementById('wisata-hero-cta');

        const cards = Array.from(document.querySelectorAll('[data-hero-card]'));
        const dots = Array.from(document.querySelectorAll('[data-hero-dot]'));
        const prevBtn = document.getElementById('wisata-hero-prev');
        const nextBtn = document.getElementById('wisata-hero-next');

        let active = 0;

        function setSlide(index) {
            if (!items.length) return;
            active = ((index % items.length) + items.length) % items.length;
            const d = items[active];

            if (elTitle) elTitle.textContent = d.nama || '';
            if (elCta) {
                elCta.href = d.url || '#';
                elCta.dataset.destTitle = d.nama || '';
                elCta.dataset.destCover = d.cover || fallbackImg;
            }

            if (elBgImg) {
                elBgImg.style.opacity = '0.35';
                elBgImg.src = d.cover || fallbackImg;
                elBgImg.alt = d.nama || '';
                requestAnimationFrame(() => { elBgImg.style.opacity = '1'; });
            }

            if (elBgVideo) {
                if (d.video_url) {
                    elBgVideo.src = d.video_url;
                    elBgVideo.poster = d.cover || fallbackImg;
                    elBgVideo.classList.remove('hidden');
                    elBgVideo.play().catch(() => {});
                } else {
                    elBgVideo.pause();
                    elBgVideo.classList.add('hidden');
                }
            }

            cards.forEach((card, idx) => {
                const on = idx === active;
                card.classList.toggle('ring-2', on);
                card.classList.toggle('ring-[#FEC700]', on);
                card.classList.toggle('-translate-y-1', on);
                card.classList.toggle('ring-1', !on);
                card.classList.toggle('ring-white/20', !on);
                card.classList.toggle('opacity-90', !on);
                if (on && card.scrollIntoView) {
                    card.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', inline: 'nearest', block: 'nearest' });
                }
            });

            dots.forEach((dot, idx) => {
                const on = idx === active;
                dot.classList.toggle('w-7', on);
                dot.classList.toggle('bg-[#FEC700]', on);
                dot.classList.toggle('w-2', !on);
                dot.classList.toggle('bg-white/35', !on);
            });
        }

        if (prevBtn) prevBtn.addEventListener('click', () => setSlide(active - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => setSlide(active + 1));
        dots.forEach((dot, idx) => dot.addEventListener('click', () => setSlide(idx)));

        const curtain = document.getElementById('cinematic-portal-curtain');
        const curtainImg = document.getElementById('cinematic-curtain-img');
        const curtainTitle = document.getElementById('cinematic-curtain-title');
        let navTimer = null;

        function resetCurtain() {
            if (navTimer) {
                clearTimeout(navTimer);
                navTimer = null;
            }
            if (!curtain) return;
            curtain.classList.add('hidden', 'pointer-events-none', 'opacity-0');
            curtain.classList.remove('opacity-100');
            if (curtainImg) {
                curtainImg.classList.remove('scale-110');
            }
        }

        resetCurtain();
        window.addEventListener('pageshow', resetCurtain);
        window.addEventListener('pagehide', resetCurtain);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) resetCurtain();
        });

        document.querySelectorAll('[data-cinematic-trigger]').forEach((link) => {
            link.addEventListener('click', (e) => {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1 || reducedMotion || !curtain) return;
                const href = link.getAttribute('href');
                if (!href || href === '#') return;

                e.preventDefault();
                resetCurtain();
                if (curtainTitle) curtainTitle.textContent = link.dataset.destTitle || '';
                if (curtainImg) {
                    curtainImg.src = link.dataset.destCover || fallbackImg;
                }
                curtain.classList.remove('hidden', 'pointer-events-none');
                requestAnimationFrame(() => {
                    curtain.classList.remove('opacity-0');
                    curtain.classList.add('opacity-100');
                    if (curtainImg) curtainImg.classList.add('scale-110');
                });
                navTimer = setTimeout(() => {
                    window.location.href = href;
                    setTimeout(resetCurtain, 1200);
                }, 280);
            });
        });
    })();
</script>
@endif
