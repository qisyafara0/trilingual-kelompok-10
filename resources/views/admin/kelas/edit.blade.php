@extends('layouts.app-admin')
@section('title', 'Edit Kelas')

@section('content')
<div class="container py-4 fade-in">
    {{-- 🌟 Judul Halaman --}}
    <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Kelas
        </h3>
        <p class="text-muted">Perbarui informasi kelas di bawah ini dengan data terbaru.</p>
    </div>

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ⚠️ Notifikasi error --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Terdapat kesalahan pada form:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 🏫 Form Edit Kelas --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.kelas.form')
        </form>
    </div>
</div>

{{-- ✨ Styling tambahan --}}
<style>
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
        border-color: #1976d2;
    }
    .hover-glow {
        transition: all 0.25s ease;
    }
    .hover-glow:hover {
        box-shadow: 0 0 10px rgba(255, 193, 7, 0.5);
        transform: translateY(-2px);
    }
    .fade-in {
        animation: fadeInUp 0.5s ease;
    }
    @keyframes fadeInUp {
        from {opacity: 0; transform: translateY(10px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>
@endsection
