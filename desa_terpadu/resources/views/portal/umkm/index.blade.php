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
        @php $umkmTotal = $umkms->count(); @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($umkms as $idx => $umkm)
                @php
                    $isFeaturedUmkm = $idx === 0 && $umkms->currentPage() === 1 && ($umkmTotal === 1 || $umkmTotal === 4 || $umkmTotal === 5);
                    $umkmSpan = '';
                    if ($isFeaturedUmkm) {
                        $umkmSpan = $umkmTotal === 5 ? 'md:col-span-2 lg:col-span-2' : 'md:col-span-2 lg:col-span-3';
                    }
                @endphp
                @include('partials.umkm-card', [
                    'umkm' => $umkm,
                    'isFeatured' => $isFeaturedUmkm,
                    'spanClass' => $umkmSpan,
                ])
            @endforeach
        </div>
        <div class="mt-8">{{ $umkms->links() }}</div>
    @endif
</div>
@endsection
