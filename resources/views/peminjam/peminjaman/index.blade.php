@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="fas fa-history me-2"></i> Pinjaman Saya
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary" width="70">No</th>
                            <th class="py-3 text-secondary">Nama Alat</th>
                            <th class="py-3 text-secondary">Kategori</th>
                            <th class="py-3 text-secondary text-center">Jumlah</th>
                            <th class="py-3 text-secondary text-center">Tanggal Pinjam</th>
                            <th class="py-3 text-secondary text-center">Tanggal Kembali</th>
                            <th class="py-3 text-secondary text-center">Status</th>
                            <th class="py-3 text-secondary text-end pe-4">Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $index => $p)
                            @php
                                $status = strtolower((string) $p->status);
                                $badge = match($status) {
                                    'pending' => 'bg-warning text-dark',
                                    'dipinjam' => 'bg-primary text-white',
                                    'kembali' => 'bg-info text-dark',
                                    'selesai' => 'bg-success text-white',
                                    'ditolak' => 'bg-danger text-white',
                                    default => 'bg-secondary text-white',
                                };
                                $denda = $p->pengembalian->denda ?? ($p->denda ?? 0);
                            @endphp
                            <tr>
                                <td class="px-4 fw-medium text-muted">{{ $index + 1 }}</td>
                                <td class="fw-semibold text-dark">{{ $p->alat->nama_alat ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill bg-info-subtle text-dark px-3">
                                        {{ $p->alat->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $p->jumlah_pinjam }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                                <td class="text-center">
                                    {{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') : '-' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill {{ $badge }} px-3 py-2 text-uppercase" style="font-size: 0.7rem; letter-spacing: .4px;">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="text-end pe-4 fw-semibold {{ $denda > 0 ? 'text-danger' : 'text-success' }}">
                                    Rp {{ number_format((float) $denda, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <p class="text-muted mb-0">Belum ada riwayat peminjaman.</p>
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
