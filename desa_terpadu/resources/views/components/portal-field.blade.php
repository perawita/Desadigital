@props([
    'as' => 'input', // 'input' | 'select'
    'type' => 'text',
    'icon' => null,  // 'user' | 'tag' | 'chat' | null
    'surface' => 'light', // 'light' | 'dark'
])

@php
    $isDarkSurface = $surface === 'dark';
    $wrapperClass = $isDarkSurface
        ? 'bg-white ring-1 ring-inset ring-white/20 focus-within:ring-2 focus-within:ring-[#FEC700]'
        : 'bg-white ring-1 ring-inset ring-[#008035]/15 hover:ring-[#008035]/30 focus-within:ring-2 focus-within:ring-[#008035]';

    $hasIcon = !empty($icon);
@endphp

<div class="portal-field group relative flex items-center w-full h-11 rounded-lg transition-colors duration-150 {{ $wrapperClass }}">
    @if($hasIcon)
        <span class="pl-3.5 pr-2 text-slate-500 group-focus-within:text-[#008035] transition-colors pointer-events-none flex items-center shrink-0" aria-hidden="true">
            @if($icon === 'user')
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            @elseif($icon === 'tag')
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            @elseif($icon === 'chat')
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            @endif
        </span>
    @endif

    @if($as === 'select')
        <select {{ $attributes->merge([
            'class' => ($hasIcon ? 'pl-0' : 'pl-3.5') . ' pr-9 w-full h-full appearance-none bg-transparent border-0 text-sm font-medium text-[#008035] focus:outline-none focus:ring-0 cursor-pointer'
        ]) }}>
            {{ $slot }}
        </select>
        <span class="pointer-events-none absolute right-3 text-slate-500 group-focus-within:text-[#008035] transition-colors" aria-hidden="true">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </span>
    @else
        <input type="{{ $type }}"
               {{ $attributes->merge([
                   'class' => ($hasIcon ? 'pl-0' : 'pl-3.5') . ' pr-3.5 w-full h-full bg-transparent border-0 text-sm font-medium text-[#008035] placeholder:text-slate-400 focus:outline-none focus:ring-0'
               ]) }}>
    @endif
</div>
