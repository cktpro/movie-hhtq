@extends('themes::themehhtq.layout')

@php
    $watch_url = '';
    if (!$currentMovie->is_copyright && count($currentMovie->episodes) && $currentMovie->episodes[0]['link'] != '') {
        $watch_url = $currentMovie->episodes
            ->sortBy([['server', 'asc']])
            ->groupBy('server')
            ->first()
            ->sortByDesc('name', SORT_NATURAL)
            ->groupBy('name')
            ->last()
            ->sortByDesc('type')
            ->first()
            ->getUrl();
    }
@endphp

@section('content')
    <div class="nf-detail">
        <div class="nf-detail__backdrop" style="background-image: url('{{ $currentMovie->getThumbUrl() }}');"></div>
        <div class="nf-wrap nf-detail__main">
            <div class="nf-detail__poster">
                <img src="{{ $currentMovie->getThumbUrl() }}" alt="{{ $currentMovie->name }}">
            </div>
            <div class="nf-detail__info">
                <h1 class="nf-detail__title" data-en="{{ \Movie\ThemeHhtq\Support\En::title($currentMovie) }}">{{ $currentMovie->name }}</h1>
                <h2 class="nf-detail__origin" data-en="{{ $currentMovie->name }}">{{ $currentMovie->origin_name }}</h2>
                <div class="nf-detail__badges">
                    @if ($currentMovie->episode_current)
                        <span class="nf-hero__badge" data-en="{{ \Movie\ThemeHhtq\Support\En::status($currentMovie->episode_current) }}">{{ $currentMovie->episode_current }}</span>
                    @endif
                    @if ($currentMovie->publish_year)
                        <span>{{ $currentMovie->publish_year }}</span>
                    @endif
                    @if ($currentMovie->language)
                        <span data-en="{{ \Movie\ThemeHhtq\Support\En::language($currentMovie->language) }}">{{ $currentMovie->language }}</span>
                    @endif
                </div>
                <div class="nf-detail__rating">
                    <input id="hint_current" type="hidden" value="">
                    <input id="score_current" type="hidden" value="{{ $currentMovie->getRatingStar() }}">
                    <div id="star" data-score="{{ $currentMovie->getRatingStar() }}" style="cursor: pointer;"></div>
                    <span id="hint"></span>
                    <div id="div_average">
                        <span class="average" id="average">{{ $currentMovie->getRatingStar() }}</span> <span data-en="points">điểm</span> ·
                        <span id="rate_count">{{ $currentMovie->getRatingCount() }}</span> <span data-en="votes">lượt</span>
                    </div>
                    <meta itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating" />
                    <meta itemprop="ratingValue" content="{{ $currentMovie->getRatingStar() }}" />
                    <meta itemprop="ratingcount" content="{{ $currentMovie->getRatingCount() }}" />
                    <meta itemprop="bestRating" content="10" />
                    <meta itemprop="worstRating" content="1" />
                </div>
                <div class="nf-detail__actions">
                    @if ($watch_url)
                        <a class="nf-hero__btn nf-detail__watch" href="{{ $watch_url }}"><i class="fa fa-play"></i> <span data-en="Watch now">Xem phim</span></a>
                    @else
                        <span class="nf-hero__btn nf-hero__btn--info" data-en="Coming soon">Phim đang cập nhật</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="nf-wrap nf-detail__body">
        <div class="nf-detail__col">
            <section class="nf-box">
                <h3 class="nf-box__title" data-en="Synopsis">Nội dung phim</h3>
                <div class="nf-detail__content">
                    @if ($currentMovie->content)
                        {!! $currentMovie->content !!}
                    @else
                        <p data-en="Watch the movie to find out.">Hãy xem phim để cảm nhận nhé</p>
                    @endif
                </div>
                <dl class="nf-facts">
                    @if ($currentMovie->episode_total)
                        <dt data-en="Episodes">Số tập</dt>
                        <dd data-en="{{ \Movie\ThemeHhtq\Support\En::status($currentMovie->episode_total) }}">{{ $currentMovie->episode_total }}</dd>
                    @endif
                    @foreach (['Quốc gia' => $currentMovie->regions, 'Thể loại' => $currentMovie->categories, 'Đạo diễn' => $currentMovie->directors, 'Diễn viên' => $currentMovie->actors] as $label => $terms)
                        @if (count($terms))
                            <dt data-en="{{ ['Quốc gia' => 'Country', 'Thể loại' => 'Genre', 'Đạo diễn' => 'Director', 'Diễn viên' => 'Cast'][$label] }}">{{ $label }}</dt>
                            <dd>
                                @foreach ($terms as $term)
                                    <a href="{{ $term->getUrl() }}" title="{{ $term->name }}" data-en="{{ \Movie\ThemeHhtq\Support\En::term($term->name) }}">{{ $term->name }}</a>{{ $loop->last ? '' : ',' }}
                                @endforeach
                            </dd>
                        @endif
                    @endforeach
                </dl>
                @if (count($currentMovie->tags))
                    <div class="nf-tags">
                        @foreach ($currentMovie->tags as $tag)
                            <a href="{{ $tag->getUrl() }}" rel="tag">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                @endif
            </section>

            @if (setting('site_scripts_facebook_sdk'))
                <section class="nf-box nf-comments">
                    <h3 class="nf-box__title" data-en="Comments">Bình luận</h3>
                    <div class="fb-comments" data-href="{{ $currentMovie->getUrl() }}" data-width="100%"
                        data-colorscheme="dark" data-numposts="5" data-order-by="reverse_time" data-lazy="true"></div>
                </section>
            @endif

            @include('themes::themehhtq.inc.interested')
        </div>
        @include('themes::themehhtq.inc.sidebar')
    </div>
@endsection


@push('scripts')
    <link href="{{ asset('/themes/hhtq/libs/jquery-raty/jquery.raty.css') }}" rel="stylesheet" />
    <script src="{{ asset('/themes/hhtq/libs/jquery-raty/jquery.raty.js') }}"></script>

    <script>
        var rated = false;
        jQuery(document).ready(function($) {
            $('#star').raty({
                number: 10,
                starHalf: '/themes/hhtq/libs/jquery-raty/images/star-half.png',
                starOff: '/themes/hhtq/libs/jquery-raty/images/star-off.png',
                starOn: '/themes/hhtq/libs/jquery-raty/images/star-on.png',
                click: function(score, evt) {
                    if (!rated) {
                        $.ajax({
                            url: '{{ route('movie.rating', ['movie' => $currentMovie->slug]) }}',
                            data: JSON.stringify({
                                rating: score
                            }),
                            headers: {
                                "Content-Type": "application/json",
                                'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]')
                                    .getAttribute(
                                        'content')
                            },
                            type: 'post',
                            dataType: 'json',
                            success: function(res) {
                                alert(document.documentElement.lang === 'en' ? "Your rating has been sent!" : "Đánh giá của bạn đã được gửi đi!")
                                rated = true;
                            }
                        });
                    }
                }
            });
        })
    </script>

    {!! setting('site_scripts_facebook_sdk') !!}
@endpush
