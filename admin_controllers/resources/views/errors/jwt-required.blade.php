@extends('app')

@section('title', ($statusCode ?? 401) . ' - Autentikasi JWT Diperlukan')

@section('content')
<div class="min-h-screen bg-bgMint flex flex-col justify-center py-8 px-4 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white rounded-2xl shadow-card-hover border border-emerald-100 overflow-hidden">
            <div class="bg-forest text-white p-6 flex items-center gap-3 border-b border-emerald-900">
                <img src="{{ asset('images/logo.png') }}" alt="SID Platform Logo" class="w-10 h-10 rounded-box object-contain shadow-glow-lime bg-white/5 p-1 shrink-0">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-black tracking-tight text-white">SID PLATFORM</span>
                        <span class="px-1.5 py-0.2 rounded text-[9px] font-black uppercase bg-rose-500/20 text-rose-300 border border-rose-400/30">JWT GUARD</span>
                    </div>
                    <p class="text-[11px] text-slate-300">Control Plane &bull; Keamanan Token API</p>
                </div>
            </div>

            <div class="p-6 sm:p-8 text-center space-y-4">
                <div class="w-14 h-14 mx-auto rounded-full bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center">
                    <i data-lucide="shield-alert" class="w-7 h-7"></i>
                </div>

                <div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-rose-100 text-rose-700">HTTP {{ $statusCode ?? 401 }}</span>
                    <h1 class="text-lg font-black text-forest mt-2">{{ $title ?? 'Akses Wajib Menggunakan JWT Valid' }}</h1>
                    <p class="text-xs text-textMuted mt-1.5 leading-relaxed">
                        {{ $message ?? 'Halaman Admin Laravel ini hanya menerima token JWT yang valid dari endpoint login API.' }}
                    </p>
                </div>

                <div class="p-3.5 rounded-box bg-bgMint border border-emerald-200 text-left text-[11px] text-textPrimary space-y-1.5">
                    <p class="font-bold text-forest">Cara Mengakses dengan JWT:</p>
                    <p>1. Lakukan autentikasi pada frontend atau API via <code class="font-mono font-bold text-emerald-800">POST /api/v1/login</code>.</p>
                    <p>2. Sertakan JWT pada header <code class="font-mono text-emerald-800">Authorization: Bearer &lt;jwt&gt;</code>, cookie <code class="font-mono text-emerald-800">sid_admin_token</code>, atau parameter <code class="font-mono text-emerald-800">?token=&lt;jwt&gt;</code>.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
@endpush
