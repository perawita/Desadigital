@if(isset($madingPreview) && $madingPreview->isNotEmpty())
    @php
        $leadMading = $madingPreview->first();
        $listMadings = $madingPreview->slice(1);
        $leadImg = $leadMading->resolveCoverUrl();
        $leadDate = $leadMading->tanggal_terbit
            ? \Carbon\Carbon::parse($leadMading->tanggal_terbit)->translatedFormat('d M Y')
            : optional($leadMading->created_at)->translatedFormat('d M Y');
        $leadSummary = $leadMading->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags((string) ($leadMading->konten ?? '')), 170);
    @endphp
    <section id="mading-beranda" class="bg-white border-t border-[#008035]/10 py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div>
                    <h3 class="pd-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.04]">
                        Mading Informasi {{ $portal->nama_desa }}
                    </h3>
                    <p class="text-sm sm:text-base text-slate-600 mt-3 max-w-2xl leading-relaxed">
                        Pengumuman resmi pemerintah desa, agenda kegiatan warga, dan informasi terkini yang dipublikasikan oleh operator desa.
                    </p>
                </div>

                <x-portal-action-card
                    :href="route('portal.mading.index')"
                    variant="galeri"
                    title="Semua Info Mading"
                    subtitle="Lihat papan informasi lengkap"
                    :count="$madingCount ?? $madingPreview->count()"
                    countLabel="Info"
                    :compact="true"
                    class="shrink-0 w-full sm:w-auto"
                />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                {{-- Featured Headline Story --}}
                <div class="{{ $listMadings->isNotEmpty() ? 'lg:col-span-7' : 'lg:col-span-12' }}">
                    <x-portal-card :href="route('portal.mading.show', $leadMading->id_mading)" padding="p-0" class="group overflow-hidden flex flex-col h-full">
                        <div class="relative aspect-[16/9] bg-gradient-to-br from-[#005A24] to-[#006B2C] overflow-hidden">
                            @if($leadImg)
                                <img src="{{ $leadImg }}"
                                     alt="{{ $leadMading->judul }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-[#005A24]/85 via-[#008035]/20 to-black/15"></div>

                            <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#FEC700] text-[#052E16] text-[11px] font-bold uppercase tracking-wider shadow-sm">
                                    {{ $leadMading->kategori ?: 'Informasi' }}
                                </span>
                                @if($leadDate)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-black/45 backdrop-blur-sm text-white text-xs font-semibold tabular-nums">
                                        {{ $leadDate }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between gap-4">
                            <div>
                                <h4 class="pd-display text-xl sm:text-2xl font-bold text-[#008035] leading-snug group-hover:underline">
                                    {{ $leadMading->judul }}
                                </h4>
                                @if($leadSummary)
                                    <p class="text-sm text-slate-600 mt-2.5 leading-relaxed line-clamp-3">
                                        {{ $leadSummary }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#008035]">
                                <span>Baca Pengumuman</span>
                                <span class="inline-flex items-center gap-1 group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                            </div>
                        </div>
                    </x-portal-card>
                </div>

                {{-- Vertical Editorial Dispatch List --}}
                @if($listMadings->isNotEmpty())
                    <div class="lg:col-span-5">
                        <x-portal-card :interactive="false" padding="p-5 sm:p-6" class="flex flex-col justify-between h-full">
                            <div>
                                <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                                    <span class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#006B2C]">Info Terbaru Lainnya</span>
                                    <span class="text-xs font-mono font-bold text-slate-400 tabular-nums">{{ $listMadings->count() }} Item</span>
                                </div>

                                <div class="divide-y divide-slate-100">
                                    @foreach($listMadings as $item)
                                        @php
                                            $itemImg = $item->resolveCoverUrl();
                                            $itemDate = $item->tanggal_terbit
                                                ? \Carbon\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y')
                                                : optional($item->created_at)->translatedFormat('d M Y');
                                            $itemSummary = $item->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags((string) ($item->konten ?? '')), 85);
                                        @endphp
                                        <a href="{{ route('portal.mading.show', $item->id_mading) }}"
                                           class="group flex items-start gap-4 py-4 first:pt-4 last:pb-2 focus:outline-none">
                                            <div class="w-20 h-20 rounded-xl overflow-hidden bg-slate-100 shrink-0 ring-1 ring-slate-200/80">
                                                <img src="{{ $itemImg }}"
                                                     alt="{{ $item->judul }}"
                                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                            </div>

                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center gap-2 text-[11px] font-semibold text-[#006B2C]">
                                                    <span class="uppercase tracking-wider font-bold">{{ $item->kategori ?: 'Informasi' }}</span>
                                                    @if($itemDate)
                                                        <span class="text-slate-300">&middot;</span>
                                                        <span class="text-slate-500 tabular-nums">{{ $itemDate }}</span>
                                                    @endif
                                                </div>
                                                <h5 class="mt-1 text-sm sm:text-[15px] font-bold text-[#008035] leading-snug line-clamp-2 group-hover:underline">
                                                    {{ $item->judul }}
                                                </h5>
                                                @if($itemSummary)
                                                    <p class="mt-1 text-xs text-slate-500 line-clamp-1">{{ $itemSummary }}</p>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="pt-4 mt-2 border-t border-slate-100">
                                <a href="{{ route('portal.mading.index') }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#008035] hover:underline">
                                    <span>Jelajahi seluruh {{ $madingCount ?? $madingPreview->count() }} publikasi mading</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </x-portal-card>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
