<div>
    <header class="main-nav">
        <div class="sidebar-user text-center">
            <a class="setting-primary" href="javascript:void(0)">
                <i class="fa-light fa-gear"></i>
            </a>
            <img class="img-90 rounded-circle" src="{{ asset('assets/admin/images/dashboard/1.png') }}" alt="">
            <h6 class="mt-3 f-14 f-w-600">{{ auth()->user()->name }}</h6>
            <p class="mb-0 font-roboto">{{ auth()->user()->role == 1 ? 'Superuser' : 'Administrator' }}</p>
        </div>
        <nav>
            <div class="main-navbar">
                <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                <div id="mainnav">
                    <ul class="nav-menu custom-scrollbar">
                        <li class="back-btn">
                            <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
                        </li>
                        <li class="sidebar-main-title">
                            <div>
                                <h6>General</h6>
                            </div>
                        </li>
                        <li>
                            <a class="nav-link menu-title link-nav {{ Request::is('admin') ? 'active' : '' }}" href="/admin">
                                <i class="fa-light fa-house-chimney me-2"></i><span>Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-main-title">
                            <div>
                                <h6>Menu</h6>
                            </div>
                        </li>
                        <li class="dropdown">
                            <a class="nav-link menu-title {{ Request::is('admin/berita/*') ? 'active' : '' }}" href="javascript:void(0)">
                                <i class="fa-light fa-newspaper me-2"></i><span>Berita</span>
                            </a>
                            <ul class="nav-submenu menu-content">
                                <li><a href="/admin/berita/kategori" class="{{ Request::is('admin/berita/kategori') ? 'active' : '' }}">Kategori</a></li>
                                <li><a href="/admin/berita/data" class="{{ Request::is('admin/berita/data') ? 'active' : '' }}">Data</a></li>
                            </ul>
                        </li>
                        <li class="sidebar-main-title">
                            <div>
                                <h6>Lainnya</h6>
                            </div>
                        </li>
                        <li>
                            <a class="nav-link menu-title link-nav {{ Request::is('admin/konfigurasi/*') ? 'active' : '' }}" href="/admin/konfigurasi/instagram">
                                <i class="fa-light fa-gears me-2"></i><span>Konfigurasi</span>
                            </a>
                        </li>
                        {{--<li class="dropdown">
                            <a class="nav-link menu-title" href="javascript:void(0)">
                                <i data-feather="home"></i><span>Dashboard</span>
                            </a>
                            <ul class="nav-submenu menu-content">
                                <li><a href="index.html">Default</a></li>
                            </ul>
                        </li>--}}
                    </ul>
                </div>
                <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
            </div>
        </nav>
    </header>
</div>
