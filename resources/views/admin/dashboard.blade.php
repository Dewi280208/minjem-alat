@extends('layouts.admin')

@section('title', 'Dashboard - Admin Perpustakaan Digital')

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <div class="page-title" style="display: flex; align-items: center; gap: 15px;">
        <i class="fas fa-university" style="font-size: 2rem; color: #3498db;"></i>
        <div>
            <h1 style="margin: 0; font-size: 1.8rem;">Dashboard Perpustakaan</h1>
            <p style="margin: 0; color: #7f8c8d;">Ringkasan aktivitas sirkulasi buku hari ini</p>
        </div>
    </div>
</div>

<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
    {{-- Total Koleksi Buku --}}
    <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #3498db;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px;">TOTAL KOLEKSI BUKU</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $totalStok ?? 0 }} <small style="font-size: 0.9rem; font-weight: normal;">Eks.</small></p>
            </div>
            <i class="fas fa-book" style="font-size: 2rem; color: rgba(52, 152, 219, 0.2);"></i>
        </div>
    </div>

    {{-- Buku Tersedia --}}
    <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #27ae60;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px;">BUKU TERSEDIA</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $tersediaCount ?? 0 }}</p>
            </div>
            <i class="fas fa-check-double" style="font-size: 2rem; color: rgba(39, 174, 96, 0.2);"></i>
        </div>
    </div>

    {{-- Sedang Dipinjam --}}
    <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #f1c40f;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px;">SEDANG DIPINJAM</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $dipinjamCount ?? 0 }}</p>
            </div>
            <i class="fas fa-book-reader" style="font-size: 2rem; color: rgba(241, 196, 15, 0.2);"></i>
        </div>
    </div>

    {{-- Total Kas Denda --}}
    <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #e74c3c;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px;">TOTAL KAS DENDA</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-hand-holding-usd" style="font-size: 2rem; color: rgba(231, 76, 60, 0.2);"></i>
        </div>
    </div>
</div>

<div class="welcome-banner" style="margin-top: 30px; background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); padding: 30px; border-radius: 15px; color: white; margin-bottom: 30px; box-shadow: 0 10px 20px rgba(52, 152, 219, 0.2);">
    <h2 style="margin: 0; font-weight: bold;">Selamat Datang, Admin Perpustakaan! 👋</h2>
    <p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 1.1rem;">
        Sistem manajemen telah siap. Gunakan menu navigasi untuk mengelola <strong>koleksi buku</strong>, klasifikasi <strong>kategori literasi</strong>, serta pantau riwayat <strong>peminjaman anggota</strong> secara real-time.
    </p>
</div>
@endsection