<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::with('kategori')->get();
        return view('peminjam.alat.index', compact('alats'));
    }

    public function history()
    {
        $peminjamans = Peminjaman::with(['alat.kategori', 'pengembalian'])
            ->where('id_user', Auth::id())
            ->orderByDesc('tanggal_pinjam')
            ->orderByDesc('created_at')
            ->get();

        return view('peminjam.peminjaman.index', compact('peminjamans'));
    }

    /**
     * PERBAIKAN: Fungsi store sekarang menangkap tanggal_kembali dan jumlah_pinjam dari form modal
     */
    public function store(Request $request, $id)
    {
        // 1. Validasi input agar data tidak null
        $request->validate([
            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_kembali' => 'required|date|after_or_equal:today',
        ]);

        // 2. Cek ketersediaan alat
        $alat = Alat::findOrFail($id);

        // 3. Cek stok berdasarkan jumlah yang diminta user
        if ($alat->stok < $request->jumlah_pinjam) {
            return redirect()->back()->with('error', 'Maaf, stok alat tidak mencukupi untuk jumlah yang Anda minta!');
        }

        // 4. Simpan ke database dengan data lengkap
        Peminjaman::create([
            'id_user' => Auth::id(),
            'id_alat' => $alat->id_alat,
            'jumlah_pinjam' => $request->jumlah_pinjam, // Mengambil input dari modal
            'tanggal_pinjam' => now(), // Tanggal hari ini
            'tanggal_kembali' => $request->tanggal_kembali, // PERBAIKAN: Tidak null lagi
            'status' => 'pending', 
        ]);

        return redirect()->back()->with('success', 'Permintaan pinjam berhasil dikirim. Menunggu persetujuan!');
    }
}