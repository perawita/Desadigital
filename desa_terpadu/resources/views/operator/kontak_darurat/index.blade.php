@extends('layouts.app')

@section('content')
<div class="bento-grid items-start">
    @if(session('success'))
        <div class="bento-span-12 alert-success mb-0">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="bento-span-12 alert-danger mb-0">{{ $errors->first() }}</div>
    @endif

    <div class="bento-span-12 g-card">
        <div class="g-card-header">
            <div>
                <h3>Daftar Kontak Darurat</h3>
                <p>Mencakup Babinsa, Bhabinkamtibmas, Ambulan, dan Damkar (dikelola Operator)</p>
            </div>
            <button type="button" class="btn btn-yellow btn-sm" onclick="window.openSideDrawer('kontak-darurat-drawer')">
                + Tambah Kontak Darurat
            </button>
        </div>
        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Instansi / Petugas</th>
                        <th>Nomor Telepon</th>
                        <th>Pos &amp; Keterangan</th>
                        <th>Status</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kontaks as $kontak)
                        <tr>
                            <td><span class="badge-red">{{ $kontak->kategori_label }}</span></td>
                            <td>
                                <div class="font-bold text-gray-900">{{ $kontak->nama_instansi }}</div>
                                @if($kontak->nama_petugas)
                                    <div class="text-xs text-gray-500">{{ $kontak->nama_petugas }}</div>
                                @endif
                            </td>
                            <td class="font-bold">{{ $kontak->nomor_telepon }}</td>
                            <td>
                                <div class="text-xs text-gray-700">{{ $kontak->alamat_pos ?: '-' }}</div>
                                @if($kontak->keterangan)
                                    <div class="text-xs text-gray-500">{{ $kontak->keterangan }}</div>
                                @endif
                            </td>
                            <td>
                                @if($kontak->is_published)
                                    <span class="badge-green">Dipublikasikan</span>
                                @else
                                    <span class="badge-gray">Disembunyikan</span>
                                @endif
                            </td>
                            <td style="text-align:right">
                                <div class="tbl-actions">
                                    <form method="POST" action="{{ route('operator.kontak_darurat.toggle', $kontak->id_kontak_darurat) }}" style="display:inline-flex">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="tbl-act-btn tbl-act-neutral">{{ $kontak->is_published ? 'Sembunyikan' : 'Publikasikan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('operator.kontak_darurat.destroy', $kontak->id_kontak_darurat) }}" style="display:inline-flex" onsubmit="return confirm('Hapus kontak ini?')">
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
                        <tr><td colspan="6" class="text-center text-gray-500 py-8">Belum ada kontak darurat. Klik <strong>+ Tambah Kontak Darurat</strong> untuk menambahkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Side Drawer Tambah Kontak Darurat --}}
<div id="kontak-darurat-drawer" data-drawer-display="flex" class="side-drawer-backdrop" style="display:none;position:fixed;inset:0;z-index:80;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;padding:0" onclick="if(event.target===this)window.closeSideDrawer(this)">
    <div class="g-card side-drawer-panel" style="width:100%;max-width:480px;height:100vh;max-height:100vh;border-radius:0;overflow-y:auto;display:flex;flex-direction:column">
        <div class="g-card-header">
            <div>
                <h3>Tambah Kontak Darurat</h3>
                <p>Babinsa, Bhabinkamtibmas, Ambulan, Damkar</p>
            </div>
            <button type="button" onclick="window.closeSideDrawer('kontak-darurat-drawer')" style="color:#fff;font-size:1.25rem;font-weight:700;background:transparent;border:none;cursor:pointer;line-height:1">&times;</button>
        </div>
        <form method="POST" action="{{ route('operator.kontak_darurat.store') }}" class="p-6 space-y-4 flex-1 flex flex-col">
            @csrf
            <div class="form-group">
                <label class="f-label">Kategori *</label>
                <select name="kategori" required class="f-input">
                    @foreach($kategoriList as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="f-label">Nama Instansi / Pos *</label>
                <input type="text" name="nama_instansi" required placeholder="Contoh: Pos Babinsa Desa" class="f-input">
            </div>
            <div class="form-group">
                <label class="f-label">Nomor Telepon *</label>
                <input type="text" name="nomor_telepon" required placeholder="Contoh: 08123456789" class="f-input">
            </div>
            <div class="form-group">
                <label class="f-label">Nama Petugas</label>
                <input type="text" name="nama_petugas" class="f-input">
            </div>
            <div class="form-group">
                <label class="f-label">Alamat Pos</label>
                <input type="text" name="alamat_pos" class="f-input">
            </div>
            <div class="form-group">
                <label class="f-label">Keterangan</label>
                <input type="text" name="keterangan" placeholder="Siaga 24 Jam" class="f-input">
            </div>
            <label class="text-sm font-semibold flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_published" value="1" checked> Publikasikan ke Portal Publik
            </label>
            <div class="flex justify-end gap-2 pt-4 mt-auto border-t border-slate-100">
                <button type="button" class="btn btn-secondary" onclick="window.closeSideDrawer('kontak-darurat-drawer')">Batal</button>
                <button type="submit" class="btn btn-primary">+ Simpan Kontak</button>
            </div>
        </form>
    </div>
</div>
@endsection
