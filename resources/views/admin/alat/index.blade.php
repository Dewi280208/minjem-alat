@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    {{-- Header & Search Bar --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <h2 class="fw-bold text-dark"><i class="fas fa-book-reader me-2 text-primary"></i>Katalog Perpustakaan</h2>
            <p class="text-muted small">Manajemen koleksi buku dan ketersediaan stok</p>
        </div>
        
        {{-- Form Pencarian + Filter --}}
        <form action="{{ route('admin.alat.index') }}" method="GET" class="d-flex gap-2 align-items-center">
            <div class="input-group" style="width: 250px;">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Cari judul buku..."
                       value="{{ request('search') }}">
            </div>

            <select name="id_kategori" class="form-select" style="width: 180px;">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id_kategori }}" {{ (string)request('id_kategori') === (string)$kategori->id_kategori ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary px-3 shadow-sm">Filter</button>
            <a href="{{ route('admin.alat.index') }}" class="btn btn-light border shadow-sm">Reset</a>
        </form>
    </div>

    {{-- Tombol Tambah --}}
    <div class="mb-4">
        <a href="{{ route('admin.alat.create') }}" class="btn btn-success px-4 rounded-pill shadow-sm hover-up">
            <i class="fas fa-plus-circle me-1"></i> Tambah Koleksi Buku
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light border-bottom">
                        <tr>
                            <th class="ps-4 py-3 text-secondary small text-uppercase">Sampul</th>
                            <th class="py-3 text-secondary small text-uppercase">Nama Buku</th>
                            <th class="py-3 text-secondary small text-uppercase">Kategori</th>
                            <th class="py-3 text-secondary small text-uppercase">Jumlah</th>
                            <th class="py-3 text-secondary small text-uppercase">Ketersediaan</th>
                            <th class="py-3 text-secondary small text-uppercase text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alat as $item)
                        <tr>
                            <td class="ps-4">
                                @if($item->gambar)
                                    {{-- Link Path Final: storage/assets/alat/nama_file.jpg --}}
                                    <div class="book-cover-wrapper">
                                        <img src="{{ asset('storage/assets/alat/' . $item->gambar) }}" 
                                             class="rounded-2 shadow-sm border book-img" 
                                             alt="Sampul {{ $item->nama_alat }}"
                                             onclick="window.open(this.src, '_blank')">
                                    </div>
                                @else
                                    <div class="bg-light rounded-2 d-flex align-items-center justify-content-center border shadow-xs" style="width: 45px; height: 65px;">
                                        <i class="fas fa-book-open text-muted opacity-50"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark mb-0">{{ $item->nama_alat }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">ID: <span class="badge bg-secondary opacity-75">{{ $item->id_alat }}</span></div>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2">
                                    {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $item->stok }}</span> 
                                <small class="text-muted">Eks.</small>
                            </td>
                            <td>
                                @if($item->stok > 0)
                                    <span class="badge rounded-pill bg-success text-white px-3" style="font-size: 0.7rem;">Tersedia</span>
                                @else
                                    <span class="badge rounded-pill bg-danger text-white px-3" style="font-size: 0.7rem;">Kosong</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.alat.edit', $item->id_alat) }}" class="btn btn-sm btn-outline-warning rounded-3" title="Edit Buku">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.alat.destroy', $item->id_alat) }}" method="POST" onsubmit="return confirm('Hapus buku ini secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Buku">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-book-open fa-3x mb-3 text-light-emphasis"></i>
                                    <h5 class="text-muted">Belum ada buku dalam katalog</h5>
                                    <p class="text-secondary small">Klik tombol "Tambah Koleksi Buku" untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $alat->links('pagination::bootstrap-5') }}
    </div>
</div>

<style>
    .book-img {
        width: 45px; 
        height: 65px; 
        object-fit: cover; 
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: zoom-in;
    }
    .book-img:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15) !important;
    }
    .hover-up {
        transition: all 0.3s ease;
    }
    .hover-up:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3) !important;
    }
    .table thead th {
        font-weight: 700;
        letter-spacing: 0.5px;
    }
</style>
@endsection