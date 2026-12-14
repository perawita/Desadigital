@props([
    'eyebrow' => null,
    'title' => '',
    'description' => null,
    'breadcrumbs' => [],
    'flushBottom' => false,
])

<section class="bg-[#008035] text-white pt-8 sm:pt-11 {{ isset($bottom) ? 'pb-0' : ($flushBottom ? 'pb-6' : 'pb-12 sm:pb-14') }} border-b border-[#FEC700]/25">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(!empty($breadcrumbs))
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-white/80 mb-5">
                @foreach($breadcrumbs as $crumb)
                    @if(!$loop->first)
                        <span class="text-white/45" aria-hidden="true">/</span>
                    @endif
                    @if(!empty($crumb['url']) && !$loop->last)
                        <a href="{{ $crumb['url'] }}" class="hover:text-[#FEC700] transition-colors">
                            {{ $crumb['label'] }}
                        </a>
                    @else
                        <span class="{{ $loop->last ? 'font-semibold text-[#FEC700]' : 'text-white/80' }}">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 {{ isset($bottom) ? 'pb-7' : '' }}">
            <div class="min-w-0 max-w-3xl">
                @if(!empty($eyebrow))
                    <span data-header-bind="eyebrow" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-[#FEC700]/30 text-[#FEC700] text-[11px] font-bold uppercase tracking-wider mb-3">
                        {!! $eyebrow !!}
                    </span>
                @endif
                <h1 data-header-bind="title" class="pd-display text-4xl sm:text-5xl font-extrabold text-white leading-[1.04]">
                    {{ $title }}
                </h1>
                @if(!empty($description))
                    <p data-header-bind="description" class="text-white/90 mt-3 max-w-2xl text-sm sm:text-base leading-relaxed">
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
