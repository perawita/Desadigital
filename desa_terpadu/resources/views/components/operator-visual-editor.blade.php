@props([
    'title' => '',
    'portal' => null,
    'publicUrl' => '#',
    'totalCount' => 0,
    'publishedCount' => 0,
    'addLabel' => '+ Tambah Data',
    'addOnclick' => null,
])

<x-app-layout>
    <x-slot name="header">{{ $title }}</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <a href="{{ route('admin.portal_setting.edit', ['page' => 'portal']) }}" class="tb-crumb-link">Portal Desa</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">{{ $title }}</span>
    </x-slot>

    @push('dw_styles')
    <style>
        #main .page-body {
            padding: 0 !important;
            max-width: none !important;
        }
        .pd-display { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
        .sticky-portal-navbar { position: sticky; top: 7.25rem; left: 0; right: 0; z-index: 25; }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .animate-marquee { display: inline-flex; animation: marquee 32s linear infinite; }

        /* Visual Editor Card Controls & Preview Mode */
        #wy-studio-root.wy-edit-mode [data-wy-card] {
            position: relative;
            transition: outline-color .15s ease, box-shadow .15s ease;
        }
        #wy-studio-root.wy-edit-mode [data-wy-card]:hover {
            outline: 2px dashed rgba(254, 199, 0, 0.95);
            outline-offset: -2px;
        }
        #wy-studio-root.wy-edit-mode [data-wy-draft="1"] {
            outline: 2px dashed #f59e0b;
            outline-offset: -2px;
        }
        #wy-studio-root.wy-edit-mode [data-wy-control] {
            display: inline-flex;
        }
        #wy-studio-root.wy-edit-mode [data-wy-control-bar] {
            display: flex;
        }
        #wy-studio-root.wy-preview-mode [data-wy-control],
        #wy-studio-root.wy-preview-mode [data-wy-control-bar],
        #wy-studio-root.wy-preview-mode [data-wy-draft="1"] {
            display: none !important;
        }

        /* Form helper styling inside slide-over drawers */
        .wy-drawer-scope .f-label { display: block; font-size: .74rem; font-weight: 700; color: #008035; margin-bottom: 4px; }
        .wy-drawer-scope .f-input { width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: .84rem; color: #0f172a; background: #fff; }
        .wy-drawer-scope .f-input:focus { outline: none; border-color: #008035; box-shadow: 0 0 0 3px rgba(254, 199, 0, 0.35); }
    </style>
    @endpush

    <div id="wy-studio-root" class="wy-edit-mode bg-slate-50 text-slate-800 flex flex-col min-h-[calc(100vh-60px)] w-full overflow-x-clip">
        {{-- Sticky Visual Editor Toolbar (di bawah topbar admin, di kanan sidebar admin, di atas konten kanvas) --}}
        <div id="wy-studio-bar" class="sticky top-[60px] z-[29] min-h-14 py-2 bg-[#005A24] text-white border-b border-[#FEC700]/30 shadow-md px-3 sm:px-5 flex flex-wrap items-center justify-between gap-2 sm:gap-4">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="leading-tight pr-3 border-r border-white/15">
                    <span class="block text-[10px] font-extrabold uppercase tracking-wider text-[#FEC700]">Editor Visual Konten</span>
                    <span class="block text-xs sm:text-sm font-extrabold text-white truncate">{{ $title }}</span>
                </div>

                <div class="hidden md:flex items-center gap-1.5 text-[11px] font-semibold">
                    <span class="px-2.5 py-1 rounded-full bg-white/10 border border-white/15 text-white/90 tabular-nums">
                        Total: <strong class="text-[#FEC700]">{{ $totalCount }}</strong>
                    </span>
                    <span class="px-2.5 py-1 rounded-full bg-white/10 border border-white/15 text-white/90 tabular-nums">
                        Publik: <strong class="text-emerald-300">{{ $publishedCount }}</strong>
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                {{-- Mode Edit / Preview Switch --}}
                <div class="inline-flex items-center rounded-xl bg-black/25 p-1 border border-white/10" role="group" aria-label="Mode tampilan editor">
                    <button type="button" id="btn-wy-mode-edit"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold transition cursor-pointer bg-[#FEC700] text-[#052E16]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <span class="hidden sm:inline">Mode Edit</span>
                    </button>
                    <button type="button" id="btn-wy-mode-preview"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold transition cursor-pointer text-white/85 hover:text-[#FEC700]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span class="hidden sm:inline">Preview</span>
                    </button>
                </div>

                <a href="{{ $publicUrl }}" target="_blank"
                   class="hidden sm:inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition">
                    <span>Lihat Web</span>
                    <span aria-hidden="true">↗</span>
                </a>

                @if($addOnclick)
                    <button type="button" onclick="if(typeof openPageHeaderDrawer==='function') openPageHeaderDrawer()"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition cursor-pointer">
                        <span>✎ Banner</span>
                    </button>
                    <button type="button" onclick="{{ $addOnclick }}"
                            class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-1.5 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition cursor-pointer shadow-xs">
                        {{ $addLabel }}
                    </button>
                @endif
            </div>
        </div>

        {{-- Toast Flash Notification --}}
        @if(session('success') || $errors->any())
            <div id="wy-flash-wrap" class="fixed top-[124px] right-4 z-[160] max-w-md space-y-2">
                @if(session('success'))
                    <div class="rounded-xl bg-[#008035] text-white px-4 py-3 shadow-xl border border-[#FEC700]/40 text-xs sm:text-sm font-semibold flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#FEC700] shrink-0"></span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.closest('#wy-flash-wrap').remove()" class="text-white/80 hover:text-[#FEC700] font-bold cursor-pointer">&times;</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="rounded-xl bg-red-700 text-white px-4 py-3 shadow-xl border border-red-300 text-xs sm:text-sm font-semibold flex items-center justify-between gap-3">
                        <span>{{ $errors->first() }}</span>
                        <button type="button" onclick="this.closest('#wy-flash-wrap').remove()" class="text-white/80 hover:text-white font-bold cursor-pointer">&times;</button>
                    </div>
                @endif
            </div>
        @endif

        {{-- Embedded Public Website Canvas (z-10 agar selalu berada di bawah #wy-studio-bar z-[29] dan #topbar z-30 saat scroll) --}}
        <div id="wy-canvas" class="relative z-10 flex-1 flex flex-col bg-[#F6FBF7]">
            {{-- Header bar hijau polos tanpa menu tautan non-editable --}}
            <div class="h-10 bg-[#008035] border-b border-white/10 w-full shrink-0" aria-hidden="true"></div>

            <div class="flex-1">
                {{ $slot }}
            </div>

            @if($portal)
                @include('partials.portal-footer', ['portal' => $portal])
            @endif
        </div>
    </div>

    {{-- Drawers & Modals Outside Canvas --}}
    <div class="wy-drawer-scope">
        {{ $drawers ?? '' }}
    </div>

    @push('dw_scripts')
    <script>
        (function () {
            const root = document.getElementById('wy-studio-root');
            const btnEdit = document.getElementById('btn-wy-mode-edit');
            const btnPreview = document.getElementById('btn-wy-mode-preview');

            function setWyMode(edit) {
                if (!root) return;
                root.classList.toggle('wy-edit-mode', edit);
                root.classList.toggle('wy-preview-mode', !edit);

                btnEdit?.classList.toggle('bg-[#FEC700]', edit);
                btnEdit?.classList.toggle('text-[#052E16]', edit);
                btnEdit?.classList.toggle('text-white/85', !edit);

                btnPreview?.classList.toggle('bg-[#FEC700]', !edit);
                btnPreview?.classList.toggle('text-[#052E16]', !edit);
                btnPreview?.classList.toggle('text-white/85', edit);
            }

            btnEdit?.addEventListener('click', () => setWyMode(true));
            btnPreview?.addEventListener('click', () => setWyMode(false));

            const flashWrap = document.getElementById('wy-flash-wrap');
            if (flashWrap) {
                setTimeout(() => flashWrap.remove(), 5500);
            }
        })();
    </script>
    @endpush
</x-app-layout>
