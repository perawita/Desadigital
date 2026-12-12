@php
    $photos = $photos ?? [];
    $sectionTitle = $sectionTitle ?? 'Galeri Foto';
    $sectionSubtitle = $sectionSubtitle ?? 'Dokumentasi visual yang dapat diperbesar.';
    $totalPhotos = count($photos);
@endphp

@if($totalPhotos > 0)
    <section id="detail-galeri" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
            <div>
                <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                    <span>Dokumentasi</span>
                </span>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">{{ $sectionTitle }}</h2>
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
                        class="group relative w-full h-full {{ $tileClass }} rounded-2xl overflow-hidden bg-green-950 text-left shadow-sm hover:shadow-xl ring-1 ring-black/5 transition-all duration-300 cursor-pointer focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <img src="{{ $photo['src'] }}"
                         alt="{{ $photo['title'] }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-green-950/90 via-green-950/25 to-black/15"></div>

                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                        @if(!empty($photo['tag']))
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $isHero ? 'bg-yellow-400 text-green-950' : 'bg-white/90 text-green-900' }}">
                                {{ $photo['tag'] }}
                            </span>
                        @else
                            <span></span>
                        @endif
                        <span class="w-8 h-8 rounded-full bg-black/40 backdrop-blur-sm text-white flex items-center justify-center group-hover:bg-yellow-400 group-hover:text-green-950 transition-colors" aria-hidden="true">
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

    <div id="detail-galeri-lightbox" class="hidden fixed inset-0 w-screen h-dvh z-[9999] !m-0 bg-slate-950/90 backdrop-blur-sm p-3 sm:p-6 flex items-center justify-center" role="dialog" aria-modal="true" aria-labelledby="detail-lb-title">
        <div class="relative max-w-5xl w-full bg-slate-900 rounded-2xl overflow-hidden shadow-2xl border border-white/10 flex flex-col">
            <div class="px-4 sm:px-6 py-3.5 bg-slate-900/95 border-b border-white/10 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span id="detail-lb-tag" class="inline-flex px-2.5 py-0.5 rounded-full bg-yellow-400 text-green-950 text-[11px] font-bold uppercase tracking-wider flex-shrink-0"></span>
                    <span id="detail-lb-counter" class="text-xs font-semibold text-slate-400 tabular-nums"></span>
                </div>
                <button type="button" id="detail-lb-close" class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition cursor-pointer" aria-label="Tutup foto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="relative bg-black flex items-center justify-center h-[58vh] sm:h-[68vh] select-none">
                <img id="detail-lb-img" src="" alt="" class="max-h-full max-w-full object-contain">
                <button type="button" id="detail-lb-prev" class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/55 hover:bg-yellow-400 text-white hover:text-green-950 border border-white/15 flex items-center justify-center transition cursor-pointer" aria-label="Foto sebelumnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" id="detail-lb-next" class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/55 hover:bg-yellow-400 text-white hover:text-green-950 border border-white/15 flex items-center justify-center transition cursor-pointer" aria-label="Foto berikutnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>

            <div class="px-4 sm:px-6 py-3.5 bg-slate-900 border-t border-white/10">
                <h4 id="detail-lb-title" class="text-sm sm:text-base font-bold text-white"></h4>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const items = Array.from(document.querySelectorAll('[data-detail-galeri-item]'));
            const modal = document.getElementById('detail-galeri-lightbox');
            const img = document.getElementById('detail-lb-img');
            const title = document.getElementById('detail-lb-title');
            const tag = document.getElementById('detail-lb-tag');
            const counter = document.getElementById('detail-lb-counter');
            const prevBtn = document.getElementById('detail-lb-prev');
            const nextBtn = document.getElementById('detail-lb-next');
            const closeBtn = document.getElementById('detail-lb-close');

            if (!items.length || !modal || !img) return;
            let idx = 0;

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
            }

            function close() {
                modal.classList.add('hidden');
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';
            }

            items.forEach((el, i) => {
                el.addEventListener('click', function () {
                    idx = i;
                    render();
                    modal.classList.remove('hidden');
                    document.documentElement.style.overflow = 'hidden';
                    document.body.style.overflow = 'hidden';
                });
            });

            prevBtn?.addEventListener('click', function (e) {
                e.stopPropagation();
                idx = (idx - 1 + items.length) % items.length;
                render();
            });
            nextBtn?.addEventListener('click', function (e) {
                e.stopPropagation();
                idx = (idx + 1) % items.length;
                render();
            });
            closeBtn?.addEventListener('click', close);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) close();
            });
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
