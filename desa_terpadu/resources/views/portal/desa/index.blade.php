@extends('layouts.portal')

@section('title', 'Profil Desa — ' . $portal->nama_desa)

@section('content')
<div class="bg-[#07352D] text-white py-12 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[#A5CE58] text-[11px] font-extrabold uppercase tracking-wider mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-[#A5CE58]"></span>
            Informasi Desa
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">{{ $portal->nama_desa }}</h1>
        <p class="text-emerald-100/85 mt-2 max-w-2xl text-sm sm:text-base leading-relaxed">Profil lengkap desa meliputi tentang desa, struktural pengurus, geografis, potensi, visi misi, dan perekonomian desa.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    {{-- 1. Tentang Desa --}}
    @if($portal->tentang_aktif)
    <section id="tentang" class="portal-bento-card p-6 sm:p-8">
        <div class="flex flex-col lg:flex-row items-center gap-6 lg:gap-8">
            <div class="flex-shrink-0 w-full lg:w-72 flex justify-center">
                @if(!empty($portal->tentang_gambar))
                    <img src="{{ $portal->tentang_gambar_url }}" alt="{{ $portal->tentang_judul ?: 'Tentang Desa' }}" class="w-full h-56 lg:h-64 object-cover rounded-xl shadow-sm">
                @else
                    <img src="{{ $portal->tentang_gambar_url }}" alt="Ikon {{ $portal->nama_desa }}" class="w-48 h-56 object-contain">
                @endif
            </div>
            <div class="flex-1">
                @if($portal->tentang_label)
                    <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">
                        {{ $portal->tentang_label }}
                    </span>
                @endif
                <h2 class="text-2xl font-bold text-green-900 mb-4">1. {{ $portal->tentang_judul ?: 'Tentang Desa' }}</h2>
                <div class="grid md:grid-cols-2 gap-6 text-gray-700 leading-relaxed">
                    <div class="space-y-3">
                        @foreach($portal->getTentangParagraphs('left') as $p)
                            <p>{{ $p }}</p>
                        @endforeach
                    </div>
                    <div class="space-y-3">
                        @foreach($portal->getTentangParagraphs('right') as $p)
                            <p>{{ $p }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- 2. Struktural Pengurus Desa --}}
    @if($portal->struktur_aktif)
    <section id="struktural" class="portal-bento-card p-6 sm:p-8">
        <h2 class="text-2xl font-extrabold text-[#07352D] tracking-tight mb-2">2. Struktural Pengurus Desa</h2>
        @if($portal->struktur_subjudul)
            <p class="text-gray-600 text-sm mb-6">{{ $portal->struktur_subjudul }}</p>
        @endif
        @include('partials.struktur-organisasi', ['strukturOrganisasi' => $strukturOrganisasi])
    </section>
    @endif

    {{-- 3. Geografis Desa --}}
    @if($portal->geografis_aktif)
    <section id="geografis" class="portal-bento-card p-6 sm:p-8">
        <h2 class="text-2xl font-extrabold text-[#07352D] tracking-tight mb-4">3. {{ $portal->geografis_judul ?: 'Geografis Desa' }}</h2>
        <p class="text-gray-700 leading-relaxed mb-6">{{ $portal->geografis_konten }}</p>
        <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="p-4 rounded-xl bg-green-50 border border-green-100">
                <div class="text-xs font-semibold text-green-700 uppercase">Luas Wilayah</div>
                <div class="font-bold text-gray-900 mt-1">{{ $portal->geografis_luas ?: '-' }}</div>
            </div>
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                <div class="text-xs font-semibold text-gray-500 uppercase">Batas Utara</div>
                <div class="font-semibold text-gray-900 mt-1">{{ $portal->geografis_batas_utara ?: '-' }}</div>
            </div>
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                <div class="text-xs font-semibold text-gray-500 uppercase">Batas Selatan</div>
                <div class="font-semibold text-gray-900 mt-1">{{ $portal->geografis_batas_selatan ?: '-' }}</div>
            </div>
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                <div class="text-xs font-semibold text-gray-500 uppercase">Batas Timur</div>
                <div class="font-semibold text-gray-900 mt-1">{{ $portal->geografis_batas_timur ?: '-' }}</div>
            </div>
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                <div class="text-xs font-semibold text-gray-500 uppercase">Batas Barat</div>
                <div class="font-semibold text-gray-900 mt-1">{{ $portal->geografis_batas_barat ?: '-' }}</div>
            </div>
        </div>
        @include('partials.geografis-maps', ['mapSuffix' => 'profil'])
    </section>
    @endif

    {{-- 4. Potensi & 6. Perekonomian Desa --}}
    @if($portal->potensi_aktif || $portal->perekonomian_aktif)
    <div class="grid grid-cols-1 {{ ($portal->potensi_aktif && $portal->perekonomian_aktif) ? 'md:grid-cols-2' : '' }} gap-5">
        @if($portal->potensi_aktif)
        <section id="potensi" class="portal-bento-card p-6 sm:p-8 flex flex-col gap-3">
            <span class="inline-block bg-[#A5CE58]/25 text-[#07352D] text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full self-start">Unggulan Daerah</span>
            <h2 class="text-xl font-extrabold text-[#07352D] tracking-tight">4. {{ $portal->potensi_judul ?: 'Potensi Desa' }}</h2>
            @include('partials.rich-text', ['text' => $portal->potensi_konten, 'textClass' => 'text-slate-600 text-sm sm:text-[15px] leading-relaxed'])
        </section>
        @endif

        @if($portal->perekonomian_aktif)
        <section id="perekonomian" class="portal-bento-card p-6 sm:p-8 flex flex-col gap-3">
            <span class="inline-block bg-[#07352D] text-[#A5CE58] text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full self-start">Ekonomi Masyarakat</span>
            <h2 class="text-xl font-extrabold text-[#07352D] tracking-tight">6. {{ $portal->perekonomian_judul ?: 'Perekonomian Desa' }}</h2>
            @include('partials.rich-text', ['text' => $portal->perekonomian_konten, 'textClass' => 'text-slate-600 text-sm sm:text-[15px] leading-relaxed'])
        </section>
        @endif
    </div>
    @endif

    {{-- 5. Visi & Misi Desa --}}
    @if($portal->visi_misi_aktif)
    <section id="visi-misi" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <div class="lg:col-span-5 rounded-[1.25rem] bg-[#07352D] text-white p-6 sm:p-8 flex flex-col justify-between shadow-sm">
            <div>
                <span class="inline-block bg-[#A5CE58]/20 text-[#A5CE58] text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full mb-3">Visi Desa</span>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight mb-3">5. Visi</h2>
                <p class="text-emerald-50/95 text-sm sm:text-base leading-relaxed whitespace-pre-line">{{ $portal->visi }}</p>
            </div>
        </div>
        <div class="lg:col-span-7 portal-bento-card p-6 sm:p-8 flex flex-col justify-center">
            <span class="inline-block bg-[#A5CE58]/25 text-[#07352D] text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full mb-3 self-start">Misi Desa</span>
            <h3 class="text-xl sm:text-2xl font-extrabold text-[#07352D] tracking-tight mb-3">Langkah Strategis</h3>
            @include('partials.rich-text', ['text' => $portal->misi, 'textClass' => 'text-slate-700 text-sm sm:text-[15px] leading-relaxed'])
        </div>
    </section>
    @endif

    {{-- 7. Sejarah Desa --}}
    <section id="sejarah" class="portal-bento-card p-6 sm:p-8">
        <div class="grid md:grid-cols-12 gap-8 text-slate-700 leading-relaxed items-start">
            <div class="md:col-span-7 space-y-3">
                <span class="inline-block bg-[#07352D]/5 text-[#07352D] text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full border border-[#07352D]/10">Jejak Langkah</span>
                <h2 class="text-2xl font-extrabold text-[#07352D] tracking-tight">7. Sejarah {{ $portal->nama_desa }}</h2>
                <p class="text-sm sm:text-[15px]">{{ $portal->nama_desa }} bermula dari permukiman agraris masyarakat yang tumbuh di kawasan subur lereng perbukitan dan persawahan. Nilai gotong royong, musyawarah, serta kearifan lokal menjadi fondasi utama kehidupan sosial warga sejak awal berdirinya desa.</p>
                <p class="text-sm sm:text-[15px]">Seiring perkembangan wilayah, masyarakat mulai mengembangkan sektor pertanian terpadu, perkebunan kopi dan palawija, serta kerajinan tradisional yang menjadi penggerak ekonomi keluarga.</p>
            </div>
            <div class="md:col-span-5 rounded-2xl bg-[#F6FBF7] border border-emerald-950/10 p-5 space-y-4">
                <h3 class="font-extrabold text-[#07352D] text-[11px] uppercase tracking-wider">Tonggak Perkembangan</h3>
                <ul class="space-y-3 text-xs sm:text-sm text-slate-700">
                    <li><strong class="text-[#07352D]">Fase Awal:</strong> Pembentukan dusun-dusun perintis dan penguatan lembaga adat serta musyawarah desa.</li>
                    <li><strong class="text-[#07352D]">Fase Pembangunan:</strong> Penataan infrastruktur jalan desa, irigasi pertanian, dan fasilitas pelayanan warga.</li>
                    <li><strong class="text-[#07352D]">Era Digital:</strong> Transformasi pelayanan surat online, katalog UMKM, pariwisata, dan informasi publik terpadu.</li>
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection
