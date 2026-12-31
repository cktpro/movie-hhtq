@extends('themes::themehhtq.layout')

@section('content')
    @php
        $servers = $currentMovie->episodes->sortBy([['server', 'asc']])->groupBy('server');
    @endphp

    <div class="nf-wrap nf-watch">
        <div class="nf-watch__main">
            <div class="nf-watch__stage">
                <div class="myui-player__box player-fixed">
                    <a class="player-fixed-off" href="javascript:;" style="display: none;"><i class="fa fa-close"></i></a>
                    <div id="player-area" class="myui-player__video embed-responsive clearfix"></div>
                </div>
            </div>

            <div class="nf-watch__sources">
                @foreach ($currentMovie->episodes->where('slug', $episode->slug)->where('server', $episode->server) as $server)
                    <a href="javascript:;" data-id="{{ $server->id }}" data-link="{{ $server->link }}" data-type="{{ $server->type }}"
                        onclick="chooseStreamingServer(this)" class="nf-chip streaming-server">
                        <i class="fa fa-play"></i> VIP #{{ $loop->index + 1 }}
                    </a>
                @endforeach
                <a href="javascript:;" class="nf-chip" onclick="window.location.reload()"><i class="fa fa-refresh"></i> <span data-en="Reload">Tải lại</span></a>
                <span class="nf-watch__hint" data-en="Playback problem? Switch source or reload.">Lỗi phát? Đổi nguồn hoặc tải lại trang.</span>
            </div>

            <div class="nf-watch__info">
                <h1 class="nf-watch__title"><span data-en="{{ \Movie\ThemeHhtq\Support\En::title($currentMovie) }}">{{ $currentMovie->name }}</span> <span class="nf-watch__ep" data-en="Episode {{ $episode->name }}">Tập {{ $episode->name }}</span></h1>
                <a class="nf-watch__origin" href="{{ $currentMovie->getUrl() }}">
                    <span data-en="{{ $currentMovie->name }}">{{ $currentMovie->origin_name }}</span> ({{ $currentMovie->publish_year }}) · <span data-en="Movie info">Thông tin phim</span> <i class="fa fa-angle-right"></i>
                </a>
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
            </div>
        </div>

        <aside class="nf-watch__side">
            <section class="nf-box nf-episodes">
                <h3 class="nf-box__title" data-en="Episode list">Danh sách tập</h3>
                @if (count($servers) > 1)
                    <ul class="nf-servers">
                        @foreach ($servers as $server => $data)
                            <li class="@if ($episode->server == $server) active @endif">
                                <a href="#player{{ $loop->index }}" data-toggle="tab" data-en="{{ \Movie\ThemeHhtq\Support\En::language($server) }}">{{ $server }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
                <div class="tab-content">
                    @foreach ($servers as $server => $data)
                        <div id="player{{ $loop->index }}" class="tab-pane fade in @if ($episode->server == $server) active @endif">
                            <ul class="nf-episodes__list">
                                @foreach ($data->sortByDesc('name', SORT_NATURAL)->groupBy('name') as $name => $item)
                                    <li>
                                        <a class="@if ($item->contains($episode)) is-current @endif"
                                            href="{{ $item->sortByDesc('type')->first()->getUrl() }}">{{ $name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </section>
        </aside>
    </div>

    <div class="nf-wrap nf-detail__body">
        <div class="nf-detail__col">
            <section class="nf-box">
                <details class="nf-more">
                    <summary class="nf-box__title" data-en="Synopsis">Nội dung phim</summary>
                    <div class="nf-detail__content">
                        @if ($currentMovie->content)
                            {!! $currentMovie->content !!}
                        @else
                            <p data-en="Watch the movie to find out.">Hãy xem phim để cảm nhận nhé</p>
                        @endif
                    </div>
                </details>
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

<script src="/themes/hhtq/player/js/p2p-media-loader-core.min.js"></script>
    <script src="/themes/hhtq/player/js/p2p-media-loader-hlsjs.min.js"></script>

    <script src="/js/jwplayer-8.9.3.js"></script>
    <script src="/js/hls.min.js"></script>
    <script src="/js/jwplayer.hlsjs.min.js"></script>

    <script>
        // đưa tập đang xem vào giữa danh sách (chỉ cuộn trong khung danh sách)
        document.querySelectorAll('.nf-episodes__list a.is-current').forEach(function(a) {
            var list = a.closest('.nf-episodes__list');
            list.scrollTop = a.offsetTop - list.clientHeight / 2;
        });
    </script>

    <script>
        var episode_id = {{$episode->id}};
        const wrapper = document.getElementById('player-area');
        const vastAds = "{{ Setting::get('jwplayer_advertising_file') }}";

        function chooseStreamingServer(el) {
            const type = el.dataset.type;
            const link = el.dataset.link.replace(/^http:\/\//i, 'https://');
            const id = el.dataset.id;

            const newUrl =
                location.protocol +
                "//" +
                location.host +
                location.pathname.replace(`-${episode_id}`, `-${id}`);

            history.pushState({
                path: newUrl
            }, "", newUrl);
            episode_id = id;


            Array.from(document.getElementsByClassName('streaming-server')).forEach(server => {
                server.classList.remove('is-current');
            })
            el.classList.add('is-current');

            renderPlayer(type, link, id);
        }

        function renderPlayer(type, link, id) {
            if (type == 'embed') {
                if (vastAds) {
                    wrapper.innerHTML = `<div id="fake_jwplayer"></div>`;
                    const fake_player = jwplayer("fake_jwplayer");
                    const objSetupFake = {
                        key: "{{ Setting::get('jwplayer_license') }}",
                        aspectratio: "16:9",
                        width: "100%",
                        file: "/themes/hhtq/player/1s_blank.mp4",
                        volume: 100,
                        mute: false,
                        autostart: true,
                        advertising: {
                            tag: "{{ Setting::get('jwplayer_advertising_file') }}",
                            client: "vast",
                            vpaidmode: "insecure",
                            skipoffset: {{ (int) Setting::get('jwplayer_advertising_skipoffset') ?: 5 }}, // Bỏ qua quảng cáo trong vòng 5 giây
                            skipmessage: "Bỏ qua sau xx giây",
                            skiptext: "Bỏ qua"
                        }
                    };
                    fake_player.setup(objSetupFake);
                    fake_player.on('complete', function(event) {
                        jQuery("#fake_jwplayer").remove();
                        wrapper.innerHTML = `<iframe width="100%" height="445px" src="${link}" frameborder="0" scrolling="no"
                    allowfullscreen="" allow='autoplay'></iframe>`
                        fake_player.remove();
                    });

                    fake_player.on('adSkipped', function(event) {
                        jQuery("#fake_jwplayer").remove();
                        wrapper.innerHTML = `<iframe width="100%" height="445px" src="${link}" frameborder="0" scrolling="no"
                    allowfullscreen="" allow='autoplay'></iframe>`
                        fake_player.remove();
                    });

                    fake_player.on('adComplete', function(event) {
                        jQuery("#fake_jwplayer").remove();
                        wrapper.innerHTML = `<iframe width="100%" height="445px" src="${link}" frameborder="0" scrolling="no"
                    allowfullscreen="" allow='autoplay'></iframe>`
                        fake_player.remove();
                    });
                } else {
                    if (wrapper) {
                        wrapper.innerHTML = `<iframe width="100%" height="445px" src="${link}" frameborder="0" scrolling="no"
                    allowfullscreen="" allow='autoplay'></iframe>`
                    }
                }
                return;
            }

            if (type == 'm3u8' || type == 'mp4') {
                wrapper.innerHTML = `<div id="jwplayer"></div>`;
                const player = jwplayer("jwplayer");
                const objSetup = {
                    key: "{{ Setting::get('jwplayer_license') }}",
                    aspectratio: "16:9",
                    width: "100%",
                    image: "{{ $currentMovie->getPosterUrl() }}",
                    file: link,
                    playbackRateControls: true,
                    playbackRates: [0.25, 0.75, 1, 1.25],
                    sharing: {
                        sites: [
                            "reddit",
                            "facebook",
                            "twitter",
                            "googleplus",
                            "email",
                            "linkedin",
                        ],
                    },
                    volume: 100,
                    mute: false,
                    autostart: true,
                    logo: {
                        file: "{{ Setting::get('jwplayer_logo_file') }}",
                        link: "{{ Setting::get('jwplayer_logo_link') }}",
                        position: "{{ Setting::get('jwplayer_logo_position') }}",
                    },
                    advertising: {
                        tag: "{{ Setting::get('jwplayer_advertising_file') }}",
                        client: "vast",
                        vpaidmode: "insecure",
                        skipoffset: {{ (int) Setting::get('jwplayer_advertising_skipoffset') ?: 5 }}, // Bỏ qua quảng cáo trong vòng 5 giây
                        skipmessage: "Bỏ qua sau xx giây",
                        skiptext: "Bỏ qua"
                    }
                };

                if (type == 'm3u8') {
                    const segments_in_queue = 50;

                    var engine_config = {
                        debug: !1,
                        segments: {
                            forwardSegmentCount: 50,
                        },
                        loader: {
                            cachedSegmentExpiration: 864e5,
                            cachedSegmentsCount: 1e3,
                            requiredSegmentsPriority: segments_in_queue,
                            httpDownloadMaxPriority: 9,
                            httpDownloadProbability: 0.06,
                            httpDownloadProbabilityInterval: 1e3,
                            httpDownloadProbabilitySkipIfNoPeers: !0,
                            p2pDownloadMaxPriority: 50,
                            httpFailedSegmentTimeout: 500,
                            simultaneousP2PDownloads: 20,
                            simultaneousHttpDownloads: 2,
                            // httpDownloadInitialTimeout: 12e4,
                            // httpDownloadInitialTimeoutPerSegment: 17e3,
                            httpDownloadInitialTimeout: 0,
                            httpDownloadInitialTimeoutPerSegment: 17e3,
                            httpUseRanges: !0,
                            maxBufferLength: 300,
                            // useP2P: false,
                        },
                    };
                    if (Hls.isSupported() && p2pml.hlsjs.Engine.isSupported()) {
                        var engine = new p2pml.hlsjs.Engine(engine_config);
                        player.setup(objSetup);
                        jwplayer_hls_provider.attach();
                        p2pml.hlsjs.initJwPlayer(player, {
                            liveSyncDurationCount: segments_in_queue, // To have at least 7 segments in queue
                            maxBufferLength: 300,
                            loader: engine.createLoaderClass(),
                        });
                    } else {
                        player.setup(objSetup);
                    }
                } else {
                    player.setup(objSetup);
                }


                const resumeData = 'OPCMS-PlayerPosition-' + id;
                player.on('ready', function() {
                    if (typeof(Storage) !== 'undefined') {
                        if (localStorage[resumeData] == '' || localStorage[resumeData] == 'undefined') {
                            console.log("No cookie for position found");
                            var currentPosition = 0;
                        } else {
                            if (localStorage[resumeData] == "null") {
                                localStorage[resumeData] = 0;
                            } else {
                                var currentPosition = localStorage[resumeData];
                            }
                            console.log("Position cookie found: " + localStorage[resumeData]);
                        }
                        player.once('play', function() {
                            console.log('Checking position cookie!');
                            console.log(Math.abs(player.getDuration() - currentPosition));
                            if (currentPosition > 180 && Math.abs(player.getDuration() - currentPosition) >
                                5) {
                                player.seek(currentPosition);
                            }
                        });
                        window.onunload = function() {
                            localStorage[resumeData] = player.getPosition();
                        }
                    } else {
                        console.log('Your browser is too old!');
                    }
                });

                player.on('complete', function() {
                    if (typeof(Storage) !== 'undefined') {
                        localStorage.removeItem(resumeData);
                    } else {
                        console.log('Your browser is too old!');
                    }
                })

                function formatSeconds(seconds) {
                    var date = new Date(1970, 0, 1);
                    date.setSeconds(seconds);
                    return date.toTimeString().replace(/.*(\d{2}:\d{2}:\d{2}).*/, "$1");
                }
            }
        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const episode = '{{$episode->id}}';
            let playing = document.querySelector(`[data-id="${episode}"]`);
            if (playing) {
                playing.click();
                return;
            }

            const servers = document.getElementsByClassName('streaming-server');
            if (servers[0]) {
                servers[0].click();
            }
        });
    </script>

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
