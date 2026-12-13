@props([
    'id' => 'portal-search-input',
    'name' => null,
    'value' => '',
    'placeholder' => 'Cari...',
    'shortcut' => null,
    'surface' => 'light', // 'light' | 'dark' | 'cream'
])

@php
    $isCreamSurface = $surface === 'cream';
    $wrapperClass = match ($surface) {
        'dark' => 'bg-white ring-1 ring-inset ring-white/20 focus-within:ring-2 focus-within:ring-[#A5CE58]',
        'cream' => 'bg-[#fffdf8] ring-1 ring-inset ring-[#d8d0bf] hover:ring-[#a5a080] focus-within:ring-2 focus-within:ring-[#0C4D41]',
        default => 'bg-white ring-1 ring-inset ring-[#07352D]/15 hover:ring-[#07352D]/30 focus-within:ring-2 focus-within:ring-[#07352D]',
    };
    $controlSurfaceClass = $isCreamSurface ? 'bg-[#f3f0e8]' : 'bg-[#F6FBF7]';
    $clearHoverClass = $isCreamSurface ? 'hover:bg-[#f3f0e8]' : 'hover:bg-[#F6FBF7]';
@endphp

<div class="portal-search-field group relative flex items-center w-full h-11 rounded-lg transition-colors duration-150 {{ $wrapperClass }}">
    <span class="pl-3.5 pr-2 text-slate-500 group-focus-within:text-[#07352D] transition-colors pointer-events-none flex items-center shrink-0" aria-hidden="true">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
        </svg>
    </span>

    <input type="text"
           id="{{ $id }}"
           @if($name) name="{{ $name }}" @endif
           value="{{ $value }}"
           autocomplete="off"
           placeholder="{{ $placeholder }}"
           {{ $attributes->merge(['class' => 'w-full h-full py-2 pr-2 bg-transparent border-0 text-sm font-medium text-[#07352D] placeholder:text-slate-400 focus:outline-none focus:ring-0']) }}>

    <div class="pr-2.5 flex items-center gap-1.5 shrink-0">
        <span id="{{ $id }}-count"
              class="hidden px-2 py-0.5 rounded-md {{ $controlSurfaceClass }} text-[11px] font-bold font-mono text-[#07352D] tabular-nums"></span>

        <button type="button"
                id="{{ $id }}-clear"
                aria-label="Hapus pencarian"
                class="hidden w-6 h-6 rounded-md items-center justify-center text-slate-500 hover:text-[#07352D] {{ $clearHoverClass }} transition-colors cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        @if(!empty($shortcut))
            <kbd id="{{ $id }}-kbd"
                 class="hidden sm:inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 rounded-md {{ $controlSurfaceClass }} text-[10px] font-mono font-bold text-slate-500 select-none pointer-events-none">{{ $shortcut }}</kbd>
        @endif
    </div>
</div>
