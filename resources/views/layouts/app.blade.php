<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'E-Learning Trilingual')</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="{{ asset('css/colors.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

@include('layouts.partials.base-style')
@yield('css')
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand fw-bold text-uppercase" href="{{ route('welcome') }}">
                <img src="{{ asset('images/logo-trilingual-nav.png') }}" alt="Logo E-Learning">
            </a>

            <!-- Toggler -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('welcome') ? 'active' : '' }}" href="{{ route('welcome') }}">
                            <i class="bi bi-house-door me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('welcome.tentang') ? 'active' : '' }}" href="{{ route('welcome.tentang') }}">
                            <i class="bi bi-info-circle me-1"></i> About
                        </a>
                    </li>
                </ul>

                <!-- Auth -->
                <div class="d-flex align-items-center">
                    @auth
                        <a href="{{ route('siswa.profile') }}" class="nav-link me-2 text-light fw-semibold d-flex align-items-center">
                            <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->nama }}
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-outline-light btn-sm d-flex align-items-center">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm d-flex align-items-center">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="container flex-grow-1">
        @yield('content')
    </main>

<!-- FOOTER -->
<footer class="mt-auto">
    <div class="footer-main">
        <div class="container py-4">
            <div class="row gy-4 text-center text-md-start align-items-center">
                <!-- Kolom 1: Logo & Alamat -->
                <div class="col-md-5">
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-3">
                        <img src="{{ asset('images/logo-trilingual-nav.png') }}" alt="Logo E-Learning" style="height: 45px;">
                        <h5 class="fw-bold ms-2 mb-0">E-Learning Trilingual</h5>
                    </div>
                    <p class="mb-1 small">
                        Jl. Raya Semarang Demak Km 14 Onggorawe<br>
                        Kec. Sayung, Kab. Demak, Jawa Tengah 59563
                    </p>
                </div>

                <!-- Kolom 2: Navigasi Cepat -->
                <div class="col-md-3">
                    <h6 class="fw-bold text-uppercase mb-3">Navigasi</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <a href="{{ route('welcome') }}">
                                <i class="bi bi-house-door me-1"></i> Beranda
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('welcome.tentang') }}">
                                <i class="bi bi-info-circle me-1"></i> Tentang Kami
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 3: Media Sosial -->
                <div class="col-md-4">
                    <h6 class="fw-bold text-uppercase mb-3">Ikuti Kami</h6>
                    <div class="d-flex justify-content-center justify-content-md-start gap-3 fs-5">
                        <a href="https://instagram.com/smkn1sayungdemak" target="_blank">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Tahun & Hak Cipta -->
    <div class="footer-bottom">
        <div class="container text-center small">
            &copy; {{ date('Y') }} <strong>E-Learning Trilingual</strong> | SMK Negeri 1 Sayung<br>
            Seluruh hak cipta dilindungi. Dikembangkan oleh <strong>Tim IT E-Learning Trilingual</strong>.
        </div>
    </div>
</footer>




    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @yield('js')
</body>
</html>
