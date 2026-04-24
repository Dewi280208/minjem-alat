<div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        {{ __('Dashboard') }}
    </x-nav-link>

    {{-- MENU DINAMIS BERDASARKAN ROLE --}}
    @if(Auth::user()->role == 'admin')
        <x-nav-link href="/admin/user">Kelola User</x-nav-link>
        <x-nav-link href="/admin/alat">Kelola Alat</x-nav-link>
        <x-nav-link href="/admin/logs">Log Aktivitas</x-nav-link>
    @elseif(Auth::user()->role == 'petugas')
        <x-nav-link href="/petugas/persetujuan">Persetujuan</x-nav-link>
        <x-nav-link href="/petugas/laporan">Laporan</x-nav-link>
    @else
        <x-nav-link href="/peminjam/katalog">Daftar Buku</x-nav-link>
        <x-nav-link href="/peminjam/pinjaman-saya">Pinjaman Saya</x-nav-link>
    @endif
</div>