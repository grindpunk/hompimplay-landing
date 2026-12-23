@extends('layouts.default')

@section('title')
    {{ $data->maskot_meta_title }}
@endsection

@section('meta_description')
    {{ $data->maskot_meta_desc }}
@endsection

@section('meta_keywords')
    wahana playground, playground bandung, playground di bandung, indoor playground, wisata playground, playground anak, playground indoor anak, modern playground, tempat bermain anak, tempat main anak, permainan playground, main playground, bermain di playground, paket playground, macam macam permainan playground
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

    </style>
@endsection

@section('content')
    <!--=====================================-->
    <!--=       Blog Details Area Start     =-->
    <!--=====================================-->
    <div class="blog-details-area section-gap-equal">
        <div class="container">
            <div class="row row--30 justify-content-center">
                <div class="col-lg-10">
                    <div class="blog-details-content">
                        <div class="entry-content">
                            <ul class="blog-meta">
                                <li class="breadcrumb-item badge" aria-current="page">HomPim Maskot</li>
                            </ul>
                            <div class="row">
                                <div class="col-lg-12 col-sm-12">
                                    <h3 class="title"><img src="{{url('assets')}}/home/icon-polygon-2.png" style="margin-top: -10px; margin-right: 5px;"> {{ $data->article_title }}</h3>
                                </div>
                            </div>
                            <div class="thumbnail text-center">
                                <img src="{{url('assets')}}/animal/{{ $data->maskot_img }}" loading="lazy" alt="{{ $data->maskot_name }}" style="width: 50%;">
                            </div>
                        </div>

                        {!! nl2br($data->article_desc) !!}
                        
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script type="text/javascript"></script>
@endsection