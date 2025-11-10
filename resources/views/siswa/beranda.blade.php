@php
    $motivations = [
        '"Belajar bukan tentang seberapa pintar kamu, tapi seberapa gigih kamu terus mencoba."',
        '"Kesuksesan bukan milik orang yang pintar, tapi milik mereka yang terus berusaha."',
        '"Setiap hari adalah kesempatan baru untuk menjadi lebih baik dari kemarin."',
        '"Jangan takut gagal, karena kegagalan adalah awal dari keberhasilan."',
        '"Usaha tidak akan mengkhianati hasil."',
    ];
@endphp

@extends('layouts.app-siswa')
@section('title', 'Beranda Siswa')

@section('content')
<div class="container-md py-3 px-3">

    {{-- 🌟 Header dengan Logo & Info Akun --}}
<div class="d-flex justify-content-center mb-4 fade-in">
    <div class="card  border-0 text-center"
         style="max-width: 400px; width: 100%;  color: var(--text-color);">
        <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
            
            {{-- Logo --}}
            <img src="{{ asset('images/logo-trilingual.png') }}" 
                 alt="Trilingual Icon" 
                 class="img-fluid mb-3"
                 style="max-width: 160px; height: auto;">
            
            {{-- Teks Selamat Datang --}}
            <p class="text-muted mb-1">Selamat datang kembali 
            </p>

            {{-- Nama & Kelas --}}
            <h5 class="fw-bold mb-1 mt-2" style="color: var(--primary-color);">
                {{ $user->nama ?? $user->name }}
            </h5>

            {{-- Tombol Profil --}}
            <a href="{{ route('siswa.profile') }}" 
               class="btn rounded-pill px-4 mt-2 fw-semibold"
               style="border: 2px solid var(--primary-color); color: var(--primary-color); background-color: #fff;">
                <i class="bi bi-person-circle me-1"></i> Lihat Profil
            </a>

        </div>
    </div>
</div>


    {{-- 📘 Info Platform (melebar penuh di bawah Info Akun) --}}
    <div class="col-12 mb-5  fade-in">
        <div class="card shadow-sm border-0 h-100" 
             style="background: linear-gradient(135deg, var(--primary-color), #2563eb); color: #fff;">
            <div class="card-body d-flex flex-column justify-content-center text-center">
                <h5 class="fw-bold mb-2">
                    Selamat Datang di 
                    <span style="color: var(--accent-color);">Trilingual Learning!</span>
                </h5>
                <p class="mb-0">
                    Platform belajar inovatif untuk Mata Pelajaran 
                    <strong>Bahasa Indonesia</strong>, <strong>Bahasa Inggris</strong>, dan <strong>Bahasa Jawa</strong>.<br>
                    <span class="badge mt-3" 
                          style="background-color: var(--accent-color); color: var(--text-color);">
                          Ayo, raih prestasi & jadi juara bahasa!
                    </span>
                </p>
            </div>
        </div>
    </div>

    {{-- 📚 Materi yang Disajikan --}}
    <h4 class="mb-3 fw-bold  fade-in" style="color: var(--primary-color);">Materi yang Disajikan</h4>
    <div class="row g-3 mb-4  fade-in">
        @php
            $categories = [
                ['nama'=>'Bahasa Indonesia', 'icon'=>'bi-book', 'bg'=>'#E3F2FD', 'color'=>'var(--primary-color)'],
                ['nama'=>'Bahasa Jawa', 'icon'=>'bi-chat-dots', 'bg'=>'#FFF8E1', 'color'=>'var(--accent-color)'],
                ['nama'=>'Bahasa Inggris', 'icon'=>'bi-globe', 'bg'=>'#E8F5E9', 'color'=>'#28C76F'],
            ];
        @endphp
        @foreach($categories as $cat)
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card text-center border-0 shadow h-100" style="background: {{ $cat['bg'] }};">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <div class="mb-2" style="font-size:2.5rem; color: {{ $cat['color'] }};">
                        <i class="bi {{ $cat['icon'] }}"></i>
                    </div>
                    <h5 class="fw-bold mb-1" style="color: {{ $cat['color'] }};">{{ $cat['nama'] }}</h5>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- 💡 Motivasi Belajar --}}
    <div class="row mb-4  fade-in">
        <div class="col-12">
            <div class="card shadow-sm border-0" 
                 style="background: linear-gradient(135deg, #FFF3CD, #FFE699);">
                <div class="card-body text-center py-4">
                    <h6 class="fw-bold mb-3" style="color: var(--primary-color);">Motivasi Hari Ini</h6>
                    <div id="motivasiCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                        <div class="carousel-inner">
                            @foreach ($motivations as $i => $motivation)
                                <div class="carousel-item @if($i==0) active @endif">
                                    <blockquote class="blockquote mb-0">
                                        <p class="fw-semibold fst-italic" style="color: var(--text-color);">
                                            {{ $motivation }}
                                        </p>
                                        <footer class="blockquote-footer text-secondary">Anonim</footer>
                                    </blockquote>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
