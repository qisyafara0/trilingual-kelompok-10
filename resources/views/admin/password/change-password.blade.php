@extends('layouts.app-admin')
@section('title', 'Ubah Password')

@section('content')
<div class="container py-4 fade-in">

    {{-- 🌟 Judul Halaman --}}
    <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-shield-lock-fill me-2"></i>Ubah Password
        </h3>
        <p class="text-muted">Isi untuk mengubah password anda.</p>
    </div>

    {{-- 🧩 Kartu Form --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.password.update', ['id' => auth()->user()->id]) }}">
                @csrf
                @method('PUT')

                {{-- 🔒 Password Lama --}}
                <div class="mb-3">
                    <label for="current_password" class="form-label fw-semibold text-primary">
                        <i></i>Password Lama
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-primary border-0">
                            <i class="bi bi-shield-lock"></i>
                        </span>
                        <input type="password"
                               class="form-control shadow-sm border-0 bg-light @error('current_password') is-invalid @enderror"
                               id="current_password"
                               name="current_password"
                               required>
                        <button type="button" class="btn btn-outline-secondary rounded-end-3" id="toggleCurrentPassword" tabindex="-1">
                            <i class="bi bi-eye-fill" id="eyeCurrentIcon"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 🆕 Password Baru --}}
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold text-primary">
                        <i></i>Password Baru
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-primary border-0">
                            <i class="bi bi-key"></i>
                        </span>
                        <input type="password"
                               class="form-control shadow-sm border-0 bg-light @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               required>
                        <button type="button" class="btn btn-outline-secondary rounded-end-3" id="toggleNewPassword" tabindex="-1">
                            <i class="bi bi-eye-fill" id="eyeNewIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- ✅ Konfirmasi Password Baru --}}
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold text-primary">
                        <i></i>Konfirmasi Password Baru
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-primary border-0">
                            <i class="bi bi-check2-square"></i>
                        </span>
                        <input type="password"
                               class="form-control shadow-sm border-0 bg-light"
                               id="password_confirmation"
                               name="password_confirmation"
                               required>
                        <button type="button" class="btn btn-outline-secondary rounded-end-3" id="toggleConfirmPassword" tabindex="-1">
                            <i class="bi bi-eye-fill" id="eyeConfirmIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- 🔘 Tombol --}}
                <div class="text-end mt-4">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary fw-semibold shadow-sm px-4 me-2 rounded-pill hover-glow">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning text-dark fw-semibold shadow-sm px-4 rounded-pill hover-glow">
                        <i class="bi bi-save-fill me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- 🔔 Modal Error --}}
<div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-danger">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Peringatan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul class="mb-0">
                    @if($errors->has('current_password'))
                        <li>{{ $errors->first('current_password') }}</li>
                    @endif
                    @if($errors->has('password'))
                        <li>{{ $errors->first('password') }}</li>
                    @endif
                    @if($errors->has('unauthorized'))
                        <li>{{ $errors->first('unauthorized') }}</li>
                    @endif
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- ✨ Styling Tambahan --}}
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
    .input-group-text {
        border-radius: 0.5rem 0 0 0.5rem;
    }
</style>

{{-- ⚙️ Script Toggle Password & Modal --}}
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        icon.addEventListener('click', function () {
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('bi-eye-fill', !isPassword);
            icon.classList.toggle('bi-eye-slash-fill', isPassword);
        });
    }

    togglePassword('current_password', 'eyeCurrentIcon');
    togglePassword('password', 'eyeNewIcon');
    togglePassword('password_confirmation', 'eyeConfirmIcon');

    document.addEventListener('DOMContentLoaded', function () {
        @if ($errors->any())
            var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
            errorModal.show();
        @endif
    });
</script>
@endsection
