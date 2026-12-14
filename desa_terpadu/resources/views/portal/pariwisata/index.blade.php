@extends('layouts.portal')

@section('title', 'Pariwisata Desa — ' . $portal->nama_desa)

@section('content')
@php $wisataHdr = $portal->getPageHeader('pariwisata'); @endphp
<x-portal-page-hero
    :eyebrow="e($wisataHdr['eyebrow'])"
    :title="$wisataHdr['title']"
    :description="$wisataHdr['description']"
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('portal')],
        ['label' => 'Potensi Desa'],
        ['label' => 'Pariwisata'],
    ]"
    :flush-bottom="true"
>
    <x-slot:aside>
        <x-portal-action-card
            :href="route('portal.umkm.index')"
            variant="umkm"
            :title="$wisataHdr['aside_title'] ?: 'Lihat UMKM Desa'"
            :subtitle="$wisataHdr['aside_subtitle'] ?: 'Produk & pelaku usaha warga'"
            :compact="true"
            class="w-full sm:w-auto"
        />
    </x-slot:aside>

    <x-slot:bottom>
        <form method="GET" action="{{ route('portal.pariwisata.index') }}" class="py-5 border-t border-white/10 flex flex-wrap items-center gap-3">
            <div class="w-full sm:w-80">
                <x-portal-search-field
                    id="pariwisata-search"
                    name="q"
                    :value="$search"
                    placeholder="Cari nama wisata, pengelola, atau lokasi..."
                    aria-label="Cari destinasi pariwisata"
                    surface="dark"
                />
            </div>
            <button type="submit" class="h-11 px-6 rounded-lg bg-[#FEC700] text-[#052E16] font-bold text-sm hover:bg-[#FFD426] focus:outline-none focus-visible:ring-2 focus-visible:ring-white transition-colors cursor-pointer">Cari</button>
        </form>
    </x-slot:bottom>
</x-portal-page-hero>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    @if($pariwisatas->isEmpty())
        <div class="bg-white rounded-lg ring-1 ring-inset ring-[#008035]/12 p-12 text-center text-sm text-slate-600">
            Belum ada destinasi pariwisata yang dipublikasikan.
        </div>
    @else
        @php $wisataTotal = $pariwisatas->count(); @endphp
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
                ])
            @endforeach
        </div>
        <div class="mt-8">{{ $pariwisatas->links() }}</div>
    @endif
</div>
@endsection
