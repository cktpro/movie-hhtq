@php
    $logo = setting('site_logo', '');
    $brand = setting('site_brand', '');
    $logoHtml = $logo ?: $brand;
    $logoLight = str_replace('/brand/logo.svg', '/brand/logo-light.svg', $logoHtml);
    if ($logoLight !== $logoHtml) {
        $logoHtml = '<span class="nf-logo-dark">' . $logoHtml . '</span><span class="nf-logo-light">' . $logoLight . '</span>';
    }
    $footerHtml = (string) get_theme_option('footer');
    preg_match('/mailto:([^"\'?]+)/', $footerHtml, $mail);
    $menuItems = collect($menu);
    $links = $menuItems->filter(fn ($item) => ! count($item['children']));
    $groups = $menuItems->filter(fn ($item) => count($item['children']))->take(2);
@endphp

<footer class="nf-footer">
    <div class="nf-footer__inner">
        <div class="nf-footer__cols">
            <div class="nf-footer__col nf-footer__col--brand">
                <a class="nf-brand" href="/">{!! $logoHtml !!}</a>
                <p data-en="Latest animated movies | HHPhim">{{ setting('site_homepage_title', '') }}</p>
            </div>

            @if ($links->isNotEmpty())
                <div class="nf-footer__col">
                    <h4 data-en="Explore">Khám phá</h4>
                    <ul>
                        @foreach ($links as $item)
                            <li><a href="{{ $item['link'] }}" data-en="{{ \Movie\ThemeHhtq\Support\En::term($item['name']) }}">{{ $item['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @foreach ($groups as $group)
                <div class="nf-footer__col nf-footer__col--wide">
                    <h4 data-en="{{ \Movie\ThemeHhtq\Support\En::term($group['name']) }}">{{ $group['name'] }}</h4>
                    <ul>
                        @foreach (collect($group['children'])->take(10) as $children)
                            <li><a href="{{ $children['link'] }}" data-en="{{ \Movie\ThemeHhtq\Support\En::term($children['name']) }}">{{ $children['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="nf-footer__bottom">
            <div data-lang-only="vi">{!! $footerHtml !!}</div>
            <div data-lang-only="en">
                @if (! empty($mail[1]))
                    <p>Advertising: <a href="mailto:{{ $mail[1] }}">{{ $mail[1] }}</a></p>
                @endif
                <p>HHPhim does not host video files on its servers. Movie content is linked from third-party sources on the Internet.</p>
                <p>© HHPhim. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>
