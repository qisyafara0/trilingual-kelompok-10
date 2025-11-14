@extends('layouts.app-admin')
@section('title', 'Dashboard Admin')
@section('css')
<style>
    

    /* 🌈 Gunakan warna dari colors.css */
    .text-primary {
        color: var(--primary-color) !important;
    }

    .bg-primary {
        background-color: var(--primary-color) !important;
    }

    .bg-success {
        background-color: var(--accent-color) !important;
        color: var(--primary-color);
    }

    .bg-warning {
        background-color: var(--accent-color) !important;
        color: var(--primary-color);
    }

    .bg-danger {
        background-color: var(--secondary-color) !important;
        color: var(--primary-color);
    }

    /* 🌟 Hover efek pada card */
    .card-hover {
        transition: transform 0.25s ease, box-shadow 0.35s ease, opacity 0.4s ease;
        opacity: 0.96;
    }
    .card-hover:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        opacity: 1;
    }
    /* 💨 Fade-in animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: fadeIn 0.8s ease forwards;
    }
</style>
@endsection

@section('content')
<div class="container py-4">

<!-- Logo -->
    

    {{-- 🌟 Header dengan Logo --}}
    <div class="text-center mb-4 fade-in">
        <div class="d-flex justify-content-center align-items-center mb-4">
        <img src="{{ asset('images/logo-trilingual.png') }}" 
             alt="Trilingual Icon" 
             class="img-fluid"
             style="max-width: 200px; height: auto; display: block; margin: 0 auto;">
    </div>
        <h2 class="fw-bold text-primary mb-1">Dashboard Admin</h2>
        <p class="text-muted mb-0">Selamat datang kembali, <span class="fw-semibold">{{ auth()->user()->nama }}</span>!</p>
    </div>

    {{-- 🔔 Notifikasi sukses --}}
    @if(session('success'))
    <div class="container px-2 mt-3 fade-in">
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    {{-- 👤 Profil Admin --}}

    <div class="card mb-4 shadow-sm border-0 fade-in">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-1">{{ auth()->user()->nama }}</h5>
                <p class="card-text text-secondary mb-0">{{ ucfirst(auth()->user()->role) }}</p>
            </div>
            <a href="{{ route('admin.password.change-password', ['id' => auth()->user()->id]) }}" 
               class="btn btn-outline-warning btn-sm fw-semibold btn-style5">
                <i class="bi bi-key-fill"></i> Ganti Password
            </a>
        </div>
    </div>

    {{--Quick Action--}}
    <div class="row mb-4 g-3">
        <div class="col-md-3" data-aos="fade-up">
            <a href="{{ route('admin.kelas.index') }}" class="text-decoration-none">
                <div class="card text-white shadow-sm border-0 card-hover card-kelas">
                    <div class="card-body text-center">
                        <i class="bi bi-door-open-fill fs-2 mb-2"></i>
                        <h5 class="card-title">Kelas</h5>
                        <p class="card-text fs-4 fw-bold">{{ $kelasCount ?? 0 }}</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
            <a href="{{ route('admin.user.index') }}" class="text-decoration-none">
                <div class="card text-white shadow-sm border-0 card-hover card-users">
                    <div class="card-body text-center">
                        <i class="bi bi-people-fill fs-2 mb-2"></i>
                        <h5 class="card-title">Users</h5>
                        <p class="card-text fs-4 fw-bold">{{ $userCount ?? 0 }}</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
            <a href="{{ route('admin.materi.index') }}" class="text-decoration-none">
                <div class="card text-white shadow-sm border-0 card-hover card-materi">
                    <div class="card-body text-center">
                        <i class="bi bi-journal-bookmark-fill fs-2 mb-2"></i>
                        <h5 class="card-title">Materi</h5>
                        <p class="card-text fs-4 fw-bold">{{ $materiCount ?? 0 }}</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
            <a href="{{ route('admin.kontak.index') }}" class="text-decoration-none">
                <div class="card text-white shadow-sm border-0 card-hover card-kontak">
                    <div class="card-body text-center">
                        <i class="bi bi-envelope-fill fs-2 mb-2"></i>
                        <h5 class="card-title">Kontak</h5>
                        <p class="card-text fs-4 fw-bold">{{ $kontakCount ?? 0 }}</p>
                    </div>
                </div>
            </a>
        </div>
</div>

    
</div>
@endsection

@section('js')
<script>
    // ✨ Tambahkan efek animasi fade-in dinamis
    document.addEventListener('DOMContentLoaded', () => {
        const elements = document.querySelectorAll('.fade-in');
        elements.forEach((el, index) => {
            el.style.animationDelay = `${index * 0.15}s`;
        });
    });
</script>
@endsection
