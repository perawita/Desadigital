@extends('layouts.app')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>Kelola Pariwisata Desa</h3>
                <p>Dikelola oleh Operator. Pengelola (berdasarkan nama &amp; NIK) juga dapat mengelola destinasi miliknya.</p>
            </div>
            <a href="{{ route('operator.pariwisata.create') }}" class="btn btn-yellow">+ Tambah Pariwisata</a>
        </div>

        <div class="p-4 border-b border-gray-100 bg-slate-50/70">
            <form method="GET" action="{{ route('operator.pariwisata.index') }}" class="flex flex-wrap items-center gap-2">
                <div class="search-bar-box" style="max-width:460px">
                    <span class="search-bar-icon">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/></svg>
                    </span>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama wisata, pengelola, atau lokasi..." class="search-bar-input">
                    @if(!empty($search))
                        <a href="{{ route('operator.pariwisata.index') }}" class="search-bar-clear" title="Reset pencarian">&times;</a>
                    @endif
                    <button type="submit" class="search-bar-btn">Cari</button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Nama Wisata</th>
                        <th>Pengelola (Nama &amp; NIK)</th>
                        <th>Lokasi</th>
                        <th>Jam &amp; Tiket</th>
                        <th>Status</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pariwisatas as $wisata)
                        <tr>
                            <td class="font-bold text-gray-900">{{ $wisata->nama_wisata }}</td>
                            <td>
                                <div class="font-semibold">{{ $wisata->pengelola_nama }}</div>
                                <div class="text-xs text-gray-500">NIK: {{ $wisata->pengelola_nik }}</div>
                            </td>
                            <td>{{ $wisata->lokasi }}</td>
                            <td>
                                <div class="text-xs">{{ $wisata->jam_buka ?: '-' }}</div>
                                <div class="text-xs text-green-700 font-semibold">{{ $wisata->harga_tiket ?: '-' }}</div>
                            </td>
                            <td>
                                @if($wisata->is_published)
                                    <span class="badge-green">Dipublikasikan</span>
                                @else
                                    <span class="badge-gray">Disembunyikan</span>
                                @endif
                            </td>
                            <td style="text-align:right">
                                <div class="tbl-actions">
                                    <a href="{{ route('operator.pariwisata.edit', $wisata->id_pariwisata) }}" class="tbl-act-btn tbl-act-edit">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('operator.pariwisata.toggle', $wisata->id_pariwisata) }}" style="display:inline-flex">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="tbl-act-btn tbl-act-neutral">{{ $wisata->is_published ? 'Sembunyikan' : 'Publikasikan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('operator.pariwisata.destroy', $wisata->id_pariwisata) }}" style="display:inline-flex" onsubmit="return confirm('Hapus destinasi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tbl-act-btn tbl-act-delete">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-gray-500 py-6">Belum ada data pariwisata.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pariwisatas->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $pariwisatas->links() }}</div>
        @endif
    </div>
</div>
@endsection
