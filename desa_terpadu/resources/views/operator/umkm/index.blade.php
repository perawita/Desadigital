@extends('layouts.app')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>Kelola UMKM Desa</h3>
                <p>Dikelola oleh Operator. Pemilik (berdasarkan nama &amp; NIK) juga dapat mengelola UMKM miliknya sendiri.</p>
            </div>
            <a href="{{ route('operator.umkm.create') }}" class="btn btn-yellow">+ Tambah UMKM</a>
        </div>

        <div class="p-4 border-b border-gray-100 bg-slate-50/70">
            <form method="GET" action="{{ route('operator.umkm.index') }}" class="flex flex-wrap items-center gap-2">
                <div class="search-bar-box" style="max-width:460px">
                    <span class="search-bar-icon">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/></svg>
                    </span>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama usaha, pemilik, atau lokasi..." class="search-bar-input">
                    @if(!empty($search))
                        <a href="{{ route('operator.umkm.index') }}" class="search-bar-clear" title="Reset pencarian">&times;</a>
                    @endif
                    <button type="submit" class="search-bar-btn">Cari</button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Nama Usaha</th>
                        <th>Pemilik (Nama &amp; NIK)</th>
                        <th>Lokasi</th>
                        <th>Kontak Penjual</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($umkms as $umkm)
                        <tr>
                            <td>
                                <div class="font-bold text-gray-900">{{ $umkm->nama_usaha }}</div>
                                @if($umkm->kategori)
                                    <span class="text-xs text-gray-500">{{ $umkm->kategori }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="font-semibold">{{ $umkm->pemilik_nama }}</div>
                                <div class="text-xs text-gray-500">NIK: {{ $umkm->pemilik_nik }}</div>
                            </td>
                            <td>{{ $umkm->lokasi }}</td>
                            <td>{{ $umkm->kontak_penjual }}</td>
                            <td>{{ count($umkm->produk ?? []) }} item</td>
                            <td>
                                @if($umkm->is_published)
                                    <span class="badge-green">Dipublikasikan</span>
                                @else
                                    <span class="badge-gray">Disembunyikan</span>
                                @endif
                            </td>
                            <td style="text-align:right">
                                <div class="tbl-actions">
                                    <a href="{{ route('operator.umkm.edit', $umkm->id_umkm) }}" class="tbl-act-btn tbl-act-edit">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('operator.umkm.toggle', $umkm->id_umkm) }}" style="display:inline-flex">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="tbl-act-btn tbl-act-neutral">{{ $umkm->is_published ? 'Sembunyikan' : 'Publikasikan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('operator.umkm.destroy', $umkm->id_umkm) }}" style="display:inline-flex" onsubmit="return confirm('Hapus UMKM ini?')">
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
                        <tr><td colspan="7" class="text-center text-gray-500 py-6">Belum ada data UMKM.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($umkms->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $umkms->links() }}</div>
        @endif
    </div>
</div>
@endsection
