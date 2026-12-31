<div class="myui-vodlist__box">
    <a href="{{ $movie->getUrl() }}" class="myui-vodlist__thumb" title="{{ $movie->name }}"
        style="background: url({{ $movie->getThumbUrl() }});">
        <span class="play hidden-xs"></span>
        @if ($movie->episode_current)
            <span class="nf-card__ep" data-en="{{ \Movie\ThemeHhtq\Support\En::status($movie->episode_current) }}">{{ $movie->episode_current }}</span>
        @endif
        <div class="nf-card__info">
            <h4 class="nf-card__title" data-en="{{ \Movie\ThemeHhtq\Support\En::title($movie) }}">{{ $movie->name }}</h4>
            <p class="nf-card__sub hidden-xs" data-en="{{ $movie->name }} ({{ $movie->publish_year }})">{{ $movie->origin_name }} ({{$movie->publish_year}})</p>
        </div>
    </a>
</div>
