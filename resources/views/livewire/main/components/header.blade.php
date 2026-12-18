<div>
    <header>
        <div class="navbar-top">
            <div class="container">
                <div class="d-flex align-items-center my-2">
                    <div class="me-3">
                        <span class="badge bg-primary p-2 px-3 text-white">Breaking News</span>
                    </div>
                    <div class="tiny-slider arrow-end arrow-xs arrow-bordered arrow-round">
                        <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true" data-gutter="0" data-arrow="true" data-dots="false" data-items="1">
                            @foreach($news->take(3) as $result)
                            <div><a href="/berita/{{ $result->slug }}" class="text-reset btn-link"><span class="d-lg-none d-sm-block">{{ \Str::limit($result->nama, 30) }}</span><span class="d-none d-lg-block">{{ \Str::limit($result->nama, 100) }}</span></a></div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="border-bottom border-2 border-primary opacity-1"></div>
            </div>
        </div>
        <div>
            <div class="container">
                <div class="d-sm-flex justify-content-sm-between align-items-sm-center my-2">
                    <a class="navbar-brand d-block" href="/">
                        <img class="navbar-brand-item light-mode-item" src="{{ asset('assets/svg/logo-dark.svg') }}" style="height: 46px" alt="logo">
                        <img class="navbar-brand-item dark-mode-item" src="{{ asset('assets/svg/logo-light.svg') }}" style="height: 46px" alt="logo">
                    </a>
                    <div class="d-none d-lg-block">
                        <a href="https://medayumakmur.mediatama.info/" class="card-img-flash d-block">
                            <img class="rounded-3" src="{{ asset('storage/upload/ONS3en0uM1wBRC9ThtXTlJgpT59mPwtZepwb3Wrn.jpg') }}" style="width: 720px;">
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="navbar-dark navbar-sticky header-static">
            <nav class="navbar navbar-expand-lg ">
                <div class="container">
                    <div class="w-100 bg-dark d-flex rounded-3">
                        <button class="navbar-toggler me-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="text-muted h6 ps-3">Menu</span>
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarCollapse">
                            <ul class="navbar-nav navbar-nav-scroll navbar-lh-sm">
                                <li class="nav-item"> <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">Beranda</a></li>
                                <!-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="homeMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Kategori</a>
                                    <ul class="dropdown-menu" aria-labelledby="homeMenu">
                                        @foreach($categories as $result)
                                        <li> <a class="dropdown-item" href="/berita/kategori/{{ $result->nama }}">{{ $result->nama }}</a></li>
                                        @endforeach
                                    </ul>
                                </li> -->
                                <li class="nav-item"> <a class="nav-link {{ Request::is('berita','berita/*') ? 'active' : '' }}" href="/berita">Berita</a></li>
                                <!-- <li class="nav-item"> <a class="nav-link {{ Request::is('quotes') ? 'active' : '' }}" href="/quotes">Quotes</a></li> -->
                            </ul>
                        </div>
                        <div class="nav flex-nowrap align-items-center me-2">
                            <div class="nav-item dropdown nav-search dropdown-toggle-icon-none">
                                <a class="nav-link text-uppercase dropdown-toggle" role="button" href="#" id="navSearch" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-search fs-4"> </i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end shadow rounded p-2">
                                    <form class="input-group" wire:submit.prevent="search">
                                        <input class="form-control border-warning" type="search" wire:model.defer="search" placeholder="Cari Berita...">
                                        <button class="btn btn-warning m-0" type="submit">Cari</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>
</div>
