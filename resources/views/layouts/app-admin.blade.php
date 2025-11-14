<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin E-Learning Trilingual')</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/colors.css') }}">
    <link rel="stylesheet" href="{{ asset('css/colors.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

@include('layouts.partials.base-style')
@yield('css')

</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('images/logo-trilingual-nav.png') }}" alt="Logo E-Learning" class="img-fluid">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.materi.index') ? 'active' : '' }}" href="{{ route('admin.materi.index') }}">
                            <i class="bi bi-journal-text me-1"></i> Data Materi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.user.index') ? 'active' : '' }}" href="{{ route('admin.user.index') }}">
                            <i class="bi bi-people me-1"></i> Data User
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.kelas.index') ? 'active' : '' }}" href="{{ route('admin.kelas.index') }}">
                            <i class="bi bi-door-open me-1"></i> Data Kelas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.kontak.index') ? 'active' : '' }}" href="{{ route('admin.kontak.index') }}">
                            <i class="bi bi-envelope me-1"></i> Data Contact
                        </a>
                    </li>
                </ul>

                <!-- Auth kanan -->
                <ul class="navbar-nav d-flex align-items-center">
                    @auth
                        <li class="nav-item d-flex align-items-center">
                            <span class="text-light me-2 fw-semibold d-flex align-items-center">
                                <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->nama }}
                            </span>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-outline-light btn-sm d-flex align-items-center btn-style5">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm d-flex align-items-center btn-style5">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <div class="footer-bottom">
            <div class="container text-center small">
                &copy; {{ date('Y') }} <strong>E-Learning Trilingual</strong> | SMK Negeri 1 Sayung<br>
                Seluruh hak cipta dilindungi. Dikembangkan oleh <strong>Tim IT E-Learning Trilingual</strong>.
            </div>
        </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @yield('js')
</body>
</html>
