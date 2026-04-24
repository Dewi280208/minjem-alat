<?php

namespace Database\Seeders;

use App\Models\LogAktivitas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LogAktivitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            return;
        }

        $admin = $users->where('role', 'admin')->first() ?? $users->first();
        $petugas = $users->where('role', 'petugas')->first() ?? $users->first();
        $peminjam = $users->where('role', 'peminjam')->first() ?? $users->first();

        $logs = [
            [
                'id_user' => $admin->id_user,
                'aktivitas' => 'Login',
                'deskripsi' => 'Admin login ke sistem',
                'tanggal_aktivitas' => Carbon::now()->subDays(5)->setTime(8, 0, 0),
            ],
            [
                'id_user' => $admin->id_user,
                'aktivitas' => 'Tambah Alat',
                'deskripsi' => 'Admin menambahkan alat baru: Proyektor Epson EB-X400',
                'tanggal_aktivitas' => Carbon::now()->subDays(5)->setTime(9, 15, 0),
            ],
            [
                'id_user' => $petugas->id_user,
                'aktivitas' => 'Login',
                'deskripsi' => 'Petugas login ke sistem',
                'tanggal_aktivitas' => Carbon::now()->subDays(4)->setTime(7, 30, 0),
            ],
            [
                'id_user' => $petugas->id_user,
                'aktivitas' => 'Approve Pinjam',
                'deskripsi' => 'Petugas menyetujui peminjaman buku oleh Budi Santoso',
                'tanggal_aktivitas' => Carbon::now()->subDays(4)->setTime(10, 0, 0),
            ],
            [
                'id_user' => $peminjam->id_user,
                'aktivitas' => 'Login',
                'deskripsi' => 'Peminjam login ke sistem',
                'tanggal_aktivitas' => Carbon::now()->subDays(3)->setTime(13, 0, 0),
            ],
            [
                'id_user' => $peminjam->id_user,
                'aktivitas' => 'Request Pinjam',
                'deskripsi' => 'Peminjam mengajukan peminjaman Kamera DSLR Canon',
                'tanggal_aktivitas' => Carbon::now()->subDays(3)->setTime(13, 30, 0),
            ],
            [
                'id_user' => $petugas->id_user,
                'aktivitas' => 'Pengembalian',
                'deskripsi' => 'Petugas memproses pengembalian Proyektor oleh Siti Rahayu',
                'tanggal_aktivitas' => Carbon::now()->subDays(2)->setTime(15, 45, 0),
            ],
            [
                'id_user' => $admin->id_user,
                'aktivitas' => 'Cetak Laporan',
                'deskripsi' => 'Admin mencetak laporan bulanan peminjaman',
                'tanggal_aktivitas' => Carbon::now()->subDays(1)->setTime(16, 0, 0),
            ],
            [
                'id_user' => $admin->id_user,
                'aktivitas' => 'Update User',
                'deskripsi' => 'Admin memperbarui data user: Budi Santoso',
                'tanggal_aktivitas' => Carbon::now()->subDays(1)->setTime(10, 20, 0),
            ],
            [
                'id_user' => $petugas->id_user,
                'aktivitas' => 'Cetak Label',
                'deskripsi' => 'Petugas mencetak label barcode untuk alat baru',
                'tanggal_aktivitas' => Carbon::now()->subHours(5),
            ],
            [
                'id_user' => $peminjam->id_user,
                'aktivitas' => 'Update Profil',
                'deskripsi' => 'Peminjam memperbarui foto profil',
                'tanggal_aktivitas' => Carbon::now()->subHours(2),
            ],
            [
                'id_user' => $admin->id_user,
                'aktivitas' => 'Logout',
                'deskripsi' => 'Admin logout dari sistem',
                'tanggal_aktivitas' => Carbon::now()->subMinutes(30),
            ],
        ];

        foreach ($logs as $log) {
            LogAktivitas::updateOrCreate(
                [
                    'id_user' => $log['id_user'],
                    'aktivitas' => $log['aktivitas'],
                    'tanggal_aktivitas' => $log['tanggal_aktivitas'],
                ],
                $log
            );
        }
    }
}
