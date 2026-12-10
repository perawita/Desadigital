@extends('layouts.portal')

@section('title', 'Kontak Darurat — ' . $portal->nama_desa)

@section('content')
<div class="bg-gradient-to-br from-red-700 to-red-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-3xl sm:text-4xl font-bold">Kontak Darurat Desa</h1>
        <p class="text-red-100 mt-2">Hubungi layanan darurat resmi desa: Babinsa, Bhabinkamtibmas, Ambulan, dan Damkar.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-10">
    @if($kontaks->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center text-gray-500">
            Belum ada kontak darurat yang dipublikasikan oleh operator desa.
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($kontaks as $kontak)
                <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm flex flex-col">
                    <span class="inline-block self-start px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold uppercase mb-3">
                        {{ $kontak->kategori_label }}
                    </span>
                    <h2 class="text-lg font-bold text-gray-900">{{ $kontak->nama_instansi }}</h2>
                    @if($kontak->nama_petugas)
                        <p class="text-sm text-gray-600 mt-1">Petugas: {{ $kontak->nama_petugas }}</p>
                    @endif
                    @if($kontak->alamat_pos)
                        <p class="text-xs text-gray-500 mt-1">{{ $kontak->alamat_pos }}</p>
                    @endif
                    @if($kontak->keterangan)
                        <p class="text-xs text-gray-600 mt-2">{{ $kontak->keterangan }}</p>
                    @endif
                    <div class="mt-auto pt-4">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $kontak->nomor_telepon) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm transition">
                            📞 {{ $kontak->nomor_telepon }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
