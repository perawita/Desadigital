@php
    $adaKategori = $kategoris->isNotEmpty();
    $sort = $sort ?? 'terbaru';
    $adaFilter   = filled($search) || filled($kategori);
    $umkmJumlah  = method_exists($umkms, 'total') ? $umkms->total() : $umkms->count();
    $publishedCount = $umkms->getCollection()->where('is_published', true)->count();
    $hdr = $portal->getPageHeader('umkm');
    $featuredUmkms = $featuredUmkms ?? collect();
    $rawNamaDesa = trim((string) ($portal->nama_desa ?? ''));
    $displayNamaDesa = ($rawNamaDesa === '' || strcasecmp($rawNamaDesa, 'Desa Digital') === 0) ? 'Desa Karombo' : $rawNamaDesa;
@endphp

<x-operator-visual-editor
    title="UMKM Desa"
    :portal="$portal"
    :public-url="route('portal.umkm.index')"
    :total-count="$umkmJumlah"
    :published-count="$publishedCount"
    add-label="+ Tambah UMKM"
    add-onclick="openUmkmDrawer()"
>
    {{-- Tampilan Persis Portal Publik: Full-Width Welcome Left + UMKM Unggulan Showcase --}}
    <div data-wy-card data-wy-hero-section class="relative">
        <button type="button" data-wy-control onclick="openPageHeaderDrawer()"
                class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-extrabold hover:bg-[#FEC700] hover:text-[#052E16] transition cursor-pointer">
            ✎ Edit Banner UMKM
        </button>

        <section class="w-full bg-[#008035] text-white pt-8 sm:pt-11 pb-12 sm:pb-16 border-b border-[#FEC700]/25">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-white/80 mb-6">
                    <a href="{{ route('portal') }}" class="hover:text-[#FEC700] transition-colors">Beranda</a>
                    <span class="text-white/45" aria-hidden="true">/</span>
                    <span class="text-white/80">Potensi Desa</span>
                    <span class="text-white/45" aria-hidden="true">/</span>
                    <span class="font-semibold text-[#FEC700]">UMKM</span>
                </nav>

                <div class="max-w-3xl text-left py-2 sm:py-4">
                    @if(filled($hdr['title']))
                        <p class="text-[11px] font-mono font-bold uppercase tracking-[0.18em] text-[#FEC700] mb-2.5">
                            {{ $hdr['title'] }}
                        </p>
                    @endif

                    <h1 class="pd-display text-3xl sm:text-5xl font-extrabold text-white leading-[1.06]">
                        Selamat Datang di UMKM {{ $displayNamaDesa }}
                    </h1>

                    <p class="mt-4 text-sm sm:text-base text-white/90 leading-relaxed max-w-2xl">
                        {{ $hdr['description'] ?: 'Temukan produk unggulan, kuliner lokal, dan kerajinan tangan asli karya masyarakat ' . $displayNamaDesa . '.' }}
                    </p>

                    <div class="mt-7 flex flex-wrap items-center justify-start gap-5">
                        <a href="#produk-unggulan"
                           class="inline-flex items-center gap-2 h-11 sm:h-12 px-7 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-sm font-extrabold shadow-sm active:scale-[0.98] transition">
                            <span>Jelajahi Produk UMKM</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>

                        <a href="{{ route('operator.pariwisata.index') }}"
                           class="inline-flex items-center gap-1.5 text-sm font-bold text-white/90 hover:text-[#FEC700] transition-colors">
                            <span>{{ $hdr['aside_title'] ?: 'Lihat Pariwisata Desa' }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Section UMKM Unggulan (Header + Search Sisi Kiri + Cards Editor & Quick Detail) --}}
    <section id="produk-unggulan" class="bg-[#F6FBF7] pt-12 sm:pt-16 pb-16 sm:pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-left max-w-2xl mb-8 sm:mb-10">
                <p class="text-[11px] font-mono font-extrabold uppercase tracking-[0.2em] text-[#006B2C] mb-2">
                    Koleksi Pilihan Warga
                </p>
                <h2 class="pd-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035]">
                    UMKM Unggulan
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5 leading-relaxed">
                    Pelaku usaha lokal terbaik yang menghasilkan produk unggulan {{ $displayNamaDesa }}.
                </p>

                <form method="GET" action="{{ route('operator.umkm.index') }}" class="mt-6 max-w-lg flex items-center gap-2">
                    <div class="relative flex-1">
                        <label for="umkm-unggulan-search" class="sr-only">Cari UMKM unggulan</label>
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#008035]/60" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                        </svg>
                        <input id="umkm-unggulan-search"
                               type="search"
                               name="q"
                               value="{{ $search }}"
                               autocomplete="off"
                               placeholder="Cari nama UMKM, pemilik, produk, atau kategori..."
                               class="w-full h-11 pl-10 pr-4 rounded-xl border border-[#008035]/20 bg-white text-sm text-slate-800 placeholder:text-slate-400 shadow-xs focus:outline-none focus:border-[#008035] focus:ring-2 focus:ring-[#FEC700]/50">
                    </div>
                    <button type="submit"
                            class="h-11 px-5 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-sm font-extrabold transition shadow-xs cursor-pointer shrink-0">
                        Cari
                    </button>
                    @if($adaFilter)
                        <a href="{{ route('operator.umkm.index') }}"
                           class="h-11 px-4 rounded-xl border border-[#008035]/20 bg-white hover:bg-[#E3EFE6] text-[#008035] text-xs font-bold inline-flex items-center transition shrink-0">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            @if($featuredUmkms->isEmpty())
                <div class="bg-white rounded-2xl border border-[#008035]/15 p-12 text-center space-y-3">
                    <h3 class="pd-display text-2xl font-extrabold text-[#008035]">Belum ada UMKM yang cocok</h3>
                    <p class="text-sm text-slate-600">Tambahkan data UMKM baru atau ubah kata kunci pencarian.</p>
                    <button type="button" onclick="openUmkmDrawer()" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#008035] text-[#FEC700] text-xs font-extrabold cursor-pointer">
                        + Tambah UMKM Baru
                    </button>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($featuredUmkms as $idx => $item)
                        @php $umkmModel = $item['model']; @endphp
                        <article data-wy-card @if(!$umkmModel->is_published) data-wy-draft="1" @endif
                                 class="rounded-3xl bg-white p-5 sm:p-6 flex flex-col justify-between border border-[#008035]/12 shadow-[0_12px_36px_-12px_rgba(0,128,53,0.16)] transition hover:-translate-y-0.5">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3.5">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider {{ $umkmModel->is_unggulan ? 'bg-[#FEC700] text-[#052E16]' : 'bg-[#E3EFE6] text-[#008035]' }}">
                                            {{ $umkmModel->is_unggulan ? '★ Unggulan' : $item['label'] }}
                                        </span>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 truncate max-w-[140px]">
                                        {{ $item['kategori'] }}
                                    </span>
                                </div>

                                @if(!$umkmModel->is_published)
                                    <span data-wy-control class="mb-2.5 inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-extrabold uppercase tracking-wider">
                                        Disembunyikan di Web Publik
                                    </span>
                                @endif

                                <div class="relative rounded-2xl overflow-hidden bg-[#F6FBF7] aspect-[4/3] border border-[#008035]/8 mb-4">
                                    @if($item['gambar'])
                                        <img src="{{ $item['gambar'] }}" alt="{{ $item['nama'] }}" loading="lazy" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-[#E3EFE6] text-sm font-bold text-[#008035]">
                                            {{ $item['kategori'] }}
                                        </div>
                                    @endif
                                </div>

                                <div class="space-y-1.5">
                                    <h3 class="pd-display text-lg sm:text-xl font-extrabold text-[#008035] leading-snug line-clamp-1">
                                        {{ $item['nama'] }}
                                    </h3>
                                    <p class="text-xs font-semibold text-slate-500 truncate">
                                        {{ $item['pemilik'] }} &middot; {{ $item['produk_count'] }} Produk
                                    </p>
                                    @if(!empty($item['deskripsi']))
                                        <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed pt-0.5">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item['deskripsi']), 95) }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="space-y-3 mt-5">
                                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        @if($item['harga_mulai'])
                                            <span class="font-mono text-sm sm:text-base font-extrabold text-[#008035] tabular-nums block truncate">
                                                {{ $item['harga_mulai'] }}
                                            </span>
                                        @else
                                            <span class="text-xs sm:text-sm font-bold text-[#006B2C]">{{ $item['produk_count'] }} Produk</span>
                                        @endif
                                    </div>

                                    <a href="{{ $item['url'] }}"
                                       data-fc-detail-btn
                                       data-umkm-detail="{{ collect($item)->except('model')->toJson() }}"
                                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs sm:text-sm font-extrabold transition shadow-2xs shrink-0">
                                        <span>Lihat Detail</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>

                                <div data-wy-control-bar class="hidden pt-3 border-t border-dashed border-amber-300/80 flex-wrap items-center justify-between gap-2">
                                    <div class="text-[11px] font-bold {{ $umkmModel->is_published ? 'text-emerald-700' : 'text-amber-700' }}">
                                        {{ $umkmModel->is_published ? '● Tayang' : '○ Draft' }} · NIK: {{ $umkmModel->pemilik_nik }}
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <button type="button"
                                                onclick="openUmkmDrawer(this)"
                                                data-action="{{ route('operator.umkm.update', $umkmModel->id_umkm) }}"
                                                data-umkm="{{ collect($umkmModel->only(['id_umkm', 'id_penduduk', 'nama_usaha', 'kategori', 'pemilik_nama', 'pemilik_nik', 'lokasi', 'kontak_penjual', 'deskripsi', 'produk', 'galeri', 'is_published', 'is_unggulan']))->toJson() }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-[11px] font-extrabold cursor-pointer transition">
                                            ✎ Edit
                                        </button>
                                        <form method="POST" action="{{ route('operator.umkm.toggle', $umkmModel->id_umkm) }}" class="inline-flex">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer transition">
                                                {{ $umkmModel->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('operator.umkm.destroy', $umkmModel->id_umkm) }}" class="inline-flex" onsubmit="return confirm('Hapus UMKM ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold cursor-pointer transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($umkms->hasPages())
                    <div class="mt-12 pt-6 border-t border-[#008035]/15">{{ $umkms->links() }}</div>
                @endif
            @endif
        </div>
    </section>

    @include('partials._umkm_right_drawer')

    <x-slot:drawers>
        @include('operator._page_header_drawer', [
            'module' => 'umkm',
            'pageTitle' => 'UMKM Desa',
            'headerData' => $hdr,
        ])
        {{-- Slide-Over Drawer Tambah / Edit UMKM --}}
        <div id="umkm-drawer" data-drawer-display="flex" class="side-drawer-backdrop" role="dialog" aria-modal="true" aria-labelledby="umkm-drawer-title"
             style="display:none;position:fixed;inset:0;z-index:140;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;padding:0"
             onclick="if(event.target===this) window.closeSideDrawer(this)">
            <div class="bg-white side-drawer-panel shadow-2xl" style="width:100%;max-width:620px;height:100vh;max-height:100vh;overflow-y:auto;display:flex;flex-direction:column">
                <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0 border-b border-[#FEC700]/25">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#FEC700]">Editor UMKM Desa</p>
                        <h3 id="umkm-drawer-title" class="text-base font-extrabold">Tambah UMKM Baru</h3>
                    </div>
                    <button type="button" onclick="window.closeSideDrawer('umkm-drawer')"
                            class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer font-bold">&times;</button>
                </div>

                <form id="umkm-drawer-form" method="POST" action="{{ route('operator.umkm.store') }}" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-5 flex-1 flex flex-col justify-between bg-[#F6FBF7]">
                    <div class="space-y-4">
                        @csrf
                        <input type="hidden" name="_method" id="umkm-drawer-method" value="POST">

                        <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-4">
                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="f-label">Nama Usaha *</label>
                                    <input type="text" name="nama_usaha" id="umkm-nama" required class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Kategori</label>
                                    <input type="text" name="kategori" id="umkm-kategori" placeholder="Kuliner, Kerajinan..." class="f-input">
                                </div>
                            </div>

                            <div>
                                <label class="f-label">Pilih dari Data Penduduk (Opsional)</label>
                                <select name="id_penduduk" id="umkm-penduduk" class="f-input"
                                        onchange="const opt=this.options[this.selectedIndex]; if(opt.dataset.nama){ document.getElementById('umkm-pemilik-nama').value=opt.dataset.nama; document.getElementById('umkm-pemilik-nik').value=opt.dataset.nik; }">
                                    <option value="">-- Isi Manual / Tidak Ditautkan --</option>
                                    @foreach($penduduks as $p)
                                        <option value="{{ $p->id_penduduk }}" data-nama="{{ $p->nama }}" data-nik="{{ $p->no_nik }}">{{ $p->nama }} ({{ $p->no_nik }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="f-label">Nama Pemilik *</label>
                                    <input type="text" name="pemilik_nama" id="umkm-pemilik-nama" required class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">NIK Pemilik *</label>
                                    <input type="text" name="pemilik_nik" id="umkm-pemilik-nik" required class="f-input">
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="f-label">Lokasi Usaha *</label>
                                    <input type="text" name="lokasi" id="umkm-lokasi" required class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Kontak Penjual *</label>
                                    <input type="text" name="kontak_penjual" id="umkm-kontak" required placeholder="0812..." class="f-input">
                                </div>
                            </div>

                            <div>
                                <label class="f-label">Deskripsi Usaha</label>
                                <textarea name="deskripsi" id="umkm-deskripsi" rows="3" class="f-input"></textarea>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="f-label mb-0">Produk yang Dijual</label>
                                <button type="button" onclick="addUmkmProdukRow()" class="px-2.5 py-1 rounded-lg bg-[#E3EFE6] hover:bg-[#008035] text-[#008035] hover:text-[#FEC700] text-[11px] font-bold cursor-pointer transition">+ Produk</button>
                            </div>
                            <div id="umkm-produk-rows" class="space-y-2"></div>
                        </div>

                        <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-3">
                            <div>
                                <label class="f-label">Unggah Foto Galeri UMKM</label>
                                <input type="file" name="galeri_baru[]" multiple accept="image/*" class="f-input">
                            </div>
                            <div id="umkm-existing-galeri" class="hidden grid grid-cols-3 gap-2.5 pt-2"></div>

                            <div class="flex flex-wrap items-center gap-4 pt-1">
                                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="is_published" id="umkm-published" value="1" class="accent-green-700 w-4 h-4" checked>
                                    Publikasikan ke Portal Publik
                                </label>
                                <label class="inline-flex items-center gap-2 text-sm font-semibold text-[#008035] cursor-pointer">
                                    <input type="checkbox" name="is_unggulan" id="umkm-unggulan" value="1" class="accent-green-700 w-4 h-4" checked>
                                    Tandai sebagai UMKM Unggulan
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-2">
                        <button type="button" onclick="window.closeSideDrawer('umkm-drawer')" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer shadow-xs">Simpan Data UMKM</button>
                    </div>
                </form>
            </div>
        </div>
    </x-slot:drawers>

    @push('dw_scripts')
    <script>
        const umkmStorageBase = @json(asset('storage'));

        function addUmkmProdukRow(nama = '', harga = '', deskripsi = '') {
            const wrap = document.getElementById('umkm-produk-rows');
            if (!wrap) return;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-3 gap-2';

            const i1 = document.createElement('input');
            i1.type = 'text'; i1.name = 'produk_nama[]'; i1.value = nama || ''; i1.placeholder = 'Nama produk'; i1.className = 'f-input';
            const i2 = document.createElement('input');
            i2.type = 'text'; i2.name = 'produk_harga[]'; i2.value = harga || ''; i2.placeholder = 'Harga (Rp 15.000)'; i2.className = 'f-input';
            const i3 = document.createElement('input');
            i3.type = 'text'; i3.name = 'produk_deskripsi[]'; i3.value = deskripsi || ''; i3.placeholder = 'Keterangan singkat'; i3.className = 'f-input';

            row.append(i1, i2, i3);
            wrap.appendChild(row);
        }

        function openUmkmDrawer(btn) {
            const drawer = document.getElementById('umkm-drawer');
            const form = document.getElementById('umkm-drawer-form');
            const methodInput = document.getElementById('umkm-drawer-method');
            const titleEl = document.getElementById('umkm-drawer-title');
            const produkWrap = document.getElementById('umkm-produk-rows');
            const galeriWrap = document.getElementById('umkm-existing-galeri');

            if (produkWrap) produkWrap.innerHTML = '';
            if (galeriWrap) { galeriWrap.innerHTML = ''; galeriWrap.classList.add('hidden'); }

            if (btn && btn.dataset && btn.dataset.action) {
                const d = JSON.parse(btn.dataset.umkm || '{}');
                titleEl.textContent = 'Edit UMKM: ' + (d.nama_usaha || '');
                form.action = btn.dataset.action;
                methodInput.value = 'PUT';
                document.getElementById('umkm-nama').value = d.nama_usaha || '';
                document.getElementById('umkm-kategori').value = d.kategori || '';
                document.getElementById('umkm-penduduk').value = d.id_penduduk || '';
                document.getElementById('umkm-pemilik-nama').value = d.pemilik_nama || '';
                document.getElementById('umkm-pemilik-nik').value = d.pemilik_nik || '';
                document.getElementById('umkm-lokasi').value = d.lokasi || '';
                document.getElementById('umkm-kontak').value = d.kontak_penjual || '';
                document.getElementById('umkm-deskripsi').value = d.deskripsi || '';
                document.getElementById('umkm-published').checked = !!d.is_published;
                document.getElementById('umkm-unggulan').checked = d.is_unggulan !== undefined ? !!d.is_unggulan : true;

                const prods = Array.isArray(d.produk) && d.produk.length ? d.produk : [{ nama: '', harga: '', deskripsi: '' }];
                prods.forEach((p) => addUmkmProdukRow(p.nama, p.harga, p.deskripsi));

                if (Array.isArray(d.galeri) && d.galeri.length && galeriWrap) {
                    galeriWrap.classList.remove('hidden');
                    d.galeri.forEach((path) => {
                        const lbl = document.createElement('label');
                        lbl.className = 'block border border-slate-200 rounded-lg p-1.5 text-[11px] bg-slate-50 cursor-pointer';
                        const img = document.createElement('img');
                        img.src = `${umkmStorageBase}/${path}`;
                        img.className = 'w-full h-16 object-cover rounded mb-1';
                        const span = document.createElement('span');
                        span.className = 'inline-flex items-center gap-1';
                        const chk = document.createElement('input');
                        chk.type = 'checkbox';
                        chk.name = 'hapus_galeri[]';
                        chk.value = path;
                        span.append(chk, document.createTextNode(' Hapus'));
                        lbl.append(img, span);
                        galeriWrap.appendChild(lbl);
                    });
                }
            } else {
                titleEl.textContent = 'Tambah UMKM Baru';
                form.action = "{{ route('operator.umkm.store') }}";
                methodInput.value = 'POST';
                document.getElementById('umkm-nama').value = '';
                document.getElementById('umkm-kategori').value = '';
                document.getElementById('umkm-penduduk').value = '';
                document.getElementById('umkm-pemilik-nama').value = '';
                document.getElementById('umkm-pemilik-nik').value = '';
                document.getElementById('umkm-lokasi').value = '';
                document.getElementById('umkm-kontak').value = '';
                document.getElementById('umkm-deskripsi').value = '';
                document.getElementById('umkm-published').checked = true;
                document.getElementById('umkm-unggulan').checked = true;
                addUmkmProdukRow();
            }

            if (window.openSideDrawer) window.openSideDrawer(drawer);
            if (window.syncCustomTextareas) window.syncCustomTextareas(drawer);
        }
    </script>
    @endpush
</x-operator-visual-editor>
