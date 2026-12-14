{{-- Reusable Slide-Over Drawer for Editing Hero Banner / Header Texts on Mading, UMKM, Pariwisata, Kontak Darurat --}}
@php
    $isMading = ($module ?? '') === 'mading';
    $isKontak = ($module ?? '') === 'kontak_darurat';
@endphp

<div id="page-header-drawer" data-drawer-display="flex" class="side-drawer-backdrop" role="dialog" aria-modal="true" aria-labelledby="ph-drawer-title"
     style="display:none;position:fixed;inset:0;z-index:140;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;padding:0"
     onclick="if(event.target===this) window.closeSideDrawer(this)">
    <div class="bg-white side-drawer-panel shadow-2xl" style="width:100%;max-width:500px;height:100vh;max-height:100vh;overflow-y:auto;display:flex;flex-direction:column">
        <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0 border-b border-[#FEC700]/25">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-[#FEC700]">Editor Visual Banner Halaman</p>
                <h3 id="ph-drawer-title" class="text-base font-extrabold">Edit Judul &amp; Deskripsi {{ $pageTitle ?? 'Halaman' }}</h3>
            </div>
            <button type="button" onclick="window.closeSideDrawer('page-header-drawer')"
                    class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer font-bold">&times;</button>
        </div>

        <form id="ph-drawer-form" method="POST" action="{{ route('operator.page_header.update', $module) }}" class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-5 bg-[#F6FBF7]">
            <div class="space-y-4">
                @csrf
                @method('PATCH')

                <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-4">
                    <div>
                        <label for="ph-eyebrow" class="f-label">Label Subjudul (Eyebrow Badge)</label>
                        <input id="ph-eyebrow" type="text" name="eyebrow" data-ph-input="{{ $isKontak ? 'eyebrow_text' : 'eyebrow' }}"
                               value="{{ $headerData['eyebrow'] ?? '' }}"
                               class="f-input" placeholder="Misal: Informasi • Kabar & Pengumuman">
                    </div>

                    <div>
                        <label for="ph-title" class="f-label">Judul Utama Halaman *</label>
                        <input id="ph-title" type="text" name="title" data-ph-input="title" required
                               value="{{ $headerData['title'] ?? '' }}"
                               class="f-input">
                    </div>

                    <div>
                        <label for="ph-description" class="f-label">Deskripsi Singkat Banner</label>
                        <textarea id="ph-description" name="description" data-ph-input="description" rows="3" class="f-input">{{ $headerData['description'] ?? '' }}</textarea>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-3">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#006B2C]">
                        {{ $isKontak ? 'Judul Kartu Panggilan Nasional' : 'Kartu Akses Cepat (Sisi Kanan Banner)' }}
                    </p>
                    <div>
                        <label for="ph-aside-title" class="f-label">{{ $isKontak ? 'Judul Kotak Darurat' : 'Judul Tombol / Kartu' }}</label>
                        <input id="ph-aside-title" type="text" name="aside_title" data-ph-input="aside_title"
                               value="{{ $headerData['aside_title'] ?? '' }}"
                               class="f-input">
                    </div>
                    @if(!$isKontak)
                        <div>
                            <label for="ph-aside-subtitle" class="f-label">Subjudul Kartu</label>
                            <input id="ph-aside-subtitle" type="text" name="aside_subtitle" data-ph-input="aside_subtitle"
                                   value="{{ $headerData['aside_subtitle'] ?? '' }}"
                                   class="f-input">
                        </div>
                    @endif
                </div>

                @if($isMading)
                    <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-3">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#006B2C]">Header Papan Mading</p>
                        <div>
                            <label for="ph-wall-title" class="f-label">Judul Seksi Mading</label>
                            <input id="ph-wall-title" type="text" name="wall_title" data-ph-input="wall_title"
                                   value="{{ $headerData['wall_title'] ?? '' }}"
                                   class="f-input">
                        </div>
                        <div>
                            <label for="ph-wall-subtitle" class="f-label">Subjudul Seksi Mading</label>
                            <input id="ph-wall-subtitle" type="text" name="wall_subtitle" data-ph-input="wall_subtitle"
                                   value="{{ $headerData['wall_subtitle'] ?? '' }}"
                                   class="f-input">
                        </div>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-2">
                <button type="button" onclick="window.closeSideDrawer('page-header-drawer')" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 cursor-pointer">Batal</button>
                <button type="submit" id="ph-submit-btn" class="px-5 py-2 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold cursor-pointer shadow-xs">Simpan &amp; Publikasikan</button>
            </div>
        </form>
    </div>
</div>

@push('dw_scripts')
<script>
    function openPageHeaderDrawer() {
        const drawer = document.getElementById('page-header-drawer');
        if (window.openSideDrawer && drawer) {
            window.openSideDrawer(drawer);
        }
        if (window.syncCustomTextareas && drawer) {
            window.syncCustomTextareas(drawer);
        }
    }

    (function () {
        const phForm = document.getElementById('ph-drawer-form');
        if (!phForm) return;

        // Live 2-way preview as operator types in banner editor
        phForm.querySelectorAll('[data-ph-input]').forEach((inp) => {
            inp.addEventListener('input', function () {
                const key = inp.getAttribute('data-ph-input');
                document.querySelectorAll(`[data-header-bind="${key}"]`).forEach((el) => {
                    el.textContent = inp.value;
                });
            });
        });

        // Allow clicking hero text directly while in Edit Mode to open banner editor
        const root = document.getElementById('wy-studio-root');
        document.querySelector('[data-wy-hero-section]')?.addEventListener('click', function (e) {
            if (!root || !root.classList.contains('wy-edit-mode')) return;
            if (e.target.closest('input, button, select, textarea, form')) return;
            const a = e.target.closest('a');
            if (a) e.preventDefault();
            openPageHeaderDrawer();
        });

        // Submit via AJAX with clean flash banner
        phForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('ph-submit-btn');
            if (btn) { btn.disabled = true; btn.style.opacity = '0.7'; }
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(phForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                    },
                    body: new FormData(phForm),
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    alert(data?.message || 'Gagal menyimpan banner halaman.');
                    return;
                }
                window.closeSideDrawer?.('page-header-drawer');
                window.location.reload();
            } catch (_) {
                phForm.submit();
            } finally {
                if (btn) { btn.disabled = false; btn.style.opacity = ''; }
            }
        });
    })();
</script>
@endpush
