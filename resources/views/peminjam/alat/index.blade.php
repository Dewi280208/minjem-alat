@extends('layouts.app') 

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="fas fa-search me-2"></i> Daftar Alat Tersedia
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary" width="80">No</th>
                            <th class="py-3 text-secondary">Nama Alat</th>
                            <th class="py-3 text-secondary">Kategori</th>
                            <th class="py-3 text-secondary">Stok</th>
                            <th class="py-3 text-secondary text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alats as $index => $item)
                            <tr>
                                <td class="px-4 fw-medium text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3">
                                            <i class="fas fa-tools text-primary"></i>
                                        </div>
                                        <span class="fw-bold text-dark">{{ $item->nama_alat }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-info text-dark px-3">
                                        {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->stok > 0)
                                        <span class="text-success fw-bold">
                                            <i class="fas fa-check-circle me-1"></i> {{ $item->stok }} Unit
                                        </span>
                                    @else
                                        <span class="text-danger fw-bold">
                                            <i class="fas fa-times-circle me-1"></i> Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center px-4">
                                    {{-- TOMBOL UNTUK MEMBUKA MODAL --}}
                                    <button type="button" 
                                            class="btn btn-primary btn-sm px-4 rounded-pill shadow-sm" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalPinjam{{ $item->id_alat }}"
                                            {{ $item->stok <= 0 ? 'disabled' : '' }}>
                                        <i class="fas fa-paper-plane me-1"></i> Ajukan Pinjaman
                                    </button>

                                    {{-- MODAL PER ITEM --}}
                                    <div class="modal fade" id="modalPinjam{{ $item->id_alat }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow" style="border-radius: 15px;">
                                                <div class="modal-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
                                                    <h5 class="modal-title fw-bold">Form Pinjam: {{ $item->nama_alat }}</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('peminjam.alat.pinjam', $item->id_alat) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Jumlah Pinjam</label>
                                                            <input type="number" name="jumlah_pinjam" class="form-control" value="1" min="1" max="{{ $item->stok }}" required>
                                                            <small class="text-muted">Maksimal stok: {{ $item->stok }} unit.</small>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Tanggal Pengembalian</label>
                                                            <input type="date" name="tanggal_kembali" class="form-control" min="{{ date('Y-m-d') }}" required>
                                                            <small class="text-muted">Pilih tanggal rencana alat dikembalikan.</small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 p-4 pt-0">
                                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Kirim Permintaan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" class="mb-3 opacity-50">
                                    <p class="text-muted">Belum ada alat yang bisa dipinjam saat ini.</p>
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