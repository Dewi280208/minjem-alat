@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">LAPORAN PEMINJAMAN BUKU</h2>
        <p class="text-muted">Rekapitulasi transaksi peminjaman yang telah selesai/kembali.</p>
        <div class="d-inline-flex gap-2">
             <a href="{{ route('petugas.laporan.cetak', request()->query()) }}" class="btn btn-danger shadow-sm">
                <i class="fas fa-print me-2"></i> Cetak Laporan
            </a>
        </div>
    </div>

    <div class="row mb-4 justify-content-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <small class="text-muted text-uppercase fw-bold">Total Data</small>
                <h3 class="mb-0 fw-bold">{{ $laporan->count() }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3 bg-primary text-white">
                <small class="text-white-50 text-uppercase fw-bold">Total Denda</small>
                <h3 class="mb-0 fw-bold">Rp{{ number_format($laporan->sum('denda'), 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-center">No</th>
                            <th class="py-3">Peminjam</th>
                            <th class="py-3 text-center">Alat</th>
                            <th class="py-3 text-center">Tgl Selesai</th>
                            <th class="py-3 text-end px-4">Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $row)
                        <tr>
                            <td class="text-center px-4">{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $row->user->username ?? '-' }}</td>
                            <td class="text-center text-muted small">{{ $row->alat->nama_alat ?? '-' }}</td>
                            <td class="text-center">{{ $row->updated_at->format('d/m/Y') }}</td>
                            <td class="text-end px-4 fw-bold text-danger">
                                Rp{{ number_format($row->denda, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted fst-italic">
                                Tidak ada data untuk ditampilkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
