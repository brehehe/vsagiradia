<div>
    <div class="search-full collapse bg-dark p-3 pb-lg-0" id="search-open">
        <div class="container position-relative">
            <div class="row vh-100">
                <div class="d-flex flex-column my-auto py-5 w-100">
                    <form class="form-dark form-line position-relative w-100">
                        <div class="mb-3 input-group-lg input-text-white-stroke mb-0">
                            <input class="form-control font-heading caret-primary mb-0 pe-6" type="text" name="search" placeholder="What are you looking for?">
                            <span class="focus-border"></span>
                        </div>
                        <button type="button" class="position-absolute end-0 top-0 btn pb-3 text-primary-hover h-100">
                            <i class="bi bi-search display-8"></i>
                        </button>
                    </form>
                    <p class="small mt-2 mb-0">e.g. Pelantikan, Pernikahan, Lahiran </p>
                </div>
                <a class="position-fixed top-0 end-0 m-3 m-md-5 btn btn-white btn-round zoom-hover" data-bs-toggle="collapse" href="javascript:void(0)" data-bs-target="#search-open" aria-expanded="true">
                    <i class="fas fa-times p-0"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="modal fade" id="topbarlogin" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary pattern-overlay-7">
                    <div class="modal-title p-3 text-white-force">
                        <h5 class="mb-0">My Account</h5>
                        <p class="mb-0">Nice to see you</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="padding-right: 1.7rem;padding-left: 1.7rem;"></button>
                </div>
                <div class="modal-body">
                    <div class="w-100 p-3">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" placeholder="Username" value="{{ $auth->name }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="E-mail" value="{{ $auth->email }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" placeholder="password" value="{{ $auth->no_telp }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Join Date</label>
                            <input type="text" class="form-control" placeholder="password" value="{{ $auth->created_at }}" disabled>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-12 text-end">
                                <button class="btn btn-danger btn-line" wire:click="logout">Log Out</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <header class="{{ Request::is('/') ? 'navbar-dark navbar-transparent' : 'navbar-light header-static' }}  navbar-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="index.html">
                    @if(Request::is('/'))
                    <img src="{{ asset('assets/icon/VSA.png') }}" class="navbar-brand-item">
                    @else
                    <img src="{{ asset('assets/icon/VSA DARK.png') }}" class="navbar-brand-item">
                    @endif
                </a>
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"> </span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul class="navbar-nav navbar-nav-scroll navbar-nav-scroll mx-auto">
                        <li class="nav-item"> <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">Home</a></li>
                        <li class="nav-item"> <a class="nav-link {{ Request::is('stories','story/*') ? 'active' : '' }}" href="/stories">Stories</a></li>
                        <li class="nav-item"> <a class="nav-link {{ Request::is('gallery') ? 'active' : '' }}" href="/gallery">Gallery</a></li>
                        <li class="nav-item"> <a class="nav-link {{ Request::is('upload') ? 'active' : '' }}" href="/upload">Upload</a></li>
                        {{--<li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="pagesMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Specials</a>
                            <ul class="dropdown-menu" aria-labelledby="pagesMenu">
                                <li> <a class="dropdown-item" href="javascript:void(0)">Undangan Pernikahan</a></li>
                            </ul>
                        </li>--}}
                        <li class="nav-item"> <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="/contact">Contact</a></li>
                    </ul>
                </div>
                <div class="nav flex-nowrap align-items-center">
                    <div class="nav-item">
                        <a class="nav-link ms-2" data-bs-toggle="collapse" href="javascript:void(0)" data-bs-target="#search-open">
                            <i class="fa fa-search fa-fw" style="font-size: 16px;"> </i>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a class="nav-link ms-2" data-bs-toggle="modal" data-bs-target="#topbarlogin">
                            <i class="fa fa-user fa-fw" style="font-size: 16px;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>
</div>
