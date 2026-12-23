@extends('layouts.default')

@section('title')
    Mini Zoo | HomPim Farm
@endsection

@section('meta_description')
    Jelajahi destinasi wisata satwa edukatif mini zoo Bandung di HomPim Farm. Beri makan hewan dan nikmati pertunjukan hewan (animal show) di acara HomPim Show.
@endsection

@section('meta_keywords')
    mini zoo, mini zoo Bandung, taman satwa Bandung, wisata binatang bandung, wisata hewan di bandung, wisata memberi makan hewan di bandung, animal show, pertunjukan hewan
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
            background-image: url("{{ url('assets') }}/animal/banner-farm.webp");
            height: 100vh;
            background-size: cover;
            background-position: center;
        }

        @media (max-width: 768px) {
            .hero-banner {
                background-image: url("{{ url('assets') }}/animal/banner-farm-mobile.png");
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
            background-image: url('assets/animal/bg-farm-activity.png');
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
            background-image: url('assets/home/bg-green-facility.png');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            border-radius: 50px;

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
            border: 3px solid #e3ff89;
            border-radius: 50px;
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

            .thumbnail-animal img {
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
        .animal-card {
            background: #e3ff89;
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

        .animal-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
        }

        /* THUMBNAIL */
        .animal-card .thumbnail {
            overflow: hidden;
            border-radius: 10px;
        }

        .animal-card .thumbnail img{
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        /* CONTENT */
        .animal-card .content {
            padding: 10px 12px;

            /* tambahan */
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        /* TITLE */
        .animal-name {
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
                    <img src="{{ url('assets') }}/animal/farm-activity-title.png"
                        loading="lazy"
                        alt="show images"
                        class="img-fluid">
                </div>

                <div class="facility-grid">
                    <div class="facility-item">
                        <div class="show-card">
                            <div class="content-show">
                                <h3 class="title text-center text-white">Petualangan<br> Interaktif</h3>
                                <p class="text-center text-white">Beragam permainan interaktif dirancang untuk mendorong rasa penasaran, kreativitas, dan kepercayaan diri anak melalui pengalaman bermain yang aktif dan menyenangkan</p>
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <img src="{{ url('assets') }}/animal/bg-farm-facility-1.png"
                                                loading="lazy"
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
                                <h3 class="title text-center text-white">HomPim<br> Show</h3>
                                <p class="text-center text-white">Nikmati pertunjukan seru dan interaktif yang mengajak anak mengenal dunia satwa dengan cara yang menyenangkan dan penuh pengalaman baru</p>
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <img src="{{ url('assets') }}/animal/bg-farm-facility-3.png"
                                                loading="lazy"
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
                                <h3 class="title text-center text-white">Interaksi<br> Dengan Hewan</h3>
                                <p class="text-center text-white">Ajak si kecil berinteraksi langsung dengan berbagai satwa lucu sambil belajar membangun keberanian, kepedulian, dan rasa percaya diri sejak dini</p>
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <img src="{{ url('assets') }}/animal/bg-farm-facility-2.png"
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
            <div class="container edublink-animated-shape" style="padding-top: 100px;">
                <div class="section-title text-center">
                    <img src="{{ url('assets') }}/animal/farm-gallery-title.png"
                        loading="lazy"
                        alt="show images"
                        class="img-fluid">
                </div>
                <div class="row row--30">
                    <div class="col-lg-12">
                        <div class="course-details-content">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab" aria-controls="all" aria-selected="true">Semua</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pengerat-tab" data-bs-toggle="tab" data-bs-target="#pengerat" type="button" role="tab" aria-controls="pengerat" aria-selected="false">Hewan Pengerat</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="mamalia-tab" data-bs-toggle="tab" data-bs-target="#mamalia" type="button" role="tab" aria-controls="mamalia" aria-selected="false">Mamalia</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="burung-tab" data-bs-toggle="tab" data-bs-target="#burung" type="button" role="tab" aria-controls="burung" aria-selected="false">Burung & Unggas</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="reptil-tab" data-bs-toggle="tab" data-bs-target="#reptil" type="button" role="tab" aria-controls="reptil" aria-selected="false">Reptil</button>
                                </li>
                                <!-- <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="ikan-tab" data-bs-toggle="tab" data-bs-target="#ikan" type="button" role="tab" aria-controls="ikan" aria-selected="false">Ikan</button>
                                </li> -->
                            </ul>

                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                                    <div class="course-tab-content">
                                        <div class="course-all row">
                                            @foreach ($data as $key => $value)
                                                <!-- Start Instructor Grid  -->
                                                <div class="col-6 col-md-4 col-lg-3 mb-3">
                                                    <div class="edu-team-grid">
                                                        <div class="animal-card">
                                                            <div class="thumbnail-wrap">
                                                                <div class="thumbnail-animal" style="max-height: 200px; overflow: hidden; margin-bottom: 0px;">
                                                                    <a href="{{url('/farm')}}/{{ $value->animal_code}}">
                                                                        <img src="{{url('assets')}}/animal/{{ $value->animal_img }}"
                                                                            loading="lazy"
                                                                            alt="{{ $value->animal_name }}"
                                                                            style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px;">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="content">
                                                                <h6 class="animal-name" style="color: #336d15;">{{ $value->animal_name }}</h6>
                                                                <div class="read-more-btn w-100 text-center">
                                                                    <a href="{{url('/farm')}}/{{ $value->animal_code}}" class="edu-btn btn-small btn-secondary px-5" style="border-radius: 30px; background-color: #336d15; color: white; height: 30px; line-height: 30px;">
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
                                <div class="tab-pane fade" id="pengerat" role="tabpanel" aria-labelledby="pengerat-tab">
                                    <div class="course-tab-content">
                                        <div class="course-pengerat row">
                                            @foreach ($data_pengerat as $key => $value_pengerat)
                                                <!-- Start Instructor Grid  -->
                                                <div class="col-6 col-md-4 col-lg-3 mb-3">
                                                    <div class="edu-team-grid">
                                                        <div class="animal-card">
                                                            <div class="thumbnail-wrap">
                                                                <div class="thumbnail-animal" style="max-height: 200px; overflow: hidden; margin-bottom: 0px;">
                                                                    <a href="{{url('/farm')}}/{{ $value_pengerat->animal_code}}">
                                                                        <img src="{{url('assets')}}/animal/{{ $value_pengerat->animal_img }}"
                                                                            loading="lazy"
                                                                            alt="{{ $value_pengerat->animal_name }}"
                                                                            style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px;">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="content">
                                                                <h6 class="animal-name" style="color: #336d15;">{{ $value_pengerat->animal_name }}</h6>
                                                                <div class="read-more-btn w-100 text-center">
                                                                    <a href="{{url('/farm')}}/{{ $value_pengerat->animal_code}}" class="edu-btn btn-small btn-secondary px-5" style="border-radius: 30px; background-color: #336d15; color: white; height: 30px; line-height: 30px;">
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
                                <div class="tab-pane fade" id="mamalia" role="tabpanel" aria-labelledby="mamalia-tab">
                                    <div class="course-tab-content">
                                        <div class="course-mamalia row">
                                            @foreach ($data_mamalia as $key => $value_mamalia)
                                                <!-- Start Instructor Grid  -->
                                                <div class="col-6 col-md-4 col-lg-3 mb-3">
                                                    <div class="edu-team-grid">
                                                        <div class="animal-card">
                                                            <div class="thumbnail-wrap">
                                                                <div class="thumbnail-animal" style="max-height: 200px; overflow: hidden; margin-bottom: 0px;">
                                                                    <a href="{{url('/farm')}}/{{ $value_mamalia->animal_code}}">
                                                                        <img src="{{url('assets')}}/animal/{{ $value_mamalia->animal_img }}"
                                                                            loading="lazy"
                                                                            alt="{{ $value_mamalia->animal_name }}"
                                                                            style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px;">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="content">
                                                                <h6 class="animal-name" style="color: #336d15;">{{ $value_mamalia->animal_name }}</h6>
                                                                <div class="read-more-btn w-100 text-center">
                                                                    <a href="{{url('/farm')}}/{{ $value_mamalia->animal_code}}" class="edu-btn btn-small btn-secondary px-5" style="border-radius: 30px; background-color: #336d15; color: white; height: 30px; line-height: 30px;">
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
                                <div class="tab-pane fade" id="burung" role="tabpanel" aria-labelledby="burung-tab">
                                    <div class="course-tab-content">
                                        <div class="course-burung row">
                                            @foreach ($data_burung as $key => $value_burung)
                                                <!-- Start Instructor Grid  -->
                                                <div class="col-6 col-md-4 col-lg-3 mb-3">
                                                    <div class="edu-team-grid">
                                                        <div class="animal-card">
                                                            <div class="thumbnail-wrap">
                                                                <div class="thumbnail-animal" style="max-height: 200px; overflow: hidden; margin-bottom: 0px;">
                                                                    <a href="{{url('/farm')}}/{{ $value_burung->animal_code}}">
                                                                        <img src="{{url('assets')}}/animal/{{ $value_burung->animal_img }}"
                                                                            loading="lazy"
                                                                            alt="{{ $value_burung->animal_name }}"
                                                                            style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px;">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="content">
                                                                <h6 class="animal-name" style="color: #336d15;">{{ $value_burung->animal_name }}</h6>
                                                                <div class="read-more-btn w-100 text-center">
                                                                    <a href="{{url('/farm')}}/{{ $value_burung->animal_code}}" class="edu-btn btn-small btn-secondary px-5" style="border-radius: 30px; background-color: #336d15; color: white; height: 30px; line-height: 30px;">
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
                                <div class="tab-pane fade" id="reptil" role="tabpanel" aria-labelledby="reptil-tab">
                                    <div class="course-tab-content">
                                        <div class="course-reptil row">
                                            @foreach ($data_reptil as $key => $value_reptil)
                                                <!-- Start Instructor Grid  -->
                                                <div class="col-6 col-md-4 col-lg-3 mb-3">
                                                    <div class="edu-team-grid">
                                                        <div class="animal-card">
                                                            <div class="thumbnail-wrap">
                                                                <div class="thumbnail-animal" style="max-height: 200px; overflow: hidden; margin-bottom: 0px;">
                                                                    <a href="{{url('/farm')}}/{{ $value_reptil->animal_code}}">
                                                                        <img src="{{url('assets')}}/animal/{{ $value_reptil->animal_img }}"
                                                                            loading="lazy"
                                                                            alt="{{ $value_reptil->animal_name }}"
                                                                            style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px;">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="content">
                                                                <h6 class="animal-name" style="color: #336d15;">{{ $value_reptil->animal_name }}</h6>
                                                                <div class="read-more-btn w-100 text-center">
                                                                    <a href="{{url('/farm')}}/{{ $value_reptil->animal_code}}" class="edu-btn btn-small btn-secondary px-5" style="border-radius: 30px; background-color: #336d15; color: white; height: 30px; line-height: 30px;">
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

    </div>
    <!--=====================================-->
    <!--=      Farm Show Area Start    =-->
    <!--=====================================-->
    <!-- Start Farm Show Area  -->
    <div class="edu-about-area gap-bottom-equal about-style-4 online-art-about" style="padding-top: 50px;">
        <div class="container">
            <div class="section-title section-center sal-animate" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                <img src="{{ url('assets') }}/animal/farm-operational-title.png"
                alt="show images"
                class="img-fluid">
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="background: url('{{ url('assets') }}/animal/bg-farm-hours.png') center/contain no-repeat; box-shadow: none!important;">
                        <div class="card-body d-flex flex-column justify-content-between align-items-center text-center text-white" style="min-height: 100%; padding-top: 10%; padding-bottom: 5%;">

                            <h5 class="mt-5 text-white">
                                Jam Operasional<br>
                                HomPim Farm
                            </h5>
                            <div>
                                <h3 class="mb-3 text-white">
                                    Weekday<br>
                                    10.00 - 21.00
                                </h3>
                                <h3 class="mb-5 text-white">
                                    Weekday<br>
                                    10.00 - 21.00
                                </h3>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="box-shadow: none!important;">
                        <div class="card-body"
                            style="
                                background-image:url('{{ url('assets') }}/animal/bg-farm-show-hours.png');
                                background-repeat:no-repeat;
                                background-size:contain;
                                background-position:center;
                                width: 100% 100%;
                                height:411px;
                            ">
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