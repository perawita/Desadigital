@extends('layouts.portal')

@section('title', 'Asisten Chat — ' . $portal->nama_desa)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col" style="min-height: 70vh;">
        <div class="bg-[#07352D] text-white px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#A5CE58]">Layanan Informasi</p>
                <h1 class="text-lg font-extrabold tracking-tight">Asisten Chat {{ $portal->nama_desa }}</h1>
                <p class="text-xs text-white/80 mt-0.5">
                    Mode aktif: <strong id="active-mode-label" class="text-[#A5CE58]">{{ $chatSession->mode === 'operator' ? 'Operator Desa' : 'Asisten Model (Informasi Publik)' }}</strong>
                </p>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('portal.chat.mode') }}">
                    @csrf
                    <input type="hidden" name="mode" value="model">
                    <button type="submit" class="px-3.5 py-2 rounded-lg text-xs font-bold transition cursor-pointer {{ $chatSession->mode === 'model' ? 'bg-[#A5CE58] text-[#07352D]' : 'bg-[#0B4A3E] text-white/90 hover:bg-white/15' }}">
                        Asisten Model
                    </button>
                </form>
                <form method="POST" action="{{ route('portal.chat.mode') }}">
                    @csrf
                    <input type="hidden" name="mode" value="operator">
                    <button type="submit" class="px-3.5 py-2 rounded-lg text-xs font-bold transition cursor-pointer {{ $chatSession->mode === 'operator' ? 'bg-[#A5CE58] text-[#07352D]' : 'bg-[#0B4A3E] text-white/90 hover:bg-white/15' }}">
                        Hubungi Operator
                    </button>
                </form>
            </div>
        </div>

        <aside role="note" class="px-6 py-3 bg-[#F6FBF7] border-b border-slate-200/80 border-l-4 border-l-[#07352D] text-xs text-slate-700 leading-relaxed">
            <strong class="text-[#07352D]">Catatan Privasi:</strong> Asisten Model hanya menjawab informasi publik desa dari database (tidak melayani permintaan password, PIN, NIK, atau data sensitif). Untuk bantuan petugas langsung, pilih <strong>Hubungi Operator</strong>.
        </aside>

        <div id="chat-messages" class="flex-1 p-6 space-y-4 overflow-y-auto bg-gray-50" style="max-height: 460px;">
            @if($messages->isEmpty())
                <div class="text-center text-sm text-gray-500 py-8">
                    Mulai percakapan dengan mengetik pertanyaan Anda di bawah ini.
                </div>
            @else
                @foreach($messages as $msg)
                    <div class="flex {{ $msg->sender_type === 'visitor' ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-lg rounded-2xl px-4 py-3 text-sm shadow-sm {{ $msg->sender_type === 'visitor' ? 'bg-[#07352D] text-white' : ($msg->sender_type === 'operator' ? 'bg-blue-50 border border-blue-200 text-gray-800' : 'bg-white border border-gray-200 text-gray-800') }}">
                            <div class="text-[11px] font-semibold opacity-75 mb-1">
                                {{ $msg->sender_name }} &middot; {{ $msg->created_at?->format('H:i') }}
                            </div>
                            <div class="whitespace-pre-line">{{ $msg->message }}</div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <form id="chat-form" method="POST" action="{{ route('portal.chat.send') }}" class="p-4 bg-white border-t border-slate-200/80 flex flex-wrap items-center gap-3">
            @csrf
            <div class="w-full sm:w-48">
                <x-portal-field
                    name="visitor_name"
                    :value="old('visitor_name', $chatSession->visitor_name)"
                    placeholder="Nama Anda"
                    icon="user"
                    aria-label="Nama Anda"
                />
            </div>
            <div class="flex-1 min-w-[200px]">
                <x-portal-field
                    id="chat-input"
                    name="message"
                    required
                    placeholder="Tulis pertanyaan atau pesan..."
                    icon="chat"
                    aria-label="Tulis pertanyaan atau pesan"
                />
            </div>
            <button type="submit" class="h-11 px-6 rounded-xl bg-[#07352D] hover:bg-[#0B4A3E] text-[#A5CE58] font-bold text-sm transition cursor-pointer">
                Kirim
            </button>
        </form>
    </div>
</div>
@endsection
