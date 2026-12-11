@extends('layouts.portal')

@section('title', 'UMKM Desa — ' . $portal->nama_desa)

@section('content')
<div class="bg-gradient-to-br from-green-800 to-green-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-3xl sm:text-4xl font-bold">UMKM {{ $portal->nama_desa }}</h1>
        <p class="text-green-100 mt-2">Temukan produk unggulan, lokasi usaha, kontak penjual, dan galeri UMKM masyarakat desa.</p>

        <form method="GET" action="{{ route('portal.umkm.index') }}" class="mt-6 flex flex-wrap gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama usaha, pemilik, atau lokasi..."
                   class="px-4 py-2.5 rounded-xl text-gray-900 bg-white w-full sm:w-80 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
            @if($kategoris->isNotEmpty())
                <select name="kategori" class="px-4 py-2.5 rounded-xl text-gray-900 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            @endif
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-yellow-400 text-green-950 font-bold text-sm hover:bg-yellow-300 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-yellow-300 transition shadow-sm cursor-pointer">Cari</button>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-10">
    @if($umkms->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center text-gray-500">
            Belum ada data UMKM yang dipublikasikan.
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($umkms as $umkm)
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    @php $cover = ($umkm->galeri ?? [])[0] ?? null; @endphp
                    @if($cover)
                        <img src="{{ asset('storage/' . $cover) }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-green-50 flex items-center justify-center text-green-700 font-semibold text-sm">Galeri UMKM</div>
                    @endif
                    <div class="p-5 flex-1 flex flex-col">
                        @if($umkm->kategori)
                            <span class="inline-block self-start px-2.5 py-0.5 rounded-full bg-green-100 text-green-800 text-xs font-semibold mb-2">{{ $umkm->kategori }}</span>
                        @endif
                        <h2 class="text-lg font-bold text-gray-900">{{ $umkm->nama_usaha }}</h2>
                        <p class="text-sm text-gray-600 mt-1">Pemilik: <span class="font-medium">{{ $umkm->pemilik_nama }}</span></p>
                        <p class="text-sm text-gray-600">Lokasi: {{ $umkm->lokasi }}</p>
                        <p class="text-sm text-green-700 font-semibold mt-1">Kontak: {{ $umkm->kontak_penjual }}</p>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-500">{{ count($umkm->produk ?? []) }} Produk</span>
                            <a href="{{ route('portal.umkm.show', $umkm->id_umkm) }}" class="text-sm font-bold text-green-700 hover:text-green-900">Lihat Detail &rarr;</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">{{ $umkms->links() }}</div>
    @endif
</div>
@endsection
