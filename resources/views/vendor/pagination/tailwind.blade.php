@if ($paginator->hasPages())
@once
<style>
.smh-pag {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
    font-family: 'Montserrat', sans-serif;
    margin: 0;
    padding: 0;
}
.smh-pag-info {
    font-size: 11px;
    font-weight: 600;
    color: #bbb;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.smh-pag-pages {
    display: flex;
    align-items: center;
    gap: 5px;
    flex-wrap: wrap;
    justify-content: center;
}
.smh-pag-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 13px;
    font-weight: 600;
    color: #1a2e1d;
    background: white;
    border: 1.5px solid #e8e4dc;
    text-decoration: none;
    transition: background 0.22s, border-color 0.22s, color 0.22s, box-shadow 0.22s, transform 0.22s;
    cursor: pointer;
    line-height: 1;
    user-select: none;
}
.smh-pag-btn:hover {
    background: #2d5a3d;
    border-color: #2d5a3d;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(45,90,61,0.22);
}
.smh-pag-btn.smh-pag-active {
    background: #1a2e1d;
    border-color: #1a2e1d;
    color: #c9a84c;
    cursor: default;
    pointer-events: none;
    box-shadow: 0 4px 14px rgba(26,46,29,0.22);
}
.smh-pag-btn.smh-pag-prev,
.smh-pag-btn.smh-pag-next {
    background: white;
    border-color: #e8e4dc;
    color: #1a2e1d;
    font-size: 12px;
}
.smh-pag-btn.smh-pag-prev:hover,
.smh-pag-btn.smh-pag-next:hover {
    background: #c9a84c;
    border-color: #c9a84c;
    color: white;
}
.smh-pag-btn.smh-pag-disabled {
    opacity: 0.3;
    cursor: not-allowed;
    pointer-events: none;
}
.smh-pag-dots {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 40px;
    font-size: 14px;
    color: #ccc;
    letter-spacing: 2px;
    cursor: default;
    user-select: none;
}
@media (max-width: 480px) {
    .smh-pag-btn { width: 36px; height: 36px; font-size: 12px; }
}
</style>
@endonce

<nav class="smh-pag" role="navigation" aria-label="Pagination">

    {{-- Info line --}}
    @if ($paginator->firstItem())
    <span class="smh-pag-info">
        Seite {{ $paginator->currentPage() }} von {{ $paginator->lastPage() }}
        &nbsp;&middot;&nbsp;
        {{ $paginator->total() }} {{ $paginator->total() === 1 ? 'Ergebnis' : 'Ergebnisse' }}
    </span>
    @endif

    <div class="smh-pag-pages">

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="smh-pag-btn smh-pag-prev smh-pag-disabled" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                <i class="fas fa-chevron-left"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="smh-pag-btn smh-pag-prev" aria-label="{{ __('pagination.previous') }}">
                <i class="fas fa-chevron-left"></i>
            </a>
        @endif

        {{-- Page links --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="smh-pag-dots" aria-hidden="true">···</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="smh-pag-btn smh-pag-active" aria-current="page" aria-label="Seite {{ $page }}">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="smh-pag-btn" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="smh-pag-btn smh-pag-next" aria-label="{{ __('pagination.next') }}">
                <i class="fas fa-chevron-right"></i>
            </a>
        @else
            <span class="smh-pag-btn smh-pag-next smh-pag-disabled" aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                <i class="fas fa-chevron-right"></i>
            </span>
        @endif

    </div>
</nav>
@endif
