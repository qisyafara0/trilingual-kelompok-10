<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - E-Learning Trilingual SMK N 1 Sayung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* Animasi muncul */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-in-out;
        }
        .fade-in.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Fokus input */
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
        }

        /* Hover tombol */
        .btn-primary:hover {
            transform: scale(1.03);
            transition: 0.2s;
        }

        /* Logo hover */
        .logo-hover:hover {
            transform: rotate(-5deg) scale(1.05);
            transition: 0.4s ease;
        }
    </style>
</head>
<body class="bg-light min-vh-100 d-flex align-items-center">

    <div class="container py-5 px-2 px-md-0">
        <div class="card shadow-lg rounded-4 mx-auto fade-in" style="max-width: 400px;">
            <div class="card-body p-4">
                <!-- Logo sekolah -->
                <img src="{{ asset('images/logo.png') }}" alt="Logo SMK N 1 Sayung" 
                     class="d-block mx-auto mb-3 logo-hover" style="max-width: 100px;">
                
                <h3 class="fw-bold text-center text-primary mb-1">LOGIN</h3>
                <p class="text-center text-secondary fw-semibold mb-4">
                    E-LEARNING TRILINGUAL <br> SMK N 1 SAYUNG
                </p>

                @if(session('error'))
                    <div class="alert alert-danger text-center py-2 animate__animated animate__fadeIn">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                    @csrf
                    <div class="mb-3">
                        <label for="nis" class="form-label fw-semibold">NIS</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-person-fill text-secondary"></i>
                            </span>
                            <input type="text" id="nis" name="nis" class="form-control form-control-lg border-start-0 rounded-end-3" 
                                   required autocomplete="username" placeholder="Masukkan NIS kamu">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-lock-fill text-secondary"></i>
                            </span>
                            <input type="password" id="password" name="password" 
                                   class="form-control form-control-lg border-start-0 rounded-start-0" 
                                   required autocomplete="current-password" placeholder="Masukkan password">
                            <button type="button" class="btn btn-outline-secondary rounded-end-3" id="togglePassword" tabindex="-1">
                                <i class="bi bi-eye-fill" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3 " id="loginBtn">
                        <span id="loginText">LOGIN</span>
                        <div id="loginSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"></div>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Fade in effect
        document.addEventListener("DOMContentLoaded", () => {
            setTimeout(() => {
                document.querySelector(".fade-in").classList.add("show");
            }, 150);
        });

        // Toggle password show/hide
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.classList.toggle('bi-eye-fill', !isPassword);
            eyeIcon.classList.toggle('bi-eye-slash-fill', isPassword);
        });

        // Tombol loading saat login
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const loginText = document.getElementById('loginText');
        const loginSpinner = document.getElementById('loginSpinner');

        loginForm.addEventListener('submit', () => {
            loginBtn.disabled = true;
            loginText.textContent = "Memproses...";
            loginSpinner.classList.remove('d-none');
        });
    </script>
</body>
</html>
