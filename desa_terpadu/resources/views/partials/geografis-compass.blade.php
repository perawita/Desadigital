{{-- Visual Compass Diagram untuk Batas Wilayah & Luas Geografis Desa --}}
<div class="rounded-2xl bg-[#F6FBF7] border border-emerald-950/10 p-5 sm:p-6">
    <div class="max-w-3xl mx-auto">
        {{-- Utara (Top) --}}
        <div class="flex flex-col items-center">
            <div class="w-full max-w-[230px] rounded-xl bg-white border border-emerald-950/12 px-4 py-2.5 text-center shadow-xs">
                <div class="inline-flex items-center gap-1 text-[10px] font-extrabold uppercase tracking-wider text-[#006B2C]">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                    <span>Utara</span>
                </div>
                <p class="font-bold text-[#008035] text-sm mt-0.5 truncate">{{ $portal->geografis_batas_utara ?: '-' }}</p>
            </div>
            <div class="w-px h-5 border-l-2 border-dashed border-[#008035]/30" aria-hidden="true"></div>
        </div>

        {{-- Middle Row: Barat — Pusat Desa — Timur --}}
        <div class="grid grid-cols-1 md:grid-cols-12 items-center gap-3 md:gap-0">
            {{-- Barat (Left) --}}
            <div class="md:col-span-4 flex items-center justify-end">
                <div class="w-full md:max-w-[210px] rounded-xl bg-white border border-emerald-950/12 px-4 py-2.5 text-center md:text-right shadow-xs">
                    <div class="inline-flex items-center gap-1 text-[10px] font-extrabold uppercase tracking-wider text-[#006B2C]">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        <span>Barat</span>
                    </div>
                    <p class="font-bold text-[#008035] text-sm mt-0.5 truncate">{{ $portal->geografis_batas_barat ?: '-' }}</p>
                </div>
                <div class="hidden md:block w-8 h-px border-t-2 border-dashed border-[#008035]/30 shrink-0" aria-hidden="true"></div>
            </div>

            {{-- Pusat Wilayah Desa --}}
            <div class="md:col-span-4 flex justify-center">
                <div class="w-full max-w-[240px] rounded-2xl bg-[#008035] text-white px-5 py-4 text-center shadow-sm border border-[#FEC700]/40">
                    <div class="w-9 h-9 mx-auto rounded-full bg-white/10 border border-[#FEC700]/40 flex items-center justify-center mb-2">
                        <svg class="w-5 h-5 text-[#FEC700]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <polygon points="15.5 8.5 13.5 13.5 8.5 15.5 10.5 10.5 15.5 8.5" fill="#FEC700" stroke="none"/>
                        </svg>
                    </div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#FEC700]">Pusat Wilayah</p>
                    <p class="font-extrabold text-sm sm:text-base text-white mt-0.5 truncate">{{ $portal->nama_desa ?? 'Desa' }}</p>
                    <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full bg-[#FEC700] text-[#052E16] text-[11px] font-extrabold tabular-nums">
                        Luas: {{ $portal->geografis_luas ?: '-' }}
                    </span>
                </div>
            </div>

            {{-- Timur (Right) --}}
            <div class="md:col-span-4 flex items-center justify-start">
                <div class="hidden md:block w-8 h-px border-t-2 border-dashed border-[#008035]/30 shrink-0" aria-hidden="true"></div>
                <div class="w-full md:max-w-[210px] rounded-xl bg-white border border-emerald-950/12 px-4 py-2.5 text-center md:text-left shadow-xs">
                    <div class="inline-flex items-center gap-1 text-[10px] font-extrabold uppercase tracking-wider text-[#006B2C]">
                        <span>Timur</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <p class="font-bold text-[#008035] text-sm mt-0.5 truncate">{{ $portal->geografis_batas_timur ?: '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Selatan (Bottom) --}}
        <div class="flex flex-col items-center">
            <div class="w-px h-5 border-l-2 border-dashed border-[#008035]/30" aria-hidden="true"></div>
            <div class="w-full max-w-[230px] rounded-xl bg-white border border-emerald-950/12 px-4 py-2.5 text-center shadow-xs">
                <p class="font-bold text-[#008035] text-sm truncate">{{ $portal->geografis_batas_selatan ?: '-' }}</p>
                <div class="inline-flex items-center gap-1 text-[10px] font-extrabold uppercase tracking-wider text-[#006B2C] mt-0.5">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    <span>Selatan</span>
                </div>
            </div>
        </div>
    </div>
</div>
