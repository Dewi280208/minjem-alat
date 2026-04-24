<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'alat'])
            ->whereIn('status', ['kembali', 'selesai']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('username', 'like', "%$search%");
                })
                    ->orWhereHas('alat', function ($a) use ($search) {
                        $a->where('nama_alat', 'like', "%$search%");
                    });
            });
        }

        $laporan = $query->orderBy('updated_at', 'desc')->get();

        return view('petugas.laporan.index', compact('laporan'));
    }

    public function cetak(Request $request)
    {
        $query = Peminjaman::with(['user', 'alat'])
            ->whereIn('status', ['kembali', 'selesai']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('username', 'like', "%$search%");
                })->orWhereHas('alat', function ($a) use ($search) {
                    $a->where('nama_alat', 'like', "%$search%");
                });
            });
        }

        $laporan = $query->orderBy('updated_at', 'desc')->get();

        // VALIDASI: Kalau data kosong, jangan lanjut cetak (ini yang bikin macet)
        if ($laporan->isEmpty()) {
            return redirect()->back()->with('error', 'Data laporan kosong, tidak ada yang bisa dicetak!');
        }

        return view('petugas.laporan.cetak', compact('laporan'));
    }
}
