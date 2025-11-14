<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'E-Learning Trilingual Siswa')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/colors.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>

</style>

@include('layouts.partials.base-style')
    @yield('css')
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm d-flex align-items-center">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand fw-bold text-uppercase" href="{{ route('siswa.beranda') }}">
                <img src="{{ asset('images/logo-trilingual-nav.png') }}" alt="Logo E-Learning" class="img-fluid" style="height: 55px;">
            </a>

            <!-- Toggler -->
            <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>


            <!-- Menu -->
            <div class="collapse navbar-collapse" id="mainNav">
                <!-- Menu tengah -->
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('siswa.beranda') ? 'active' : '' }}" href="{{ route('siswa.beranda') }}">
                            <i class="bi bi-house-door me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('siswa.materi.index') ? 'active' : '' }}" href="{{ route('siswa.materi.index') }}">
                            <i class="bi bi-journal-bookmark me-1"></i> Materi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('siswa.about') ? 'active' : '' }}" href="{{ route('siswa.about') }}">
                            <i class="bi bi-info-circle me-1"></i> Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('siswa.contact.create') ? 'active' : '' }}" href="{{ route('siswa.contact.create') }}">
                            <i class="bi bi-envelope me-1"></i> Kontak
                        </a>
                    </li>
                </ul>
                <!-- Auth kanan -->
                @auth
<div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
    <a href="{{ route('siswa.profile') }}" 
       class="btn btn-style5 text-dark  btn-sm fw-semibold d-flex align-items-center">
        <i class="bi bi-person-circle me-1"></i> 
        <span class="user-name text-truncate">{{ Auth::user()->nama }}</span>
    </a>

    <form action="{{ route('logout') }}" method="POST" class="m-0">
        @csrf
        <button class="btn btn-style5 text-dark  btn-sm d-flex align-items-center">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
        </button>
    </form>
</div>
@else
<div class="mt-2 mt-lg-0">
    <a href="{{ route('login') }}" 
       class="btn btn-style5  text-dark  btn-sm fw-semibold d-flex align-items-center">
        <i class="bi bi-box-arrow-in-right me-1"></i> Login
    </a>
</div>
@endauth

            </div>
        </div>
    </nav>


    <!-- MAIN CONTENT -->
    <main class="container flex-grow-1">
        @yield('content')
    </main>

    <!-- FOOTER -->
<!-- FOOTER -->
<footer class="mt-auto">
    <!-- Bagian utama -->
    <div class="footer-main text-center py-4 fade-in">
        <div class="container">
            <!-- Logo + Nama -->
            <div class="d-flex flex-column align-items-center mb-2">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <img src="{{ asset('images/logo-trilingual-nav.png') }}" 
                         alt="Logo E-Learning" 
                         style="height: 40px; margin-right: 8px;">
                    <h6 class="fw-bold mb-0">E-Learning Trilingual</h6>
                </div>
                <p class="mb-0 small">
                    SMK Negeri 1 Sayung – Jl. Raya Semarang Demak Km 14 Onggorawe, Sayung, Demak, Jawa Tengah 59563
                </p>
            </div>

            <!-- Sosial media -->
            <div class="d-flex justify-content-center gap-3 fs-5 mt-3">
                <a href="https://instagram.com/smkn1sayungdemak" target="_blank"><i class="bi bi-instagram"></i></a>
                <a href="https://www.facebook.com/smkn1sayungdemak" target="_blank"><i class="bi bi-facebook"></i></a>
                <a href="https://x.com/smknsayungdemak" target="_blank"><i class="bi bi-twitter-x"></i></a>
                <a href="https://www.youtube.com/@SMKN1SayungDemak" target="_blank"><i class="bi bi-youtube"></i></a>
                <a href="https://www.tiktok.com/@smkn1sayungdemak" target="_blank"><i class="bi bi-tiktok"></i></a>
            </div>
        </div>
    </div>

    <!-- Garis pemisah -->
    <div class="border-top" style="border-color: var(--primary-color);"></div>

    <!-- Credit -->
    <div class="footer-bottom text-center">
        &copy; {{ date('Y') }} <strong>E-Learning Trilingual</strong> | SMK Negeri 1 Sayung<br>
        Dikembangkan oleh <strong>Tim IT E-Learning Trilingual</strong>.
    </div>
</footer>



    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @yield('js')
</body>
</html>
