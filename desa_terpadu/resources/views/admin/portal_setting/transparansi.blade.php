@php
    $apbdesCount = count($indeksDesa['apbdes_per_tahun'] ?? []);
    $apbdesRecords = $apbdesRecords ?? collect();
    $selectedYear = (int) ($indeksDesa['apbdes']['tahun'] ?? date('Y'));
@endphp

<x-operator-visual-editor
    title="Transparansi Desa"
    :portal="$portal"
    :publicUrl="route('portal.transparansi')"
    :totalCount="$apbdesCount + 4"
    :publishedCount="$apbdesCount"
    addLabel="✎ Edit Indeks &amp; Stunting/Bansos"
    addOnclick="openIndeksDrawer('stunting')">

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="rounded-xl bg-[#008035] text-white px-4 py-3 text-xs sm:text-sm font-semibold shadow-sm flex items-center justify-between gap-3">
                <span>{{ session('success') }}</span>
                <a href="{{ route('portal.transparansi') }}" target="_blank" class="px-2.5 py-1 rounded bg-[#FEC700] text-[#052E16] text-xs font-extrabold hover:bg-[#FFD426] shrink-0">Lihat /transparansi ↗</a>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="rounded-xl bg-red-600 text-white px-4 py-3 text-xs sm:text-sm font-semibold shadow-sm">
                {{ $errors->first() }}
            </div>
        </div>
    @endif

    {{-- Kanvas Transparansi Publik dengan Kontrol Visual Editor --}}
    @include('partials._transparansi_body', ['inEditor' => true])

    {{-- Footer Publik --}}
    @include('partials.portal-footer')

    <x-slot:drawers>
        {{-- Slide-Over Drawer: Edit Stunting, Bansos, IDM & SDGs --}}
        @if(isset($indeksStat))
            <div id="indeks-drawer" data-drawer-display="flex"
                 style="display:none;position:fixed;inset:0;z-index:160;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;">
                <div class="w-full max-w-xl h-screen bg-white shadow-2xl flex flex-col overflow-hidden">
                    <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0">
                        <div>
                            <h3 class="font-extrabold text-sm sm:text-base">Edit Agregat Transparansi &amp; Indeks Desa ({{ $indeksStat->tahun }})</h3>
                            <p class="text-[11px] text-white/80">Penduduk dihitung otomatis dari database; Stunting, Bansos, IDM &amp; SDGs diatur di sini.</p>
                        </div>
                        <button type="button" onclick="window.closeSideDrawer('indeks-drawer')"
                                class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center font-bold cursor-pointer">
                            &times;
                        </button>
                    </div>

                    <form method="POST" action="{{ route('admin.portal_setting.indeks.update') }}" class="flex-1 overflow-y-auto p-5 space-y-5 bg-[#F6FBF7]">
                        @csrf @method('PATCH')
                        <input type="hidden" name="_redirect_to" value="{{ route('admin.portal_setting.transparansi', ['tahun' => $selectedYear]) }}">

                        {{-- 03. Stunting --}}
                        <div id="indeks-sec-stunting" class="rounded-xl bg-white p-4 border border-slate-200 space-y-3 transition">
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#006B2C]">03 &middot; Pemantauan Stunting Balita</p>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="f-label">Total Balita</label>
                                    <input type="number" name="stunting_balita" min="0" required value="{{ old('stunting_balita', $indeksStat->stunting_balita) }}" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Kasus Stunting</label>
                                    <input type="number" name="stunting_kasus" min="0" required value="{{ old('stunting_kasus', $indeksStat->stunting_kasus) }}" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Cakupan PMT (%)</label>
                                    <input type="number" name="stunting_cakupan_gizi" min="0" max="100" required value="{{ old('stunting_cakupan_gizi', $indeksStat->stunting_cakupan_gizi) }}" class="f-input">
                                </div>
                            </div>
                        </div>

                        {{-- 04. Bansos --}}
                        <div id="indeks-sec-bansos" class="rounded-xl bg-white p-4 border border-slate-200 space-y-3 transition">
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#006B2C]">04 &middot; Penyaluran Bantuan Sosial</p>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="f-label">BLT Dana Desa (KPM)</label>
                                    <input type="number" name="bansos_blt_dd" min="0" required value="{{ old('bansos_blt_dd', $indeksStat->bansos_blt_dd) }}" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">PKH / BPNT (KPM)</label>
                                    <input type="number" name="bansos_pkh_bpnt" min="0" required value="{{ old('bansos_pkh_bpnt', $indeksStat->bansos_pkh_bpnt) }}" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Persen Tersalur (%)</label>
                                    <input type="number" name="bansos_tersalur" min="0" max="100" required value="{{ old('bansos_tersalur', $indeksStat->bansos_tersalur) }}" class="f-input">
                                </div>
                            </div>
                        </div>

                        {{-- 05. IDM --}}
                        <div id="indeks-sec-idm" class="rounded-xl bg-white p-4 border border-slate-200 space-y-3 transition">
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#006B2C]">05 &middot; Indeks Desa Membangun (IDM)</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="f-label">Skor IDM</label>
                                    <input type="number" name="idm_skor" step="0.0001" min="0" max="1" required value="{{ old('idm_skor', $indeksStat->idm_skor) }}" class="f-input">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="f-label">Status Kemajuan Desa</label>
                                    <input type="text" name="idm_status" required value="{{ old('idm_status', $indeksStat->idm_status) }}" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Skor IKS</label>
                                    <input type="number" name="idm_iks" step="0.01" min="0" max="1" required value="{{ old('idm_iks', $indeksStat->idm_iks) }}" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Skor IKE</label>
                                    <input type="number" name="idm_ike" step="0.01" min="0" max="1" required value="{{ old('idm_ike', $indeksStat->idm_ike) }}" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Skor IKL</label>
                                    <input type="number" name="idm_ikl" step="0.01" min="0" max="1" required value="{{ old('idm_ikl', $indeksStat->idm_ikl) }}" class="f-input">
                                </div>
                            </div>
                        </div>

                        {{-- 06. SDGs Desa --}}
                        <div id="indeks-sec-sdgs" class="rounded-xl bg-white p-4 border border-slate-200 space-y-3 transition">
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#006B2C]">06 &middot; SDGs Desa</p>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="f-label">Skor SDGs</label>
                                    <input type="number" name="sdgs_skor" step="0.1" min="0" max="100" required value="{{ old('sdgs_skor', $indeksStat->sdgs_skor) }}" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Target Tercapai</label>
                                    <input type="number" name="sdgs_target_tercapai" min="0" max="18" required value="{{ old('sdgs_target_tercapai', $indeksStat->sdgs_target_tercapai) }}" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Total Tujuan</label>
                                    <input type="number" name="sdgs_total_target" min="1" max="18" required value="{{ old('sdgs_total_target', $indeksStat->sdgs_total_target) }}" class="f-input">
                                </div>
                                <div class="col-span-3">
                                    <label class="f-label">Prioritas Utama</label>
                                    <input type="text" name="sdgs_prioritas" value="{{ old('sdgs_prioritas', $indeksStat->sdgs_prioritas) }}" class="f-input">
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
                            <button type="button" onclick="window.closeSideDrawer('indeks-drawer')"
                                    class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer shadow-xs">
                                Simpan Data Indeks
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Slide-Over Drawer: Kelola APBDes Per Tahun --}}
        <div id="apbdes-drawer" data-drawer-display="flex"
             style="display:none;position:fixed;inset:0;z-index:160;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;">
            <div class="w-full max-w-2xl h-screen bg-white shadow-2xl flex flex-col overflow-hidden">
                <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0">
                    <div>
                        <h3 id="apbdes-drawer-title" class="font-extrabold text-sm sm:text-base">Kelola APBDes Desa Per Tahun</h3>
                        <p class="text-[11px] text-white/80">Tambahkan atau ubah rincian pagu &amp; realisasi anggaran per tahun.</p>
                    </div>
                    <button type="button" onclick="window.closeSideDrawer('apbdes-drawer')"
                            class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center font-bold cursor-pointer">
                        &times;
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-5 space-y-5 bg-[#F6FBF7]">
                    <form id="apbdes-drawer-form" method="POST" action="{{ route('admin.portal_setting.apbdes.store') }}" class="rounded-xl bg-white p-4 border border-slate-200 space-y-3">
                        @csrf
                        <input type="hidden" name="_method" id="apbdes-drawer-method" value="POST">

                        <div class="flex items-center justify-between">
                            <p id="apbdes-form-heading" class="text-xs font-extrabold text-[#008035] uppercase tracking-wider">+ Tambah Pos Anggaran APBDes</p>
                            <button type="button" onclick="resetApbdesForm()" class="text-[11px] font-bold text-[#006B2C] hover:underline cursor-pointer">Reset Form</button>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-3">
                            <div>
                                <label class="f-label">Tahun Anggaran *</label>
                                <input type="number" name="tahun" id="apbdes-tahun" min="2000" max="2100" required value="{{ $selectedYear }}" class="f-input">
                            </div>
                            <div>
                                <label class="f-label">Kode Rekening *</label>
                                <input type="text" name="kode_rekening" id="apbdes-kode" required placeholder="4.1.1.01" class="f-input">
                            </div>
                            <div>
                                <label class="f-label">Sumber Dana *</label>
                                <select name="sumber_dana" id="apbdes-sumber" required class="f-input">
                                    <option value="DD">Dana Desa (APBN)</option>
                                    <option value="ADD">Alokasi Dana Desa (ADD)</option>
                                    <option value="PADes">Pendapatan Asli Desa</option>
                                    <option value="BUMDes">Hasil Usaha BUMDes</option>
                                    <option value="Bantuan">Bantuan Keuangan</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label class="f-label">Bidang Belanja *</label>
                                <input type="text" name="bidang" id="apbdes-bidang" required placeholder="Pembangunan Infrastruktur Desa" class="f-input">
                            </div>
                            <div>
                                <label class="f-label">Nama Kegiatan *</label>
                                <input type="text" name="nama_kegiatan" id="apbdes-kegiatan" required placeholder="Pengerasan Jalan Usaha Tani" class="f-input">
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-3">
                            <div>
                                <label class="f-label">Pagu Anggaran (Rp) *</label>
                                <input type="number" name="pagu_anggaran" id="apbdes-pagu" min="0" step="1000" required placeholder="150000000" class="f-input">
                            </div>
                            <div>
                                <label class="f-label">Realisasi (Rp) *</label>
                                <input type="number" name="realisasi_anggaran" id="apbdes-realisasi" min="0" step="1000" required placeholder="120000000" class="f-input">
                            </div>
                            <div>
                                <label class="f-label">Status *</label>
                                <select name="status" id="apbdes-status" required class="f-input">
                                    <option value="aktif">Aktif</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="revisi">Revisi</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="f-label">Keterangan (Opsional)</label>
                            <textarea name="keterangan" id="apbdes-keterangan" rows="2" class="f-input"></textarea>
                        </div>

                        <div class="flex justify-end gap-2 pt-1">
                            <button type="submit" class="px-5 py-2 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer shadow-xs">
                                Simpan Pos APBDes
                            </button>
                        </div>
                    </form>

                    {{-- Daftar Pos APBDes Tersimpan di Database --}}
                    <div class="rounded-xl bg-white p-4 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-extrabold text-[#008035] uppercase tracking-wider">Data APBDes Tersimpan di Database ({{ $apbdesRecords->count() }})</p>
                        </div>

                        @if($apbdesRecords->isEmpty())
                            <p class="text-xs text-slate-500 leading-relaxed bg-[#F6FBF7] border border-slate-200/80 rounded-lg p-3">
                                Belum ada pos anggaran APBDes tersimpan di database. Saat ini grafik transparansi menampilkan data referensi per tahun (<code class="font-mono">2026, 2025, 2024</code>). Tambahkan pos melalui form di atas untuk menggunakan data APBDes database pada tahun terkait.
                            </p>
                        @else
                            <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                                @foreach($apbdesRecords as $rec)
                                    @php
                                        $recPayload = $rec->only(['id', 'tahun', 'kode_rekening', 'bidang', 'sumber_dana', 'nama_kegiatan', 'pagu_anggaran', 'realisasi_anggaran', 'status', 'keterangan']);
                                    @endphp
                                    <div class="p-3 rounded-lg bg-[#F6FBF7] border border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="px-2 py-0.5 rounded bg-[#008035] text-[#FEC700] font-mono text-[10px] font-bold">{{ $rec->tahun }}</span>
                                                <span class="font-mono text-[10px] text-slate-500">{{ $rec->kode_rekening }}</span>
                                                <span class="font-bold text-[#008035]">{{ $rec->nama_kegiatan }}</span>
                                            </div>
                                            <p class="text-[11px] text-slate-600 mt-0.5">
                                                {{ $rec->bidang }} &middot; {{ $rec->sumber_dana }} &middot;
                                                Pagu <strong class="font-mono">Rp {{ number_format((float) $rec->pagu_anggaran, 0, ',', '.') }}</strong>
                                                (Realisasi Rp {{ number_format((float) $rec->realisasi_anggaran, 0, ',', '.') }})
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <button type="button"
                                                    onclick='editApbdesRecord(@json($recPayload), @json(route("admin.portal_setting.apbdes.update", $rec->id)))'
                                                    class="px-2.5 py-1 rounded bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-[11px] font-extrabold cursor-pointer">
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.portal_setting.apbdes.destroy', $rec->id) }}" onsubmit="return confirm('Hapus pos anggaran ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </x-slot:drawers>

    @push('dw_scripts')
    <script>
        function openIndeksDrawer(sectionKey) {
            const drawer = document.getElementById('indeks-drawer');
            if (!drawer || !window.openSideDrawer) return;
            window.openSideDrawer(drawer);

            ['stunting', 'bansos', 'idm', 'sdgs'].forEach((k) => {
                const el = document.getElementById(`indeks-sec-${k}`);
                if (!el) return;
                const active = k === sectionKey;
                el.classList.toggle('ring-2', active);
                el.classList.toggle('ring-[#008035]', active);
                if (active) {
                    setTimeout(() => el.scrollIntoView({ behavior: 'smooth', block: 'center' }), 80);
                }
            });
        }

        function resetApbdesForm() {
            const form = document.getElementById('apbdes-drawer-form');
            const method = document.getElementById('apbdes-drawer-method');
            const heading = document.getElementById('apbdes-form-heading');
            if (!form) return;
            form.action = @json(route('admin.portal_setting.apbdes.store'));
            if (method) method.value = 'POST';
            if (heading) heading.textContent = '+ Tambah Pos Anggaran APBDes';
            document.getElementById('apbdes-tahun').value = @json($selectedYear);
            document.getElementById('apbdes-kode').value = '';
            document.getElementById('apbdes-sumber').value = 'DD';
            document.getElementById('apbdes-bidang').value = '';
            document.getElementById('apbdes-kegiatan').value = '';
            document.getElementById('apbdes-pagu').value = '';
            document.getElementById('apbdes-realisasi').value = '';
            document.getElementById('apbdes-status').value = 'aktif';
            document.getElementById('apbdes-keterangan').value = '';
        }

        function editApbdesRecord(rec, updateUrl) {
            const form = document.getElementById('apbdes-drawer-form');
            const method = document.getElementById('apbdes-drawer-method');
            const heading = document.getElementById('apbdes-form-heading');
            if (!form) return;
            form.action = updateUrl;
            if (method) method.value = 'PATCH';
            if (heading) heading.textContent = `✎ Edit Pos APBDes: ${rec.kode_rekening || ''}`;
            document.getElementById('apbdes-tahun').value = rec.tahun || @json($selectedYear);
            document.getElementById('apbdes-kode').value = rec.kode_rekening || '';
            document.getElementById('apbdes-sumber').value = rec.sumber_dana || 'DD';
            document.getElementById('apbdes-bidang').value = rec.bidang || '';
            document.getElementById('apbdes-kegiatan').value = rec.nama_kegiatan || '';
            document.getElementById('apbdes-pagu').value = rec.pagu_anggaran ?? 0;
            document.getElementById('apbdes-realisasi').value = rec.realisasi_anggaran ?? 0;
            document.getElementById('apbdes-status').value = rec.status || 'aktif';
            document.getElementById('apbdes-keterangan').value = rec.keterangan || '';
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function openApbdesDrawer() {
            const drawer = document.getElementById('apbdes-drawer');
            if (!drawer || !window.openSideDrawer) return;
            resetApbdesForm();
            window.openSideDrawer(drawer);
        }
    </script>
    @endpush
</x-operator-visual-editor>
