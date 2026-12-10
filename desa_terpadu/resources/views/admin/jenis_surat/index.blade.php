@php
    $routePrefix = $routePrefix ?? 'staf.jenis_surat';
    $isReadOnly = $isReadOnly ?? false;
    $canCreate = $canCreate ?? !$isReadOnly;
    $canEdit = $canEdit ?? !$isReadOnly;
    $canDelete = $canDelete ?? !$isReadOnly;
    $hasRowAction = $canEdit || $canDelete;
@endphp

<x-app-layout>
    <x-slot name="header">Daftar Jenis Surat</x-slot>

    @if(session('success'))
        <div class="alert-success">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
        <div class="g-card-header">
            <div>
                <h3>Daftar Jenis Surat</h3>
                <p>{{ $isReadOnly ? 'Lihat daftar jenis surat yang dapat diterbitkan desa (dikelola Staf Desa)' : 'Kelola jenis-jenis surat yang dapat diterbitkan desa' }}</p>
            </div>
            @if($canCreate)
                <a href="{{ route($routePrefix . '.create') }}" class="btn btn-yellow">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Jenis Surat
                </a>
            @endif
        </div>

        <div style="padding:14px 18px;border-bottom:1px solid #f3f4f6">
            <form method="GET" action="{{ route($routePrefix . '.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                <div class="search-bar-box" style="max-width:480px">
                    <span class="search-bar-icon">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode atau nama jenis surat..." class="search-bar-input">
                    @if($search)
                        <a href="{{ route($routePrefix . '.index') }}" class="search-bar-clear" title="Reset pencarian">&times;</a>
                    @endif
                    <button type="submit" class="search-bar-btn">Cari</button>
                </div>
            </form>

            @if($search)
                <div style="margin-top:8px;font-size:.78rem;color:#6b7280">
                    Ditemukan <strong style="color:#166534">{{ $jenisSurats->total() }}</strong> hasil untuk kata kunci "<strong>{{ $search }}</strong>"
                </div>
            @endif
        </div>

        <div style="overflow-x:auto">
            <table class="g-table">
                <thead>
                    <tr>
                        <th style="width:40px">No</th>
                        <th style="width:140px">Kode Surat</th>
                        <th>Nama Surat</th>
                        @if($hasRowAction)
                            <th style="text-align:right;width:160px">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($jenisSurats as $i => $j)
                        <tr>
                            <td style="color:#9ca3af;font-weight:600">{{ $jenisSurats->firstItem() + $i }}</td>
                            <td><span class="badge-green">{{ $j->kode_surat }}</span></td>
                            <td style="font-weight:500;color:#111827">{{ $j->nama_surat }}</td>
                            @if($hasRowAction)
                                <td style="text-align:right">
                                    <div class="tbl-actions">
                                        @if($canEdit)
                                            <a href="{{ route($routePrefix . '.edit', $j->id_jenis_surat) }}" class="tbl-act-btn tbl-act-edit">
                                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                Edit
                                            </a>
                                        @endif
                                        @if($canDelete)
                                            <form action="{{ route($routePrefix . '.destroy', $j->id_jenis_surat) }}" method="POST" style="display:inline-flex" onsubmit="return confirm('Hapus jenis surat ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="tbl-act-btn tbl-act-delete">
                                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $hasRowAction ? 4 : 3 }}" style="text-align:center;padding:60px 0;color:#9ca3af">
                                <p style="font-weight:600;color:#6b7280">Belum ada jenis surat</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($jenisSurats->hasPages())
            <div style="padding:14px 18px;border-top:1px solid #f3f4f6">{{ $jenisSurats->links() }}</div>
        @endif
    </div>
</x-app-layout>
