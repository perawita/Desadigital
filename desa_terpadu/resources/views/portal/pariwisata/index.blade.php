@extends('layouts.portal')

@section('title', 'Pariwisata Desa — ' . $portal->nama_desa)

@section('content')
<div class="bg-gradient-to-br from-green-800 to-green-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-3xl sm:text-4xl font-bold">Pariwisata {{ $portal->nama_desa }}</h1>
        <p class="text-green-100 mt-2">Jelajahi destinasi wisata, informasi pengelola, lokasi, serta galeri wisata desa.</p>
        <form method="GET" action="{{ route('portal.pariwisata.index') }}" class="mt-6 flex flex-wrap gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama wisata, pengelola, atau lokasi..."
                   class="px-4 py-2.5 rounded-xl text-gray-900 bg-white w-full sm:w-80 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-yellow-400 text-green-950 font-bold text-sm hover:bg-yellow-300 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-yellow-300 transition shadow-sm cursor-pointer">Cari</button>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-10">
    @if($pariwisatas->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center text-gray-500">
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
