<style type="text/css">
    @media only screen and (max-width: 1200px) {
        #logo-wide{
            padding-top: 10px;
        }
    }

    .sales-coach-header .header-mainmenu {
        background-color: rgba(4, 43, 81, 0.9);
    }

    .edu-header .header-mainmenu.edu-sticky {
        background-color: rgba(4, 43, 81, 0.7);
        backdrop-filter: blur(10px);
    }

    .mainmenu-nav .mainmenu li ul.mega-menu{
        min-width: 950px;
    }

    .mainmenu-nav .mainmenu li ul.mega-menu-one li a img{
        min-height: 100px;
        max-width: 250px;
        margin-bottom: 0px;
        margin-right: 150px;
    }

    #btn-login{
        border-radius: 30px;
        height: 40px;
        line-height: 41px;
        color: #042b51;
        font-weight: 600;
    }

    .icon-54{
        color: white;
    }

    #ticket-hours {
        display: grid !important;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        min-width: 500px;
        max-width: 700px;
    }

    /* Waktu Buka menjadi baris kedua */
    #ticket-hours .opening-hours-wrapper {
        grid-column: 1 / -1;
        width: 100%;
        padding: 0px 20px;
        text-align: center;
        margin-top: 10px;
    }

    /* Judul Waktu Buka */
    .opening-hours-wrapper .menu-title {
        text-align: center;
        margin-bottom: 20px;
    }

    /* Weekday dan Weekend */
    .opening-hours-grid {
        display: flex;
        justify-content: center;
        gap: 30px;
    }

    /* Box masing-masing */
    .opening-hours-item {
        min-width: 150px;
        padding: 12px 20px;
        border-radius: 10px;
        background: #f7f7f7;
        text-align: center;
    }

    .opening-hours-item .day {
        display: block;
        color: black;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .opening-hours-item .time {
        display: block;
        font-size: 14px;
        line-height: 1.3;
        font-weight: 500;
    }

    /* Catatan */
    .opening-note {
        max-width: 700px;
        margin: 20px auto 0;
        text-align: center;
        font-size: 13px;
        line-height: 1.3;
        font-weight: 600;
    }
</style>

<header class="edu-header header-style-2 sales-coach-header">
    <div id="edu-sticky-placeholder"></div>
    <div class="header-mainmenu">
        <div class="container">
            <div class="header-navbar">
                <div class="header-brand">
                    <div class="logo" style="width: 50%;" id="logo-wide">
                        <a href="{{ url('/') }}">
                            <img class="logo-light" src="{{url('assets')}}/home/logo-color.png" alt="Hompimplay">
                            <img class="logo-dark" src="{{url('assets')}}/home/logo-color.png" alt="Hompimplay">
                        </a>
                    </div>
                </div>
                <div class="header-mainnav">
                    <nav class="mainmenu-nav">
                        <ul class="mainmenu">
                            <li><a class="@if(Request::is('/')) active @endif" href="{{url('/')}}">Beranda</a></li>
                            <!-- <li><a class="@if(Request::is('ticket')) active @endif" href="{{url('/ticket')}}">Tiket</a></li> -->
                            <li class="has-droupdown">
                                <a class="@if(
                                        Request::is('farm') || Request::is('farm/*') || 
                                        Request::is('park') || Request::is('park/*') || 
                                        Request::is('island') || Request::is('island/*') || 
                                        Request::is('kisah-bukit-strawberry') || Request::is('kisah-bukit-strawberry/*')
                                    ) active @endif" href="#">Wahana
                                </a>
                                <ul class="mega-menu mega-menu-one" style="padding: 30px 0px; border-radius: 20px;">
                                    <li>
                                        <p class="menu-title" style="color: #333;">Outdoor Area</p>
                                        <ul class="submenu mega-sub-menu-01">
                                            <li><a class="@if(Request::is('farm') || Request::is('farm/*')) active @endif" href="{{url('/farm')}}">Hompim Farm</a></li>
                                            <li><a class="@if(Request::is('park') || Request::is('park/*')) active @endif" href="{{url('/park')}}">Hompim Park</a></li>
                                            <li><a class="@if(Request::is('island') || Request::is('island/*')) active @endif" href="{{url('/island')}}">Hompim Island</a></li>
                                            <li><a class="@if(Request::is('kisah-bukit-strawberry') || Request::is('kisah-bukit-strawberry/*')) active @endif" href="{{url('/kisah-bukit-strawberry')}}">Kisah Bukit Strawberry</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <p class="menu-title" style="color: #333;">Indoor Area</p>
                                        <ul class="submenu mega-sub-menu-01">
                                            <li><a class="@if(Request::is('jungle') || Request::is('jungle/*')) active @endif" href="{{url('/jungle')}}">Hompim Jungle</a></li>
                                            <li><a class="@if(Request::is('city') || Request::is('city/*')) active @endif" href="{{url('/city')}}">Hompim City</a></li>
                                            {{-- <li><a class="@if(Request::is('scare') || Request::is('scare/*')) active @endif" href="{{url('/scare')}}">Hompim Scare</a></li> --}}
                                            <!-- <li><a class="@if(Request::is('planet') || Request::is('planet/*')) active @endif" href="{{url('/planet')}}">Hompim Planet</a></li> -->
                                        </ul>
                                    </li>
                                    <li>
                                        <ul class="submenu mega-sub-menu-01">
                                            <li>
                                                <a href="{{url('/')}}">
                                                    <img src="{{url('assets')}}/home/hompimcity-mascot.png" alt="hompimplay image">
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <!-- <li>
                                        <h6 class="menu-title">Merchandise</h6>
                                        <ul class="submenu mega-sub-menu-01">
                                            <li><a class="@if(Request::is('store') || Request::is('store/*')) active @endif" href="{{url('/store')}}">Hompim Store</a></li>
                                            <li><a class="@if(Request::is('mart') || Request::is('mart/*')) active @endif" href="{{url('/mart')}}">Hompim Mart</a></li>
                                        </ul>
                                    </li> -->
                                </ul>
                            </li>
                            <li><a class="@if(Request::is('contact')) active @endif" href="{{url('/contact')}}">Kontak</a></li>
                            <li class="has-droupdown"><a href="#">Tiket</a>
                                <ul class="mega-menu mega-menu-one" id="ticket-hours" style="padding: 30px 0px; border-radius: 20px;">
                                    {{-- <li>
                                        <p class="menu-title" style="color: #333;">Weekday Pass</p>
                                        <ul class="submenu mega-sub-menu mega-sub-menu-01 mb-5">
                                            <li><a>Tiket Terusan Anak</a></li>
                                            <li><a>Paket A - <span class="badge">Rp 195.000,-</span><br>Paket B - <span class="badge">Rp 185.000,-</span></a></li>
                                            <li></li>
                                            <li><a>Tiket Terusan Dewasa</a></li>
                                            <li><a>Paket A - <span class="badge">Rp 120.000,-</span><br>Paket B - <span class="badge">Rp 105.000,-</span></a></li>
                                        </ul>
                                    </li> --}}
                                    {{-- <li style="padding: 0px 20px;">
                                        <p class="menu-title" style="color: #333;">Weekend / Holiday Pass</p>
                                        <ul class="submenu mega-sub-menu mega-sub-menu-01">
                                            <li><a>Tiket Terusan Anak</a></li>
                                            <li><a>Paket A - <span class="badge">Rp 295.000,-</span><br>Paket B - <span class="badge">Rp 280.000,-</span></a></li>
                                            <li></li>
                                            <li><a>Tiket Terusan Dewasa</a></li>
                                            <li><a>Paket A - <span class="badge">Rp 165.000,-</span><br>Paket B - <span class="badge">Rp 150.000,-</span></a></li>
                                        </ul>
                                    </li> --}}

                                    <li class="opening-hours-wrapper">
                                        <p class="menu-title" style="color: #333; padding-left: 0px;">Weekend / Holiday Pass</p>
                                        <div class="opening-hours-grid">

                                            <div class="opening-hours-item">
                                                <span class="day">Tiket Masuk All Wahana Anak</span>
                                                <p style="font-weight: 500; margin-bottom: 0;">Rp 295.000,-</p>
                                            </div>

                                            <div class="opening-hours-item">
                                                <span class="day">Tiket Masuk All Wahana Dewasa</span>
                                                <p style="font-weight: 500; margin-bottom: 0;">Rp 150.000,-</p>
                                            </div>

                                        </div>
                                    </li>
                                    
                                    <li class="opening-hours-wrapper">

                                        <!-- Button Detail Tiket -->
                                        <div class="read-more-btn w-100 mt-3">
                                            <a href="{{ url('/blog') }}/harga-tiket-hompim-play" class="edu-btn btn-medium" style="border-radius: 30px; padding: 0px 30px !important; color: white;">
                                                Detail Tiket
                                            </a>
                                        </div>

                                        <p class="menu-title" style="padding-left: 0px; color: #333;">Waktu Buka</p>

                                        <div class="opening-hours-grid">

                                            <div class="opening-hours-item">
                                                <span class="day">Weekday</span>
                                                <span class="time">10.00 - 18.00</span>
                                                <span class="time">WIB</span>
                                            </div>

                                            <div class="opening-hours-item">
                                                <span class="day">Weekend</span>
                                                <span class="time">09.00 - 20.00</span>
                                                <span class="time">WIB</span>
                                            </div>

                                        </div>

                                        <p class="opening-note text-start">
                                            *Tiket Masuk All Wahana Anak sudah termasuk pendamping 1 orang tua, kecuali di HomPim Farm.<br>
                                            **Tiket Tidak Termasuk: Kisah Bukit Strawberry, Hompim Show, Hompim Game Center dan Hompim Scare.
                                        </p>

                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="header-right">
                    <ul class="header-action">
                        <li class="header-btn">
                            <a href="{{url('/login')}}" class="edu-btn btn-medium" id="btn-login">Login</a>
                        </li>
                        <li class="mobile-menu-bar d-block d-xl-none">
                            <button class="hamberger-button">
                                <i class="icon-54"></i>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="popup-mobile-menu">
        <div class="inner">
            <div class="header-top">
                <div class="logo">
                    <a href="{{url('/')}}">
                        <img class="logo-light" src="{{url('assets')}}/home/logo-color.png" alt="Hompimplay">
                        <img class="logo-dark" src="{{url('assets')}}/home/logo-color.png" alt="Hompimplay">
                    </a>
                </div>
                <div class="close-menu">
                    <button class="close-button">
                        <i class="icon-73"></i>
                    </button>
                </div>
            </div>
            <ul class="mainmenu">
                <li><a class="@if(Request::is('/')) active @endif" href="{{url('/')}}">Beranda</a></li>
                <!-- <li><a class="@if(Request::is('ticket')) active @endif" href="{{url('/ticket')}}">Tiket</a></li> -->
                <li class="has-droupdown"><a class="@if(
                                        Request::is('farm') || Request::is('farm/*') || 
                                        Request::is('park') || Request::is('park/*') || 
                                        Request::is('island') || Request::is('island/*') || 
                                        Request::is('kisah-bukit-strawberry') || Request::is('kisah-bukit-strawberry/*')
                                    ) active @endif" href="#">Wahana</a>
                    <ul class="submenu">
                        <li><a class="@if(Request::is('farm') || Request::is('farm/*')) active @endif" href="{{url('/farm')}}">Hompim Farm</a></li>
                        <li><a class="@if(Request::is('park') || Request::is('park/*')) active @endif" href="{{url('/park')}}">Hompim Park</a></li>
                        <li><a class="@if(Request::is('island') || Request::is('island/*')) active @endif" href="{{url('/island')}}">Hompim Island</a></li>
                        <li><a class="@if(Request::is('kisah-bukit-strawberry') || Request::is('kisah-bukit-strawberry/*')) active @endif" href="{{url('/kisah-bukit-strawberry')}}">Kisah Bukit Strawberry</a></li>
                        <li><a class="@if(Request::is('jungle') || Request::is('jungle/*')) active @endif" href="{{url('/jungle')}}">Hompim Jungle</a></li>
                        <li><a class="@if(Request::is('city') || Request::is('city/*')) active @endif" href="{{url('/city')}}">Hompim City</a></li>
                        {{-- <li><a class="@if(Request::is('scare') || Request::is('scare/*')) active @endif" href="{{url('/scare')}}">Hompim Scare</a></li> --}}
                        <!-- <li><a class="@if(Request::is('planet') || Request::is('planet/*')) active @endif" href="{{url('/planet')}}">Hompim Planet</a></li> -->
                        <!-- <li><a class="@if(Request::is('store') || Request::is('store/*')) active @endif" href="{{url('/store')}}">Hompim Store</a></li> -->
                        <!-- <li><a class="@if(Request::is('mart') || Request::is('mart/*')) active @endif" href="{{url('/mart')}}">Hompim Mart</a></li> -->
                    </ul>
                </li>
                <li><a class="@if(Request::is('contact')) active @endif" href="{{url('/contact')}}">Kontak</a></li>
                <li><a href="{{ url('/blog') }}/harga-tiket-hompim-play">Tiket</a></li>
                <li class="header-btn">
                    <a href="{{url('/login')}}" class="edu-btn btn-medium">Login</a>
                </li>
            </ul>
        </div>
    </div>
    <!-- Start Search Popup  -->
    <div class="edu-search-popup">
        <div class="content-wrap">
            <div class="site-logo">
                <img class="logo-light" src="{{url('template')}}/assets/images/logo/logo-dark.png" alt="Corporate Logo">
                <img class="logo-dark" src="{{url('template')}}/assets/images/logo/logo-white.png" alt="Corporate Logo">
            </div>
            <div class="close-button">
                <button class="close-trigger"><i class="icon-73"></i></button>
            </div>
            <div class="inner">
                <form class="search-form" action="#">
                    <input type="text" class="edublink-search-popup-field" placeholder="Search Here...">
                    <button class="submit-button"><i class="icon-2"></i></button>
                </form>
            </div>
        </div>
    </div>
    <!-- End Search Popup  -->
</header>