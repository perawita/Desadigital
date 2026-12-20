{{-- Modal AI Automatic Background Removal & Global Preview Logo Desa --}}
<div id="ai-logo-modal"
     class="hidden fixed inset-0 z-[165] bg-black/65 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6"
     role="dialog"
     aria-modal="true"
     aria-labelledby="ai-logo-title">
    <div class="relative w-full max-w-4xl max-h-[92vh] bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden">
        {{-- Modal Header --}}
        <div class="px-5 py-3.5 bg-[#005A24] text-white flex items-center justify-between gap-3 shrink-0 border-b border-[#FEC700]/30">
            <div class="min-w-0">
                <p class="text-[10px] font-extrabold uppercase tracking-widest text-[#FEC700]">AI Logo Studio &amp; Sinkronisasi Global</p>
                <h3 id="ai-logo-title" class="text-sm sm:text-base font-extrabold truncate">Penghapusan Background Logo &amp; Pratinjau Lintas Tema</h3>
            </div>
            <button type="button" id="ai-logo-close" aria-label="Tutup studio logo"
                    class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer font-bold">&times;</button>
        </div>

        {{-- Modal Body --}}
        <div class="flex-1 overflow-y-auto p-4 sm:p-6 bg-[#F6FBF7] space-y-5">

            {{-- State 1: Loading --}}
            <div id="ai-logo-loading" class="bg-white rounded-2xl border border-[#008035]/15 p-8 text-center space-y-4">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-[#E3EFE6] text-[#008035] flex items-center justify-center">
                    <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </div>
                <div>
                    <p id="ai-logo-prog-label" class="text-sm font-extrabold text-[#008035]">Menganalisis background logo...</p>
                    <p class="text-xs text-slate-500 mt-1">Bentuk, warna, simbol, dan detail teks logo asli tetap dipertahankan.</p>
                </div>
                <div class="max-w-md mx-auto h-2.5 rounded-full bg-slate-200 overflow-hidden">
                    <div id="ai-logo-prog-bar" class="h-full bg-[#008035] transition-all duration-200 rounded-full" style="width: 15%"></div>
                </div>
                <p id="ai-logo-prog-pct" class="text-xs font-mono font-bold text-[#006B2C] tabular-nums">15%</p>
            </div>

            {{-- State 2: Error (Never replace active logo) --}}
            <div id="ai-logo-error" class="hidden bg-white rounded-2xl border border-red-200 p-6 sm:p-8 text-center space-y-4">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-red-50 text-red-600 flex items-center justify-center font-extrabold text-xl">!</div>
                <div class="max-w-xl mx-auto space-y-1.5">
                    <h4 class="text-base font-extrabold text-red-800">Gagal Menghapus Background Logo</h4>
                    <p id="ai-logo-err-msg" class="text-xs sm:text-sm text-slate-600 leading-relaxed"></p>
                    <p class="text-[11px] text-slate-500">Logo aktif saat ini tidak diubah.</p>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-2.5 pt-2">
                    <button type="button" id="ai-logo-err-reupload" class="px-4 py-2 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer transition">
                        Upload Ulang
                    </button>
                    <button type="button" id="ai-logo-err-cancel" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold cursor-pointer transition">
                        Batalkan
                    </button>
                </div>
            </div>

            {{-- State 3: Comparison Previews --}}
            <div id="ai-logo-ready" class="hidden space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 bg-white rounded-xl border border-[#008035]/15 px-4 py-2.5 text-xs">
                    <span id="ai-logo-method-badge" class="font-bold text-[#008035]">PNG Transparan Siap Digunakan</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FEC700] text-[#052E16] text-[10px] font-extrabold uppercase tracking-wider">Sinkron Global Semua Role</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- 1. Logo Asli --}}
                    <div class="bg-white rounded-xl border border-slate-200 p-3.5 space-y-2">
                        <p class="text-xs font-extrabold text-slate-700">1. Preview Logo Asli</p>
                        <div class="h-36 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center p-4">
                            <img id="ai-logo-prev-orig" src="" alt="Logo Asli" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>

                    {{-- 2. Setelah Background Dihapus --}}
                    <div class="bg-white rounded-xl border-2 border-[#008035] p-3.5 space-y-2">
                        <p class="text-xs font-extrabold text-[#008035]">2. Setelah Background Dihapus (PNG)</p>
                        <div class="h-36 rounded-lg border border-slate-200 flex items-center justify-center p-4 ai-checkerboard">
                            <img id="ai-logo-prev-clean" src="" alt="Logo Tanpa Background" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>

                    {{-- 3. Preview pada Background Terang --}}
                    <div class="bg-white rounded-xl border border-slate-200 p-3.5 space-y-2">
                        <p class="text-xs font-extrabold text-slate-700">3. Preview pada Background Terang (Header/Login)</p>
                        <div class="h-28 rounded-lg bg-white border border-slate-200 flex items-center justify-center gap-3 px-4">
                            <img id="ai-logo-prev-light" src="" alt="Logo Background Terang" class="w-12 h-12 object-contain">
                            <div class="text-left leading-tight">
                                <span class="block text-sm font-extrabold text-[#008035]">{{ $portal->nama_desa ?? 'Desa Karombo' }}</span>
                                <span class="block text-[11px] text-slate-500">Header &amp; Halaman Login</span>
                            </div>
                        </div>
                    </div>

                    {{-- 4. Preview pada Background Gelap --}}
                    <div class="bg-white rounded-xl border border-slate-200 p-3.5 space-y-2">
                        <p class="text-xs font-extrabold text-slate-700">4. Preview pada Background Gelap (Navbar/Sidebar)</p>
                        <div class="h-28 rounded-lg bg-[#005A24] border border-[#008035] flex items-center justify-center gap-3 px-4">
                            <img id="ai-logo-prev-dark" src="" alt="Logo Background Gelap" class="w-12 h-12 object-contain">
                            <div class="text-left leading-tight">
                                <span class="block text-sm font-extrabold text-white">{{ $portal->nama_desa ?? 'Desa Karombo' }}</span>
                                <span class="block text-[11px] text-[#FEC700]">Portal Publik &amp; Sidebar Role</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer Actions --}}
        <div id="ai-logo-footer" class="hidden px-5 py-3.5 bg-white border-t border-slate-200 flex flex-wrap items-center justify-between gap-2.5 shrink-0">
            <button type="button" id="ai-logo-btn-reupload" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer transition">
                Upload Ulang
            </button>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="ai-logo-btn-cancel" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer transition">
                    Batalkan
                </button>
                <button type="button" id="ai-logo-btn-use-original" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 text-xs font-bold text-slate-700 cursor-pointer transition">
                    Pertahankan Logo Asli
                </button>
                <button type="button" id="ai-logo-btn-apply" class="px-5 py-2 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold cursor-pointer shadow-xs transition">
                    Gunakan Logo
                </button>
            </div>
        </div>
    </div>
</div>
