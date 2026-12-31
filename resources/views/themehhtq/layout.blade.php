@extends('themes::layout')

@php
    $menu = \Movie\Core\Models\Menu::getTree();
@endphp

@include('themes::themehhtq.inc.seo')

@push('header')
    <script>
        (function (root) {
            try {
                if (localStorage.getItem('nf-theme') === 'light') root.setAttribute('data-theme', 'light');
                if (localStorage.getItem('nf-lang') === 'en') {
                    root.setAttribute('data-lang', 'en');
                    root.lang = 'en';
                    // lỡ JS chính lỗi thì trang vẫn phải hiện
                    setTimeout(function () { root.classList.add('nf-i18n-ready'); }, 2000);
                }
            } catch (e) {}
        })(document.documentElement);
    </script>
    <link rel="icon" href="{{ asset('/themes/hhtq/brand/favicon.svg') }}" type="image/svg+xml" />
    <link rel="icon" href="{{ asset('/themes/hhtq/brand/favicon-32x32.png') }}" type="image/png" sizes="32x32" />
    <link rel="icon" href="{{ asset('/themes/hhtq/brand/favicon-16x16.png') }}" type="image/png" sizes="16x16" />
    <link rel="apple-touch-icon" href="{{ asset('/themes/hhtq/brand/apple-touch-icon.png') }}" sizes="180x180" />
    <link rel="manifest" href="{{ asset('/themes/hhtq/brand/site.webmanifest') }}" />
    <meta name="theme-color" content="#141414" />
    <link rel="stylesheet" href="{{ asset('/themes/hhtq/template/statics/css/mytheme-font.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('/themes/hhtq/template/statics/css/mytheme-ui1b26.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('/themes/hhtq/template/statics/css/mytheme-site6654.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('/themes/hhtq/template/statics/css/mytheme-color26654.css') }}" type="text/css" name="default" />
    <link rel="stylesheet" href="{{ asset('/themes/hhtq/template/statics/css/custom.css') }}" type="text/css" name="default" />
    <link rel="stylesheet" href="{{ asset('/themes/hhtq/template/statics/css/header.css') }}" type="text/css" name="default" />
    <link rel="stylesheet" href="{{ asset('/themes/hhtq/template/statics/css/netflix-theme.css') }}" type="text/css" />

    <script type="text/javascript" src="{{ asset('/themes/hhtq/template/statics/js/jquery-3.6.1.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('/themes/hhtq/template/statics/js/mytheme-site7839.js') }}"></script>
    <script type="text/javascript" src="{{ asset('/themes/hhtq/template/statics/js/mytheme-ui.js') }}"></script>
    <script type="text/javascript" src="{{ asset('/themes/hhtq/template/statics/js/netflix-theme.js') }}?v=2" defer></script>
@endpush

@section('body')
    @include('themes::themehhtq.inc.header')
    @yield('content')
@endsection

@section('footer')
    @include('themes::themehhtq.inc.footer')

    {!! setting('site_scripts_google_analytics') !!}
@endsection
