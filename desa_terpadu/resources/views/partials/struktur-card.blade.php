@props([
    'item',
    'variant' => 'default',
    'badgeLabel' => null,
])

@php
    $isPimpinan = $variant === 'pimpinan';
    $isSekretaris = $variant === 'sekretaris';
    $fotoUrl = $item->display_foto_url;
    $displayName = trim((string) ($item->nama_pegawai ?? ''));
    $initials = collect(preg_split('/\s+/', $displayName ?: $item->jabatan))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $eyebrow = collect([$badgeLabel, $item->wilayah ?? null])
        ->filter()
        ->implode(' · ');

    $kelompokLabel = $badgeLabel ?? ($isPimpinan ? 'Pimpinan Desa' : ($isSekretaris ? 'Sekretariat Desa' : 'Perangkat Desa'));
@endphp

@if($isPimpinan)
    <div data-wy-perangkat-id="{{ $item->id_perangkat }}"
         @if($fotoUrl)
             role="button"
             tabindex="0"
             data-struktur-foto="{{ $fotoUrl }}"
             data-struktur-nama="{{ $displayName ?: $item->jabatan }}"
             data-struktur-jabatan="{{ $item->jabatan }}"
             data-struktur-nipd="{{ $item->nipd ?? '' }}"
             data-struktur-wilayah="{{ $item->wilayah ?? '' }}"
             data-struktur-kelompok="{{ $kelompokLabel }}"
             aria-label="Lihat detail {{ $displayName ?: $item->jabatan }}"
         @endif
         class="group rounded-2xl transition duration-200 flex items-stretch gap-3.5 text-left w-full max-w-sm p-4 bg-[#008035] text-white shadow-[0_16px_32px_-10px_rgba(0, 128, 53,0.34)] {{ $fotoUrl ? 'cursor-pointer hover:-translate-y-0.5 hover:shadow-[0_20px_38px_-10px_rgba(0, 128, 53,0.44)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700]' : '' }}">
        @if($fotoUrl)
            <div class="relative w-14 h-[70px] rounded-lg overflow-hidden shrink-0 bg-[#006B2C] ring-1 ring-white/25 group-hover:ring-[#FEC700]/70 transition">
                <img src="{{ $fotoUrl }}"
                     data-wy-perangkat-foto="{{ $item->id_perangkat }}"
                     data-wy-kades-foto="1"
                     alt="{{ $displayName ?: $item->jabatan }}"
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
            </div>
        @else
            <div class="w-14 h-[70px] rounded-lg flex items-center justify-center shrink-0 font-bold text-sm tracking-tight bg-[#006B2C] text-[#FEC700] ring-1 ring-white/20">
                {{ $initials ?: 'KD' }}
            </div>
        @endif

        <div class="min-w-0 flex-1 flex flex-col justify-between">
            <div>
                @if($eyebrow !== '')
                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#FEC700]">
                        {{ $eyebrow }}
                    </p>
                @endif
                <h4 data-wy-bind="perangkat_jabatan_{{ $item->id_perangkat }}" class="font-bold text-sm leading-snug mt-0.5 text-white">
                    {{ $item->jabatan }}
                </h4>
                @if($displayName !== '')
                    <p data-wy-bind="perangkat_nama_{{ $item->id_perangkat }}" data-wy-empty-fallback="Nama belum diisi" class="text-sm font-bold mt-0.5 truncate text-[#FEC700]">
                        {{ $displayName }}
                    </p>
                @else
                    <p data-wy-bind="perangkat_nama_{{ $item->id_perangkat }}" data-wy-empty-fallback="Nama belum diisi" class="text-xs italic mt-0.5 text-white/65">
                        Nama belum diisi
                    </p>
                @endif
            </div>

            @if(!empty($item->nipd))
                <div class="pt-1.5 mt-1.5 border-t border-white/15 text-[11px] font-mono tabular-nums truncate text-white/75">
                    NIPD. {{ $item->nipd }}
                </div>
            @endif
        </div>
    </div>
