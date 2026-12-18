<div>
    @section('title','Creativenews - Tempatnya Berita Kreatif')
    @section('image'){{ asset('assets/icon.png') }}@endsection
    @section('description',"Sebuah portal web yang berisi berita dan artikel kreatif di Indonesia. Berbeda dari situs-situs berita berbahasa Indonesia lainnya")
    <section class="py-4 card-grid" wire:ignore>
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    @foreach($news->take(1) as $result)
                    <div class="card card-overlay-bottom card-bg-scale h-400 h-lg-560 rounded-3" style="background-image:url({{ asset('storage/'.$result->album_foto) }}); background-position: center center; background-size: cover;">
                        <div class="card-img-overlay d-flex flex-column p-3 p-sm-5">
                            <div class="w-100 mt-auto">
                                <div class="col">
                                    <a href="javascript:void(0)" class="badge bg-primary mb-2"><i class="fas fa-circle me-2 small fw-bold"></i>{{ $result->category->nama }}</a>
                                    <h2 class="text-white display-5"><a href="/berita/{{ $result->slug }}" class="btn-link text-reset stretched-link fw-normal">{{ \Str::limit($result->nama, 40) }}</a></h2>
                                    <p class="text-white">{!! Str::limit(strip_tags($result->deskripsi), $limit = 100, $end = '...') !!}</p>
                                    <ul class="nav nav-divider text-white-force align-items-center">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center text-white position-relative">
                                                    <div class="avatar avatar-sm">
                                                        <img class="avatar-img rounded-circle" src="{{ asset('assets/images/anis.jpg') }}" alt="{{ $result->user->name }}">
                                                    </div>
                                                    <span class="ms-3">by {{ $result->user->name }}</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">{{ \Carbon\Carbon::createFromTimestamp(strtotime($result->created_at))->isoFormat('MMMM DD, Y') }}</li>
                                        <li class="nav-item">{{ $result->updated_at->diffForHumans(); }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="col-lg-5 mt-5 mt-lg-0">
                    @foreach($news->skip(1)->take(4) as $result)
                    <div class="card mb-4">
                        <div class="row g-3">
                            <div class="col-4">
                                <img class="rounded-3 w-100" src="{{ asset('storage/'.$result->album_foto) }}" style="height: 110px;object-fit: cover;background-position: center center;" alt="">
                            </div>
                            <div class="col-8">
                                <a href="#" class="badge bg-primary mb-2"><i class="fas fa-circle me-2 small fw-bold"></i>{{ $result->category->nama }}</a>
                                <h6><a href="/berita/{{ $result->slug }}" class="btn-link text-reset stretched-link fw-bold">{{ \Str::limit($result->nama, 60) }}</a></h6>
                                <ul class="nav nav-divider align-items-center small">
                                    <li class="nav-item">
                                        <div class="nav-link">
                                            <div class="d-flex align-items-center position-relative">
                                                <div class="avatar avatar-xs">
                                                    <img class="avatar-img rounded-circle" src="{{ asset('assets/images/anis.jpg') }}" alt="avatar">
                                                </div>
                                                <span class="ms-3">by {{ $result->user->name }}</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="nav-item">{{ \Carbon\Carbon::createFromTimestamp(strtotime($result->created_at))->isoFormat('MMMM DD, Y') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <section class="py-0" wire:ignore>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="tiny-slider arrow-blur arrow-round rounded-3 overflow-hidden">
                        <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true" data-gutter="24" data-arrow="true" data-dots="false" data-items-xl="4" data-items-lg="3" data-items-md="3" data-items-sm="2" data-items-xs="1">
                            @foreach($news->skip(5)->take(5) as $result)
                            <div>
                                <div class="card card-overlay-bottom card-img-scale">
                                    <img class="card-img" src="{{ asset('storage/'.$result->album_foto) }}" style="height: 366px;object-fit: cover;background-position: center center;" alt="">
                                    <div class="card-img-overlay d-flex flex-column p-3 p-sm-4">
                                        <div>
                                            <a href="javascript:void(0)" class="badge bg-primary"><i class="fas fa-circle me-2 small fw-bold"></i>{{ $result->category->nama }}</a>
                                        </div>
                                        <div class="w-100 mt-auto">
                                            <h4 class="text-white"><a href="/berita/{{ $result->slug }}" class="btn-link text-reset stretched-link">{{ \Str::limit($result->nama, 38) }}</a></h4>
                                            <ul class="nav nav-divider text-white-force align-items-center d-none d-sm-inline-block small">
                                                <li class="nav-item position-relative">
                                                    <div class="nav-link">by {{ $result->user->name }}
                                                    </div>
                                                </li>
                                                <li class="nav-item">{{ \Carbon\Carbon::createFromTimestamp(strtotime($result->created_at))->isoFormat('MMMM DD, Y') }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="position-relative">
        <div class="container" data-sticky-container="">
            <div class="row">
                <div class="col-lg-9">
                    <div class="mb-4">
                        <h2 class="m-0"><i class="bi bi-hourglass-top me-2"></i>Today's top highlights</h2>
                        <p>Latest breaking news, pictures, videos, and special reports</p>
                    </div>
                    <div class="row gy-4">
                        @foreach($news->skip(10)->take($show) as $result)
                        <div class="col-sm-6">
                            <div class="card">
                                <div class="position-relative">
                                    <img class="card-img w-100" src="{{ asset('storage/'.$result->album_foto) }}" style="height: 300px;object-fit: cover;background-position: center center;" alt="Card image">
                                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                        <div class="w-100 mt-auto">
                                            <a href="javascript:void(0)" class="badge bg-warning mb-2"><i class="fas fa-circle me-2 small fw-bold"></i>{{ $result->category->nama }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-3">
                                    <h4 class="card-title"><a href="/berita/{{ $result->slug }}" class="btn-link text-reset fw-bold">{{ \Str::limit($result->nama, 60) }}</a></h4>
                                    <p class="card-text">{!! Str::limit(strip_tags($result->deskripsi), $limit = 100, $end = '...') !!}</p>
                                    <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                                        <li class="nav-item">
                                            <div class="nav-link">
                                                <div class="d-flex align-items-center position-relative">
                                                    <div class="avatar avatar-xs">
                                                        <img class="avatar-img rounded-circle" src="{{ asset('assets/images/anis.jpg') }}" alt="avatar">
                                                    </div>
                                                    <span class="ms-3">by {{ $result->user->name }}</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="nav-item">{{ \Carbon\Carbon::createFromTimestamp(strtotime($result->created_at))->isoFormat('MMMM DD, Y') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @if($show != 16)
                        <div class="col-12 text-center mt-5">
                            <button class="btn btn-primary-soft" wire:click="load">Load more post <i class="bi bi-arrow-down-circle ms-2 align-middle"></i></button>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-3 mt-5 mt-lg-0" wire:ignore>
                    <div data-sticky="" data-margin-top="80" data-sticky-for="767">
                        <div class="row g-2">
                            <div class="col-12">
                                <h5 class="mt-5 mb-3">Cek Instagram Creativenews.id</h5>
                                <blockquote class="instagram-media" data-instgrm-captioned data-instgrm-permalink="https://www.instagram.com/p/CW2NmORlXGg/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14" style=" background:#FFF; border:0; border-radius:3px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin: 1px; max-width:540px; min-width:326px; padding:0; width:99.375%; width:-webkit-calc(100% - 2px); width:calc(100% - 2px);"><div style="padding:16px;"> <a href="https://www.instagram.com/p/CW2NmORlXGg/?utm_source=ig_embed&amp;utm_campaign=loading" style=" background:#FFFFFF; line-height:0; padding:0 0; text-align:center; text-decoration:none; width:100%;" target="_blank"> <div style=" display: flex; flex-direction: row; align-items: center;"> <div style="background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 40px; margin-right: 14px; width: 40px;"></div> <div style="display: flex; flex-direction: column; flex-grow: 1; justify-content: center;"> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 100px;"></div> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 60px;"></div></div></div><div style="padding: 19% 0;"></div> <div style="display:block; height:50px; margin:0 auto 12px; width:50px;"><svg width="50px" height="50px" viewBox="0 0 60 60" version="1.1" xmlns="https://www.w3.org/2000/svg" xmlns:xlink="https://www.w3.org/1999/xlink"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><g transform="translate(-511.000000, -20.000000)" fill="#000000"><g><path d="M556.869,30.41 C554.814,30.41 553.148,32.076 553.148,34.131 C553.148,36.186 554.814,37.852 556.869,37.852 C558.924,37.852 560.59,36.186 560.59,34.131 C560.59,32.076 558.924,30.41 556.869,30.41 M541,60.657 C535.114,60.657 530.342,55.887 530.342,50 C530.342,44.114 535.114,39.342 541,39.342 C546.887,39.342 551.658,44.114 551.658,50 C551.658,55.887 546.887,60.657 541,60.657 M541,33.886 C532.1,33.886 524.886,41.1 524.886,50 C524.886,58.899 532.1,66.113 541,66.113 C549.9,66.113 557.115,58.899 557.115,50 C557.115,41.1 549.9,33.886 541,33.886 M565.378,62.101 C565.244,65.022 564.756,66.606 564.346,67.663 C563.803,69.06 563.154,70.057 562.106,71.106 C561.058,72.155 560.06,72.803 558.662,73.347 C557.607,73.757 556.021,74.244 553.102,74.378 C549.944,74.521 548.997,74.552 541,74.552 C533.003,74.552 532.056,74.521 528.898,74.378 C525.979,74.244 524.393,73.757 523.338,73.347 C521.94,72.803 520.942,72.155 519.894,71.106 C518.846,70.057 518.197,69.06 517.654,67.663 C517.244,66.606 516.755,65.022 516.623,62.101 C516.479,58.943 516.448,57.996 516.448,50 C516.448,42.003 516.479,41.056 516.623,37.899 C516.755,34.978 517.244,33.391 517.654,32.338 C518.197,30.938 518.846,29.942 519.894,28.894 C520.942,27.846 521.94,27.196 523.338,26.654 C524.393,26.244 525.979,25.756 528.898,25.623 C532.057,25.479 533.004,25.448 541,25.448 C548.997,25.448 549.943,25.479 553.102,25.623 C556.021,25.756 557.607,26.244 558.662,26.654 C560.06,27.196 561.058,27.846 562.106,28.894 C563.154,29.942 563.803,30.938 564.346,32.338 C564.756,33.391 565.244,34.978 565.378,37.899 C565.522,41.056 565.552,42.003 565.552,50 C565.552,57.996 565.522,58.943 565.378,62.101 M570.82,37.631 C570.674,34.438 570.167,32.258 569.425,30.349 C568.659,28.377 567.633,26.702 565.965,25.035 C564.297,23.368 562.623,22.342 560.652,21.575 C558.743,20.834 556.562,20.326 553.369,20.18 C550.169,20.033 549.148,20 541,20 C532.853,20 531.831,20.033 528.631,20.18 C525.438,20.326 523.257,20.834 521.349,21.575 C519.376,22.342 517.703,23.368 516.035,25.035 C514.368,26.702 513.342,28.377 512.574,30.349 C511.834,32.258 511.326,34.438 511.181,37.631 C511.035,40.831 511,41.851 511,50 C511,58.147 511.035,59.17 511.181,62.369 C511.326,65.562 511.834,67.743 512.574,69.651 C513.342,71.625 514.368,73.296 516.035,74.965 C517.703,76.634 519.376,77.658 521.349,78.425 C523.257,79.167 525.438,79.673 528.631,79.82 C531.831,79.965 532.853,80.001 541,80.001 C549.148,80.001 550.169,79.965 553.369,79.82 C556.562,79.673 558.743,79.167 560.652,78.425 C562.623,77.658 564.297,76.634 565.965,74.965 C567.633,73.296 568.659,71.625 569.425,69.651 C570.167,67.743 570.674,65.562 570.82,62.369 C570.966,59.17 571,58.147 571,50 C571,41.851 570.966,40.831 570.82,37.631"></path></g></g></g></svg></div><div style="padding-top: 8px;"> <div style=" color:#3897f0; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:550; line-height:18px;">Lihat postingan ini di Instagram</div></div><div style="padding: 12.5% 0;"></div> <div style="display: flex; flex-direction: row; margin-bottom: 14px; align-items: center;"><div> <div style="background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(0px) translateY(7px);"></div> <div style="background-color: #F4F4F4; height: 12.5px; transform: rotate(-45deg) translateX(3px) translateY(1px); width: 12.5px; flex-grow: 0; margin-right: 14px; margin-left: 2px;"></div> <div style="background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(9px) translateY(-18px);"></div></div><div style="margin-left: 8px;"> <div style=" background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 20px; width: 20px;"></div> <div style=" width: 0; height: 0; border-top: 2px solid transparent; border-left: 6px solid #f4f4f4; border-bottom: 2px solid transparent; transform: translateX(16px) translateY(-4px) rotate(30deg)"></div></div><div style="margin-left: auto;"> <div style=" width: 0px; border-top: 8px solid #F4F4F4; border-right: 8px solid transparent; transform: translateY(16px);"></div> <div style=" background-color: #F4F4F4; flex-grow: 0; height: 12px; width: 16px; transform: translateY(-4px);"></div> <div style=" width: 0; height: 0; border-top: 8px solid #F4F4F4; border-left: 8px solid transparent; transform: translateY(-4px) translateX(8px);"></div></div></div> <div style="display: flex; flex-direction: column; flex-grow: 1; justify-content: center; margin-bottom: 24px;"> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 224px;"></div> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 144px;"></div></div></a><p style=" color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; line-height:17px; margin-bottom:0; margin-top:8px; overflow:hidden; padding:8px 0 7px; text-align:center; text-overflow:ellipsis; white-space:nowrap;"><a href="https://www.instagram.com/p/CW2NmORlXGg/?utm_source=ig_embed&amp;utm_campaign=loading" style=" color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:normal; line-height:17px; text-decoration:none;" target="_blank">Sebuah kiriman dibagikan oleh Creativenews (@creativenews.id)</a></p></div></blockquote> <script async src="//www.instagram.com/embed.js"></script>
                            </div>
                            <div class="col-6">
                                <a href="https://www.instagram.com/creativenews.id/" class="bg-instagram-gradient rounded text-center text-white-force p-3 d-block">
                                    <i class="fab fa-instagram fs-5 mb-2"></i>
                                    <h6 class="m-0">Follow Us</h6>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="https://www.youtube.com/channel/UCvKUTTVgfX37w-K2izvEk9g" class="bg-youtube rounded text-center text-white-force p-3 d-block">
                                    <i class="fab fa-youtube-square fs-5 mb-2"></i>
                                    <h6 class="m-0">Subscribe</h6>
                                </a>
                            </div>
                        </div>
                        <div>
                            <h5 class="mt-5 mb-3"></h5>
                            <div class="d-flex position-relative mb-3">
                                
                            </div>
                            <div class="d-flex position-relative mb-3">
                            </div>
                            <div class="d-flex position-relative mb-3">
                            </div>
                            <div class="d-flex position-relative mb-3">
                            </div>
                            <div class="d-flex position-relative mb-3">
                            </div>
                            <div class="d-flex position-relative mb-3">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
