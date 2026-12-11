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
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($pariwisatas as $wisata)
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    @php $cover = ($wisata->galeri ?? [])[0] ?? null; @endphp
                    @if($cover)
                        <img src="{{ asset('storage/' . $cover) }}" alt="{{ $wisata->nama_wisata }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-green-50 flex items-center justify-center text-green-700 font-semibold text-sm">Galeri Pariwisata</div>
                    @endif
                    <div class="p-5 flex-1 flex flex-col">
                        <h2 class="text-lg font-bold text-gray-900">{{ $wisata->nama_wisata }}</h2>
                        <p class="text-sm text-gray-600 mt-1">Pengelola: <span class="font-medium">{{ $wisata->pengelola_nama }}</span></p>
                        <p class="text-sm text-gray-600">Lokasi: {{ $wisata->lokasi }}</p>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-500">{{ $wisata->jam_buka ?: 'Buka setiap hari' }}</span>
                            <a href="{{ route('portal.pariwisata.show', $wisata->id_pariwisata) }}" class="text-sm font-bold text-green-700 hover:text-green-900">Lihat Detail &rarr;</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">{{ $pariwisatas->links() }}</div>
    @endif
</div>
@endsection
