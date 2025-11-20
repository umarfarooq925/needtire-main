<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed " dir="ltr" data-theme="theme-default" data-assets-path="../assets/"
    data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Need Tire</title>


    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />


    <!-- Fonts -->
    <link rel="preconnect" href="{{ asset('admin-asset/fonts.googleapis.com/index.html') }}">
    <link rel="preconnect" href="{{ asset('admin-asset/fonts.gstatic.com/index.html') }}" crossorigin>
    <link
        href="../../../fonts.googleapis.com/css28ebe.css?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;display=swap"
        rel="stylesheet">

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('admin-asset/vendor/fonts/boxicons.css') }}" />


    <link rel="stylesheet" href="{{ asset('admin-asset/css/jquery.dataTables.min.css') }}" />



    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('admin-asset/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ url('admin-asset/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('admin-asset/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('admin-asset/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin-asset/vendor/libs/apex-charts/apex-charts.css') }}" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="{{ asset('admin-asset/vendor/js/helpers.js') }}"></script>

    <script src="{{ asset('admin-asset/js/config.js') }}"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

</head>

<body>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar  ">
        <div class="layout-container">



            <!-- Menu -->
            @include('layouts.admin_include.sidebar')
            <!-- / Menu -->



            <!-- Layout container -->
            <div class="layout-page">





                <!-- Navbar -->




                @include('layouts.admin_include.header')


                <!-- / Navbar -->



                <!-- Content wrapper -->
                <div class="content-wrapper">

                    <!-- Content -->

                    @yield('content')
                    <!-- / Content -->




                    <!-- Footer -->
                    @include('layouts.admin_include.footer')
                    <!-- / Footer -->


                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>



        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>


    </div>
    <!-- / Layout wrapper -->







    <!-- Core JS -->
     {{-- Font awesome --}}
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('admin-asset/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('admin-asset/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('admin-asset/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('admin-asset/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('admin-asset/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('admin-asset/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('admin-asset/js/main.js') }}"></script>


    <script src="{{ asset('admin-asset/js/jquery.dataTables.min.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('admin-asset/js/dashboards-analytics.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="../../../buttons.github.io/buttons.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/nfd45xwyplrjfw195pwfkplzpn4e5e01j7oj6bszbpryfv7t/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    @yield('script')

</body>

</html>