@elseif($isSekretaris)
    <div data-wy-perangkat-id="{{ $item->id_perangkat }}"
         @if($fotoUrl)
             role="button"
             tabindex="0"
             data-struktur-foto="{{ $fotoUrl }}"
             data-struktur-nama="{{ $displayName ?: $item->jabatan }}"
             data-struktur-jabatan="{{ $item->jabatan }}"
             data-struktur-nipd="{{ $item->nipd ?? '' }}"
             data-struktur-wilayah="{{ $item->wilayah ?? '' }}"
             data-struktur-kelompok="{{ $kelompokLabel }}"
             aria-label="Lihat detail {{ $displayName ?: $item->jabatan }}"
         @endif
         class="group rounded-2xl transition duration-200 flex items-stretch gap-3.5 text-left w-full max-w-sm p-4 bg-white text-slate-900 shadow-[0_6px_22px_-6px_rgba(0, 128, 53,0.12)] {{ $fotoUrl ? 'cursor-pointer hover:-translate-y-0.5 hover:shadow-[0_16px_32px_-10px_rgba(0, 128, 53,0.20)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#008035]' : '' }}">
        @if($fotoUrl)
            <div class="relative w-14 h-[70px] rounded-lg overflow-hidden shrink-0 bg-slate-100 ring-1 ring-slate-200 group-hover:ring-[#008035]/40 transition">
                <img src="{{ $fotoUrl }}"
                     data-wy-perangkat-foto="{{ $item->id_perangkat }}"
                     alt="{{ $displayName ?: $item->jabatan }}"
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
            </div>
        @else
            <div class="w-14 h-[70px] rounded-lg flex items-center justify-center shrink-0 font-bold text-sm tracking-tight bg-[#F6FBF7] text-[#008035] ring-1 ring-slate-200">
                {{ $initials ?: 'SD' }}
            </div>
        @endif

        <div class="min-w-0 flex-1 flex flex-col justify-between">
            <div>
                @if($eyebrow !== '')
                    <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">
                        {{ $eyebrow }}
                    </p>
                @endif
                <h4 data-wy-bind="perangkat_jabatan_{{ $item->id_perangkat }}" class="font-bold text-sm leading-snug mt-0.5 text-[#008035]">
                    {{ $item->jabatan }}
                </h4>
                @if($displayName !== '')
                    <p data-wy-bind="perangkat_nama_{{ $item->id_perangkat }}" data-wy-empty-fallback="Nama belum diisi" class="text-sm font-bold mt-0.5 truncate text-slate-900">
                        {{ $displayName }}
                    </p>
                @else
                    <p data-wy-bind="perangkat_nama_{{ $item->id_perangkat }}" data-wy-empty-fallback="Nama belum diisi" class="text-xs italic mt-0.5 text-slate-400">
                        Nama belum diisi
                    </p>
                @endif
            </div>

            @if(!empty($item->nipd))
                <div class="pt-1.5 mt-1.5 border-t border-slate-100 text-[11px] font-mono tabular-nums truncate text-slate-500">
                    NIPD. {{ $item->nipd }}
                </div>
            @endif
        </div>
    </div>
@else
    <div data-wy-perangkat-id="{{ $item->id_perangkat }}"
         @if($fotoUrl)
             role="button"
             tabindex="0"
             data-struktur-foto="{{ $fotoUrl }}"
             data-struktur-nama="{{ $displayName ?: $item->jabatan }}"
             data-struktur-jabatan="{{ $item->jabatan }}"
             data-struktur-nipd="{{ $item->nipd ?? '' }}"
             data-struktur-wilayah="{{ $item->wilayah ?? '' }}"
             data-struktur-kelompok="{{ $kelompokLabel }}"
             aria-label="Lihat detail {{ $displayName ?: $item->jabatan }}"
         @endif
         class="group rounded-2xl transition duration-200 flex items-start gap-3.5 text-left p-4 bg-white shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] h-full {{ $fotoUrl ? 'cursor-pointer hover:shadow-[0_16px_32px_-10px_rgba(0, 128, 53,0.16)] hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#008035]' : '' }}">
        @if($fotoUrl)
            <div class="relative w-14 h-[70px] rounded-lg overflow-hidden shrink-0 bg-slate-100 ring-1 ring-slate-200/80 group-hover:ring-[#008035]/40 transition">
                <img src="{{ $fotoUrl }}"
                     data-wy-perangkat-foto="{{ $item->id_perangkat }}"
                     alt="{{ $displayName ?: $item->jabatan }}"
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
            </div>
        @else
            <div class="w-14 h-[70px] rounded-lg flex items-center justify-center shrink-0 font-bold text-sm tracking-tight bg-[#F6FBF7] text-[#008035] border border-slate-200">
                {{ $initials ?: 'PD' }}
            </div>
        @endif

        <div class="min-w-0 flex-1">
            @if($eyebrow !== '')
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 truncate">
                    {{ $eyebrow }}
                </p>
            @endif

            <h4 data-wy-bind="perangkat_jabatan_{{ $item->id_perangkat }}" class="font-bold text-sm text-[#008035] leading-snug mt-0.5 line-clamp-2">
                {{ $item->jabatan }}
            </h4>

            @if($displayName !== '')
                <p data-wy-bind="perangkat_nama_{{ $item->id_perangkat }}" data-wy-empty-fallback="Nama belum diisi" class="text-[13px] font-semibold text-slate-900 mt-0.5 truncate">
                    {{ $displayName }}
                </p>
                @if(!empty($item->nipd))
                    <p class="text-[11px] font-mono text-slate-500 mt-1.5 tabular-nums truncate">
                        NIPD. {{ $item->nipd }}
                    </p>
                @endif
            @else
                <p data-wy-bind="perangkat_nama_{{ $item->id_perangkat }}" data-wy-empty-fallback="Nama belum diisi" class="text-xs italic text-slate-400 mt-0.5">
                    Nama belum diisi
                </p>
            @endif
        </div>
    </div>
@endif
