@extends('layouts.default')

@section('title')
    {{ $article['title'] }}
@endsection

@section('meta_description')
    {{ $article['seo']['meta_description'] }}
@endsection

@section('meta_keywords')
    {{ $article['seo']['meta_keywords'] }}
@endsection

@section('og_image')
    {{ $article['og']['og_image'] }}
@endsection

@section('meta')
    <meta property="article:published_time" content="{{ $article['published_at'] }}">
    <meta property="article:author" content="{{ $article['author']['name'] }}">
@endsection

@section('styles')
    <style type="text/css">
        @media only screen and (max-width: 992px) {
            #logo-footer{
                width: 70%;
            }
        }

        .header-photography .header-mainmenu.edu-sticky .mainmenu-nav .mainmenu > li > a{
            color: white;
        }

        #main-wrapper{
            background-image: none!important;
            background-color: white;
        }

        #buy-ticket{
            display: none;
        }

        @media only screen and (max-width: 992px) {
            #pagination-web{
                display: none!important;
            }

            #pagination-mob{
                display: block!important;
            }
        }

        .blog-meta li:after{
            display: none;
        }

        .edu-team-grid .thumbnail a:after{
            background: none;
        }

        .edu-team-grid .thumbnail a:hover{
            transition: transform 0.3s ease;
            transform: scale(1.1);
        }

        .separator {
            display: flex;       /* Use flexbox for layout */
            align-items: center; /* Vertically center the text and lines */
            text-align: center;  /* Horizontally center the text within the element */
            margin: 20px 0;      /* Add some vertical spacing */
            color: rgba(160, 208, 51, 1);
            font-size: 22px;
            font-weight: 700;
        }

        .separator::before, .separator::after {
            content: '';         /* Required for pseudo-elements */
            flex: 1;             /* Allow lines to grow and fill available space */
            border-bottom: 1px solid rgba(160, 208, 51, 1); /* Create the line (adjust color/thickness as needed) */
        }

        /* Add spacing between the text and the lines */
        .separator:not(:empty)::before {
            margin-right: 0.5em;
        }

        .separator:not(:empty)::after {
            margin-left: 0.5em;
        }

        tbody tr td{
            border: none;
        }

        h1 {
            font-size: 1.8em;
        }

        @media only screen and (max-width: 768px) {
            h1 {
                font-size: 1.5em;
            }

            iframe {
                width: 100% !important;
            }
        }

        .badge a:hover{
            color: white!important;
        }
        
        figure{
            text-align: center;
        }

    </style>
@endsection

@section('content')
    <!--=====================================-->
    <!--=       Blog Details Area Start     =-->
    <!--=====================================-->
    <div class="blog-details-area section-gap-equal" style="padding-top: 50px;">
        <div class="container">
            <div class="row row--30 justify-content-center" style="padding: 0px 30px;">
                <div class="col-lg-10">
                    <div class="blog-details-content">
                        <div class="entry-content">
                            <ul class="blog-meta">
                                <li class="breadcrumb-item badge"><a href="{{url('/blog')}}/{{ $article['category']['slug'] }}">{{ $article['category']['name'] }}</a></li>
                            </ul>
                            <div class="row">
                                <div class="col-lg-12 col-sm-12 mb-3">
                                    <h1 class="title"><img src="{{url('assets')}}/home/icon-polygon-2.png" style="margin-top: -10px; margin-right: 5px;"> {{ $article['title'] }}</h1>
                                </div>
                                <div class="col-lg-12 col-sm-12">
                                    <div class="d-flex flex-wrap align-items-center gap-2">

                                        <!-- Kiri: Foto + Nama -->
                                        <div class="d-flex align-items-stretch gap-2">
                                            <img 
                                                src="{{url('assets')}}/home/logo-color.png"
                                                class="rounded-circle object-fit-contain"
                                                style="width: 50px;"
                                                loading="lazy"
                                                alt="author"
                                            >
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0">{{ $article['author']['name'] }}</h6>
                                                <span class="small text-muted">Bandung, {{ \Carbon\Carbon::parse($article['published_at'])->translatedFormat('d F Y') }}</span>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="thumbnail" style="margin-top: 30px;">
                                <img src="{{ $article['featured_image'] ?? url('template/assets/images/gallery/gallery-01.webp') }}" loading="lazy" alt="{{ $article['title'] }}">
                            </div>
                        </div>

                        {!! preg_replace('/(<br\s*\/?>|&nbsp;)/i', ' ', $article['content']) !!}
                        
                    </div>

                    <div class="event-speaker" style="padding-top: 30px;">
                        <h3 class="heading-title"><img src="{{url('assets')}}/home/icon-polygon-2.png" style="margin-top: -10px; margin-right: 5px;"> Lihat Lainnya</h3>
                        <div class="row g-5">
                            @forelse ($relatedArticles as $item)
                                <!-- Start Instructor Grid  -->
                                <div class="col-lg-3 col-sm-6 col-12" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                                    <div class="edu-team-grid team-style-1">
                                        <div class="inner">
                                            <div class="thumbnail-wrap">
                                                <div class="thumbnail">
                                                    <a href="{{url('/blog')}}/{{ $item['slug'] }}">
                                                        <img src="{{ $item['featured_image'] ?? url('template/assets/images/gallery/gallery-01.webp') }}" loading="lazy" alt="{{ $item['title'] }}">
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="content">
                                                <h5 class="title"><a href="{{url('/blog')}}/{{ $item['slug'] }}">{{ $item['title'] }}</a></h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Instructor Grid  -->
                            @empty
                                <p>Tidak ada artikel terkait</p>
                            @endforelse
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