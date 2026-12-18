<div>
    <ul class="nav-main">
        @if(Auth::user()->role == 'admin')
        <li class="nav-main-heading" style="margin-top: -20px;">Dashboard</li>
        @endif
        <li class="nav-main-item">
            <a class="nav-main-link {{ Request::is('superuser','admin') ? 'active' : '' }}" href="{{ Auth::user()->role == 'admin' ? '/superuser' : '/admin' }}">
                <i class="nav-main-link-icon fa fa-home"></i>
                <span class="nav-main-link-name">Beranda</span>
            </a>
        </li>
        @if(Auth::user()->role == 'admin')
        <li class="nav-main-heading">Menu</li>
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('superuser/pelanggan','superuser/pelanggan/*') ? 'active' : ''}}" href="/superuser/pelanggan">
                <i class="nav-main-link-icon fa fa-users"></i>
                <span class="nav-main-link-name">Pelanggan</span>
            </a>
        </li>
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('superuser/pembayaran') ? 'active' : ''}}" href="/superuser/pembayaran">
                <i class="nav-main-link-icon fa fa-dollar-sign"></i>
                <span class="nav-main-link-name">Pembayaran</span>
            </a>
        </li>
        @elseif(Auth::user()->role == 'user')
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('momen','momen/*') ? 'active' : ''}}" href="/momen">
                <i class="nav-main-link-icon far fa-heart"></i>
                <span class="nav-main-link-name">Momen</span>
            </a>
        </li>
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('filemanager') ? 'active' : ''}}" href="/filemanager">
                <i class="nav-main-link-icon far fa-clone"></i>
                <span class="nav-main-link-name">File Manager</span>
            </a>
        </li>
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('sampah') ? 'active' : ''}}" href="/sampah">
                <i class="nav-main-link-icon far fa-trash-alt"></i>
                <span class="nav-main-link-name">Sampah</span>
            </a>
        </li>
        <li class="nav-main-heading">Spesial</li>
        <li class="nav-main-item">
            <a class="nav-main-link {{Request::is('undangan') ? 'active' : ''}}" href="/undangan">
                <i class="nav-main-link-icon fa fa-envelope-open-text"></i>
                <span class="nav-main-link-name">Undangan Pernikahan</span>
            </a>
        </li>
        @endif
    </ul>
    @if(Auth::user()->role == 'user')
    <div class="border-top">
        <span class="d-block mb-1 mt-3"><i class="fa fa-cloud me-1"></i> <span class="fw-normal">Penyimpanan</span></span>
        <div class="progress mt-3 mb-3">
            <div class="progress-bar" role="progressbar" style="width: 30%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                <span class="fs-sm fw-semibold">30%</span>
            </div>
        </div>
        <span class="fw-normal text-muted">11,76 GB dari 15 GB telah digunakan</span>
    </div>
    @endif
</div>
