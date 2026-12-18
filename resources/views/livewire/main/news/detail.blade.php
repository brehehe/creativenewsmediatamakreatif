<div>
    @section('title',"$item->nama")
    @section('image'){{ asset('storage/'.$item->album_foto) }}@endsection
    @section('keywords',"$item->nama")
    @section('description'){!! Str::limit(strip_tags($item->deskripsi), $limit = 150, $end = '...') !!}@endsection
    @section('article')
    <meta property="article:published_time" content="{{ $item->created_at }}">
    <meta property="article:published_time" content="{{ $item->updated_at }}">
    <meta property="article:author" content="{{ $item->user->name }}">
    @endsection
    <section class="pt-4 pb-0">
        <div class="container position-relative" data-sticky-container="">
            <div class="row">
                <div class="col-lg-9 mb-5">
                    <a href="#" class="badge bg-danger mb-2"><i class="fas fa-circle me-2 small fw-bold"></i>{{ $item->category->nama }}</a>
                    <h1>{{ $item->nama }}</h1>
                    <img src="{{ asset('storage/'.$item->album_foto) }}" class="w-100 rounded-3 mb-2">
                    {!! $item->deskripsi !!}
                    <div class="mt-5">
                        <h2 class="my-3"><i class="bi bi-symmetry-vertical me-2"></i>Related post</h2>
                        <div class="tiny-slider arrow-hover arrow-blur arrow-white arrow-round">
                            <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true" data-gutter="24" data-arrow="true" data-dots="false" data-items-xl="2" data-items-xs="1">
                                @foreach($news->take(6) as $result)
                                <div class="card">
                                    <div class="position-relative">
                                        <img class="card-img" src="{{ asset('storage/'.$result->album_foto) }}" alt="{{ $result->nama }}" style="height: 272px;object-fit: cover;background-position: center center;">
                                        <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                                            <div class="w-100 mt-auto">
                                                <a href="javascript:void(0)" class="badge bg-primary mb-2"><i class="fas fa-circle me-2 small fw-bold"></i>{{ $result->category->nama }}</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body px-0 pt-3">
                                        <h5 class="card-title">
                                            <a href="/berita/{{ $result->slug }}" class="btn-link text-reset stretched-link fw-bold">{{ \Str::limit($result->nama, 60) }}</a>
                                        </h5>
                                        <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                                            <li class="nav-item">
                                                <div class="nav-link">
                                                    <div class="d-flex align-items-center position-relative">
                                                        <div class="avatar avatar-xs">
                                                            <img class="avatar-img rounded-circle" src="{{ asset('assets/images/anis.jpg') }}" alt="{{ $result->user->name }}">
                                                        </div>
                                                        <span class="ms-3">by {{ $result->user->name }}</span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="nav-item">{{ \Carbon\Carbon::createFromTimestamp(strtotime($result->created_at))->isoFormat('MMMM DD, Y') }}</li>
                                        </ul>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex py-4">
                        <div class="avatar avatar-xxl me-4">
                            <img class="avatar-img rounded-circle" src="{{ asset('assets/images/anis.jpg') }}" alt="avatar">
                        </div>
                        <div>
                            <div class="d-sm-flex align-items-center justify-content-between">
                                <div>
                                    <h4 class="m-0"><a href="#" class="text-reset">{{ $item->user->name }}</a></h4>
                                    <small>An writer at Creativenews</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div data-sticky="" data-margin-top="80" data-sticky-for="991">
                        <h4>Bagikan :</h4>
                        <ul class="nav text-white-force">
                            <li class="nav-item">
                                <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-facebook" href="http://www.facebook.com/sharer.php?u={{ url()->full() }}" onclick="window.open(this.href, 'facebookwindow','left=20,top=20,width=600,height=700,toolbar=0,resizable=1'); return false;">
                                    <i class="fab fa-facebook-square align-middle"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-twitter"  href="http://twitter.com/intent/tweet?text={{ $item->nama }}%0AKlik%20untuk%20baca%20%3A%0A{{ url()->full() }}" onclick="window.open(this.href, 'twitterwindow','left=20,top=20,width=600,height=300,toolbar=0,resizable=1'); return false;">
                                    <i class="fab fa-twitter-square align-middle"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-linkedin" href="http://www.linkedin.com/shareArticle?url={{ url()->full() }}&title={{ $item->nama }}" onclick="window.open(this.href, 'linkedinwindow','left=20,top=20,width=600,height=700,toolbar=0,resizable=1'); return false;">
                                    <i class="fab fa-linkedin align-middle"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-success" href="https://api.whatsapp.com/send/?phone&text={{ url()->full() }}" onclick="window.open(this.href, 'whatsappwindow','left=20,top=20,width=600,height=700,toolbar=0,resizable=1'); return false;">
                                    <i class="fab fa-whatsapp align-middle"></i>
                                </a>

                            </li>
                            <li class="nav-item">
                                <a class="nav-link icon-md rounded-circle me-2 mb-2 p-0 fs-5 bg-primary" href="https://t.me/share/url?url={{ url()->full() }}" onclick="window.open(this.href, 'telegramwindow','left=20,top=20,width=600,height=700,toolbar=0,resizable=1'); return false;">
                                    <i class="fab fa-telegram align-middle"></i>
                                </a>
                            </li>
                        </ul>
                        <div class="mt-4">
                            <a href="https://wa.me/6289616796226" class="d-block card-img-flash">
                                <img src="{{ asset('assets/images/iklan.jpg') }}" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
