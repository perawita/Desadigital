@props([
    'portal' => null,
    'surface' => 'dark',
    'size' => 'w-9 h-9',
    'rounded' => 'rounded-xl',
    'variant' => 'icon',
    'wyBind' => false,
    'fallbackText' => null,
    'inlineSize' => null,
])

@php
    $resolvedPortal = $portal ?? \App\Models\PortalSetting::getSettings();
    $namaDesa = $resolvedPortal->nama_desa ?? 'Desa Digital';
    $logoUrl = $resolvedPortal->logo_url ?? null;
    $initials = $fallbackText ?: mb_strtoupper(mb_substr(trim((string) $namaDesa), 0, 2));

    $imgBg = 'bg-transparent p-0';
    $fallbackBg = match ($surface) {
        'light' => 'bg-[#008035] text-[#FEC700]',
        'bare' => 'bg-[#FEC700] text-[#052E16]',
        default => 'bg-[#FEC700] text-[#052E16] shadow-xs',
    };
    $boxStyle = $inlineSize ? "width:{$inlineSize};height:{$inlineSize};" : '';
@endphp

@if(!empty($logoUrl))
    <img src="{{ $logoUrl }}"
         alt="Logo {{ $namaDesa }}"
         data-village-logo="1"
         @if($wyBind) data-wy-logo-img @endif
         @if($boxStyle) style="{{ $boxStyle }}object-fit:contain;display:block;" @endif
         {{ $attributes->merge(['class' => "{$size} {$rounded} object-contain shrink-0 {$imgBg}"]) }}>
@else
    <span @if($wyBind) data-wy-logo-fallback @endif
          @if($boxStyle) style="{{ $boxStyle }}display:inline-flex;align-items:center;justify-content:center;" @endif
          {{ $attributes->merge(['class' => "{$size} {$rounded} inline-flex items-center justify-center shrink-0 font-extrabold text-sm {$fallbackBg}"]) }}>
        @if($variant === 'initials')
            {{ $initials }}
        @else
            <svg class="w-5 h-5" style="width:60%;height:60%;" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z"/>
            </svg>
        @endif
    </span>
@endif
