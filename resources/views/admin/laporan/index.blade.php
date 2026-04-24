@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">LAPORAN PEMINJAMAN BUKU</h2>
        <p class="text-muted">Rekapitulasi transaksi peminjaman (Selesai/Kembali).</p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="small fw-bold">Filter Harian</label>
                    <input type="date" name="tgl_harian" class="form-control" value="{{ request('tgl_harian') }}">
                </div>
                <div class="col-md-4">
                    <label class="small fw-bold">Filter Bulanan</label>
                    <input type="month" name="tgl_bulanan" class="form-control" value="{{ request('tgl_bulanan') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="text-center mb-5">
        <a href="{{ route('admin.laporan.cetak', request()->query()) }}" class="btn btn-danger shadow-sm">
            <i class="fas fa-print me-2"></i> Cetak Laporan
        </a>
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
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center">No</th>
                        <th>Peminjam</th>
                        <th class="text-center">Alat</th>
                        <th class="text-center">Tgl Selesai</th>
                        <th class="text-end px-4">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $row)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $row->user->username ?? '-' }}</td>
                        <td class="text-center">{{ $row->alat->nama_alat ?? '-' }}</td>
                        <td class="text-center">{{ $row->updated_at->format('d/m/Y') }}</td>
                        <td class="text-end px-4 text-danger fw-bold">Rp{{ number_format($row->denda, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">Data tidak ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
