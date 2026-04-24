@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="card shadow border-0 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold m-0">Daftar Peminjaman Buku</h3>

                <form action="{{ route('petugas.peminjaman.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama peminjam..."
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Alat</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($peminjamans as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ $p->user->username }}</td>
                            <td>{{ $p->alat->nama_alat }}</td>
                            <td>{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                            <td>
                            <span
                                class="badge {{ $p->status == 'dipinjam' ? 'bg-primary' : ($p->status == 'pending' ? 'bg-warning' : 'bg-success') }}">
                                {{ strtoupper($p->status) }}
                            </span>
                            </td>
                            <td class="text-danger fw-bold">
                                {{-- Ambil denda dari tabel pengembalian --}}
                                Rp {{ number_format($p->pengembalian->denda ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                @if($p->status == 'pending')
                                    <div class="btn-group">
                                        <form action="{{ route('petugas.peminjaman.setujui', $p->id_peminjaman) }}"
                                              method="POST">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-success me-1">Setujui</button>
                                        </form>
                                        <form action="{{ route('petugas.peminjaman.tolak', $p->id_peminjaman) }}"
                                              method="POST">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-outline-danger">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
