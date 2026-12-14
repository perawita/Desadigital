@props([
    'href' => '#',
    'variant' => 'umkm', // 'umkm' | 'pariwisata' | 'galeri'
    'tone' => 'light',   // 'light' | 'dark'
    'title' => '',
    'subtitle' => null,
    'count' => null,
    'countLabel' => null,
    'compact' => false,
])

@php
    $isDark = $tone === 'dark';
    $isPariwisata = $variant === 'pariwisata';

    // Permukaan datar: tanpa gradasi, bayangan, atau efek terangkat.
    $surfaceClass = $isDark
        ? 'bg-[#008035] text-white ring-white/10 hover:bg-[#006B2C]'
        : 'bg-white text-[#008035] ring-[#008035]/15 hover:bg-[#F6FBF7]';

    $iconClass     = $isDark ? 'text-[#FEC700]' : 'text-[#006B2C]';
    $subtitleClass = $isDark ? 'text-white/85' : 'text-slate-600';
    $countClass    = $isDark ? 'text-[#FEC700]' : 'text-[#006B2C]';
    $arrowClass    = $isDark ? 'text-[#FEC700]' : 'text-[#008035]';
    $barClass      = $isDark ? 'bg-[#FEC700]' : 'bg-[#008035]';

    $paddingClass = $compact ? 'px-4 py-3.5' : 'px-5 py-5 sm:px-6 sm:py-6';
    $titleClass   = $compact ? 'text-sm sm:text-[15px]' : 'text-base sm:text-lg';
    $iconSize     = $compact ? 'w-5 h-5' : 'w-6 h-6';
@endphp

<a href="{{ $href }}"
   {{ $attributes->merge([
       'class' => "group relative inline-flex items-center justify-between gap-4 overflow-hidden rounded-lg ring-1 ring-inset {$paddingClass} {$surfaceClass} transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700]"
   ]) }}>

    <div class="flex items-center gap-3.5 min-w-0">
        <span class="flex-shrink-0 {{ $iconClass }}" aria-hidden="true">
            @if($isPariwisata)
                <svg class="{{ $iconSize }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l5-5 4 4 5-6 4 7H3z"/>
                    <circle cx="8.5" cy="7.5" r="1.5" fill="currentColor" stroke="none"/>
                </svg>
            @elseif($variant === 'galeri')
                <svg class="{{ $iconSize }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            @else
                <svg class="{{ $iconSize }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-4.5A1.5 1.5 0 015.92 3.5h12.16a1.5 1.5 0 011.42 1L21 9M3 9h18M4.5 9v9.5A1.5 1.5 0 006 20h12a1.5 1.5 0 001.5-1.5V9M9 20v-6h6v6"/>
                </svg>
            @endif
        </span>

        <div class="min-w-0">
            <span data-header-bind="aside_title" class="pd-display block font-extrabold leading-snug {{ $titleClass }} {{ $compact ? 'truncate' : '' }}">{{ $title }}</span>
            @if($subtitle)
                <p data-header-bind="aside_subtitle" class="mt-0.5 text-xs sm:text-[13px] leading-snug {{ $compact ? 'truncate' : '' }} {{ $subtitleClass }}">{{ $subtitle }}</p>
            @endif
        </div>
    </div>

    <div class="flex items-center gap-3 flex-shrink-0">
        @if(!is_null($count))
            <span class="text-xs sm:text-sm font-bold tabular-nums whitespace-nowrap {{ $countClass }}">{{ $count }}{{ $countLabel ? ' ' . $countLabel : '' }}</span>
        @endif
        <svg class="w-5 h-5 {{ $arrowClass }} transition-transform duration-200 group-hover:translate-x-1 motion-reduce:transition-none motion-reduce:group-hover:translate-x-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-5-5m5 5l-5 5"/>
        </svg>
    </div>

    {{-- Garis penanda di tepi bawah, memanjang saat disorot --}}
    <span class="pointer-events-none absolute inset-x-0 bottom-0 h-[3px] origin-left scale-x-0 transition-transform duration-300 group-hover:scale-x-100 group-focus-visible:scale-x-100 motion-reduce:transition-none {{ $barClass }}" aria-hidden="true"></span>
</a>