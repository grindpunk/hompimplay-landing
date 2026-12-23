@extends('layouts.default')

@section('title')
    Wisata Keluarga & Wahana Playground di Bandung | HomPim Play
@endsection

@section('meta_description')
    Tempat wisata di Bandung, taman hiburan dengan aneka permainan seru: playground, dsb. HomPim Play, Pusat Wahana Keluarga untuk bermain anak & dewasa.
@endsection

@section('meta_keywords')
    wisata bandung, wisata di bandung, wisata keluarga bandung, wisata keluarga di bandung, tempat wisata di bandung, objek wisata di bandung, taman bermain, wahana bermain, wahana permainan, taman hiburan, wisata anak bandung, wisata anak di bandung, tempat bermain anak, tempat bermain anak di bandung, tempat main anak bandung, playground bandung, playground terbesar bandung
@endsection

@section('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style type="text/css">
        html,
        body,
        body * {
            font-family: 'Nunito', sans-serif !important;
        }
        
        /* ===================== */
        /* BASE GLOBAL           */
        /* ===================== */
        #main-wrapper {
            background-image: none !important;
            background-color: white;
        }

        /* ===================== */
        /* TYPOGRAPHY & COLORS   */
        /* ===================== */

        .facility-title {
            font-weight: 800;
        }

        .facility-desc {
            font-weight: 600;
        }

        #btn-login{
            font-weight: 700!important;
        }

        /* ===================== */
        /* UTILITIES             */
        /* ===================== */

        .mobile-only {
            display: none;
        }

        .desktop-only {
            display: block;
        }

        /* ===================== */
        /* HEADER                */
        /* ===================== */

        .header-photography .header-mainmenu.edu-sticky .mainmenu-nav .mainmenu > li > a {
            color: white !important;
        }

        .header-photography .header-mainmenu.edu-sticky .mainmenu-nav .mainmenu > li > a:hover {
            color: var(--color-primary) !important;
        }

        .header-photography .header-mainmenu.edu-sticky .mainmenu-nav .mainmenu > li > a.active {
            color: var(--color-primary) !important;
        }

        /* ===================== */
        /* IMAGES                */
        /* ===================== */

        .facility-img {
            content: url("{{ url('assets') }}/home/facility-bar.png");
        }

        /* ===================== */
        /* HERO                  */
        /* ===================== */

        .hero-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hero-banner {
            overflow: visible;
        }

        .swiper-wrapper .swiper-slide{
            padding: 0;
        }

        .hero-banner .swiper {
            position: relative;
        }

        .swiper-slide-controls {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 20;

            width: 50px;
            height: 50px;

            display: flex;
            justify-content: center;
            align-items: center;

            cursor: pointer;

            background: rgba(0, 0, 0, 0.4);
            color: #fff;
            border-radius: 50%;

            /* Animasi */
            transition: all 0.3s ease;
        }

        .swiper-slide-controls:hover {
            background-color: #a0d033;
            color: #fff;
            transform: translateY(-50%) scale(1.1);
        }

        .swiper-slide-controls i {
            font-size: 24px;
            transition: transform 0.3s ease;
        }

        .slide-prev {
            left: 20px;
        }

        .slide-next {
            right: 20px;
        }
        
        .hero-overlay {
            position: absolute;
            bottom: -40px;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10;
        }

        /* ===================== */
        /* CARDS                 */
        /* ===================== */

        .card {
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }

        /* ===================== */
        /* THUMBNAIL INTERACTIVE */
        /* ===================== */

        .thumbnail-img {
            position: relative;
            width: 100%;
            overflow: hidden;
            border-radius: 10px;
        }

        .bg-image {
            width: 100%;
            display: block;
            border-radius: 10px;
        }

        .overlay {
            position: absolute;
            inset: 0;
            height: 98.5%;
            background: rgba(0,0,0,0.6);
            transition: background 0.4s ease;
            border-radius: 10px;
        }

        .sub-logo {
            position: relative;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            transition: transform 0.4s ease;
        }

        .mascot {
            position: absolute;
            bottom: 5%;
            left: 50%;
            transform: translateX(-50%);
            transition: transform 0.5s ease, opacity 0.5s ease;
        }

        .btn-detail {
            position: absolute;
            bottom: 5%;
            left: 30%;
            transform: translateY(120%);
            opacity: 0;
            transition: all 0.5s ease;
            padding: 12px 24px;
            border: none;
            border-radius: 30px;
            background: white;
            color: #000;
            font-weight: bold;
            z-index: 3;
        }

        .thumbnail-img:hover .overlay {
            background: rgba(0,0,0,0);
        }

        .thumbnail-img:hover .sub-logo {
            transform: translate(-50%, -30px) scale(0.6);
        }

        .thumbnail-img:hover .mascot {
            transform: translate(-50%, 120%);
            opacity: 0;
        }

        .thumbnail-img:hover .btn-detail {
            opacity: 1;
            transform: translateY(0);
        }

        /* ===================== */
        /* BUTTON STATES         */
        /* ===================== */

        .ticket:hover,
        .button-google:hover,
        .button-akun:hover,
        #map-hompim:hover {
            transform: scale(1.1);
            transition: 0.2s;
        }

        /* ===================== */
        /* LAYOUT SECTIONS       */
        /* ===================== */

        #cont-ticket {
            padding-top: 100px;
        }

        #home-gokart,
        #home-pool {
            margin-left: -70px;
        }

        #home-resto {
            margin-right: -200px;
            z-index: 1;
        }

        .open-gmaps {
            color: orange;
        }

        .icon-19 {
            display: none;
        }

        /* ===================== */
        /* FACILITY WRAPPERS     */
        /* ===================== */

        .wrapper-blue {
            background: url('assets/home/bg-blue-facility.png') center/cover no-repeat;
            border-radius: 50px;
            margin: 0 10px;
            padding: 30px 0;
            position: relative;
            z-index: 2;
        }

        .wrapper-green {
            background: url('assets/home/bg-green-facility.png') center/cover no-repeat;
            border-radius: 50px;
            margin: -70px 10px 0 10px;
            padding: 30px 0;
            position: relative;
            z-index: 1;
        }

        /* ===================== */
        /* FACILITY GRID         */
        /* ===================== */

        .facility-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(140px, 320px));
            justify-content: center;
            gap: 14px;
        }

        .facility-item {
            display: flex;
            justify-content: center;
            align-items: stretch;
        }

        .facility-item img {
            width: 100%;
            height: auto;
        }

        /* ===================== */
        /* SHOW CARD             */
        /* ===================== */

        .show-card {
            overflow: hidden;
            padding: 30px 20px;
            width: 100%;
            aspect-ratio: 218 / 377;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .show-card:hover {
            transform: translateY(-5px);
        }

        /* ===================== */
        /* CONTENT SHOW          */
        /* ===================== */

        .content-show {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .content-show p {
            min-height: 90px;
            margin-bottom: 20px;
        }

        .thumbnail-wrap {
            margin-top: auto;
        }

        /* ===================== */
        /* LOCATION              */
        /* ===================== */

        .wrapper-location {
            position: relative;
            background-color: #272B96;
            border-radius: 50px;
            padding: 20px 15px;
            margin: 0 50px;
            overflow: hidden;
        }

        .location-image {
            max-width: 100%;
            height: auto;
        }

        .shape-wrapper {
            position: relative;
            width: 90%;
        }

        .shape-image {
            width: 100%;
            display: block;
        }

        .shape-content {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        .map-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            min-height: 172px;
            border-radius: 20px;
            overflow: hidden;
        }

        .map-wrapper iframe {
            width: 100%;
            height: 100%;
            min-height: 172px;
            border: 0;
            display: block;
        }

        /* ===================== */
        /* TEXT RESPONSIVE       */
        /* ===================== */

        .responsive-text {
            font-size: clamp(12px, 2vw, 28px);
            line-height: 1.1;
            margin-bottom: 1px !important;
        }

        /* ===================== */
        /* BASE STATES           */
        /* ===================== */

        .card:hover {
            transform: translateY(-5px);
        }

        /* ===================== */
        /* MEDIA QUERIES         */
        /* ===================== */

        /* ===== ≤575px ===== */
        @media (max-width: 575px) {

            #home-gokart,
            #home-pool {
                margin-left: -130px;
            }

            #img-gokart,
            #img-pool {
                width: 80%;
            }

            #ticket-family,
            #ticket-community,
            #ticket-school {
                width: 70%;
            }

            .rides {
                max-height: 256px;
                display: flex;
                flex-direction: column;
            }

            .text-desc {
                flex: 1;
                overflow-y: auto;
            }

            #testimonial-desktop {
                display: none !important;
            }

            #testimonial-mobile {
                display: block !important;
            }

            h1 {
                font-size: 1.5em;
            }

            #jelajah-desc {
                font-size: 0.7em;
            }

            .facility-title {
                font-size: 1.5em;
                margin-bottom: 10px;
            }

            .facility-desc {
                font-size: 0.7em;
            }

            .show-card {
                padding: 30px 10px;
            }

            .btn-detail {
                padding: 8px 16px;
                font-size: 12px;
                border-radius: 20px;
            }

            .thumbnail-img:hover .btn-detail {
                transform: translate(-25%, 0);
            }
        }

        /* ===== ≤767px ===== */
        @media (max-width: 767px) {

            .desktop-only {
                display: none !important;
            }

            .mobile-only {
                display: block !important;
                width: 100%;
                height: auto;
                object-fit: contain;
            }

            #cont-ticket {
                padding-top: 50px !important;
            }

            .facility-img {
                content: url("{{ url('assets') }}/home/facility-bar-mobile.png");
            }
        }

        /* ===== ≤992px ===== */
        @media (max-width: 992px) {

            #home-resto-large {
                display: block !important;
            }

            #home-resto-mini {
                display: none;
            }

            #logo-footer {
                width: 70%;
            }

            .shape-wrapper {
                width: 100%;
            }

            .shape-content h5 {
                font-size: 16px;
            }

            .shape-content h6 {
                font-size: 14px;
                line-height: 1.6;
            }

            .map-wrapper {
                min-height: 300px;
            }

            #con-text-maps {
                padding: 10px !important;
            }

            #text-maps {
                font-size: 12px;
            }

            .location-image {
                content: url("assets/home/home-location-mobile.png");
                width: 90%;
            }

            .location-pink {
                content: url("assets/home/home-location-pink-mobile.png");
            }
        }

        /* ===== ≥768px ===== */
        @media (min-width: 768px) {

            .wrapper-blue {
                margin: 0 20px;
            }

            .wrapper-green {
                margin: -70px 20px 0 20px;
            }

            .section-title h2 {
                font-size: 26px;
            }

            .facility-grid {
                gap: 20px;
            }

            .facility-item img {
                max-width: 200px;
            }

            #testimonial-desktop {
                display: none !important;
            }

            #testimonial-mobile {
                display: block !important;
            }
        }

        @media only screen and (max-width: 1199px) {
            .hero-banner {
                min-height: 400px!important;
            }
        }

        /* ===== ≥1024px ===== */
        @media (min-width: 1024px) {

            .wrapper-blue {
                margin: 0 50px;
            }

            .wrapper-blue,
            .wrapper-green {
                padding: 30px 50px;
            }

            .wrapper-green {
                margin: -70px 50px 0 50px;
            }

            .section-title h2 {
                font-size: 34px;
            }

            .facility-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 30px;
            }

            .facility-item img {
                max-width: 240px;
            }

            .facility-title {
                font-size: 1.5em;
            }

            .facility-desc {
                font-size: 0.9em;
            }

            #testimonial-desktop {
                display: block !important;
            }

            #testimonial-mobile {
                display: none !important;
            }
        }

        /* ===== ≥1250px ===== */
        @media (min-width: 1250px) {
            .facility-title {
                font-size: 2.0em;
            }

            .facility-desc {
                font-size: 1.2em;
            }
        }

    </style>
