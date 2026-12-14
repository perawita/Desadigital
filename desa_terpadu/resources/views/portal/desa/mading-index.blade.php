@extends('layouts.portal')

@section('title', 'Mading Desa — ' . $portal->nama_desa)

@section('content')
@php $hdr = $portal->getPageHeader('mading'); @endphp
<x-portal-page-hero
    :eyebrow="e($hdr['eyebrow'])"
    :title="$hdr['title']"
    :description="$hdr['description']"
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('portal')],
        ['label' => 'Informasi'],
        ['label' => 'Mading Desa'],
    ]"
>
    <x-slot:aside>
        <x-portal-action-card
            :href="route('portal.galeri.index')"
            variant="galeri"
            :title="$hdr['aside_title'] ?: 'Lihat Galeri Desa'"
            :subtitle="$hdr['aside_subtitle'] ?: 'Dokumentasi kegiatan & foto desa'"
            :compact="true"
            class="w-full sm:w-auto"
        />
    </x-slot:aside>
</x-portal-page-hero>

<div class="mading-page-wrapper w-full overflow-x-clip">
    @include('portal.desa._mading-story-wall')
</div>
@endsection
