<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    // Menampilkan daftar alat yang statusnya 'dipinjam' saja
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'alat'])
            ->where('status', 'dipinjam');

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

        return view('petugas.pengembalian.index', compact('peminjamans'));
    }

    // Proses simpan ke tabel pengembalian + Denda
    public function store(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Data sudah diproses sebelumnya.');
        }

        $tanggalDikembalikan = Carbon::today();
        $tanggalHarusKembali = $peminjaman->tanggal_kembali
            ? Carbon::parse($peminjaman->tanggal_kembali)
            : null;

        $terlambat = 0;
        if ($tanggalHarusKembali && $tanggalDikembalikan->gt($tanggalHarusKembali)) {
            $terlambat = $tanggalDikembalikan->diffInDays($tanggalHarusKembali);
        }

        $dendaPerHari = 5000;
        $denda = $terlambat * $dendaPerHari;

        Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_user' => auth()->id(),
            'tanggal_dikembalikan' => $tanggalDikembalikan->toDateString(),
            'terlambat' => $terlambat,
            'denda' => $denda,
            'jumlah_kembali' => $peminjaman->jumlah_pinjam,
        ]);

        // Update status di tabel peminjaman & kembalikan stok
        $peminjaman->update(['status' => 'selesai']);
        $peminjaman->alat->increment('stok');

        return redirect()->route('petugas.pengembalian.index')->with('success', 'Alat berhasil dikembalikan!');
    }
}
