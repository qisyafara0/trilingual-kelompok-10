@php
    $categories = [
        ['nama'=>'Bahasa Indonesia', 'icon'=>'bi-book', 'bg'=>'#E3F2FD', 'color'=>'var(--primary-color)'],
        ['nama'=>'Bahasa Jawa', 'icon'=>'bi-chat-dots', 'bg'=>'#FFF8E1', 'color'=>'var(--accent-color)'],
        ['nama'=>'Bahasa Inggris', 'icon'=>'bi-globe', 'bg'=>'#E8F5E9', 'color'=>'#28C76F'],
    ];
@endphp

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

    {{-- 📚 Kategori Materi --}}
    <h4 class="fw-bold mb-3" style="color: var(--primary-color);">
        <i class="bi bi-journals me-1"></i>Kategori Materi
    </h4>

    <div class="row g-3 mb-5">
        @foreach($categories as $cat)
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card text-center border-0 shadow-sm h-100 hover-glow" style="background: {{ $cat['bg'] }};">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                        <div class="mb-2" style="font-size:2.5rem; color: {{ $cat['color'] }};">
                            <i class="bi {{ $cat['icon'] }}"></i>
                        </div>
                        <h5 class="fw-bold mb-1" style="color: {{ $cat['color'] }};">{{ $cat['nama'] }}</h5>
                    </div>
                </div>
            </div>
        @endforeach
    </div>


</div>

{{-- ✨ Animasi dan Hover Style --}}
<style>
.fade-in {
    animation: fadeIn 1s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.hover-glow {
    transition: all 0.25s ease;
}
.hover-glow:hover {
    box-shadow: 0 0 10px rgba(25, 118, 210, 0.4);
    transform: translateY(-2px);
}
</style>
@endsection
