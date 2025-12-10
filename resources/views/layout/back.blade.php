<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Kaiadmin - Bootstrap 5 Admin Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="/kaiadmin/assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="/kaiadmin/assets/js/plugin/webfont/webfont.min.js"></script>
    
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["/kaiadmin/assets/css/fonts.min.css"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    @livewireStyles
    <!-- CSS Files -->
    <link rel="stylesheet" href="/kaiadmin/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/kaiadmin/assets/css/plugins.min.css" />
    <link rel="stylesheet" href="/kaiadmin/assets/css/kaiadmin.min.css" />
    @yield('style')
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <!-- Logo Header -->
                <div class="logo-header" data-background-color="dark">
                    <a href="index.html" class="logo">
                        <img src="/img/logo-putih.png" alt="navbar brand" class="navbar-brand" height="90" />
                    </a>
                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar">
                            <i class="gg-menu-right"></i>
                        </button>
                        <button class="btn btn-toggle sidenav-toggler">
                            <i class="gg-menu-left"></i>
                        </button>
                    </div>
                    <button class="topbar-toggler more">
                        <i class="gg-more-vertical-alt"></i>
                    </button>
                </div>
                <!-- End Logo Header -->
            </div>
            <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                    <ul class="nav nav-secondary">
                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section">Menu</h4>
                        </li>


                        <li class="nav-item {{ Request::is('back/dashboard*') ? 'active' : '' }}">
                            <a href="/back/dashboard">
                                <i class="fas fa-home"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item {{ Request::is('back/masyarakat*') ? 'active' : '' }}">
                            <a href="/back/masyarakat">
                                <i class="fas fa-users"></i>
                                <p>Masyarakat</p>
                            </a>
                        </li>
                        @can('isAdmin')
                            <li class="nav-item {{ Request::is('back/petugas') ? 'active' : '' }}">
                                <a href="/back/petugas">
                                    <i class="fas fa-user"></i>
                                    <p>Petugas</p>
                                </a>
                            </li>
                        @endcan
                        <li class="nav-item {{ Request::is('back/laporan') ? 'active' : '' }}">
                            <a href="/back/laporan">
                                <i class="fas fa-comments"></i>
                                <p>Laporan</p>
                            </a>
                        </li>
                        @can('isAdmin')
                            <li class="nav-item {{ Request::is('back/kategori') ? 'active' : '' }}">
                                <a href="/back/kategori">
                                    <i class="fas fa-industry"></i>
                                    <p>Kategori</p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </div>
            </div>
        </div>
        <!-- End Sidebar -->

        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <!-- Logo Header -->
                    <div class="logo-header" data-background-color="dark">
                        <a href="index.html" class="logo">
                            <img src="/img/logo-putih.png" alt="navbar brand" class="navbar-brand" height="90" />
                        </a>
                        <div class="nav-toggle">
                            <button class="btn btn-toggle toggle-sidebar">
                                <i class="gg-menu-right"></i>
                            </button>
                            <button class="btn btn-toggle sidenav-toggler">
                                <i class="gg-menu-left"></i>
                            </button>
                        </div>
                        <button class="topbar-toggler more">
                            <i class="gg-more-vertical-alt"></i>
                        </button>
                    </div>
                    <!-- End Logo Header -->
                </div>
                <!-- Navbar Header -->
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                    <div class="container-fluid">
                        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                            <li class="nav-item topbar-user dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#"
                                    aria-expanded="false">
                                    <div class="avatar-sm">
                                        <img src="/img/avatar.jpeg" alt="..." class="avatar-img rounded-circle" />
                                    </div>
                                    <span class="profile-username">
                                        <span class="op-7">Hi,</span>
                                        <span class="fw-bold">{{ Auth::user()->petugas->nama ?? 'Sayang' }}</span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-user animated fadeIn">
                                    <div class="dropdown-user-scroll scrollbar-outer">
                                        <li>
                                            <div class="user-box">
                                                <div class="avatar-lg">
                                                    <img src="/img/avatar.jpeg" alt="image profile"
                                                        class="avatar-img rounded" />
                                                </div>
                                                <div class="u-text">
                                                    <h4>{{ Auth::user()->petugas->nama ?? 'Sayang' }}</h4>
                                                    <p class="text-muted">{{ Auth::user()->email ?? 'Guest' }}</p>

                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="dropdown-divider"></div>

                                            <form action="/logout" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item"
                                                    style="cursor: pointer;">
                                                    Logout
                                                </button>
                                            </form>
                                        </li>
                                    </div>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
                <!-- End Navbar -->
            </div>

            <div class="container">
                <div class="page-inner">
                    @yield('content')


                </div>
            </div>
        </div>
    </div>
    <!--   Core JS Files   -->
    <script src="/kaiadmin/assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="/kaiadmin/assets/js/core/popper.min.js"></script>
    <script src="/kaiadmin/assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="/kaiadmin/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="/kaiadmin/assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="/kaiadmin/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="/kaiadmin/assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="/kaiadmin/assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Sweet Alert -->
    <script src="/kaiadmin/assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="/kaiadmin/assets/js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="/kaiadmin/assets/js/setting-demo.js"></script>
    <script src="/kaiadmin/assets/js/demo.js"></script>
    @livewireScripts
    @yield('script')
</body>

</html>
