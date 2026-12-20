{{-- Slide-Over Section Inspector Drawer & Perangkat Modal for Visual WYSIWYG Editor --}}
<div id="wy-drawer-backdrop"
     class="hidden fixed inset-0 z-[130] bg-black/30 backdrop-blur-[1px] transition-opacity duration-200"
     aria-hidden="true"></div>

<aside id="wy-drawer"
       class="fixed top-0 right-0 bottom-0 z-[140] w-full sm:w-[440px] max-w-[95vw] bg-white border-l border-slate-200 shadow-2xl transform translate-x-full transition-transform duration-300 ease-out flex flex-col"
       role="dialog"
       aria-modal="false"
       aria-labelledby="wy-drawer-title">
    {{-- Drawer Header --}}
    <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0 border-b border-[#FEC700]/25">
        <div class="min-w-0">
            <p id="wy-drawer-eyebrow" class="text-[10px] font-bold uppercase tracking-widest text-[#FEC700]">Edit Bagian</p>
            <h3 id="wy-drawer-title" class="text-base font-extrabold leading-snug truncate">Pilih Bagian Website</h3>
        </div>
        <button type="button"
                id="wy-drawer-close"
                aria-label="Tutup panel edit"
                class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Drawer Body: Focused Section Form Fields --}}
    <div class="flex-1 overflow-y-auto overscroll-contain p-5 space-y-5 bg-[#F6FBF7]">

        {{-- PANEL: BRAND / NAVBAR / LOGO --}}
        <div data-wy-panel="brand" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <div>
                    <label for="wy-nama-desa" class="block text-xs font-bold text-[#008035] mb-1.5">Nama Desa / Portal <span class="text-red-600">*</span></label>
                    <input id="wy-nama-desa" type="text" name="nama_desa" data-wy-input="nama_desa"
                           value="{{ $portal->nama_desa }}" required
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035] focus:ring-2 focus:ring-[#FEC700]/40">
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label class="block text-xs font-bold text-[#008035]">Logo Desa (Sinkron Global)</label>
                        <span class="px-2 py-0.5 rounded-full bg-[#E3EFE6] text-[#008035] text-[10px] font-extrabold">AI Auto BG PNG</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 mb-2.5">
                        <div class="w-12 h-12 rounded-xl ai-checkerboard border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                            @if($portal->logo_url)
                                <img id="wy-logo-thumb" src="{{ $portal->logo_url }}" alt="Logo Desa" class="w-full h-full object-contain">
                            @else
                                <img id="wy-logo-thumb" src="" alt="Logo Desa" class="hidden w-full h-full object-contain">
                                <span id="wy-logo-thumb-fallback" class="w-full h-full bg-[#008035] text-[#FEC700] font-extrabold text-xs inline-flex items-center justify-center">{{ mb_strtoupper(mb_substr($portal->nama_desa ?: 'DD', 0, 2)) }}</span>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1 text-xs">
                            <p class="font-semibold text-slate-700 truncate">{{ $portal->logo_desa ? 'Logo global terpasang' : 'Memakai ikon bawaan desa' }}</p>
                            <div class="flex flex-wrap items-center gap-3 mt-1">
                                @if($portal->logo_desa)
                                    <label class="inline-flex items-center gap-1.5 text-red-700 font-semibold cursor-pointer">
                                        <input type="checkbox" name="hapus_logo_desa" value="1" data-wy-check="hapus_logo_desa">
                                        <span>Hapus logo saat simpan</span>
                                    </label>
                                @endif
                                @if(!empty($portal->logo_original_url))
                                    <button type="button"
                                            id="btn-reprocess-logo-original"
                                            data-original-url="{{ $portal->logo_original_url }}"
                                            class="text-[11px] font-bold text-[#008035] hover:underline cursor-pointer">
                                        Proses Ulang Asli
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    <input type="file" name="logo_desa" id="wy-logo-file" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#008035] file:text-[#FEC700] hover:file:bg-[#006B2C] cursor-pointer">
                    <input type="file" name="logo_desa_original" id="wy-logo-original-file" class="hidden" aria-hidden="true">
                    <p class="text-[11px] text-slate-500 mt-1">Otomatis hapus background menjadi PNG transparan &amp; sinkron ke seluruh role.</p>
                </div>
            </div>
        </div>

        {{-- PANEL: PENGUMUMAN --}}
        <div data-wy-panel="pengumuman" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <div>
                        <span class="block text-xs font-extrabold text-[#008035]">Tampilkan Bar Pengumuman</span>
                        <span class="text-[11px] text-slate-500">Muncul tepat di bawah navbar saat warga scroll halaman.</span>
                    </div>
                    <input type="hidden" name="pengumuman_aktif" value="0">
                    <input type="checkbox" name="pengumuman_aktif" value="1" data-wy-toggle="pengumuman" {{ $portal->pengumuman_aktif ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>

                <div>
                    <label for="wy-pengumuman-label" class="block text-xs font-bold text-[#008035] mb-1.5">Label Badge</label>
                    <input id="wy-pengumuman-label" type="text" name="pengumuman_label" data-wy-input="pengumuman_label"
                           value="{{ $portal->pengumuman_label ?: 'Pengumuman' }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div>
                    <label for="wy-pengumuman-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Pengumuman</label>
                    <input id="wy-pengumuman-judul" type="text" name="pengumuman_judul" data-wy-input="pengumuman_judul"
                           value="{{ $portal->pengumuman_judul }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="wy-pengumuman-hari" class="block text-xs font-bold text-[#008035] mb-1.5">Hari Kerja</label>
                        <input id="wy-pengumuman-hari" type="text" name="pengumuman_hari" data-wy-input="pengumuman_hari"
                               value="{{ $portal->pengumuman_hari }}"
                               class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                    <div>
                        <label for="wy-pengumuman-waktu" class="block text-xs font-bold text-[#008035] mb-1.5">Jam Layanan</label>
                        <input id="wy-pengumuman-waktu" type="text" name="pengumuman_waktu" data-wy-input="pengumuman_waktu"
                               value="{{ $portal->pengumuman_waktu }}"
                               class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                </div>
                <div>
                    <label for="wy-pengumuman-catatan" class="block text-xs font-bold text-[#008035] mb-1.5">Catatan Tambahan</label>
                    <textarea id="wy-pengumuman-catatan" name="pengumuman_catatan" data-wy-input="pengumuman_catatan" rows="3"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->pengumuman_catatan }}</textarea>
                </div>
            </div>
        </div>

        {{-- PANEL: HERO SECTION --}}
        <div data-wy-panel="hero" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <div>
                    <label for="wy-hero-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Utama Hero <span class="text-red-600">*</span></label>
                    <input id="wy-hero-judul" type="text" name="hero_judul" data-wy-input="hero_judul"
                           value="{{ $portal->hero_judul }}" required
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div>
                    <label for="wy-hero-deskripsi" class="block text-xs font-bold text-[#008035] mb-1.5">Deskripsi Singkat Hero</label>
                    <textarea id="wy-hero-deskripsi" name="hero_deskripsi" data-wy-input="hero_deskripsi" rows="3"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->hero_deskripsi }}</textarea>
                </div>
                <div class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="wy-hero-cta-text" class="block text-xs font-bold text-[#008035] mb-1.5">Teks Tombol Utama</label>
                        <input id="wy-hero-cta-text" type="text" name="hero_cta_text" data-wy-input="hero_cta_text"
                               value="{{ $portal->hero_cta_text ?: 'Masuk ke Layanan' }}"
                               class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                    <div>
                        <label for="wy-hero-cta-url" class="block text-xs font-bold text-[#008035] mb-1.5">Tujuan Tautan Tombol</label>
                        <input id="wy-hero-cta-url" type="text" name="hero_cta_url" data-wy-input="hero_cta_url"
                               value="{{ $portal->hero_cta_url ?: '/login' }}" placeholder="/login atau #layanan-surat"
                               class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 space-y-2.5">
                    <label class="block text-xs font-bold text-[#008035]">Foto Background Slideshow Hero</label>
                    @php $heroSlidesCurrent = $portal->getHeroSlides(); @endphp
                    <div class="grid grid-cols-3 gap-2">
                        @foreach($heroSlidesCurrent as $hs)
                            <div class="relative rounded-lg overflow-hidden border border-slate-200 bg-slate-100 aspect-[16/10]">
                                <img src="{{ $hs['src'] }}" alt="{{ $hs['alt'] }}" class="w-full h-full object-cover">
                                @if(!empty($hs['custom']) && !empty($hs['path']))
                                    <label class="absolute inset-x-0 bottom-0 bg-black/70 text-white text-[10px] px-1.5 py-1 flex items-center gap-1 cursor-pointer">
                                        <input type="checkbox" name="hapus_hero_images[]" value="{{ $hs['path'] }}" data-wy-check="hapus_hero_images">
                                        <span>Hapus</span>
                                    </label>
                                @else
                                    <span class="absolute bottom-1 left-1 bg-black/60 text-white text-[9px] px-1.5 py-0.5 rounded">Default</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <input type="file" name="hero_images[]" id="wy-hero-files" multiple accept="image/png,image/jpeg,image/jpg,image/webp"
                           data-wy-image="hero"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#008035] file:text-[#FEC700] hover:file:bg-[#006B2C] cursor-pointer">
                    <p class="text-[11px] text-slate-500">Pilih 1 atau lebih foto baru (maks 6 foto, @4MB). Jika semua foto custom dihapus, slideshow kembali memakai 3 foto desa bawaan.</p>
                </div>
            </div>
        </div>

        {{-- PANEL: SAMBUTAN KEPALA DESA --}}
        <div data-wy-panel="sambutan" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <div>
                        <span class="block text-xs font-extrabold text-[#008035]">Tampilkan Kata Sambutan</span>
                        <span class="text-[11px] text-slate-500">Menampilkan foto &amp; sambutan Kepala Desa.</span>
                    </div>
                    <input type="hidden" name="sambutan_aktif" value="0">
                    <input type="checkbox" name="sambutan_aktif" value="1" data-wy-toggle="sambutan" {{ ($portal->sambutan_aktif ?? true) ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>

                <div>
                    <label for="wy-sambutan-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Sambutan</label>
                    <input id="wy-sambutan-judul" type="text" name="sambutan_judul" data-wy-input="sambutan_judul"
                           value="{{ $portal->sambutan_judul ?: ('Kata Sambutan Kepala ' . $portal->nama_desa) }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                @php $kadesDrawerObj = $perangkatList->firstWhere('kelompok', \App\Models\PerangkatDesa::KELOMPOK_PIMPINAN); @endphp
                @if($kadesDrawerObj)
                    <div>
                        <label for="wy-sambutan-kades-nama" class="block text-xs font-bold text-[#008035] mb-1.5">Nama Kepala Desa (Sinkron Struktural)</label>
                        <input id="wy-sambutan-kades-nama" type="text"
                               value="{{ $kadesDrawerObj->nama_pegawai }}"
                               placeholder="Masukkan nama Kepala Desa..."
                               data-wy-kades-name-sync="{{ $kadesDrawerObj->id_perangkat }}"
                               class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                @endif
                <div>
                    <label for="wy-sambutan-kutipan" class="block text-xs font-bold text-[#008035] mb-1.5">Kutipan Sorotan</label>
                    <textarea id="wy-sambutan-kutipan" name="sambutan_kutipan" data-wy-input="sambutan_kutipan" rows="2"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->sambutan_kutipan }}</textarea>
                </div>
                <div>
                    <label for="wy-sambutan-isi" class="block text-xs font-bold text-[#008035] mb-1.5">Isi Sambutan Lengkap</label>
                    <textarea id="wy-sambutan-isi" name="sambutan_isi" data-wy-input="sambutan_isi" rows="5"
                              placeholder="Pisahkan paragraf dengan satu baris kosong..."
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->sambutan_isi }}</textarea>
                </div>
                <div class="pt-3 border-t border-slate-100 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <label class="block text-xs font-bold text-[#008035]">Foto Kepala Desa (AI Portrait)</label>
                        <span class="px-2 py-0.5 rounded-full bg-[#E3EFE6] text-[#008035] text-[10px] font-extrabold">AI Auto BG &amp; Half-Body</span>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Saat mengunggah foto, sistem AI otomatis menghapus background menjadi PNG transparan dan memotong komposisi menjadi portrait setengah badan.
                    </p>
                    @if(!empty($portal->sambutan_foto))
                        <div class="flex flex-wrap items-center justify-between gap-3 p-2.5 rounded-lg bg-[#F6FBF7] border border-slate-200">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/' . ltrim($portal->sambutan_foto, '/')) }}" alt="Foto Sambutan" class="w-12 h-14 object-contain rounded-lg bg-white border border-slate-200 p-0.5">
                                <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-700 cursor-pointer">
                                    <input type="checkbox" name="hapus_sambutan_foto" value="1" data-wy-check="hapus_sambutan_foto">
                                    <span>Hapus foto custom</span>
                                </label>
                            </div>
                            @if(!empty($portal->sambutan_foto_original))
                                <button type="button"
                                        id="btn-reprocess-kades-original"
                                        data-original-url="{{ asset('storage/' . ltrim($portal->sambutan_foto_original, '/')) }}"
                                        class="px-2.5 py-1.5 rounded-lg bg-[#008035]/10 hover:bg-[#008035] text-[#008035] hover:text-[#FEC700] text-[11px] font-bold transition cursor-pointer">
                                    Proses Ulang Asli
                                </button>
                            @endif
                        </div>
                    @endif
                    <input type="file" name="sambutan_foto" id="wy-sambutan-file" accept="image/png,image/jpeg,image/jpg,image/webp"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#008035] file:text-[#FEC700] hover:file:bg-[#006B2C] cursor-pointer">
                    <input type="file" name="sambutan_foto_original" id="wy-sambutan-original-file" class="hidden" aria-hidden="true">
                </div>
            </div>
        </div>

        {{-- PANEL: TENTANG DESA (Seksi Tentang Desa) --}}
        <div data-wy-panel="tentang" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#006B2C]">Seksi Tentang Desa</p>
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <div>
                        <span class="block text-xs font-extrabold text-[#008035]">Tampilkan Tentang Desa</span>
                        <span class="text-[11px] text-slate-500">Menampilkan profil ringkas &amp; gambaran desa.</span>
                    </div>
                    <input type="hidden" name="tentang_aktif" value="0">
                    <input type="checkbox" name="tentang_aktif" value="1" data-wy-toggle="tentang" {{ $portal->tentang_aktif ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="wy-tentang-label" class="block text-xs font-bold text-[#008035] mb-1.5">Label Subjudul</label>
                        <input id="wy-tentang-label" type="text" name="tentang_label" data-wy-input="tentang_label"
                               value="{{ $portal->tentang_label }}"
                               class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                    <div>
                        <label for="wy-tentang-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Seksi</label>
                        <input id="wy-tentang-judul" type="text" name="tentang_judul" data-wy-input="tentang_judul"
                               value="{{ $portal->tentang_judul }}"
                               class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                </div>
                <div>
                    <label for="wy-tentang-kiri" class="block text-xs font-bold text-[#008035] mb-1.5">Paragraf Pembuka &amp; Kolom Kiri</label>
                    <textarea id="wy-tentang-kiri" name="tentang_konten_kiri" data-wy-input="tentang_konten_kiri" rows="4"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->tentang_konten_kiri }}</textarea>
                </div>
                <div>
                    <label for="wy-tentang-kanan" class="block text-xs font-bold text-[#008035] mb-1.5">Paragraf Kolom Kanan</label>
                    <textarea id="wy-tentang-kanan" name="tentang_konten_kanan" data-wy-input="tentang_konten_kanan" rows="4"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->tentang_konten_kanan }}</textarea>
                </div>
                <div class="pt-3 border-t border-slate-100 space-y-2">
                    <label class="block text-xs font-bold text-[#008035]">Foto Tentang Desa</label>
                    @if(!empty($portal->tentang_gambar))
                        <div class="flex items-center gap-3 p-2.5 rounded-lg bg-[#F6FBF7] border border-slate-200">
                            <img src="{{ $portal->tentang_gambar_url }}" alt="Foto Tentang Desa" class="w-16 h-12 object-cover rounded-lg">
                            <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-700 cursor-pointer">
                                <input type="checkbox" name="hapus_tentang_gambar" value="1" data-wy-check="hapus_tentang_gambar">
                                <span>Hapus gambar</span>
                            </label>
                        </div>
                    @endif
                    <input type="file" name="tentang_gambar" id="wy-tentang-file" accept="image/png,image/jpeg,image/jpg,image/webp"
                           data-wy-image="tentang"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#008035] file:text-[#FEC700] hover:file:bg-[#006B2C] cursor-pointer">
                </div>
            </div>
        </div>

        {{-- PANEL: SEJARAH DESA --}}
        <div data-wy-panel="sejarah" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <div>
                        <span class="block text-xs font-extrabold text-[#008035]">Tampilkan Sejarah Desa</span>
                        <span class="text-[11px] text-slate-500">Menampilkan narasi sejarah &amp; 3 fase perkembangan.</span>
                    </div>
                    <input type="hidden" name="sejarah_aktif" value="0">
                    <input type="checkbox" name="sejarah_aktif" value="1" data-wy-toggle="sejarah" {{ ($portal->sejarah_aktif ?? true) ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>

                <div>
                    <label for="wy-sejarah-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Seksi Sejarah</label>
                    <input id="wy-sejarah-judul" type="text" name="sejarah_judul" data-wy-input="sejarah_judul"
                           value="{{ $portal->sejarah_judul ?: ('Sejarah ' . $portal->nama_desa) }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div>
                    <label for="wy-sejarah-konten" class="block text-xs font-bold text-[#008035] mb-1.5">Narasi Sejarah Desa</label>
                    <textarea id="wy-sejarah-konten" name="sejarah_konten" data-wy-input="sejarah_konten" rows="4"
                              placeholder="Pisahkan paragraf dengan satu baris kosong..."
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ implode("\n\n", $portal->getSejarahParagraphs()) }}</textarea>
                </div>

                <div id="wy-sejarah-fase-list" class="space-y-3">
                    @foreach($portal->getSejarahFaseList() as $fIdx => $fase)
                        <div class="wy-sejarah-fase-card p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 space-y-2" data-fase-idx="{{ $fIdx }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="wy-sejarah-fase-label text-[10px] font-extrabold uppercase tracking-wider text-[#006B2C]">Fase {{ $fIdx + 1 }}</span>
                                <button type="button" class="wy-sejarah-fase-remove text-[10px] font-bold text-rose-600 hover:text-rose-800 px-2 py-0.5 rounded bg-rose-50 hover:bg-rose-100 transition cursor-pointer">Hapus</button>
                            </div>
                            <input type="text" name="sejarah_fase[{{ $fIdx }}][title]"
                                   data-wy-input="sejarah_fase_{{ $fIdx }}_title"
                                   value="{{ $fase['title'] }}"
                                   placeholder="Judul fase (contoh: Awal Mula Permukiman)"
                                   class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs font-bold text-slate-800 focus:outline-none focus:border-[#008035]">
                            <textarea name="sejarah_fase[{{ $fIdx }}][desc]"
                                      data-wy-input="sejarah_fase_{{ $fIdx }}_desc"
                                      rows="3"
                                      placeholder="Uraian singkat fase sejarah..."
                                      class="w-full p-2.5 rounded-lg border border-slate-300 bg-white text-xs text-slate-700 focus:outline-none focus:border-[#008035]">{{ $fase['desc'] }}</textarea>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="wy-sejarah-fase-add"
                        class="w-full py-2.5 px-3 rounded-xl border border-dashed border-[#008035]/40 bg-[#F6FBF7] hover:bg-[#E3EFE6] text-xs font-extrabold text-[#008035] transition cursor-pointer flex items-center justify-center gap-1.5">
                    <span>+ Tambah Fase Sejarah</span>
                </button>
            </div>
        </div>

        {{-- PANEL: VISI & MISI --}}
        <div data-wy-panel="visi_misi" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <div>
                        <span class="block text-xs font-extrabold text-[#008035]">Tampilkan Visi &amp; Misi</span>
                        <span class="text-[11px] text-slate-500">Blok kontras hijau berisi visi dan poin misi desa.</span>
                    </div>
                    <input type="hidden" name="visi_misi_aktif" value="0">
                    <input type="checkbox" name="visi_misi_aktif" value="1" data-wy-toggle="visi_misi" {{ $portal->visi_misi_aktif ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>

                <div>
                    <label for="wy-visi" class="block text-xs font-bold text-[#008035] mb-1.5">Visi Desa</label>
                    <textarea id="wy-visi" name="visi" data-wy-input="visi" rows="3"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->visi }}</textarea>
                </div>
                <div>
                    <label for="wy-misi" class="block text-xs font-bold text-[#008035] mb-1.5">Misi Desa</label>
                    <textarea id="wy-misi" name="misi" data-wy-input="misi" rows="6"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->misi }}</textarea>
                    <p class="text-[11px] text-slate-500 mt-1">Gunakan awalan angka (<code class="font-mono">1. ...</code>, <code class="font-mono">2. ...</code>) per baris untuk tampilan daftar bernomor.</p>
                </div>
            </div>
        </div>

        {{-- PANEL: GEOGRAFIS --}}
        <div data-wy-panel="geografis" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <div>
                        <span class="block text-xs font-extrabold text-[#008035]">Tampilkan Kondisi Geografis</span>
                        <span class="text-[11px] text-slate-500">Menampilkan peta wilayah, luas, dan batas desa.</span>
                    </div>
                    <input type="hidden" name="geografis_aktif" value="0">
                    <input type="checkbox" name="geografis_aktif" value="1" data-wy-toggle="geografis" {{ $portal->geografis_aktif ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>

                <div>
                    <label for="wy-geografis-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Seksi Geografis</label>
                    <input id="wy-geografis-judul" type="text" name="geografis_judul" data-wy-input="geografis_judul"
                           value="{{ $portal->geografis_judul }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div>
                    <label for="wy-geografis-konten" class="block text-xs font-bold text-[#008035] mb-1.5">Deskripsi Wilayah</label>
                    <textarea id="wy-geografis-konten" name="geografis_konten" data-wy-input="geografis_konten" rows="3"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->geografis_konten }}</textarea>
                </div>
                <div>
                    <label for="wy-geografis-luas" class="block text-xs font-bold text-[#008035] mb-1.5">Luas Wilayah</label>
                    <input id="wy-geografis-luas" type="text" name="geografis_luas" data-wy-input="geografis_luas"
                           value="{{ $portal->geografis_luas }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="wy-batas-utara" class="block text-xs font-bold text-[#008035] mb-1">Batas Utara</label>
                        <input id="wy-batas-utara" type="text" name="geografis_batas_utara" data-wy-input="geografis_batas_utara"
                               value="{{ $portal->geografis_batas_utara }}"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                    <div>
                        <label for="wy-batas-selatan" class="block text-xs font-bold text-[#008035] mb-1">Batas Selatan</label>
                        <input id="wy-batas-selatan" type="text" name="geografis_batas_selatan" data-wy-input="geografis_batas_selatan"
                               value="{{ $portal->geografis_batas_selatan }}"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                    <div>
                        <label for="wy-batas-timur" class="block text-xs font-bold text-[#008035] mb-1">Batas Timur</label>
                        <input id="wy-batas-timur" type="text" name="geografis_batas_timur" data-wy-input="geografis_batas_timur"
                               value="{{ $portal->geografis_batas_timur }}"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                    <div>
                        <label for="wy-batas-barat" class="block text-xs font-bold text-[#008035] mb-1">Batas Barat</label>
                        <input id="wy-batas-barat" type="text" name="geografis_batas_barat" data-wy-input="geografis_batas_barat"
                               value="{{ $portal->geografis_batas_barat }}"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                </div>

                @php $mapCfg = $portal->getMapConfig(); @endphp
                <div class="pt-4 mt-2 border-t border-slate-200 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#006B2C]">Lokasi Kantor &amp; Peta Satelit</p>
                        <span class="px-2 py-0.5 rounded-full bg-[#E3EFE6] text-[#008035] text-[10px] font-extrabold">3D Satellite Zoom</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="wy-lokasi-lat" class="block text-xs font-bold text-[#008035] mb-1">Latitude</label>
                            <input id="wy-lokasi-lat" type="text" inputmode="decimal" name="lokasi_latitude"
                                   value="{{ number_format($mapCfg['lat'], 6, '.', '') }}"
                                   placeholder="-8.413056"
                                   oninput="this.value=this.value.replace(',', '.').replace(/[^0-9.\-]/g, '')"
                                   class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs font-mono text-slate-800 focus:outline-none focus:border-[#008035]">
                        </div>
                        <div>
                            <label for="wy-lokasi-lng" class="block text-xs font-bold text-[#008035] mb-1">Longitude</label>
                            <input id="wy-lokasi-lng" type="text" inputmode="decimal" name="lokasi_longitude"
                                   value="{{ number_format($mapCfg['lng'], 6, '.', '') }}"
                                   placeholder="116.110000"
                                   oninput="this.value=this.value.replace(',', '.').replace(/[^0-9.\-]/g, '')"
                                   class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs font-mono text-slate-800 focus:outline-none focus:border-[#008035]">
                        </div>
                    </div>
                    <p class="text-[10px] text-slate-500">Gunakan titik sebagai pemisah desimal (contoh: <span class="font-mono">-8.413056</span>, <span class="font-mono">116.110000</span>).</p>

                    <div>
                        <label for="wy-lokasi-nama" class="block text-xs font-bold text-[#008035] mb-1">Nama Lokasi</label>
                        <input id="wy-lokasi-nama" type="text" name="lokasi_nama" data-wy-input="lokasi_nama"
                               value="{{ $mapCfg['nama'] }}"
                               placeholder="Kantor Desa Karombo"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>

                    <div>
                        <label for="wy-lokasi-alamat" class="block text-xs font-bold text-[#008035] mb-1">Alamat Lengkap Kantor Desa</label>
                        <textarea id="wy-lokasi-alamat" name="lokasi_alamat" data-wy-input="lokasi_alamat" rows="2"
                                  class="w-full p-2.5 rounded-lg border border-slate-300 bg-white text-xs text-slate-800 focus:outline-none focus:border-[#008035]">{{ $mapCfg['alamat'] }}</textarea>
                    </div>

                    <label class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                        <div>
                            <span class="block text-xs font-bold text-[#008035]">Aktifkan Animasi Zoom Satelit</span>
                            <span class="text-[10px] text-slate-500">Terbang sinematik dari Bumi → Indonesia → Lombok → Desa.</span>
                        </div>
                        <input type="hidden" name="peta_animasi_aktif" value="0">
                        <input type="checkbox" name="peta_animasi_aktif" value="1" data-wy-check="peta_animasi_aktif" {{ $mapCfg['animasi_aktif'] ? 'checked' : '' }} class="w-4 h-4 accent-[#008035] cursor-pointer">
                    </label>

                    <div>
                        <label for="wy-peta-kecepatan" class="block text-xs font-bold text-[#008035] mb-1">Kecepatan Animasi Peta</label>
                        <select id="wy-peta-kecepatan" name="peta_animasi_kecepatan"
                                class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#008035]">
                            <option value="lambat" {{ $mapCfg['kecepatan'] === 'lambat' ? 'selected' : '' }}>Lambat (Sinematik Halus)</option>
                            <option value="normal" {{ $mapCfg['kecepatan'] === 'normal' ? 'selected' : '' }}>Normal (Rekomendasi)</option>
                            <option value="cepat" {{ $mapCfg['kecepatan'] === 'cepat' ? 'selected' : '' }}>Cepat</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- PANEL: POTENSI & PEREKONOMIAN --}}
        <div data-wy-panel="potensi" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <span class="text-xs font-extrabold text-[#008035]">Tampilkan Potensi Desa</span>
                    <input type="hidden" name="potensi_aktif" value="0">
                    <input type="checkbox" name="potensi_aktif" value="1" data-wy-toggle="potensi_col" {{ $portal->potensi_aktif ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>
                <div>
                    <label for="wy-potensi-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Potensi Desa</label>
                    <input id="wy-potensi-judul" type="text" name="potensi_judul" data-wy-input="potensi_judul"
                           value="{{ $portal->potensi_judul }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div>
                    <label for="wy-potensi-konten" class="block text-xs font-bold text-[#008035] mb-1.5">Isi Potensi Desa</label>
                    <textarea id="wy-potensi-konten" name="potensi_konten" data-wy-input="potensi_konten" rows="4"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->potensi_konten }}</textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 space-y-3">
                    <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                        <span class="text-xs font-extrabold text-[#008035]">Tampilkan Perekonomian Desa</span>
                        <input type="hidden" name="perekonomian_aktif" value="0">
                        <input type="checkbox" name="perekonomian_aktif" value="1" data-wy-toggle="perekonomian_col" {{ $portal->perekonomian_aktif ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                    </label>
                    <div>
                        <label for="wy-eko-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Perekonomian</label>
                        <input id="wy-eko-judul" type="text" name="perekonomian_judul" data-wy-input="perekonomian_judul"
                               value="{{ $portal->perekonomian_judul }}"
                               class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                    </div>
                    <div>
                        <label for="wy-eko-konten" class="block text-xs font-bold text-[#008035] mb-1.5">Isi Perekonomian Desa</label>
                        <textarea id="wy-eko-konten" name="perekonomian_konten" data-wy-input="perekonomian_konten" rows="4"
                                  class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->perekonomian_konten }}</textarea>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 grid grid-cols-2 gap-2">
                    <a href="{{ route('operator.umkm.index') }}" class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-[#008035] text-[#FEC700] text-xs font-bold hover:bg-[#006B2C] transition">Kelola UMKM ↗</a>
                    <a href="{{ route('operator.pariwisata.index') }}" class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-[#008035] text-[#FEC700] text-xs font-bold hover:bg-[#006B2C] transition">Kelola Pariwisata ↗</a>
                </div>
            </div>
        </div>

        {{-- PANEL: MADING & INFORMASI --}}
        <div data-wy-panel="mading" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <p class="text-xs font-bold text-[#008035]">Mading Informasi &amp; Berita Terintegrasi</p>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Bagian Mading menampilkan 4 publikasi terbaru secara otomatis dari modul Mading Desa (saat ini <strong class="text-[#008035]">{{ $madingCount }} publikasi aktif</strong>).
                </p>
                <a href="{{ route('operator.mading.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold transition">
                    <span>Kelola Konten &amp; Foto Mading</span>
                    <span>↗</span>
                </a>
            </div>
        </div>

        {{-- PANEL: STRUKTUR PEMERINTAHAN (Seksi Struktur Organisasi Pemerintah Desa) --}}
        <div data-wy-panel="struktur" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#006B2C]">Seksi Struktur Organisasi Pemerintah Desa</p>
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <span class="text-xs font-extrabold text-[#008035]">Tampilkan Bagan Struktur</span>
                    <input type="hidden" name="struktur_aktif" value="0">
                    <input type="checkbox" name="struktur_aktif" value="1" data-wy-toggle="struktur" {{ $portal->struktur_aktif ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>

                <div>
                    <label for="wy-struktur-label" class="block text-xs font-bold text-[#008035] mb-1.5">Label Seksi</label>
                    <input id="wy-struktur-label" type="text" name="struktur_label" data-wy-input="struktur_label"
                           value="{{ $portal->struktur_label }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div>
                    <label for="wy-struktur-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Struktur</label>
                    <input id="wy-struktur-judul" type="text" name="struktur_judul" data-wy-input="struktur_judul"
                           value="{{ $portal->struktur_judul }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div>
                    <label for="wy-struktur-subjudul" class="block text-xs font-bold text-[#008035] mb-1.5">Subjudul Penjelasan</label>
                    <textarea id="wy-struktur-subjudul" name="struktur_subjudul" data-wy-input="struktur_subjudul" rows="2"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->struktur_subjudul }}</textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-extrabold text-[#008035]">Edit Nama &amp; Jabatan Pejabat Struktural</p>
                            <p class="text-[11px] text-slate-500">Perubahan langsung tampil di bagan dan tersimpan saat klik Simpan.</p>
                        </div>
                    </div>

                    @if($perangkatList->isNotEmpty())
                        <div class="space-y-2.5 max-h-[340px] overflow-y-auto pr-1">
                            @foreach($perangkatList as $pItem)
                                @php
                                    $pRowPayload = [
                                        'id'           => $pItem->id_perangkat,
                                        'kelompok'     => $pItem->kelompok,
                                        'urutan'       => $pItem->urutan,
                                        'jabatan'      => $pItem->jabatan,
                                        'nama_pegawai' => $pItem->nama_pegawai,
                                        'nipd'         => $pItem->nipd,
                                        'foto_url'     => $pItem->foto_url ?: ($pItem->kelompok === \App\Models\PerangkatDesa::KELOMPOK_PIMPINAN ? $pItem->display_foto_url : null),
                                        'aktif'        => (bool) $pItem->aktif,
                                    ];
                                @endphp
                                <div data-wy-perangkat-row="{{ $pItem->id_perangkat }}"
                                     class="rounded-xl border border-slate-200 bg-[#F6FBF7] p-3 space-y-2 transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            @if($pItem->display_foto_url)
                                                <img src="{{ $pItem->display_foto_url }}"
                                                     alt="{{ $pItem->nama_pegawai ?: $pItem->jabatan }}"
                                                     @if($pItem->kelompok === \App\Models\PerangkatDesa::KELOMPOK_PIMPINAN) data-wy-kades-foto="1" @endif
                                                     class="w-8 h-8 rounded-lg object-cover object-top border border-[#008035]/20 shrink-0">
                                            @endif
                                            <div class="min-w-0">
                                                <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $pItem->kelompok === 'pimpinan' ? 'bg-[#008035] text-[#FEC700]' : 'bg-white text-[#008035] border border-[#008035]/20' }}">
                                                    {{ $pItem->kelompok_label }}
                                                </span>
                                            </div>
                                        </div>
                                        <button type="button"
                                                onclick='document.getElementById("wy-perangkat-modal")?.classList.remove("hidden"); if(typeof openEditPerangkatModal === "function") openEditPerangkatModal(@json($pRowPayload));'
                                                class="px-2.5 py-1 rounded-lg bg-white hover:bg-[#008035] text-[#008035] hover:text-[#FEC700] border border-[#008035]/20 text-[11px] font-bold transition cursor-pointer shrink-0">
                                            Foto / Detail
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-1 gap-1.5">
                                        <input id="wy-perangkat-nama-{{ $pItem->id_perangkat }}"
                                               type="text"
                                               name="perangkat_nama[{{ $pItem->id_perangkat }}]"
                                               data-wy-input="perangkat_nama_{{ $pItem->id_perangkat }}"
                                               value="{{ $pItem->nama_pegawai }}"
                                               placeholder="Nama pejabat..."
                                               class="w-full h-9 px-2.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#008035]">
                                        <input type="text"
                                               name="perangkat_jabatan[{{ $pItem->id_perangkat }}]"
                                               data-wy-input="perangkat_jabatan_{{ $pItem->id_perangkat }}"
                                               value="{{ $pItem->jabatan }}"
                                               placeholder="Jabatan..."
                                               class="w-full h-8 px-2.5 rounded-lg border border-slate-200 bg-white/90 text-[11px] text-slate-600 focus:outline-none focus:border-[#008035]">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <button type="button" id="btn-open-perangkat-modal"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold transition cursor-pointer">
                        <span>Kelola Perangkat &amp; Foto Pejabat ({{ $perangkatList->count() }})</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- PANEL: CARA PENGAJUAN (Seksi Cara Pengajuan Surat) --}}
        <div data-wy-panel="cara" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#006B2C]">Seksi Cara Pengajuan Surat</p>
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <span class="text-xs font-extrabold text-[#008035]">Tampilkan Panduan Pengajuan</span>
                    <input type="hidden" name="cara_aktif" value="0">
                    <input type="checkbox" name="cara_aktif" value="1" data-wy-toggle="cara" {{ $portal->cara_aktif ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>

                <div>
                    <label for="wy-cara-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Seksi</label>
                    <input id="wy-cara-judul" type="text" name="cara_judul" data-wy-input="cara_judul"
                           value="{{ $portal->cara_judul }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>

                @foreach($portal->getCaraLangkahList() as $cIdx => $stepItem)
                    <div class="p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 space-y-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#006B2C]">Langkah 0{{ $cIdx + 1 }}</span>
                        <input type="text" name="cara_langkah[{{ $cIdx }}][title]"
                               data-wy-input="cara_step_{{ $cIdx }}_title"
                               value="{{ $stepItem['title'] }}"
                               class="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs font-bold text-slate-800 focus:outline-none focus:border-[#008035]">
                        <textarea name="cara_langkah[{{ $cIdx }}][desc]"
                                  data-wy-input="cara_step_{{ $cIdx }}_desc"
                                  rows="2"
                                  class="w-full p-2.5 rounded-lg border border-slate-300 bg-white text-xs text-slate-700 focus:outline-none focus:border-[#008035]">{{ $stepItem['desc'] }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- PANEL: JENIS LAYANAN SURAT --}}
        <div data-wy-panel="layanan" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <span class="text-xs font-extrabold text-[#008035]">Tampilkan Katalog Layanan Surat</span>
                    <input type="hidden" name="layanan_aktif" value="0">
                    <input type="checkbox" name="layanan_aktif" value="1" data-wy-toggle="layanan" {{ $portal->layanan_aktif ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>

                <div>
                    <label for="wy-layanan-judul" class="block text-xs font-bold text-[#008035] mb-1.5">Judul Layanan</label>
                    <input id="wy-layanan-judul" type="text" name="layanan_judul" data-wy-input="layanan_judul"
                           value="{{ $portal->layanan_judul }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div>
                    <label for="wy-layanan-subjudul" class="block text-xs font-bold text-[#008035] mb-1.5">Subjudul Layanan</label>
                    <textarea id="wy-layanan-subjudul" name="layanan_subjudul" data-wy-input="layanan_subjudul" rows="2"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->layanan_subjudul }}</textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 space-y-2">
                    <p class="text-[11px] font-bold text-slate-500">Daftar Template Surat Aktif ({{ $layananTemplates->count() }}/{{ $totalTemplates }}):</p>
                    <div class="max-h-40 overflow-y-auto space-y-1.5 pr-1">
                        @foreach($layananTemplates as $tpl)
                            <div class="px-2.5 py-1.5 rounded-lg bg-[#F6FBF7] border border-slate-200 text-xs font-semibold text-[#008035]">
                                {{ $tpl->nama_surat ?: ($tpl->jenisSurat?->nama_surat ?? $tpl->judul_surat) }}
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('admin.template_surat.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-bold transition">
                        <span>Kelola Template Surat ↗</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- PANEL: DEMOGRAFI & STATISTIK --}}
        <div data-wy-panel="demografi" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-3">
                <p class="text-xs font-extrabold text-[#008035]">Data Demografi &amp; Kependudukan (Sinkron Langsung DB)</p>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Angka total penduduk, kartu keluarga (KK), laki-laki, dan perempuan diambil otomatis secara real-time dari modul Data Penduduk.
                </p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div class="p-3 rounded-lg bg-[#F6FBF7] border border-slate-200">
                        <span class="text-slate-500 block">Total Penduduk</span>
                        <strong class="text-base font-mono text-[#008035]">{{ number_format((int) ($indeksDesa['penduduk']['total'] ?? 0), 0, ',', '.') }}</strong>
                    </div>
                    <div class="p-3 rounded-lg bg-[#F6FBF7] border border-slate-200">
                        <span class="text-slate-500 block">Jumlah KK</span>
                        <strong class="text-base font-mono text-[#008035]">{{ number_format((int) ($indeksDesa['penduduk']['kk'] ?? 0), 0, ',', '.') }}</strong>
                    </div>
                </div>
                <a href="{{ route('admin.warga.list') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold transition">
                    <span>Lihat Data Penduduk ↗</span>
                </a>
            </div>
        </div>

        {{-- PANEL: FOOTER --}}
        <div data-wy-panel="footer" class="hidden space-y-4">
            <div class="rounded-xl bg-white p-4 border border-slate-200/90 shadow-2xs space-y-4">
                <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F6FBF7] border border-slate-200 cursor-pointer">
                    <span class="text-xs font-extrabold text-[#008035]">Tampilkan Footer Website</span>
                    <input type="hidden" name="footer_aktif" value="0">
                    <input type="checkbox" name="footer_aktif" value="1" data-wy-toggle="footer" {{ $portal->footer_aktif ? 'checked' : '' }} class="w-5 h-5 accent-[#008035] cursor-pointer">
                </label>

                <div>
                    <label for="wy-footer-nama" class="block text-xs font-bold text-[#008035] mb-1.5">Nama Instansi Footer</label>
                    <input id="wy-footer-nama" type="text" name="footer_nama" data-wy-input="footer_nama"
                           value="{{ $portal->footer_nama }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
                <div>
                    <label for="wy-footer-alamat" class="block text-xs font-bold text-[#008035] mb-1.5">Alamat Kantor Desa</label>
                    <textarea id="wy-footer-alamat" name="footer_alamat" data-wy-input="footer_alamat" rows="2"
                              class="w-full p-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">{{ $portal->footer_alamat }}</textarea>
                </div>
                <div>
                    <label for="wy-footer-copy" class="block text-xs font-bold text-[#008035] mb-1.5">Teks Hak Cipta (Copyright)</label>
                    <input id="wy-footer-copy" type="text" name="footer_copyright" data-wy-input="footer_copyright"
                           value="{{ $portal->footer_copyright }}"
                           class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:border-[#008035]">
                </div>
            </div>
        </div>
    </div>

    {{-- Drawer Footer Actions --}}
    <div class="px-5 py-3.5 bg-white border-t border-slate-200 flex items-center justify-between gap-2 shrink-0">
        <button type="button" id="wy-drawer-done" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
            Tutup Panel
        </button>
        <div class="flex items-center gap-2">
            <button type="button" data-wy-action="save" class="px-4 py-2 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-white text-xs font-bold transition cursor-pointer">
                Simpan Perubahan
            </button>
            <button type="button" data-wy-action="publish" class="px-4 py-2 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition cursor-pointer">
                Publikasikan
            </button>
        </div>
    </div>
</aside>
