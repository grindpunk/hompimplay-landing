<!DOCTYPE html>
<html class="no-js" lang="id">

<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', config('app.name'))</title>

    <meta name="description" content="@yield('meta_description', 'Hompim Play adalah wisata keluarga dan playground terbesar di Bandung, Jawa Barat. Nikmati wahana bermain anak indoor dan outdoor, area edukasi, kuliner keluarga, dan berbagai aktivitas seru.')">

    <meta name="keywords" content="@yield('meta_keywords', 'wisata bandung, wisata keluarga bandung, playground terbesar bandung, playground jawa barat, tempat bermain anak bandung, indoor playground bandung, outdoor playground bandung, wisata anak bandung')">

    <meta name="author" content="Hompim Play">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    @if(request()->getHost() !== 'www.hompimplay.id')
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow, max-image-preview:large">
    @endif

    <!-- Canonical -->
    <link rel="canonical" href="{{ request()->url() }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', config('app.name'))">
    <meta property="og:description" content="@yield('meta_description', 'Hompim Play adalah wisata keluarga dan playground terbesar di Bandung, Jawa Barat. Nikmati wahana bermain anak indoor dan outdoor, area edukasi, kuliner keluarga, dan berbagai aktivitas seru.')">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:image" content="@yield('og_image', asset('assets/home/logo-color.png'))">
    <meta property="og:site_name" content="{{ config('app.name') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', config('app.name'))">
    <meta name="twitter:description" content="@yield('meta_description', 'Hompim Play adalah wisata keluarga dan playground terbesar di Bandung, Jawa Barat. Nikmati wahana bermain anak indoor dan outdoor, area edukasi, kuliner keluarga, dan berbagai aktivitas seru.')">
    <meta name="twitter:image" content="@yield('og_image', asset('assets/home/logo-color.png'))">

    <!-- Geo Tag -->
    <meta name="geo.region" content="ID-JB">
    <meta name="geo.placename" content="Bandung">
    <meta name="ICBM" content="-6.917464,107.619125">

    @yield('meta')

    <!-- Favicon -->
    <link rel="icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/home/logo-color.png">
    <link rel="apple-touch-icon" href="/assets/home/logo-color.png">
    <link rel="alternate" hreflang="id-ID" href="{{ request()->url() }}">

    <!-- CSS
	============================================ -->
    <link rel="stylesheet" href="{{url('template')}}/assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="{{url('template')}}/assets/css/vendor/icomoon.css">
    <link rel="stylesheet" href="{{url('template')}}/assets/css/vendor/remixicon.css">
    <link rel="stylesheet" href="{{url('template')}}/assets/css/vendor/magnifypopup.min.css">
    <link rel="stylesheet" href="{{url('template')}}/assets/css/vendor/odometer.min.css">
    <link rel="stylesheet" href="{{url('template')}}/assets/css/vendor/lightbox.min.css">
    <link rel="stylesheet" href="{{url('template')}}/assets/css/vendor/animation.min.css">
    <link rel="stylesheet" href="{{url('template')}}/assets/css/vendor/jqueru-ui-min.css">
    <link rel="stylesheet" href="{{url('template')}}/assets/css/vendor/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{url('template')}}/assets/css/vendor/tipped.min.css">

    <!-- Site Stylesheet -->
    <link rel="stylesheet" href="{{url('template')}}/assets/css/app.css">

    <!-- font awesome -->
    <link rel="stylesheet" href="{{url('assets')}}/fontawesome/css/all.css">
    <link rel="stylesheet" href="{{url('assets')}}/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="{{url('assets')}}/fontawesome/css/fontawesome.css">
    <link rel="stylesheet" href="{{url('assets')}}/fontawesome/css/fontawesome.min.css">

    <style type="text/css">
        #buy-ticket {
            position: fixed;
            bottom: 50px;
            right: 0px;
            border: none;
            background: transparent;
            cursor: pointer;
            z-index: 1000;
        }

        #buy-ticket img {
            width: 130px;
            height: 100px;
        }

        #buy-ticket img:hover {
            transform: rotate(-15deg) scale(1.1);
            transition: 0.2s;
        }
    </style>

    @yield('styles')

    
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-W8PSS22G');
    </script>
    <!-- End Google Tag Manager -->

    <!-- Schema -->
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'Hompim Play',
        'description' => 'Wisata keluarga dan playground terbesar di Jawa Barat yang berlokasi di Bandung.',
        'url' => url('/'),
        'image' => asset('assets/home/logo-color.png'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jl. Rancakendal Luhur No.9, Ciburial, Kec. Cimenyan, Kabupaten Bandung, Jawa Barat',
            'addressLocality' => 'Bandung',
            'addressRegion' => 'Jawa Barat',
            'postalCode' => '40198',
            'addressCountry' => 'ID',
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
</head>

<body class="sticky-header">
    <!--[if lte IE 9]>
    <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
  	<![endif]-->

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W8PSS22G"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <div id="main-wrapper" class="main-wrapper" style="background-image: url('{{ asset('assets/home/background.webp') }}');">
        <!--================Header Menu Area =================-->
        @include('layouts.header')
        <!--================ End Header Menu Area =================-->
        
        <!--================Home Banner Area =================-->
        @yield('banner')
        <!--================End Home Banner Area =================-->

        <!--================Content Area =================-->
        @yield('content')
        <!--================End Content Area =================-->

        <!--================ start footer Area  =================-->
        @include('layouts.footer')
        <!--================ End footer Area  =================-->

    </div>

    <!-- <button id="buy-ticket">
        <img src="{{url('assets')}}/home/float-ticket.png" alt="Buy Ticket">
    </button> -->

    <div class="rn-progress-parent">
        <svg class="rn-back-circle svg-inner" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    <!-- JS
	============================================ -->
    <!-- Modernizer JS -->
    <script src="{{url('template')}}/assets/js/vendor/modernizr.min.js"></script>
    <!-- Jquery Js -->
    <script src="{{url('template')}}/assets/js/vendor/jquery.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/bootstrap.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/sal.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/jquery.waypoints.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/backtotop.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/magnifypopup.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/jquery.countdown.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/jQuery.rProgressbar.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/easypie.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/odometer.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/isotop.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/imageloaded.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/lightbox.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/paralax.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/paralax-scroll.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/jquery-ui.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/swiper-bundle.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/svg-inject.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/vivus.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/tipped.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/smooth-scroll.min.js"></script>
    <script src="{{url('template')}}/assets/js/vendor/isInViewport.jquery.min.js"></script>

    <!-- Site Scripts -->
    <script src="{{url('template')}}/assets/js/app.js"></script>

    @yield('scripts')
</body>

</html>