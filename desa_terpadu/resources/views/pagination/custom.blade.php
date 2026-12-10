@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="custom-pagination">
        <div class="custom-pagination-info">
            Menampilkan
            <strong>{{ $paginator->firstItem() ?? 0 }}</strong>–<strong>{{ $paginator->lastItem() ?? 0 }}</strong>
            dari
            <strong>{{ $paginator->total() }}</strong>
            data
        </div>

        <div class="custom-pagination-links">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="custom-page-btn is-disabled" aria-disabled="true" aria-label="Sebelumnya">
                    &lsaquo; Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="custom-page-btn">
                    &lsaquo; Sebelumnya
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="custom-page-ellipsis">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="custom-page-btn is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="custom-page-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="custom-page-btn">
                    Berikutnya &rsaquo;
                </a>
            @else
                <span class="custom-page-btn is-disabled" aria-disabled="true" aria-label="Berikutnya">
                    Berikutnya &rsaquo;
                </span>
            @endif
        </div>
    </nav>
@endif
