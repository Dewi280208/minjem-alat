<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan daftar peminjaman dengan fitur PENCARIAN.
     * Digunakan untuk melihat status pending dan history.
     */
    public function index(Request $request)
    {
        // Mengambil relasi sesuai ERD: user, alat, dan pengembalian (untuk info denda)
        $query = Peminjaman::with(['user', 'alat', 'pengembalian']);

        // Logika pencarian berdasarkan nama peminjam / alat
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('username', 'like', "%{$search}%");
                })->orWhereHas('alat', function ($aq) use ($search) {
                    $aq->where('nama_alat', 'like', "%{$search}%");
                });
            });
        }

        // Filter tanggal peminjaman
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->end_date);
        }

        $peminjamans = $query->orderByDesc('tanggal_pinjam')->get();

        return view('petugas.peminjaman.index', compact('peminjamans'));
    }

    /**
     * Menyetujui peminjaman: Status berubah & Stok Alat Berkurang.
     */
    public function setujui($id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        // Update status menjadi dipinjam
        $pinjam->update(['status' => 'dipinjam']);

        // Mengurangi stok alat secara otomatis sesuai ERD
        $pinjam->alat->decrement('stok');

        return back()->with('success', 'Peminjaman disetujui! Stok alat telah dikurangi.');
    }

    /**
     * Menolak peminjaman tanpa merubah stok.
     */
    public function tolak($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman ditolak!');
    }

    /**
     * Halaman LAPORAN: Mengambil semua data untuk dicetak.
     */
    public function report()
    {
        // Mengambil relasi denda dari tabel pengembalian sesuai ERD
        $peminjamans = Peminjaman::with(['user', 'alat', 'pengembalian'])->latest()->get();

        return view('petugas.laporan.index', compact('peminjamans'));
    }
}
