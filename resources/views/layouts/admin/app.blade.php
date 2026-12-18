<!DOCTYPE html>
<html lang="id">

<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6144629100750569"
     crossorigin="anonymous"></script>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <meta name="author" content="PT Mediatama Kreatif Solusindo">
    <meta name="description" content="Admin Panel">
    <meta name="keywords" content="Admin Panel">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <!-- Font Awesome-->
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v6.0.0-beta2/css/all.css">
    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/chartist.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/date-picker.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/prism.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/vector-map.css') }}">
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/bootstrap.css') }}">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/style.css') }}">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/responsive.css') }}">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css">
    @livewireStyles
</head>

<body>
    @guest
    @else
    <div class="page-wrapper" id="pageWrapper">
        <div class="page-main-header">
            <div class="main-header-right row m-0">
                <div class="main-header-left">
                    <div class="logo-wrapper">
                        <b>Admin Panel</b>
                    </div>
                    <div class="dark-logo-wrapper">
                        <b>Admin Panel</b>
                    </div>
                    <div class="toggle-sidebar">
                        <i class="fa-solid fa-align-center" id="sidebar-toggle"></i>
                    </div>
                </div>
                <div class="nav-right col pull-right right-menu p-0">
                    <ul class="nav-menus">
                        <li>
                            <a class="text-dark" href="javascript:void(0)" onclick="javascript:toggleFullScreen()">
                                <i class="fa-regular fa-expand"></i>
                            </a>
                        </li>
                        <li class="onhover-dropdown p-0">
                            @livewire('auth.logout')
                        </li>
                    </ul>
                </div>
                <div class="d-lg-none mobile-toggle pull-right w-auto"><i class="fa-regular fa-ellipsis"></i></div>
            </div>
        </div>
        @endguest
        <div class="page-body-wrapper horizontal-menu">
            @guest
            @else
            @livewire('admin.navigation')
            @endguest
            @yield('content')
            @guest
            @else
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 footer-copyright">
                            <p class="mb-0">Copyright {{ now()->year }} © Admin Panel. All rights reserved.</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p class="pull-right mb-0">Hand crafted & made with <i class="fa fa-heart font-secondary"></i></p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    @endguest
    @livewireScripts
    <!-- latest jquery-->
    <script src="{{ asset('assets/admin/js/jquery-3.5.1.min.js') }}"></script>
    <!-- Sidebar jquery-->
    <script src="{{ asset('assets/admin/js/sidebar-menu.js') }}"></script>
    <script src="{{ asset('assets/admin/js/config.js') }}"></script>
    <!-- Bootstrap js-->
    <script src="{{ asset('assets/admin/js/bootstrap/popper.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/bootstrap/bootstrap.min.js') }}"></script>
    <!-- Plugins JS start-->
    <script src="{{ asset('assets/admin/js/prism/prism.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/clipboard/clipboard.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/counter/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/counter/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/counter/counter-custom.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom-card/custom-card.js') }}"></script>
    <script src="{{ asset('assets/admin/js/notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vector-map/jquery-jvectormap-2.0.2.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vector-map/map/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vector-map/map/jquery-jvectormap-us-aea-en.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vector-map/map/jquery-jvectormap-uk-mill-en.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vector-map/map/jquery-jvectormap-au-mill.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vector-map/map/jquery-jvectormap-chicago-mill-en.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vector-map/map/jquery-jvectormap-in-mill.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vector-map/map/jquery-jvectormap-asia-mill.js') }}"></script>
    <script src="{{ asset('assets/admin/js/datepicker/date-picker/datepicker.js') }}"></script>
    <script src="{{ asset('assets/admin/js/datepicker/date-picker/datepicker.en.js') }}"></script>
    <script src="{{ asset('assets/admin/js/datepicker/date-picker/datepicker.custom.js') }}"></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="{{ asset('assets/admin/js/script.js') }}"></script>
    <!-- Plugin used-->
    <script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>
    <script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(editor => {
            document.querySelector('#submit').addEventListener('click', () => {
                let note = $('#editor').data('note');
                eval(note).set('deskripsi', editor.getData());
            });
        })
        .catch(error => {
            console.error(error);
        });

    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
    <script type="text/javascript">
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
    });

    </script>
</body>

</html>
