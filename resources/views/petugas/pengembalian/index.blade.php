@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mt-4 fw-bold">Konfirmasi Pengembalian</h2>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow border-0 mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">Antrean Kembali</h5>
            <form action="{{ route('petugas.pengembalian.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Batas Kembali</th>
                            <th>Denda</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Variabel ini WAJIB $peminjamans --}}
                        @forelse($peminjamans as $index => $p)
                            @php
                                $tglKembali = \Carbon\Carbon::parse($p->tanggal_kembali);
                                $terlambat = now()->startOfDay()->gt($tglKembali->startOfDay()) ? now()->startOfDay()->diffInDays($tglKembali->startOfDay()) : 0;
                                $estDenda = $terlambat * 5000;
                            @endphp
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $p->user->name ?? $p->user->username ?? 'User' }}</td>
                                <td>{{ $p->alat->nama_alat ?? 'Alat' }} ({{ $p->jumlah_pinjam }})</td>
                                <td class="text-center">{{ $tglKembali->format('d/m/Y') }}</td>
                                <td>
                                    @if($terlambat > 0)
                                        <span class="text-danger fw-bold">Rp {{ number_format($estDenda, 0, ',', '.') }}</span>
                                        <small class="d-block text-muted">{{ $terlambat }} Hari Telat</small>
                                    @else
                                        <span class="text-success small">Tepat Waktu</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('petugas.pengembalian.store', $p->id_peminjaman ?? $p->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm w-100">Terima Alat</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Tidak ada data pengembalian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection