@extends('layouts.default')

@section('title')
    Permainan Motorik Kasar | HomPim Park
@endsection

@section('meta_description')
    Ikuti serunya aktivitas luar ruang wahana permainan motorik kasar: gokart dewasa & anak, flying fox, panjat dinding, dan outdoor playground, di Hompim Park.
@endsection

@section('meta_keywords')
    permainan motorik kasar, gokart dewasa, gokart anak, flying fox, wall climbing/panjat dinding, outdoor playground
@endsection

@section('styles')
    <style type="text/css">
        .header-photography .header-mainmenu.edu-sticky .mainmenu-nav .mainmenu > li > a{
            color: white!important;
        }

        .header-photography .header-mainmenu.edu-sticky .mainmenu-nav .mainmenu > li > a:hover 
        {
            color: var(--color-primary) !important;
        }

        .header-photography .header-mainmenu.edu-sticky .mainmenu-nav .mainmenu > li > a.active{
            color: var(--color-primary) !important;
        }

        #main-wrapper{
            background-image: none!important;
            background-color: white;
        }

        .hero-banner {
            background-image: url("{{ url('assets') }}/park/banner-hompim-park.webp");
            height: 100vh;
            background-size: cover;
            background-position: center;
        }

        @media (max-width: 768px) {
            .hero-banner {
                background-image: url("{{ url('assets') }}/park/banner-hompim-park-mobile.webp");
                background-size: cover;
                max-height: 600px;
            }
        }

        .hero-banner .thumbnail {
            width: 100%;
            height: 100%;
        }

        .hero-banner .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* gambar memenuhi area */
            display: block;
        }

        .button-google:hover{
            transform: scale(1.1);
            transition: 0.2s;
        }

        .button-akun:hover{
            transform: scale(1.1);
            transition: 0.2s;
        }

        #buy-ticket{
            display: none;
        }

        .icon-19{
            display: none;
        }

        /* ===================== */
        /* BASE (HP FIRST)       */
        /* ===================== */

        .wrapper-top {
            background-image: url('assets/park/bg-hompim-park-activity.webp');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            border-radius: 50px;

            margin: 0 10px;
            padding: 30px 0;
            position: relative;
            z-index: 2;
        }

        .wrapper-bottom {
            background-color: #9ECD34;
            border-radius: 50px;

            margin: -70px 10px 0px 10px;
            position: relative;
            z-index: 1;
        }

        .hours-text{
            position: absolute;
            top: 68%;
            left: 58%;
            transform: translate(-50%, -50%);
            z-index: 2;
            width: 100%;
        }

        h3{
            font-size: 1.8em!important;
        }

        @media only screen and (max-width: 575px) {
            h3 {
                font-size: 1.1em!important;
            }

            .hours-text{
                top: 70%;
                left: 65%;
            }

            .title{
                font-size: 1.0em!important;
            }
        }

        .section-title {
            text-align: center;
            margin-bottom: 20px;
        }

        .section-title h2 {
            font-size: 20px;
            color: white;
            line-height: 1.3;
        }

        /* GRID MOBILE: 2 kolom */
        .facility-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(140px, 320px));
            justify-content: center; /* center isi grid */
            gap: 14px; /* lebih rapat */
        }

        .facility-item {
            display: flex;
            justify-content: center;
            align-items: stretch;
        }

        .show-card {
            background-color: #FFD217;
            border-radius: 30px;
            overflow: hidden;
            padding: 20px;
            height: 100%;

            display: flex;
            flex-direction: column;
        }

        .content-show {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .content-show p {
            min-height: 90px; /* samakan tinggi area deskripsi */
            margin-bottom: 20px;
        }

        .thumbnail-wrap {
            margin-top: auto; /* thumbnail otomatis sejajar */
        }

        .facility-item img {
            width: 100%;
            max-width: 100%;
            height: auto;
        }

        /* ===================== */
        /* MOBILE                */
        /* ===================== */
        @media (max-width: 767px) {

            .facility-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .show-card {
                height: auto;
                padding: 16px;
            }

            .content-show {
                display: flex;
                flex-direction: row; /* kiri kanan */
                align-items: center;
                justify-content: space-between;
                gap: 14px;
                height: auto;
            }

            /* TEXT KIRI */
            .text-area {
                flex: 1;
            }

            .content-show h3,
            .content-show h6 {
                font-size: 18px;
                line-height: 1.3;
                margin-bottom: 8px;
                text-align: left !important;
            }

            .content-show p {
                font-size: 12px;
                line-height: 1.5;
                text-align: justify !important;
                margin-bottom: 0;
                min-height: unset;
            }

            /* IMAGE KANAN */
            .thumbnail-wrap {
                width: 120px;
                flex-shrink: 0;
                margin-top: 0;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .thumbnail img {
                width: 100%;
                height: auto !important;
                max-height: 160px;
                object-fit: contain;
            }

            .title {
                text-align: left !important;
            }

            #bg-hours{
                min-height: 250px !important;
            }

            #time-hours{
                margin-top: 45px !important;
            }
        }

        /* ===================== */
        /* TABLET (≥768px)       */
        /* ===================== */
        @media (min-width: 768px) {

            .wrapper-top {
                margin: 0 20px;
            }

            .wrapper-bottom {
                margin: -70px 20px 0px 20px;
            }

            .section-title h2 {
                font-size: 26px;
            }

            .facility-grid {
                grid-template-columns: repeat(2, minmax(250px, 340px));
                justify-content: center;
                gap: 18px; /* lebih rapat dari sebelumnya */
            }

            #time-hours{
                margin-top: 90px !important;
            }
        }

        /* ===================== */
        /* DESKTOP (≥1024px)     */
        /* ===================== */
        @media (min-width: 1024px) {

            .wrapper-top {
                margin: 0 50px;
            }

            .wrapper-bottom {
                margin: -70px 50px 0px 50px;
            }

            .section-title h2 {
                font-size: 34px;
            }

            /* jadi 4 kolom */
            .facility-grid {
                grid-template-columns: repeat(4, minmax(260px, 340px));
                justify-content: center;
                gap: 20px; /* lebih rapat */
            }
        }

        /* BUTTON */
        .read-more-btn{
            margin-top: auto;
        }

        /* base tab */
        .course-details-content .nav-tabs .nav-link {
            color: white !important;
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            transition: 0.2s ease;
            padding: 10px 16px;
        }

        /* hover (interaksi sementara) */
        .course-details-content .nav-tabs .nav-link:hover {
            color: #cfe8ff !important;
            border-bottom: 2px solid rgba(255,255,255,0.4);
        }

        /* active (tab terpilih) */
        .course-details-content .nav-tabs .nav-link.active {
            color: #ffffff !important;
            font-weight: 600;
            border-bottom: 2px solid #ffffff;
        }

        @media (max-width: 768px) {
            .nav-tabs {
                flex-wrap: nowrap;        /* jangan turun ke bawah */
                overflow-x: auto;         /* aktifkan scroll horizontal */
                overflow-y: hidden;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch; /* smooth scroll iOS */
                scroll-snap-type: x mandatory;
                justify-content: start!important;
            }

            .nav-tabs .nav-item {
                flex: 0 0 auto; /* supaya item tidak mengecil */
                scroll-snap-align: start;
            }

            .nav-tabs .nav-link {
                white-space: nowrap; /* teks tetap 1 baris */
            }

            .nav-tabs::-webkit-scrollbar {
                display: none;
            }

            .nav-tabs {
                scrollbar-width: none; /* Firefox */
            }
        }

        #bg-hours {
            min-height: 400px;
        }

        .bg-hours-card {
            background: url('{{ url('assets') }}/park/bg-hompim-park-hours.webp') center / contain no-repeat;
            box-shadow: none !important;
        }

        /* Mobile */
        @media (max-width: 767.98px) {
            #bg-hours {
                min-height: 400px;
            }

            .bg-hours-card {
                background-image: url('{{ url('assets') }}/park/bg-hompim-park-hours-mobile.webp');
                background-size: contain;
                background-position: center;
                background-repeat: no-repeat;
            }

            #time-text{
                margin-top: 60px !important;
                margin-bottom: 5px;
            }
        }
    </style>
