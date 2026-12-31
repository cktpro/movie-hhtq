@if ($heroMovie ?? null)
    <div class="nf-hero">
        <div class="nf-hero__backdrop" style="background-image: url('{{ $heroMovie->getThumbUrl() }}');"></div>
        <div class="nf-wrap nf-hero__inner">
        <a class="nf-hero__poster" href="{{ $heroMovie->getUrl() }}" title="{{ $heroMovie->name }}">
            <img src="{{ $heroMovie->getThumbUrl() }}" alt="{{ $heroMovie->name }}" width="200" height="300">
        </a>
        <div class="nf-hero__body">
            @if ($heroMovie->episode_current)
                <span class="nf-hero__badge" data-en="{{ \Movie\ThemeHhtq\Support\En::status($heroMovie->episode_current) }}">{{ $heroMovie->episode_current }}</span>
            @endif
            <h2 class="nf-hero__title" data-en="{{ \Movie\ThemeHhtq\Support\En::title($heroMovie) }}">{{ $heroMovie->name }}</h2>
            <div class="nf-hero__meta">
                <span data-en="{{ $heroMovie->name }}">{{ $heroMovie->origin_name }}</span>
                @if ($heroMovie->publish_year)
                    <span>&bull; {{ $heroMovie->publish_year }}</span>
                @endif
            </div>
            @if ($heroMovie->content)
                <p class="nf-hero__desc">{{ strip_tags($heroMovie->content) }}</p>
            @endif
            <div class="nf-hero__actions">
                <a href="{{ $heroMovie->getUrl() }}" class="nf-hero__btn nf-hero__btn--play">
                    <i class="fa fa-play"></i> <span data-en="Watch now">Xem phim</span>
                </a>
                <a href="{{ $heroMovie->getUrl() }}" class="nf-hero__btn nf-hero__btn--info">
                    <i class="fa fa-info-circle"></i> <span data-en="Details">Chi tiết</span>
                </a>
            </div>
        </div>
        </div>
    </div>
@endif
