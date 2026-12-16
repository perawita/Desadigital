@php
    $themeMap = [
        'babinsa' => [
            'iconBg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'badge'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'btn'    => 'bg-emerald-700 hover:bg-emerald-800 shadow-emerald-900/10',
        ],
        'bhabinkamtibmas' => [
            'iconBg' => 'bg-blue-50 text-blue-700 border-blue-200',
            'badge'  => 'bg-blue-100 text-blue-800 border-blue-200',
            'btn'    => 'bg-blue-700 hover:bg-blue-800 shadow-blue-900/10',
        ],
        'ambulan' => [
            'iconBg' => 'bg-rose-50 text-rose-600 border-rose-200',
            'badge'  => 'bg-rose-100 text-rose-800 border-rose-200',
            'btn'    => 'bg-rose-600 hover:bg-rose-700 shadow-rose-900/10',
        ],
        'damkar' => [
            'iconBg' => 'bg-orange-50 text-orange-600 border-orange-200',
            'badge'  => 'bg-orange-100 text-orange-800 border-orange-200',
            'btn'    => 'bg-orange-600 hover:bg-orange-700 shadow-orange-900/10',
        ],
        'lainnya' => [
            'iconBg' => 'bg-slate-100 text-slate-700 border-slate-200',
            'badge'  => 'bg-slate-100 text-slate-800 border-slate-200',
            'btn'    => 'bg-slate-800 hover:bg-slate-900 shadow-slate-900/10',
        ],
    ];

    $kategoriKeys = $kontaks->pluck('kategori')->unique()->values();
    $publishedCount = $kontaks->where('is_published', true)->count();
    $hdr = $portal->getPageHeader('kontak_darurat');
@endphp

<x-operator-visual-editor
    title="Kontak Darurat"
    :portal="$portal"
    :public-url="route('portal.kontak_darurat')"
    :total-count="$kontaks->count()"
    :published-count="$publishedCount"
    add-label="+ Tambah Kontak Darurat"
    add-onclick="openKontakDrawer()"
