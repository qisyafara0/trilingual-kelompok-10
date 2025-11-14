@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<div class="container-md py-4 fade-in">

    {{-- 🌟 Banner --}}
    <div class="mb-4 text-center">
        <img src="{{ asset('images/hero.png') }}" 
             alt="SMK N 1 SAYUNG" 
             class="img-fluid rounded-4 shadow-sm w-100" 
             style="max-height: 300px; object-fit: cover;">
    </div>

    {{-- 📘 Info Platform --}}
    <div class="card shadow-sm border-0 mb-5" 
         style="background: linear-gradient(135deg, var(--primary-color), #2563eb); color: #fff;">
        <div class="card-body text-center py-4">
            <h4 class="fw-bold mb-2">
                Selamat Datang di 
                <span style="color: var(--accent-color);">Trilingual Learning!</span>
            </h4>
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

    {{-- ⭐ Fitur Tambahan --}}
    <h4 class="fw-bold text-primary mb-3 text-center">
        <i class="bi bi-stars me-2 text-warning"></i>Fitur Unggulan Trilingual Learning
    </h4>
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center rounded-4 h-100 hover-lift" style="background: #E3F2FD;">
                <div class="card-body py-4">
                    <div class="mb-3 fs-2 text-primary"><i class="bi bi-journal-bookmark"></i></div>
                    <h6 class="fw-bold text-primary mb-2">Materi Pembelajaran</h6>
                    <p class="text-muted mb-0">Akses berbagai materi bahasa yang menarik, interaktif, dan mudah dipahami.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center rounded-4 h-100 hover-lift" style="background: #FFF8E1;">
                <div class="card-body py-4">
                    <div class="mb-3 fs-2 text-warning"><i class="bi bi-bookmark-heart"></i></div>
                    <h6 class="fw-bold text-warning mb-2">Fitur Bookmark</h6>
                    <p class="text-muted mb-0">Simpan materi favorit agar mudah diakses kapan pun kamu butuh.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center rounded-4 h-100 hover-lift" style="background: #E8F5E9;">
                <div class="card-body py-4">
                    <div class="mb-3 fs-2 text-success"><i class="bi bi-laptop"></i></div>
                    <h6 class="fw-bold text-success mb-2">Akses Mudah & Responsif</h6>
                    <p class="text-muted mb-0">Dapat diakses di berbagai perangkat dengan tampilan ramah pengguna.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- 💡 Ajakan Bergabung --}}
    <div class="card border-0 shadow-sm text-center py-5 px-3 rounded-4 mt-5"
         style="background: linear-gradient(135deg, #E3F2FD, #E0F7FA);">
        <h4 class="fw-bold text-primary mb-3">Mulai Perjalanan Belajarmu Sekarang!</h4>
        <p class="text-muted mb-4">Bergabung dan nikmati pengalaman belajar bahasa yang seru dan interaktif.</p>
        <a href="{{ route('login') }}" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold btn-style2">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
        </a>
    </div>

</div>

{{-- ✨ Animasi & Efek --}}
<style>
.fade-in {
    animation: fadeIn 1s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.hover-glow, .hover-lift {
    transition: all 0.25s ease;
}
.hover-glow:hover, .hover-lift:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 12px rgba(25, 118, 210, 0.3);
}
</style>
@endsection
