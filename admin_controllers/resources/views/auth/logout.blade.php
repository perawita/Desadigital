@extends('app')

@section('title', 'Keluar (Logout) - SID PLATFORM')

@section('content')
<div class="min-h-screen bg-bgMint flex flex-col justify-center py-8 px-4 sm:px-6 lg:px-8" x-data="logoutApp()">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white rounded-2xl shadow-card-hover border border-emerald-100 overflow-hidden">

            <!-- Header Banner -->
            <div class="bg-forest text-white p-6 flex items-center gap-3 border-b border-emerald-900">
                <img src="{{ asset('images/logo.png') }}" alt="SID Platform Logo" class="w-10 h-10 rounded-box object-contain shadow-glow-lime bg-white/5 p-1 shrink-0">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-black tracking-tight text-white">SID PLATFORM</span>
                        <span class="px-1.5 py-0.2 rounded text-[9px] font-black uppercase bg-lime/20 text-lime border border-lime/30">JWT SESI</span>
                    </div>
                    <p class="text-[11px] text-slate-300">Pencabutan Kredensial JWT</p>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <!-- State: Logout Berhasil -->
                <template x-if="loggedOut">
                    <div class="text-center space-y-4">
                        <div class="w-14 h-14 mx-auto rounded-full bg-lime-soft text-forest border border-lime flex items-center justify-center shadow-soft">
                            <i data-lucide="check-circle-2" class="w-7 h-7 text-emerald-700"></i>
                        </div>

                        <div>
                            <h1 class="text-lg font-black text-forest">Anda Telah Berhasil Logout</h1>
                            <p class="text-xs text-textMuted mt-1 leading-relaxed">
                                Token JWT Anda telah dicabut dari sistem dan status kehadiran akun diperbarui menjadi <strong>Offline</strong>.
                            </p>
                        </div>

                        <div class="p-3 rounded-box bg-bgMint border border-emerald-100 text-[11px] text-textMuted">
                            Silakan lakukan login ulang melalui aplikasi frontend atau <code class="font-mono font-bold text-forest">POST /api/v1/login</code> untuk mendapatkan token JWT baru.
                        </div>
                    </div>
                </template>

                <!-- State: Konfirmasi Logout -->
                <template x-if="!loggedOut">
                    <div class="space-y-5">
                        <div class="text-center">
                            <div class="w-14 h-14 mx-auto rounded-full bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center mb-3">
                                <i data-lucide="log-out" class="w-6 h-6"></i>
                            </div>
                            <h1 class="text-lg font-black text-forest">Konfirmasi Keluar Sesi</h1>
                            <p class="text-xs text-textMuted mt-1">
                                Apakah Anda yakin ingin mencabut token JWT saat ini melalui <code>/api/v1/logout</code>?
                            </p>
                        </div>

                        <template x-if="activeUser">
                            <div class="p-3.5 rounded-box bg-bgMint border border-emerald-200 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-forest text-lime font-black flex items-center justify-center text-xs shrink-0"
                                     x-text="activeUser.name ? activeUser.name.charAt(0).toUpperCase() : 'U'"></div>
                                <div class="min-w-0 flex-1 text-xs">
                                    <p class="font-extrabold text-forest truncate" x-text="activeUser.name"></p>
                                    <p class="text-[11px] text-textMuted truncate" x-text="activeUser.email"></p>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-lime/40 text-forest border border-lime/60 shrink-0"
                                      x-text="activeUser.role"></span>
                            </div>
                        </template>

                        <div class="space-y-2.5">
                            <button type="button" @click="performLogout()" :disabled="processing"
                                    class="w-full py-2.5 px-4 rounded-box bg-rose-600 text-white font-extrabold text-xs hover:bg-rose-700 transition flex items-center justify-center gap-2 shadow-sm disabled:opacity-60">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                <span x-text="processing ? 'Mencabut JWT...' : 'Ya, Keluar &amp; Cabut JWT'"></span>
                            </button>

                            <a href="{{ url('/admin') }}" class="w-full py-2.5 px-3 rounded-box bg-softGreen text-forest font-bold text-xs hover:bg-lime/40 transition flex items-center justify-center gap-1.5">
                                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                                <span>Kembali ke Portal Admin</span>
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function logoutApp() {
        const params = new URLSearchParams(window.location.search);
        let storedUser = null;
        try {
            storedUser = JSON.parse(localStorage.getItem('sid_admin_user') || 'null');
        } catch (e) {}

        return {
            loggedOut: params.get('done') === '1',
            processing: false,
            activeUser: storedUser,

            async performLogout() {
                this.processing = true;
                const token = localStorage.getItem('sid_admin_token');
                let redirectUrl = '{{ env('FRONTEND_URL', 'https://sistem-surat-desa-digital.vercel.app') }}';

                try {
                    const res = await fetch('/api/v1/logout', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            ...(token ? { 'Authorization': 'Bearer ' + token } : {})
                        }
                    });
                    const resData = await res.json();
                    if (resData?.redirect_url) {
                        redirectUrl = resData.redirect_url;
                    }
                } catch (e) {}

                if (redirectUrl && !/^https?:\/\//i.test(redirectUrl)) {
                    redirectUrl = 'https://' + redirectUrl.replace(/^\/+/, '');
                }
                localStorage.removeItem('sid_admin_token');
                localStorage.removeItem('sid_admin_user');
                window.location.href = redirectUrl;
            }
        };
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
@endpush
