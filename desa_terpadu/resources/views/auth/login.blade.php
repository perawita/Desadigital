@php
    $portal = \App\Models\PortalSetting::getSettings();
    $namaDesa = $portal->nama_desa ?? 'Desa Digital';
    $logoUrl = $portal->logo_url ?? null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — {{ $namaDesa }}</title>
    <meta name="robots" content="noindex, nofollow">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .pd-display {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            letter-spacing: -0.02em;
        }
        body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body class="bg-white text-[#0F2420] min-h-screen">
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

    {{-- Left Editorial Panel (Desktop) --}}
    <aside class="hidden lg:flex lg:col-span-5 bg-[#07352D] text-white flex-col justify-center p-10 xl:p-14">
        <div class="max-w-md space-y-8">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 w-fit group focus:outline-none">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo {{ $namaDesa }}" class="w-10 h-10 rounded-lg object-contain bg-white/10 p-1">
                @else
                    <span class="w-10 h-10 rounded-lg bg-[#A5CE58] text-[#07352D] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </span>
                @endif
                <div>
                    <div class="pd-display font-extrabold text-base leading-tight text-white group-hover:text-[#A5CE58] transition-colors">{{ $namaDesa }}</div>
                    <div class="text-xs text-white/65">Sistem Informasi Desa Terpadu</div>
                </div>
            </a>

            <div class="space-y-4">
                <h1 class="pd-display text-3xl xl:text-4xl font-extrabold leading-[1.12] text-white">
                    Layanan warga, lebih dekat dan mudah diakses.
                </h1>
                <p class="text-sm xl:text-[15px] text-white/75 leading-[1.7]">
                    Masuk ke akun Anda untuk mengajukan surat keterangan resmi, memantau proses verifikasi, dan mengelola layanan administrasi {{ $namaDesa }}.
                </p>
            </div>

            <ul class="border-t border-white/15 pt-6 space-y-3 text-sm text-white/80">
                <li class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#A5CE58] mt-2 shrink-0" aria-hidden="true"></span>
                    <span>Warga masuk dengan 16 digit NIK dan PIN 6 digit.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#A5CE58] mt-2 shrink-0" aria-hidden="true"></span>
                    <span>Perangkat &amp; operator desa masuk dengan email dan kata sandi.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#A5CE58] mt-2 shrink-0" aria-hidden="true"></span>
                    <span>Data KTP dan KK terverifikasi langsung di sistem desa.</span>
                </li>
            </ul>
        </div>
    </aside>

    {{-- Right Login Form Stage --}}
    <main class="lg:col-span-7 bg-[#F6FBF7] flex flex-col justify-between p-6 sm:p-10 lg:p-12 xl:p-16">
        {{-- Top Row: Mobile Brand + Back to Home --}}
        <div class="flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="inline-flex lg:hidden items-center gap-2.5 focus:outline-none">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo {{ $namaDesa }}" class="w-9 h-9 rounded-lg object-contain bg-[#07352D]/5 p-1">
                @else
                    <span class="w-9 h-9 rounded-lg bg-[#07352D] text-[#A5CE58] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </span>
                @endif
                <span class="pd-display font-extrabold text-sm text-[#07352D]">{{ $namaDesa }}</span>
            </a>

            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#07352D] hover:underline ml-auto lg:ml-0 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        {{-- Form Area (Tanpa Card, Langsung di Kontainer) --}}
        <div class="w-full max-w-[460px] mx-auto my-8">
            <div class="mb-7">
                <h2 class="pd-display text-3xl sm:text-4xl font-extrabold text-[#07352D] leading-[1.08]">Masuk</h2>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Masukkan NIK atau email beserta PIN atau kata sandi Anda.
                </p>
            </div>

                @if (session('success'))
                    <div class="mb-5 rounded-lg bg-emerald-50 ring-1 ring-inset ring-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-900 flex items-start gap-2.5" role="status">
                        <svg class="w-4 h-4 text-emerald-700 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('status'))
                    <div class="mb-5 rounded-lg bg-emerald-50 ring-1 ring-inset ring-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-900 flex items-start gap-2.5" role="status">
                        <svg class="w-4 h-4 text-emerald-700 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-lg bg-rose-50 ring-1 ring-inset ring-rose-200 px-4 py-3 text-xs sm:text-sm text-rose-900 flex items-start gap-2.5" role="alert">
                        <svg class="w-4 h-4 text-rose-600 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>

                    @if (session('no_pin'))
                        <div class="mb-5 rounded-lg bg-amber-50 ring-1 ring-inset ring-amber-200 px-4 py-3 text-xs sm:text-sm text-amber-900 flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-amber-700 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span>Anda belum memiliki PIN. <a href="{{ route('pin.verify-identity') }}" class="font-bold text-[#07352D] underline underline-offset-2">Buat PIN sekarang</a>.</span>
                        </div>
                    @endif
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="identifier" class="block text-xs font-bold text-[#07352D] mb-2">
                            NIK atau Email
                        </label>
                        <div class="group flex items-center h-11 rounded-lg bg-white ring-1 ring-inset ring-[#07352D]/15 hover:ring-[#07352D]/30 focus-within:ring-2 focus-within:ring-[#07352D] transition-colors">
                            <span class="pl-3.5 pr-2 text-slate-400 group-focus-within:text-[#07352D] transition-colors pointer-events-none" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </span>
                            <input id="identifier"
                                   type="text"
                                   name="identifier"
                                   value="{{ old('identifier', old('nik', old('email'))) }}"
                                   placeholder="16 digit NIK atau alamat email"
                                   autocomplete="username"
                                   required
                                   autofocus
                                   class="w-full h-full pr-3.5 bg-transparent border-0 text-sm font-medium text-[#07352D] placeholder:text-slate-400 focus:outline-none focus:ring-0">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <label for="secret" class="block text-xs font-bold text-[#07352D]">
                                PIN atau Kata Sandi
                            </label>
                            <a href="{{ route('pin.verify-identity') }}" class="text-xs font-bold text-[#0C4D41] hover:text-[#07352D] hover:underline">
                                Buat / Reset PIN
                            </a>
                        </div>
                        <div class="group flex items-center h-11 rounded-lg bg-white ring-1 ring-inset ring-[#07352D]/15 hover:ring-[#07352D]/30 focus-within:ring-2 focus-within:ring-[#07352D] transition-colors">
                            <span class="pl-3.5 pr-2 text-slate-400 group-focus-within:text-[#07352D] transition-colors pointer-events-none" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                            </span>
                            <input id="secret"
                                   type="password"
                                   name="secret"
                                   placeholder="Masukkan PIN atau kata sandi"
                                   autocomplete="current-password"
                                   required
                                   class="w-full h-full pr-2 bg-transparent border-0 text-sm font-medium text-[#07352D] placeholder:text-slate-400 focus:outline-none focus:ring-0">
                            <button type="button"
                                    onclick="toggleSecretVisibility('secret', this)"
                                    title="Tampilkan / Sembunyikan"
                                    aria-label="Tampilkan atau sembunyikan PIN atau kata sandi"
                                    class="px-3 h-full text-slate-400 hover:text-[#07352D] transition-colors cursor-pointer flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 pt-0.5">
                        <input type="checkbox"
                               id="remember"
                               name="remember"
                               value="1"
                               {{ old('remember') ? 'checked' : '' }}
                               class="w-4 h-4 rounded accent-[#07352D] cursor-pointer">
                        <label for="remember" class="text-xs sm:text-sm text-slate-600 cursor-pointer select-none">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    <button type="submit"
                            id="btn-submit-login"
                            class="w-full h-11 rounded-lg bg-[#07352D] hover:bg-[#0C4D41] text-[#A5CE58] font-bold text-sm transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#A5CE58] focus-visible:ring-offset-2">
                        Masuk
                    </button>
                </form>
        </div>

        {{-- Footer Note --}}
        <p class="text-center lg:text-left text-xs text-slate-500">
            Butuh bantuan akses? Hubungi Kantor {{ $namaDesa }}. &copy; {{ date('Y') }} Pemerintah {{ $namaDesa }}.
        </p>
    </main>
</div>

<script>
function toggleSecretVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    btn.classList.toggle('text-[#07352D]', isPassword);
    btn.classList.toggle('text-slate-400', !isPassword);
}
</script>
</body>
</html>
