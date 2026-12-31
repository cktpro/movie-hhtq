@extends('themes::themehhtq.layout')


@php
    use Movie\Core\Models\Movie;

    $recommendations = Cache::remember('site.movies.recommendations', setting('site_cache_ttl', 5 * 60), function () {
        return Movie::where('is_recommended', true)
            ->limit(get_theme_option('recommendations_limit', 10))
            ->orderBy('updated_at', 'desc')
            ->get();
    });

    $data = Cache::remember('site.movies.latest', setting('site_cache_ttl', 5 * 60), function () {
        $lists = preg_split('/[\n\r]+/', get_theme_option('latest'));
        $data = [];
        foreach ($lists as $list) {
            if (trim($list)) {
                $list = explode('|', $list);
                [$label, $relation, $field, $val, $sortKey, $alg, $limit, $link] = array_merge($list, ['Phim hot', '', 'type', 'series', 'view_total', 'desc', 12, '']);
                try {
                    $data[] = [
                        'label' => $label,
                        'link' => $link,
                        'data' => \Movie\Core\Models\Movie::when($relation, function ($query) use ($relation, $field, $val) {
                            $query->whereHas($relation, function ($rel) use ($field, $val) {
                                $rel->where($field, $val);
                            });
                        })
                            ->when(!$relation, function ($query) use ($field, $val) {
                                $query->where($field, $val);
                            })
                            ->orderBy($sortKey, $alg)
                            ->limit($limit)
                            ->get(),
                    ];
                } catch (\Exception $e) {
                    # code
                }
            }
        }

        return $data;
    });

    $isFirstPage = $latestMovies->currentPage() == 1;
    // từ trang 2 chỉ còn danh sách, để người xem thấy ngay phim của trang đó
    $heroMovie = $isFirstPage ? ($recommendations->first() ?? $latestMovies->first()) : null;
@endphp

@section('content')
    <h1 class="nf-sr-only" data-en="Latest animated movies | HHPhim">{{ setting('site_homepage_title') }}</h1>
    @include('themes::themehhtq.inc.hero')
    <div class="nf-wrap nf-catalog">
        <h2 class="nf-catalog__title" data-en="Latest updates">Phim mới cập nhật</h2>
        <ul class="myui-vodlist nf-grid">
            @foreach ($latestMovies as $movie)
                <li>
                    @include('themes::themehhtq.inc.movie_card')
                </li>
            @endforeach
        </ul>
        {{ $latestMovies->links('themes::themehhtq.inc.pagination') }}
    </div>

    <div class="container nf-home-extra">
        <div class="row">
            @foreach ($isFirstPage ? $data : [] as $item)
                <div class="myui-panel myui-panel-bg clearfix">
                    <div class="myui-panel-box clearfix">
                        <div class="myui-panel_bd clearfix">
                            <div class="myui-panel_hd">
                                <div class="myui-panel__head clearfix"><span class="icon icon-cinema"></span>
                                    <h3 class="title" data-en="{{ \Movie\ThemeHhtq\Support\En::term($item["label"]) }}">{{$item['label']}}</h3>
                                </div>
                                @if ($item['link'])
                                    <a class="more text-muted" href="{{$item['link']}}"><span data-en="See more">Xem thêm</span> <i class="fa fa-angle-right"></i></a>
                                @endif
                            </div>
                            <ul class="myui-vodlist clearfix row-scroll">
                                @foreach ($item['data'] as $movie)
                                <li>
                                    @include('themes::themehhtq.inc.movie_card')
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
