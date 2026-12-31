@php
    use Artesaos\SEOTools\Facades\OpenGraph;
    use Artesaos\SEOTools\Facades\SEOMeta;
    use Artesaos\SEOTools\Facades\TwitterCard;

    // Chạy trước khi layout gốc in SEO::generate(), nên chỉ ghi đè phần movie-core chưa làm đúng.
    $listing = $latestMovies ?? $data ?? null;
    $paginator = $listing instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator ? $listing : null;
    $keyword = trim((string) request('search'));
    $isSearch = $keyword !== '' || request('filter');
    $isHome = request()->path() === '/' && ! $isSearch;
    $page = $paginator ? $paginator->currentPage() : 1;

    // movie-core gán rel=prev là trang chủ cho mọi trang
    SEOMeta::setPrev($page > 1 ? $paginator->previousPageUrl() : '');
    SEOMeta::setNext($paginator && $paginator->hasMorePages() ? $paginator->nextPageUrl() : '');

    // trang kết quả tìm kiếm / lọc: có tiêu đề riêng và không cho index
    if ($isSearch) {
        $siteName = setting('site_meta_siteName');
        $title = ($keyword !== '' ? "Tìm kiếm phim: $keyword" : 'Kết quả lọc phim') . " - $siteName";
        SEOMeta::setTitle($title, false);
        SEOMeta::addMeta('robots', 'noindex,follow');
        SEOMeta::setCanonical(request()->fullUrl());
        OpenGraph::setTitle($title);
        OpenGraph::setUrl(request()->fullUrl());
        TwitterCard::setTitle($title);
    } elseif ($page > 1) {
        // mỗi trang phân trang tự là canonical của nó, không gộp về trang 1
        $title = SEOMeta::getTitle() . " - Trang $page";
        $url = url()->current() . "?page=$page";
        SEOMeta::setTitle($title, false);
        SEOMeta::setDescription(SEOMeta::getDescription() . " Trang $page.");
        SEOMeta::setCanonical($url);
        OpenGraph::setTitle($title);
        OpenGraph::setUrl($url);
        TwitterCard::setTitle($title);
    }

    // ảnh chia sẻ cho những trang chưa có: trang chủ dùng ảnh thương hiệu, danh sách dùng ảnh phim đầu
    if (! setting('site_meta_image')) {
        if ($isHome) {
            $image = asset('/themes/hhtq/brand/og-image.png');
            OpenGraph::addImage($image, ['width' => 1200, 'height' => 630]);
            TwitterCard::setImage($image);
        } elseif ($paginator && $paginator->first()) {
            $image = url($paginator->first()->getThumbUrl());
            TwitterCard::setImage($image);
            if (request()->is('danh-sach/*')) {
                OpenGraph::addImage($image);
            }
        }
    }

    // mặc định của movie-core là "website", không phải loại thẻ Twitter hợp lệ
    if ($isHome) {
        TwitterCard::addValue('card', 'summary_large_image');
    } elseif ($isSearch) {
        TwitterCard::addValue('card', 'summary');
    }
@endphp
