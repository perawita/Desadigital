@php
    $pimpinan = $strukturOrganisasi['pimpinan'] ?? null;
    $sekretaris = $strukturOrganisasi['sekretaris'] ?? null;
    $urusan = $strukturOrganisasi['urusan'] ?? collect();
    $stafList = $strukturOrganisasi['staf'] ?? collect();
@endphp

<section id="struktur-organisasi" class="bg-green-50/40 py-16 border-b border-green-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            @if($portal->struktur_label)
                <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-3">
                    {{ $portal->struktur_label }}
                </span>
            @endif
            <h3 class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $portal->struktur_judul ?: 'Struktur Organisasi Pemerintah Desa' }}</h3>
            @if($portal->struktur_subjudul)
                <p class="text-gray-500 mt-2 max-w-2xl mx-auto text-sm sm:text-base">
                    {{ $portal->struktur_subjudul }}
                </p>
            @endif
        </div>

        <div class="max-w-5xl mx-auto flex flex-col items-center">
            {{-- 1. Pimpinan (Kepala Desa) --}}
            @if($pimpinan)
                <div class="w-full flex justify-center">
                    @include('partials.struktur-card', [
                        'item' => $pimpinan,
                        'variant' => 'pimpinan',
                        'badgeLabel' => 'Pimpinan',
                    ])
                </div>
            @endif

            {{-- Garis penghubung vertikal ke Sekretaris Desa --}}
            @if($pimpinan && $sekretaris)
                <div class="org-vline h-8" aria-hidden="true"></div>
            @endif

            {{-- 2. Sekretariat Desa --}}
            @if($sekretaris)
                <div class="w-full flex justify-center">
                    @include('partials.struktur-card', [
                        'item' => $sekretaris,
                        'variant' => 'sekretaris',
                        'badgeLabel' => 'Sekretariat Desa',
                    ])
                </div>
            @endif

            @if($urusan->isNotEmpty())
                <div class="org-vline h-6" aria-hidden="true"></div>
                <div class="inline-flex items-center gap-2 bg-green-700 text-white text-xs font-bold uppercase tracking-wider px-4 py-1.5 rounded-full shadow-sm border border-yellow-400/70">
                    <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                    Sekretariat Desa
                </div>
                <div class="org-vline h-5 hidden md:block" aria-hidden="true"></div>

                @include('partials.struktur-branch-grid', [
                    'items' => $urusan,
                    'badgeLabel' => 'Sekretariat Desa',
                ])
            @endif

            {{-- 3. Staf Desa --}}
            @if($stafList->isNotEmpty())
                <div class="org-vline h-8" aria-hidden="true"></div>
                <div class="inline-flex items-center gap-2 bg-green-800 text-yellow-300 text-xs font-bold uppercase tracking-wider px-4 py-1.5 rounded-full shadow-sm border border-green-700">
                    <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                    Staf Desa
                </div>
                <div class="org-vline h-5 hidden md:block" aria-hidden="true"></div>

                @include('partials.struktur-branch-grid', [
                    'items' => $stafList,
                    'badgeLabel' => 'Staf Desa',
                ])
            @endif
        </div>
    </div>
</section>
