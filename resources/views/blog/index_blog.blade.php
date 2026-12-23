@extends('layouts.default')

@section('title')
    Blog | HomPim Play
@endsection

@section('meta_description')
    Temukan inspirasi liburan keluarga, aktivitas edukatif, wahana bermain, dan parenting untuk tumbuh kembang anak dalam artikel terbaru HomPim Play.
@endsection

@section('meta_keywords')
    tumbuh kembang anak, artikel tumbuh kembang anak, artikel wisata, artikel edukasi anak, artikel parenting, artikel wahana bermain, artikel liburan keluarga
@endsection

@section('meta')
    @if($search)
        <meta name="robots" content="noindex,follow">
    @endif
@endsection

@section('styles')
    <link rel="canonical" href="{{ $canonicalUrl }}">

    @if($meta['current_page'] > 1)
        <link rel="prev" href="{{ $meta['current_page'] == 2 ? $baseUrl : $baseUrl.'?page='.($meta['current_page'] - 1) }}">
    @endif

    @if($meta['current_page'] < $meta['last_page'])
        <link rel="next" href="{{ $baseUrl }}?page={{ $meta['current_page'] + 1 }}">
    @endif

    <style type="text/css">
        #main-wrapper{
            background-image: none!important;
            background-color: white;
        }

        .header-photography .header-mainmenu.edu-sticky .mainmenu-nav .mainmenu > li > a{
            color: white;
        }

        .header-photography .header-mainmenu.edu-sticky .mainmenu-nav .mainmenu > li > a:hover 
        {
            color: var(--color-primary) !important;
        }

        .header-photography .header-mainmenu.edu-sticky .mainmenu-nav .mainmenu > li > a.active{
            color: var(--color-primary) !important;
        }

        .bg-image--19{
            position: relative;
            background-image: none!important;
            background-color: white;
        }

        .header-btn a{
            color: black!important;
        }

        .edu-team-grid .thumbnail a:after{
            background: none;
        }

        .edu-team-grid .thumbnail a:hover{
            transition: transform 0.3s ease;
            transform: scale(1.1);
        }

        .icon-19{
            display: none;
        }

        .icon-54{
            color: black!important;
        }

        .container-hero {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;

            min-height: 500px; /* ganti dari height */
            height: auto;

            margin: 50px 100px 0px 100px;
            align-items: stretch;
        }

        /* HERO */
        .hero {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
        }

        .hero,
        .sidebar-hero{
            min-height: 100%;
        }

        @media (max-width: 1400px){
            .container-hero{
                grid-template-columns: 1fr;
                height: auto;
            }

            .sidebar-hero{
                height: auto;
            }
        }

        .hero > a {
            display: block;
            height: 100%;
        }

        .hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero > a img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* OVERLAY DESKTOP */
        .overlay-hero {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;

            padding: 20px;
            color: white;

            background: rgba(255,255,255,0.7);
        }

        .overlay-hero h3 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .overlay-hero p {
            font-size: 14px;
            opacity: 0.9;
        }

        /* SIDEBAR */
        .sidebar-hero {
            display: flex;
            flex-direction: column;
            gap: 15px;
            height: 100%;
        }

        .card-hero {
            display: flex;
            gap: 12px;
            background: white;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            flex: 1;
        }

        .card-hero:hover {
            transform: translateY(-3px);
            transition: transform 0.3s ease;
        }

        .card-hero > a {
            display: block;
            width: 80px;
            height: 80px;
            flex-shrink: 0;
        }

        .card-hero > a img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            display: block;
        }

        .card-hero img {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }

        .card-hero h4 {
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
        }

        .card-hero p {
            font-size: 12px;
            color: #777;
        }

        .pagination-custom {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 50px;
        }

        .pagination-custom a,
        .pagination-custom span {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 14px;
            color: #333;
        }

        .pagination-custom a:hover {
            background: #f3f3f3;
        }

        .pagination-custom .active {
            background: #A0D033;
            color: #fff;
            border-color: #A0D033;
        }

        .pagination-custom .dots {
            border: none;
            cursor: default;
        }

        .pagination-custom .nav {
            font-weight: bold;
        }

        .blog-filter {
            width: 100%;
        }

        .category-tabs {
            display: flex;
            align-items: center;
            gap: 12px;
            overflow-x: auto;
            scrollbar-width: none;
            white-space: nowrap;
        }

        .category-tabs::-webkit-scrollbar {
            display: none;
        }

        .category-item {
            text-decoration: none;
            color: #111;
            padding: 10px 18px;
            border-radius: 8px;
            transition: all .3s ease;
            font-weight: 500;
            flex-shrink: 0;
        }

        .category-item:hover {
            background: #f2f2f2;
        }

        .category-item.active {
            background: #a0d033;
            color: #fff;
        }

        .search-wrapper {
            min-width: 280px;
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .search-box input {
            width: 100%;
            height: 48px;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding-left: 42px;
            padding-right: 15px;
            outline: none;
            background: #fff;
        }

        .search-box input:focus {
            border-color: #a0d033;
        }

        .text-title-responsive {
            font-size: var(--font-size-b1);
            margin-bottom: 0px;
        }

        .text-category-responsive {
            font-size: var(--font-size-b1);
            margin-bottom: 0px;
            font-weight: 600;
        }

        /* TABLET */
        @media (max-width: 1400px) {
            .container-hero {
                grid-template-columns: 1fr;
            }
        }

        /* MOBILE */
        @media (max-width: 768px) {
            .container-hero {
                grid-template-columns: 1fr;
                margin: 20px;
            }

            .hero {
                height: auto;
                overflow: visible;
                background: #fff;
            }

            .hero > a {
                height: auto;
            }

            .hero img {
                height: 250px;
                border-radius: 12px 12px 0 0;
            }

            /* PINDAH KE BAWAH GAMBAR */
            .overlay-hero {
                position: static;
                background: #fff;
                color: #111;
                padding: 16px;
                border-radius: 0 0 12px 12px;
            }

            .overlay-hero h3 {
                font-size: 18px;
            }

            .overlay-hero p {
                font-size: 13px;
            }

            .container {
                padding: 0 20px;
            }

            .blog-filter .d-flex {
                align-items: stretch !important;
            }

            .search-wrapper {
                width: 100%;
                min-width: 100%;
            }

            .category-tabs {
                padding-bottom: 5px;
            }
        }
    </style>
@endsection

@section('content')
    <!--=====================================-->
    <!--=        Gallery Area Start        	=-->
    <!--=====================================-->
    <div class="edu-gallery-area edu-section-gap" style="padding-top: 0px;">
        @if (!$search)

            @if ($meta['current_page'] == 1)
                <div class="container-hero">

                    @if ($featured)
                        <div class="hero">
                            <a href="{{ url('/blog/' . $featured->slug) }}">
                                <img src="{{ $featured->image ?? url('template/assets/images/gallery/gallery-01.webp') }}" loading="lazy" alt="{{ $featured->title }}" style="max-height: 700px;">
                            </a>

                            <div class="overlay-hero">
                                <a href="{{ url('/blog/' . $featured->slug) }}">
                                    <h3>{{ \Illuminate\Support\Str::limit($featured->title, 55) }}</h3>
                                </a>
                                <p>{{ \Illuminate\Support\Str::limit($featured->excerpt, 250) }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="sidebar-hero">
                        @foreach ($latestArticles as $item)
                            <div class="card-hero">
                                <a href="{{url('/blog')}}/{{$item->slug}}">
                                    <img src="{{ $item->image ?? url('template/assets/images/gallery/gallery-01.webp') }}" loading="lazy" alt="{{ $item->title }}">
                                </a>
                                <div>
                                    <a href="{{url('/blog')}}/{{$item->slug}}">
                                        <h3 class="text-title-responsive">{{ \Illuminate\Support\Str::limit($item->title, 100) }}</h3>
                                    </a>
                                    <p>{{ \Illuminate\Support\Str::limit($item->excerpt, 100) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            @endif

        @endif

        <div class="container" style="min-height: 750px; max-width: 1350px; margin-top: 50px;">
            <!-- Filter Section -->

            <h1 class="sr-only" style="display:none;">
                @if($category && $category !== 'semua')
                    Blog {{ ucfirst($category) }}
                @else
                    Blog Hompimplay
                @endif
            </h1>
            <div class="blog-filter mb-5">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">

                    <div class="category-tabs">

                        <a href="{{ url('/blog') }}"
                            class="category-item {{ $category == 'semua' ? 'active' : '' }}">
                            <h2 class="text-category-responsive">Semua</h2>
                        </a>

                        <a href="{{ url('/blog/brand') }}"
                            class="category-item {{ $category == 'brand' ? 'active' : '' }}">
                            <h2 class="text-category-responsive">Brand</h2>
                        </a>

                        <a href="{{ url('/blog/parenting') }}"
                            class="category-item {{ $category == 'parenting' ? 'active' : '' }}">
                            <h2 class="text-category-responsive">Parenting</h2>
                        </a>

                        <a href="{{ url('/blog/promo') }}"
                            class="category-item {{ $category == 'promo' ? 'active' : '' }}">
                            <h2 class="text-category-responsive">Promo</h2>
                        </a>

                        <a href="{{ url('/blog/event') }}"
                            class="category-item {{ $category == 'event' ? 'active' : '' }}">
                            <h2 class="text-category-responsive">Event</h2>
                        </a>

                    </div>

                    <div class="search-wrapper">
                        <form method="GET" action="{{ url('/blog') }}">
                            <div class="search-box">
                                <i class="ri-search-line"></i>
                                <input
                                    type="text"
                                    name="search"
                                    placeholder="Pencarian..."
                                    value="{{ request('search') }}"
                                >
                                <input type="hidden" name="page" value="1">
                            </div>
                        </form>
                    </div>

                </div>
            </div>
            <div id="animated-thumbnials">
                <div class="row row-cols-lg-4 g-5">

                    @forelse ($articles as $article)
                        <div class="col-6 col-md-4 col-lg-3 mb-3">
                            <div class="edu-team-grid team-style-1">
                                <div class="inner">
                                    <div class="thumbnail-wrap">
                                        <div class="thumbnail">
                                            <a href="{{ url('/blog/'.$article->slug) }}">
                                                <img src="{{ $article->image ?? url('template/assets/images/gallery/gallery-01.webp') }}"
                                                    loading="lazy"
                                                    alt="{{ $article->title }}"
                                                    style="max-height: 140px;">
                                            </a>
                                        </div>
                                    </div>

                                    <div class="content" style="text-align: left;">
                                        <h3 style="margin-top: -10px; margin-bottom: 0px;">
                                            <a class="article-title" href="{{ url('/blog/'.$article->slug) }}">
                                                <h3 class="text-title-responsive">{{ $article->title }}</h3>
                                            </a>
                                        </h3>

                                        <small>
                                            {{ \Illuminate\Support\Str::limit($article->excerpt, 125) }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <div class="p-4 shadow-sm rounded" style="max-width: 420px; margin: auto; box-shadow: none!important;">
                                <div style="font-size: 48px;">🔍</div>

                                <h5 class="mt-2 mb-2">Maaf, Artikel tidak ditemukan</h5>

                                <p class="text-muted mb-0">
                                    Tidak ada hasil yang cocok. Coba ubah kata kunci pencarian.
                                </p>
                            </div>
                        </div>
                    @endforelse

                </div>
            </div>

            @php
                $query = request()->except('page');
            @endphp

            <div class="pagination-custom">

                <!-- PREV -->
                @if ($meta['current_page'] > 1)

                    @php
                        $prevPage = $meta['current_page'] - 1;

                        $prevUrl = $prevPage == 1
                            ? $baseUrl . (count($query) ? '?' . http_build_query($query) : '')
                            : $baseUrl . '?' . http_build_query(array_merge($query, ['page' => $prevPage]));
                    @endphp

                    <a href="{{ $prevUrl }}">
                        &lt;
                    </a>
                @endif

                <!-- PAGE NUMBERS -->
                @for ($i = 1; $i <= $meta['last_page']; $i++)

                    @if (
                        $i == 1 ||
                        $i == $meta['last_page'] ||
                        ($i >= $meta['current_page'] - 2 && $i <= $meta['current_page'] + 2)
                    )

                        @php
                            $pageUrl = $i == 1
                                ? $baseUrl . (count($query) ? '?' . http_build_query($query) : '')
                                : $baseUrl . '?' . http_build_query(array_merge($query, ['page' => $i]));
                        @endphp

                        <a href="{{ $pageUrl }}" class="{{ $i == $meta['current_page'] ? 'active' : '' }}">
                            {{ $i }}
                        </a>

                    @elseif (
                        $i == $meta['current_page'] - 3 ||
                        $i == $meta['current_page'] + 3
                    )

                        <span class="dots">...</span>

                    @endif

                @endfor

                <!-- NEXT -->
                @if ($meta['current_page'] < $meta['last_page'])

                    @php
                        $nextUrl = $baseUrl . '?' . http_build_query(
                            array_merge($query, ['page' => $meta['current_page'] + 1])
                        );
                    @endphp

                    <a href="{{ $nextUrl }}">
                        &gt;
                    </a>
                @endif

            </div>
        </div>
    </div>
    <!-- End Blog Area  -->
@endsection

@section('scripts')
    <script type="text/javascript"></script>
@endsection