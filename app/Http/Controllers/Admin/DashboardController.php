<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman; 
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $totalStok = Alat::sum('stok') ?? 0;
    $tersediaCount = Alat::where('status', 'Tersedia')->count() ?? 0;
    $dipinjamCount = Peminjaman::where('status', 'Dipinjam')->count() ?? 0;
    
    // variabel buat notifikasi
    $pendingCount = Peminjaman::where('status', 'menunggu')->count();
    
    
    return view('admin.dashboard', compact('totalStok', 'tersediaCount', 'dipinjamCount', 'pendingCount'));
}
}