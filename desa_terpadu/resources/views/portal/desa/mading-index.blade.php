@extends('layouts.portal')

@section('title', 'Mading Desa — ' . $portal->nama_desa)

@section('content')
<x-portal-page-hero
    eyebrow="Informasi &bull; Kabar &amp; Pengumuman"
    :title="'Mading ' . $portal->nama_desa"
    description="Berita kegiatan, pengumuman resmi pemerintah desa, serta agenda kemasyarakatan terbaru."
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
            title="Lihat Galeri Desa"
            subtitle="Dokumentasi kegiatan & foto desa"
            :compact="true"
            class="w-full sm:w-auto"
        />
    </x-slot:aside>
</x-portal-page-hero>

<div class="mading-page-wrapper w-full overflow-x-clip">
    @include('portal.desa._mading-story-wall')
</div>
@endsection
