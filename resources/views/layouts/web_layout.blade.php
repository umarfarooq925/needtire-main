<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Need Tire</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @if(isset($content))
    <meta name="description" content="{{$content}}">
    <meta name="keywords" content="{{$content}}">
    @else
    <meta name="description" content="">
    <meta name="keywords" content="">
    @endif

    <meta name="csrf-token" content="{{ csrf_token() }}" />
    {!! RecaptchaV3::initJs() !!}
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('admin-img/favicon.png') }}">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/jarallax.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/odometer.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('web-asset/web-css/select2.css') }}">
    <link href="{{ asset('/css/toastr.min.css') }}" rel="stylesheet">


    {{-- Slider --}}
</head>

<body>


    <!-- preloader-start -->

    {{-- <div class="preloader">
        <div class="meter">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
            <div class="subline"></div>
            <div class="subline"></div>
            <div class="subline"></div>
            <div class="subline"></div>
            <div class="subline"></div>
            <div class="loader-circle-1">
                <div class="loader-circle-2"></div>
            </div>
            <span class="loadtext">Loading</span>
        </div>
    </div> --}}

    <!-- preloader-end -->

    @include('layouts.web_include.header')

    @yield('content')

    @include('layouts.web_include.footer')




     {{-- Live Chat Support --}}
    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/62a115d37b967b1179939163/1g52jqgus';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->


    <!-- JS here -->
    {{-- <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script> --}}
    <script src="{{ asset('web-asset/web-js/vendor/jquery-3.5.0.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/popper.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/jquery.odometer.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/jquery.accrue.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/jquery.appear.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/jarallax.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/slick.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/ajax-form.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/wow.min.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/aos.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/plugins.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/main.js') }}"></script>
    <script src="{{ asset('web-asset/web-js/select2.js') }}"></script>

    <script src="{{ asset('js/sweetalert.min.js') }}" ></script>

    <script src="{{ asset('js/toastr.min.js') }}" ></script>

    <script src="https://kit.fontawesome.com/5d19bd8780.js" crossorigin="anonymous"></script>

    {{-- Acima integration js --}}

    <script src="https://ecom.sandbox.acimacredit.com/js/acima.min.js"></script>

    {{-- Custom js --}}
    <script src="{{ asset('filter/filter.js') }}"></script>

    {!! Toastr::message() !!}

<script>
    function messageToaster(messageType,message,title)
    {
        Command: toastr[messageType](message,title)

        toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
        }
    }
    </script>
    @yield('script')
</body>

</html>


