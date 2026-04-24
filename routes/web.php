<?php

use App\Http\Controllers\Admin\AlatController as AdminAlatController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPinjam;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Peminjam\AlatController as PeminjamAlat;
use App\Http\Controllers\Petugas\LaporanController as PetugasLaporan;
use App\Http\Controllers\Petugas\PeminjamanController;
use App\Http\Controllers\Petugas\PengembalianController;
use App\Http\Controllers\ProfileController;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // DASHBOARD REDIRECTOR
    Route::get('/dashboard', function () {
        $role = Auth::user()->role;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            default => redirect()->route('peminjam.alat.index'),
        };
    })->name('dashboard');

    // ==================== ROUTE UNTUK ADMIN ====================
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::resource('alat', AdminAlatController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('users', UserController::class);
        Route::get('/log', [LogController::class, 'index'])->name('log');
        Route::resource('peminjaman', AdminPinjam::class);
        Route::get('/pengembalian', [AdminPinjam::class, 'monitor'])->name('pengembalian.index');

        // Laporan Admin
        Route::get('/laporan', [AdminLaporan::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [AdminLaporan::class, 'cetak'])->name('laporan.cetak');
    });

    // ==================== ROUTE UNTUK PETUGAS ====================
    Route::prefix('petugas')->name('petugas.')->middleware('role:petugas')->group(function () {

        Route::get('/dashboard', function () {
            $pendingCount = Peminjaman::where('status', 'pending')->count();
            $activeLoanCount = Peminjaman::where('status', 'dipinjam')->count();
            $waitingReturnCount = Peminjaman::where('status', 'kembali')->count();
            $totalDenda = Peminjaman::sum('denda');

            return view('petugas.dashboard', compact(
                'pendingCount', 'activeLoanCount', 'waitingReturnCount', 'totalDenda'
            ));
        })->name('dashboard');

        // Manajemen Peminjaman (Konfirmasi Pinjam & Tolak)
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        
        // --- PERBAIKAN: Ubah PATCH ke POST agar sesuai dengan form di Blade ---
        Route::post('/peminjaman/{id_peminjaman}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
        Route::post('/peminjaman/{id_peminjaman}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');

        // Manajemen Pengembalian (Riwayat & Konfirmasi Selesai)
        Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        
        // --- TAMBAHAN: Route untuk tombol "Terima" atau Konfirmasi Kembali ---
        Route::post('/pengembalian/{id_peminjaman}/konfirmasi', [PengembalianController::class, 'store'])->name('pengembalian.store');

        // Laporan Petugas
        Route::get('/laporan', [PetugasLaporan::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [PetugasLaporan::class, 'cetak'])->name('laporan.cetak');
    });

    // ==================== ROUTE UNTUK PEMINJAM ====================
    Route::prefix('peminjam')->name('peminjam.')->middleware('role:peminjam')->group(function () {
        Route::get('/alat', [PeminjamAlat::class, 'index'])->name('alat.index');
        Route::post('/alat/{id}/pinjam', [PeminjamAlat::class, 'store'])->name('alat.pinjam');
        Route::get('/peminjaman', [PeminjamAlat::class, 'history'])->name('peminjaman.index');
        
        // Tambahkan ini jika peminjam perlu tombol "Kembalikan" untuk lapor petugas
        Route::post('/peminjaman/{id}/ajukan-kembali', [PeminjamAlat::class, 'returnBook'])->name('peminjaman.kembalikan');
    });

    // Profile Settings
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';