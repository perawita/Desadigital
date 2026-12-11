@extends('layouts.portal')

@section('title', 'Profil Desa — ' . $portal->nama_desa)

@section('content')
<div class="bg-gradient-to-br from-green-800 to-green-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-6">
        <span class="inline-block px-3 py-1 rounded-full bg-yellow-400/20 text-yellow-300 text-xs font-semibold uppercase tracking-wider mb-3">Informasi Desa</span>
        <h1 class="text-3xl sm:text-4xl font-bold">{{ $portal->nama_desa }}</h1>
        <p class="text-green-100 mt-2 max-w-2xl">Profil lengkap desa meliputi tentang desa, struktural pengurus, geografis, mading desa, potensi, visi misi, dan perekonomian desa.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-10 space-y-12">
    {{-- 1. Tentang Desa --}}
    @if($portal->tentang_aktif)
    <section id="tentang" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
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
    <section id="struktural" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h2 class="text-2xl font-bold text-green-900 mb-2">2. Struktural Pengurus Desa</h2>
        <p class="text-gray-600 text-sm mb-6">{{ $portal->struktur_subjudul }}</p>
        @include('partials.struktur-organisasi', ['strukturOrganisasi' => $strukturOrganisasi])
    </section>
    @endif

    {{-- 3. Geografis Desa --}}
    @if($portal->geografis_aktif)
    <section id="geografis" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h2 class="text-2xl font-bold text-green-900 mb-4">3. {{ $portal->geografis_judul ?: 'Geografis Desa' }}</h2>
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

    {{-- 4. Mading Desa (Digital Village Story Wall) --}}
    @include('portal.desa._mading-story-wall')

    {{-- 5. Potensi Desa --}}
    @if($portal->potensi_aktif)
    <section id="potensi" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h2 class="text-2xl font-bold text-green-900 mb-3">5. {{ $portal->potensi_judul ?: 'Potensi Desa' }}</h2>
        <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $portal->potensi_konten }}</div>
    </section>
    @endif

    {{-- 6. Visi & Misi Desa --}}
    @if($portal->visi_misi_aktif)
    <section id="visi-misi" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h2 class="text-2xl font-bold text-green-900 mb-4">6. Visi &amp; Misi Desa</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="p-5 rounded-xl bg-green-50 border border-green-100">
                <h3 class="font-bold text-green-900 mb-2">Visi</h3>
                <p class="text-gray-700 leading-relaxed">{{ $portal->visi }}</p>
            </div>
            <div class="p-5 rounded-xl bg-yellow-50 border border-yellow-100">
                <h3 class="font-bold text-yellow-900 mb-2">Misi</h3>
                <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $portal->misi }}</div>
            </div>
        </div>
    </section>
    @endif

    {{-- 7. Perekonomian Desa --}}
    @if($portal->perekonomian_aktif)
    <section id="perekonomian" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h2 class="text-2xl font-bold text-green-900 mb-3">7. {{ $portal->perekonomian_judul ?: 'Perekonomian Desa' }}</h2>
        <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $portal->perekonomian_konten }}</div>
    </section>
    @endif

    {{-- 8. Sejarah Desa --}}
    <section id="sejarah" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h2 class="text-2xl font-bold text-green-900 mb-4">8. Sejarah {{ $portal->nama_desa }}</h2>
        <div class="grid md:grid-cols-2 gap-6 text-gray-700 leading-relaxed">
            <div class="space-y-3">
                <p>{{ $portal->nama_desa }} bermula dari permukiman agraris masyarakat yang tumbuh di kawasan subur lereng perbukitan dan persawahan. Nilai gotong royong, musyawarah, serta kearifan lokal menjadi fondasi utama kehidupan sosial warga sejak awal berdirinya desa.</p>
                <p>Seiring perkembangan wilayah, masyarakat mulai mengembangkan sektor pertanian terpadu, perkebunan kopi dan palawija, serta kerajinan tradisional yang menjadi penggerak ekonomi keluarga.</p>
            </div>
            <div class="space-y-3 bg-green-50/70 rounded-xl p-5 border border-green-100">
                <h3 class="font-bold text-green-900 text-sm uppercase tracking-wider">Tonggak Perkembangan</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><strong class="text-green-800">Fase Awal:</strong> Pembentukan dusun-dusun perintis dan penguatan lembaga adat serta musyawarah desa.</li>
                    <li><strong class="text-green-800">Fase Pembangunan:</strong> Penataan infrastruktur jalan desa, irigasi pertanian, dan fasilitas pelayanan warga.</li>
                    <li><strong class="text-green-800">Era Digital:</strong> Transformasi pelayanan surat online, katalog UMKM, pariwisata, dan informasi publik terpadu.</li>
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection
