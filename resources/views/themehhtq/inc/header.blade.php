@php
    $logo = setting('site_logo', '');
    $brand = setting('site_brand', '');
    $logoHtml = $logo ?: $brand;
    $logoLight = str_replace('/brand/logo.svg', '/brand/logo-light.svg', $logoHtml);
    if ($logoLight !== $logoHtml) {
        $logoHtml = '<span class="nf-logo-dark">' . $logoHtml . '</span><span class="nf-logo-light">' . $logoLight . '</span>';
    }
    $title = isset($title) ? $title : setting('site_homepage_title', '');
    $currentUrl = url()->current();
@endphp

<header class="nf-header">
    <div class="nf-header__bar">
        <button type="button" class="nf-iconbtn nf-header__burger" data-nf-open-menu aria-label="Mở menu" data-en-aria-label="Open menu" aria-expanded="false" aria-controls="nf-nav">
            <i class="fa fa-bars"></i>
        </button>

        <a class="nf-brand" href="/" title="{{ $title }}">{!! $logoHtml !!}</a>

        <nav class="nf-nav" id="nf-nav" aria-label="Menu chính" data-en-aria-label="Main menu">
            <div class="nf-nav__head">
                <a class="nf-brand" href="/" title="{{ $title }}">{!! $logoHtml !!}</a>
                <button type="button" class="nf-iconbtn" data-nf-close-menu aria-label="Đóng menu" data-en-aria-label="Close menu"><i class="fa fa-times"></i></button>
            </div>
            <ul class="nf-nav__list">
                @foreach ($menu as $item)
                    @if (count($item['children']))
                        <li class="nf-nav__item nf-nav__item--sub">
                            <button type="button" class="nf-nav__link" aria-expanded="false">
                                <span data-en="{{ \Movie\ThemeHhtq\Support\En::term($item['name']) }}">{{ $item['name'] }}</span> <i class="fa fa-angle-down"></i>
                            </button>
                            <ul class="nf-nav__panel">
                                @foreach ($item['children'] as $children)
                                    <li><a href="{{ $children['link'] }}" data-en="{{ \Movie\ThemeHhtq\Support\En::term($children['name']) }}">{{ $children['name'] }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li class="nf-nav__item">
                            <a class="nf-nav__link {{ url($item['link']) === $currentUrl ? 'is-current' : '' }}" href="{{ $item['link'] }}" data-en="{{ \Movie\ThemeHhtq\Support\En::term($item['name']) }}">{{ $item['name'] }}</a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>

        <form class="nf-search" method="GET" action="/" role="search">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Tìm tên phim..." data-en-placeholder="Search movies..." data-en-aria-label="Search movies" autocomplete="off" aria-label="Tìm tên phim">
            <button type="submit" class="nf-iconbtn" aria-label="Tìm kiếm" data-en-aria-label="Search"><i class="fa fa-search"></i></button>
        </form>

        <button type="button" class="nf-iconbtn nf-header__searchbtn" data-nf-toggle-search aria-label="Tìm kiếm" data-en-aria-label="Search" aria-expanded="false">
            <i class="fa fa-search"></i>
        </button>

        <div class="nf-tools">
            <button type="button" class="nf-iconbtn nf-tools__lang" data-nf-toggle-lang aria-label="Switch to English">EN</button>
            <button type="button" class="nf-iconbtn" data-nf-toggle-theme aria-label="Đổi giao diện sáng/tối" data-en-aria-label="Toggle light/dark theme">
                <i class="fa fa-sun-o"></i>
            </button>
        </div>
    </div>
    <div class="nf-backdrop" data-nf-close-menu></div>
</header>
