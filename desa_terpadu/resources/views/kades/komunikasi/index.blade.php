<x-app-layout>
    <x-slot name="header">Komunikasi Publik &amp; Pengaduan Warga</x-slot>

    <div class="bento-grid">
        {{-- Aspirasi & Pesan Masuk Warga (Nyata dari ChatSession) --}}
        <div class="bento-span-6 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Saluran Aspirasi &amp; Laporan Cepat</h3>
                    <p>Sesi pesan warga terbaru yang masuk melalui portal desa</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Warga / Pengunjung</th>
                            <th>Pesan Terakhir</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($chats as $chat)
                            @php $lastMsg = $chat->messages->first(); @endphp
                            <tr>
                                <td style="font-weight:700;color:#07352D">{{ $chat->visitor_name ?: 'Warga Anonim' }}</td>
                                <td style="font-size:.82rem;color:#475569">{{ \Illuminate\Support\Str::limit($lastMsg?->message ?? '-', 65) }}</td>
                                <td style="font-size:.76rem;color:#64748b;white-space:nowrap">{{ optional($chat->updated_at)->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align:center;padding:36px 0;color:#64748b">Belum ada aspirasi atau pesan warga yang masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Papan Pengumuman Digital (Nyata dari MadingDesa) --}}
        <div class="bento-span-6 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Papan Pengumuman Digital (Mading)</h3>
                    <p>Informasi &amp; jadwal kegiatan yang tayang pada portal warga</p>
                </div>
                <a href="{{ route('portal.mading.index') }}" target="_blank" class="btn btn-sm btn-secondary">Lihat Portal ↗</a>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Judul Pengumuman</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($madings as $m)
                            <tr>
                                <td style="font-weight:600;color:#07352D">
                                    <a href="{{ route('portal.mading.show', $m->id_mading) }}" target="_blank" style="color:inherit;text-decoration:none">
                                        {{ \Illuminate\Support\Str::limit($m->judul, 48) }}
                                    </a>
                                </td>
                                <td><span style="font-size:.72rem;font-weight:700;color:#0C4D41;background:#F6FBF7;padding:3px 8px;border-radius:6px">{{ $m->kategori ?: 'Informasi' }}</span></td>
                                <td style="font-size:.78rem;color:#64748b;white-space:nowrap">{{ optional($m->tanggal_terbit)->format('d M Y') ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align:center;padding:36px 0;color:#64748b">Belum ada pengumuman di mading desa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
