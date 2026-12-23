@extends('layouts.default')

@section('title')
    Kontak | HomPim Play
@endsection

@section('meta_description')
    Butuh informasi lebih lanjut tentang Hompim Play? Hubungi kami untuk pertanyaan, reservasi, tiket, acara, kerja sama, dan berbagai kebutuhan layanan lainnya.
@endsection

@section('meta_keywords')
    Hubungi HomPim Play, Kontak HomPim Play
@endsection

@section('styles')
    <style type="text/css">
        @media only screen and (max-width: 992px) {
            #logo-footer{
                width: 70%;
            }
        }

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
            background-image: none !important;
            background-color: #f0f4f5;
        }

        .coming-soon-page-area {
            background: none;
        }

        #buy-ticket{
            display: none;
        }

        .header-photography .header-mainmenu .mainmenu-nav .mainmenu > li > a{
            color: white;
        }

        .header-photography .header-right .header-action .mobile-menu-bar .hamberger-button{
            color: black;
        }

        .contact-form.form-style-2 .form-group select{
            background-color: transparent;
            border-bottom: 1px solid var(--color-border);
            border-radius: 0;
            padding: 20px 0 10px;
            height: 60px;
        }

        .bg-image--19{
            position: relative;
            background-image: url('/assets/home/bg-contact-us.png');
            background-size: cover;
            background-position: center;
        }

        .wrapper-blue {
            background-image: url('assets/home/bg-blue-facility.png');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            border-radius: 50px;

            margin: 0 50px;
            padding: 100px 0px 50px 0px;
            position: relative;
        }

        .contact-us-info {
            height: 100%;
            display: flex;
            align-items: center; /* isi vertikal center */
            margin-top: -50px;
        }

        .contact-us-info .address-list {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .contact-form {
            margin-top: -50px;
        }

        @media (max-width: 991px) {
            .contact-form {
                margin-top: 0;
            }
        }

        .contact-form label {
            display: block;
            margin-bottom: 4px; /* jarak label ke input lebih dekat */
            line-height: 1.2;
            font-weight: 600;
            color: #333;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            background-color: #dcdcdc; /* abu-abu muda */
            color: #333;
            border: none;
            border-radius: 10px;
            padding: 12px 15px;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: none;
            background-color: #cfcfcf;
        }

    </style>
@endsection

@section('content')
    <!--=====================================-->
    <!--=       Breadcrumb Area Start      =-->
    <!--=====================================-->
    <div class="edu-breadcrumb-area breadcrumb-style-1 bg-image bg-image--19">
        <div class="page-title text-white">
            <h1 class="title text-white text-center">Contact Us</h1>
        </div>
    </div>

    <div id="success-alert" class="alert alert-success" style="display:none;">
        Pesan berhasil disimpan.
    </div>

    <div class="edu-about-area gap-bottom-equal about-style-4 online-art-about" style="margin: 100px 0px;">
        <div class="wrapper-blue">
            <div class="container edublink-animated-shape">

                <div class="row g-5 align-items-stretch justify-content-between">
                    <div class="offset-lg-1 col-xl-5 col-lg-5 d-flex justify-content-start">
                        <div class="contact-us-info">
                            <ul class="address-list">
                                <li>
                                    <h2 style="color: white; font-weight: 700;">KAMI DISINI<br> UNTUK MEMBANTU KAMU</h2>
                                </li>
                                <li>
                                    <p style="color: white; font-weight: 400; font-size: 1.3em;">Punya pertanyaan soal tiket, wahana, outing, atau birthday party? Tim HomPimPlay siap membantu hari bermainmu jadi lebih seru dan berkesan.</p>
                                </li>
                                <li>
                                    <p style="color: white; font-weight: 400; font-size: 1.3em;">Kami juga terbuka untuk kerja sama brand, sponsorship, dan berbagai kolaborasi menarik lainnya bersama HomPimPlay.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-5 d-flex justify-content-center me-lg-5">
                        <div class="contact-form form-style-1">
                            <form id="contact-form" method="POST" action="{{ url('/contact/store') }}">
                                @csrf
                                <div class="row row--10" style="background-color: white; padding: 30px; border-radius: 20px;">

                                    <div class="form-group col-lg-12">
                                        <label for="contact-name">Nama</label>
                                        <input type="text" name="contact-name" id="contact-name" required>
                                    </div>

                                    <div class="form-group col-lg-12">
                                        <label for="contact-organisasi">Organisasi</label>
                                        <input type="text" name="contact-organisasi" id="contact-organisasi" required>
                                    </div>

                                    <div class="form-group col-lg-12">
                                        <label for="contact-phone">No Telp</label>
                                        <input type="tel" name="contact-phone" id="contact-phone" pattern="[0-9]+" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                                    </div>

                                    <div class="form-group col-lg-12">
                                        <label for="contact-email">Email</label>
                                        <input type="email" name="contact-email" id="contact-email" required>
                                    </div>

                                    <div class="form-group col-12">
                                        <label for="contact-message">Kebutuhan</label>
                                        <textarea name="contact-message" id="contact-message" cols="30" rows="3" required></textarea>
                                    </div>

                                    <div class="form-group col-12 text-center">
                                        <button type="submit" class="rn-btn edu-btn submit-btn">
                                            Kirim Pesan <i class="icon-4"></i>
                                        </button>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {

            $('#contact-form').on('submit', function(e){
                e.preventDefault();

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(res){

                        if(res.status){

                            window.open(res.wa_url, '_blank');

                            $('#contact-form')[0].reset();

                            $('#success-alert')
                                .text('Pesan berhasil disimpan.')
                                .fadeIn();

                            setTimeout(function () {
                                $('#success-alert').fadeOut();
                            }, 5000);
                        }
                    },
                    error: function(xhr){
                        console.log(xhr.responseText);
                        alert('Terjadi kesalahan');
                    }
                });

            });

        });
    </script>
@endsection