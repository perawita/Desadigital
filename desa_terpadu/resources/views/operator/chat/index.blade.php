<x-app-layout>
    <x-slot name="header">Halaman Chat Operator</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">Halaman Chat Operator</span>
    </x-slot>

    <div class="space-y-5 w-full">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {{-- Panel Kiri: Daftar Sesi Chat --}}
            <div class="lg:col-span-4 g-card overflow-hidden">
                <div class="g-card-header">
                    <div>
                        <h3>Daftar Percakapan</h3>
                        <p>Sesi chat warga &amp; pengunjung portal</p>
                    </div>
                    <span class="hdr-status-pill"><span class="hdr-dot"></span>{{ $totalSessions }} Sesi</span>
                </div>

                {{-- Pencarian & Filter Sesi --}}
                <div class="p-3.5 bg-slate-50 border-b border-slate-200 space-y-2.5">
                    <form method="GET" action="{{ route('operator.chat.index') }}">
                        @if($statusFilter !== 'all')
                            <input type="hidden" name="status" value="{{ $statusFilter }}">
                        @endif
                        <div class="search-bar-box" style="min-width:0">
                            <span class="search-bar-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/></svg>
                            </span>
                            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama pengunjung..." class="search-bar-input" style="font-size:.78rem">
                            @if($search !== '')
                                <a href="{{ route('operator.chat.index', array_filter(['status' => $statusFilter !== 'all' ? $statusFilter : null])) }}" class="search-bar-clear" title="Reset pencarian">&times;</a>
                            @endif
                            <button type="submit" class="search-bar-btn" style="padding:6px 12px;font-size:.74rem">Cari</button>
                        </div>
                    </form>

                    <div class="flex flex-wrap gap-1.5">
                        @php
                            $tabs = [
                                'all'    => 'Semua (' . $totalSessions . ')',
                                'unread' => 'Belum Dibaca (' . $unreadSessionsCount . ')',
                                'open'   => 'Aktif (' . $openSessionsCount . ')',
                                'closed' => 'Ditutup',
                            ];
                        @endphp
                        @foreach($tabs as $key => $label)
                            <a href="{{ route('operator.chat.index', array_filter(['q' => $search !== '' ? $search : null, 'status' => $key !== 'all' ? $key : null])) }}"
                               class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition-colors {{ $statusFilter === $key ? 'bg-[#0f4c2a] text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="divide-y divide-slate-100 max-h-[520px] overflow-y-auto overscroll-contain">
                    @forelse($sessions as $sess)
                        @php
                            $isActive = $activeSession && $activeSession->id_chat_session === $sess->id_chat_session;
                            $initial = strtoupper(mb_substr(trim((string) ($sess->visitor_name ?: 'W')), 0, 1));
                            $sessParams = array_merge(request()->only('q', 'status', 'page'), ['session' => $sess->id_chat_session]);
                        @endphp
                        <a href="{{ route('operator.chat.index', $sessParams) }}"
                           class="flex items-start gap-3 p-4 transition-colors {{ $isActive ? 'bg-green-50/90 border-l-4 border-green-800' : 'hover:bg-slate-50 border-l-4 border-transparent' }}">
                            <div style="width:38px;height:38px;border-radius:999px;background:{{ $isActive ? '#0f4c2a' : '#e2e8f0' }};color:{{ $isActive ? '#fff' : '#334155' }};display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.82rem;flex-shrink:0">
                                {{ $initial }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-slate-900 truncate">{{ $sess->visitor_name ?: 'Warga / Pengunjung' }}</span>
                                    @if($sess->unread_count > 0)
                                        <span class="badge-yellow shrink-0">{{ $sess->unread_count }} baru</span>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between gap-2 mt-1.5">
                                    <div class="flex items-center gap-1.5">
                                        <span class="badge-gray" style="font-size:.66rem;padding:2px 7px">{{ strtoupper($sess->mode) }}</span>
                                        @if($sess->status === 'open')
                                            <span class="badge-green" style="font-size:.66rem;padding:2px 7px">Aktif</span>
                                        @else
                                            <span class="badge-gray" style="font-size:.66rem;padding:2px 7px">Ditutup</span>
                                        @endif
                                    </div>
                                    <span class="text-[11px] text-slate-400 whitespace-nowrap">{{ $sess->last_message_at?->diffForHumans() ?? 'Baru' }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-8 text-center">
                            <div style="width:44px;height:44px;border-radius:12px;background:#f1f5f9;color:#64748b;display:flex;align-items:center;justify-content:center;margin:0 auto 10px">
                                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            </div>
                            <p class="text-sm font-bold text-slate-700">{{ $search !== '' || $statusFilter !== 'all' ? 'Tidak ada sesi yang cocok' : 'Belum ada sesi chat' }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $search !== '' || $statusFilter !== 'all' ? 'Coba ubah kata kunci atau filter status di atas.' : 'Percakapan dari asisten chat portal akan muncul di sini.' }}</p>
                        </div>
                    @endforelse
                </div>

                @if($sessions->hasPages())
                    <div class="p-3 border-t border-slate-200 bg-slate-50">
                        {{ $sessions->links() }}
                    </div>
                @endif
            </div>

            {{-- Panel Kanan: Ruang Percakapan Aktif --}}
            <div class="lg:col-span-8 g-card flex flex-col overflow-hidden">
                @if($activeSession)
                    @php
                        $activeInitial = strtoupper(mb_substr(trim((string) ($activeSession->visitor_name ?: 'W')), 0, 1));
                    @endphp
                    <div class="g-card-header">
                        <div class="flex items-center gap-3 min-w-0">
                            <div style="width:36px;height:36px;border-radius:999px;background:rgba(255,255,255,.16);color:#fde047;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.85rem;flex-shrink:0">
                                {{ $activeInitial }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="truncate">{{ $activeSession->visitor_name ?: 'Warga / Pengunjung' }}</h3>
                                <p>Mode: {{ strtoupper($activeSession->mode) }} &middot; {{ $activeSession->status === 'open' ? 'Sesi Terbuka' : 'Sesi Ditutup' }}</p>
                            </div>
                        </div>
                        <div class="hdr-action-group">
                            @if($activeSession->status === 'open')
                                <span class="hdr-status-pill"><span class="hdr-dot"></span>Aktif</span>
                            @else
                                <span class="hdr-status-pill is-hidden"><span class="hdr-dot"></span>Ditutup</span>
                            @endif
                            <form method="POST" action="{{ route('operator.chat.toggle', $activeSession->id_chat_session) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-secondary btn-sm">
                                    {{ $activeSession->status === 'open' ? 'Tutup Sesi' : 'Buka Kembali' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <div id="operator-chat-messages" class="flex-1 p-5 space-y-3.5 overflow-y-auto overscroll-contain bg-slate-50" style="min-height: 400px; max-height: 58vh;">
                        @forelse($messages as $msg)
                            @php
                                $isOp = $msg->sender_type === 'operator';
                                $isModel = $msg->sender_type === 'model';
                            @endphp
                            <div class="flex {{ $isOp ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-lg rounded-2xl px-4 py-3 text-sm shadow-xs {{ $isOp ? 'bg-[#0f4c2a] text-white rounded-br-sm' : ($isModel ? 'bg-emerald-50 border border-emerald-200 text-slate-800 rounded-bl-sm' : 'bg-white border border-slate-200 text-slate-900 rounded-bl-sm') }}">
                                    <div class="flex items-center gap-2 text-[11px] font-bold mb-1 {{ $isOp ? 'text-green-200' : ($isModel ? 'text-emerald-700' : 'text-slate-500') }}">
                                        <span>{{ $msg->sender_name }}</span>
                                        <span class="opacity-70">&bull; {{ $isOp ? 'Operator' : ($isModel ? 'Asisten AI' : 'Pengunjung') }}</span>
                                        <span class="opacity-70">&bull; {{ $msg->created_at?->format('H:i') }}</span>
                                    </div>
                                    <div class="whitespace-pre-line leading-relaxed">{{ $msg->message }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="h-full min-h-[320px] flex flex-col items-center justify-center text-center px-6">
                                <div style="width:48px;height:48px;border-radius:14px;background:#fff;border:1px solid #e2e8f0;color:#64748b;display:flex;align-items:center;justify-content:center;margin-bottom:12px">
                                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Belum ada riwayat pesan</p>
                                <p class="text-xs text-slate-500 mt-1 max-w-sm">Kirim balasan sebagai Operator Desa melalui kolom pesan di bawah untuk memulai atau mengambil alih percakapan.</p>
                            </div>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('operator.chat.reply', $activeSession->id_chat_session) }}" class="p-4 border-t border-slate-200 bg-white">
                        @csrf
                        <div class="search-bar-box" style="padding-left:14px">
                            <input type="text" name="message" required placeholder="Tulis balasan sebagai Operator Desa..." class="search-bar-input" autocomplete="off">
                            <button type="submit" class="search-bar-btn">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                Kirim Balasan
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-12 text-center my-auto min-h-[460px] flex flex-col items-center justify-center bg-slate-50/70">
                        <div style="width:52px;height:52px;border-radius:16px;background:#fff;border:1px solid #e2e8f0;color:#0f4c2a;display:flex;align-items:center;justify-content:center;margin-bottom:12px">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Pilih Sesi Percakapan</p>
                        <p class="text-xs text-slate-500 mt-1 max-w-xs">Pilih salah satu percakapan di panel sebelah kiri untuk membaca riwayat dan mengirim balasan operator.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var box = document.getElementById('operator-chat-messages');
            if (box) box.scrollTop = box.scrollHeight;
        });
    </script>
</x-app-layout>
