<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="/css/favicon.ico" rel="shortcut icon">

    <title>{{ trans('db.pageTitle') }}</title>

    @if($page and $page->meta_title)

        <meta name="title" content="{{ $page->meta_title  }}"/>

    @endif

    @if($page and $page->meta_des)

        <meta name="description" content="{{ $page->meta_des  }}"/>

    @endif

    <link href="{{ asset('/css/app.css') }}?{{ time() }}" rel="stylesheet">

    <meta name="verify-paysera" content="3ab84bb84f1fa7a1e546a18b2c106bb7">
    <meta name="opay-developer-access-verification" content="8U2228UH3U"/>
    
@yield('head')


<!-- Google Tag Manager -->

    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start':

                    new Date().getTime(), event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],

                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =

                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);

        })(window, document, 'script', 'dataLayer', 'GTM-MJCFNDF');</script>

    <!-- End Google Tag Manager -->
</head>

<body @if(isset($page) && $page && $page->id > 1) class="page-inner" @endif>


<!-- Google Tag Manager (noscript) -->

<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MJCFNDF"

            height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>

<!-- End Google Tag Manager (noscript) -->

<div class="content">

    <nav class="navbar navbar-light navbar-expand-md p-0">

        <div class="container">

            <span></span>

            <button class="navbar-toggler" type="button" data-toggle="collapse"

                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">

                <svg aria-hidden="true" data-prefix="fal" data-icon="bars" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 448 512" class="svg-inline--fa fa-bars fa-w-14">
                    <path fill="currentColor"
                          d="M442 114H6a6 6 0 0 1-6-6V84a6 6 0 0 1 6-6h436a6 6 0 0 1 6 6v24a6 6 0 0 1-6 6zm0 160H6a6 6 0 0 1-6-6v-24a6 6 0 0 1 6-6h436a6 6 0 0 1 6 6v24a6 6 0 0 1-6 6zm0 160H6a6 6 0 0 1-6-6v-24a6 6 0 0 1 6-6h436a6 6 0 0 1 6 6v24a6 6 0 0 1-6 6z"
                          class=""></path>
                </svg>

            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                {!! trans('db.headerMenu.html') !!}
                <ul>
                    <li class="mll-0">
                        @if(isset($dukPage) && $dukPage)
                            <a href="{{ $dukPage->link }}" class="pl-0">{{ $dukPage->name }}</a>
                        @endif
                    </li>
                </ul>
                <ul>
                    <li class="mll-0">
                        @if(isset($blogPage) && $blogPage)
                            <a href="{{ $blogPage->link }}" class="pl-0">{{ $blogPage->name }}</a>
                        @endif
                    </li>
                </ul>
                @if(isset($customerPages))
                <ul>
                    <li>
                        @svg('user.svg', 'Vartotojas')
                        @if(!$loggedCustomer)
                            <div data-customer-guest>
                                <a href="{{ $customerPages['index']->category_link }}" data-toggle="modal" data-target="#customerMenuLogin">
                                    Prisijungimas
                                </a> /
                                <a href="{{ $customerPages['index']->category_link }}" data-toggle="modal" data-target="#customerMenuRegister">
                                    Registracija
                                </a>
                            </div>
                        @endif
                        <div data-customer-logged @if(!$loggedCustomer) style="display: none" @endif>
                            <a href="#customerLogout" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseExample">
                                Sveiki, <span data-customer-logged-name>{{ ($loggedCustomer)?$loggedCustomer->fullName:'Klientas' }}!</span>
                            </a>
                            <a data-toggle="collapse" href="#customerLogout" role="button" aria-expanded="false" aria-controls="collapseExample">
                                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="svg-inline--fa fa-chevron-down fa-w-14"><path fill="currentColor" d="M207.029 381.476L12.686 187.132c-9.373-9.373-9.373-24.569 0-33.941l22.667-22.667c9.357-9.357 24.522-9.375 33.901-.04L224 284.505l154.745-154.021c9.379-9.335 24.544-9.317 33.901.04l22.667 22.667c9.373 9.373 9.373 24.569 0 33.941L240.971 381.476c-9.373 9.372-24.569 9.372-33.942 0z" class=""></path></svg>
                            </a>
                            <div class="collapse" id="customerLogout">
                                <a href="{{ $customerPages['reservations']->category_link }}">{{ $customerPages['reservations']->name }}</a>
                                <a href="{{ $customerPages['affiliate']->category_link }}">{{ $customerPages['affiliate']->name }}</a>
                                <a href="{{ $customerPages['index']->category_link }}">{{ $customerPages['index']->name }}</a>
                                <a href="{{ $customerPages['logout']->category_link }}">Atsijungti</a>
                            </div>
                        </div>
                    </li>
                </ul>
                    @endif
            </div>

        </div>

    </nav>


    <div class="container">

        <header>

            <div class="row">

                <a href="/" class="logo col-xl-2 col-sm-3 col-3 text-sm-left text-center"><img src="/images/logo.png"
                                                                                          alt="Logo"/></a>

                <h1 class="slug col-xl-8 col-md-6 col-sm-9 text-sm-left text-center">
                    @if(isset($pageItem))
                        {{ $pageItem->name }}
                        @else
                    {{ (isset($page))?$page->title:'' }}
                        @endif
                </h1>

                @if(isset($customerPages))
                    <div class="col-xl-2 col-md-3 col-sm-12 text-right">

                            <a href="{{ ($customerPageInPath)?'/':$customerPages['index']->category_link }}" class="btn btn-red">
                                {{ ($customerPageInPath)?'Rezervuoti':'Mano paskyra' }}
                            </a>

                    </div>
                @endif

            </div>


            @if($calendars)

                <div class="cities row">

                    @foreach($calendars as $city)

                        <div data-city="{{ $city['id'] }}"

                             class="col-sm-3 {{ ($city['id'] == $pageItem->city)?'selected-city':'' }}">{{ $city['name'] }}</div>

                    @endforeach
                    <div data-city="99"

                         class="col-sm-3 {{ (99 == $pageItem->city)?'selected-city':'' }}">Dovanų kuponas
                    </div>
                </div>

                <div class="rooms">

                    @foreach($calendars as $city)

                        <div data-rooms-city="{{ $city['id'] }}"

                             class="row" {{ ($city['id'] == $pageItem->city)?'':'style=display:none' }}>

                            @foreach($city['calendars'] as $calendar)

                                <a href="{{ $calendar->link }}" data-id="{{ $calendar->id }}"
                                   data-time-cleanup="{{ $calendar->time_for_cleanup }}"

                                   class="{{ $city['calendarsLayoutCols'] }} @if($calendar->id == $pageItem->id) selected-room @endif">{{ $calendar->name }}</a>

                            @endforeach

                        </div>

                    @endforeach

                </div>

            @endif

        </header>


        <div data-content>

            @yield('content')

        </div>

    </div>

