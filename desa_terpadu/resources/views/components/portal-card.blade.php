@props([
    'tag' => null,
    'href' => null,
    'variant' => 'default', // 'default' | 'soft' | 'tinted'
    'interactive' => false,
    'padding' => 'p-5 sm:p-6',
])

@php
    $el = $tag ?? ($href ? 'a' : 'div');
    $isInteractive = $interactive || !empty($href);

    $surfaceClass = match ($variant) {
        'tinted' => 'bg-[#E3EFE6] ring-1 ring-inset ring-[#07352D]/10',
        'soft' => 'bg-[#F6FBF7] ring-1 ring-inset ring-[#07352D]/10',
        default => 'bg-white ring-1 ring-inset ring-[#07352D]/12',
    };

    $hoverClass = $isInteractive
        ? ($variant === 'soft'
            ? 'hover:bg-white hover:ring-[#07352D]/25'
            : 'hover:bg-[#F6FBF7] hover:ring-[#07352D]/25')
        : '';

    $baseClass = trim(implode(' ', array_filter([
        'portal-card rounded-lg transition-colors duration-150',
        $surfaceClass,
        $hoverClass,
        $padding,
    ])));
@endphp

<{{ $el }} @if($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => $baseClass]) }}>
    {{ $slot }}
</{{ $el }}>
