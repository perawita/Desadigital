@if(!isset($portal) || $portal->footer_aktif)
    @php
        $footerNama = $portal->footer_nama ?? ($portal->nama_desa ?? 'Desa Digital');
        $footerAlamat = $portal?->footer_alamat;
        $footerCopyright = $portal?->footer_copyright ?? 'Sistem Terpadu Portal Desa';
        $logoUrl = $portal?->logo_url ?? null;
    @endphp
    <footer class="bg-[#008035] text-white border-t border-[#FEC700]/25 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
                {{-- Brand & Address --}}
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        @if($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ $footerNama }}" class="w-10 h-10 rounded-xl object-contain bg-white/95 p-1 shrink-0">
                        @else
                            <div class="w-10 h-10 rounded-xl bg-[#FEC700] text-[#052E16] flex items-center justify-center font-extrabold text-sm shrink-0">
                                {{ mb_strtoupper(mb_substr($footerNama, 0, 2)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="font-extrabold text-base text-white tracking-tight truncate">{{ $footerNama }}</p>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#FEC700]/90">Portal Informasi &amp; Layanan Terpadu</p>
                        </div>
                    </div>

                    @if(!empty($footerAlamat))
                        <div class="flex items-start gap-2.5 text-sm text-white/75 leading-relaxed max-w-md">
                            <svg class="w-4 h-4 text-[#FEC700] shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>{{ $footerAlamat }}</span>
                        </div>
                    @endif

                    @php
                        $jamHari = $portal?->jam_operasional_hari ?: $portal?->pengumuman_hari;
                        $jamWaktu = $portal?->jam_operasional_waktu ?: $portal?->pengumuman_waktu;
                    @endphp
                    @if(!empty($jamHari) || !empty($jamWaktu))
                        <div class="inline-flex flex-wrap items-center gap-x-3 gap-y-1 px-3 py-1.5 rounded-lg bg-[#005A24] border border-white/10 text-xs text-white/80">
                            <span class="font-bold text-[#FEC700]">Jam Layanan:</span>
                            <span>{{ trim(($jamHari ?? '') . ' ' . ($jamWaktu ?? '')) }}</span>
                        </div>
                    @endif
                </div>

                {{-- Navigation: Jelajahi --}}
                <div class="lg:col-span-2">
                    <h4 class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#FEC700] mb-3.5">Jelajahi</h4>
                    <ul class="space-y-2.5 text-sm text-white/75">
                        <li><a href="{{ route('portal') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('portal.desa') }}" class="hover:text-white transition">Profil Desa</a></li>
                        <li><a href="{{ route('portal') }}#struktur-organisasi" class="hover:text-white transition">Struktur Organisasi</a></li>
                        <li><a href="{{ route('portal.galeri.index') }}" class="hover:text-white transition">Galeri Desa</a></li>
                    </ul>
                </div>

                {{-- Navigation: Potensi & Informasi --}}
                <div class="lg:col-span-2">
                    <h4 class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#FEC700] mb-3.5">Informasi</h4>
                    <ul class="space-y-2.5 text-sm text-white/75">
                        <li><a href="{{ route('portal.umkm.index') }}" class="hover:text-white transition">UMKM Desa</a></li>
                        <li><a href="{{ route('portal.pariwisata.index') }}" class="hover:text-white transition">Pariwisata</a></li>
                        <li><a href="{{ route('portal.transparansi') }}" class="hover:text-white transition">Transparansi &amp; Indeks</a></li>
                        <li><a href="{{ route('portal.mading.index') }}" class="hover:text-white transition">Mading &amp; Berita</a></li>
                        <li><a href="{{ route('portal.kontak_darurat') }}" class="hover:text-white transition">Kontak Darurat</a></li>
                    </ul>
                </div>

                {{-- Navigation: Layanan Warga (Clean Unboxed Editorial List) --}}
                <div class="lg:col-span-3">
                    <h4 class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#FEC700] mb-3.5">Layanan Warga</h4>
                    <div class="divide-y divide-white/10 border-t border-b border-white/10">
                        <a href="{{ auth()->check() ? route('pengajuan.create') : route('login') }}"
                           class="group flex items-center justify-between py-3 text-sm font-semibold text-white/85 hover:text-[#FEC700] transition">
                            <span>Ajukan Surat Online</span>
                            <svg class="w-4 h-4 text-white/40 group-hover:text-[#FEC700] group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('portal.chat') }}"
                           class="group flex items-center justify-between py-3 text-sm font-semibold text-white/85 hover:text-[#FEC700] transition">
                            <span>Asisten Chat Desa</span>
                            <svg class="w-4 h-4 text-white/40 group-hover:text-[#FEC700] group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                           class="group flex items-center justify-between py-3 text-sm font-semibold text-white/85 hover:text-[#FEC700] transition">
                            <span>{{ auth()->check() ? 'Dashboard Akun' : 'Masuk Akun Warga' }}</span>
                            <svg class="w-4 h-4 text-white/40 group-hover:text-[#FEC700] group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Bottom Copyright Bar --}}
            @if(!empty($footerCopyright))
                <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-white/55">
                    <p>&copy; {{ date('Y') }} {{ $footerCopyright }}</p>
                    <p class="font-medium text-white/60">Portal Resmi Pemerintah {{ $portal->nama_desa ?? 'Desa' }}</p>
                </div>
            @endif
        </div>
    </footer>
@endif
