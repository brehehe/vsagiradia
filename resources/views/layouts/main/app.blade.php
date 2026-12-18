<!DOCTYPE html>
<html lang="en">

<head>
    <title>Visual Story Assistant</title>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="PT Mediatama Kreatif Solusindo">
    <meta name="description" content="Suatu tempat yang cocok dan aman untuk semua momen - momen Anda.">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Reenie+Beanie&family=Rubik:wght@400;500;700&family=Spartan:wght@400;700;900&display=swap">
    <!-- Plugins CSS -->
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v6.0.0-beta2/css/all.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/main/vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/main/vendor/animate/animate.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/main/vendor/tiny-slider/tiny-slider.css') }}">
    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/main/css/style.css') }}">
    <!-- Custom CSS -->
    <style type="text/css">
    .float-btn {
        position: fixed;
        bottom: 15px;
        z-index: 999;
        height: 40px;
        border-radius: 4px;
        color: white;
        transition: all 0.4s;
        box-shadow: 0px 7px;
    }

    a:hover.float-btn {
        color: black;
        background-color: white !important;
        bottom: 11px;
        box-shadow: initial;
    }

    </style>
</head>

<body>
    <div class="preloader">
        <img class="preloader-item" src="{{ asset('assets/main/images/loader/02.gif') }}" alt="Loading">
    </div>
    @livewire('main.components.header')
    @yield('content')
    @livewire('main.components.footer')
    {{--<a href="javascript:void(0)" class="float-btn d-flex align-items-center justify-content-center" style="width: 130px;left: 45%;background-color: #bf2424;"><i class="fad fa-cloud-upload-alt me-2"></i> Upload File</a>
    <a href="javascript:void(0)" class="float-btn d-flex align-items-center justify-content-center" style="width: 40px;right: 55px;background-color: #4dcb5b;"><i class="fab fa-whatsapp" style="font-size: 16px"></i></a>--}}
    <div class="cursor-dot-outline"></div>
    <div class="cursor-dot"></div>
    <div class="back-top">
        <div class="scroll-line"></div>
        <span class="scoll-text">Go Up</span>
    </div>
    @livewireScripts
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/main/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Vendors -->
    <script src="{{ asset('assets/main/vendor/jarallax/jarallax.min.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/tiny-slider/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/glightbox/js/glightbox.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/tilt.js/dist/vanilla-tilt.min.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/sticky-js/sticky.min.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/purecounterjs/dist/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/ityped/index.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/imagesLoaded/imagesloaded.js') }}"></script>
    <!-- Template Functions -->
    <script src="{{ asset('assets/main/js/functions.js') }}"></script>
</body>

</html>
