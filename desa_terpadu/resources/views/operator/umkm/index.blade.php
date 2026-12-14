@php
    $adaKategori = $kategoris->isNotEmpty();
    $adaFilter   = filled($search) || filled($kategori);
    $umkmJumlah  = method_exists($umkms, 'total') ? $umkms->total() : $umkms->count();
    $publishedCount = $umkms->getCollection()->where('is_published', true)->count();
    $hdr = $portal->getPageHeader('umkm');

    $chipBase = 'inline-flex items-center h-10 px-4 rounded-lg text-sm font-semibold whitespace-nowrap transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C]';
    $chipOn   = 'bg-[#008035] text-white';
    $chipOff  = 'bg-[#F6FBF7] text-[#008035] ring-1 ring-inset ring-[#008035]/15 hover:bg-[#E3EFE6]';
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
    {{-- Tampilan Persis Portal Publik: Hero UMKM + Filter + Bento Card Grid --}}
    <div data-wy-card data-wy-hero-section class="relative">
        <button type="button" data-wy-control onclick="openPageHeaderDrawer()"
                class="hidden absolute top-3 right-4 z-30 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-extrabold hover:bg-[#FEC700] hover:text-[#052E16] transition cursor-pointer">
            ✎ Edit Banner UMKM
        </button>
        <x-portal-page-hero
            :eyebrow="e($hdr['eyebrow'])"
            :title="$hdr['title']"
            :description="$hdr['description']"
            :breadcrumbs="[
                ['label' => 'Beranda', 'url' => route('portal')],
                ['label' => 'Potensi Desa'],
                ['label' => 'UMKM'],
            ]"
            :flush-bottom="true"
        >
            <x-slot:aside>
                <x-portal-action-card
                    :href="route('portal.pariwisata.index')"
                    variant="pariwisata"
                    :title="$hdr['aside_title'] ?: 'Lihat Pariwisata Desa'"
                    :subtitle="$hdr['aside_subtitle'] ?: 'Destinasi & wisata unggulan desa'"
                    :compact="true"
                    class="w-full sm:w-auto"
                />
            </x-slot:aside>

            <x-slot:bottom>
                <form method="GET" action="{{ route('operator.umkm.index') }}" class="py-5 border-t border-white/10 flex flex-wrap items-center gap-3">
                    @if($kategori)
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                    @endif
                    <div class="w-full sm:w-96">
                        <x-portal-search-field
                            id="umkm-search"
                            name="q"
                            :value="$search"
                            placeholder="Cari nama usaha, pemilik, atau lokasi..."
                            aria-label="Cari UMKM"
                            surface="dark"
                        />
                    </div>
                    <button type="submit" class="h-11 px-6 rounded-xl bg-[#FEC700] text-[#052E16] font-extrabold text-sm hover:bg-[#FFD426] transition shadow-sm cursor-pointer">Cari</button>
                </form>
            </x-slot:bottom>
        </x-portal-page-hero>
    </div>

    @if($adaKategori)
        <div class="bg-white border-b border-[#008035]/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center gap-2 overflow-x-auto no-scrollbar">
                <a href="{{ route('operator.umkm.index', array_filter(['q' => $search])) }}"
                   class="{{ $chipBase }} {{ !$kategori ? $chipOn : $chipOff }}">Semua</a>
                @foreach($kategoris as $kat)
                    <a href="{{ route('operator.umkm.index', array_filter(['q' => $search, 'kategori' => $kat])) }}"
                       class="{{ $chipBase }} {{ $kategori === $kat ? $chipOn : $chipOff }}">{{ $kat }}</a>
                @endforeach
            </div>
        </div>
    @endif

    <div class="bg-[#F6FBF7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 mb-8">
                <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                    <h2 class="pd-display text-3xl sm:text-4xl font-extrabold text-[#008035] leading-none">
                        {{ number_format($umkmJumlah, 0, ',', '.') }} usaha
                    </h2>
                    @if(filled($kategori))
                        <span class="pd-display text-xl sm:text-2xl font-bold text-[#006B2C]/60">{{ $kategori }}</span>
                    @endif
                </div>

                @if($adaFilter)
                    <a href="{{ route('operator.umkm.index') }}" class="text-sm font-semibold text-[#006B2C] underline underline-offset-4 decoration-[#FEC700] decoration-2 hover:text-[#008035]">Hapus semua filter</a>
                @endif
            </div>

            @if($umkms->isEmpty())
                <div class="bg-white rounded-2xl border border-[#008035]/15 p-12 text-center space-y-3">
                    <h3 class="pd-display text-2xl font-extrabold text-[#008035]">Belum ada UMKM yang cocok</h3>
                    <p class="text-sm text-slate-600">Tambahkan data UMKM baru atau ubah kata kunci pencarian.</p>
                    <button type="button" onclick="openUmkmDrawer()" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#008035] text-[#FEC700] text-xs font-extrabold cursor-pointer">
                        + Tambah UMKM Baru
                    </button>
                </div>
            @else
                @php $umkmTotal = $umkms->count(); @endphp
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($umkms as $idx => $umkm)
                        @php
                            $isFeaturedUmkm = $idx === 0 && $umkms->currentPage() === 1 && ($umkmTotal === 1 || $umkmTotal === 4 || $umkmTotal === 5);
                            $umkmSpan = '';
                            if ($isFeaturedUmkm) {
                                $umkmSpan = $umkmTotal === 5 ? 'md:col-span-2 lg:col-span-2' : 'md:col-span-2 lg:col-span-3';
                            }
                        @endphp
                        @include('partials.umkm-card', [
                            'umkm' => $umkm,
                            'isFeatured' => $isFeaturedUmkm,
                            'spanClass' => $umkmSpan,
                            'wysiwygMode' => true,
                        ])
                    @endforeach
                </div>

                @if($umkms->hasPages())
                    <div class="mt-12 pt-6 border-t border-[#008035]/15">{{ $umkms->links() }}</div>
                @endif
            @endif
        </div>
    </div>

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

                            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer pt-1">
                                <input type="checkbox" name="is_published" id="umkm-published" value="1" class="accent-green-700 w-4 h-4" checked>
                                Publikasikan ke Portal Publik
                            </label>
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
                addUmkmProdukRow();
            }

            if (window.openSideDrawer) window.openSideDrawer(drawer);
            if (window.syncCustomTextareas) window.syncCustomTextareas(drawer);
        }
    </script>
    @endpush
</x-operator-visual-editor>
