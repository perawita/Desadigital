@props([
    'eyebrow' => null,
    'title' => '',
    'description' => null,
    'breadcrumbs' => [],
    'flushBottom' => false,
])

<section class="bg-[#07352D] text-white pt-8 sm:pt-11 {{ isset($bottom) ? 'pb-0' : ($flushBottom ? 'pb-6' : 'pb-12 sm:pb-14') }} border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(!empty($breadcrumbs))
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-white/65 mb-5">
                @foreach($breadcrumbs as $crumb)
                    @if(!$loop->first)
                        <span class="text-white/30" aria-hidden="true">/</span>
                    @endif
                    @if(!empty($crumb['url']) && !$loop->last)
                        <a href="{{ $crumb['url'] }}" class="hover:text-[#A5CE58] transition-colors">
                            {{ $crumb['label'] }}
                        </a>
                    @else
                        <span class="{{ $loop->last ? 'font-semibold text-[#A5CE58]' : 'text-white/80' }}">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 {{ isset($bottom) ? 'pb-7' : '' }}">
            <div class="min-w-0 max-w-3xl">
                <h1 class="pd-display text-4xl sm:text-5xl font-extrabold text-white leading-[1.04]">
                    {{ $title }}
                </h1>
                @if(!empty($description))
                    <p class="text-white/75 mt-3 max-w-2xl text-sm sm:text-base leading-relaxed">
                        {{ $description }}
                    </p>
                @endif
            </div>

            @isset($aside)
                <div class="shrink-0">
                    {{ $aside }}
                </div>
            @endisset
        </div>

        @isset($bottom)
            {{ $bottom }}
        @endisset
    </div>
</section>