@endsection

@section('content')
    <!--=====================================-->
    <!--=       Breadcrumb Area Start      =-->
    <!--=====================================-->
    <div class="hero-banner hero-style-12"></div>

    <!--=====================================-->
    <!--=       Course Area Start      	=-->
    <!--=====================================-->
    <div class="home-photography-course edu-course-area" style="padding-top: 50px;">
        <div class="wrapper-top">
            <div class="container edublink-animated-shape">

                <div class="section-title text-center">
                    <img src="{{ url('assets') }}/park/hompim-park-activity-title.webp"
                        alt="show images"
                        class="img-fluid">
                </div>

                <div class="facility-grid">
                    <div class="facility-item">
                        <a href="{{url('/park/hompim-dash')}}">
                            <div class="show-card">
                                <div class="content-show">
                                    <div class="text-area text-center">
                                        <h4 class="title" style="color: #136182; font-weight: 700; text-align: center;">HOMPIM DASH</h4>
                                        <small class="text-center" style="color: #136182;">Jelajahi arena gokart anak seru dengan area outdoor dikelilingi banyak pepohonan dan udara yang sejuk.</small>
                                    </div>
                                    <div class="thumbnail-wrap" style="margin-top: 30px;">
                                        <div class="thumbnail">
                                            <img src="{{ url('assets') }}/park/bg-hompim-park-facility-1.webp"
                                                    alt="show images"
                                                    style="width: 100%; height: 250px; object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="facility-item">
                        <a href="{{url('/park/hompim-glide')}}">
                            <div class="show-card">
                                <div class="content-show">
                                    <div class="text-area text-center">
                                        <h4 class="title" style="color: #136182; font-weight: 700; text-align: center;">HOMPIM GLIDE</h4>
                                        <small class="text-center" style="color: #136182;">Rasakan sensasi meluncur di udara sambil menikmati serunya petualangan dan pemandangan alam terbuka.</small>
                                    </div>
                                    <div class="thumbnail-wrap">
                                        <div class="thumbnail">
                                            <img src="{{ url('assets') }}/park/bg-hompim-park-facility-2.webp"
                                                    alt="show images"
                                                    style="width: 100%; height: 250px; object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="facility-item">
                        <a href="{{url('/park/hompim-climb')}}">
                            <div class="show-card">
                                <div class="content-show">
                                    <div class="text-area text-center">
                                        <h4 class="title" style="color: #136182; font-weight: 700; text-align: center;">HOMPIM CLIMB</h4>
                                        <small class="text-center" style="color: #136182;">Tantang keberanian si kecil lewat wahana panjat yang seru untuk melatih keseimbangan, koordinasi, dan rasa percaya diri.</small>
                                    </div>
                                    <div class="thumbnail-wrap">
                                        <div class="thumbnail">
                                            <img src="{{ url('assets') }}/park/bg-hompim-park-facility-3.webp"
                                                    alt="show images"
                                                    style="width: 100%; height: 250px; object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="facility-item">
                        <a href="{{url('/park/hompim-yard')}}">
                            <div class="show-card">
                                <div class="content-show">
                                    <div class="text-area text-center">
                                        <h4 class="title" style="color: #136182; font-weight: 700; text-align: center;">HOMPIM YARD</h4>
                                        <small style="color: #136182;">Area bermain outdoor yang mengajak anak bebas bereksplorasi, bergerak aktif, dan menikmati serunya bermain di alam terbuka.</small>
                                    </div>
                                    <div class="thumbnail-wrap">
                                        <div class="thumbnail">
                                            <img src="{{ url('assets') }}/park/bg-hompim-park-facility-4.webp"
                                                    alt="show images"
                                                    style="width: 100%; height: 250px; object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>

        <div class="wrapper-bottom">
            <div class="container edublink-animated-shape" style="padding-top: 100px;">
                <div class="section-title section-center sal-animate" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                    <img src="{{ url('assets') }}/park/hompim-park-operational-title.webp"
                    alt="show images"
                    class="img-fluid">
                </div>
                <div class="row g-4 justify-content-center" id="bg-hours">
                    <div class="col-12 col-md-12">
                        <div class="card border-0 shadow-sm h-100 bg-hours-card">
                            <div class="card-body text-white">

                                <div class="align-self-center" id="time-hours">
                                    <h3 class="text-white text-center mt-0" id="time-text">
                                        Weekday<br>
                                        10.00 - 18.00
                                    </h3>

                                    <h3 class="text-white text-center mt-0">
                                        Weekend<br>
                                        09.00 - 20.00
                                    </h3>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
    <script type="text/javascript"></script>
@endsection