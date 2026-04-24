@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mt-4 fw-bold">Manajemen Peminjaman (Admin)</h2>
    
    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info border-0 shadow-sm">{{ session('info') }}</div>
    @endif

    <div class="card shadow border-0 mb-4">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari peminjam/alat..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="month" class="form-select">
                        <option value="">Semua Bulan</option>
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-light border">Reset</a>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th class="text-center">Tgl Pinjam</th>
                        <th class="text-center">Status</th>
                        <th>Denda</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $key => $p)
                    <tr>
                        <td class="ps-4">{{ $key + 1 }}</td>
                        <td>
                            <div class="fw-bold">{{ $p->user->username ?? 'User Dihapus' }}</div>
                            <small class="text-muted">{{ $p->user->email ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="d-block fw-bold">{{ $p->alat->nama_alat ?? 'Alat Dihapus' }}</span>
                            <small class="badge bg-secondary" style="font-size: 0.7rem;">{{ $p->alat->kategori->nama_kategori ?? 'Umum' }}</small>
                        </td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                        <td class="text-center">
                            @php $st = strtoupper($p->status); @endphp
                            <span class="badge {{ $st == 'DIPINJAM' ? 'bg-primary' : ($st == 'DITOLAK' ? 'bg-danger' : 'bg-warning') }}">
                                {{ $st }}
                            </span>
                        </td>
                        <td class="text-danger fw-bold">Rp {{ number_format($p->pengembalian->denda ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                {{-- Tombol Terima --}}
                                <form action="{{ route('admin.peminjaman.konfirmasi', $p->id_peminjaman) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="aksi" value="terima">
                                    <button class="btn btn-sm btn-success mx-1" title="Setujui"><i class="fas fa-check"></i></button>
                                </form>
                                {{-- Tombol Tolak --}}
                                <form action="{{ route('admin.peminjaman.konfirmasi', $p->id_peminjaman) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="aksi" value="tolak">
                                    <button class="btn btn-sm btn-warning mx-1" title="Tolak"><i class="fas fa-times"></i></button>
                                </form>
                                {{-- Tombol Delete --}}
                                <form action="{{ route('admin.peminjaman.destroy', $p->id_peminjaman) }}" method="POST" onsubmit="return confirm('Hapus permanen?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger mx-1" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4">Data Kosong.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection