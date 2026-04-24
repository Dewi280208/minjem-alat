<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Carbon\Carbon; // Pastikan Carbon di-import

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'alat']);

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

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->end_date);
        }

        $peminjamans = $query->orderByDesc('tanggal_pinjam')->get();

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    /**
     * FUNGSI KRUSIAL: Memproses pengembalian agar denda masuk ke sisi peminjam
     */
    public function kembalikan(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // 1. Hitung Denda Otomatis (Opsional) atau ambil dari Input
        $tgl_kembali_seharusnya = Carbon::parse($peminjaman->tanggal_kembali);
        $tgl_sekarang = Carbon::now();
        $denda = 0;

        if ($tgl_sekarang->gt($tgl_kembali_seharusnya)) {
            $hari_terlambat = $tgl_sekarang->diffInDays($tgl_kembali_seharusnya);
            $denda = $hari_terlambat * 5000; // Contoh tarif 5rb/hari
        }

        // Jika petugas menginput denda manual, gunakan input tersebut
        if($request->filled('denda')) {
            $denda = abs($request->denda);
        }

        // 2. Simpan ke tabel Pengembalian
        Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_user' => auth()->id(),
            'tanggal_dikembalikan' => $tgl_sekarang,
            'terlambat' => $tgl_sekarang->gt($tgl_kembali_seharusnya) ? $tgl_sekarang->diffInDays($tgl_kembali_seharusnya) : 0,
            'denda' => $denda,
            'jumlah_kembali' => $peminjaman->jumlah_pinjam
        ]);

        // 3. UPDATE TABEL PEMINJAMAN (Ini yang bikin di sisi Peminjam muncul angkanya)
        $peminjaman->update([
            'status' => 'selesai',
            'denda' => $denda // Nilai ini yang akan dibaca di riwayat peminjam
        ]);

        // 4. Kembalikan Stok Alat
        $peminjaman->alat->increment('stok', $peminjaman->jumlah_pinjam);

        return redirect()->back()->with('success', 'Alat berhasil dikembalikan dan denda telah dicatat!');
    }

    public function monitor(Request $request)
    {
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.alat']);
        // ... (kode filter monitor tetap sama seperti milikmu)
        $pengembalian = $query->orderByDesc('tanggal_dikembalikan')->get();
        return view('admin.pengembalian.index', compact('pengembalian'));
    }
}