>
    {{-- Tampilan Persis Portal Publik: Hero Kontak Darurat + Grid Kartu --}}
    <div data-wy-card data-wy-hero-section class="relative">
        <button type="button" data-wy-control onclick="openPageHeaderDrawer()"
                class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-extrabold hover:bg-[#FEC700] hover:text-[#052E16] transition cursor-pointer">
            ✎ Edit Banner Kontak Darurat
        </button>
        <x-portal-page-hero
            :eyebrow="'<span class=&quot;inline-flex items-center gap-2&quot;><span class=&quot;relative flex h-2 w-2&quot; aria-hidden=&quot;true&quot;><span class=&quot;animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75&quot;></span><span class=&quot;relative inline-flex rounded-full h-2 w-2 bg-rose-500&quot;></span></span><span data-header-bind=&quot;eyebrow_text&quot;>' . e($hdr['eyebrow']) . '</span></span>'"
            :title="$hdr['title']"
            :description="$hdr['description']"
            :breadcrumbs="[
                ['label' => 'Beranda', 'url' => route('portal')],
                ['label' => 'Kontak Darurat'],
            ]"
        >
            <x-slot:aside>
                <div class="bg-white/[0.08] backdrop-blur-md rounded-2xl p-4 shadow-[0_10px_28px_-8px_rgba(0,0,0,0.28)]">
                    <p data-header-bind="aside_title" class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#FEC700] mb-2.5">{{ $hdr['aside_title'] ?: 'Panggilan Darurat Nasional' }}</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="tel:112" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/12 hover:bg-[#FEC700] text-white hover:text-[#052E16] text-xs font-bold transition"><span class="font-mono">112</span><span class="font-normal opacity-85">Terpadu</span></a>
                        <a href="tel:110" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/12 hover:bg-[#FEC700] text-white hover:text-[#052E16] text-xs font-bold transition"><span class="font-mono">110</span><span class="font-normal opacity-85">Polisi</span></a>
                        <a href="tel:113" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/12 hover:bg-[#FEC700] text-white hover:text-[#052E16] text-xs font-bold transition"><span class="font-mono">113</span><span class="font-normal opacity-85">Damkar</span></a>
                        <a href="tel:119" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/12 hover:bg-[#FEC700] text-white hover:text-[#052E16] text-xs font-bold transition"><span class="font-mono">119</span><span class="font-normal opacity-85">Medis</span></a>
                    </div>
                </div>
            </x-slot:aside>
        </x-portal-page-hero>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        @if($kontaks->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center shadow-[0_8px_28px_-8px_rgba(0,128,53,0.10)]">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-red-50 text-red-600 border border-red-100 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Belum Ada Kontak Darurat</h2>
                <p class="text-sm text-slate-500 mt-1 mb-5">Klik tombol <strong>+ Tambah Kontak Darurat</strong> di toolbar atas untuk menambahkan nomor layanan.</p>
                <button type="button" onclick="openKontakDrawer()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#008035] text-[#FEC700] text-xs font-extrabold cursor-pointer">
                    + Tambah Kontak Darurat
                </button>
            </div>
        @else
            {{-- Filter Kategori & Pencarian --}}
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 border-b border-slate-200/90 pb-4">
                <nav class="flex items-center gap-5 sm:gap-7 overflow-x-auto pb-1 -mb-1 no-scrollbar" role="tablist" aria-label="Filter kategori kontak darurat">
                    <button type="button" role="tab" data-kontak-filter="all" aria-selected="true"
                            class="group relative pb-3 inline-flex items-center gap-2 text-sm font-bold text-[#008035] whitespace-nowrap transition cursor-pointer">
                        <span>Semua</span>
                        <span data-tab-badge class="text-xs font-mono font-bold text-[#006B2C] tabular-nums">{{ $kontaks->count() }}</span>
                        <span data-tab-line class="absolute inset-x-0 -bottom-px h-[2.5px] rounded-full bg-[#008035] transition-all duration-200"></span>
                    </button>
                    @foreach($kategoriKeys as $katKey)
                        @php
                            $katLabel = $kategoriList[$katKey] ?? ucfirst((string) $katKey);
                            $katCount = $kontaks->where('kategori', $katKey)->count();
                        @endphp
                        <button type="button" role="tab" data-kontak-filter="{{ $katKey }}" aria-selected="false"
                                class="group relative pb-3 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-[#008035] whitespace-nowrap transition cursor-pointer">
                            <span>{{ $katLabel }}</span>
                            <span data-tab-badge class="text-xs font-mono font-semibold text-slate-400 group-hover:text-[#006B2C] tabular-nums">{{ $katCount }}</span>
                            <span data-tab-line class="absolute inset-x-0 -bottom-px h-[2.5px] rounded-full bg-[#008035] opacity-0 scale-x-75 transition-all duration-200"></span>
                        </button>
                    @endforeach
                </nav>

                <div class="w-full lg:w-80 shrink-0">
                    <x-portal-search-field id="kontak-search" placeholder="Cari instansi, petugas, pos, atau nomor..." aria-label="Cari kontak darurat" />
                </div>
            </div>

            {{-- Grid Kartu Kontak Darurat (Identik Portal Publik + Kontrol Edit Admin) --}}
            <div id="kontak-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($kontaks as $kontak)
                    @php
                        $theme = $themeMap[$kontak->kategori] ?? $themeMap['lainnya'];
                        $cleanPhone = preg_replace('/[^0-9+]/', '', (string) $kontak->nomor_telepon);
                        $searchBlob = mb_strtolower(
                            $kontak->kategori_label . ' ' .
                            $kontak->nama_instansi . ' ' .
                            ($kontak->nama_petugas ?? '') . ' ' .
                            ($kontak->alamat_pos ?? '') . ' ' .
                            ($kontak->keterangan ?? '') . ' ' .
                            $kontak->nomor_telepon
                        );
                    @endphp
                    <x-portal-card tag="article"
                                   :interactive="true"
                                   padding="p-5 sm:p-6"
                                   data-kontak-card
                                   data-wy-card
                                   :data-wy-draft="!$kontak->is_published ? '1' : null"
                                   data-kategori="{{ $kontak->kategori }}"
                                   data-search="{{ $searchBlob }}"
                                   class="group flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-4 mb-4">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-12 h-12 rounded-2xl border flex items-center justify-center flex-shrink-0 {{ $theme['iconBg'] }}">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-bold uppercase tracking-wider {{ $theme['badge'] }}">
                                                {{ $kontak->kategori_label }}
                                            </span>
                                            @if(!$kontak->is_published)
                                                <span data-wy-control class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-extrabold uppercase tracking-wider">
                                                    Disembunyikan
                                                </span>
                                            @endif
                                        </div>
                                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 mt-1.5 leading-snug">
                                            {{ $kontak->nama_instansi }}
                                        </h2>
                                    </div>
                                </div>
                                <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $kontak->is_published ? 'bg-green-50 text-green-700 border-green-200' : 'bg-slate-100 text-slate-600 border-slate-200' }} border text-[11px] font-semibold flex-shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $kontak->is_published ? 'bg-green-600' : 'bg-slate-400' }}"></span>
                                    <span>{{ $kontak->is_published ? 'Aktif' : 'Draft' }}</span>
                                </span>
                            </div>

                            <div class="space-y-2 text-sm text-slate-600 bg-slate-50/80 rounded-xl p-4 border border-slate-100">
                                @if($kontak->nama_petugas)
                                    <div class="flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span>Petugas: <strong class="font-semibold text-slate-800">{{ $kontak->nama_petugas }}</strong></span>
                                    </div>
                                @endif
                                @if($kontak->alamat_pos)
                                    <div class="flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span>{{ $kontak->alamat_pos }}</span>
                                    </div>
                                @endif
                                @if($kontak->keterangan)
                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pt-1 border-t border-slate-200/70">
                                        {{ $kontak->keterangan }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <div class="mt-5 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                                <a href="tel:{{ $cleanPhone }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-white font-bold text-sm shadow-sm transition {{ $theme['btn'] }}">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span class="tabular-nums">{{ $kontak->nomor_telepon }}</span>
                                </a>
                                <button type="button" data-copy-phone="{{ $kontak->nomor_telepon }}"
                                        class="inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm transition cursor-pointer">
                                    <span data-copy-label>Salin</span>
                                </button>
                            </div>

                            {{-- Toolbar Admin Inline (Otomatis Hilang saat Mode Preview) --}}
                            <div data-wy-control-bar class="hidden mt-4 pt-3 border-t border-dashed border-amber-300/80 flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-bold {{ $kontak->is_published ? 'text-emerald-700' : 'text-amber-700' }}">
                                    Urutan #{{ $kontak->urutan }} · {{ $kontak->is_published ? 'Tayang' : 'Draft' }}
                                </span>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <button type="button"
                                            onclick="openKontakDrawer(this)"
                                            data-action="{{ route('operator.kontak_darurat.update', $kontak->id_kontak_darurat) }}"
                                            data-kontak="{{ json_encode($kontak->only(['kategori', 'nama_instansi', 'nama_petugas', 'nomor_telepon', 'alamat_pos', 'keterangan', 'urutan', 'is_published'])) }}"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-[11px] font-extrabold cursor-pointer transition">
                                        ✎ Edit
                                    </button>
                                    <form method="POST" action="{{ route('operator.kontak_darurat.toggle', $kontak->id_kontak_darurat) }}" class="inline-flex">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer transition">
                                            {{ $kontak->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('operator.kontak_darurat.destroy', $kontak->id_kontak_darurat) }}" class="inline-flex" onsubmit="return confirm('Hapus kontak darurat ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold cursor-pointer transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </x-portal-card>
                @endforeach
            </div>
        @endif
    </div>

    <x-slot:drawers>
        @include('operator._page_header_drawer', [
            'module' => 'kontak_darurat',
            'pageTitle' => 'Kontak Darurat',
            'headerData' => $hdr,
        ])
        {{-- Slide-Over Drawer Tambah / Edit Kontak Darurat --}}
        <div id="kontak-darurat-drawer" data-drawer-display="flex" class="side-drawer-backdrop" role="dialog" aria-modal="true" aria-labelledby="kontak-drawer-title"
             style="display:none;position:fixed;inset:0;z-index:140;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;padding:0"
             onclick="if(event.target===this) window.closeSideDrawer(this)">
            <div class="bg-white side-drawer-panel shadow-2xl" style="width:100%;max-width:480px;height:100vh;max-height:100vh;overflow-y:auto;display:flex;flex-direction:column">
                <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0 border-b border-[#FEC700]/25">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#FEC700]">Editor Kontak Darurat</p>
                        <h3 id="kontak-drawer-title" class="text-base font-extrabold">Tambah Kontak Darurat</h3>
                    </div>
                    <button type="button" onclick="window.closeSideDrawer('kontak-darurat-drawer')"
                            class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer font-bold">&times;</button>
                </div>

                <form id="kontak-drawer-form" method="POST" action="{{ route('operator.kontak_darurat.store') }}" class="p-5 sm:p-6 space-y-4 flex-1 flex flex-col justify-between bg-[#F6FBF7]">
                    <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-4">
                        @csrf
                        <input type="hidden" name="_method" id="kontak-drawer-method" value="POST">

                        <div>
                            <label class="f-label">Kategori *</label>
                            <select name="kategori" id="kontak-kategori" required class="f-input">
                                @foreach($kategoriList as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="f-label">Nama Instansi / Pos *</label>
                            <input type="text" name="nama_instansi" id="kontak-instansi" required placeholder="Contoh: Pos Babinsa Desa" class="f-input">
                        </div>
                        <div>
                            <label class="f-label">Nomor Telepon *</label>
                            <input type="text" name="nomor_telepon" id="kontak-telepon" required placeholder="Contoh: 08123456789" class="f-input">
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label class="f-label">Nama Petugas</label>
                                <input type="text" name="nama_petugas" id="kontak-petugas" class="f-input">
                            </div>
                            <div>
                                <label class="f-label">Urutan Tampil</label>
                                <input type="number" name="urutan" id="kontak-urutan" min="1" max="999" class="f-input">
                            </div>
                        </div>
                        <div>
                            <label class="f-label">Alamat Pos</label>
                            <input type="text" name="alamat_pos" id="kontak-alamat" class="f-input">
                        </div>
                        <div>
                            <label class="f-label">Keterangan</label>
                            <input type="text" name="keterangan" id="kontak-keterangan" placeholder="Siaga 24 Jam" class="f-input">
                        </div>
                        <label class="text-sm font-semibold flex items-center gap-2 pt-1 cursor-pointer">
                            <input type="checkbox" name="is_published" id="kontak-published" value="1" class="accent-green-700 w-4 h-4" checked> Publikasikan ke Portal Publik
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-slate-200">
                        <button type="button" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 cursor-pointer" onclick="window.closeSideDrawer('kontak-darurat-drawer')">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer shadow-xs">Simpan Kontak</button>
                    </div>
                </form>
            </div>
        </div>
    </x-slot:drawers>

    @push('dw_scripts')
    <script>
        function openKontakDrawer(btn) {
            const drawer = document.getElementById('kontak-darurat-drawer');
            const form = document.getElementById('kontak-drawer-form');
            const methodInput = document.getElementById('kontak-drawer-method');
            const titleEl = document.getElementById('kontak-drawer-title');

            if (btn && btn.dataset && btn.dataset.action) {
                const d = JSON.parse(btn.dataset.kontak || '{}');
                titleEl.textContent = 'Edit Kontak Darurat';
                form.action = btn.dataset.action;
                methodInput.value = 'PUT';
                document.getElementById('kontak-kategori').value = d.kategori || 'babinsa';
                document.getElementById('kontak-instansi').value = d.nama_instansi || '';
                document.getElementById('kontak-telepon').value = d.nomor_telepon || '';
                document.getElementById('kontak-petugas').value = d.nama_petugas || '';
                document.getElementById('kontak-urutan').value = d.urutan || '';
                document.getElementById('kontak-alamat').value = d.alamat_pos || '';
                document.getElementById('kontak-keterangan').value = d.keterangan || '';
                document.getElementById('kontak-published').checked = !!d.is_published;
            } else {
                titleEl.textContent = 'Tambah Kontak Darurat';
                form.action = "{{ route('operator.kontak_darurat.store') }}";
                methodInput.value = 'POST';
                document.getElementById('kontak-kategori').value = 'babinsa';
                document.getElementById('kontak-instansi').value = '';
                document.getElementById('kontak-telepon').value = '';
                document.getElementById('kontak-petugas').value = '';
                document.getElementById('kontak-urutan').value = '';
                document.getElementById('kontak-alamat').value = '';
                document.getElementById('kontak-keterangan').value = '';
                document.getElementById('kontak-published').checked = true;
            }

            if (window.openSideDrawer) window.openSideDrawer(drawer);
        }

        (function () {
            let activeCat = 'all';
            const tabs = Array.from(document.querySelectorAll('[data-kontak-filter]'));
            const cards = Array.from(document.querySelectorAll('[data-kontak-card]'));
            const searchInput = document.getElementById('kontak-search');

            function filterCards() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                cards.forEach((c) => {
                    const catOk = activeCat === 'all' || c.dataset.kategori === activeCat;
                    const qOk = !q || (c.dataset.search || '').includes(q);
                    c.classList.toggle('hidden', !(catOk && qOk));
                });
            }

            tabs.forEach((t) => {
                t.addEventListener('click', () => {
                    activeCat = t.dataset.kontakFilter;
                    tabs.forEach((x) => {
                        const on = x === t;
                        x.setAttribute('aria-selected', on ? 'true' : 'false');
                        x.classList.toggle('font-bold', on);
                        x.classList.toggle('text-[#008035]', on);
                        x.classList.toggle('font-semibold', !on);
                        x.classList.toggle('text-slate-500', !on);
                        const line = x.querySelector('[data-tab-line]');
                        if (line) line.classList.toggle('opacity-0', !on);
                    });
                    filterCards();
                });
            });

            searchInput?.addEventListener('input', filterCards);

            document.querySelectorAll('[data-copy-phone]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const num = btn.getAttribute('data-copy-phone');
                    if (navigator.clipboard && num) {
                        navigator.clipboard.writeText(num);
                        const lbl = btn.querySelector('[data-copy-label]');
                        if (lbl) {
                            lbl.textContent = 'Tersalin!';
                            setTimeout(() => { lbl.textContent = 'Salin'; }, 1500);
                        }
                    }
                });
            });
        })();
    </script>
    @endpush
</x-operator-visual-editor>
