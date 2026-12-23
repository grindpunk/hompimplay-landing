@extends('layouts.default')

@section('title')
    Permainan Hobi & Ketangkasan | HomPim City
@endsection

@section('meta_description')
    Jelajahi keseruan Hompim City dengan beragam permainan hobi dan ketangkasan yang edukatif dan interaktif, mulai dari panahan hingga remote control.
@endsection

@section('meta_keywords')
    permainan hobi, mainan hobi, permainan ketangkasan, mainan rakit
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
            background-image: url("{{ url('assets') }}/city/banner-city.webp");
            height: 100vh;
            background-size: cover;
            background-position: center;
        }

        @media (max-width: 768px) {
            .hero-banner {
                background-image: url("{{ url('assets') }}/city/banner-city-mobile.webp");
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
            background-image: url('assets/city/bg-city-activity.webp');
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
            background-color: #924a3f;

            margin: -70px 10px 0px 10px;
            position: relative;
            z-index: 1;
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
            border: 3px solid #eee077;
            border-radius: 30px;
            overflow: hidden;
            padding: 16px;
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

            /* grid jadi 1 kolom */
            .facility-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            /* content jadi kiri-kanan */
            .content-show {
                display: grid;
                grid-template-columns: 1fr 140px;
                gap: 14px;
                align-items: center;
            }

            /* teks kiri */
            .content-show h6,
            .content-show p,
            .read-more-btn {
                grid-column: 1;
            }

            .content-show h3,
            .content-show h6 {
                font-size: 18px;
                line-height: 1.3;
                margin-bottom: 0px;
            }

            .content-show p {
                font-size: 12px;
                line-height: 1.5;
                text-align: justify!important;
            }

            /* gambar kanan */
            .thumbnail-wrap {
                grid-column: 2;
                grid-row: 1 / span 3;

                display: flex;
                justify-content: center;
                align-items: center;

                align-self: center; /* vertical center */
                height: 100%;
            }

            .thumbnail-jungle img {
                width: 100%;
                height: auto;
                max-height: 180px;
                object-fit: contain;
                border-radius: 10px;
            }

            .content-show p {
                min-height: auto;
                margin-bottom: 12px;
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
                margin: -70px 52px 0px 53px;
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

        .wrapper-location {
            position: relative;
            background-color: #272B96;
            border-radius: 50px;
            padding: 20px 15px;
            margin: 0px 50px;
            overflow: hidden; /* penting supaya tidak keluar wrapper */
        }

        .edu-team-grid .thumbnail a:after{
            background: none;
        }

        .edu-team-grid .thumbnail a:hover img{
            transition: transform 0.3s ease;
            transform: scale(1.1);
        }

        /* CARD */
        .jungle-card {
            background: #eee077;
            padding: 5px;
            border: 1px solid #eaeaea;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.2s ease-in-out;

            /* tambahan */
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .jungle-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
        }

        /* THUMBNAIL */
        .jungle-card .thumbnail {
            overflow: hidden;
            border-radius: 10px;
        }

        .jungle-card .thumbnail img{
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        /* CONTENT */
        .jungle-card .content {
            padding: 10px 12px;

            /* tambahan */
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        /* TITLE */
        .jungle-name {
            text-decoration: none;
            color: #336d15;
            line-height: 1.0;

            /* tambahan */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 30px;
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

                #ops-hours{
                margin-top: 15px!important;
            }
        }

        #ops-hours{
            margin-top: 70px;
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
    <div class="home-photography-course edu-course-area" style="padding-top: 50px; padding-bottom: 0px;">
        <div class="wrapper-top">
            <div class="container edublink-animated-shape">

                <div class="section-title text-center">
                    <img src="{{ url('assets') }}/city/city-activity-title.webp"
                        loading="lazy"
                        alt="show images"
                        class="img-fluid">
                </div>

                <div class="facility-grid">
                    <div class="facility-item">
                        <div class="show-card" style="background-color: #eee077;">
                            <div class="content-show">
                                <h3 class="title text-center" style="color: #541d18;">Main Lebih<br> Seru</h3>
                                <p class="text-center" style="color: #541d18;">Berbagai permainan interaktif siap menghadirkan pengalaman bermain yang aktif, seru, dan penuh tantangan.</p>
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <img src="{{ url('assets') }}/city/bg-city-activity-1.webp"
                                                loading="lazy"
                                                alt="show images"
                                                style="width: 100%; height: 250px; object-fit: contain;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="facility-item">
                        <div class="show-card" style="background-color: #eee077;">
                            <div class="content-show">
                                <h3 class="title text-center" style="color: #541d18;">Banyak Hobi Di<br> Satu Tempat</h3>
                                <p class="text-center" style="color: #541d18;">Dari balapan, ketangkasan, hingga permainan kompetitif, semua bisa dijelajahi dalam satu dunia penuh keseruan.</p>
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <img src="{{ url('assets') }}/city/bg-city-activity-2.webp"
                                                loading="lazy"
                                                alt="show images"
                                                style="width: 100%; height: 250px; object-fit: contain;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="facility-item">
                        <div class="show-card" style="background-color: #eee077;">
                            <div class="content-show">
                                <h3 class="title text-center" style="color: #541d18;">Seru Dimainkan<br> Bareng</h3>
                                <p class="text-center" style="color: #541d18;">Main jadi lebih menyenangkan lewat berbagai aktivitas yang bisa dinikmati bersama teman dan keluarga.</p>
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <img src="{{ url('assets') }}/city/bg-city-activity-3.webp"
                                                loading="lazy"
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
            <div class="container edublink-animated-shape" style="padding-top: 100px; padding-bottom: 30px;">
                <div class="section-title text-center">
                    <img src="{{ url('assets') }}/city/city-gallery-title.webp"
                        loading="lazy"
                        alt="show images"
                        class="img-fluid">
                </div>
                <div class="row row--30">
                    <div class="col-lg-12">
                        <div class="course-details-content">
                            <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                                <div class="course-tab-content">
                                    <div class="course-all row">
                                        @foreach ($data as $key => $value)
                                            <!-- Start Instructor Grid  -->
                                            <div class="col-6 col-md-4 col-lg-3 mb-3">
                                                <div class="edu-team-grid">
                                                    <div class="jungle-card">
                                                        <div class="thumbnail-wrap">
                                                            <div class="thumbnail-jungle" style="max-height: 200px; overflow: hidden; margin-bottom: 0px;">
                                                                <a href="{{url('/city')}}/{{ $value->city_code }}">
                                                                    <img src="{{url('assets')}}/city/{{ $value->city_thumb }}"
                                                                        loading="lazy"
                                                                        alt="{{ $value->city_name }}"
                                                                        style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px;">
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="content">
                                                            <h6 class="jungle-name" style="color: #541d18;">{{ $value->city_name }}</h6>
                                                            <div class="read-more-btn w-100 text-center">
                                                                <a href="{{url('/city')}}/{{ $value->city_code}}" class="edu-btn btn-small btn-secondary px-5" style="border-radius: 30px; background-color: #541d18; color: white; height: 30px; line-height: 30px;">
                                                                    Lihat Detail
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Instructor Grid  -->
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!--=====================================-->
    <!--=      Farm Show Area Start    =-->
    <!--=====================================-->
    <!-- Start Farm Show Area  -->
    <div class="edu-about-area gap-bottom-equal about-style-4 online-art-about" style="padding-top: 0px; padding-left: 10px; padding-right: 10px;">
        <div class="container edublink-animated-shape" style="background-color: #e03c39; padding: 50px; max-width: 1416px; border-bottom-left-radius: 50px; border-bottom-right-radius: 50px;">
            <div class="section-title section-center sal-animate" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                <img src="{{ url('assets') }}/city/city-operational-title.webp"
                alt="show images"
                class="img-fluid">
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-12">
                    <div class="card border-0 shadow-sm h-100" style="background: url('{{ url('assets') }}/city/bg-city-hours.webp') center/contain no-repeat; box-shadow: none!important;">
                        <div class="card-body text-white">

                            <h3 class="align-self-center text-center" style="color: #541d18; margin-top: 20px;">
                                Weekday<br>
                                10.00 - 18.00
                            </h3>

                            <div class="align-self-center" id="ops-hours">
                                <h3 class="text-center mt-0" style="color: #541d18;">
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
    <!-- End Farm Show Area  -->
@endsection

@section('scripts')
    <script type="text/javascript"></script>
@endsection