@endsection

@section('content')
    <!--=====================================-->
    <!--=       Banner Area Start      		=-->
    <!--=====================================-->
    <div class="hero-banner hero-style-12">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                {{-- <div class="swiper-slide">
                    <video
                        class="hero-video desktop-only"
                        muted
                        loop
                        playsinline
                        autoplay>
                        <source src="{{ url('assets') }}/home/banner-video-hompim-merdeka.mp4" type="video/mp4">
                    </video>

                    <img
                        class="hero-image mobile-only"
                        src="{{ url('assets') }}/home/banner-mobile-hompim-merdeka.webp"
                        alt="Hompim Merdeka">
                </div> --}}

                <div class="swiper-slide">
                    <video
                        class="hero-video desktop-only"
                        muted
                        loop
                        playsinline
                        autoplay>
                        <source src="{{ url('assets') }}/home/banner-video-hompimplay.mp4" type="video/mp4">
                    </video>

                    <img
                        class="hero-image mobile-only"
                        src="{{ url('assets') }}/home/banner-mobile-hompimplay.webp"
                        alt="HomPim Play">
                </div>

                <div class="swiper-slide">
                    <video
                        class="hero-video desktop-only"
                        muted
                        loop
                        playsinline
                        autoplay>
                        <source src="{{ url('assets') }}/home/banner-video-hompimfarm.mp4" type="video/mp4">
                    </video>

                    <img
                        class="hero-image mobile-only"
                        src="{{ url('assets') }}/home/banner-mobile-hompimjungle.webp"
                        alt="HomPim Outdoor">
                </div>

                <div class="swiper-slide">
                    <video
                        class="hero-video desktop-only"
                        muted
                        loop
                        playsinline
                        autoplay>
                        <source src="{{ url('assets') }}/home/banner-video-hompim-indoor.mp4" type="video/mp4">
                    </video>

                    <img
                        class="hero-image mobile-only"
                        src="{{ url('assets') }}/home/banner-mobile-hompim-indoor.webp"
                        alt="HomPim Indoor">
                </div>

                <div class="swiper-slide">
                    <video
                        class="hero-video desktop-only"
                        muted
                        loop
                        playsinline
                        autoplay>
                        <source src="{{ url('assets') }}/home/banner-video-hompimisland.mp4" type="video/mp4">
                    </video>

                    <img
                        class="hero-image mobile-only"
                        src="{{ url('assets') }}/home/banner-mobile-hompimisland.webp"
                        alt="HomPim Island">
                </div>
            </div>
            <div class="swiper-slide-controls slide-prev">
                <i class="icon-west"></i>
            </div>
            <div class="swiper-slide-controls slide-next">
                <i class="icon-east"></i>
            </div>
        </div>

        <!-- OVERLAY IMAGE -->
        <div class="hero-overlay">
            <img class="facility-img" src="{{ url('assets') }}/home/facility-bar.png" alt="overlay">
        </div>

    </div>
    <!--=====================================-->
    <!--=       About Area Start      		=-->
    <!--=====================================-->
    <div class="container edublink-animated-shape" id="cont-ticket">
        <div class="row g-5 justify-content-center">

            <div class="col-12 col-lg-5 col-md-6">
                <div class="content row p-4"
                    style="background-image: url('assets/home/online-ticket.png'); background-repeat: no-repeat; background-size: 100% 100%; border-radius: 20px;">
                    <!-- TEXT -->
                    <div class="col-lg-12 col-12 d-flex flex-column justify-content-center">
                        <h2 style="color: white;">Beli Tiket<br> Online</h2>
                    </div>
                    <!-- BUTTON -->
                    <div class="col-lg-12 col-12 d-flex align-items-end justify-content-center">
                        <span style="color: white;">Pembelian Tiket Online Akan Segera Hadir</span>
                        <div class="read-more-btn w-100 text-end">
                            <a href="{{ url('/ticket') }}" class="edu-btn btn-small btn-secondary px-5" style="border-radius: 30px; background-color: white; color: #555;">
                                Coming Soon
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5 col-md-6">
                <div class="content row p-4"
                    style="background-image: url('assets/home/reserve-ticket.png'); background-repeat: no-repeat; background-size: 100% 100%; border-radius: 20px;">
                    <!-- TEXT -->
                    <div class="col-lg-12 col-12 d-flex flex-column justify-content-center">
                        <h2 style="color: white;">Reservasi<br> Group</h2>
                    </div>
                    <!-- BUTTON -->
                    <div class="col-lg-12 col-12 d-flex align-items-end justify-content-center">
                        <span style="color: white;">Aktivasi Kegiatan Edu Trip, Outbond, & Fam-Gath</span>
                        <div class="read-more-btn w-100 text-end">
                            <a href="https://wa.me/6281111110724?text=Halo%20Kak,%20sebelum%20mengajukan%20pertanyaan,%20mohon%20informasikan%20sebagai%20berikut%20ya%3A%0A%0ANama%3A%20%0ANomor%20WhatsApp%3A%20%0AKota%20Asal%3A%20%0A%2ANama%20Instansi%3A%20%0ATanggal%20Kunjungan%3A%20%0AJumlah%20Pax%3A%20%0A%0ATerima%20kasih" target="_blank" rel="noopener noreferrer" class="edu-btn btn-small btn-secondary px-5" style="border-radius: 30px; background-color: white; color: #555;">
                                Hubungi Kami
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!--=====================================-->
    <!--=       Course Area Start      	=-->
    <!--=====================================-->
    <div class="home-photography-course edu-course-area" style="padding-top: 50px;">
        <div class="wrapper-blue">
            <div class="container edublink-animated-shape">

                <div class="section-title text-start">
                    <h2 class="text-white" style="font-weight: 900;">JELAJAHI KESERUAN<br> TANPA BATAS</h2>
                </div>

                <div class="facility-grid">
                    <div class="facility-item">
                        <a href="{{url('/park')}}" class="show-card" style="background-image: url('assets/home/outdoor-facility.png');
                            background-repeat: no-repeat;
                            background-position: center;
                            background-size: 100% 100%;">
                            <div class="content-show">
                                <h3 class="title text-center facility-title" style="line-height: 1.0em; color: #3b5900;">Petualangan<br> Seru di Alam<br> Terbuka</h3>
                                <p class="text-center facility-desc" style="line-height: 1.0em; font-weight: 600; color: #3b5900;">Lewat eksplorasi alam yang menyenangkan, anak-anak tumbuh lebih percaya diri dan penasaran terhadap dunia di sekitar mereka tanpa harus dipaksa belajar.</p>
                            </div>
                        </a>
                    </div>

                    <div class="facility-item">
                        <a href="{{ url('/jungle') }}" class="show-card" style="background-image: url('assets/home/interactive-facility.png');
                            background-repeat: no-repeat;
                            background-position: center;
                            background-size: 100% 100%;">
                            <div class="content-show">
                                <h3 class="title text-center facility-title" style="line-height: 1.0em; color: #95440c;">Dunia<br> Bermain Interaktif</h3>
                                <p class="text-center facility-desc" style="line-height: 1.0em; font-weight: 600; color: #95440c;">Mulai dari permainan interaktif hingga aktivitas kreatif, setiap sudut indoor playground dirancang untuk menghadirkan keseruan sambil belajar.</p>
                            </div>
                        </a>
                    </div>

                    <div class="facility-item">
                        <a href="{{ url('/island') }}" class="show-card" style="background-image: url('assets/home/pool-facility.png');
                            background-repeat: no-repeat;
                            background-position: center;
                            background-size: 100% 100%;">
                            <div class="content-show">
                                <h3 class="title text-center facility-title" style="line-height: 1.0em; color: #262c94;">Dunia Air<br> Penuh<br> Keceriaan</h3>
                                <p class="text-center facility-desc" style="line-height: 1.0em; font-weight: 600; color: #262c94;">Nikmati momen bermain air penuh tawa bersama keluarga lewat berbagai wahana interaktif yang menyegarkan dan menyenangkan.</p>
                            </div>
                        </a>
                    </div>

                    <div class="facility-item">
                        <a href="{{ url('/restaurant') }}" class="show-card" style="background-image: url('assets/home/food-facility.png');
                            background-repeat: no-repeat;
                            background-position: center;
                            background-size: 100% 100%;">
                            <div class="content-show">
                                <h3 class="title text-center facility-title" style="line-height: 1.0em; color: #891253;">5 Area<br> Resto dan<br> Food Court</h3>
                                <p class="text-center facility-desc" style="line-height: 1.0em; color: #891253;">Mulai dari hidangan nusantara, comfort food, hingga menu favorit anak, semuanya bisa dinikmati sambil beristirahat dan menikmati waktu bersama keluarga.</p>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>
        <div class="wrapper-green">
            <div class="container edublink-animated-shape">
                <div class="row g-3" style="margin-top: 50px;">
                    <div class="col-6 col-md-5">
                        <div class="section-title section-left" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                            <h1 class="text-white" style="font-weight: 900;">JELAJAHI<br> DUNIA<br> HOMPIMPLAY</h1>
                        </div>
                    </div>

                    <div class="col-6 col-md-7">
                        <div class="section-title section-left" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                            <h3 class="title text-md-end text-end" id="jelajah-desc" style="color: white;">
                                Temukan beragam aktivitas seru di<br> luar lintasan, mulai dari tantangan<br> ketinggian, taman bermain air,<br> hingga edukasi satwa
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <!-- Start Farm Grid  -->
                    <div class="col-6 col-md-6 col-lg-4" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-team-grid team-style-1">
                            <div class="inner">
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail-img">
                                        <a href="{{url('/farm')}}">
                                            <img src="{{url('assets')}}/home/home-hompimfarm.webp" alt="team images" class="bg-image">
                                            <div class="overlay">
                                                <img src="{{url('assets')}}/home/hompimfarm-logo.png" alt="Hompim Farm" class="sub-logo" style="width: 50%;">
                                                <img src="{{url('assets')}}/home/hompimfarm-mascot.png" alt="Mascot" class="mascot" style="width: 40%;">
                                            </div>
                                            <a href="{{url('/farm')}}" class="btn-detail btn-small btn-primary px-5">
                                                Selengkapnya
                                            </a>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Farm Grid  -->
                    <!-- Start Kart Grid  -->
                    <div class="col-6 col-md-6 col-lg-4" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-team-grid team-style-1">
                            <div class="inner">
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail-img">
                                        <a href="{{url('/park/hompim-dash')}}">
                                            <img src="{{url('assets')}}/home/home-hompimkart.webp" alt="team images" class="bg-image">
                                            <div class="overlay">
                                                <img src="{{url('assets')}}/home/hompimkart-logo.png" alt="Hompim Kart" class="sub-logo" style="width: 50%;">
                                                <img src="{{url('assets')}}/home/hompimkart-mascot.png" alt="Mascot" class="mascot" style="width: 45%;">
                                            </div>
                                            <a href="{{url('/park/hompim-dash')}}" class="btn-detail btn-small btn-primary px-5">
                                                Selengkapnya
                                            </a>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Kart Grid  -->
                    <!-- Start Jungle Grid  -->
                    <div class="col-6 col-md-6 col-lg-4" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-team-grid team-style-1">
                            <div class="inner">
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail-img">
                                        <a href="{{url('/jungle')}}">
                                            <img src="{{url('assets')}}/home/home-hompimjungle.webp" alt="team images" class="bg-image">
                                            <div class="overlay">
                                                <img src="{{url('assets')}}/home/hompimjungle-logo.png" alt="Hompim Jungle" class="sub-logo" style="width: 50%;">
                                                <img src="{{url('assets')}}/home/hompimjungle-mascot.png" alt="Mascot" class="mascot" style="width: 40%;">
                                            </div>
                                            <a href="{{url('/jungle')}}" class="btn-detail btn-small btn-primary px-5">
                                                Selengkapnya
                                            </a>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Jungle Grid  -->
                    <!-- Start Planet Grid  -->
                    <div class="col-6 col-md-6 col-lg-4" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-team-grid team-style-1">
                            <div class="inner">
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail-img">
                                        <a href="{{url('/planet')}}">
                                            <img src="{{url('assets')}}/home/home-hompimplanet.webp" alt="team images" class="bg-image">
                                            <div class="overlay">
                                                <img src="{{url('assets')}}/home/hompimplanet-logo.png" alt="Hompim Planet" class="sub-logo" style="width: 50%;">
                                                <img src="{{url('assets')}}/home/hompimplanet-mascot.png" alt="Mascot" class="mascot" style="width: 60%;">
                                            </div>
                                            <a href="{{url('/planet')}}" class="btn-detail btn-small btn-primary px-5">
                                                Selengkapnya
                                            </a>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Planet Grid  -->
                    <!-- Start Island Grid  -->
                    <div class="col-6 col-md-6 col-lg-4" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-team-grid team-style-1">
                            <div class="inner">
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail-img">
                                        <a href="{{url('/island')}}">
                                            <img src="{{url('assets')}}/home/home-hompimisland.webp" alt="team images" class="bg-image">
                                            <div class="overlay">
                                                <img src="{{url('assets')}}/home/hompimisland-logo.png" alt="Hompim Island" class="sub-logo" style="width: 50%;">
                                                <img src="{{url('assets')}}/home/hompimisland-mascot.png" alt="Mascot" class="mascot" style="width: 40%;">
                                            </div>
                                            <a href="{{url('/island')}}" class="btn-detail btn-small btn-primary px-5">
                                                Selengkapnya
                                            </a>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Island Grid  -->
                    <!-- Start City Grid  -->
                    <div class="col-6 col-md-6 col-lg-4" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-team-grid team-style-1">
                            <div class="inner">
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail-img">
                                        <a href="{{url('/city')}}">
                                            <img src="{{url('assets')}}/home/home-hompimcity.webp" alt="team images" class="bg-image">
                                            <div class="overlay">
                                                <img src="{{url('assets')}}/home/hompimcity-logo.png" alt="Hompim City" class="sub-logo" style="width: 50%;">
                                                <img src="{{url('assets')}}/home/hompimcity-mascot.png" alt="Mascot" class="mascot" style="width: 70%;">
                                            </div>
                                            <a href="{{url('/city')}}" class="btn-detail btn-small btn-primary px-5">
                                                Selengkapnya
                                            </a>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End City Grid  -->
                </div>
            </div>
        </div>
    </div>
    <!--=====================================-->
    <!--=          Brand Area Start         =-->
    <!--=====================================-->
    <!-- Start Brand Area  -->
    <div class="edu-brand-area brand-area-1 gap-top-equal" style="padding-top: 0px;">
        <div class="container py-4">
            <div class="row align-items-center mb-4 text-center text-md-start">
                <div class="col-12 col-md-6 mb-3 mb-md-0 d-flex justify-content-center">
                    <h2 class="title" style="color: #272B96; font-weight: 900;">
                        CERITA SERU<br> DARI HOMPIM BUDDIES
                    </h2>
                </div>
                <div class="col-12 col-md-6 text-center">
                    <img src="{{url('assets')}}/home/google-review-value.png"
                        class="img-fluid"
                        alt="Thumb"
                        loading="lazy">
                </div>
            </div>
            <div class="container" id="testimonial-desktop" style="padding: 0px 50px;">
                <div class="row g-4 justify-content-center">
                    <div class="col-12 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body" style="background-color: #272B96; border-radius: 20px; padding: 20px 30px;">
                                <!-- HEADER (Foto + Nama + Rating sejajar) -->
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <!-- Kiri: Foto + Nama -->
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <img src="https://lh3.googleusercontent.com/a-/ALV-UjWzwrZ386xk3KHAi8hSkqlSkNZBiNL8E54inYwhqKW1anNsck_I=w90-h90-p-rp-mo-br100" 
                                        class="rounded-circle me-2" 
                                        width="40" height="40" alt="user">
                                        <h3 class="mb-0 text-white">Amalia</h3>
                                        <img src="assets/home/home-5star.png" alt="rating" style="height:16px;">
                                    </div>
                                </div>
                                <!-- Review Text -->
                                <p class="text-white small mb-0">
                                    Ini serius seru banget! Anak saya sampe ga mau pulang. 
                                    Ga cukup 1 hari kalau main ke sini, kebanyakan area bermainnya 😭😭. 
                                    Ini ortunya jg bisa main, wah juara! 
                                    Petugasnya juga ramah dan helpful banget 🌟🌟🌟🌟🌟
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body" style="background-color: #272B96; border-radius: 20px; padding: 20px 30px;">
                                <!-- HEADER (Foto + Nama + Rating sejajar) -->
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <!-- Kiri: Foto + Nama -->
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <img src="https://lh3.googleusercontent.com/a-/ALV-UjVtWekOB_72z9KKAuwPjLs90EQIRmSY2il3ANNBmNG8yH8BXG8=w90-h90-p-rp-mo-br100" 
                                        class="rounded-circle me-2" 
                                        width="40" height="40" alt="user">
                                    <h3 class="mb-0 text-white">Anggi Komarawati</h3>
                                        <img src="assets/home/home-5star.png" alt="rating" style="height:16px;">
                                    </div>
                                </div>
                                <!-- Review Text -->
                                <p class="text-white small mb-0">
                                    Tempat bermain untuk anak yang komplit, seru, menyenangkan, ramah anak, bersih, nyaman, pegawainya ramah. 
                                    Pokonya ga akan menyesal, saran mending ambil tiket terusan plus renang, jadi sorenya bisa renang. 
                                    Worth it dengan harga segitu 
                                    Pas lagi kesini sedang ga rame jadi nyaman bangetz 
                                    Di Playground dalam, ada kegiatan menggambar dan joged bersama anak2. dipandu icon hompimplay 
                                    Seruuu❤️
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body" style="background-color: #272B96; border-radius: 20px; padding: 20px 30px;">
                                <!-- HEADER (Foto + Nama + Rating sejajar) -->
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <!-- Kiri: Foto + Nama -->
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <img src="https://lh3.googleusercontent.com/a-/ALV-UjV9olnfAecApYwR5VFsrhelExh9JA5rMPZf3fs3DeVQdYG8MbuF_Q=w90-h90-p-rp-mo-ba4-br100" 
                                        class="rounded-circle me-2" 
                                        width="40" height="40" alt="user">
                                    <h3 class="mb-0 text-white">Ratih Wulan</h3>
                                        <img src="assets/home/home-5star.png" alt="rating" style="height:16px;">
                                    </div>
                                </div>
                                <!-- Review Text -->
                                <p class="text-white small mb-0">
                                    Sungguh pengalaman yang menyenangkan di Hompimplay. 
                                    Kami datang sekitar jam 10 pagi dan pulang sebagai pengunjung terakhir 😱 selain wahana yang menyenangkan, 
                                    kakak²nya juga bikin anak² betah, mereka cerita kalo kakak²nya baik² semuaaaaaaa jadi berasa kaya nitipin ke daycare 😅. 
                                    Semoga naik gaji ya kakak² 💪 
                                    Fasilitasnya premium semua, lift lancar walau antri sedikit, toilet bersih dan ada di setiap lantai, 
                                    musholanya bersih dengan karpetnya yang empuk dan mukenanya yang mewah (gue curiga bahannya silk nih), 
                                    parkir pun flat loh! Seharian cuma 10 ribu sajaa. Sukses selalu yaa, salam dari pengunjung Cigadung! 🥰
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body" style="background-color: #272B96; border-radius: 20px; padding: 20px 30px;">
                                <!-- HEADER (Foto + Nama + Rating sejajar) -->
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <!-- Kiri: Foto + Nama -->
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <img src="https://lh3.googleusercontent.com/a-/ALV-UjUnSDymBCfjSg-J6QatIQ2HO2UriB-SXM5aTAIi6tvE7YYIobfTWQ=w90-h90-p-rp-mo-ba12-br100" 
                                        class="rounded-circle me-2" 
                                        width="40" height="40" alt="user">
                                    <h3 class="mb-0 text-white">Desi Natalia</h3>
                                        <img src="assets/home/home-5star.png" alt="rating" style="height:16px;">
                                    </div>
                                </div>
                                <!-- Review Text -->
                                <p class="text-white small mb-0">
                                    Lagi nyari restoran Merambah Rasa ternyata ada di dalam sini, 
                                    sekalian seh bocil main, ada gokart, flying fox, wall climbing, playground, 
                                    tapi paling seneng ke mini zoonya karena semua hewannya boleh dipegang (ada yang dengan pengawasan petugas ya) ada capibara, 
                                    rakun, prairie dog, dan masih banyak, tempat cuci tangan juga disediakan, 
                                    tempatnya unik karena kalau mau akses harus naik ke atas dan kalau lagi rame nunggu liftnya lama, 
                                    akan lebih bagus kalau pengunjung disediakan ram untuk naik jadi tidak numpuk nunggu lift, 
                                    parkir jg agak susah kalau sedang ramai sekali, ada water park juga tapi belum coba, keren
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="testimonial-area-4" id="testimonial-mobile" style="padding: 0px;">
                <div class="container">
                    <div class="programming-testimonial-activation swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="testimonial-slide testimonial-style-2">
                                    <div class="card-body" style="background-color: #272B96; border-radius: 20px; padding: 20px 30px;">
                                        <!-- HEADER (Foto + Nama + Rating sejajar) -->
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                            <!-- Kiri: Foto + Nama -->
                                            <div class="d-flex align-items-center flex-wrap gap-2">
                                                <img src="https://lh3.googleusercontent.com/a-/ALV-UjUKW9fEtVcmpLJmfrY7RHj7MVcaEXpmY6vO-Jjnlo7CZEwZKYmD=w90-h90-p-rp-mo-br100" 
                                                class="rounded-circle me-2" 
                                                width="40" height="40" alt="user">
                                                <h3 class="mb-0 text-white">Amalia</h3>
                                                <img src="assets/home/home-5star.png" alt="rating" style="height:16px;">
                                            </div>
                                        </div>
                                        <!-- Review Text -->
                                        <p class="text-white small mb-0">
                                            Ini serius seru banget! Anak saya sampe ga mau pulang. 
                                            Ga cukup 1 hari kalau main ke sini, kebanyakan area bermainnya 😭😭. 
                                            Ini ortunya jg bisa main, wah juara! 
                                            Petugasnya juga ramah dan helpful banget 🌟🌟🌟🌟🌟
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="testimonial-slide testimonial-style-2">
                                    <div class="card-body" style="background-color: #272B96; border-radius: 20px; padding: 20px 30px;">
                                        <!-- HEADER (Foto + Nama + Rating sejajar) -->
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                            <!-- Kiri: Foto + Nama -->
                                            <div class="d-flex align-items-center flex-wrap gap-2">
                                                <img src="https://lh3.googleusercontent.com/a-/ALV-UjVtWekOB_72z9KKAuwPjLs90EQIRmSY2il3ANNBmNG8yH8BXG8=w90-h90-p-rp-mo-br100" 
                                                class="rounded-circle me-2" 
                                                width="40" height="40" alt="user">
                                            <h3 class="mb-0 text-white">Anggi Komarawati</h3>
                                                <img src="assets/home/home-5star.png" alt="rating" style="height:16px;">
                                            </div>
                                        </div>
                                        <!-- Review Text -->
                                        <p class="text-white small mb-0">
                                            Tempat bermain untuk anak yang komplit, seru, menyenangkan, ramah anak, bersih, nyaman, pegawainya ramah. 
                                            Pokonya ga akan menyesal, saran mending ambil tiket terusan plus renang, jadi sorenya bisa renang. 
                                            Worth it dengan harga segitu 
                                            Pas lagi kesini sedang ga rame jadi nyaman bangetz 
                                            Di Playground dalam, ada kegiatan menggambar dan joged bersama anak2. dipandu icon hompimplay 
                                            Seruuu❤️
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="testimonial-slide testimonial-style-2">
                                    <div class="card-body" style="background-color: #272B96; border-radius: 20px; padding: 20px 30px;">
                                        <!-- HEADER (Foto + Nama + Rating sejajar) -->
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                            <!-- Kiri: Foto + Nama -->
                                            <div class="d-flex align-items-center flex-wrap gap-2">
                                                <img src="https://lh3.googleusercontent.com/a-/ALV-UjV9olnfAecApYwR5VFsrhelExh9JA5rMPZf3fs3DeVQdYG8MbuF_Q=w90-h90-p-rp-mo-ba4-br100" 
                                                class="rounded-circle me-2" 
                                                width="40" height="40" alt="user">
                                            <h3 class="mb-0 text-white">Ratih Wulan</h3>
                                                <img src="assets/home/home-5star.png" alt="rating" style="height:16px;">
                                            </div>
                                        </div>
                                        <!-- Review Text -->
                                        <p class="text-white small mb-0">
                                            Sungguh pengalaman yang menyenangkan di Hompimplay. 
                                            Kami datang sekitar jam 10 pagi dan pulang sebagai pengunjung terakhir 😱 selain wahana yang menyenangkan, 
                                            kakak²nya juga bikin anak² betah, mereka cerita kalo kakak²nya baik² semuaaaaaaa jadi berasa kaya nitipin ke daycare 😅. 
                                            Semoga naik gaji ya kakak² 💪 
                                            Fasilitasnya premium semua, lift lancar walau antri sedikit, toilet bersih dan ada di setiap lantai, 
                                            musholanya bersih dengan karpetnya yang empuk dan mukenanya yang mewah (gue curiga bahannya silk nih), 
                                            parkir pun flat loh! Seharian cuma 10 ribu sajaa. Sukses selalu yaa, salam dari pengunjung Cigadung! 🥰
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="testimonial-slide testimonial-style-2">
                                    <div class="card-body" style="background-color: #272B96; border-radius: 20px; padding: 20px 30px;">
                                        <!-- HEADER (Foto + Nama + Rating sejajar) -->
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                            <!-- Kiri: Foto + Nama -->
                                            <div class="d-flex align-items-center flex-wrap gap-2">
                                                <img src="https://lh3.googleusercontent.com/a-/ALV-UjUXZEob-WKnuKdPrba7IFEaS2W0ti54UIyiqdhaiytToBN0ylXr=w90-h90-p-rp-mo-ba3-br100" 
                                                class="rounded-circle me-2" 
                                                width="40" height="40" alt="user">
                                            <h3 class="mb-0 text-white">Desi Natalia</h3>
                                                <img src="assets/home/home-5star.png" alt="rating" style="height:16px;">
                                            </div>
                                        </div>
                                        <!-- Review Text -->
                                        <p class="text-white small mb-0">
                                            Lagi nyari restoran Merambah Rasa ternyata ada di dalam sini, 
                                            sekalian seh bocil main, ada gokart, flying fox, wall climbing, playground, 
                                            tapi paling seneng ke mini zoonya karena semua hewannya boleh dipegang (ada yang dengan pengawasan petugas ya) ada capibara, 
                                            rakun, prairie dog, dan masih banyak, tempat cuci tangan juga disediakan, 
                                            tempatnya unik karena kalau mau akses harus naik ke atas dan kalau lagi rame nunggu liftnya lama, 
                                            akan lebih bagus kalau pengunjung disediakan ram untuk naik jadi tidak numpuk nunggu lift, 
                                            parkir jg agak susah kalau sedang ramai sekali, ada water park juga tapi belum coba, keren
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Brand Area  -->
    <!--=====================================-->
    <!--=      Call TO Action Area Start    =-->
    <!--=====================================-->
    <!-- Start CTA Area  -->
    <div class="edu-about-area gap-bottom-equal about-style-4 online-art-about" style="padding-top: 50px;">
        <div class="wrapper-location">
            <div class="container" style="padding-top: 0px;">
                <div class="row align-items-end g-4" style="padding-top: 0px;">
                    <!-- IMAGE -->
                    <div class="col-12 col-lg-5 text-center text-lg-center">
                        <img src="{{url('assets')}}/home/home-location.png" alt="Hompimplay Location" class="img-fluid location-image" 
                                style="transform: translateY(-20px);">
                    </div>

                    <!-- OPERATIONAL -->
                    <div class="col-12 col-lg-7 d-flex">
                        <div class="row g-3" style="transform: translateY(-20px)">
                            <!-- CARD 1 -->
                            <div class="col-12">
                                <div class="custom-shape-card position-relative mx-auto mx-lg-0" style="width: 91%;">
                                    <img
                                        src="assets/home/home-operational-green.png"
                                        alt="Operational Green"
                                        class="shape-image">
                                    <div class="shape-content">
                                        <div class="row h-100 align-items-center">
                                            <div class="col-7"></div>
                                            <div class="col-5 col-md-5 ps-2 ps-md-5 text-start text-md-start">
                                                <p class="text-white mb-3 responsive-text" style="line-height: 1.1; font-weight: 700;">
                                                    Weekday<br>
                                                    10.00 - 18.00
                                                </p>
                                                <p class="text-white mb-0 responsive-text text-start text-md-start" style="line-height: 1.1;  font-weight: 700;">
                                                    Weekend<br>
                                                    09.00 - 20.00
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- CARD 2 -->
                            <div class="col-12">
                                <div class="custom-shape-card position-relative mx-auto mx-lg-0" style="width: 91%;">
                                    <img
                                        src="assets/home/home-operational-orange.png"
                                        alt="Operational Orange"
                                        class="shape-image">
                                    <div class="shape-content">
                                        <div class="row h-100 align-items-center">
                                            <div class="col-7 "></div>
                                            <div class="col-5 col-md-5 ps-2 ps-md-5 text-start text-md-start">
                                                <p class="text-white mb-3 responsive-text" style="line-height: 1.1;  font-weight: 700;">
                                                    Weekday<br>
                                                    10.00 - 18.00
                                                </p>
                                                <p class="text-white mb-0 responsive-text text-start text-md-start" style="line-height: 1.1;  font-weight: 700;">
                                                    Weekend<br>
                                                    09.00 - 18.00
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- CARD 3 -->
                            <div class="col-12">
                                <div class="custom-shape-card position-relative mx-auto mx-lg-0" style="width: 91%;">
                                    <img
                                        src="assets/home/home-operational-blue.png"
                                        alt="Operational Blue"
                                        class="shape-image">
                                    <div class="shape-content">
                                        <div class="row h-100 align-items-center">
                                            <div class="col-7"></div>
                                            <div class="col-5 col-md-5 ps-2 ps-md-5 text-start text-md-start">
                                                <p class="text-white mb-3 responsive-text" style="line-height: 1.1;  font-weight: 700;">
                                                    Weekday<br>
                                                    08.00 - 17.00
                                                </p>
                                                <p class="text-white mb-0 responsive-text text-start text-md-start" style="line-height: 1.1;  font-weight: 700;">
                                                    Weekend<br>
                                                    08.00 - 17.00
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- BOTTOM -->
                    <div class="col-12 mt-0">
                        <div class="custom-shape-card d-flex justify-content-center">
                            <div class="shape-wrapper">
                                <img src="assets/home/home-location-pink.png" class="shape-image location-pink">
                                <div class="shape-content">
                                    <div class="row g-0 align-items-start justify-content-center h-100">
                                        <!-- ADDRESS -->
                                        <div class="col-12 col-lg-5 p-5" id="con-text-maps">
                                            <p class="text-white mb-0 text-start text-lg-start" id="text-maps">
                                                Jl. Rancakendal Luhur No.9,<br>
                                                Ciburial, Kec. Cimenyan,<br>
                                                Kabupaten Bandung, Jawa Barat<br>
                                                40198
                                            </p>
                                        </div>
                                        <!-- MAP -->
                                        <div class="col-12 col-lg-7">
                                            <div class="map-wrapper">
                                                <iframe
                                                    src="https://maps.google.com/maps?q=-6.8699251,107.6278598&z=17&output=embed"
                                                    allowfullscreen=""
                                                    loading="lazy"
                                                    referrerpolicy="no-referrer-when-downgrade">
                                                </iframe>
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
    </div>
    <!-- End CTA Area  -->
@endsection

@section('scripts')
    <script type="text/javascript">
        const swiper = new Swiper(".mySwiper", {
            loop: true,

            effect: "fade",
            fadeEffect: {
                crossFade: true,
            },

            autoplay: {
                delay: 4900, // 5 detik
                disableOnInteraction: false,
            },

            speed: 1000, // durasi fade

            navigation: {
                nextEl: ".slide-next",
                prevEl: ".slide-prev",
            },

            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
        });
    </script>
@endsection