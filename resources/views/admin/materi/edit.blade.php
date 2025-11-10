@extends('layouts.app-admin')
@section('title', 'Edit Materi')

@section('content')
<div class="container py-4 fade-in">
    {{-- 🌟 Judul Halaman --}}
    <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Materi
        </h3>
        <p class="text-muted">Perbarui data materi pembelajaran dengan informasi terbaru di bawah ini.</p>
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

    {{-- 🧭 Form Edit Materi --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        {{-- Form --}}
        <form action="{{ route('admin.materi.update', $materi->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.materi.form')
        </form>
    </div>
</div>
@endsection
