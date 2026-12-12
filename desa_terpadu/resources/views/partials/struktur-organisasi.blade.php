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

<div id="struktur-foto-lightbox" class="hidden fixed inset-0 w-screen h-dvh z-[9999] !m-0 bg-slate-950/85 backdrop-blur-sm p-4 flex items-center justify-center" role="dialog" aria-modal="true" aria-labelledby="struktur-lb-nama">
    <div class="relative max-w-md w-full bg-white rounded-2xl overflow-hidden shadow-2xl border border-slate-200">
        <div class="px-5 py-3.5 bg-green-900 text-white flex items-center justify-between gap-3">
            <div class="min-w-0">
                <h4 id="struktur-lb-nama" class="font-bold text-sm truncate"></h4>
                <p id="struktur-lb-jabatan" class="text-xs text-yellow-300 truncate"></p>
            </div>
            <button type="button" id="struktur-lb-close" class="p-1.5 rounded-lg text-green-100 hover:text-white hover:bg-white/10 transition cursor-pointer" aria-label="Tutup foto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="bg-slate-100 flex items-center justify-center max-h-[68vh]">
            <img id="struktur-lb-img" src="" alt="" class="w-full max-h-[68vh] object-contain">
        </div>
        <div id="struktur-lb-nipd-wrap" class="hidden px-5 py-3 bg-slate-50 border-t border-slate-100 text-xs font-medium text-slate-600">
            NIPD: <span id="struktur-lb-nipd" class="font-semibold text-slate-800"></span>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('struktur-foto-lightbox');
        if (!modal || modal.dataset.bound === '1') return;
        modal.dataset.bound = '1';

        const img = document.getElementById('struktur-lb-img');
        const namaEl = document.getElementById('struktur-lb-nama');
        const jabEl = document.getElementById('struktur-lb-jabatan');
        const nipdWrap = document.getElementById('struktur-lb-nipd-wrap');
        const nipdEl = document.getElementById('struktur-lb-nipd');
        const closeBtn = document.getElementById('struktur-lb-close');

        function closeModal() {
            modal.classList.add('hidden');
            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
        }

        document.querySelectorAll('[data-struktur-foto]').forEach((btn) => {
            btn.addEventListener('click', function () {
                if (!img) return;
                img.src = btn.getAttribute('data-struktur-foto') || '';
                img.alt = btn.getAttribute('data-struktur-nama') || '';
                if (namaEl) namaEl.textContent = btn.getAttribute('data-struktur-nama') || '';
                if (jabEl) jabEl.textContent = btn.getAttribute('data-struktur-jabatan') || '';
                const nipd = (btn.getAttribute('data-struktur-nipd') || '').trim();
                if (nipdWrap && nipdEl) {
                    nipdEl.textContent = nipd;
                    nipdWrap.classList.toggle('hidden', !nipd);
                }
                modal.classList.remove('hidden');
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
            });
        });

        closeBtn?.addEventListener('click', closeModal);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    })();
</script>
