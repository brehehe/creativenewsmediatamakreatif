<!DOCTYPE html>
<html lang="id">

<head>
    <script type='text/javascript' src='//pl17175310.safestgatetocontent.com/55/ac/d2/55acd2932842d457ccf28be075651ee8.js'></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title')</title>
    <!-- SEO -->
    <link rel="canonical" href="{{ url()->full() }}">
    <meta name="author" content="PT Mediatama Kreatif Solusindo">
    <meta name="keywords" content="Berita, Berita Kreatif, News, Creativenews, @yield('keywords')">
    <meta name="description" content="@yield('description')">
    <meta name="msapplication-TileImage" content="@yield('image')">
    <meta property="og:url" content="{{ url()->full() }}">
    <meta property="og:site_name" content="Creativenews">
    <meta property="og:title" content="@yield('title')">
    <meta property="og:type" content="article">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:image" itemprop="image" content="@yield('image')">
    <meta property="og:image:url" content="@yield('image')">
    <meta property="og:image:secure_url" content="@yield('image')">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="300">
    <meta property="og:image:height" content="300">
    @yield('article')
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;700&family=Rubik:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/main/vendor/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/main/vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/main/vendor/tiny-slider/tiny-slider.css') }}">
    <!-- Theme CSS -->
    <link id="style-switch" rel="stylesheet" type="text/css" href="{{ asset('assets/main/css/style.css') }}">
    @livewireStyles
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6144629100750569"
     crossorigin="anonymous"></script>
</head>

<body>
    @livewire('main.components.header')
    <main>
        @yield('content')    
    </main>
    @livewire('main.components.footer')
    @livewireScripts
    <!-- Back to top -->
    <div class="back-top"><i class="bi bi-arrow-up-short"></i></div>
    <!-- JS libraries, plugins and custom scripts -->
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/main/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Vendors -->
    <script src="{{ asset('assets/main/vendor/tiny-slider/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/main/vendor/sticky-js/sticky.min.js') }}"></script>
    <!-- Template Functions -->
    
    <script src="{{ asset('assets/main/js/functions.js') }}"></script>
    
</body>

</html>
