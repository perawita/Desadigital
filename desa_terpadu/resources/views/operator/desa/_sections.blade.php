@php
    $redirectTarget = $redirectTo ?? route('operator.desa.edit');
    $sectionsFormAction = $formAction ?? route('operator.desa.update');
    $sectionsFormMethod = $formMethod ?? 'PUT';
    $sejarahFaseList = $portal->getSejarahFaseList();
    $sejarahPreviewParagraf = $portal->getSejarahParagraphs();
@endphp

<div id="profil-desa" class="space-y-5 w-full">
    {{-- Bento Grid 2 Kolom (Read-Only Overview) --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
        {{-- Kolom Kiri --}}
        <div class="xl:col-span-7 space-y-5">
            {{-- 1. Tentang Desa --}}
            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>1. Seksi Tentang Desa</h3>
                        <p>{{ $portal->tentang_judul ?: 'Profil singkat dan narasi pengenalan desa' }} · <a href="{{ route('portal') }}#tentang-desa" target="_blank" style="color:#A5CE58;font-weight:600;text-decoration:underline">Tampil di Beranda &amp; Profil ↗</a></p>
                    </div>
                    <div class="hdr-action-group">
                        @if($portal->tentang_aktif)
                            <span class="hdr-status-pill"><span class="hdr-dot"></span>Publik</span>
                        @else
                            <span class="hdr-status-pill is-hidden"><span class="hdr-dot"></span>Tersembunyi</span>
                        @endif
                        <button type="button" onclick="openDesaSection('tentang', 'Edit Tentang Desa')" class="hdr-edit-btn">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </button>
                    </div>
                </div>
                <div class="p-5 space-y-3 text-sm">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center gap-3.5">
                        <img src="{{ $portal->tentang_gambar_url }}" alt="Gambar Tentang Desa" style="width:54px;height:54px;object-fit:{{ $portal->tentang_gambar ? 'cover' : 'contain' }};border-radius:10px;background:#fff;border:1px solid #e5e7eb;padding:4px;flex-shrink:0">
                        <div class="min-w-0">
                            <span class="badge-gray">{{ $portal->tentang_label ?: 'Profil Desa' }}</span>
                            <p class="font-bold text-slate-900 mt-1">{{ $portal->tentang_judul ?: '-' }}</p>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-3">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kolom Kiri</p>
                            <p class="text-slate-700 mt-1 leading-relaxed whitespace-pre-line">{{ $portal->tentang_konten_kiri ?: '-' }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kolom Kanan</p>
                            <p class="text-slate-700 mt-1 leading-relaxed whitespace-pre-line">{{ $portal->tentang_konten_kanan ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. Geografis Desa --}}
            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>2. Geografis Desa</h3>
                        <p>Luas wilayah, deskripsi, dan batas administratif · <a href="{{ route('portal') }}#geografis-desa" target="_blank" style="color:#A5CE58;font-weight:600;text-decoration:underline">Tampil di Peta Beranda &amp; Profil ↗</a></p>
                    </div>
                    <div class="hdr-action-group">
                        @if($portal->geografis_aktif)
                            <span class="hdr-status-pill"><span class="hdr-dot"></span>Publik</span>
                        @else
                            <span class="hdr-status-pill is-hidden"><span class="hdr-dot"></span>Tersembunyi</span>
                        @endif
                        <button type="button" onclick="openDesaSection('geografis', 'Edit Geografis Desa')" class="hdr-edit-btn">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </button>
                    </div>
                </div>
                <div class="p-5 space-y-3 text-sm">
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Judul Geografis</p>
                            <p class="font-bold text-slate-900 mt-1">{{ $portal->geografis_judul ?: '-' }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-green-50/70 border border-green-200">
                            <p class="text-[11px] font-bold text-green-700 uppercase tracking-wider">Luas Wilayah</p>
                            <p class="font-bold text-green-900 mt-1">{{ $portal->geografis_luas ?: '-' }}</p>
                        </div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Deskripsi Geografis</p>
                        <p class="text-slate-700 mt-1 leading-relaxed whitespace-pre-line">{{ $portal->geografis_konten ?: '-' }}</p>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Batas Utara</p>
                            <p class="font-semibold text-slate-800 mt-0.5">{{ $portal->geografis_batas_utara ?: '-' }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Batas Selatan</p>
                            <p class="font-semibold text-slate-800 mt-0.5">{{ $portal->geografis_batas_selatan ?: '-' }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Batas Timur</p>
                            <p class="font-semibold text-slate-800 mt-0.5">{{ $portal->geografis_batas_timur ?: '-' }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Batas Barat</p>
                            <p class="font-semibold text-slate-800 mt-0.5">{{ $portal->geografis_batas_barat ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Potensi Desa --}}
            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>3. Potensi Desa</h3>
                        <p>Sumber daya alam, pertanian, kerajinan, dan unggulan lokal · <a href="{{ route('portal') }}#potensi-desa" target="_blank" style="color:#A5CE58;font-weight:600;text-decoration:underline">Tampil di Beranda &amp; Profil ↗</a></p>
                    </div>
                    <div class="hdr-action-group">
                        @if($portal->potensi_aktif)
                            <span class="hdr-status-pill"><span class="hdr-dot"></span>Publik</span>
                        @else
                            <span class="hdr-status-pill is-hidden"><span class="hdr-dot"></span>Tersembunyi</span>
                        @endif
                        <button type="button" onclick="openDesaSection('potensi', 'Edit Potensi Desa')" class="hdr-edit-btn">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </button>
                    </div>
                </div>
                <div class="p-5 space-y-3 text-sm">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Judul Potensi</p>
                        <p class="font-bold text-slate-900 mt-1">{{ $portal->potensi_judul ?: '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Deskripsi Potensi</p>
                        <p class="text-slate-700 mt-1 leading-relaxed whitespace-pre-line">{{ $portal->potensi_konten ?: '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div class="xl:col-span-5 space-y-5">
            {{-- 4. Struktural & Mading Pintasan --}}
            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>4. Struktural &amp; Mading Desa</h3>
                        <p>Pengurus desa dan papan pengumuman digital</p>
                    </div>
                    <div class="hdr-action-group">
                        @if($portal->struktur_aktif)
                            <span class="hdr-status-pill"><span class="hdr-dot"></span>Publik</span>
                        @else
                            <span class="hdr-status-pill is-hidden"><span class="hdr-dot"></span>Tersembunyi</span>
                        @endif
                        <button type="button" onclick="openDesaSection('struktur', 'Pengaturan Struktural Desa')" class="hdr-edit-btn">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </button>
                    </div>
                </div>
                <div class="p-5 space-y-3">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold text-slate-800">Struktural Pengurus Desa</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Daftar perangkat desa aktif yang tampil di portal.</p>
                            </div>
                            <span class="badge-green">{{ $perangkatList->count() }} Orang</span>
                        </div>
                        @if($perangkatList->isNotEmpty())
                            <div class="grid sm:grid-cols-2 gap-2 pt-1">
                                @foreach($perangkatList->take(6) as $perangkat)
                                    <div class="px-3 py-2 rounded-lg bg-white border border-slate-200/80 flex items-center gap-2.5">
                                        @if($perangkat->display_foto_url)
                                            <img src="{{ $perangkat->display_foto_url }}" alt="{{ $perangkat->nama_pegawai ?: $perangkat->jabatan }}" class="w-8 h-8 rounded-lg object-cover object-top border border-green-200 flex-shrink-0">
                                        @else
                                            <div class="w-8 h-8 rounded-lg bg-green-50 border border-green-200 flex items-center justify-center text-green-700 flex-shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-800 truncate">{{ $perangkat->nama_pegawai ?: $perangkat->jabatan }}</p>
                                            <p class="text-[11px] text-slate-500 truncate">{{ $perangkat->jabatan }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if($perangkatList->count() > 6)
                                <p class="text-[11px] text-slate-500">+ {{ $perangkatList->count() - 6 }} perangkat lainnya</p>
                            @endif
                        @endif
                    </div>
                    <div class="p-3.5 rounded-xl bg-green-50/70 border border-green-200 flex items-center justify-between gap-3 flex-wrap">
                        <div>
                            <p class="text-xs font-bold text-green-900">Mading &amp; Pengumuman Desa</p>
                            <p class="text-[11px] text-green-700 mt-0.5">Kelola berita kegiatan dan pengumuman resmi warga.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('operator.mading.index') }}" class="btn btn-secondary btn-sm">Kelola Mading</a>
                            <a href="{{ route('operator.mading.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 5. Visi & Misi Desa --}}
            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>5. Visi &amp; Misi Desa</h3>
                        <p>Arah pembangunan dan tujuan pemerintahan desa</p>
                    </div>
                    <div class="hdr-action-group">
                        @if($portal->visi_misi_aktif)
                            <span class="hdr-status-pill"><span class="hdr-dot"></span>Publik</span>
                        @else
                            <span class="hdr-status-pill is-hidden"><span class="hdr-dot"></span>Tersembunyi</span>
                        @endif
                        <button type="button" onclick="openDesaSection('visi_misi', 'Edit Visi & Misi Desa')" class="hdr-edit-btn">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </button>
                    </div>
                </div>
                <div class="p-5 space-y-3 text-sm">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Visi</p>
                        <p class="text-slate-800 font-medium mt-1 leading-relaxed whitespace-pre-line">{{ $portal->visi ?: '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Misi</p>
                        <p class="text-slate-700 mt-1 leading-relaxed whitespace-pre-line">{{ $portal->misi ?: '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- 6. Perekonomian Desa --}}
            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>6. Perekonomian Desa</h3>
                        <p>Sektor ekonomi utama dan mata pencaharian warga</p>
                    </div>
                    <div class="hdr-action-group">
                        @if($portal->perekonomian_aktif)
                            <span class="hdr-status-pill"><span class="hdr-dot"></span>Publik</span>
                        @else
                            <span class="hdr-status-pill is-hidden"><span class="hdr-dot"></span>Tersembunyi</span>
                        @endif
                        <button type="button" onclick="openDesaSection('perekonomian', 'Edit Perekonomian Desa')" class="hdr-edit-btn">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </button>
                    </div>
                </div>
                <div class="p-5 space-y-3 text-sm">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Judul Perekonomian</p>
                        <p class="font-bold text-slate-900 mt-1">{{ $portal->perekonomian_judul ?: '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Konten Perekonomian</p>
                        <p class="text-slate-700 mt-1 leading-relaxed whitespace-pre-line">{{ $portal->perekonomian_konten ?: '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- 7. Sejarah Desa --}}
            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>7. Sejarah Desa</h3>
                        <p>Narasi perjalanan sejarah &amp; 3 fase terasering · <a href="{{ route('portal') }}#sejarah-desa" target="_blank" style="color:#A5CE58;font-weight:600;text-decoration:underline">Tampil di Beranda &amp; Profil ↗</a></p>
                    </div>
                    <div class="hdr-action-group">
                        @if($portal->sejarah_aktif ?? true)
                            <span class="hdr-status-pill"><span class="hdr-dot"></span>Publik</span>
                        @else
                            <span class="hdr-status-pill is-hidden"><span class="hdr-dot"></span>Tersembunyi</span>
                        @endif
                        <button type="button" onclick="openDesaSection('sejarah', 'Edit Sejarah Desa')" class="hdr-edit-btn">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </button>
                    </div>
                </div>
                <div class="p-5 space-y-3 text-sm">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Judul Sejarah</p>
                        <p class="font-bold text-slate-900 mt-1">{{ $portal->sejarah_judul ?: ('Sejarah ' . $portal->nama_desa) }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Ringkasan Narasi</p>
                        <p class="text-slate-700 mt-1 leading-relaxed">{{ \Illuminate\Support\Str::limit(implode(' ', $sejarahPreviewParagraf), 180) }}</p>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-2">
                        @foreach($sejarahFaseList as $fase)
                            <div class="p-2.5 rounded-xl bg-green-50/70 border border-green-200">
                                <p class="text-[11px] font-bold text-green-800">{{ $fase['title'] }}</p>
                                <p class="text-[11px] text-slate-600 mt-0.5 line-clamp-2">{{ $fase['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Side Drawer Editor per Bagian --}}
<div id="desa-section-drawer" data-drawer-display="flex" class="side-drawer-backdrop" role="dialog" aria-modal="true" aria-labelledby="desa-drawer-title"
     style="display:none;position:fixed;inset:0;z-index:80;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);justify-content:flex-end;align-items:stretch;padding:0"
     onclick="if(event.target===this) closeDesaSection()">
    <div class="g-card side-drawer-panel" style="width:100%;max-width:560px;height:100vh;max-height:100vh;border-radius:0;overflow-y:auto;display:flex;flex-direction:column">
        <div class="g-card-header" style="border-radius:0;flex-shrink:0">
            <div>
                <h3 id="desa-drawer-title">Edit Informasi Desa</h3>
                <p>Ubah data bagian terpilih lalu simpan perubahan.</p>
            </div>
            <button type="button" onclick="closeDesaSection()" class="btn btn-outline btn-sm" style="background:rgba(255,255,255,.14);color:#fff;border-color:rgba(255,255,255,.25)">Tutup</button>
        </div>

        <form method="POST" action="{{ $sectionsFormAction }}" enctype="multipart/form-data" novalidate class="p-6 flex-1 flex flex-col justify-between gap-6">
            @csrf @method($sectionsFormMethod)
            <input type="hidden" name="_section" value="profil">
            <input type="hidden" name="_tab" value="profil">
            <input type="hidden" name="_redirect_to" value="{{ $redirectTarget }}">

            <div class="space-y-5">
                {{-- Section: Identitas Desa --}}
                <div class="desa-drawer-section space-y-4" data-section="identitas" style="display:none">
                    <div>
                        <label class="f-label">Nama Desa *</label>
                        <input type="text" name="nama_desa" value="{{ old('nama_desa', $portal->nama_desa) }}" required class="f-input" placeholder="Masukkan nama resmi desa">
                    </div>
                </div>

                {{-- Section: Tentang Desa --}}
                <div class="desa-drawer-section space-y-4" data-section="tentang" style="display:none">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="tentang_aktif" value="1" class="accent-green-700 w-4 h-4" @checked(old('tentang_aktif', $portal->tentang_aktif))>
                        Tampilkan di Portal Publik
                    </label>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="f-label">Label Badge</label>
                            <input type="text" name="tentang_label" value="{{ old('tentang_label', $portal->tentang_label) }}" class="f-input" placeholder="Profil Desa">
                        </div>
                        <div>
                            <label class="f-label">Judul Tentang Desa *</label>
                            <input type="text" name="tentang_judul" value="{{ old('tentang_judul', $portal->tentang_judul) }}" required class="f-input">
                        </div>
                    </div>
                    <div>
                        <label class="f-label">Gambar / Ikon Kiri (PNG/JPG/WEBP, maks 2MB)</label>
                        <input type="file" name="tentang_gambar" accept="image/png,image/jpeg,image/jpg,image/webp" class="f-input">
                        @if($portal->tentang_gambar)
                            <label class="inline-flex items-center gap-2 mt-2 text-xs font-semibold text-red-700 cursor-pointer">
                                <input type="checkbox" name="hapus_tentang_gambar" value="1" class="accent-red-600">
                                Hapus gambar kustom dan kembalikan ke ikon default
                            </label>
                        @endif
                    </div>
                    <div>
                        <label class="f-label">Konten Kolom Kiri</label>
                        <textarea name="tentang_konten_kiri" rows="4" class="f-input">{{ old('tentang_konten_kiri', $portal->tentang_konten_kiri) }}</textarea>
                    </div>
                    <div>
                        <label class="f-label">Konten Kolom Kanan</label>
                        <textarea name="tentang_konten_kanan" rows="4" class="f-input">{{ old('tentang_konten_kanan', $portal->tentang_konten_kanan) }}</textarea>
                    </div>
                </div>

                {{-- Section: Geografis Desa --}}
                <div class="desa-drawer-section space-y-4" data-section="geografis" style="display:none">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="geografis_aktif" value="1" class="accent-green-700 w-4 h-4" @checked(old('geografis_aktif', $portal->geografis_aktif))>
                        Tampilkan di Portal Publik
                    </label>
                    <div>
                        <label class="f-label">Judul Geografis *</label>
                        <input type="text" name="geografis_judul" value="{{ old('geografis_judul', $portal->geografis_judul) }}" required class="f-input">
                    </div>
                    <div>
                        <label class="f-label">Luas Wilayah</label>
                        <input type="text" name="geografis_luas" value="{{ old('geografis_luas', $portal->geografis_luas) }}" class="f-input" placeholder="Contoh: ± 450 Ha">
                    </div>
                    <div>
                        <label class="f-label">Deskripsi Geografis</label>
                        <textarea name="geografis_konten" rows="4" class="f-input">{{ old('geografis_konten', $portal->geografis_konten) }}</textarea>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div><label class="f-label">Batas Utara</label><input type="text" name="geografis_batas_utara" value="{{ old('geografis_batas_utara', $portal->geografis_batas_utara) }}" class="f-input"></div>
                        <div><label class="f-label">Batas Selatan</label><input type="text" name="geografis_batas_selatan" value="{{ old('geografis_batas_selatan', $portal->geografis_batas_selatan) }}" class="f-input"></div>
                        <div><label class="f-label">Batas Timur</label><input type="text" name="geografis_batas_timur" value="{{ old('geografis_batas_timur', $portal->geografis_batas_timur) }}" class="f-input"></div>
                        <div><label class="f-label">Batas Barat</label><input type="text" name="geografis_batas_barat" value="{{ old('geografis_batas_barat', $portal->geografis_batas_barat) }}" class="f-input"></div>
                    </div>
                </div>

                {{-- Section: Potensi Desa --}}
                <div class="desa-drawer-section space-y-4" data-section="potensi" style="display:none">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="potensi_aktif" value="1" class="accent-green-700 w-4 h-4" @checked(old('potensi_aktif', $portal->potensi_aktif))>
                        Tampilkan di Portal Publik
                    </label>
                    <div>
                        <label class="f-label">Judul Potensi *</label>
                        <input type="text" name="potensi_judul" value="{{ old('potensi_judul', $portal->potensi_judul) }}" required class="f-input">
                    </div>
                    <div>
                        <label class="f-label">Konten Potensi Desa</label>
                        <textarea name="potensi_konten" rows="5" class="f-input">{{ old('potensi_konten', $portal->potensi_konten) }}</textarea>
                    </div>
                </div>

                {{-- Section: Struktural Desa --}}
                <div class="desa-drawer-section space-y-4" data-section="struktur" style="display:none">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="struktur_aktif" value="1" class="accent-green-700 w-4 h-4" @checked(old('struktur_aktif', $portal->struktur_aktif))>
                        Tampilkan Struktural Pengurus di Portal Publik
                    </label>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-bold text-slate-800">Daftar Perangkat Terdaftar ({{ $perangkatList->count() }})</p>
                            @if(auth('admin')->check() || (auth()->check() && auth()->user()->role === 'admin'))
                                <a href="#kelola-perangkat" onclick="closeDesaSection()" class="text-xs font-bold text-green-800 hover:underline">Kelola Perangkat &rarr;</a>
                            @endif
                        </div>
                        @forelse($perangkatList as $perangkat)
                            <div class="px-3 py-2 rounded-lg bg-white border border-slate-200/80 flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-slate-800">{{ $perangkat->nama }}</span>
                                <span class="badge-gray">{{ $perangkat->jabatan }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada perangkat desa terdaftar.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Section: Visi & Misi Desa --}}
                <div class="desa-drawer-section space-y-4" data-section="visi_misi" style="display:none">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="visi_misi_aktif" value="1" class="accent-green-700 w-4 h-4" @checked(old('visi_misi_aktif', $portal->visi_misi_aktif))>
                        Tampilkan di Portal Publik
                    </label>
                    <div>
                        <label class="f-label">Visi</label>
                        <textarea name="visi" rows="3" class="f-input">{{ old('visi', $portal->visi) }}</textarea>
                    </div>
                    <div>
                        <label class="f-label">Misi</label>
                        <textarea name="misi" rows="6" class="f-input">{{ old('misi', $portal->misi) }}</textarea>
                    </div>
                </div>

                {{-- Section: Perekonomian Desa --}}
                <div class="desa-drawer-section space-y-4" data-section="perekonomian" style="display:none">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="perekonomian_aktif" value="1" class="accent-green-700 w-4 h-4" @checked(old('perekonomian_aktif', $portal->perekonomian_aktif))>
                        Tampilkan di Portal Publik
                    </label>
                    <div>
                        <label class="f-label">Judul Perekonomian *</label>
                        <input type="text" name="perekonomian_judul" value="{{ old('perekonomian_judul', $portal->perekonomian_judul) }}" required class="f-input">
                    </div>
                    <div>
                        <label class="f-label">Konten Perekonomian Desa</label>
                        <textarea name="perekonomian_konten" rows="5" class="f-input">{{ old('perekonomian_konten', $portal->perekonomian_konten) }}</textarea>
                    </div>
                </div>

                {{-- Section: Sejarah Desa --}}
                <div class="desa-drawer-section space-y-4" data-section="sejarah" style="display:none">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="sejarah_aktif" value="1" class="accent-green-700 w-4 h-4" @checked(old('sejarah_aktif', $portal->sejarah_aktif ?? true))>
                        Tampilkan seksi Sejarah di Beranda &amp; Profil Desa
                    </label>
                    <div>
                        <label class="f-label">Judul Seksi Sejarah</label>
                        <input type="text" name="sejarah_judul" value="{{ old('sejarah_judul', $portal->sejarah_judul) }}" class="f-input" placeholder="Sejarah {{ $portal->nama_desa }}">
                    </div>
                    <div>
                        <label class="f-label">Narasi Sejarah <span style="text-transform:none;font-weight:500;color:#64748b">(pisahkan paragraf dengan Enter 2x)</span></label>
                        <textarea name="sejarah_konten" rows="5" class="f-input" placeholder="Tulis paragraf sejarah singkat desa...">{{ old('sejarah_konten', $portal->sejarah_konten) }}</textarea>
                    </div>
                    <div class="space-y-3 pt-2 border-t border-slate-200">
                        <p class="text-xs font-bold text-slate-600 uppercase tracking-wider">3 Fase Terasering Sejarah</p>
                        @foreach($sejarahFaseList as $idx => $fase)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <span class="badge-green">Fase {{ $idx + 1 }}</span>
                                <input type="text" name="sejarah_fase[{{ $idx }}][title]" value="{{ old("sejarah_fase.{$idx}.title", $fase['title']) }}" class="f-input" placeholder="Judul fase">
                                <textarea name="sejarah_fase[{{ $idx }}][desc]" rows="2" class="f-input" placeholder="Deskripsi singkat fase">{{ old("sejarah_fase.{$idx}.desc", $fase['desc']) }}</textarea>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeDesaSection()" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openDesaSection(sectionKey, title) {
        var drawer = document.getElementById('desa-section-drawer');
        var titleEl = document.getElementById('desa-drawer-title');
        if (titleEl && title) titleEl.textContent = title;
        document.querySelectorAll('#desa-section-drawer .desa-drawer-section').forEach(function (el) {
            el.style.display = el.dataset.section === sectionKey ? 'block' : 'none';
        });
        if (window.openSideDrawer) {
            window.openSideDrawer(drawer);
        } else if (drawer) {
            drawer.style.display = 'flex';
            drawer.classList.remove('hidden');
        }
        if (window.syncCustomTextareas && drawer) {
            window.syncCustomTextareas(drawer);
        }
    }

    function closeDesaSection() {
        var drawer = document.getElementById('desa-section-drawer');
        if (window.closeSideDrawer) {
            window.closeSideDrawer(drawer);
        } else if (drawer) {
            drawer.style.display = 'none';
            drawer.classList.add('hidden');
        }
    }
</script>
