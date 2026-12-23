@extends('layouts.default')

@section('title')
    Water Playground - Kolam Renang Bandung | HomPim Island
@endsection

@section('meta_description')
    Nikmati aktivitas main air di kolam renang water playground HomPim Island, Bandung, taman tempat rekreasi air untuk keluarga. Jangan lewatkan serunya foam party.
@endsection

@section('meta_keywords')
    main air, water play, water playground, taman rekreasi air, taman wisata air, taman air, kolam renang, kolam renang Bandung, tempat renang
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
            background-image: url("{{ url('assets') }}/island/banner-island.webp");
            height: 100vh;
            background-size: cover;
            background-position: center;
        }

        @media (max-width: 768px) {
            .hero-banner {
                background-image: url("{{ url('assets') }}/island/banner-island-mobile.webp");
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
            background-image: url('assets/island/bg-island-activity.webp');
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
            background-image: url('assets/island/bg-green-facility.webp');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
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
            background-color: #A0D033;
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

            /* jadi 3 kolom */
            .facility-grid {
                grid-template-columns: repeat(3, minmax(260px, 340px));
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
                    <img src="{{ url('assets') }}/island/island-activity-title.webp"
                        alt="show images"
                        class="img-fluid">
                </div>

                <div class="facility-grid">
                    <div class="facility-item">
                        <div class="show-card">
                            <div class="content-show">
                                <div class="text-area">
                                    <h3 class="title" style="color: #0949a5; text-align: center;">PESTA<br> GELEMBUNG BUSA</h3>
                                    <p class="text-center" style="color: #336d15;">Nikmati serunya bermain di tengah hujan gelembung busa yang siap menghadirkan tawa dan momen seru setiap harinya.</p>
                                </div>
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <img src="{{ url('assets') }}/island/bg-island-facility-1.webp"
                                                alt="show images"
                                                style="width: 100%; height: 250px; object-fit: contain;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="facility-item">
                        <div class="show-card">
                            <div class="content-show">
                                <div class="text-area">
                                    <h3 class="title" style="color: #0949a5; text-align: center;">TANTANGAN<br> AIR INTERAKTIF</h3>
                                    <p class="text-center" style="color: #336d15;">Berbagai area permainan air mengajak anak bergerak lebih aktif, berani mencoba hal baru, dan menikmati serunya eksplorasi.</p>
                                </div>
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <img src="{{ url('assets') }}/island/bg-island-facility-2.webp"
                                                alt="show images"
                                                style="width: 100%; height: 250px; object-fit: contain;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="facility-item">
                        <div class="show-card">
                            <div class="content-show">
                                <div class="text-area">
                                    <h3 class="title" style="color: #0949a5; text-align: center;">WAHAN AIR<br> PENUH KESERUAN</h3>
                                    <p class="text-center" style="color: #336d15;">Mulai dari seluncuran hingga area bermain interaktif, setiap wahana siap membawa pengalaman bermain yang lebih seru dan tak terlupakan.</p>
                                </div>
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <img src="{{ url('assets') }}/island/bg-island-facility-3.webp"
                                                alt="show images"
                                                style="width: 100%; height: 250px; object-fit: contain;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="wrapper-bottom">
            <div class="container edublink-animated-shape" style="padding-top: 100px; padding-bottom: 100px;">
                <div class="section-title text-center position-relative">
                    <img src="{{ url('assets') }}/island/bg-island-hours.webp"
                        alt="show images"
                        class="img-fluid">

                    <div class="hours-text">
                        <h3 class="mb-3 text-white">
                            Weekday<br>
                            08.00 - 17.00
                        </h3>

                        <h3 class="mb-5 text-white">
                            Weekend<br>
                            08.00 - 17.00
                        </h3>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
    <script type="text/javascript"></script>
@endsection