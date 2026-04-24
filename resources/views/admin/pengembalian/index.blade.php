@php use Carbon\Carbon; @endphp
@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <h2 class="mt-4 fw-bold">Data Pengembalian</h2>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pengembalian</li>
        </ol>

        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-undo-alt me-2 text-primary"></i>Riwayat Pengembalian Alat
                        </h5>
                    </div>
                    <div class="col-md-8">
                        <form action="{{ route('admin.pengembalian.index') }}" method="GET" class="row g-2">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control bg-light border-0 small"
                                       placeholder="Cari peminjam atau alat..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="start_date" class="form-control"
                                       value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="end_date" class="form-control"
                                       value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-2 d-flex gap-2">
                                <button class="btn btn-primary w-100" type="submit">
                                    <i class="fas fa-filter fa-sm me-1"></i> Filter
                                </button>
                                <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                        <tr class="text-secondary text-center">
                            <th class="border-0">No</th>
                            <th class="border-0 text-start">Peminjam</th>
                            <th class="border-0 text-start">Alat</th>
                            <th class="border-0">Tgl Pinjam</th>
                            <th class="border-0">Rencana Kembali</th>
                            <th class="border-0">Tgl Dikembalikan</th>
                            <th class="border-0">Status Waktu</th>
                            <th class="border-0">Denda</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($pengembalian as $index => $p)
                            <tr class="text-center">
                                <td>{{ $index + 1 }}</td>
                                <td class="text-start fw-bold">{{ $p->peminjaman->user->username ?? $p->peminjaman->user->name }}</td>
                                <td class="text-start">
                                    <span class="badge bg-info text-dark">{{ $p->peminjaman->alat->nama_alat }}</span>
                                    <br><small class="text-muted">Jumlah: {{ $p->peminjaman->jumlah_pinjam }}</small>
                                </td>
                                <td>{{ Carbon::parse($p->peminjaman->tanggal_pinjam)->format('d M Y') }}</td>
                                
                                {{-- Menampilkan target kembali agar ketahuan kalau telat --}}
                                <td class="text-muted">{{ Carbon::parse($p->peminjaman->tanggal_kembali)->format('d M Y') }}</td>
                                
                                <td>{{ Carbon::parse($p->tanggal_dikembalikan)->format('d M Y') }}</td>
                                
                                <td>
                                    {{-- PERBAIKAN LOGIKA TERLAMBAT --}}
                                    @php
                                        $target = Carbon::parse($p->peminjaman->tanggal_kembali);
                                        $aktual = Carbon::parse($p->tanggal_dikembalikan);
                                        $selisih = $aktual->diffInDays($target, false);
                                    @endphp

                                    @if($selisih < 0)
                                        <span class="badge bg-danger text-white">Terlambat {{ abs($selisih) }} Hari</span>
                                    @else
                                        <span class="badge bg-success text-white">Tepat Waktu</span>
                                    @endif
                                </td>

                                {{-- PERBAIKAN DENDA: Mengambil denda asli dan memastikan tidak minus --}}
                                <td class="fw-bold {{ $p->peminjaman->denda > 0 ? 'text-danger' : 'text-success' }}">
                                    @if($p->peminjaman->denda > 0)
                                        Rp {{ number_format(abs($p->peminjaman->denda), 0, ',', '.') }}
                                    @else
                                        Rp 0
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <p>Belum ada data pengembalian yang ditemukan.</p>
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