<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - {{ \App\Models\DesaProfil::current()->nama_desa ?? 'Desa Pattirolokka' }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 (untuk notifikasi) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: radial-gradient(circle at center, #2c5c43 0%, #11281d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 420px;
            position: relative;
        }

        .logo-img {
            width: 88px;
            height: 88px;
            object-fit: contain;
            background: #fff;
            border-radius: 20px;
            padding: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin: 0 auto 1.5rem auto;
            display: block;
            transition: transform 0.3s ease;
        }

        .logo-img:hover {
            transform: scale(1.05);
        }

        .login-title {
            color: #1b3a2b;
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }

        .login-subtitle {
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
        }

        .form-floating > .form-control {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding-left: 2.75rem;
        }

        .form-floating > .form-control:focus {
            border-color: #2c5c43;
            box-shadow: 0 0 0 0.25rem rgba(44, 92, 67, 0.15);
        }

        .form-floating > label {
            padding-left: 2.75rem;
            color: #8898aa;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            z-index: 5;
            color: #2c5c43;
            font-size: 1.1rem;
        }

        .form-check-input:checked {
            background-color: #2c5c43;
            border-color: #2c5c43;
        }

        .btn-submit {
            background-color: #2c5c43;
            border: none;
            border-radius: 12px;
            padding: 0.75rem;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #1b3a2b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(27, 58, 43, 0.3);
        }

        .back-link {
            color: #6c757d;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #2c5c43;
        }

        .alert-custom {
            border-radius: 10px;
            font-size: 0.85rem;
            border: none;
            background-color: #fce8e6;
            color: #d93025;
        }

        .recaptcha-wrapper {
            display: flex;
            justify-content: center;
            transform: scale(0.95);
            transform-origin: center;
        }
    </style>
</head>
<body>

<div class="card login-card">
    <!-- Logo Desa dari Storage -->
    <img src="{{ asset('storage/'.$profil->logo) }}" alt="Logo {{ $profil->nama_desa }}" class="logo-img">

    <!-- Header Judul -->
    <div class="text-center">
        <h4 class="login-title mb-1">LOGIN ADMIN DESA</h4>
        <p class="login-subtitle">Sistem Informasi {{ $profil->nama_desa ?? 'Desa Pattirolokka' }}</p>
    </div>

    <!-- Alert Error -->
    @if($errors->any())
        <div class="alert alert-custom py-2 px-3 mb-3 d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <!-- Form Login -->
    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <!-- Input Email -->
        <div class="form-floating mb-3 position-relative">
            <i class="bi bi-envelope input-icon"></i>
            <input type="email" name="email" class="form-control" id="emailInput" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
            <label for="emailInput">Email</label>
        </div>

        <!-- Input Password -->
        <div class="form-floating mb-3 position-relative">
            <i class="bi bi-lock input-icon"></i>
            <input type="password" name="password" class="form-control" id="passwordInput" placeholder="Password" required>
            <label for="passwordInput">Password</label>
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-3">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label small text-secondary" for="remember">Ingat saya</label>
        </div>

        <!-- Widget reCAPTCHA -->
        <div class="mb-4 recaptcha-wrapper">
            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
        </div>

        <!-- Tombol Submit -->
        <button class="btn btn-success btn-submit w-100 mb-3" type="submit">Masuk</button>
    </form>

    <!-- Tombol Kembali -->
    <div class="text-center">
        <a href="{{ route('home') }}" class="back-link">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{--
    PENTING:
    Blok notifikasi sukses di bawah ini TIDAK akan pernah muncul di halaman LOGIN ini,
    karena begitu login berhasil, controller akan redirect() ke halaman lain (misal dashboard).
    Tempelkan blok @if(session('success')) ... @endif beserta script SweetAlert2 di bawah
    ke dalam file BLADE HALAMAN TUJUAN (misal: resources/views/admin/dashboard.blade.php
    atau layout utama admin Anda).
--}}
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    });
</script>
@endif

</body>
</html>