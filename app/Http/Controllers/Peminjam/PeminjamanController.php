<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman; 
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Tambahkan 'pengembalian' di with() supaya relasi yang lo buat tadi kepanggil
        $peminjaman = Peminjaman::with(['user', 'alat', 'pengembalian'])
                      ->orderBy('created_at', 'desc')
                      ->get();
        
        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    public function monitor()
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])
                      ->where('status', 'dipinjam')
                      ->get();
        return view('petugas.pengembalian.index', compact('peminjaman'));
    }

    public function report()
    {
    
        $peminjaman = Peminjaman::with(['user', 'alat', 'pengembalian'])
                      ->whereIn('status', ['kembali', 'selesai'])
                      ->get();

        return view('petugas.laporan.index', compact('peminjaman'));
    }
}