<style type="text/css">
    /* LOGO FLOATING */
    .footer-logo-floating {
        position: absolute;
        left: 50%;
        top: 0;
        transform: translate(-50%, -45%);
        z-index: 10;
    }

    /* RESPONSIVE LOGO */
    .footer-logo-floating img {
        width: clamp(100%, 14vw, 100%);
        height: auto;
        display: block;
        filter: drop-shadow(0 10px 20px rgba(0,0,0,.25));
    }

    /* spacing footer supaya tidak ketutup logo */
    .edu-footer .footer-top {
        padding: 120px 0 50px 0;
    }

    .edu-footer.footer-light a {
        color: white;
    }

    /* MOBILE */
    @media (max-width: 576px) {

        .edu-footer {
            border-radius: 30px !important;
        }

        .edu-footer .footer-top {
            padding: 80px 0 30px 0;
        }

        .footer-logo-floating {
            transform: translate(-50%, -50%);
        }
    }
    
    .button-sosmed {
        position: relative;
        display: inline-block;
        cursor: pointer;
        max-width: 170px;
    }

    .button-sosmed:hover {
        transform: scale(1.1); /* sedikit membesar */
    }

    .button-sosmed img {
        width: 100%;
        height: auto;
        display: block;
    }

    .button-sosmed span {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        pointer-events: none;
        text-align: center;
    }

    /* Footer spacing */
    .edu-footer .footer-top {
        padding: 125px 0 50px 0;
    }

    /* Mobile tuning */
    @media (max-width: 576px) {
        .button-sosmed {
            max-width: 140px;
        }

        .edu-footer .footer-top {
            padding: 70px 0 30px 0;
        }
    }

    @media (max-width: 576px) {

        .footer-top .row {
            row-gap: 20px;
        }

        .button-sosmed {
            max-width: 100px;
        }

        .edu-footer-widget {
            text-align: left;
            justify-content: center;
        }

        .edu-footer-widget .widget-title {
            font-size: 16px;
        }

        .edu-footer-widget ul li a {
            font-size: 14px;
        }
    }
</style>

<footer class="edu-footer footer-light footer-for-photography footer-style-4"
    style="background-color: #272B90;
            border-radius: 50px;
            width: 100%;">

    <!-- LOGO -->
    <div class="footer-logo-floating">
        <img src="{{url('assets')}}/home/logo-footer-2.png">
    </div>

    <div class="footer-top">
        <div class="container" style="max-width: 1300px;">

            <div class="row g-4 align-items-center text-start text-lg-start">

                <!-- LAYANAN -->
                <div class="col-6 col-lg-3 order-2 order-lg-1 d-flex justify-content-center">
                    <div class="edu-footer-widget">
                        <p class="widget-title text-white" style="font-size: 18px; font-weight: 600;">
                            <img src="{{url('assets')}}/home/icon-polygon.png"
                                style="margin-top: -5px; margin-right: 10px;">
                            Layanan
                        </p>

                        <ul class="footer-link link-hover list-unstyled">
                            <li><a href="https://wa.me/6281111110724?text=Halo%20Kak,%20sebelum%20mengajukan%20pertanyaan,%20mohon%20informasikan%20sebagai%20berikut%20ya%3A%0A%0ANama%3A%20%0ANomor%20WhatsApp%3A%20%0AKota%20Asal%3A%20%0A%2ANama%20Instansi%3A%20%0ATanggal%20Kunjungan%3A%20%0AJumlah%20Pax%3A%20%0A%0ATerima%20kasih">Reservasi Grup</a></li>
                            <li><a href="https://wa.me/6281111110724?text=Halo%20Kak,%20sebelum%20mengajukan%20pertanyaan,%20mohon%20informasikan%20sebagai%20berikut%20ya%3A%0A%0ANama%3A%20%0ANomor%20WhatsApp%3A%20%0AKota%20Asal%3A%20%0A%2ANama%20Instansi%3A%20%0ATanggal%20Kunjungan%3A%20%0AJumlah%20Pax%3A%20%0A%0ATerima%20kasih">Pemesanan Online</a></li>
                            <li><a href="https://wa.me/6281111110724?text=Halo%20Kak,%20sebelum%20mengajukan%20pertanyaan,%20mohon%20informasikan%20sebagai%20berikut%20ya%3A%0A%0ANama%3A%20%0ANomor%20WhatsApp%3A%20%0AKota%20Asal%3A%20%0A%2ANama%20Instansi%3A%20%0ATanggal%20Kunjungan%3A%20%0AJumlah%20Pax%3A%20%0A%0ATerima%20kasih">Penawaran Khusus</a></li>
                        </ul>
                    </div>
                </div>

                <!-- INSTAGRAM -->
                <div class="col-12 col-lg-2 d-flex justify-content-center order-1 order-lg-2">
                    <a href="https://www.instagram.com/hompimplayofficial/"
                    target="_blank"
                    class="button-sosmed">
                        <img src="{{ url('/assets') }}/home/btn-instagram.png" alt="Instagram">
                        <span>Instagram</span>
                    </a>
                </div>

                <!-- TIKTOK -->
                <div class="col-12 col-lg-2 d-flex justify-content-center order-1 order-lg-3">
                    <a href="https://www.tiktok.com/@hompimplay.official"
                    target="_blank"
                    class="button-sosmed">
                        <img src="{{ url('/assets') }}/home/btn-tiktok.png" alt="Tiktok">
                        <span>Tiktok</span>
                    </a>
                </div>

                <!-- YOUTUBE -->
                <div class="col-12 col-lg-2 d-flex justify-content-center order-1 order-lg-4">
                    <a href="#" class="button-sosmed">
                        <img src="{{ url('/assets') }}/home/btn-youtube.png" alt="YouTube">
                        <span>YouTube</span>
                    </a>
                </div>

                <!-- TENTANG -->
                <div class="col-6 col-lg-3 order-2 order-lg-5 d-flex justify-content-center">
                    <div class="edu-footer-widget explore-widget">
                        <p class="widget-title text-white" style="font-size: 18px; font-weight: 600;">
                            <img src="{{url('assets')}}/home/icon-polygon.png"
                                style="margin-top: -5px; margin-right: 10px;">
                            Informasi
                        </p>

                        <ul class="footer-link link-hover list-unstyled">
                            <li><a href="https://karir.hompimplay.id">Karir</a></li>
                            <li><a href="{{url('/about-us')}}">Tentang Kami</a></li>
                            <li><a href="{{url('/blog')}}">Blog</a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- COPYRIGHT -->
    <div class="copyright-area" style="background-color: #A0D033; border: none; padding: 0px;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0 text-white">
                        © 2026
                        <a href="{{url('/')}}" target="_blank" class="text-white text-decoration-none">
                            HomPim Play Bandung
                        </a>.
                        All Rights Reserved.
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>