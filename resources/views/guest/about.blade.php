@extends('layouts.app')
@section('title', 'Tentang Trilingual Learning')

@section('content')
<div class="container py-4 fade-in">
    
    {{-- 🌟 Banner --}}
    <div class="mb-4">
        <img src="{{ asset('images/hero.png') }}" 
             alt="Trilingual Learning Banner" 
             class="img-fluid rounded-4 shadow-sm w-100"
             style="object-fit: cover; max-height: 320px;">
    </div>

    {{-- 🧭 Tentang Trilingual --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-4">
            <h4 class="text-primary fw-bold mb-2">
                <i class="bi bi-info-circle-fill me-2 text-warning"></i>
                Tentang <span class="text-dark">Trilingual Learning</span>
            </h4>
            <p class="text-secondary mb-2">
                <strong>Trilingual Learning</strong> adalah inovasi pembelajaran digital yang menggabungkan teknologi dan penguasaan bahasa <strong>Indonesia</strong>, <strong>Jawa</strong>, dan <strong>Inggris</strong>. 
                Platform ini dirancang agar siswa dapat belajar secara fleksibel — kapan pun dan di mana pun — dengan pengalaman belajar yang interaktif, adaptif, dan modern.
            </p>
            <p class="text-muted" style="font-size:0.95rem;">
                <i class="bi bi-people-fill me-1"></i>
                Kami berkomitmen menghadirkan pendidikan bahasa yang inspiratif, relevan, dan mendukung potensi setiap siswa.
            </p>
        </div>
    </div>

    {{-- 🚀 Fitur Unggulan --}}
    <h4 class="fw-bold text-primary mb-3">
        <i class="bi bi-stars me-2 text-warning"></i>Fitur Unggulan
    </h4>
    <div class="row g-3 mb-4">
        {{-- Card 1 --}}
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm text-center rounded-4 h-100 hover-lift" style="background: #E3F2FD;">
                <div class="card-body py-4">
                    <div class="mb-3 fs-2 text-primary"><i class="bi bi-journal-bookmark"></i></div>
                    <h6 class="fw-bold text-primary mb-2">Materi Pembelajaran</h6>
                    <p class="text-muted mb-0">Akses berbagai materi bahasa yang menarik, interaktif, dan mudah dipahami.</p>
                </div>
            </div>
        </div>

        {{-- Card 2 --}}
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm text-center rounded-4 h-100 hover-lift" style="background: #FFF8E1;">
                <div class="card-body py-4">
                    <div class="mb-3 fs-2 text-warning"><i class="bi bi-bookmark-heart"></i></div>
                    <h6 class="fw-bold text-warning mb-2">Fitur Bookmark</h6>
                    <p class="text-muted mb-0">Simpan materi favorit agar mudah diakses kapan pun kamu butuh.</p>
                </div>
            </div>
        </div>

        {{-- Card 3 --}}
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm text-center rounded-4 h-100 hover-lift" style="background: #E8F5E9;">
                <div class="card-body py-4">
                    <div class="mb-3 fs-2 text-success"><i class="bi bi-laptop"></i></div>
                    <h6 class="fw-bold text-success mb-2">Akses Mudah & Responsif</h6>
                    <p class="text-muted mb-0">Dapat diakses di berbagai perangkat dengan tampilan ramah pengguna.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- 🎯 Visi & Misi --}}
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-4">
            <h5 class="text-primary fw-bold mb-3">
                <i class="bi bi-bullseye me-2 text-warning"></i>Visi & Misi
            </h5>
            <ul class="text-muted mb-0 ps-3" style="line-height: 1.8;">
                <li>Meningkatkan kualitas pembelajaran bahasa dengan teknologi digital yang inspiratif.</li>
                <li>Mengembangkan sistem belajar yang adaptif dan menyenangkan bagi siswa.</li>
                <li>Mendukung siswa menjadi pembelajar mandiri, kreatif, dan berdaya saing global.</li>
            </ul>
        </div>
    </div>

    {{-- 💫 Nilai-nilai Trilingual --}}
    <div class="text-center my-4">
        <h5 class="fw-bold text-primary mb-3">
            <i class="bi bi-lightbulb me-2 text-warning"></i>Nilai-Nilai Trilingual
        </h5>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <span class="badge rounded-pill px-3 py-2 bg-primary text-light">Inovatif</span>
            <span class="badge rounded-pill px-3 py-2 bg-warning text-dark">Adaptif</span>
            <span class="badge rounded-pill px-3 py-2 bg-success text-light">Kolaboratif</span>
            <span class="badge rounded-pill px-3 py-2 bg-info text-dark">Berbudaya</span>
        </div>
    </div>

</div>

{{-- ✨ Animasi & Efek --}}
<style>
    .hover-lift {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0, 76, 153, 0.15);
    }
    .fade-in {
        animation: fadeInUp 0.6s ease;
    }
    @keyframes fadeInUp {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>
@endsection
