<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>@yield('title')Visual Story Assistant</title>
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    <!-- CSS Internal -->
    <link rel="stylesheet" id="css-main" href="{{ asset('assets/admin/css/oneui.min-5.1.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/js/plugins/slick-carousel/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/js/plugins/slick-carousel/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/js/plugins/magnific-popup/magnific-popup.css') }}">
    <!-- CSS Eksternal -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v6.0.0-beta2/css/all.css">
    <!-- Styles -->
    <style type="text/css">
    body.modal-open {
        pointer-events: none;
    }

    .block-content.scroll {
        max-height: calc(100vh - 180px);
        overflow-y: auto;
    }

    ::placeholder {
        color: grey !important;
        opacity: 0.6 !important;
    }

    img {
        object-fit: contain !important;
    }

    .perpage {
        font-size: .730rem;
        font-weight: 600;
        line-height: 1.75rem;
        text-transform: uppercase;
        letter-spacing: .0625rem;
    }

    @media only screen and (min-width: 768px) {
        .header-custom {
            width: 84%;
        }
    }

    </style>
    @yield('style')
    @livewireStyles
</head>

<body>
    @guest
    @else
    <div id="page-container" class="sidebar-o sidebar-dark enable-page-overlay side-scroll page-header-fixed page-header-dark dark-mode">
        <nav id="sidebar" aria-label="Main Navigation">
            <div class="content-header">
                @if(Auth::user()->role == 'admin')
                <a class="fw-semibold text-dual" href="/">
                    <span class="smini-visible">
                        <span class="fs-5 tracking-wider">AP</span>
                    </span>
                    <span class="smini-hide fs-5 tracking-wider">Admin Panel</span>
                </a>
                @elseif(Auth::user()->role == 'user')
                <a class="fw-semibold text-dual" href="/">
                    <span class="smini-visible">
                        <span class="fs-5 tracking-wider">VSA</span>
                    </span>
                    <span class="smini-hide tracking-wider">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <img src="{{ asset('assets/icon/Virtual Story Assistant.png') }}" style="width: 45px" alt="Virtual Story Assistant">
                            </div>
                            <div class="flex-grow-1 ms-2" style="font-size: 24px">
                                VSA
                            </div>
                        </div>
                    </span>
                </a>
                @endif
                <div>
                    <a class="d-lg-none btn btn-sm btn-alt-secondary ms-1" data-toggle="layout" data-action="sidebar_close" href="javascript:void(0)">
                        <i class="fa fa-fw fa-times"></i>
                    </a>
                </div>
            </div>
            <div class="js-sidebar-scroll">
                <div class="content-side">
                    <livewire:admin.navigation>
                </div>
            </div>
        </nav>
        @if(Auth::user()->role == 'admin')
        <header id="page-header">
            <div class="content-header">
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-sm btn-alt-secondary me-2 d-lg-none" data-toggle="layout" data-action="sidebar_toggle">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-alt-secondary me-2 d-none d-lg-inline-block" data-toggle="layout" data-action="sidebar_mini_toggle">
                        <i class="fa fa-fw fa-ellipsis-v"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center">
                    <div class="dropdown d-inline-block ms-2">
                        <button type="button" class="btn btn-sm btn-alt-secondary d-flex align-items-center" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="ms-2">{{ Auth::user()->name }}</span>
                            <i class="fa fa-fw fa-angle-down ms-1"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-end p-0 border-0" aria-labelledby="page-header-user-dropdown">
                            <livewire:auth.logout>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        @elseif(Auth::user()->role == 'user')
        <div class="content header-custom" style="background-color: rgba(31,41,55,.95);padding-top: 1.04rem;padding-bottom: 1.04rem;position: fixed;z-index: 9999;">
            <div class="row">
                <div class="col-6">
                    <button type="button" class="btn btn-sm btn-alt-secondary me-2 d-lg-none" data-toggle="layout" data-action="sidebar_toggle">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                    {{--<button type="button" class="btn btn-sm btn-alt-secondary me-2 d-none d-lg-inline-block" data-toggle="layout" data-action="sidebar_mini_toggle">
                        <i class="fa fa-fw fa-ellipsis-v"></i>
                    </button>--}}
                    <button type="button" class="btn btn-sm btn-alt-secondary d-md-none" data-toggle="layout" data-action="header_search_on">
                        <i class="fa fa-fw fa-search"></i>
                    </button>
                    <form class="d-none d-lg-block" action="be_pages_generic_search.html" method="POST">
                        <div class="input-group">
                            <input type="text" class="form-control form-control-alt" placeholder="Telusuri.." id="page-header-search-input2" name="page-header-search-input2">
                            <span class="input-group-text border-0">
                                <i class="fa fa-fw fa-search"></i>
                            </span>
                        </div>
                    </form>
                    <div id="page-header-search" class="overlay-header bg-body-extra-light">
                        <div class="content-header">
                            <form class="w-100" action="be_pages_generic_search.html" method="POST">
                                <div class="input-group">
                                    <button type="button" class="btn btn-alt-danger" data-toggle="layout" data-action="header_search_off">
                                        <i class="fa fa-fw fa-times-circle"></i>
                                    </button>
                                    <input type="text" class="form-control" placeholder="Search or hit ESC.." id="page-header-search-input" name="page-header-search-input">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-6 text-end">
                    <div class="dropdown d-inline-block ms-2">
                        <button type="button" class="btn btn-sm btn-alt-secondary" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="ms-2">{{ Auth::user()->name }}</span>
                            <i class="fa fa-fw fa-angle-down ms-1"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-end p-0 border-0" aria-labelledby="page-header-user-dropdown">
                            <livewire:auth.logout>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @endguest
        @yield('content')
        @guest
        @else
        <footer id="page-footer" class="bg-body-light">
            <div class="content py-3">
                <div class="row fs-sm">
                    <div class="col-6 order-sm-1 py-1 text-start">
                        Hak Cipta &copy; {{ now()->year }}
                    </div>
                    <div class="col-6 order-sm-2 py-1 text-end">
                        <a class="link-fx text-white-75 fw-medium" target="_blank" href="https://mediatama.info">Mediatama Kreatif Solusindo</a>
                    </div>
                </div>
            </div>
        </footer>
        @endguest
    </div>
    <!-- Template By OneUI -->
    @livewireScripts
    {{-- @livewireChartsScripts --}}
    <!-- JAVASCRIPT INTERNAL -->
    <script src="{{ asset('assets/admin/js/oneui.app.min-5.1.js') }}"></script>
    <script src="{{ asset('assets/admin/js/lib/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/plugins/slick-carousel/slick.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/plugins/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
    <!-- JAVASCRIPT EKSTERNAL -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://cdn.ckeditor.com/4.16.1/full/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
    <script>
    function showPassword() {
        var x = document.getElementById("password");
        var i = document.getElementById("changeicon");

        if (x.type === "password") {
            i.setAttribute("class", "fa fa-eye");
            x.type = "text";
        } else {
            i.setAttribute("class", "fa fa-eye-slash");
            x.type = "password";
        }
    }

    One.helpersOnLoad(['jq-slick', 'jq-magnific-popup']);

    window.livewire.on("Popup", () => {
        jQuery('#modal').modal('hide');
    });

    const Toast = Swal.mixin({
        toast: true,
        position: 'bottom-right',
        showConfirmButton: false,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    window.addEventListener('alert', ({ detail: { type, message, timer } }) => {
        Toast.fire({
            icon: type,
            title: message,
            timer: timer
        })
    })

    </script>
    @yield('javascript')
</body>

</html>
