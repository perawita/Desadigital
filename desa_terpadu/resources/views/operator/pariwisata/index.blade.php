@php
    $wisataTotal = $pariwisatas->count();
    $publishedCount = $pariwisatas->getCollection()->where('is_published', true)->count();
    $heroDestinations = $heroDestinations ?? collect();
    $kategoris = $kategoris ?? collect();
    $kategori = $kategori ?? '';
    $sort = $sort ?? 'terbaru';
    $hdr = $portal->getPageHeader('pariwisata');
    $rawNamaDesa = trim((string) ($portal->nama_desa ?? ''));
    $displayNamaDesa = ($rawNamaDesa === '' || strcasecmp($rawNamaDesa, 'Desa Digital') === 0) ? 'Desa Karombo' : $rawNamaDesa;
@endphp

<x-operator-visual-editor
    title="Pariwisata Desa"
    :portal="$portal"
    :public-url="route('portal.pariwisata.index')"
    :total-count="$pariwisatas->total()"
    :published-count="$publishedCount"
    add-label="+ Tambah Pariwisata"
    add-onclick="openPariwisataDrawer()"
>
    {{-- Tampilan Persis Portal Publik: Immersive Hero Showcase + Daftar Wisata --}}
    <div data-wy-card data-wy-hero-section class="relative">
        <button type="button" data-wy-control onclick="openPageHeaderDrawer()"
                class="hidden absolute top-3 right-4 z-30 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-extrabold hover:bg-[#FEC700] hover:text-[#052E16] transition cursor-pointer">
            ✎ Edit Banner Pariwisata
        </button>

        @include('partials._pariwisata_hero_showcase', [
            'portal'           => $portal,
            'heroDestinations' => $heroDestinations,
            'wisataHdr'        => $hdr,
            'inEditor'         => true,
        ])
    </div>

    <section id="daftar-wisata" class="bg-white border-b border-[#008035]/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="pd-display text-xl sm:text-2xl font-extrabold text-[#008035]">{{ $hdr['title'] ?: ('Pariwisata ' . $displayNamaDesa) }}</h2>
                    @if(filled($hdr['description']))
                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5">{{ $hdr['description'] }}</p>
                    @endif
                </div>
                <a href="{{ route('operator.umkm.index') }}"
                   class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#008035] hover:underline">
                    <span>{{ $hdr['aside_title'] ?: 'Lihat UMKM Desa' }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
            <form method="GET" action="{{ route('operator.pariwisata.index') }}" class="flex flex-wrap items-center gap-3">
                @if(filled($kategori))
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                @endif
                <div class="w-full sm:w-80">
                    <x-portal-search-field
                        id="pariwisata-search"
                        name="q"
                        :value="$search"
                        placeholder="Cari nama wisata, pengelola, atau lokasi..."
                        aria-label="Cari destinasi pariwisata"
                        surface="light"
                    />
                </div>
                <button type="submit" class="h-11 px-6 rounded-xl bg-[#008035] text-[#FEC700] font-extrabold text-sm hover:bg-[#006B2C] transition-colors cursor-pointer">Cari Wisata</button>
                @if(filled($search) || filled($kategori))
                    <a href="{{ route('operator.pariwisata.index') }}" class="text-xs font-bold text-[#006B2C] underline underline-offset-4 decoration-[#FEC700] decoration-2">Reset Filter</a>
                @endif
            </form>
        </div>
    </section>

    @include('partials.potensi-filter-bar', [
        'kategoris'  => $kategoris,
        'kategori'   => $kategori,
        'search'     => $search,
        'sort'       => $sort,
        'routeName'  => 'operator.pariwisata.index',
        'labelSemua' => 'Semua Destinasi',
        'navAria'    => 'Kategori Pariwisata',
    ])

    <div class="bg-[#F6FBF7]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        @if($pariwisatas->isEmpty())
            <div class="bg-white rounded-2xl ring-1 ring-inset ring-[#008035]/12 p-12 text-center space-y-3">
                <p class="text-base font-bold text-[#008035]">Belum ada destinasi pariwisata yang tersimpan.</p>
                <p class="text-sm text-slate-600">Tambahkan destinasi wisata baru untuk ditampilkan di portal desa.</p>
                <button type="button" onclick="openPariwisataDrawer()" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#008035] text-[#FEC700] text-xs font-extrabold cursor-pointer">
                    + Tambah Pariwisata
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6">
                @foreach($pariwisatas as $idx => $wisata)
                    @php
                        $isFeaturedWisata = $idx === 0 && $pariwisatas->currentPage() === 1 && ($wisataTotal === 1 || $wisataTotal === 3 || $wisataTotal === 4 || $wisataTotal === 5);
                        if ($isFeaturedWisata) {
                            $wisataSpan = 'md:col-span-2 lg:col-span-12';
                        } elseif ($wisataTotal === 2 || ($wisataTotal === 3 && $idx > 0)) {
                            $wisataSpan = 'lg:col-span-6';
                        } else {
                            $wisataSpan = 'lg:col-span-4';
                        }
                    @endphp
                    @include('partials.pariwisata-card', [
                        'wisata' => $wisata,
                        'isFeatured' => $isFeaturedWisata,
                        'spanClass' => $wisataSpan,
                        'wysiwygMode' => true,
                    ])
                @endforeach
            </div>

            @if($pariwisatas->hasPages())
                <div class="mt-8">{{ $pariwisatas->links() }}</div>
            @endif
        @endif
    </div>
    </div>

    <x-slot:drawers>
        @include('operator._page_header_drawer', [
            'module' => 'pariwisata',
            'pageTitle' => 'Pariwisata Desa',
            'headerData' => $hdr,
        ])
        {{-- Slide-Over Drawer Tambah / Edit Pariwisata --}}
        <div id="pariwisata-drawer" data-drawer-display="flex" class="side-drawer-backdrop" role="dialog" aria-modal="true" aria-labelledby="pariwisata-drawer-title"
             style="display:none;position:fixed;inset:0;z-index:140;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;padding:0"
             onclick="if(event.target===this) window.closeSideDrawer(this)">
            <div class="bg-white side-drawer-panel shadow-2xl" style="width:100%;max-width:600px;height:100vh;max-height:100vh;overflow-y:auto;display:flex;flex-direction:column">
                <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0 border-b border-[#FEC700]/25">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#FEC700]">Editor Pariwisata Desa</p>
                        <h3 id="pariwisata-drawer-title" class="text-base font-extrabold">Tambah Pariwisata Baru</h3>
                    </div>
                    <button type="button" onclick="window.closeSideDrawer('pariwisata-drawer')"
                            class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer font-bold">&times;</button>
                </div>

                <form id="pariwisata-drawer-form" method="POST" action="{{ route('operator.pariwisata.store') }}" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-5 flex-1 flex flex-col justify-between bg-[#F6FBF7]">
                    <div class="space-y-4">
                        @csrf
                        <input type="hidden" name="_method" id="pariwisata-drawer-method" value="POST">

                        <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-4">
                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="f-label">Nama Destinasi Wisata *</label>
                                    <input type="text" name="nama_wisata" id="wisata-nama" required class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Kategori</label>
                                    <input type="text" name="kategori" id="wisata-kategori" placeholder="Wisata Alam, Budaya, Edukasi..." class="f-input">
                                </div>
                            </div>

                            <div>
                                <label class="f-label">Pilih dari Data Penduduk (Opsional)</label>
                                <select name="id_penduduk" id="wisata-penduduk" class="f-input"
                                        onchange="const opt=this.options[this.selectedIndex]; if(opt.dataset.nama){ document.getElementById('wisata-pengelola-nama').value=opt.dataset.nama; document.getElementById('wisata-pengelola-nik').value=opt.dataset.nik; }">
                                    <option value="">-- Isi Manual / Tidak Ditautkan --</option>
                                    @foreach($penduduks as $p)
                                        <option value="{{ $p->id_penduduk }}" data-nama="{{ $p->nama }}" data-nik="{{ $p->no_nik }}">{{ $p->nama }} ({{ $p->no_nik }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="f-label">Nama Pengelola *</label>
                                    <input type="text" name="pengelola_nama" id="wisata-pengelola-nama" required class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">NIK Pengelola *</label>
                                    <input type="text" name="pengelola_nik" id="wisata-pengelola-nik" required class="f-input">
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="f-label">Lokasi *</label>
                                    <input type="text" name="lokasi" id="wisata-lokasi" required class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Kontak Pengelola</label>
                                    <input type="text" name="kontak_pengelola" id="wisata-kontak" class="f-input">
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="f-label">Jam Buka</label>
                                    <input type="text" name="jam_buka" id="wisata-jam" placeholder="08:00 - 17:00" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Harga Tiket</label>
                                    <input type="text" name="harga_tiket" id="wisata-tiket" placeholder="Gratis / Rp 10.000" class="f-input">
                                </div>
                            </div>

                            <div>
                                <label class="f-label">Deskripsi Singkat (Hero)</label>
                                <input type="text" name="deskripsi_singkat" id="wisata-deskripsi-singkat" maxlength="400" placeholder="Ringkasan singkat yang tampil di hero..." class="f-input">
                            </div>

                            <div>
                                <label class="f-label">Deskripsi Lengkap</label>
                                <textarea name="deskripsi" id="wisata-deskripsi" rows="3" class="f-input"></textarea>
                            </div>

                            <div>
                                <label class="f-label">Sejarah / Latar Belakang</label>
                                <textarea name="sejarah" id="wisata-sejarah" rows="2" placeholder="Latar belakang destinasi wisata..." class="f-input"></textarea>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="f-label">Daya Tarik &amp; Aktivitas (per baris)</label>
                                    <textarea name="daya_tarik" id="wisata-daya-tarik" rows="3" placeholder="Spot Sunrise&#10;Trekking Alam" class="f-input"></textarea>
                                </div>
                                <div>
                                    <label class="f-label">Fasilitas Tersedia (per baris)</label>
                                    <textarea name="fasilitas" id="wisata-fasilitas" rows="3" placeholder="Area Parkir&#10;Gazebo&#10;Toilet" class="f-input"></textarea>
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="f-label">Latitude (Peta)</label>
                                    <input type="number" step="0.0000001" name="latitude" id="wisata-lat" placeholder="-8.1813375" class="f-input">
                                </div>
                                <div>
                                    <label class="f-label">Longitude (Peta)</label>
                                    <input type="number" step="0.0000001" name="longitude" id="wisata-lng" placeholder="117.7172656" class="f-input">
                                </div>
                            </div>

                            <div>
                                <label class="f-label">URL Video Background (Opsional)</label>
                                <input type="text" name="video_url" id="wisata-video-url" placeholder="https://.../video.mp4" class="f-input">
                            </div>
                        </div>

                        <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-3">
                            <div>
                                <label class="f-label">Unggah Foto Galeri Pariwisata</label>
                                <input type="file" name="galeri_baru[]" multiple accept="image/*" class="f-input">
                            </div>
                            <div id="wisata-existing-galeri" class="hidden grid grid-cols-3 gap-2.5 pt-2"></div>

                            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer pt-1">
                                <input type="checkbox" name="is_published" id="wisata-published" value="1" class="accent-green-700 w-4 h-4" checked>
                                Publikasikan ke Portal Publik
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-2">
                        <button type="button" onclick="window.closeSideDrawer('pariwisata-drawer')" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer shadow-xs">Simpan Pariwisata</button>
                    </div>
                </form>
            </div>
        </div>
    </x-slot:drawers>

    @push('dw_scripts')
    <script>
        const wisataStorageBase = @json(asset('storage'));

        function openPariwisataDrawer(btn) {
            const drawer = document.getElementById('pariwisata-drawer');
            const form = document.getElementById('pariwisata-drawer-form');
            const methodInput = document.getElementById('pariwisata-drawer-method');
            const titleEl = document.getElementById('pariwisata-drawer-title');
            const galeriWrap = document.getElementById('wisata-existing-galeri');

            if (galeriWrap) { galeriWrap.innerHTML = ''; galeriWrap.classList.add('hidden'); }

            if (btn && btn.dataset && btn.dataset.action) {
                const d = JSON.parse(btn.dataset.wisata || '{}');
                titleEl.textContent = 'Edit Pariwisata: ' + (d.nama_wisata || '');
                form.action = btn.dataset.action;
                methodInput.value = 'PUT';
                document.getElementById('wisata-nama').value = d.nama_wisata || '';
                document.getElementById('wisata-kategori').value = d.kategori || '';
                document.getElementById('wisata-penduduk').value = d.id_penduduk || '';
                document.getElementById('wisata-pengelola-nama').value = d.pengelola_nama || '';
                document.getElementById('wisata-pengelola-nik').value = d.pengelola_nik || '';
                document.getElementById('wisata-lokasi').value = d.lokasi || '';
                document.getElementById('wisata-kontak').value = d.kontak_pengelola || '';
                document.getElementById('wisata-jam').value = d.jam_buka || '';
                document.getElementById('wisata-tiket').value = d.harga_tiket || '';
                document.getElementById('wisata-deskripsi-singkat').value = d.deskripsi_singkat || '';
                document.getElementById('wisata-deskripsi').value = d.deskripsi || '';
                document.getElementById('wisata-sejarah').value = d.sejarah || '';
                document.getElementById('wisata-daya-tarik').value = d.daya_tarik || '';
                document.getElementById('wisata-fasilitas').value = d.fasilitas || '';
                document.getElementById('wisata-lat').value = d.latitude || '';
                document.getElementById('wisata-lng').value = d.longitude || '';
                document.getElementById('wisata-video-url').value = d.video_url || '';
                document.getElementById('wisata-published').checked = !!d.is_published;

                if (Array.isArray(d.galeri) && d.galeri.length && galeriWrap) {
                    galeriWrap.classList.remove('hidden');
                    d.galeri.forEach((path) => {
                        const lbl = document.createElement('label');
                        lbl.className = 'block border border-slate-200 rounded-lg p-1.5 text-[11px] bg-slate-50 cursor-pointer';
                        const img = document.createElement('img');
                        img.src = `${wisataStorageBase}/${path}`;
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
                titleEl.textContent = 'Tambah Pariwisata Baru';
                form.action = "{{ route('operator.pariwisata.store') }}";
                methodInput.value = 'POST';
                document.getElementById('wisata-nama').value = '';
                document.getElementById('wisata-kategori').value = '';
                document.getElementById('wisata-penduduk').value = '';
                document.getElementById('wisata-pengelola-nama').value = '';
                document.getElementById('wisata-pengelola-nik').value = '';
                document.getElementById('wisata-lokasi').value = '';
                document.getElementById('wisata-kontak').value = '';
                document.getElementById('wisata-jam').value = '';
                document.getElementById('wisata-tiket').value = '';
                document.getElementById('wisata-deskripsi-singkat').value = '';
                document.getElementById('wisata-deskripsi').value = '';
                document.getElementById('wisata-sejarah').value = '';
                document.getElementById('wisata-daya-tarik').value = '';
                document.getElementById('wisata-fasilitas').value = '';
                document.getElementById('wisata-lat').value = '';
                document.getElementById('wisata-lng').value = '';
                document.getElementById('wisata-video-url').value = '';
                document.getElementById('wisata-published').checked = true;
            }

            if (window.openSideDrawer) window.openSideDrawer(drawer);
            if (window.syncCustomTextareas) window.syncCustomTextareas(drawer);
        }
    </script>
    @endpush
</x-operator-visual-editor>
