{{-- Modal AI Automatic Background Removal & Half-Body Portrait Studio --}}
<div id="ai-portrait-modal"
     class="hidden fixed inset-0 z-[165] bg-black/65 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6"
     role="dialog"
     aria-modal="true"
     aria-labelledby="ai-portrait-title">
    <div class="relative w-full max-w-5xl max-h-[92vh] bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden">
        {{-- Modal Header --}}
        <div class="px-5 py-3.5 bg-[#005A24] text-white flex items-center justify-between gap-3 shrink-0 border-b border-[#FEC700]/30">
            <div class="min-w-0">
                <p class="text-[10px] font-extrabold uppercase tracking-widest text-[#FEC700]">AI Portrait Studio — Foto Kepala Desa</p>
                <h3 id="ai-portrait-title" class="text-sm sm:text-base font-extrabold truncate">Penghapusan Background &amp; Half Body Portrait Otomatis</h3>
            </div>
            <button type="button" id="ai-portrait-close" aria-label="Tutup studio foto"
                    class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer font-bold">&times;</button>
        </div>

        {{-- Modal Body --}}
        <div class="flex-1 overflow-y-auto p-4 sm:p-6 bg-[#F6FBF7] space-y-5">

            {{-- State 1: AI Processing Progress --}}
            <div id="ai-state-loading" class="bg-white rounded-2xl border border-[#008035]/15 p-8 text-center space-y-4">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-[#E3EFE6] text-[#008035] flex items-center justify-center">
                    <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </div>
                <div>
                    <p id="ai-progress-label" class="text-sm font-extrabold text-[#008035]">Menyiapkan AI Background Removal...</p>
                    <p class="text-xs text-slate-500 mt-1">Mohon tunggu, sistem sedang mendeteksi subjek &amp; memisahkan background menjadi PNG transparan.</p>
                </div>
                <div class="max-w-md mx-auto h-2.5 rounded-full bg-slate-200 overflow-hidden">
                    <div id="ai-progress-bar" class="h-full bg-[#008035] transition-all duration-200 rounded-full" style="width: 12%"></div>
                </div>
                <p id="ai-progress-pct" class="text-xs font-mono font-bold text-[#006B2C] tabular-nums">12%</p>
            </div>

            {{-- State 2: AI Error Recovery --}}
            <div id="ai-state-error" class="hidden bg-white rounded-2xl border border-red-200 p-6 sm:p-8 text-center space-y-4">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-red-50 text-red-600 flex items-center justify-center font-extrabold text-xl">!</div>
                <div class="max-w-xl mx-auto space-y-1.5">
                    <h4 class="text-base font-extrabold text-red-800">Pemrosesan AI Tidak Dapat Diselesaikan</h4>
                    <p id="ai-error-message" class="text-xs sm:text-sm text-slate-600 leading-relaxed"></p>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-2.5 pt-2">
                    <button type="button" id="ai-err-reupload" class="px-4 py-2 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer transition">
                        Upload Ulang
                    </button>
                    <button type="button" id="ai-err-use-original" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold cursor-pointer transition">
                        Gunakan Foto Asli
                    </button>
                    <button type="button" id="ai-err-cancel" class="px-4 py-2 rounded-xl text-slate-500 hover:text-slate-800 text-xs font-semibold cursor-pointer">
                        Batalkan
                    </button>
                </div>
            </div>

            {{-- State 3: 3-Stage Comparison & Crop Adjust --}}
            <div id="ai-state-ready" class="hidden space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2 bg-white rounded-xl border border-[#008035]/15 px-4 py-3">
                    <div class="flex items-center gap-2 text-xs font-bold text-[#008035]">
                        <span class="w-2 h-2 rounded-full bg-[#FEC700]"></span>
                        <span id="ai-classification-badge">Deteksi Komposisi Otomatis</span>
                    </div>
                    <span id="ai-transparency-badge" class="px-2.5 py-0.5 rounded-full bg-[#E3EFE6] text-[#008035] text-[11px] font-bold">PNG Transparan</span>
                </div>

                {{-- 3-Step Visual Preview Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- 1. Foto Asli --}}
                    <div class="bg-white rounded-xl border border-slate-200 p-3 flex flex-col">
                        <p class="text-xs font-extrabold text-slate-700 mb-2">1. Foto Asli Diunggah</p>
                        <div class="aspect-[4/5] rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                            <img id="ai-prev-original" src="" alt="Foto Asli" class="w-full h-full object-contain">
                        </div>
                    </div>

                    {{-- 2. Setelah Background Dihapus --}}
                    <div class="bg-white rounded-xl border border-slate-200 p-3 flex flex-col">
                        <p class="text-xs font-extrabold text-[#008035] mb-2">2. Background Dihapus (PNG)</p>
                        <div class="aspect-[4/5] rounded-lg border border-slate-200 overflow-hidden flex items-center justify-center ai-checkerboard">
                            <img id="ai-prev-bgremoved" src="" alt="Hasil Tanpa Background" class="w-full h-full object-contain">
                        </div>
                    </div>

                    {{-- 3. Hasil Akhir Half Body Portrait --}}
                    <div class="bg-white rounded-xl border-2 border-[#008035] p-3 flex flex-col shadow-sm">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <p class="text-xs font-extrabold text-[#008035]">3. Hasil Half-Body (4:5)</p>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-[#FEC700] text-[#052E16]">Siap Portal</span>
                        </div>
                        <div id="ai-crop-preview-box" class="aspect-[4/5] rounded-lg border border-slate-200 overflow-hidden flex items-center justify-center ai-checkerboard select-none cursor-grab active:cursor-grabbing" title="Seret untuk menggeser posisi saat mode Sesuaikan Crop aktif">
                            <img id="ai-prev-cropped" src="" alt="Hasil Half Body Portrait" class="w-full h-full object-contain pointer-events-none">
                        </div>
                    </div>
                </div>

                {{-- Interactive Sesuaikan Crop Controls --}}
                <div id="ai-crop-panel" class="hidden bg-white rounded-xl border border-[#FEC700] p-4 space-y-3 shadow-xs">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-extrabold text-[#008035]">Penyesuaian Framing Half-Body (Tepi kepala &amp; bahu tetap terjaga)</p>
                        <button type="button" id="ai-crop-reset" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 cursor-pointer">
                            Reset Otomatis
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <label class="block space-y-1">
                            <span class="font-bold text-slate-700 flex justify-between"><span>Zoom</span><span id="ai-val-zoom" class="font-mono text-[#008035]">1.00x</span></span>
                            <input type="range" id="ai-range-zoom" min="0.65" max="2.2" step="0.02" value="1" class="w-full accent-[#008035]">
                        </label>
                        <label class="block space-y-1">
                            <span class="font-bold text-slate-700 flex justify-between"><span>Geser Horizontal</span><span id="ai-val-panx" class="font-mono text-[#008035]">0</span></span>
                            <input type="range" id="ai-range-panx" min="-1" max="1" step="0.02" value="0" class="w-full accent-[#008035]">
                        </label>
                        <label class="block space-y-1">
                            <span class="font-bold text-slate-700 flex justify-between"><span>Geser Vertikal</span><span id="ai-val-pany" class="font-mono text-[#008035]">0</span></span>
                            <input type="range" id="ai-range-pany" min="-1" max="1" step="0.02" value="0" class="w-full accent-[#008035]">
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Action Footer --}}
        <div id="ai-modal-footer" class="hidden px-5 py-3.5 bg-white border-t border-slate-200 flex flex-wrap items-center justify-between gap-2.5 shrink-0">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="ai-btn-reupload" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer transition">
                    Upload Ulang
                </button>
                <button type="button" id="ai-btn-adjust" class="px-3.5 py-2 rounded-xl border border-[#008035]/30 bg-[#F6FBF7] hover:bg-[#E3EFE6] text-xs font-bold text-[#008035] cursor-pointer transition">
                    Sesuaikan Crop
                </button>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="ai-btn-cancel" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer transition">
                    Batalkan
                </button>
                <button type="button" id="ai-btn-use-original" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 text-xs font-bold text-slate-700 cursor-pointer transition">
                    Pertahankan Asli
                </button>
                <button type="button" id="ai-btn-use-nocrop" class="px-3.5 py-2 rounded-xl border border-[#008035]/30 bg-[#F6FBF7] hover:bg-[#E3EFE6] text-xs font-bold text-[#008035] cursor-pointer transition">
                    Tanpa Crop (Hapus BG Saja)
                </button>
                <button type="button" id="ai-btn-apply" class="px-5 py-2 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold cursor-pointer shadow-xs transition">
                    Gunakan Hasil Crop
                </button>
            </div>
        </div>
    </div>
</div>
