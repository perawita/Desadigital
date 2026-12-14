@php
    $photos = $photos ?? [];
    $sectionTitle = $sectionTitle ?? 'Galeri Foto';
    $sectionSubtitle = $sectionSubtitle ?? 'Dokumentasi visual yang dapat diperbesar.';
    $totalPhotos = count($photos);
@endphp

@if($totalPhotos > 0)
    <section id="detail-galeri" class="bg-white rounded-lg ring-1 ring-inset ring-[#008035]/12 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6 pb-4 border-b border-[#008035]/10">
            <div>
                <h2 class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035]">{{ $sectionTitle }}</h2>
                <p class="text-slate-600 text-xs sm:text-sm mt-1">{{ $sectionSubtitle }}</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold self-start sm:self-auto">
                <svg class="w-4 h-4 text-green-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $totalPhotos }} Foto</span>
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 auto-rows-[200px] sm:auto-rows-[215px] gap-4">
            @foreach($photos as $idx => $photo)
                @php
                    $isHero = $idx === 0 && $totalPhotos >= 3;
                    if ($totalPhotos === 1) {
                        $tileClass = 'sm:col-span-2 lg:col-span-12 lg:row-span-2';
                    } elseif ($totalPhotos === 2) {
                        $tileClass = 'lg:col-span-6 lg:row-span-1';
                    } elseif ($idx === 0) {
                        $tileClass = 'sm:col-span-2 lg:col-span-7 lg:row-span-2';
                    } elseif ($idx <= 2) {
                        $tileClass = 'lg:col-span-5 lg:row-span-1';
                    } else {
                        $tileClass = 'lg:col-span-4 lg:row-span-1';
                    }
                @endphp
                <button type="button"
                        data-detail-galeri-item
                        data-src="{{ $photo['src'] }}"
                        data-title="{{ $photo['title'] }}"
                        data-tag="{{ $photo['tag'] ?? '' }}"
                        class="group relative w-full h-full {{ $tileClass }} rounded-2xl overflow-hidden bg-[#005A24] text-left shadow-sm hover:shadow-xl ring-1 ring-black/5 transition-all duration-300 cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#FEC700]">
                    <img src="{{ $photo['src'] }}"
                         alt="{{ $photo['title'] }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#005A24]/90 via-[#008035]/25 to-black/15"></div>

                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                        @if(!empty($photo['tag']))
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $isHero ? 'bg-[#FEC700] text-[#052E16]' : 'bg-white/90 text-[#008035]' }}">
                                {{ $photo['tag'] }}
                            </span>
                        @else
                            <span></span>
                        @endif
                        <span class="w-8 h-8 rounded-full bg-black/40 backdrop-blur-sm text-white flex items-center justify-center group-hover:bg-[#FEC700] group-hover:text-[#052E16] transition-colors" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6"/>
                            </svg>
                        </span>
                    </div>

                    <div class="absolute inset-x-0 bottom-0 p-4">
                        <h3 class="font-bold text-white {{ $isHero ? 'text-base sm:text-xl' : 'text-sm' }} line-clamp-2 drop-shadow-sm">
                            {{ $photo['title'] }}
                        </h3>
                    </div>
                </button>
            @endforeach
        </div>
    </section>

    <div id="detail-galeri-lightbox"
         class="hidden fixed inset-0 z-[9999] !m-0 flex justify-end bg-[#022610]/55 backdrop-blur-[3px]"
         role="dialog"
         aria-modal="true"
         aria-labelledby="detail-lb-title">
        <div id="detail-drawer-backdrop" class="flex-1 cursor-pointer" aria-hidden="true"></div>

        <aside id="detail-drawer-panel"
               style="width: 520px; max-width: 92vw; min-width: min(340px, 100vw);"
               class="relative h-full bg-white shadow-[0_25px_70px_-15px_rgba(2, 38, 16,0.45)] flex flex-col transform transition-transform duration-200 translate-x-full">
            {{-- Left-edge Drag Handle for Resizing --}}
            <div id="detail-drawer-resize-handle"
                 role="separator"
                 aria-orientation="vertical"
                 aria-label="Seret untuk memperbesar atau memperkecil panel galeri"
                 title="Seret ke kiri/kanan untuk mengubah lebar"
                 style="touch-action: none;"
                 class="hidden sm:flex group absolute inset-y-0 -left-5 w-7 cursor-ew-resize items-center justify-end z-30 select-none">
                <div class="w-1 h-full bg-transparent group-hover:bg-[#FEC700] transition-colors"></div>
                <div class="absolute right-1.5 flex items-center justify-center w-6 h-16 rounded-l-xl bg-[#008035] shadow-lg group-hover:bg-[#006B2C] group-active:scale-95 transition">
                    <div class="flex gap-1" aria-hidden="true">
                        <span class="w-0.5 h-6 rounded-full bg-[#FEC700]"></span>
                        <span class="w-0.5 h-6 rounded-full bg-[#FEC700]/75"></span>
                    </div>
                </div>
            </div>

            {{-- Drawer Header --}}
            <div class="px-5 py-4 bg-gradient-to-r from-[#005A24] to-[#008035] text-white flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span id="detail-lb-tag" class="inline-flex px-2.5 py-0.5 rounded-full bg-[#FEC700] text-[#052E16] text-[11px] font-bold uppercase tracking-wider flex-shrink-0"></span>
                    <span id="detail-lb-counter" class="text-xs font-mono font-semibold text-emerald-100/80 tabular-nums"></span>
                </div>
                <button type="button" id="detail-lb-close" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] flex items-center justify-center transition cursor-pointer shrink-0" aria-label="Tutup foto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Drawer Body --}}
            <div class="flex-1 overflow-y-auto p-5 space-y-5 bg-[#F6FBF7]">
                <div class="relative rounded-2xl overflow-hidden bg-[#022610] shadow-[0_12px_32px_-8px_rgba(2, 38, 16,0.28)] flex items-center justify-center min-h-[260px] select-none">
                    <img id="detail-lb-img" src="" alt="" class="w-full max-h-[55vh] object-contain">
                    <button type="button" id="detail-lb-prev" class="absolute left-2.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/50 hover:bg-[#FEC700] text-white hover:text-[#052E16] backdrop-blur-sm flex items-center justify-center transition cursor-pointer" aria-label="Foto sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" id="detail-lb-next" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/50 hover:bg-[#FEC700] text-white hover:text-[#052E16] backdrop-blur-sm flex items-center justify-center transition cursor-pointer" aria-label="Foto berikutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] space-y-1.5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#006B2C]">Dokumentasi</p>
                    <h4 id="detail-lb-title" class="text-base sm:text-lg font-extrabold text-[#008035] leading-snug"></h4>
                </div>
            </div>

            {{-- Drawer Footer --}}
            <div class="px-5 py-3.5 bg-white border-t border-slate-100 flex items-center justify-between gap-3 shrink-0">
                <button type="button" id="detail-drawer-prev-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#F6FBF7] hover:bg-[#E8F3EC] text-[#008035] text-xs font-bold transition cursor-pointer">
                    <span aria-hidden="true">&larr;</span>
                    <span>Sebelumnya</span>
                </button>
                <span class="hidden sm:inline-flex items-center gap-1.5 text-[11px] font-mono text-slate-400">
                    <kbd class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">&larr;</kbd>
                    <kbd class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">&rarr;</kbd>
                </span>
                <button type="button" id="detail-drawer-next-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-bold transition cursor-pointer">
                    <span>Berikutnya</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </div>
        </aside>
    </div>

    <script>
        (function () {
            const items = Array.from(document.querySelectorAll('[data-detail-galeri-item]'));
            const modal = document.getElementById('detail-galeri-lightbox');
            const drawerPanel = document.getElementById('detail-drawer-panel');
            const drawerBackdrop = document.getElementById('detail-drawer-backdrop');
            const resizeHandle = document.getElementById('detail-drawer-resize-handle');
            const chatWidget = document.getElementById('portal-chat-widget');
            const img = document.getElementById('detail-lb-img');
            const title = document.getElementById('detail-lb-title');
            const tag = document.getElementById('detail-lb-tag');
            const counter = document.getElementById('detail-lb-counter');
            const prevBtn = document.getElementById('detail-lb-prev');
            const nextBtn = document.getElementById('detail-lb-next');
            const prevFooterBtn = document.getElementById('detail-drawer-prev-btn');
            const nextFooterBtn = document.getElementById('detail-drawer-next-btn');
            const closeBtn = document.getElementById('detail-lb-close');

            if (!items.length || !modal || !img) return;
            let idx = 0;

            function syncChatWidget(isOpen, disableTransition = false) {
                if (!chatWidget) return;
                chatWidget.style.transition = disableTransition ? 'none' : '';
                if (!isOpen) {
                    chatWidget.style.transform = '';
                    chatWidget.style.zIndex = '';
                    return;
                }
                const panelWidth = drawerPanel ? drawerPanel.getBoundingClientRect().width : 520;
                const shiftLeft = Math.min(panelWidth, Math.max(0, window.innerWidth - 190));
                chatWidget.style.transform = `translateX(-${shiftLeft}px)`;
                chatWidget.style.zIndex = '10000';
            }

            function render() {
                const el = items[idx];
                if (!el) return;
                img.src = el.getAttribute('data-src') || '';
                img.alt = el.getAttribute('data-title') || '';
                if (title) title.textContent = el.getAttribute('data-title') || '';
                if (tag) tag.textContent = el.getAttribute('data-tag') || '';
                if (counter) counter.textContent = (idx + 1) + ' / ' + items.length;
                const single = items.length <= 1;
                prevBtn?.classList.toggle('hidden', single);
                nextBtn?.classList.toggle('hidden', single);
                prevFooterBtn?.classList.toggle('hidden', single);
                nextFooterBtn?.classList.toggle('hidden', single);
            }

            function open() {
                modal.classList.remove('hidden');
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
                requestAnimationFrame(() => {
                    drawerPanel?.classList.remove('translate-x-full');
                    syncChatWidget(true);
                });
            }

            function close() {
                if (modal.classList.contains('hidden')) return;
                drawerPanel?.classList.add('translate-x-full');
                syncChatWidget(false);
                setTimeout(() => {
                    modal.classList.add('hidden');
                    document.documentElement.style.overflow = '';
                    document.body.style.overflow = '';
                }, 180);
            }

            items.forEach((el, i) => {
                el.addEventListener('click', function () {
                    idx = i;
                    render();
                    open();
                });
            });

            function goPrev(e) {
                e?.stopPropagation();
                idx = (idx - 1 + items.length) % items.length;
                render();
            }

            function goNext(e) {
                e?.stopPropagation();
                idx = (idx + 1) % items.length;
                render();
            }

            prevBtn?.addEventListener('click', goPrev);
            prevFooterBtn?.addEventListener('click', goPrev);
            nextBtn?.addEventListener('click', goNext);
            nextFooterBtn?.addEventListener('click', goNext);
            closeBtn?.addEventListener('click', close);
            drawerBackdrop?.addEventListener('click', close);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) close();
            });

            if (resizeHandle && drawerPanel) {
                let isResizing = false;
                let startX = 0;
                let startWidth = 520;
                const clampWidth = (w) => {
                    const minW = Math.min(340, window.innerWidth);
                    const maxW = Math.min(860, Math.floor(window.innerWidth * 0.92));
                    return Math.max(minW, Math.min(maxW, w));
                };
                resizeHandle.addEventListener('pointerdown', (e) => {
                    isResizing = true;
                    startX = e.clientX;
                    startWidth = drawerPanel.getBoundingClientRect().width;
                    drawerPanel.classList.remove('transition-transform', 'duration-200');
                    document.body.style.cursor = 'ew-resize';
                    document.body.style.userSelect = 'none';
                    resizeHandle.setPointerCapture?.(e.pointerId);
                });
                window.addEventListener('pointermove', (e) => {
                    if (!isResizing) return;
                    drawerPanel.style.width = clampWidth(startWidth + (startX - e.clientX)) + 'px';
                    syncChatWidget(true, true);
                });
                window.addEventListener('pointerup', () => {
                    if (!isResizing) return;
                    isResizing = false;
                    drawerPanel.classList.add('transition-transform', 'duration-200');
                    syncChatWidget(true, false);
                    document.body.style.cursor = '';
                    document.body.style.userSelect = '';
                });
                window.addEventListener('resize', () => {
                    if (!modal.classList.contains('hidden')) {
                        drawerPanel.style.width = clampWidth(drawerPanel.getBoundingClientRect().width) + 'px';
                        syncChatWidget(true, true);
                    }
                });
            }
            document.addEventListener('keydown', function (e) {
                if (modal.classList.contains('hidden')) return;
                if (e.key === 'Escape') close();
                if (e.key === 'ArrowLeft' && items.length > 1) {
                    idx = (idx - 1 + items.length) % items.length;
                    render();
                }
                if (e.key === 'ArrowRight' && items.length > 1) {
                    idx = (idx + 1) % items.length;
                    render();
                }
            });
        })();
    </script>
@endif
