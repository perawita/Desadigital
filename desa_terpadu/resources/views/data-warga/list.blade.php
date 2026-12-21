@php
    $wargaRoutePrefix = $wargaRoutePrefix ?? 'admin.warga';
    $isReadOnly = $isReadOnly ?? false;
    $canWargaCreate = $canWargaCreate ?? !$isReadOnly;
    $canWargaEdit = $canWargaEdit ?? !$isReadOnly;
    $canWargaDelete = $canWargaDelete ?? !$isReadOnly;
    $canWargaPindah = $canWargaPindah ?? !$isReadOnly;
    $canWargaExport = $canWargaExport ?? true;
    $hasAnyRowAction = !$isReadOnly && ($canWargaEdit || $canWargaPindah || $canWargaDelete);
@endphp

<x-app-layout>
    <x-slot name="header">Data Penduduk Database</x-slot>
    @include('data-warga.partials.assets', ['liveCheckUrl' => route($wargaRoutePrefix . '.list')])

    <div class="space-y-6">
        {{-- Header Card (Harmonized with Karombo Banner) --}}
        <div class="g-card">
            <div class="g-card-header">
                <div>
                    <h3>Data Penduduk &amp; Statistik Database</h3>
                    <p>{{ $isReadOnly ? 'Lihat data warga, status kependudukan (Aktif/Pindah), deteksi duplikat, filter tingkat lanjut, serta ekspor Excel' : 'Kelola data warga, status kependudukan (Aktif/Pindah), anti-duplikat, serta filter tingkat lanjut' }}</p>
                </div>
                @if($canWargaCreate || $canWargaDelete)
                    <div class="flex flex-wrap items-center gap-2">
                        @if($canWargaCreate)
                            <label for="ktp-kk-upload-input" onclick="window.forceOpenSideDrawer('addFormPanel')" class="btn btn-primary cursor-pointer" title="Upload Foto atau PDF KTP/KK untuk mengisi form otomatis">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Scan KTP / KK
                            </label>
                            <button type="button" onclick="openImportExcelDrawer()" class="btn" style="background:rgba(255,255,255,.16);color:#fff;border:1px solid rgba(255,255,255,.32)" title="Import data warga massal dari file Excel (.xlsx / .xls)">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Import Excel
                            </button>
                            <button type="button" onclick="window.toggleAddResidentDrawer()" class="btn btn-yellow" title="Buka form tambah warga secara manual">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Data Baru
                            </button>
                        @endif
                        @if($canWargaDelete)
                            <a href="{{ route($wargaRoutePrefix . '.list', ['action' => 'delete_all', 'confirm' => 'yes']) }}" onclick="return confirmDeleteAll();" class="btn btn-danger">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus Semua
                            </a>
                        @endif
                    </div>
                @endif
            </div>
            @if($canWargaCreate)
            <div class="px-5 py-2.5 bg-emerald-50 border-t border-emerald-200 flex flex-wrap items-center gap-x-6 gap-y-1.5 text-[11px] text-slate-700">
                <span class="inline-flex items-center gap-1.5"><strong class="text-emerald-900">Scan KTP / KK:</strong> Upload foto/PDF untuk isi kolom otomatis &amp; koreksi</span>
                <span class="inline-flex items-center gap-1.5"><strong class="text-emerald-900">Import Excel:</strong> Unggah file <code class="px-1.5 py-0.5 rounded bg-white border border-emerald-200 text-emerald-800 font-semibold">.xlsx/.xls</code> untuk impor massal</span>
                <span class="inline-flex items-center gap-1.5"><strong class="text-emerald-900">Tambah / Edit:</strong> Semua form terbuka di panel samping (Side Drawer)</span>
            </div>
            @endif
        </div>

        {{-- Alerts (Red / Yellow / Green) --}}
        @if (session('dw_error'))
            <div class="alert alert-danger fade-in flex items-start justify-between gap-3 p-4 rounded-xl">
                <div class="flex items-start gap-2.5">
                    <svg class="w-5 h-5 text-rose-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div class="text-xs font-semibold leading-relaxed">{!! session('dw_error') !!}</div>
                </div>
                <button type="button" onclick="this.closest('.alert').remove()" class="text-slate-400 hover:text-slate-700 text-sm font-black p-0.5 rounded transition-colors shrink-0">✕</button>
            </div>
            <script>document.addEventListener('DOMContentLoaded', function() { if (typeof AppToast !== 'undefined') AppToast.show(@json(session('dw_error')), 'red', 7000); });</script>
        @endif
        @if (session('dw_warning'))
            <div class="alert bg-amber-50 border border-amber-300 text-amber-950 fade-in flex items-start justify-between gap-3 p-4 rounded-xl">
                <div class="flex items-start gap-2.5">
                    <svg class="w-5 h-5 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <div class="text-xs font-semibold leading-relaxed">{!! session('dw_warning') !!}</div>
                </div>
                <button type="button" onclick="this.closest('.alert').remove()" class="text-slate-400 hover:text-slate-700 text-sm font-black p-0.5 rounded transition-colors shrink-0">✕</button>
            </div>
            <script>document.addEventListener('DOMContentLoaded', function() { if (typeof AppToast !== 'undefined') AppToast.show(@json(session('dw_warning')), 'yellow', 7000); });</script>
        @endif
        @if (session('dw_success'))
            <div class="alert alert-success fade-in flex items-start justify-between gap-3 p-4 rounded-xl">
                <div class="flex items-start gap-2.5">
                    <svg class="w-5 h-5 text-emerald-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <div class="text-xs font-semibold leading-relaxed">{!! session('dw_success') !!}</div>
                </div>
                <button type="button" onclick="this.closest('.alert').remove()" class="text-slate-400 hover:text-slate-700 text-sm font-black p-0.5 rounded transition-colors shrink-0">✕</button>
            </div>
            <script>document.addEventListener('DOMContentLoaded', function() { if (typeof AppToast !== 'undefined') AppToast.show(@json(session('dw_success')), 'green', 7000); });</script>
        @endif

        {{-- STATS SUMMARY CARDS --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon-blue">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <p class="stat-title">Total Penduduk &amp; KK</p>
                    <p class="stat-value">{{ number_format($overallStats['total_record']) }} <span class="text-xs font-normal text-slate-500">Jiwa</span></p>
                    <p class="text-xs text-slate-500">{{ number_format($overallStats['total_kk']) }} No. Keluarga (KK)</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-purple">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div>
                    <p class="stat-title">Jenis Kelamin</p>
                    <div class="text-xs font-medium text-slate-700 mt-1 space-y-0.5">
                        <p><span class="font-bold text-blue-600">{{ number_format($overallStats['total_laki']) }}</span> Laki-laki</p>
                        <p><span class="font-bold text-pink-600">{{ number_format($overallStats['total_perempuan']) }}</span> Perempuan</p>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-emerald">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div>
                    <p class="stat-title">Cakupan Wilayah</p>
                    <p class="text-sm font-bold text-slate-800 mt-1">Desa Terpadu</p>
                    <p class="text-xs text-slate-500">Data Kependudukan &amp; Surat</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-amber">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                </div>
                <div>
                    <p class="stat-title">Hasil Pencarian</p>
                    <p class="stat-value">{{ number_format($totalRows) }} <span class="text-xs font-normal text-slate-500">Record</span></p>
                    <p class="text-xs text-slate-500">Dari total {{ number_format($overallStats['total_record']) }} data</p>
                </div>
            </div>
        </div>

        {{-- ADVANCED FILTER & SEARCH PANEL --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <form method="GET" action="{{ route($wargaRoutePrefix . '.list') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                    <div class="lg:col-span-2 form-group">
                        <label class="form-label">Pencarian Universal</label>
                        <input type="text" name="q" value="{{ $filters['search'] }}" placeholder="Nama, NIK, No KK..." class="form-control px-3.5">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="filter_jenis_kelamin" class="form-select">
                            <option value="">-- Semua --</option>
                            @foreach ($listJenisKelamin as $jk)
                                <option value="{{ $jk }}" {{ $filters['jenis_kelamin'] === $jk ? 'selected' : '' }}>{{ $jk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Dusun</label>
                        <select name="filter_dusun" class="form-select">
                            <option value="">-- Semua --</option>
                            @foreach ($listDusun as $dsn)
                                <option value="{{ $dsn }}" {{ $filters['dusun'] === $dsn ? 'selected' : '' }}>{{ $dsn }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Desa</label>
                        <select name="filter_desa" class="form-select">
                            <option value="">-- Semua --</option>
                            @foreach ($listDesa as $ds)
                                <option value="{{ $ds }}" {{ $filters['desa'] === $ds ? 'selected' : '' }}>{{ $ds }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pekerjaan</label>
                        <select name="filter_pekerjaan" class="form-select">
                            <option value="">-- Semua --</option>
                            @foreach ($listPekerjaan as $pkj)
                                <option value="{{ $pkj }}" {{ $filters['pekerjaan'] === $pkj ? 'selected' : '' }}>{{ $pkj }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-3 border-t border-slate-100">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="submit" class="btn btn-primary text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                            Terapkan Filter
                        </button>
                        @if (!empty($filters['search']) || !empty($filters['jenis_kelamin']) || !empty($filters['dusun']) || !empty($filters['desa']) || !empty($filters['pekerjaan']) || !empty($filters['only_duplicates']) || !empty($filters['status_warga']))
                            <a href="{{ route($wargaRoutePrefix . '.list') }}" class="btn btn-secondary text-xs">Reset Filter</a>
                        @endif

                        @php
                            $isOnlyDup = !empty($filters['only_duplicates']);
                            $dupQuery = request()->query();
                            if ($isOnlyDup) {
                                unset($dupQuery['filter_duplicate'], $dupQuery['page']);
                                $dupBtnClass = 'bg-rose-600 text-white font-black border-rose-700 shadow-md';
                                $dupBtnLabel = '✓ Menampilkan Hanya Data Duplikat (Reset Filter)';
                            } else {
                                $dupQuery['filter_duplicate'] = '1';
                                $dupQuery['page'] = 1;
                                $dupBtnClass = 'bg-amber-100 hover:bg-amber-200 text-amber-950 border-amber-300 font-extrabold';
                                $dupBtnLabel = '⚠️ Filter Data Duplikat Saja';
                            }
                            $dupFilterUrl = route($wargaRoutePrefix . '.list', $dupQuery);
                        @endphp
                        <a href="{{ $dupFilterUrl }}" class="btn text-xs py-1.5 px-3 rounded-lg border transition-all flex items-center gap-1.5 {{ $dupBtnClass }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            {{ $dupBtnLabel }}
                        </a>
                    </div>
                    @if($canWargaExport)
                        <div class="flex flex-wrap items-center gap-3">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-slate-100 px-3 py-2 rounded-lg border border-slate-200 cursor-pointer transition-colors shadow-2xs">
                                <input type="checkbox" id="chk_export_highlight" name="highlight_duplicates" value="1" {{ $highlightDuplicates ? 'checked' : '' }} onchange="syncExportUrl()" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <span>Warnai Data Duplikat saat Export Excel</span>
                            </label>

                            @php
                                $exportQueryParams = request()->query();
                                $exportQueryParams['highlight_duplicates'] = $highlightDuplicates ? '1' : '0';
                                $exportUrl = route($wargaRoutePrefix . '.export', $exportQueryParams);
                            @endphp
                            <a id="btn_export_excel" href="{{ $exportUrl }}" download onclick="if(window.AppUtils) AppUtils.hideLoading();" class="btn btn-secondary text-xs text-emerald-700 border-emerald-300 hover:bg-emerald-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Export Excel Sesuai Filter
                            </a>
                        </div>
                    @endif
                </div>
            </form>
        </div>

        <script>
            function syncExportUrl() {
                const chk = document.getElementById('chk_export_highlight');
                const btn = document.getElementById('btn_export_excel');
                if (!btn || !chk) return;
                try {
                    let url = new URL(btn.href, window.location.origin);
                    url.searchParams.set('highlight_duplicates', chk.checked ? '1' : '0');
                    btn.href = url.pathname + url.search;
                } catch(e) { console.error(e); }
            }
        </script>

        {{-- LEGEND DATA DUPLIKAT --}}
        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 bg-white rounded-xl border border-slate-200 shadow-2xs text-xs">
            <div class="flex flex-wrap items-center gap-2 font-medium text-slate-700">
                <span class="font-bold text-slate-900 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Pewarnaan Data Duplikat / Sama:
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-black" style="background-color: #fecdd3 !important; color: #881337 !important; border: 1px solid #fda4af !important;">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #e11d48; display: inline-block;"></span> NIK Duplikat (Merah)
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-black" style="background-color: #a7f3d0 !important; color: #022c22 !important; border: 1px solid #6ee7b7 !important;">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #059669; display: inline-block;"></span> No KK Sama / &gt;1 Warga (Hijau)
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-black" style="background-color: #fde68a !important; color: #451a03 !important; border: 1px solid #fcd34d !important;">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #d97706; display: inline-block;"></span> Nama Sama (Kuning)
                </span>
            </div>
            <div class="text-[11px] text-slate-500 italic font-semibold">
                *Tersedia total {{ count($duplicateMaps['nik']) }} NIK duplikat, {{ count($duplicateMaps['kk']) }} KK ganda, dan {{ count($duplicateMaps['nama']) }} nama sama
            </div>
        </div>

        {{-- MAIN DATA TABLE --}}
        <div class="table-container">
            @if (empty($dataPenduduk))
                <div class="p-12 text-center text-slate-500">
                    <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    <p class="font-medium text-slate-700">Data tidak ditemukan</p>
                    <p class="text-xs text-slate-400 mt-1">Belum ada data di database atau filter yang Anda pilih tidak cocok.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="excel-table">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 sticky-col">#</th>
                                @if($hasAnyRowAction)
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                @endif
                                <th class="px-4 py-3">STATUS WARGA</th>
                                @foreach ($dbFieldOrder as $field)
                                    <th class="px-4 py-3">{{ strtoupper(str_replace('_', ' ', $field)) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataPenduduk as $index => $row)
                                @php
                                    $rowNikTrim = !empty($row['no_nik']) ? trim((string) $row['no_nik']) : '';
                                    $rowKkTrim = !empty($row['no_kk']) ? trim((string) $row['no_kk']) : '';
                                    $rowNamaTrim = !empty($row['nama']) ? mb_strtolower(trim((string) $row['nama'])) : '';

                                    $hasNikDup = ($rowNikTrim !== '' && isset($duplicateMaps['nik'][$rowNikTrim]));
                                    $hasKkDup = ($rowKkTrim !== '' && isset($duplicateMaps['kk'][$rowKkTrim]));
                                    $hasNamaDup = ($rowNamaTrim !== '' && isset($duplicateMaps['nama'][$rowNamaTrim]));

                                    $trStyle = '';
                                    if ($hasNikDup) {
                                        $trStyle = 'border-left: 5px solid #e11d48 !important; background-color: #fff1f2 !important;';
                                    } elseif ($hasKkDup) {
                                        $trStyle = 'border-left: 5px solid #059669 !important; background-color: #ecfdf5 !important;';
                                    } elseif ($hasNamaDup) {
                                        $trStyle = 'border-left: 5px solid #d97706 !important; background-color: #fffbeb !important;';
                                    }
                                    $statusWarga = $row['status_warga'] ?? 'Aktif';
                                @endphp
                                <tr style="{{ $trStyle }}">
                                    <td class="px-4 py-3 sticky-col font-mono text-slate-500">{{ $offset + $index + 1 }}</td>
                                    @if($hasAnyRowAction)
                                        <td class="px-4 py-3 text-center">
                                            <div class="tbl-actions">
                                                @if($canWargaEdit)
                                                    <a href="{{ route($wargaRoutePrefix . '.list', array_merge(request()->query(), ['action' => 'edit', 'id' => $row['id']])) }}" class="tbl-act-btn tbl-act-edit">Edit</a>
                                                @endif
                                                @if($canWargaPindah)
                                                    @if ($statusWarga === 'Aktif')
                                                        <button type="button" onclick="openPindahModal({{ $row['id'] }}, @js($row['nama']))" class="tbl-act-btn tbl-act-neutral">Pindah</button>
                                                    @else
                                                        <form method="POST" action="{{ route($wargaRoutePrefix . '.batalkan-pindah', $row['id']) }}" style="display:inline-flex" onsubmit="return confirm('Kembalikan status warga {{ $row['nama'] }} ke Aktif?')">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="tbl-act-btn tbl-act-edit">Aktifkan</button>
                                                        </form>
                                                    @endif
                                                @endif
                                                @if($canWargaDelete)
                                                    <a href="{{ route($wargaRoutePrefix . '.list', array_merge(request()->query(), ['action' => 'delete', 'id' => $row['id']])) }}" onclick="return confirm('Apakah Anda yakin ingin menghapus data atas nama {{ $row['nama'] }}?');" class="tbl-act-btn tbl-act-delete">Hapus</a>
                                                @endif
                                            </div>
                                        </td>
                                    @endif
                                    <td class="px-4 py-3">
                                        @if ($statusWarga === 'Pindah')
                                            <span class="badge bg-amber-100 text-amber-800 border border-amber-300">Pindah</span>
                                        @elseif ($statusWarga === 'Meninggal')
                                            <span class="badge bg-rose-100 text-rose-800 border border-rose-300">Meninggal</span>
                                        @else
                                            <span class="badge bg-emerald-100 text-emerald-800 border border-emerald-300">Aktif</span>
                                        @endif
                                    </td>
                                    @foreach ($dbFieldOrder as $field)
                                        @php
                                            $val = $row[$field] ?? null;
                                            $strVal = $val !== null ? (string) $val : '';
                                            $trimmedVal = trim($strVal);

                                            $isNikDup = ($field === 'no_nik' && $trimmedVal !== '' && isset($duplicateMaps['nik'][$trimmedVal]));
                                            $isKkDup = ($field === 'no_kk' && $trimmedVal !== '' && isset($duplicateMaps['kk'][$trimmedVal]));
                                            $isNamaDup = ($field === 'nama' && $trimmedVal !== '' && isset($duplicateMaps['nama'][mb_strtolower($trimmedVal)]));

                                            $tdStyle = '';
                                            if ($isNikDup) {
                                                $tdStyle = 'background-color: #fecdd3 !important; color: #881337 !important; font-weight: 800;';
                                            } elseif ($isKkDup) {
                                                $tdStyle = 'background-color: #d1fae5 !important; color: #064e3b !important; font-weight: 800;';
                                            } elseif ($isNamaDup) {
                                                $tdStyle = 'background-color: #fef3c7 !important; color: #78350f !important; font-weight: 800;';
                                            }
                                        @endphp
                                        <td class="px-4 py-3 font-medium" style="{{ $tdStyle }}">
                                            @if ($isNikDup)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-black shadow-xs" style="background-color: #fda4af !important; color: #4c0519 !important; border: 1px solid #e11d48 !important;" title="NIK Duplikat di Database">
                                                    <span style="width: 7px; height: 7px; border-radius: 50%; background-color: #e11d48; display: inline-block;"></span>
                                                    {{ $strVal }}
                                                </span>
                                            @elseif ($isKkDup)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-black shadow-xs" style="background-color: #a7f3d0 !important; color: #022c22 !important; border: 1px solid #10b981 !important;" title="No KK Sama / >1 Warga">
                                                    <span style="width: 7px; height: 7px; border-radius: 50%; background-color: #059669; display: inline-block;"></span>
                                                    {{ $strVal }}
                                                </span>
                                            @elseif ($isNamaDup)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-black shadow-xs" style="background-color: #fde68a !important; color: #451a03 !important; border: 1px solid #f59e0b !important;" title="Nama Sama di Database">
                                                    <span style="width: 7px; height: 7px; border-radius: 50%; background-color: #d97706; display: inline-block;"></span>
                                                    {{ $strVal }}
                                                </span>
                                            @elseif ($field === 'jenis_kelamin' && $strVal !== '')
                                                <span class="badge {{ $strVal === 'Laki-laki' ? 'badge-info' : 'badge-purple' }}">{{ $strVal }}</span>
                                            @elseif ($strVal !== '')
                                                {{ $strVal }}
                                            @else
                                                <span class="text-slate-300">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION BAR & DIRECT PAGE JUMPER --}}
                @php
                    $queryPagination = request()->except('page');
                @endphp
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex flex-col lg:flex-row items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600 font-medium">
                        <div>
                            Menampilkan <strong class="text-slate-950 font-bold">{{ number_format($startRow) }}</strong> - <strong class="text-slate-950 font-bold">{{ number_format($endRow) }}</strong> dari <strong class="text-emerald-800 font-black">{{ number_format($totalRows) }}</strong> Total Data
                        </div>
                        <div class="flex items-center gap-1.5 border-l border-slate-200 pl-3">
                            <span>Tampilkan:</span>
                            <select onchange="location = this.value;" class="form-select py-1 px-2 text-xs font-bold text-slate-800 rounded bg-white border-slate-300 cursor-pointer shadow-2xs">
                                @foreach ([10, 25, 50, 100, 500, 10000] as $limOpt)
                                    @php
                                        $optLabel = $limOpt === 10000 ? "Semua ({$totalRows} Data)" : "{$limOpt} Data / Hal";
                                        $limUrl = route($wargaRoutePrefix . '.list', array_merge($queryPagination, ['limit' => $limOpt, 'page' => 1]));
                                    @endphp
                                    <option value="{{ $limUrl }}" {{ $limit == $limOpt ? 'selected' : '' }}>{{ $optLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($totalPages > 1)
                            <div class="flex items-center gap-1 text-xs text-slate-500 mr-2">
                                <span>Lompat ke:</span>
                                <select onchange="location = this.value;" class="form-select py-1 px-2 text-xs font-extrabold text-blue-900 bg-blue-50 border-blue-200 rounded cursor-pointer shadow-2xs">
                                    @for ($p = 1; $p <= $totalPages; $p++)
                                        <option value="{{ route($wargaRoutePrefix . '.list', array_merge($queryPagination, ['page' => $p])) }}" {{ $p == $page ? 'selected' : '' }}>
                                            Hal {{ $p }} dari {{ $totalPages }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        @endif

                        <div class="inline-flex rounded-lg shadow-2xs">
                            @if ($page > 1)
                                <a href="{{ route($wargaRoutePrefix . '.list', array_merge($queryPagination, ['page' => 1])) }}" class="btn btn-secondary text-xs rounded-r-none border-r-0" title="Halaman Pertama">« Awal</a>
                                <a href="{{ route($wargaRoutePrefix . '.list', array_merge($queryPagination, ['page' => $page - 1])) }}" class="btn btn-secondary text-xs rounded-none">‹ Prev</a>
                            @else
                                <span class="btn btn-secondary text-xs rounded-r-none border-r-0 opacity-40 cursor-not-allowed">« Awal</span>
                                <span class="btn btn-secondary text-xs rounded-none opacity-40 cursor-not-allowed">‹ Prev</span>
                            @endif

                            @php
                                $startPage = max(1, $page - 2);
                                $endPage = min($totalPages, $page + 2);
                            @endphp
                            @if ($startPage > 1)
                                <span class="px-2.5 py-1 bg-white border border-slate-200 text-xs font-bold text-slate-400">...</span>
                            @endif
                            @for ($p = $startPage; $p <= $endPage; $p++)
                                @php $activeClass = ($p == $page) ? 'bg-emerald-600 text-white font-black border-emerald-600' : 'bg-white text-slate-800 hover:bg-slate-100 border-slate-200 font-bold'; @endphp
                                <a href="{{ route($wargaRoutePrefix . '.list', array_merge($queryPagination, ['page' => $p])) }}" class="px-3 py-1 text-xs border transition-colors {{ $activeClass }}">{{ $p }}</a>
                            @endfor
                            @if ($endPage < $totalPages)
                                <span class="px-2.5 py-1 bg-white border border-slate-200 text-xs font-bold text-slate-400">...</span>
                            @endif

                            @if ($page < $totalPages)
                                <a href="{{ route($wargaRoutePrefix . '.list', array_merge($queryPagination, ['page' => $page + 1])) }}" class="btn btn-secondary text-xs rounded-none border-l-0">Next ›</a>
                                <a href="{{ route($wargaRoutePrefix . '.list', array_merge($queryPagination, ['page' => $totalPages])) }}" class="btn btn-secondary text-xs rounded-l-none" title="Halaman Terakhir">Akhir »</a>
                            @else
                                <span class="btn btn-secondary text-xs rounded-none border-l-0 opacity-40 cursor-not-allowed">Next ›</span>
                                <span class="btn btn-secondary text-xs rounded-l-none opacity-40 cursor-not-allowed">Akhir »</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if($canWargaCreate)
    <input type="file" id="ktp-kk-upload-input" accept=".jpg,.jpeg,.png,.webp,.pdf" class="sr-only" onchange="window.forceOpenSideDrawer('addFormPanel'); handleKtpKkScan(this)">
    {{-- ADD NEW RESIDENT FULL SIDE DRAWER --}}
    <div id="addFormPanel" class="side-drawer-backdrop hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex justify-end" onclick="if(event.target===this)window.closeSideDrawer(this)">
        <div class="side-drawer-panel bg-white w-full max-w-[96vw] h-full overflow-hidden shadow-2xl flex flex-col">
            <div class="g-card-header" style="border-radius:0">
                <div>
                    <h3>Form Tambah Data Penduduk Baru &amp; Scan KTP/KK</h3>
                    <p>Upload foto atau PDF KTP/KK untuk mengisi otomatis, lalu periksa dan koreksi field di sebelah kanan</p>
                </div>
                <button type="button" onclick="window.closeSideDrawer('addFormPanel')" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.25)">✕ Tutup</button>
            </div>

            <div class="flex-1 overflow-y-auto p-5 lg:p-6 space-y-5 bg-white">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-extrabold text-emerald-900">Isi Otomatis dari Foto / PDF KTP atau KK (OCR Lokal)</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">Tanpa API &amp; File Tidak Disimpan</span>
                        </div>
                        <p class="text-[11px] text-slate-500">Upload foto (JPG/PNG/WEBP) atau PDF KTP/KK. File hanya dibaca di browser dan langsung dihapus dari input.</p>
                    </div>
                    <label for="ktp-kk-upload-input" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0f4c2a] hover:bg-emerald-800 text-yellow-300 text-xs font-bold cursor-pointer transition shrink-0">
                        <span>Pilih Foto / PDF KTP &amp; KK</span>
                    </label>
                </div>

                <div id="ktp-kk-scan-status" class="hidden text-xs font-semibold px-4 py-3 rounded-xl border"></div>

                <div id="ocr-two-panel-grid" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <div id="ocr-source-preview-col" class="hidden lg:col-span-5 lg:sticky lg:top-0 rounded-xl overflow-hidden bg-slate-900 shadow-lg">
                        <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 bg-slate-800/90 text-white border-b border-slate-700/70">
                            <div class="min-w-0">
                                <p class="text-[11px] font-bold text-slate-200 truncate" id="ocr-preview-filename">Dokumen KTP / KK</p>
                                <p class="text-[10px] text-slate-400">Preview sementara di browser</p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" onclick="adjustOcrPreviewZoom(-0.2)" class="px-2 py-1 rounded bg-slate-700 hover:bg-slate-600 text-xs font-bold text-white cursor-pointer" title="Perkecil">−</button>
                                <span id="ocr-zoom-label" class="px-1.5 text-[11px] font-mono text-slate-300">100%</span>
                                <button type="button" onclick="adjustOcrPreviewZoom(0.2)" class="px-2 py-1 rounded bg-slate-700 hover:bg-slate-600 text-xs font-bold text-white cursor-pointer" title="Perbesar">+</button>
                                <button type="button" onclick="rotateOcrPreview()" class="px-2 py-1 rounded bg-slate-700 hover:bg-slate-600 text-[11px] font-semibold text-white cursor-pointer" title="Putar 90°">↻ 90°</button>
                                <button type="button" onclick="clearOcrPreviewPanels()" class="ml-1 px-2 py-1 rounded bg-rose-600/80 hover:bg-rose-600 text-[11px] font-semibold text-white cursor-pointer" title="Tutup Preview">✕</button>
                            </div>
                        </div>
                        <div class="overflow-auto max-h-[72vh] flex items-center justify-center p-3 bg-slate-950/60">
                            <img id="ocr-source-preview-img" src="" alt="Preview dokumen KTP/KK yang di-scan" class="max-w-full max-h-[68vh] object-contain transition-transform duration-150 origin-center">
                        </div>
                    </div>

                    <div id="ocr-form-col" class="lg:col-span-12 space-y-4">
                        <div id="kk-batch-preview" class="hidden border border-emerald-200 rounded-xl p-4 space-y-3 bg-emerald-50/30">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-extrabold text-emerald-900" id="kk-batch-title">Hasil Pembacaan KK</span>
                                <button type="button" id="btn-save-kk-batch" onclick="saveKkBatchMembers()" class="px-4 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold cursor-pointer">
                                    Simpan Anggota Terpilih ke Data Warga
                                </button>
                            </div>
                            <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-slate-50 text-slate-600 uppercase text-[10px] font-bold">
                                        <tr>
                                            <th class="p-2">Pilih</th>
                                            <th class="p-2">NIK</th>
                                            <th class="p-2">Nama</th>
                                            <th class="p-2">L/P</th>
                                            <th class="p-2">Tgl Lahir</th>
                                            <th class="p-2">Status Keluarga</th>
                                            <th class="p-2">Pekerjaan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="kk-batch-tbody" class="divide-y divide-slate-100"></tbody>
                                </table>
                            </div>
                        </div>

                        <div id="ocr-result-panel-header" class="hidden flex items-center justify-between pb-2 border-b border-slate-200">
                            <span class="text-xs font-extrabold text-slate-800">Hasil Scan &amp; Kolom Formulir</span>
                            <span class="text-[11px] font-semibold text-amber-700">Kolom bertanda kuning masih kosong/perlu dicek</span>
                        </div>

                        @php
                            $wargaFieldOptions = $wargaFieldOptions ?? \App\Models\Penduduk::fieldOptions();
                            $__portalDefaults = \App\Models\PortalSetting::getSettings();
                            $__defaultDesa = $__portalDefaults->getDefaultDesaName();
                            $__defaultKecamatan = $__portalDefaults->getDefaultKecamatanName();
                        @endphp
                        <form method="POST" action="{{ route($wargaRoutePrefix . '.list.action', request()->query()) }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" id="add_jumlah_jiwa" name="jumlah_jiwa" value="1">

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">No. Urut (Otomatis)</label>
                                    <input type="number" name="no_urut" value="{{ $nextNoUrut }}" class="form-control text-xs font-bold bg-slate-100 cursor-not-allowed" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold" style="color:#dc2626">No NIK (16 Digit - Wajib Unik)</label>
                                    <input type="text" name="no_nik" placeholder="Contoh: 520101..." class="form-control text-xs font-mono font-bold" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">No. KK (16 Digit)</label>
                                    <input type="text" id="add_no_kk" name="no_kk" oninput="if(typeof cekJumlahJiwa==='function')cekJumlahJiwa(this.value)" placeholder="Contoh: 520101..." class="form-control text-xs font-mono font-bold">
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Nama Lengkap</label>
                                    <input type="text" name="nama" placeholder="Nama Lengkap Warga" class="form-control text-xs font-bold" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-select text-xs font-bold">
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Tempat Lahir</label>
                                    <x-warga-select-field name="tempat_lahir" id="add_tempat_lahir" :options="$wargaFieldOptions['tempat_lahir']" class="form-select text-xs" placeholder="Pilih tempat lahir" custom-placeholder="Ketik tempat lahir..." />
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Tanggal Lahir</label>
                                    <input type="date" id="add_tgl_lahir" name="tgl_lahir" class="form-control text-xs font-semibold">
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Umur (Tahun)</label>
                                    <input type="number" id="add_umur" name="umur" placeholder="Contoh: 35" class="form-control text-xs font-semibold">
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Golongan Darah</label>
                                    <select name="golongan_darah" class="form-select text-xs font-semibold">
                                        @foreach (['-', 'A', 'B', 'AB', 'O', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $optGol)
                                            <option value="{{ $optGol }}">{{ $optGol }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Agama</label>
                                    <x-warga-select-field name="agama" id="add_agama" :options="$wargaFieldOptions['agama']" class="form-select text-xs" placeholder="Pilih agama" custom-placeholder="Ketik agama..." />
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Pendidikan</label>
                                    <select name="pendidikan" class="form-select text-xs font-semibold">
                                        <option value="TIDAK/BELUM SEKOLAH">TIDAK/BELUM SEKOLAH</option>
                                        <option value="SD/SEDERAJAT">SD/SEDERAJAT</option>
                                        <option value="SLTP/SEDERAJAT">SLTP/SEDERAJAT</option>
                                        <option value="SLTA/SEDERAJAT">SLTA/SEDERAJAT</option>
                                        <option value="DIPLOMA I / II">DIPLOMA I / II</option>
                                        <option value="AKADEMI/ DIPLOMA III/S. MUDA">AKADEMI/ DIPLOMA III/S. MUDA</option>
                                        <option value="DIPLOMA IV/ STRATA I">DIPLOMA IV/ STRATA I</option>
                                        <option value="STRATA II">STRATA II</option>
                                        <option value="STRATA III">STRATA III</option>
                                        <option value="LAINNYA">LAINNYA</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Pekerjaan</label>
                                    <x-warga-select-field name="pekerjaan" id="add_pekerjaan" :options="$wargaFieldOptions['pekerjaan']" class="form-select text-xs" placeholder="Pilih pekerjaan" custom-placeholder="Ketik pekerjaan..." />
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Status Perkawinan</label>
                                    <x-warga-select-field name="status_perkawinan" id="add_status_perkawinan" value="Belum Kawin" :options="$wargaFieldOptions['status_perkawinan']" class="form-select text-xs" placeholder="Pilih status perkawinan" custom-placeholder="Ketik status perkawinan..." />
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Tanggal Perkawinan</label>
                                    <input type="date" name="tanggal_perkawinan" class="form-control text-xs font-semibold">
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Status Hubungan Keluarga</label>
                                    <select name="status_dalam_keluarga" class="form-select text-xs font-bold">
                                        <option value="KEPALA KELUARGA">KEPALA KELUARGA</option>
                                        <option value="ISTRI">ISTRI</option>
                                        <option value="ANAK">ANAK</option>
                                        <option value="FAMILI LAIN">FAMILI LAIN</option>
                                        <option value="CUCU">CUCU</option>
                                        <option value="ORANGTUA">ORANGTUA</option>
                                        <option value="LAINNYA">LAINNYA</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Kewarganegaraan</label>
                                    <x-warga-select-field name="kewarganegaraan" id="add_kewarganegaraan" value="WNI" :options="$wargaFieldOptions['kewarganegaraan']" class="form-select text-xs" placeholder="Pilih kewarganegaraan" custom-placeholder="Ketik kewarganegaraan..." />
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">No. Paspor</label>
                                    <input type="text" name="no_paspor" placeholder="Masukkan no paspor (opsional)" class="form-control text-xs">
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">No. KITAP</label>
                                    <input type="text" name="no_kitap" placeholder="Masukkan no KITAP (opsional)" class="form-control text-xs">
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Nama Ayah</label>
                                    <input type="text" name="ayah" placeholder="Masukkan nama ayah" class="form-control text-xs">
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Nama Ibu</label>
                                    <input type="text" name="ibu" placeholder="Masukkan nama ibu" class="form-control text-xs">
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Dusun</label>
                                    <input type="text" name="dusun" placeholder="Nama Dusun" class="form-control text-xs">
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Desa</label>
                                    <input type="text" name="desa" value="{{ $__defaultDesa }}" class="form-control text-xs font-semibold">
                                </div>
                                <div class="form-group">
                                    <label class="form-label text-xs font-bold">Kecamatan</label>
                                    <input type="text" name="kecamatan" value="{{ $__defaultKecamatan }}" class="form-control text-xs font-semibold">
                                </div>
                                <div class="form-group sm:col-span-2 lg:col-span-3">
                                    <label class="form-label text-xs font-bold">Alamat Lengkap</label>
                                    <input type="text" name="alamat" placeholder="Masukkan alamat lengkap" class="form-control text-xs">
                                </div>
                            </div>

                            <div class="sticky bottom-0 bg-white/95 backdrop-blur border-t border-slate-200 py-3.5 px-6 -mx-6 mt-2 flex items-center justify-between gap-3 z-10">
                                <span class="text-[11px] text-slate-500 hidden sm:inline">Sistem memeriksa NIK ganda, relasi No. KK, dan kesamaan nama.</span>
                                <div class="flex items-center gap-3 ml-auto">
                                    <button type="button" onclick="window.closeSideDrawer('addFormPanel')" class="btn btn-outline text-xs py-2.5 px-4">Batal</button>
                                    <button type="submit" class="btn btn-primary text-xs font-bold py-2.5 px-4">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                        <span>Simpan Data Warga Baru</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($canWargaCreate && $editData)
    {{-- EDIT RESIDENT SIDE DRAWER --}}
    <div id="editFormPanel" class="side-drawer-backdrop hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex justify-end" onclick="if(event.target===this)window.closeSideDrawer(this)">
        <div class="side-drawer-panel bg-white w-full max-w-4xl h-full overflow-hidden shadow-2xl flex flex-col">
            <div class="g-card-header" style="border-radius:0">
                <div>
                    <h3>Edit Data Penduduk: {{ $editData['nama'] ?? ('ID ' . $editData['id']) }}</h3>
                    <p>Perbarui data warga lalu klik Simpan Perubahan di bagian bawah</p>
                </div>
                <a href="{{ route($wargaRoutePrefix . '.list') }}" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.25)">✕ Tutup</a>
            </div>
            <div class="flex-1 overflow-y-auto p-5 lg:p-6 bg-white">
                <form method="POST" action="{{ route($wargaRoutePrefix . '.list.action') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @csrf
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="{{ $editData['id'] }}">
                    @foreach ($dbFieldOrder as $field)
                        @if ($field === 'jumlah_jiwa')
                            <input type="hidden" name="{{ $field }}" value="{{ $editData[$field] ?? '1' }}">
                            @continue
                        @endif
                        <div class="form-group">
                            <label class="form-label">{{ str_replace('_', ' ', $field) }}</label>
                            @if ($field === 'no_urut')
                                <input type="number" name="{{ $field }}" value="{{ $editData[$field] ?? '' }}" readonly class="form-control bg-slate-100 font-semibold cursor-not-allowed">
                            @elseif ($field === 'jenis_kelamin')
                                <select name="{{ $field }}" class="form-select">
                                    <option value="Laki-laki" {{ ($editData[$field] ?? '') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ ($editData[$field] ?? '') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            @elseif ($field === 'status_dalam_keluarga')
                                @php $currentStatus = strtoupper($editData[$field] ?? ''); @endphp
                                <select name="{{ $field }}" class="form-select">
                                    <option value="KEPALA KELUARGA" {{ $currentStatus === 'KEPALA KELUARGA' ? 'selected' : '' }}>KEPALA KELUARGA</option>
                                    <option value="ISTRI" {{ $currentStatus === 'ISTRI' ? 'selected' : '' }}>ISTRI</option>
                                    <option value="ANAK" {{ $currentStatus === 'ANAK' ? 'selected' : '' }}>ANAK</option>
                                    <option value="LAINNYA" {{ !in_array($currentStatus, ['KEPALA KELUARGA', 'ISTRI', 'ANAK']) ? 'selected' : '' }}>LAINNYA</option>
                                </select>
                            @elseif ($field === 'agama')
                                @php $currAgama = strtoupper($editData[$field] ?? ''); @endphp
                                <select name="{{ $field }}" class="form-select">
                                    @foreach (['ISLAM', 'KRISTEN', 'KATHOLIK', 'HINDU', 'BUDDHA', 'KHONGHUCU', 'LAINNYA'] as $optAgama)
                                        <option value="{{ $optAgama }}" {{ $currAgama === $optAgama ? 'selected' : '' }}>{{ $optAgama }}</option>
                                    @endforeach
                                </select>
                            @elseif ($field === 'pendidikan')
                                @php $currPddk = strtoupper($editData[$field] ?? ''); @endphp
                                <select name="{{ $field }}" class="form-select">
                                    @foreach (['TIDAK/BELUM SEKOLAH', 'SD/SEDERAJAT', 'SLTP/SEDERAJAT', 'SLTA/SEDERAJAT', 'DIPLOMA I / II', 'AKADEMI/ DIPLOMA III/S. MUDA', 'DIPLOMA IV/ STRATA I', 'STRATA II', 'STRATA III', 'LAINNYA'] as $optPddk)
                                        <option value="{{ $optPddk }}" {{ $currPddk === $optPddk ? 'selected' : '' }}>{{ $optPddk }}</option>
                                    @endforeach
                                </select>
                            @elseif ($field === 'golongan_darah')
                                @php $currGol = strtoupper($editData[$field] ?? ''); @endphp
                                <select name="{{ $field }}" class="form-select">
                                    @foreach (['-', 'A', 'B', 'AB', 'O', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $optGol)
                                        <option value="{{ $optGol }}" {{ $currGol === $optGol ? 'selected' : '' }}>{{ $optGol }}</option>
                                    @endforeach
                                </select>
                            @elseif ($field === 'status_perkawinan')
                                @php $wargaFieldOptions = $wargaFieldOptions ?? \App\Models\Penduduk::fieldOptions(); @endphp
                                <x-warga-select-field name="{{ $field }}" id="edit_{{ $field }}" :value="$editData[$field] ?? ''" :options="$wargaFieldOptions['status_perkawinan']" class="form-select" placeholder="Pilih status perkawinan" custom-placeholder="Ketik status perkawinan..." />
                            @elseif (in_array($field, ['tempat_lahir', 'pekerjaan', 'agama'], true))
                                @php $wargaFieldOptions = $wargaFieldOptions ?? \App\Models\Penduduk::fieldOptions(); @endphp
                                <x-warga-select-field name="{{ $field }}" id="edit_{{ $field }}" :value="$editData[$field] ?? ''" :options="$wargaFieldOptions[$field]" class="form-select" placeholder="Pilih {{ str_replace('_', ' ', $field) }}" custom-placeholder="Ketik {{ str_replace('_', ' ', $field) }}..." />
                            @elseif ($field === 'tanggal_perkawinan')
                                <input type="date" name="{{ $field }}" value="{{ $editData[$field] ?? '' }}" class="form-control">
                            @elseif ($field === 'kewarganegaraan')
                                @php $wargaFieldOptions = $wargaFieldOptions ?? \App\Models\Penduduk::fieldOptions(); @endphp
                                <x-warga-select-field name="{{ $field }}" id="edit_{{ $field }}" :value="$editData[$field] ?? 'WNI'" :options="$wargaFieldOptions['kewarganegaraan']" class="form-select" placeholder="Pilih kewarganegaraan" custom-placeholder="Ketik kewarganegaraan..." />
                            @elseif ($field === 'tgl_lahir')
                                <input type="date" id="edit_tgl_lahir" name="{{ $field }}" value="{{ $editData[$field] ?? '' }}" onchange="hitungUmurEdit()" class="form-control">
                            @elseif ($field === 'umur')
                                <input type="number" id="edit_umur" name="{{ $field }}" value="{{ $editData[$field] ?? '' }}" readonly class="form-control bg-slate-100 cursor-not-allowed">
                            @else
                                <input type="text" name="{{ $field }}" value="{{ $editData[$field] ?? '' }}" class="form-control">
                            @endif
                        </div>
                    @endforeach
                    <div class="col-span-full sticky bottom-0 bg-white/95 backdrop-blur border-t border-slate-200 py-3.5 px-6 -mx-6 mt-2 flex items-center justify-end gap-3 z-10">
                        <a href="{{ route($wargaRoutePrefix . '.list') }}" class="btn btn-secondary text-sm py-2.5 px-5">Batal</a>
                        <button type="submit" class="btn btn-primary text-sm py-2.5 px-5">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editPanel = document.getElementById('editFormPanel');
            if (editPanel && typeof window.openSideDrawer === 'function') {
                window.openSideDrawer(editPanel);
            }
        });
    </script>
    @endif

    @if($canWargaCreate)
    {{-- IMPORT EXCEL SIDE DRAWER --}}
    <div id="importExcelDrawer" class="side-drawer-backdrop hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex justify-end" onclick="if(event.target===this)window.closeSideDrawer(this)">
        <div class="side-drawer-panel bg-white w-full max-w-xl h-full overflow-hidden shadow-2xl flex flex-col">
            <div class="g-card-header" style="border-radius:0">
                <div>
                    <h3>Import Data Warga dari Excel</h3>
                    <p>Unggah file dataset Excel (.xlsx / .xls) untuk impor massal ke database</p>
                </div>
                <button type="button" onclick="window.closeSideDrawer('importExcelDrawer')" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.25)">✕ Tutup</button>
            </div>
            <div class="flex-1 overflow-y-auto p-6 space-y-5 bg-white">
                <form action="{{ route($wargaRoutePrefix . '.upload.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div class="border-2 border-dashed border-emerald-300 rounded-xl p-6 text-center bg-emerald-50/40 space-y-3">
                        <div class="w-12 h-12 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">Pilih File Excel (.xlsx / .xls)</p>
                            <p class="text-xs text-slate-500 mt-0.5">Bisa memilih satu atau beberapa file sekaligus (maksimal 50MB/file)</p>
                        </div>
                        <input type="file" name="excel_files[]" accept=".xlsx,.xls" multiple required class="form-control text-xs">
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-2">
                        <a href="{{ route($wargaRoutePrefix . '.upload') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Buka Halaman Kelola Dataset Excel →</a>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="window.closeSideDrawer('importExcelDrawer')" class="btn btn-secondary text-xs py-2 px-4">Batal</button>
                            <button type="submit" class="btn btn-primary text-xs py-2 px-4">Unggah &amp; Proses Excel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    @if($canWargaPindah)
    {{-- Side Drawer Tandai Pindah (Fitur Karombo) --}}
    <div id="modal-pindah" class="side-drawer-backdrop hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex justify-end" onclick="if(event.target===this)window.closeSideDrawer(this)">
        <div class="side-drawer-panel bg-white shadow-2xl max-w-md w-full h-full overflow-y-auto flex flex-col">
            <div class="flex items-center justify-between px-6 py-4 bg-[#0f4c2a] text-white">
                <h3 class="text-sm font-bold">Tandai Warga Pindah — <span id="pindah-nama" class="text-yellow-300"></span></h3>
                <button type="button" onclick="window.closeSideDrawer('modal-pindah')" class="text-white/80 hover:text-white font-bold text-lg">&times;</button>
            </div>
            <form id="form-pindah" method="POST" action="" class="p-6 space-y-4 flex-1">
                @csrf
                <div>
                    <label class="form-label">Alamat Tujuan Pindah *</label>
                    <input type="text" name="alamat_tujuan_pindah" required class="form-control" placeholder="Alamat lengkap tujuan pindah">
                </div>
                <div>
                    <label class="form-label">Tanggal Pindah *</label>
                    <input type="date" name="tanggal_pindah" required value="{{ date('Y-m-d') }}" class="form-control">
                </div>
                <div>
                    <label class="form-label">Keterangan Pindah</label>
                    <textarea name="keterangan_pindah" rows="2" class="form-control" placeholder="Opsional"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="window.closeSideDrawer('modal-pindah')" class="btn btn-secondary text-xs">Batal</button>
                    <button type="submit" class="btn btn-primary text-xs">Simpan Status Pindah</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPindahModal(id, nama) {
            const modal = document.getElementById('modal-pindah');
            const form = document.getElementById('form-pindah');
            document.getElementById('pindah-nama').textContent = nama;
            form.action = @js(route($wargaRoutePrefix . '.pindah', ['id' => '__ID__'])).replace('__ID__', id);
            window.openSideDrawer(modal);
        }
    </script>
    @endif

    @if($canWargaCreate)
    @vite('resources/js/ktp-kk-ocr.js')
    <script>
        let lastExtractedKkMembers = [];
        let activeOcrPreviewUrl = null;
        let ocrPreviewZoom = 1;
        let ocrPreviewRotation = 0;

        function applyOcrPreviewTransform() {
            const imgEl = document.getElementById('ocr-source-preview-img');
            const zoomLabel = document.getElementById('ocr-zoom-label');
            if (imgEl) {
                imgEl.style.transform = `scale(${ocrPreviewZoom}) rotate(${ocrPreviewRotation}deg)`;
            }
            if (zoomLabel) {
                zoomLabel.textContent = Math.round(ocrPreviewZoom * 100) + '%';
            }
        }

        function adjustOcrPreviewZoom(delta) {
            ocrPreviewZoom = Math.max(0.6, Math.min(2.6, +(ocrPreviewZoom + delta).toFixed(2)));
            applyOcrPreviewTransform();
        }

        function rotateOcrPreview() {
            ocrPreviewRotation = (ocrPreviewRotation + 90) % 360;
            applyOcrPreviewTransform();
        }

        function clearOcrPreviewPanels() {
            if (activeOcrPreviewUrl) {
                URL.revokeObjectURL(activeOcrPreviewUrl);
                activeOcrPreviewUrl = null;
            }
            ocrPreviewZoom = 1;
            ocrPreviewRotation = 0;
            applyOcrPreviewTransform();
            document.getElementById('ocr-source-preview-col')?.classList.add('hidden');
            document.getElementById('ocr-result-panel-header')?.classList.add('hidden');
            const formCol = document.getElementById('ocr-form-col');
            if (formCol) {
                formCol.classList.remove('lg:col-span-7');
                formCol.classList.add('lg:col-span-12');
            }
            const imgEl = document.getElementById('ocr-source-preview-img');
            if (imgEl) imgEl.src = '';
        }

        function showOcrTwoPanels(previewUrl, filename) {
            if (activeOcrPreviewUrl && activeOcrPreviewUrl !== previewUrl) {
                URL.revokeObjectURL(activeOcrPreviewUrl);
            }
            activeOcrPreviewUrl = previewUrl;
            ocrPreviewZoom = 1;
            ocrPreviewRotation = 0;
            applyOcrPreviewTransform();
            const imgEl = document.getElementById('ocr-source-preview-img');
            const nameEl = document.getElementById('ocr-preview-filename');
            if (imgEl && previewUrl) imgEl.src = previewUrl;
            if (nameEl) nameEl.textContent = filename || 'Dokumen KTP / KK';
            document.getElementById('ocr-source-preview-col')?.classList.remove('hidden');
            document.getElementById('ocr-result-panel-header')?.classList.remove('hidden');
            const formCol = document.getElementById('ocr-form-col');
            if (formCol) {
                formCol.classList.remove('lg:col-span-12');
                formCol.classList.add('lg:col-span-7');
            }
        }

        window.forceOpenSideDrawer = function(target) {
            const panel = typeof target === 'string' ? document.getElementById(target) : target;
            if (!panel) return;
            panel.classList.remove('hidden', 'is-closing');
            panel.style.display = 'flex';
            void panel.offsetWidth;
            panel.classList.add('is-open');
            if (typeof window.openSideDrawer === 'function') {
                window.openSideDrawer(panel);
            }
        };

        window.toggleAddResidentDrawer = function() {
            const panel = document.getElementById('addFormPanel');
            if (!panel) return;
            const isCurrentlyOpen = panel.classList.contains('is-open') && !panel.classList.contains('hidden') && panel.style.display !== 'none';
            if (isCurrentlyOpen) {
                if (typeof window.closeSideDrawer === 'function') {
                    window.closeSideDrawer(panel);
                } else {
                    panel.classList.remove('is-open');
                    panel.classList.add('hidden');
                    panel.style.display = 'none';
                }
            } else {
                window.forceOpenSideDrawer(panel);
            }
        };
        window.toggleAddForm = window.toggleAddResidentDrawer;

        window.openKtpKkScanner = function() {
            window.forceOpenSideDrawer('addFormPanel');
            document.getElementById('ktp-kk-upload-input')?.click();
        };

        window.openImportExcelDrawer = function() {
            window.forceOpenSideDrawer('importExcelDrawer');
        };

        function setScanStatus(msg, type = 'info') {
            const el = document.getElementById('ktp-kk-scan-status');
            if (!el) return;
            el.classList.remove('hidden', 'bg-emerald-50', 'text-emerald-900', 'border-emerald-200', 'bg-rose-50', 'text-rose-900', 'border-rose-200', 'bg-amber-50', 'text-amber-900', 'border-amber-300');
            if (type === 'success') el.classList.add('bg-emerald-50', 'text-emerald-900', 'border-emerald-200');
            else if (type === 'error') el.classList.add('bg-rose-50', 'text-rose-900', 'border-rose-200');
            else el.classList.add('bg-amber-50', 'text-amber-900', 'border-amber-300');
            el.textContent = msg;
        }

        function highlightMissingAfterOcr(form) {
            ['no_nik', 'nama', 'tgl_lahir', 'alamat'].forEach((fname) => {
                const el = form.querySelector(`[name="${fname}"]`);
                if (!el) return;
                const clearFn = () => el.classList.remove('ring-2', 'ring-amber-400', 'border-amber-400', 'bg-amber-50/40');
                if (!String(el.value || '').trim()) {
                    el.classList.add('ring-2', 'ring-amber-400', 'border-amber-400', 'bg-amber-50/40');
                    el.addEventListener('input', clearFn, { once: true });
                    el.addEventListener('change', clearFn, { once: true });
                } else {
                    clearFn();
                }
            });
        }

        function fillAddFormFromMember(m) {
            const form = document.querySelector('#addFormPanel form');
            if (!form || !m) return;
            const fields = [
                'no_kk', 'no_nik', 'nama', 'tempat_lahir', 'tgl_lahir', 'umur',
                'jenis_kelamin', 'agama', 'pendidikan', 'golongan_darah',
                'status_perkawinan', 'tanggal_perkawinan', 'kewarganegaraan',
                'pekerjaan', 'status_dalam_keluarga', 'ayah', 'ibu',
                'dusun', 'desa', 'kecamatan', 'alamat'
            ];
            fields.forEach((f) => {
                const val = m[f];
                if (val === undefined || val === null || val === '') return;
                const el = form.querySelector(`[name="${f}"]`);
                if (!el) return;
                if (el.type === 'hidden' && el.id && typeof window.setWargaFieldValue === 'function') {
                    window.setWargaFieldValue(el.id, val);
                } else {
                    el.value = val;
                    el.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
            highlightMissingAfterOcr(form);
            if (m.no_kk && typeof cekJumlahJiwa === 'function') {
                cekJumlahJiwa(m.no_kk);
            }
        }

        function renderKkBatchPreview(members) {
            lastExtractedKkMembers = members;
            const wrap = document.getElementById('kk-batch-preview');
            const tbody = document.getElementById('kk-batch-tbody');
            const title = document.getElementById('kk-batch-title');
            if (!wrap || !tbody) return;

            title.textContent = `Terdeteksi ${members.length} Anggota Keluarga dari KK (Centang & Periksa Sebelum Simpan)`;
            tbody.innerHTML = '';
            members.forEach((m, idx) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="p-2"><input type="checkbox" class="kk-row-check" data-idx="${idx}" checked></td>
                    <td class="p-2"><input type="text" class="form-control text-xs py-1 px-2 kk-field" data-idx="${idx}" data-field="no_nik" value="${(m.no_nik || '').replace(/"/g, '&quot;')}"></td>
                    <td class="p-2"><input type="text" class="form-control text-xs py-1 px-2 kk-field" data-idx="${idx}" data-field="nama" value="${(m.nama || '').replace(/"/g, '&quot;')}"></td>
                    <td class="p-2 text-xs">${m.jenis_kelamin === 'Perempuan' ? 'P' : 'L'}</td>
                    <td class="p-2"><input type="date" class="form-control text-xs py-1 px-2 kk-field" data-idx="${idx}" data-field="tgl_lahir" value="${m.tgl_lahir || ''}"></td>
                    <td class="p-2 text-xs">${m.status_dalam_keluarga || '-'}</td>
                    <td class="p-2"><input type="text" class="form-control text-xs py-1 px-2 kk-field" data-idx="${idx}" data-field="pekerjaan" value="${(m.pekerjaan || '').replace(/"/g, '&quot;')}"></td>
                `;
                tbody.appendChild(tr);
            });
            wrap.classList.remove('hidden');
        }

        async function handleKtpKkScan(input) {
            const file = input.files && input.files[0];
            if (!file) return;

            if (!window.KtpKkLocalOcr?.runLocalKtpKkOcr) {
                setScanStatus('Modul OCR lokal belum siap. Silakan muat ulang halaman.', 'error');
                input.value = '';
                return;
            }

            setScanStatus('Memulai pembacaan dokumen KTP/KK secara lokal...', 'info');
            document.getElementById('kk-batch-preview')?.classList.add('hidden');

            try {
                if (window.KtpKkLocalOcr?.createDocumentPreviewUrl) {
                    const previewUrl = await window.KtpKkLocalOcr.createDocumentPreviewUrl(file);
                    if (previewUrl) showOcrTwoPanels(previewUrl, file.name);
                }
                const ocrText = await window.KtpKkLocalOcr.runLocalKtpKkOcr(file, (msg) => setScanStatus(msg, 'info'));
                input.value = '';

                setScanStatus('Memetakan field KTP/KK ke formulir...', 'info');
                const res = await fetch(@js(route($wargaRoutePrefix . '.list.extract_document')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    body: JSON.stringify({ ocr_text: ocrText }),
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    setScanStatus(json.message || 'Gagal memetakan field KTP/KK.', 'error');
                    return;
                }

                const members = json.members || [];
                const accLabel = typeof json.accuracy_percent === 'number' ? ` (keterbacaan ${json.accuracy_percent}%)` : '';
                if (members.length <= 1) {
                    if (members[0]) fillAddFormFromMember(members[0]);
                    if (json.partial) {
                        setScanStatus(`Pastikan data valid sebelum disimpan — Hasil scan ${json.document_type || 'KTP/KK'}${accLabel} sudah diisikan (file tidak disimpan ke server). Bandingkan dokumen di Panel Kiri lalu lengkapi kolom bertanda kuning.`, 'info');
                    } else {
                        setScanStatus(`Pastikan data valid sebelum disimpan — ${json.document_type}${accLabel} berhasil dibaca (file tidak disimpan ke server). Periksa kesesuaian dengan Panel Kiri lalu klik Simpan.`, 'success');
                    }
                } else {
                    fillAddFormFromMember(members[0]);
                    renderKkBatchPreview(members);
                    setScanStatus(`Berhasil membaca KK (${members.length} anggota) & foto langsung dihapus. Periksa/edit tabel di bawah lalu klik Simpan Anggota Terpilih.`, 'success');
                }
            } catch (err) {
                setScanStatus(err?.message || 'Gagal membaca foto KTP/KK secara lokal.', 'error');
            } finally {
                input.value = '';
            }
        }

        async function saveKkBatchMembers() {
            document.querySelectorAll('.kk-field').forEach((inp) => {
                const idx = Number(inp.dataset.idx);
                const f = inp.dataset.field;
                if (lastExtractedKkMembers[idx]) {
                    lastExtractedKkMembers[idx][f] = inp.value;
                }
            });

            const selected = [];
            document.querySelectorAll('.kk-row-check:checked').forEach((chk) => {
                const idx = Number(chk.dataset.idx);
                if (lastExtractedKkMembers[idx]) selected.push(lastExtractedKkMembers[idx]);
            });

            if (selected.length === 0) {
                setScanStatus('Pilih minimal satu anggota keluarga untuk disimpan.', 'error');
                return;
            }

            const btn = document.getElementById('btn-save-kk-batch');
            if (btn) btn.disabled = true;
            setScanStatus(`Menyimpan ${selected.length} data warga ke database...`, 'info');

            try {
                const res = await fetch(@js(route($wargaRoutePrefix . '.list.import_extracted')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    body: JSON.stringify({ members: selected }),
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    setScanStatus((json.message || 'Gagal menyimpan data.') + (json.errors?.length ? ' ' + json.errors.join(', ') : ''), 'error');
                    return;
                }
                setScanStatus(json.message + ' Memuat ulang daftar warga...', 'success');
                setTimeout(() => window.location.reload(), 900);
            } catch (err) {
                setScanStatus('Gagal menyimpan data hasil scan KK.', 'error');
            } finally {
                if (btn) btn.disabled = false;
            }
        }
    </script>
    @endif
</x-app-layout>
