@extends('layouts.portal')

@section('title', 'Profil Desa — ' . $portal->nama_desa)

@section('content')
<style>
    .pd-display { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
</style>

<x-portal-page-hero
    eyebrow="Informasi Desa"
    :title="$portal->nama_desa"
    description="Profil lengkap desa meliputi sambutan pimpinan, tentang desa, sejarah, visi misi, struktural pengurus, geografis, serta potensi dan perekonomian."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('portal')],
        ['label' => 'Profil Desa'],
    ]"
    :flush-bottom="true"
>
    <x-slot:bottom>
        <nav data-profil-nav aria-label="Navigasi bagian profil desa"
             class="py-3.5 border-t border-white/10 flex items-center gap-1.5 overflow-x-auto no-scrollbar">
            @foreach([
                ['href' => '#sambutan-indeks', 'label' => 'Sambutan'],
                ['href' => '#tentang',         'label' => 'Tentang'],
                ['href' => '#sejarah',         'label' => 'Sejarah'],
                ['href' => '#visi-misi',       'label' => 'Visi & Misi'],
                ['href' => '#struktural',      'label' => 'Struktural'],
                ['href' => '#geografis',       'label' => 'Geografis'],
                ['href' => '#potensi',         'label' => 'Potensi & Ekonomi'],
            ] as $navItem)
                <a href="{{ $navItem['href'] }}"
                   class="px-3.5 py-2 rounded-md bg-white/[0.08] text-[13px] font-semibold text-white/85 hover:bg-white/[0.16] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700] whitespace-nowrap transition-colors duration-150">
                    {{ $navItem['label'] }}
                </a>
            @endforeach
        </nav>
    </x-slot:bottom>
</x-portal-page-hero>

{{-- Sambutan Kepala Desa --}}
@include('partials.sambutan-indeks', ['showIndeks' => false])

{{-- Tentang Desa: kalimat pembuka besar, sisanya mengalir dua kolom --}}
@if($portal->tentang_aktif)
@php
    $tentangKiri  = collect($portal->getTentangParagraphs('left'));
    $tentangKanan = collect($portal->getTentangParagraphs('right'));
    $lead         = $tentangKiri->first();
    $kiriSisa     = $tentangKiri->slice(1);
@endphp
<section id="tentang" class="scroll-mt-20 bg-white py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16">
            <div class="lg:col-span-4">
                <h2 class="pd-display text-4xl sm:text-5xl font-extrabold text-[#008035] leading-[1.02]">
                    {{ $portal->tentang_judul ?: 'Tentang Desa' }}
                </h2>
                @if($portal->tentang_label)
                    <p class="mt-3 text-sm text-slate-500">{{ $portal->tentang_label }}</p>
                @endif
            </div>

            <div class="lg:col-span-8">
                @if($lead)
                    <p class="pd-display text-xl sm:text-[26px] font-semibold text-[#008035] leading-snug max-w-3xl">{{ $lead }}</p>
                @endif
                <div class="mt-8 pt-8 border-t border-slate-200 grid md:grid-cols-2 gap-x-10 gap-y-4 text-slate-600 text-[15px] leading-[1.8]">
                    <div class="space-y-4">
                        @foreach($kiriSisa as $p)<p>{{ $p }}</p>@endforeach
                    </div>
                    <div class="space-y-4">
                        @foreach($tentangKanan as $p)<p>{{ $p }}</p>@endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Sejarah: tiga fase disusun seperti terasering sawah, naik dari bawah ke atas --}}
