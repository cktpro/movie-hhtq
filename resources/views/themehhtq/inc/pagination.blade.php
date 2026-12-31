@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        // trang đầu, trang cuối và trang sát trang hiện tại; ở gần hai đầu thì bù thêm cho thanh khỏi ngắn
        $pages = collect([1, $current - 1, $current, $current + 1, $last]);
        if ($current <= 3) {
            $pages = $pages->merge([2, 3, 4]);
        }
        if ($current >= $last - 2) {
            $pages = $pages->merge([$last - 3, $last - 2, $last - 1]);
        }
        $pages = $pages->filter(fn ($page) => $page >= 1 && $page <= $last)->unique()->sort()->values();
        $previous = 0;
    @endphp

    <nav class="nf-pages" aria-label="Phân trang" data-en-aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="nf-pages__item is-disabled" aria-hidden="true"><i class="fa fa-angle-left"></i></span>
        @else
            <a class="nf-pages__item" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Trang trước" data-en-aria-label="Previous page"><i class="fa fa-angle-left"></i></a>
        @endif

        @foreach ($pages as $page)
            @if ($page - $previous == 2)
                <a class="nf-pages__item" href="{{ $paginator->url($page - 1) }}">{{ $page - 1 }}</a>
            @elseif ($page - $previous > 2)
                <span class="nf-pages__gap">…</span>
            @endif

            @if ($page == $current)
                <span class="nf-pages__item is-current" aria-current="page">{{ $page }}</span>
            @else
                <a class="nf-pages__item" href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
            @php $previous = $page; @endphp
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="nf-pages__item" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Trang sau" data-en-aria-label="Next page"><i class="fa fa-angle-right"></i></a>
        @else
            <span class="nf-pages__item is-disabled" aria-hidden="true"><i class="fa fa-angle-right"></i></span>
        @endif
    </nav>
@endif
