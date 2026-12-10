@extends('layouts.portal')

@section('title', 'Asisten Chat — ' . $portal->nama_desa)

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col" style="min-height: 70vh;">
        <div class="bg-green-800 text-white px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-bold">Asisten Chat {{ $portal->nama_desa }}</h1>
                <p class="text-xs text-green-100">
                    Mode aktif: <strong id="active-mode-label">{{ $chatSession->mode === 'operator' ? 'Operator Desa' : 'Asisten Model (Informasi Publik)' }}</strong>
                </p>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('portal.chat.mode') }}">
                    @csrf
                    <input type="hidden" name="mode" value="model">
                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $chatSession->mode === 'model' ? 'bg-yellow-400 text-green-950' : 'bg-green-700 text-white hover:bg-green-600' }}">
                        Asisten Model
                    </button>
                </form>
                <form method="POST" action="{{ route('portal.chat.mode') }}">
                    @csrf
                    <input type="hidden" name="mode" value="operator">
                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $chatSession->mode === 'operator' ? 'bg-yellow-400 text-green-950' : 'bg-green-700 text-white hover:bg-green-600' }}">
                        Hubungi Operator
                    </button>
                </form>
            </div>
        </div>

        <div class="px-6 py-2.5 bg-amber-50 border-b border-amber-100 text-xs text-amber-900">
            Asisten Model hanya menjawab informasi publik desa dari database (tidak melayani permintaan password, PIN, NIK, atau data yang disembunyikan). Untuk bantuan petugas langsung, pilih <strong>Hubungi Operator</strong>.
        </div>

        <div id="chat-messages" class="flex-1 p-6 space-y-4 overflow-y-auto bg-gray-50" style="max-height: 460px;">
            @if($messages->isEmpty())
                <div class="text-center text-sm text-gray-500 py-8">
                    Mulai percakapan dengan mengetik pertanyaan Anda di bawah ini.
                </div>
            @else
                @foreach($messages as $msg)
                    <div class="flex {{ $msg->sender_type === 'visitor' ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-lg rounded-2xl px-4 py-3 text-sm shadow-sm {{ $msg->sender_type === 'visitor' ? 'bg-green-700 text-white' : ($msg->sender_type === 'operator' ? 'bg-blue-50 border border-blue-200 text-gray-800' : 'bg-white border border-gray-200 text-gray-800') }}">
                            <div class="text-[11px] font-semibold opacity-75 mb-1">
                                {{ $msg->sender_name }} &middot; {{ $msg->created_at?->format('H:i') }}
                            </div>
                            <div class="whitespace-pre-line">{{ $msg->message }}</div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <form id="chat-form" method="POST" action="{{ route('portal.chat.send') }}" class="p-4 bg-white border-t border-gray-200 flex flex-wrap gap-3">
            @csrf
            <input type="text" name="visitor_name" value="{{ old('visitor_name', $chatSession->visitor_name) }}" placeholder="Nama Anda"
                   class="px-3 py-2 rounded-xl border border-gray-300 text-sm w-full sm:w-44">
            <input type="text" id="chat-input" name="message" required placeholder="Tulis pertanyaan atau pesan..."
                   class="px-4 py-2 rounded-xl border border-gray-300 text-sm flex-1">
            <button type="submit" class="px-5 py-2 rounded-xl bg-green-700 hover:bg-green-800 text-white font-bold text-sm">
                Kirim
            </button>
        </form>
    </div>
</div>
@endsection
