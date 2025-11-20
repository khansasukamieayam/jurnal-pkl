<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>@yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <!-- Navbar -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="{{ route('admin.dashboard') }}">Jurnal Kegiatan PKL</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <ul class="navbar-nav ms-auto me-3 me-lg-4">
            <li class="nav-item">
                <span class="nav-link text-white">
                    <i class="fas fa-user fa-fw"></i> {{ Auth::user()->name ?? 'Guest' }}
                </span>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <!-- Sidebar -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        @if(Auth::user()->role == 'admin')
                        <div class="sb-sidenav-menu-heading">Core</div>
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>

                        <div class="sb-sidenav-menu-heading">Navigasi</div>
                        <a class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}" href="{{ route('admin.kelas.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-chalkboard"></i></div>
                            Kelas
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.dudi.*') ? 'active' : '' }}" href="{{ route('admin.dudi.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-industry"></i></div>
                            Dudi
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.pembimbing.*') ? 'active' : '' }}" href="{{ route('admin.pembimbing.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-tie"></i></div>
                            Pembimbing
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}" href="{{ route('admin.siswa.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-graduate"></i></div>
                            Siswa
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.kegiatan') ? 'active' : '' }}" href="{{ route('admin.kegiatan') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div>
                            Kegiatan
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.absensi') ? 'active' : '' }}" href="{{ route('admin.absensi') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-check"></i></div>
                            Absensi
                        </a>
                        @endif


                        @if(Auth::user()->role == 'siswa')
                        <div class="sb-sidenav-menu-heading">Core</div>

                        <a class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}" href="{{ route('siswa.dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                            Dashboard
                        </a>

                        <a class="nav-link {{ request()->routeIs('siswa.absensi.*') ? 'active' : '' }}" href="{{ route('siswa.absensi.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div>
                            Absensi
                        </a>

                        <a class="nav-link {{ request()->routeIs('siswa.kegiatan.*') ? 'active' : '' }}" href="{{ route('siswa.kegiatan.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-check"></i></div>
                            Kegiatan
                        </a>

                        <a class="nav-link {{ request()->routeIs('siswa.profile.*') ? 'active' : '' }}" href="{{ route('siswa.profile.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-address-book"></i></div>
                            Profile
                        </a>
                          

                        
                        @endif

                        @if(Auth::user()->role == 'pembimbing')
                         <a class="nav-link {{ request()->routeIs('pembimbing.dashboard') ? 'active' : '' }}" href="{{ route('pembimbing.dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                            Dashboard
                        </a>

                         <a class="nav-link {{ request()->routeIs('pembimbing.siswa.*') ? 'active' : '' }}" href="{{ route('pembimbing.siswa.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                            Siswa
                        </a>


                        @endif
                        <hr class="text-white mx-3">

                        <!-- Logout -->
                        <form id="logout-form" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link btn text-start text-white w-100 logout-btn">
                                <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>

                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    {{ Auth::user()->name ?? 'Guest' }} <br>
                    <span class="badge bg-info text-dark">{{ Auth::user()->role ?? 'guest' }}</span>
                </div>
            </nav>
        </div>

        <!-- Konten -->
        <div id="layoutSidenav_content">
            <main class="container mt-3">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('gagal'))
                <div class="alert alert-danger">{{ session('gagal') }}</div>
                @endif

                @yield('konten')
            </main>

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Jurnal PKL 2025</div>
                        <div>
                            <a href="#">Privacy Policy</a> &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>

    <style>
        .logout-btn:hover {
            background-color: #dc3545 !important;
            color: white !important;
            transition: 0.2s ease-in-out;
        }
    </style>
</body>

</html>