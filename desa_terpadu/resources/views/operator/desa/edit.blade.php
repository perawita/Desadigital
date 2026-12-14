<x-app-layout>
    <x-slot name="header">Kelola Portal &amp; Profil Desa</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">Portal &amp; Profil Desa</span>
    </x-slot>
    <x-slot name="topbarActions">
        <a href="{{ route('portal') }}" target="_blank" class="btn btn-secondary btn-sm">Lihat Beranda ↗</a>
        <a href="{{ route('portal.desa') }}" target="_blank" class="btn btn-secondary btn-sm">Lihat Profil Desa ↗</a>
        <a href="{{ route('operator.mading.index') }}" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700">Kelola Mading</a>
    </x-slot>

    @php
        $isAdminPortal = $isAdminPortal ?? false;
        $editRouteName = $editRouteName ?? 'operator.desa.edit';
        $formAction = $formAction ?? route('operator.desa.update');
        $formMethod = $formMethod ?? 'PUT';
        $initialTab = request()->query('tab', 'beranda');
        if (!in_array($initialTab, ['beranda', 'profil', 'layanan', 'modul'], true)) {
            $initialTab = 'beranda';
        }
        $dbCounts = [
            ['label' => 'Mading Publik', 'val' => \Illuminate\Support\Facades\Schema::hasTable('mading_desas') ? \App\Models\MadingDesa::published()->count() : 0, 'href' => route('operator.mading.index'), 'desc' => 'Berita & pengumuman warga'],
            ['label' => 'UMKM Aktif', 'val' => \Illuminate\Support\Facades\Schema::hasTable('umkms') ? \App\Models\Umkm::published()->count() : 0, 'href' => route('operator.umkm.index'), 'desc' => 'Produk & usaha warga'],
            ['label' => 'Pariwisata', 'val' => \Illuminate\Support\Facades\Schema::hasTable('pariwisatas') ? \App\Models\Pariwisata::published()->count() : 0, 'href' => route('operator.pariwisata.index'), 'desc' => 'Destinasi unggulan desa'],
            ['label' => 'Kontak Darurat', 'val' => \Illuminate\Support\Facades\Schema::hasTable('kontak_darurats') ? \App\Models\KontakDarurat::count() : 0, 'href' => route('operator.kontak_darurat.index'), 'desc' => 'Babinsa, Damkar, Ambulans'],
            ['label' => 'Asisten Chat', 'val' => \Illuminate\Support\Facades\Schema::hasTable('chat_sessions') ? \App\Models\ChatSession::count() : 0, 'href' => route('operator.chat.index'), 'desc' => 'Pesan & aspirasi masuk'],
        ];
        $tabs = [
            ['id' => 'beranda', 'num' => '01', 'label' => 'Beranda & Hero', 'hint' => 'Hero, Sambutan & Pengumuman'],
            ['id' => 'profil',  'num' => '02', 'label' => 'Profil Desa',    'hint' => 'Tentang, Geografis, Visi Misi'],
            ['id' => 'layanan', 'num' => '03', 'label' => 'Layanan & Footer','hint' => 'Alur Surat & Kontak Bawah'],
            ['id' => 'modul',   'num' => '04', 'label' => 'Struktur & Modul','hint' => 'Perangkat, Mading & UMKM'],
        ];
    @endphp

    <div class="space-y-5 w-full">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        {{-- Header Portal --}}
        <div class="bento-hero p-6 sm:p-7 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4" style="background:#07352D">
            <div>
                <p style="font-size:.72rem;font-weight:700;color:#A5CE58">Pengaturan Portal Publik · Terhubung Langsung ke DB</p>
                <h2 style="font-size:1.5rem;font-weight:800;color:#fff;margin-top:4px;line-height:1.2">{{ $portal->nama_desa ?: 'Kelola Portal Desa' }}</h2>
                <p style="font-size:.84rem;color:rgba(255,255,255,.78);margin-top:6px;max-width:640px;line-height:1.55">
                    Pilih tab di bawah sesuai urutan tampilan di portal publik. Setiap perubahan yang Anda simpan langsung memperbarui halaman warga.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('portal') }}" target="_blank" class="btn btn-sm" style="background:#A5CE58;color:#07352D;font-weight:700">Buka Portal Publik ↗</a>
            </div>
        </div>

        {{-- Relasi Master Platform (khusus Admin) --}}
        @if($isAdminPortal && isset($controlSummary))
            <div class="g-card">
                <div class="g-card-header" style="background:#07352D;color:#fff">
                    <div>
                        <h3 style="color:#fff">Relasi Master Platform (SID Control)</h3>
                        <p style="color:rgba(255,255,255,.75)">Sinkronisasi Tenant Desa, Pengguna Platform, Paket Layanan, serta Langganan &amp; Faktur</p>
                    </div>
                    <span class="hdr-status-pill {{ $controlSummary['linked'] ? '' : 'is-hidden' }}">
                        <span class="hdr-dot"></span>{{ $controlSummary['label'] }}
                    </span>
                </div>
                <div style="padding:16px 20px;display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px">
                    <div style="padding:12px 14px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0">
                        <p style="font-size:.68rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">Tenant Desa</p>
                        <p style="font-size:.88rem;font-weight:800;color:#07352D;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $controlSummary['nama_desa'] }}</p>
                    </div>
                    <div style="padding:12px 14px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0">
                        <p style="font-size:.68rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">Pengguna Operator</p>
                        <p style="font-size:.88rem;font-weight:800;color:#07352D;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $controlSummary['operator_email'] }}</p>
                    </div>
                    <div style="padding:12px 14px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0">
                        <p style="font-size:.68rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">Paket Layanan</p>
                        <p style="font-size:.88rem;font-weight:800;color:#0C4D41;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $controlSummary['plan_name'] }}</p>
                    </div>
                    <div style="padding:12px 14px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0">
                        <p style="font-size:.68rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">Langganan &amp; Faktur</p>
                        <p style="font-size:.88rem;font-weight:800;color:#07352D;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ strtoupper((string) $controlSummary['subscription_status']) }} &middot; {{ $controlSummary['invoice_number'] }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Navigasi Tab Sesuai Urutan Visual Portal --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px" role="tablist" aria-label="Bagian Pengelolaan Portal">
            @foreach($tabs as $t)
                @php $isActive = $initialTab === $t['id']; @endphp
                <button type="button"
                        role="tab"
                        data-portal-tab="{{ $t['id'] }}"
                        aria-selected="{{ $isActive ? 'true' : 'false' }}"
                        onclick="switchPortalTab('{{ $t['id'] }}')"
                        style="text-align:left;padding:14px 16px;border-radius:10px;border:1.5px solid {{ $isActive ? '#07352D' : '#e2e8f0' }};background:{{ $isActive ? '#07352D' : '#fff' }};color:{{ $isActive ? '#fff' : '#07352D' }};cursor:pointer;transition:all .15s">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
                        <span style="font-family:monospace;font-size:.72rem;font-weight:800;color:{{ $isActive ? '#A5CE58' : '#0C4D41' }}">{{ $t['num'] }}</span>
                        <span data-tab-dot style="width:7px;height:7px;border-radius:999px;background:#A5CE58;display:{{ $isActive ? 'inline-block' : 'none' }}"></span>
                    </div>
                    <div style="font-size:.92rem;font-weight:800;margin-top:4px">{{ $t['label'] }}</div>
                    <div data-tab-hint style="font-size:.72rem;margin-top:2px;color:{{ $isActive ? 'rgba(255,255,255,.72)' : '#64748b' }}">{{ $t['hint'] }}</div>
                </button>
            @endforeach
        </div>

        {{-- TAB 01: BERANDA & HERO (Hero + Kata Sambutan + Pengumuman) --}}
        <section data-tab-panel="beranda" class="{{ $initialTab === 'beranda' ? '' : 'hidden' }} space-y-5">
            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method($formMethod)
                <input type="hidden" name="_section" value="beranda">
                <input type="hidden" name="_tab" value="beranda">

                @php
                    $heroSlides = $portal->getHeroSlides();
                    $firstHeroSrc = $heroSlides[0]['src'] ?? '';
                @endphp

                <div class="bento-grid">
                    {{-- Form Hero & Identitas (7 col) --}}
                    <div class="bento-span-7 g-card">
                        <div class="g-card-header" style="background:#07352D;color:#fff">
                            <div>
                                <h3 style="color:#fff">A. Hero Section &amp; Nama Desa</h3>
                                <p style="color:rgba(255,255,255,.75)">Bagian paling atas yang pertama kali dilihat warga di Beranda</p>
                            </div>
                            <a href="{{ route('portal') }}#beranda" target="_blank" style="font-size:.74rem;font-weight:700;color:#A5CE58;text-decoration:underline;white-space:nowrap">Lihat ↗</a>
                        </div>
                        <div style="padding:20px;display:flex;flex-direction:column;gap:14px">
                            <div>
                                <label class="f-label" for="inp-nama-desa">Nama Desa <span style="color:#dc2626">*</span></label>
                                <input id="inp-nama-desa" type="text" name="nama_desa" required value="{{ old('nama_desa', $portal->nama_desa) }}" oninput="syncHeroPreview()" class="f-input" style="height:44px;border-radius:8px">
                            </div>
                            <div>
                                <label class="f-label" for="inp-hero-judul">Judul Besar Hero <span style="color:#dc2626">*</span></label>
                                <input id="inp-hero-judul" type="text" name="hero_judul" required value="{{ old('hero_judul', $portal->hero_judul) }}" oninput="syncHeroPreview()" class="f-input" style="height:44px;border-radius:8px" placeholder="Contoh: Selamat Datang di Desa Ponggok">
                            </div>
                            <div>
                                <label class="f-label" for="inp-hero-desc">Deskripsi Singkat Hero</label>
                                <textarea id="inp-hero-desc" name="hero_deskripsi" rows="3" oninput="syncHeroPreview()" class="f-input" style="border-radius:8px;line-height:1.6" placeholder="Penjelasan singkat portal pelayanan & potensi desa...">{{ old('hero_deskripsi', $portal->hero_deskripsi) }}</textarea>
                            </div>
                            <div style="padding-top:12px;border-top:1px solid #e2e8f0">
                                <label class="f-label" for="inp-hero-images">Foto Latar Slider Hero <span style="color:#64748b;text-transform:none;font-weight:500">(PNG/JPG/WEBP, maks 4MB per foto, bisa pilih lebih dari 1)</span></label>
                                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(125px,1fr));gap:10px;margin-bottom:12px">
                                    @foreach($heroSlides as $idx => $sl)
                                        <div style="border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;background:#F6FBF7">
                                            <div style="aspect-ratio:16/10;background:#07352D;position:relative">
                                                <img src="{{ $sl['src'] }}" alt="{{ $sl['alt'] }}" style="width:100%;height:100%;object-fit:cover">
                                                <span style="position:absolute;top:6px;left:6px;padding:2px 6px;border-radius:4px;background:rgba(7,53,45,.85);color:#A5CE58;font-size:.62rem;font-weight:800">
                                                    Slide {{ $idx + 1 }}
                                                </span>
                                            </div>
                                            <div style="padding:6px 8px;display:flex;align-items:center;justify-content:space-between;gap:4px;font-size:.68rem">
                                                @if(!empty($sl['custom']) && !empty($sl['path']))
                                                    <label style="display:inline-flex;align-items:center;gap:4px;color:#b91c1c;font-weight:600;cursor:pointer">
                                                        <input type="checkbox" name="hapus_hero_images[]" value="{{ $sl['path'] }}" style="accent-color:#b91c1c">
                                                        Hapus
                                                    </label>
                                                @else
                                                    <span style="color:#64748b;font-weight:600">Bawaan</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <input id="inp-hero-images" type="file" name="hero_images[]" accept="image/png,image/jpeg,image/webp" multiple onchange="previewHeroImages(this)" class="f-input" style="height:44px;border-radius:8px">
                                <p style="font-size:.72rem;color:#64748b;margin-top:5px">Mengunggah foto baru akan menggantikan slider bawaan di halaman Beranda.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Live Preview Hero (Identik dengan Visual Portal Asli) --}}
                    <div class="bento-span-5 g-card" style="overflow:hidden">
                        <div class="g-card-header">
                            <div>
                                <h3>Pratinjau Hero Beranda</h3>
                                <p>Visual langsung menyerupai tampilan portal asli</p>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px">
                                <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Live</span>
                                <a href="{{ route('portal') }}" target="_blank" style="font-size:.72rem;font-weight:700;color:#A5CE58;text-decoration:underline;white-space:nowrap">Buka Portal ↗</a>
                            </div>
                        </div>
                        <div style="padding:14px;background:#0f172a">
                            {{-- Browser Chrome Bar --}}
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding:7px 10px;background:#1e293b;border-radius:8px 8px 0 0;border-bottom:1px solid rgba(255,255,255,.08)">
                                <div style="display:flex;gap:5px">
                                    <span style="width:8px;height:8px;border-radius:999px;background:#ef4444"></span>
                                    <span style="width:8px;height:8px;border-radius:999px;background:#f59e0b"></span>
                                    <span style="width:8px;height:8px;border-radius:999px;background:#22c55e"></span>
                                </div>
                                <div style="flex:1;max-width:220px;background:rgba(255,255,255,.08);color:rgba(255,255,255,.72);font-size:.64rem;padding:2px 8px;border-radius:4px;text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                    {{ parse_url(url('/'), PHP_URL_HOST) ?: 'localhost' }}/
                                </div>
                                <span style="font-size:.6rem;color:rgba(255,255,255,.45);font-weight:600">Beranda</span>
                            </div>

                            {{-- Actual Portal Hero Replica --}}
                            <div id="prev-hero-bg" style="position:relative;overflow:hidden;min-height:285px;display:flex;flex-direction:column;justify-content:space-between;background:#005A24 url('{{ $firstHeroSrc }}') center/cover no-repeat;border-radius:0 0 8px 8px;color:#fff;font-family:'Poppins',sans-serif">
                                <div style="position:absolute;inset:0;background:linear-gradient(180deg, rgba(0,0,0,.48) 0%, rgba(10,38,22,.36) 55%, rgba(5,46,22,.54) 100%)"></div>

                                {{-- Mini Transparent Navbar --}}
                                <div style="position:relative;z-index:2;display:flex;align-items:center;justify-content:space-between;gap:8px;padding:10px 14px">
                                    <div style="display:flex;align-items:center;gap:6px;min-width:0">
                                        <span style="width:20px;height:20px;border-radius:6px;background:#FEC700;color:#052E16;display:inline-flex;align-items:center;justify-content:center;font-size:.55rem;font-weight:800;flex-shrink:0">
                                            {{ mb_strtoupper(mb_substr($portal->nama_desa ?: 'D', 0, 2)) }}
                                        </span>
                                        <span id="prev-nama-desa" style="font-size:.7rem;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $portal->nama_desa }}</span>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:8px;font-size:.58rem;color:rgba(255,255,255,.82);font-weight:500">
                                        <span>Beranda</span>
                                        <span>Profil</span>
                                        <span>Layanan</span>
                                        <span style="padding:2px 7px;border-radius:999px;background:rgba(255,255,255,.16);color:#fff;font-weight:600">Masuk</span>
                                    </div>
                                </div>

                                {{-- Hero Main Content --}}
                                <div style="position:relative;z-index:2;padding:22px 26px 16px;text-align:left">
                                    <div id="prev-hero-judul" style="font-size:1.35rem;font-weight:700;line-height:1.2;letter-spacing:-0.015em;text-shadow:0 1px 4px rgba(0,0,0,.3);max-width:92%">{{ $portal->hero_judul }}</div>
                                    <p id="prev-hero-desc" style="font-size:.74rem;color:rgba(255,255,255,.94);margin-top:8px;line-height:1.55;max-width:88%;text-shadow:0 1px 3px rgba(0,0,0,.25)">{{ $portal->hero_deskripsi ?: 'Deskripsi singkat portal desa akan muncul di sini.' }}</p>
                                    <div style="margin-top:14px">
                                        <span style="display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:8px;background:#FEC700;color:#052E16;font-size:.72rem;font-weight:800;box-shadow:0 4px 12px rgba(0,0,0,.22)">
                                            <span>Masuk ke Layanan</span>
                                            <span>→</span>
                                        </span>
                                    </div>
                                </div>

                                {{-- Left/Right Minimalist Arrows --}}
                                <span style="position:absolute;left:7px;top:52%;transform:translateY(-50%);z-index:2;width:22px;height:22px;border-radius:999px;background:rgba(0,0,0,.25);border:1px solid rgba(255,255,255,.22);color:rgba(255,255,255,.8);display:inline-flex;align-items:center;justify-content:center;font-size:.72rem">‹</span>
                                <span style="position:absolute;right:7px;top:52%;transform:translateY(-50%);z-index:2;width:22px;height:22px;border-radius:999px;background:rgba(0,0,0,.25);border:1px solid rgba(255,255,255,.22);color:rgba(255,255,255,.8);display:inline-flex;align-items:center;justify-content:center;font-size:.72rem">›</span>

                                {{-- Slider Dots --}}
                                <div style="position:relative;z-index:2;display:flex;align-items:center;justify-content:center;gap:5px;padding:10px 0 12px">
                                    @foreach($heroSlides as $idx => $sl)
                                        <button type="button"
                                                onclick="setHeroPreviewSlide('{{ $sl['src'] }}', {{ $idx }})"
                                                data-prev-dot="{{ $idx }}"
                                                title="Lihat Slide {{ $idx + 1 }}"
                                                style="height:6px;width:{{ $idx === 0 ? '20px' : '6px' }};border-radius:999px;border:none;cursor:pointer;background:{{ $idx === 0 ? '#FEC700' : 'rgba(255,255,255,.45)' }};transition:all .2s"></button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Kata Sambutan Kepala Desa (12 col) --}}
                    @php
                        $kadesPimpinan = $perangkatList->firstWhere('kelompok', \App\Models\PerangkatDesa::KELOMPOK_PIMPINAN) ?? $perangkatList->first();
                        $sambutanFotoPreview = (!empty($portal->sambutan_foto) && \Illuminate\Support\Facades\Storage::disk('public')->exists($portal->sambutan_foto))
                            ? asset('storage/' . ltrim($portal->sambutan_foto, '/'))
                            : ($kadesPimpinan?->display_foto_url ?: asset('images/perangkat/kades.jpg'));
                    @endphp
                    <div class="bento-span-12 g-card">
                        <div class="g-card-header">
                            <div>
                                <h3>B. Kata Sambutan Kepala Desa</h3>
                                <p>Tampil tepat di bawah Hero pada Beranda &amp; halaman Profil Desa</p>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:8px;font-size:.8rem;font-weight:700;color:#07352D;cursor:pointer">
                                <input type="checkbox" name="sambutan_aktif" value="1" style="accent-color:#07352D;width:16px;height:16px" @checked(old('sambutan_aktif', $portal->sambutan_aktif ?? true))>
                                Tampilkan di Portal
                            </label>
                        </div>
                        <div style="padding:20px;display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;align-items:start">
                            <div style="display:flex;flex-direction:column;gap:10px">
                                <label class="f-label" for="inp-sambutan-foto">Foto Kata Sambutan <span style="color:#64748b;text-transform:none;font-weight:500">(PNG/JPG/WEBP, maks 3MB)</span></label>
                                <div style="display:flex;gap:14px;align-items:flex-start">
                                    <div style="width:110px;aspect-ratio:4/5;border-radius:10px;overflow:hidden;border:1px solid #d1e5d8;background:#F6FBF7;flex-shrink:0">
                                        <img id="prev-sambutan-foto" src="{{ $sambutanFotoPreview }}" alt="Preview Foto Sambutan" style="width:100%;height:100%;object-fit:cover;object-position:top">
                                    </div>
                                    <div style="flex:1;min-width:0;display:flex;flex-direction:column;gap:8px">
                                        <input id="inp-sambutan-foto" type="file" name="sambutan_foto" accept="image/png,image/jpeg,image/webp" onchange="previewSambutanFoto(this)" class="f-input" style="height:44px;border-radius:8px">
                                        @if(!empty($portal->sambutan_foto))
                                            <label style="display:inline-flex;align-items:center;gap:6px;font-size:.76rem;color:#b91c1c;font-weight:600;cursor:pointer">
                                                <input type="checkbox" name="hapus_sambutan_foto" value="1" style="accent-color:#b91c1c">
                                                Hapus foto khusus (kembali ke foto pimpinan)
                                            </label>
                                        @else
                                            <p style="font-size:.72rem;color:#64748b;line-height:1.45">Saat ini memakai foto pimpinan dari Struktur Organisasi. Unggah foto baru jika ingin berbeda.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div style="display:flex;flex-direction:column;gap:14px">
                                <div>
                                    <label class="f-label" for="inp-sambutan-judul">Judul Sambutan</label>
                                    <input id="inp-sambutan-judul" type="text" name="sambutan_judul" value="{{ old('sambutan_judul', $portal->sambutan_judul) }}" oninput="syncSambutanPreview()" class="f-input" style="height:44px;border-radius:8px" placeholder="Kata Sambutan Kepala {{ $portal->nama_desa }}">
                                </div>
                                <div>
                                    <label class="f-label" for="inp-sambutan-kutipan">Kutipan Utama (Highlight)</label>
                                    <textarea id="inp-sambutan-kutipan" name="sambutan_kutipan" rows="3" oninput="syncSambutanPreview()" class="f-input" style="border-radius:8px;line-height:1.6" placeholder="Pesan singkat yang disorot dengan garis samping kuning...">{{ old('sambutan_kutipan', $portal->sambutan_kutipan) }}</textarea>
                                </div>
                            </div>
                            <div>
                                <label class="f-label" for="inp-sambutan-isi">Isi Lengkap Sambutan <span style="color:#64748b;text-transform:none;font-weight:500">(pisahkan paragraf dengan Enter 2x)</span></label>
                                <textarea id="inp-sambutan-isi" name="sambutan_isi" rows="6" oninput="syncSambutanPreview()" class="f-input" style="border-radius:8px;line-height:1.65" placeholder="Tulis paragraf sambutan Kepala Desa...">{{ old('sambutan_isi', $portal->sambutan_isi) }}</textarea>
                            </div>
                        </div>
                        {{-- Pratinjau Visual Langsung Kata Sambutan (Menyerupai Portal Asli) --}}
                        <div style="border-top:1px solid #e2e8f0;padding:18px 20px;background:#F6FBF7">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                                <span style="font-size:.7rem;font-weight:800;color:#008035;text-transform:uppercase;letter-spacing:.12em">Pratinjau Visual Kata Sambutan</span>
                                <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Live</span>
                            </div>
                            <div style="background:#fff;border-radius:14px;padding:20px;display:grid;grid-template-columns:130px 1fr;gap:20px;align-items:center;box-shadow:0 4px 18px rgba(7,53,45,.06);font-family:'Poppins',sans-serif">
                                <div style="display:flex;flex-direction:column;gap:8px;align-items:center">
                                    <div style="width:124px;aspect-ratio:4/5;border-radius:12px;overflow:hidden;background:#E3EFE6">
                                        <img id="prev-sambutan-live-foto" src="{{ $sambutanFotoPreview }}" alt="Preview Kades" style="width:100%;height:100%;object-fit:cover;object-position:top">
                                    </div>
                                    <div style="text-align:center">
                                        <div style="font-size:.58rem;font-weight:700;color:#008035;letter-spacing:.08em;text-transform:uppercase">Kepala Desa</div>
                                        <div style="font-size:.76rem;font-weight:800;color:#052E16">{{ $kadesPimpinan?->nama_pegawai ?: 'Nama Kepala Desa' }}</div>
                                    </div>
                                </div>
                                <div style="min-width:0">
                                    <div style="width:32px;height:4px;border-radius:999px;background:#FEC700;margin-bottom:8px"></div>
                                    <div style="font-size:.62rem;font-weight:700;color:#008035;text-transform:uppercase;letter-spacing:.12em">Sambutan Pimpinan</div>
                                    <div id="prev-sambutan-judul" style="font-size:1.15rem;font-weight:800;color:#052E16;line-height:1.25;margin-top:4px">{{ $portal->sambutan_judul ?: ('Kata Sambutan Kepala ' . $portal->nama_desa) }}</div>
                                    <blockquote id="prev-sambutan-kutipan" style="margin:10px 0 0;padding:8px 12px;border-left:4px solid #FEC700;background:#F6FBF7;font-size:.78rem;font-weight:600;color:#052E16;line-height:1.5;font-style:italic">
                                        {{ $portal->sambutan_kutipan ?: 'Kutipan utama sambutan Kepala Desa akan disorot di sini.' }}
                                    </blockquote>
                                    <p id="prev-sambutan-isi" style="margin-top:10px;font-size:.74rem;color:#475569;line-height:1.65;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden">
                                        {{ $portal->sambutan_isi ?: 'Paragraf isi sambutan Kepala Desa akan tampil di bagian ini.' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Running Pengumuman Bar (12 col) --}}
                    <div class="bento-span-12 g-card">
                        <div class="g-card-header">
                            <div>
                                <h3>C. Bar Pengumuman Berjalan (Navbar Scroll)</h3>
                                <p>Teks pengumuman singkat yang muncul di bawah navbar saat warga menggulir halaman Beranda</p>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:8px;font-size:.8rem;font-weight:700;color:#07352D;cursor:pointer">
                                <input type="checkbox" name="pengumuman_aktif" value="1" style="accent-color:#07352D;width:16px;height:16px" @checked(old('pengumuman_aktif', $portal->pengumuman_aktif))>
                                Aktifkan Bar
                            </label>
                        </div>
                        <div style="padding:20px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px">
                            <div>
                                <label class="f-label">Label Singkat</label>
                                <input type="text" name="pengumuman_label" value="{{ old('pengumuman_label', $portal->pengumuman_label ?: 'Pengumuman') }}" class="f-input" style="height:44px;border-radius:8px">
                            </div>
                            <div style="grid-column:span 2 / span 2">
                                <label class="f-label">Judul / Pesan Pengumuman</label>
                                <input type="text" name="pengumuman_judul" value="{{ old('pengumuman_judul', $portal->pengumuman_judul) }}" class="f-input" style="height:44px;border-radius:8px" placeholder="Contoh: Pelayanan Kantor Desa Buka Senin–Jumat">
                            </div>
                            <div>
                                <label class="f-label">Hari</label>
                                <input type="text" name="pengumuman_hari" value="{{ old('pengumuman_hari', $portal->pengumuman_hari) }}" class="f-input" style="height:44px;border-radius:8px" placeholder="Senin - Jumat">
                            </div>
                            <div>
                                <label class="f-label">Waktu</label>
                                <input type="text" name="pengumuman_waktu" value="{{ old('pengumuman_waktu', $portal->pengumuman_waktu) }}" class="f-input" style="height:44px;border-radius:8px" placeholder="08:00 - 15:00">
                            </div>
                            <div>
                                <label class="f-label">Catatan Tambahan</label>
                                <input type="text" name="pengumuman_catatan" value="{{ old('pengumuman_catatan', $portal->pengumuman_catatan) }}" class="f-input" style="height:44px;border-radius:8px" placeholder="Bawa KTP asli bila diperlukan">
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end">
                    <button type="submit" class="btn btn-primary" style="background:#07352D;border-color:#07352D;color:#A5CE58;font-weight:700;padding:12px 28px">
                        Simpan Pengaturan Beranda &amp; Hero
                    </button>
                </div>
            </form>
        </section>

        {{-- TAB 02: PROFIL DESA (Tentang, Sejarah, Geografis, Visi Misi, Potensi & Perekonomian) --}}
        <section data-tab-panel="profil" class="{{ $initialTab === 'profil' ? '' : 'hidden' }} space-y-5">
            @include('operator.desa._sections', [
                'portal'        => $portal,
                'perangkatList' => $perangkatList,
                'formAction'    => $formAction,
                'formMethod'    => $formMethod,
                'redirectTo'    => route($editRouteName, ['tab' => 'profil']),
            ])
        </section>

        {{-- TAB 03: LAYANAN SURAT & FOOTER --}}
        <section data-tab-panel="layanan" class="{{ $initialTab === 'layanan' ? '' : 'hidden' }} space-y-5">
            <form method="POST" action="{{ $formAction }}" class="space-y-5">
                @csrf
                @method($formMethod)
                <input type="hidden" name="_section" value="layanan">
                <input type="hidden" name="_tab" value="layanan">

                <div class="bento-grid">
                    <div class="bento-span-6 g-card">
                        <div class="g-card-header">
                            <div>
                                <h3>Cara Pengajuan &amp; Jenis Layanan Surat</h3>
                                <p>Judul blok layanan surat online pada halaman Beranda</p>
                            </div>
                            <a href="{{ route('portal') }}#layanan-surat" target="_blank" style="font-size:.74rem;font-weight:700;color:#A5CE58;text-decoration:underline;white-space:nowrap">Lihat ↗</a>
                        </div>
                        <div style="padding:20px;display:flex;flex-direction:column;gap:14px">
                            <label style="display:inline-flex;align-items:center;gap:8px;font-size:.82rem;font-weight:600;color:#07352D;cursor:pointer">
                                <input type="checkbox" name="cara_aktif" value="1" style="accent-color:#07352D;width:16px;height:16px" @checked(old('cara_aktif', $portal->cara_aktif))>
                                Tampilkan bagian Cara Pengajuan Surat
                            </label>
                            <div>
                                <label class="f-label">Judul Cara Pengajuan</label>
                                <input type="text" name="cara_judul" value="{{ old('cara_judul', $portal->cara_judul ?: 'Cara Pengajuan Surat') }}" class="f-input" style="height:44px;border-radius:8px">
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:8px;font-size:.82rem;font-weight:600;color:#07352D;cursor:pointer;margin-top:4px">
                                <input type="checkbox" name="layanan_aktif" value="1" style="accent-color:#07352D;width:16px;height:16px" @checked(old('layanan_aktif', $portal->layanan_aktif))>
                                Tampilkan bagian Jenis Layanan Surat
                            </label>
                            <div>
                                <label class="f-label">Judul Layanan Surat <span style="color:#dc2626">*</span></label>
                                <input type="text" name="layanan_judul" required value="{{ old('layanan_judul', $portal->layanan_judul ?: 'Jenis Layanan Surat') }}" class="f-input" style="height:44px;border-radius:8px">
                            </div>
                            <div>
                                <label class="f-label">Subjudul Layanan Surat</label>
                                <textarea name="layanan_subjudul" rows="3" class="f-input" style="border-radius:8px;line-height:1.6">{{ old('layanan_subjudul', $portal->layanan_subjudul) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bento-span-6 g-card">
                        <div class="g-card-header">
                            <div>
                                <h3>Footer Portal Publik</h3>
                                <p>Identitas kantor desa, alamat, dan hak cipta di bagian bawah halaman</p>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:8px;font-size:.8rem;font-weight:700;color:#07352D;cursor:pointer">
                                <input type="checkbox" name="footer_aktif" value="1" style="accent-color:#07352D;width:16px;height:16px" @checked(old('footer_aktif', $portal->footer_aktif))>
                                Aktif
                            </label>
                        </div>
                        <div style="padding:20px;display:flex;flex-direction:column;gap:14px">
                            <div>
                                <label class="f-label">Nama Instansi Footer <span style="color:#dc2626">*</span></label>
                                <input type="text" name="footer_nama" required value="{{ old('footer_nama', $portal->footer_nama ?: $portal->nama_desa) }}" class="f-input" style="height:44px;border-radius:8px">
                            </div>
                            <div>
                                <label class="f-label">Alamat Kantor Desa</label>
                                <textarea name="footer_alamat" rows="3" class="f-input" style="border-radius:8px;line-height:1.6">{{ old('footer_alamat', $portal->footer_alamat) }}</textarea>
                            </div>
                            <div>
                                <label class="f-label">Teks Copyright</label>
                                <input type="text" name="footer_copyright" value="{{ old('footer_copyright', $portal->footer_copyright) }}" class="f-input" style="height:44px;border-radius:8px" placeholder="© {{ date('Y') }} Pemerintah {{ $portal->nama_desa }}">
                            </div>
                        </div>
                    </div>

                    @if($isAdminPortal)
                        {{-- Editable 4 Langkah Cara Pengajuan (khusus Admin) --}}
                        <div class="bento-span-12 g-card">
                            <div class="g-card-header">
                                <div>
                                    <h3>4 Langkah Alur Cara Pengajuan Surat</h3>
                                    <p>Edit judul dan deskripsi tiap langkah yang tampil di halaman Beranda</p>
                                </div>
                            </div>
                            <div style="padding:20px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px">
                                @foreach($portal->getCaraLangkahList() as $idx => $stepItem)
                                    <div style="background:#F6FBF7;border:1px solid #e2e8f0;border-radius:10px;padding:14px;display:flex;flex-direction:column;gap:8px">
                                        <span class="badge-green" style="align-self:flex-start">Langkah {{ $idx + 1 }}</span>
                                        <div>
                                            <label class="f-label">Judul Langkah</label>
                                            <input type="text" name="cara_langkah[{{ $idx }}][title]" class="f-input" style="height:40px;border-radius:8px" value="{{ old("cara_langkah.{$idx}.title", $stepItem['title']) }}">
                                        </div>
                                        <div>
                                            <label class="f-label">Deskripsi</label>
                                            <textarea name="cara_langkah[{{ $idx }}][desc]" rows="2" class="f-input" style="border-radius:8px;resize:vertical">{{ old("cara_langkah.{$idx}.desc", $stepItem['desc']) }}</textarea>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if(isset($activeTemplates))
                            <div class="bento-span-12 g-card">
                                <div class="g-card-header">
                                    <div>
                                        <h3>Preview Kartu Layanan (Otomatis dari Template Surat)</h3>
                                        <p>{{ $activeTemplates->count() }} template aktif dari {{ $totalTemplates ?? $activeTemplates->count() }} total template</p>
                                    </div>
                                    <a href="{{ route('admin.template_surat.index') }}" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700">Kelola Template Surat →</a>
                                </div>
                                <div style="padding:20px">
                                    @if($activeTemplates->isEmpty())
                                        <p style="font-size:.82rem;color:#64748b;font-style:italic">Belum ada Template Surat aktif.</p>
                                    @else
                                        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:10px">
                                            @foreach($activeTemplates as $tpl)
                                                <div style="background:#F6FBF7;border:1px solid #e2e8f0;border-radius:10px;padding:12px">
                                                    <span class="badge-green">{{ $tpl->jenisSurat->kode_surat ?? 'SURAT' }}</span>
                                                    <p style="font-size:.82rem;font-weight:700;color:#07352D;margin-top:6px">{{ $tpl->nama_surat ?: ($tpl->jenisSurat->nama_surat ?? $tpl->judul_surat) }}</p>
                                                    <p style="font-size:.72rem;color:#64748b;margin-top:3px;line-height:1.45">{{ \Illuminate\Support\Str::limit(strip_tags($tpl->keterangan ?: 'Layanan pembuatan surat desa.'), 75) }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endif
                </div>

                <div style="display:flex;justify-content:flex-end">
                    <button type="submit" class="btn btn-primary" style="background:#07352D;border-color:#07352D;color:#A5CE58;font-weight:700;padding:12px 28px">
                        Simpan Layanan &amp; Footer
                    </button>
                </div>
            </form>
        </section>

        {{-- TAB 04: STRUKTUR ORGANISASI & MODUL TERHUBUNG --}}
        <section data-tab-panel="modul" class="{{ $initialTab === 'modul' ? '' : 'hidden' }} space-y-5">
            <form method="POST" action="{{ $formAction }}" class="g-card">
                @csrf
                @method($formMethod)
                <input type="hidden" name="_section" value="struktur">
                <input type="hidden" name="_tab" value="modul">

                <div class="g-card-header">
                    <div>
                        <h3>Judul &amp; Tampilan Struktur Organisasi</h3>
                        <p>{{ $perangkatList->where('aktif', true)->count() }} perangkat aktif terhubung langsung ke bagan Beranda &amp; Profil Desa</p>
                    </div>
                    <label style="display:inline-flex;align-items:center;gap:8px;font-size:.8rem;font-weight:700;color:#07352D;cursor:pointer">
                        <input type="checkbox" name="struktur_aktif" value="1" style="accent-color:#07352D;width:16px;height:16px" @checked(old('struktur_aktif', $portal->struktur_aktif))>
                        Tampilkan Bagan
                    </label>
                </div>
                <div style="padding:20px;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px">
                    <div>
                        <label class="f-label">Label Bagian</label>
                        <input type="text" name="struktur_label" value="{{ old('struktur_label', $portal->struktur_label ?: 'Tata Kelola Pemerintahan') }}" class="f-input" style="height:44px;border-radius:8px">
                    </div>
                    <div>
                        <label class="f-label">Judul Bagan <span style="color:#dc2626">*</span></label>
                        <input type="text" name="struktur_judul" required value="{{ old('struktur_judul', $portal->struktur_judul ?: 'Struktur Organisasi Pemerintah Desa') }}" class="f-input" style="height:44px;border-radius:8px">
                    </div>
                    <div>
                        <label class="f-label">Subjudul</label>
                        <input type="text" name="struktur_subjudul" value="{{ old('struktur_subjudul', $portal->struktur_subjudul) }}" class="f-input" style="height:44px;border-radius:8px">
                    </div>
                </div>
                <div style="padding:0 20px 20px;display:flex;justify-content:flex-end;gap:10px">
                    <a href="{{ route('portal.desa') }}#struktural" target="_blank" class="btn btn-secondary">Lihat Bagan di Portal ↗</a>
                    <button type="submit" class="btn btn-primary" style="background:#07352D;border-color:#07352D;color:#A5CE58;font-weight:700">Simpan Pengaturan Struktur</button>
                </div>
            </form>

            <div>
                <h3 style="font-size:.98rem;font-weight:800;color:#07352D;margin-bottom:10px">Modul Konten Portal yang Terhubung</h3>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px">
                    @foreach($dbCounts as $c)
                        <a href="{{ $c['href'] }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                            <div>
                                <div style="font-size:.74rem;font-weight:600;color:#64748b">{{ $c['label'] }}</div>
                                <div style="font-size:1.7rem;font-weight:800;color:#07352D;margin-top:2px;font-variant-numeric:tabular-nums">{{ $c['val'] }}</div>
                                <div style="font-size:.76rem;color:#475569;margin-top:4px">{{ $c['desc'] }}</div>
                            </div>
                            <div style="font-size:.78rem;font-weight:700;color:#0C4D41">Kelola {{ $c['label'] }} →</div>
                        </a>
                    @endforeach
                </div>
            </div>

            @if($isAdminPortal)
                @include('admin.portal_setting._indeks_form', ['indeksStat' => $indeksStat ?? null])
                @include('admin.portal_setting._perangkat_crud', ['perangkatList' => $perangkatList])
            @endif
        </section>
    </div>

    <script>
        function switchPortalTab(tabId) {
            document.querySelectorAll('[data-tab-panel]').forEach((panel) => {
                panel.classList.toggle('hidden', panel.getAttribute('data-tab-panel') !== tabId);
            });
            document.querySelectorAll('[data-portal-tab]').forEach((btn) => {
                const active = btn.getAttribute('data-portal-tab') === tabId;
                btn.setAttribute('aria-selected', String(active));
                btn.style.borderColor = active ? '#07352D' : '#e2e8f0';
                btn.style.background = active ? '#07352D' : '#fff';
                btn.style.color = active ? '#fff' : '#07352D';
                const num = btn.querySelector('span');
                const dot = btn.querySelector('[data-tab-dot]');
                const hint = btn.querySelector('[data-tab-hint]');
                if (num) num.style.color = active ? '#A5CE58' : '#0C4D41';
                if (dot) dot.style.display = active ? 'inline-block' : 'none';
                if (hint) hint.style.color = active ? 'rgba(255,255,255,.72)' : '#64748b';
            });
            if (window.history && history.replaceState) {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tabId);
                history.replaceState(null, '', url.toString());
            }
        }

        function syncHeroPreview() {
            const nama = document.getElementById('inp-nama-desa')?.value.trim();
            const judul = document.getElementById('inp-hero-judul')?.value.trim();
            const desc = document.getElementById('inp-hero-desc')?.value.trim();
            const pNama = document.getElementById('prev-nama-desa');
            const pJudul = document.getElementById('prev-hero-judul');
            const pDesc = document.getElementById('prev-hero-desc');
            if (pNama) pNama.textContent = nama || 'Nama Desa';
            if (pJudul) pJudul.textContent = judul || 'Judul Hero Beranda';
            if (pDesc) pDesc.textContent = desc || 'Deskripsi singkat portal desa akan muncul di sini.';
        }

        function previewHeroImages(input) {
            const bg = document.getElementById('prev-hero-bg');
            if (!bg || !input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                bg.style.backgroundImage = `url('${e.target.result}')`;
            };
            reader.readAsDataURL(input.files[0]);
        }
        function setHeroPreviewSlide(src, activeIdx) {
            const bg = document.getElementById('prev-hero-bg');
            if (bg && src) {
                bg.style.backgroundImage = `url('${src}')`;
            }
            document.querySelectorAll('[data-prev-dot]').forEach((dot) => {
                const isActive = Number(dot.getAttribute('data-prev-dot')) === activeIdx;
                dot.style.width = isActive ? '20px' : '6px';
                dot.style.background = isActive ? '#FEC700' : 'rgba(255,255,255,.45)';
            });
        }
        function syncSambutanPreview() {
            const judul = document.getElementById('inp-sambutan-judul')?.value.trim();
            const kutipan = document.getElementById('inp-sambutan-kutipan')?.value.trim();
            const isi = document.getElementById('inp-sambutan-isi')?.value.trim();
            const nama = document.getElementById('inp-nama-desa')?.value.trim() || 'Desa';
            const pJudul = document.getElementById('prev-sambutan-judul');
            const pKutipan = document.getElementById('prev-sambutan-kutipan');
            const pIsi = document.getElementById('prev-sambutan-isi');
            if (pJudul) pJudul.textContent = judul || `Kata Sambutan Kepala ${nama}`;
            if (pKutipan) pKutipan.textContent = kutipan || 'Kutipan utama sambutan Kepala Desa akan disorot di sini.';
            if (pIsi) pIsi.textContent = isi || 'Paragraf isi sambutan Kepala Desa akan tampil di bagian ini.';
        }
        function previewSambutanFoto(input) {
            const img = document.getElementById('prev-sambutan-foto');
            const liveImg = document.getElementById('prev-sambutan-live-foto');
            if (!input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                if (img) img.src = e.target.result;
                if (liveImg) liveImg.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }

        if (window.location.hash === '#kelola-perangkat') {
            switchPortalTab('modul');
        } else if (window.location.hash === '#profil-desa') {
            switchPortalTab('profil');
        }
    </script>
</x-app-layout>
