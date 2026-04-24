<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Perpustakaan Digital</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1d4ed8 0%, #0f172a 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
            background: #ffffff;
        }

        .brand-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #2563eb;
            color: #fff;
            font-size: 1.5rem;
        }
        
        .form-control:focus {
            box-shadow: none;
            border-color: #2563eb;
        }

        /* Memastikan link asset CDN terbaca */
        .input-group-text {
            border-right: none;
        }
        .form-control {
            border-left: none;
        }
    </style>
</head>
<body class="p-3">

<div class="card login-card">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="brand-icon">
                {{-- Ganti icon tools jadi book agar sesuai tema --}}
                <i class="fas fa-book-reader"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">Perpustakaan Digital</h5>
                <small class="text-muted">Selamat datang kembali!</small>
            </div>
        </div>

        {{-- Alerts --}}
        @if(View::exists('partials.flash-alerts'))
            @include('partials.flash-alerts')
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                    <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                    <input id="password" type="password" name="password" class="form-control" 
                           required placeholder="Masukkan password">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>
                <a href="{{ route('register') }}" class="text-decoration-none small fw-semibold">Daftar Akun</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                Masuk Ke Sistem <i class="fas fa-sign-in-alt ms-1"></i>
            </button>
        </form>
    </div>
</div>

{{-- JS External --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>