@if($portal->sejarah_aktif ?? true)
    @php
        $sejarahJudul = $portal->sejarah_judul ?: ('Sejarah ' . $portal->nama_desa);
        $sejarahParagraf = $portal->getSejarahParagraphs();
        $sejarahFase = $portal->getSejarahFaseList();
        $faseStyles = [
            ['li' => 'bg-[#E3EFE6] border-t-4 border-[#006B2C]/40 p-6 sm:p-8 md:min-h-[200px]', 'h3' => 'pd-display text-xl font-bold text-[#008035]', 'p' => 'mt-2 text-sm text-slate-600 leading-relaxed'],
            ['li' => 'bg-[#006B2C] border-t-4 border-[#FEC700]/60 p-6 sm:p-8 md:min-h-[280px]', 'h3' => 'pd-display text-xl font-bold text-white', 'p' => 'mt-2 text-sm text-white/90 leading-relaxed'],
            ['li' => 'bg-[#008035] border-t-4 border-[#FEC700] p-6 sm:p-8 md:min-h-[360px]', 'h3' => 'pd-display text-xl font-bold text-[#FEC700]', 'p' => 'mt-2 text-sm text-white/90 leading-relaxed'],
        ];
    @endphp
    <section id="sejarah" class="scroll-mt-20 bg-[#F6FBF7] pt-16 sm:pt-24 border-t border-[#008035]/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 pb-12 sm:pb-16">
                <h2 class="lg:col-span-5 pd-display text-4xl sm:text-5xl font-extrabold text-[#008035] leading-[1.02]">
                    {{ $sejarahJudul }}
                </h2>
                <div class="lg:col-span-7 space-y-4 text-[15px] text-slate-600 leading-[1.8] max-w-2xl">
                    @foreach($sejarahParagraf as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <ol class="grid grid-cols-1 md:grid-cols-3 md:items-end">
                @foreach($sejarahFase as $idx => $fase)
                    @php $st = $faseStyles[$idx] ?? $faseStyles[2]; @endphp
                    <li class="{{ $st['li'] }}">
                        <h3 class="{{ $st['h3'] }}">{{ $fase['title'] }}</h3>
                        <p class="{{ $st['p'] }}">{{ $fase['desc'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif

{{-- Visi & Misi: visi sebagai pernyataan besar, misi sebagai daftar di sebelahnya --}}
@if($portal->visi_misi_aktif)
<section id="visi-misi" class="scroll-mt-20 bg-[#008035] py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
            <div class="lg:col-span-7">
                <h2 class="pd-display text-lg font-bold text-[#FEC700]">Visi</h2>
                <blockquote class="pd-display mt-4 text-2xl sm:text-4xl font-bold text-white leading-[1.2] whitespace-pre-line">{{ $portal->visi ?: (\App\Models\PortalSetting::defaults()['visi'] ?? '') }}</blockquote>
            </div>
            <div class="lg:col-span-5 lg:border-l lg:border-white/15 lg:pl-12">
                <h2 class="pd-display text-lg font-bold text-[#FEC700]">Misi</h2>
                <div class="mt-4">
                    @include('partials.rich-text', ['text' => $portal->misi ?: (\App\Models\PortalSetting::defaults()['misi'] ?? ''), 'tone' => 'dark', 'textClass' => 'text-white/95 text-[15px] leading-[1.8]'])
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Struktural Pengurus Desa (Full-Bleed Direct Include) --}}
@if($portal->struktur_aktif)
<div id="struktural" class="scroll-mt-20">
    @include('partials.struktur-organisasi', ['strukturOrganisasi' => $strukturOrganisasi])
</div>
@endif

{{-- Geografis --}}
@if($portal->geografis_aktif)
<section id="geografis" class="scroll-mt-20 border-b border-[#008035]/10 bg-white py-16 sm:py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-end gap-5 lg:gap-12 mb-8 sm:mb-10">
            <div class="lg:col-span-5">
                <p class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.18em] text-[#006B2C]">
                    <span class="h-px w-7 bg-[#FEC700]" aria-hidden="true"></span>
                    Profil Wilayah
                </p>
                <h2 class="pd-display mt-3 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.05]">
                    {{ $portal->geografis_judul ?: 'Geografis Desa' }}
                </h2>
            </div>
            @if($portal->geografis_konten)
                <div class="lg:col-span-7 lg:pb-1">
                    @include('partials.rich-text', [
                        'text' => $portal->geografis_konten,
                        'textClass' => 'text-slate-600 text-sm sm:text-[15px] leading-[1.8]',
                        'class' => 'max-w-3xl',
                    ])
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-[0_12px_36px_-24px_rgba(0, 128, 53,0.35)] ring-1 ring-[#008035]/10">
            @include('partials.geografis-maps', ['mapSuffix' => 'profil', 'bleed' => false])
        </div>
    </div>
</section>
@endif

{{-- Potensi & Perekonomian --}}
@if($portal->potensi_aktif || $portal->perekonomian_aktif)
<section id="potensi" class="scroll-mt-20 bg-[#F6FBF7] py-16 sm:py-24 border-t border-[#008035]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8">
            <h2 class="pd-display text-4xl sm:text-5xl font-extrabold text-[#008035] leading-[1.02] max-w-xl">
                Potensi &amp; Perekonomian Desa
            </h2>
            <div class="grid sm:grid-cols-2 gap-3 w-full lg:w-auto lg:min-w-[480px]">
                <x-portal-action-card
                    :href="route('portal.pariwisata.index')"
                    variant="pariwisata"
                    tone="dark"
                    title="Jelajahi Pariwisata"
                    subtitle="Destinasi & wisata unggulan desa"
                    :compact="true"
                />
                <x-portal-action-card
                    :href="route('portal.umkm.index')"
                    variant="umkm"
                    title="Lihat UMKM Desa"
                    subtitle="Produk & pelaku usaha lokal"
                    :compact="true"
                />
            </div>
        </div>

        <div class="mt-12 grid grid-cols-1 {{ ($portal->potensi_aktif && $portal->perekonomian_aktif) ? 'md:grid-cols-2 md:divide-x divide-[#008035]/15' : '' }} gap-12 md:gap-0 border-t-2 border-[#008035]">
            @if($portal->potensi_aktif)
            <div class="{{ $portal->perekonomian_aktif ? 'md:pr-12' : '' }} pt-8 space-y-4">
                <h3 class="pd-display text-2xl font-bold text-[#008035]">{{ $portal->potensi_judul ?: 'Potensi Desa' }}</h3>
                @include('partials.rich-text', ['text' => $portal->potensi_konten, 'textClass' => 'text-slate-600 text-[15px] leading-[1.8]'])
            </div>
            @endif

            @if($portal->perekonomian_aktif)
            <div id="perekonomian" class="scroll-mt-24 {{ $portal->potensi_aktif ? 'md:pl-12' : '' }} pt-8 space-y-4">
                <h3 class="pd-display text-2xl font-bold text-[#008035]">{{ $portal->perekonomian_judul ?: 'Perekonomian Desa' }}</h3>
                @include('partials.rich-text', ['text' => $portal->perekonomian_konten, 'textClass' => 'text-slate-600 text-[15px] leading-[1.8]'])
            </div>
            @endif
        </div>
    </div>
</section>
@endif

<script>
    (function () {
        const nav = document.querySelector('[data-profil-nav]');
        if (!nav || nav.dataset.bound === '1') return;
        nav.dataset.bound = '1';

        const links = Array.from(nav.querySelectorAll('a[href^="#"]'));
        const header = document.querySelector('header');
        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function getOffset() {
            const h = header ? header.getBoundingClientRect().height : 80;
            return h + 16;
        }

        function setActive(hash) {
            links.forEach((link) => {
                const isActive = link.getAttribute('href') === hash;
                link.classList.toggle('bg-[#FEC700]', isActive);
                link.classList.toggle('text-[#008035]', isActive);
                link.classList.toggle('bg-white/[0.08]', !isActive);
                link.classList.toggle('text-white/85', !isActive);
            });
        }

        function scrollToTarget(hash, updateUrl = true) {
            const target = document.querySelector(hash);
            if (!target) return;
            const top = target.getBoundingClientRect().top + window.scrollY - getOffset();
            window.scrollTo({ top: Math.max(0, top), behavior: reducedMotion ? 'auto' : 'smooth' });
            setActive(hash);
            if (updateUrl && history.replaceState) history.replaceState(null, '', hash);
        }

        links.forEach((link) => {
            link.addEventListener('click', (e) => {
                const hash = link.getAttribute('href');
                if (!hash || !hash.startsWith('#')) return;
                e.preventDefault();
                scrollToTarget(hash, true);
            });
        });

        if (window.location.hash) {
            requestAnimationFrame(() => scrollToTarget(window.location.hash, false));
        }

        const sections = links.map((l) => document.querySelector(l.getAttribute('href'))).filter(Boolean);

        window.addEventListener('scroll', () => {
            const scrollPos = window.scrollY + getOffset() + 24;
            let activeHash = '';
            sections.forEach((sec) => {
                const top = sec.getBoundingClientRect().top + window.scrollY;
                if (scrollPos >= top) activeHash = '#' + sec.id;
            });
            setActive(activeHash);
        }, { passive: true });
    })();
</script>
@endsection