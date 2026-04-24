<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request; // Pastikan model ini benar

class LaporanController extends Controller
{
    // Fungsi untuk menampilkan halaman laporan dengan filter
    public function index(Request $request)
    {
        $laporan = $this->ambilData($request);

        return view('admin.laporan.index', compact('laporan'));
    }

    // Fungsi untuk menampilkan halaman khusus cetak
    public function cetak(Request $request)
    {
        $laporan = $this->ambilData($request);

        return view('admin.laporan.cetak', compact('laporan'));
    }

    // Logika filter dipisah agar tidak nulis dua kali
    private function ambilData($request)
    {
        // Kita hanya ambil yang statusnya sudah kembali (selesai)
        $query = Peminjaman::with(['user', 'alat'])->where('status', 'kembali');

        // Filter Harian
        if ($request->filled('tgl_harian')) {
            $query->whereDate('updated_at', $request->tgl_harian);
        }

        // Filter Bulanan
        if ($request->filled('tgl_bulanan')) {
            $bulan = date('m', strtotime($request->tgl_bulanan));
            $tahun = date('Y', strtotime($request->tgl_bulanan));
            $query->whereMonth('updated_at', $bulan)
                ->whereYear('updated_at', $tahun);
        }

        return $query->get();
    }
}
