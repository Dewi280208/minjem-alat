<div class="d-flex flex-column align-items-center w-100 py-4" style="min-height: 100vh;">
    <div class="sidebar-brand d-flex flex-column align-items-center mb-4">
        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm mb-2"
             style="width: 50px; height: 50px; transition: transform 0.3s;">
            <i class="fas fa-tools text-white fs-4"></i>
        </div>
        <span class="fw-bold text-white fs-5" style="letter-spacing: 1px;">Peminjaman Alat</span>
    </div>

    <hr class="w-75 border-secondary mb-4">

    <div class="list-group list-group-flush w-100">
        <a href="{{ route('petugas.dashboard') }}"
           class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 px-4 d-flex align-items-center {{ request()->routeIs('petugas.dashboard') ? 'active-menu' : '' }}">
            <i class="fas fa-tachometer-alt me-3 icon-sidebar"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('petugas.peminjaman.index') }}"
           class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 px-4 d-flex align-items-center {{ request()->is('petugas/peminjaman*') ? 'active-menu' : '' }}">
            <i class="fas fa-hand-holding me-3 icon-sidebar"></i>
            <span>Peminjaman</span>
        </a>

        <a href="{{ route('petugas.pengembalian.index') }}"
           class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 px-4 d-flex align-items-center {{ request()->is('petugas/pengembalian*') ? 'active-menu' : '' }}">
            <i class="fas fa-undo me-3 icon-sidebar"></i>
            <span>Pengembalian</span>
        </a>

        <a href="{{ route('petugas.laporan.index') }}"
           class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 px-4 d-flex align-items-center {{ request()->is('petugas/laporan*') ? 'active-menu' : '' }}">
            <i class="fas fa-file-alt me-3 icon-sidebar"></i>
            <span>Laporan</span>
        </a>

        <a href="#"
           class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 px-4 d-flex align-items-center"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt me-3 icon-sidebar"></i>
            <span>Keluar</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</div>
