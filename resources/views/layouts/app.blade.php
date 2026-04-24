<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Peminjaman Alat - {{ ucfirst(Auth::user()->role) }}</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
            overflow: hidden;
            background-color: #f3f4f6 !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .layout-wrapper {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        aside {
            width: 260px;
            min-width: 260px;
            background-color: #1a202c !important;
            color: white !important;
            display: flex;
            flex-direction: column;
            z-index: 100;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }

        .nav-item-custom {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #94a3b8 !important;
            text-decoration: none !important;
            transition: 0.3s;
            margin: 4px 12px;
            border-radius: 8px;
        }

        .nav-item-custom:hover {
            background: #2d3748;
            color: white !important;
        }

        .active-sidebar {
            background-color: #2563eb !important;
            color: white !important;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.5);
        }

        .main-container {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background-color: #f3f4f6;
        }

        .top-nav {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .user-badge {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
<div class="layout-wrapper">
    @include('peminjam.partials.sidebar')

    <div class="main-container">
        <header class="top-nav no-print">
            <div class="user-badge">
                <span class="text-secondary">Role:</span>
                <span class="fw-bold text-primary">{{ strtoupper(Auth::user()->role) }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-2">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </header>

        <main class="p-4">
            @include('partials.flash-alerts')
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