</div>

<footer>

    <div class="container">

        <div class="float-left">{!! trans('db.footerContacts.html') !!}</div>

        <div class="float-right">{!! trans('db.footerLogos.html') !!}</div>

        <div class="solution float-right">
             <span style="display: inline-block;margin-bottom: 10px">
            <a href="https://www.sekmingi.lt/" target="_blank" rel="dofollow ">Marketingo paslaugos:</a>
            <a href="https://www.sekmingi.lt/" target="_blank" rel="dofollow " style="margin-right: 40px">
                <img src="/images/marketingo_paslaugos.png" alt="Marketingo paslaugos" style="height: 30px" />
            </a>
             </span>
            <span>
            <span>Sprendimas:</span>

            <a href="http://www.orca.lt/" target="_blank">

                <img src="/images/orca.png" alt=""/>

            </a>
</span>
        </div>

        <div class="clearfix"></div>

    </div>

</footer>


@if(!$loggedCustomer)
    @include('site/customers/popupLogin')
    @include('site/customers/popupRegister')
@else
    @include('site/customers/popupReservationCancel')
    @include('site/customers/popupReservationInvitations')
@endif
@if(isset($page) && $page && $page->id != 4)
    <?php $moduleName = 'reservationPopupModal';
    $popupName = 'Rezervacijos forma';?>

    @include('site/reservation/popup')

    @include('site/reservation/rules')

    @include('site/gift/popup')
@endif
@if(\Session::has('reservationOrder'))

    <?php $moduleName = 'reservationOrderModal';
    $popupName = 'Rezervacija'; ?>

    @include('site/reservation/popup')

@endif
@if(Session::has('affiliateNew'))
    @include('site/customers/popupAffiliateNew')
@endif

@yield('footer_html')

