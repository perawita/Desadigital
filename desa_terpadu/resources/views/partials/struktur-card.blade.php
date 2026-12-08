@props([
    'item',
    'variant' => 'default',
    'badgeLabel' => null,
])

@php
    $isPimpinan = $variant === 'pimpinan';
    $isSekretaris = $variant === 'sekretaris';

    $cardClass = match ($variant) {
        'pimpinan' => 'bg-gradient-to-b from-green-800 to-green-700 text-white border-2 border-yellow-400 shadow-lg px-6 py-5 w-full max-w-xs',
        'sekretaris' => 'bg-white text-gray-800 border-2 border-green-700 border-t-4 border-t-yellow-400 shadow-md px-5 py-5 w-full max-w-xs',
        default => 'bg-white text-gray-800 border border-green-200 border-t-4 border-t-green-700 hover:border-green-400 hover:shadow-md shadow-sm px-4 py-4 w-full h-full',
    };

    $avatarClass = match ($variant) {
        'pimpinan' => 'bg-green-900/60 ring-2 ring-yellow-400 text-yellow-300',
        'sekretaris' => 'bg-green-50 ring-2 ring-yellow-400 text-green-700',
        default => 'bg-green-50 ring-2 ring-green-200 text-green-700',
    };

    $badgeClass = match ($variant) {
        'pimpinan' => 'bg-yellow-400 text-green-900',
        'sekretaris' => 'bg-green-100 text-green-800 border border-green-200',
        default => 'bg-green-50 text-green-700 border border-green-200',
    };
@endphp

<div class="rounded-xl transition duration-200 flex flex-col items-center text-center {{ $cardClass }}">
    <div class="w-14 h-14 rounded-full overflow-hidden flex items-center justify-center mb-3 flex-shrink-0 {{ $avatarClass }}">
        @if($item->foto_url)
            <img src="{{ $item->foto_url }}" alt="{{ $item->nama_pegawai ?: $item->jabatan }}" class="w-full h-full object-cover">
        @else
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
            </svg>
        @endif
    </div>

    @if($badgeLabel)
        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-2 {{ $badgeClass }}">
            {{ $badgeLabel }}
        </span>
    @endif

    <h4 class="font-bold leading-snug {{ $isPimpinan ? 'text-base text-white' : ($isSekretaris ? 'text-sm text-green-900' : 'text-sm text-gray-800') }}">
        {{ $item->jabatan }}
    </h4>

    @if(!empty($item->nama_pegawai))
        <p class="text-xs font-semibold mt-1.5 {{ $isPimpinan ? 'text-yellow-300' : 'text-green-800' }}">
            {{ $item->nama_pegawai }}
        </p>
        @if(!empty($item->nipd))
            <p class="text-[11px] mt-0.5 {{ $isPimpinan ? 'text-green-100/90' : 'text-gray-500' }}">
                NIPD. {{ $item->nipd }}
            </p>
        @endif
    @else
        <p class="text-xs italic mt-1.5 {{ $isPimpinan ? 'text-green-100/80' : 'text-gray-400' }}">
            Nama belum diisi
        </p>
    @endif
</div>
