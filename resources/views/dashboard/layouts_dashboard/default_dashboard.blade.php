<!doctype html>

<html
  lang="en"
  class=" layout-navbar-fixed layout-menu-fixed layout-compact "
  dir="ltr"
  data-skin="default"
  data-bs-theme="light"
  data-assets-path="{{url('dashboard')}}/assets/"
  data-template="vertical-menu-template">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>@yield('title')</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{url('dashboard')}}/assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
      rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/fonts/iconify-icons.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/fonts/flag-icons.css" />

    <script src="{{url('dashboard')}}/assets/vendor/libs/@algolia/autocomplete-js.js"></script>

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css  -->

    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/node-waves/node-waves.css" />

    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/pickr/pickr-themes.css" />

    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/css/core.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/css/demo.css" />

    <!-- Vendors CSS -->

    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- endbuild -->

    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="{{url('dashboard')}}/assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="{{url('dashboard')}}/assets/vendor/js/template-customizer.js"></script>

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->

    <script src="{{url('dashboard')}}/assets/js/config.js"></script>

    @yield('styles')
  </head>

  <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="appToast"
        class="toast align-items-center border-0"
        role="alert"
        aria-live="assertive"
        aria-atomic="true">

        <div class="d-flex">
            <div class="toast-body">
                <strong id="toastTitle" class="text-white"></strong>
                <div id="toastMessage" class="text-white"></div>
            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"
                    aria-label="Close">
            </button>
        </div>
    </div>
  </div>


  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar  ">
      <div class="layout-container">
        <!-- Menu -->
         @include('dashboard.layouts_dashboard.sidebar_dashboard')
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
           @include('dashboard.layouts_dashboard.navbar_dashboard')
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
             @yield('content')
            <!-- / Content -->

            <!-- Footer -->
             @include('dashboard.layouts_dashboard.footer_dashboard')
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>

      <!-- Drag Target Area To SlideIn Menu On Small Screens -->
      <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{url('dashboard')}}/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/popper/popper.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/js/bootstrap.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/node-waves/node-waves.js"></script>

    <script src="{{url('dashboard')}}/assets/vendor/libs/hammer/hammer.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/i18n/i18n.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/typeahead-js/typeahead.js"></script>

    <script src="{{url('dashboard')}}/assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{url('dashboard')}}/assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="{{url('dashboard')}}/assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="{{url('dashboard')}}/assets/js/dashboards-ecommerce.js"></script>

    @yield('scripts')
  </body>
</html>
