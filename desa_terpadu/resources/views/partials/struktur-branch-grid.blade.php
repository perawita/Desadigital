@props([
    'items',
    'badgeLabel',
])

<div class="w-full mt-4 md:mt-0">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-y-4 md:gap-y-0">
        @foreach($items as $item)
            @php
                $hClass = $items->count() === 1
                    ? ''
                    : ($loop->first ? 'org-h-left' : ($loop->last ? 'org-h-right' : 'org-h-full'));
            @endphp
            <div class="relative md:px-3 md:pt-6 flex">
                @if($hClass !== '')
                    <div class="hidden md:block org-hline {{ $hClass }}" aria-hidden="true"></div>
                @endif
                <div class="hidden md:block org-vdrop" aria-hidden="true"></div>
                @include('partials.struktur-card', [
                    'item' => $item,
                    'variant' => 'default',
                    'badgeLabel' => $badgeLabel,
                ])
            </div>
        @endforeach
    </div>
</div>