<script>

    function setDaysCarousel() {

        var carousel = $('.days-carousel');

        carousel.trigger('destroy.owl.carousel').removeClass('owl-carousel owl-loaded');

        var max = 10;

        var total = $('.day').length;

        if ($(window).width() < 576) {

            max = 2;

        } else if ($(window).width() < 1050) {

            max = 3;


        } else if ($(window).width() < 1100) {

            max = 4;

        } else if ($(window).width() < 1250) {

            max = 5;

        } else if ($(window).width() < 1450) {

            max = 7;

        } else if ($(window).width() < 1600) {

            max = 8;

        } else if ($(window).width() < 1800) {

            max = 9;

        }

        carousel.owlCarousel({

            loop: false,

            items: max,

            step: 1

        });

        if (total <= max) {

            $(".days-carousel-prev, .days-carousel-next").hide();

        } else {

            var clicked = 0;

            $(".days-carousel-prev").click(function () {

                $('.days-carousel').trigger('prev.owl.carousel');

                var active = $('.days-carousel').find(".owl-item.active:first").index();

                if (active == 0) {

                    if (clicked == 1) {

                        var mon = $('select[name="selected_month"] option:selected').prev().val();

                        if (mon != undefined) {

                            $('select[name="selected_month"]').val(mon);

                            $('select[name="selected_month"]').trigger('change');

                        }

                        clicked = 0;

                    } else {

                        clicked = 1;

                    }

                }

            });

            var clicked2 = 0;

            $(".days-carousel-next").click(function () {

                $('.days-carousel').trigger('next.owl.carousel');

                var total = $('.days-carousel').find(".owl-item").length - 1;

                var active = $('.days-carousel').find(".owl-item.active:last").index();

                if (total == active) {

                    if (clicked2 == 1) {

                        var mon = $('select[name="selected_month"] option:selected').next().val();

                        if (mon != undefined) {

                            $('select[name="selected_month"]').val(mon);

                            $('select[name="selected_month"]').trigger('change');

                        }

                        clicked2 = 0;

                    } else {

                        clicked2 = 1;

                    }

                }

            });

        }

    }

</script>

<script src="{{ asset('/js/app.js') }}?t={{ time() }}"></script>
@yield('footer')

@if(Session::has('affiliateNew'))
    <script>
        $('#affiliateNew').modal('show');
    </script>
@endif

@if(isset($reservationOrder) && $reservationOrder)

    <script>

                @if(\Session::has('reservationOrder'))

        var roomLink = '{{ $reservationOrder->calendar->link }}';

        var month = '{{ $reservationOrder->month }}';

        var day = '{{ $reservationOrder->day }}';


        $('[data-content]').load(roomLink + '?ajax=1&selected_month=' + encodeURIComponent(month) + '&selected_day=' + encodeURIComponent(day), function () {

            setDaysCarousel();

            $('.days-carousel').trigger('to.owl.carousel', [lastNo - 1, 1, true]);

        });

        @endif

        $('#reservationOrderModal').modal('show');

        $('[data-reservation-popup-data]').text('{{ $reservationOrder->InfoDataString }}');

        $('[data-reservation-popup-time]').text('{{ $reservationOrder->InfoTimeString }}');

        $('[data-reservation-popup-room]').text('{{ $reservationOrder->CalendarName }}');

        $('[data-reservation-popup-city]').text('{{ $reservationOrder->calendar->CityName }}');

        $('[data-reservation-popup-price]').text('{{ $reservationOrder->total }} EUR');
    </script>

@elseif(isset($giftOrder) && $giftOrder)
    <script>
        $('#giftModal').modal('show');
        var id = '{{ $giftOrder->gifts_info_id }}';
        var price = $('[data-gift-popup-info-price="' + id + '"]').text();
        var body = $('[data-gift-popup-info-body="' + id + '"]').text();
        $('[data-gift-popup-price]').text(price);
        $('[data-gift-popup-body]').text(body);
    </script>
@endif

<script type="text/javascript">

    window._mfq = window._mfq || [];

    (function () {

        var mf = document.createElement("script");

        mf.type = "text/javascript";
        mf.async = true;

        mf.src = "//cdn.mouseflow.com/projects/b6d51255-de87-40d8-9d58-86ee0e0c53a5.js";

        document.getElementsByTagName("head")[0].appendChild(mf);

    })();

</script>

<!-- ManyChat -->

<script src="https://widget.manychat.com/400369643347366.js" async="async"></script>

<!-- Global site tag (gtag.js) - Google Analytics -->

<script async src="https://www.googletagmanager.com/gtag/js?id=UA-127310421-1"></script>

<script>

    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'UA-127310421-1');

</script>
</body>

</html>

