<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            overflow-x: hidden;
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar-wrapper {
            width: 250px;
            position: fixed;
            height: 100vh;
            z-index: 1000;
            background-color: #212529;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .main-content {
            min-height: 100vh;
            margin-left: 250px;
            background-color: #f4f7f6;
            transition: all 0.3s;
        }

        .navbar {
            border-bottom: 1px solid #e3e6f0;
            z-index: 999;
        }

        .card {
            border-radius: 10px;
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }

        .card:hover {
            transform: translateY(-3px);
        }

        /* Styling untuk link aktif di sidebar */
        .sidebar-wrapper .list-group-item.active {
            background-color: #0d6efd !important;
            border-color: #0d6efd !important;
        }
    </style>

    @stack('styles')
</head>
<body>
<div class="d-flex">
    <div class="sidebar-wrapper text-white">
        @if(Auth::check())
            @if(Auth::user()->role == 'admin')
                @include('admin.partials.sidebar')
            @elseif(Auth::user()->role == 'petugas')
                @include('petugas.partials.sidebar')
            @endif
        @endif
    </div>

    <div class="main-content w-100">
        <nav class="navbar navbar-expand navbar-light bg-white sticky-top px-4 py-2 shadow-sm">
            <div class="container-fluid">
                <button class="btn text-primary border-0 me-2 d-md-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>

                <span class="navbar-brand fw-bold text-primary mb-0 h1" style="font-size: 1.2rem;">
                        {{-- Deteksi otomatis teks navbar --}}
                        Panel {{ Auth::user()->role == 'admin' ? 'Administrator' : (Auth::user()->role == 'petugas' ? 'Petugas' : 'Peminjam') }}
                    </span>

                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3 text-end d-none d-sm-block">
                        <small class="text-muted d-block">Role: <span
                                class="badge bg-light text-dark border">{{ strtoupper(Auth::user()->role) }}</span></small>
                        <span class="fw-bold text-dark">{{ Auth::user()->username }}</span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm">
                                <i class="fas fa-sign-out-alt me-1"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="content p-4">
            @include('partials.flash-alerts')

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
