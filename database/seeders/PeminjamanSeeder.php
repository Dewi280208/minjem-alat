<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'peminjam')
            ->orderBy('id_user')
            ->get(['id_user']);

        $alats = Alat::orderBy('id_alat')->get(['id_alat']);

        if ($users->isEmpty() || $alats->isEmpty()) {
            return;
        }

        $today = Carbon::today();

        $userCount = $users->count();
        $alatCount = $alats->count();

        $data = [
            [
                'user_index' => 0,
                'alat_index' => 0,
                'jumlah_pinjam' => 1,
                'tanggal_pinjam' => $today->copy()->subDays(1),
                'tanggal_kembali' => null,
                'status' => 'pending',
            ],
            [
                'user_index' => 1,
                'alat_index' => 1,
                'jumlah_pinjam' => 2,
                'tanggal_pinjam' => $today->copy()->subDays(2),
                'tanggal_kembali' => $today->copy()->addDays(2),
                'status' => 'dipinjam',
            ],
            [
                'user_index' => 2,
                'alat_index' => 2,
                'jumlah_pinjam' => 1,
                'tanggal_pinjam' => $today->copy()->subDays(5),
                'tanggal_kembali' => $today->copy()->subDays(3),
                'status' => 'kembali',
            ],
            [
                'user_index' => 3,
                'alat_index' => 3,
                'jumlah_pinjam' => 1,
                'tanggal_pinjam' => $today->copy()->subDays(10),
                'tanggal_kembali' => $today->copy()->subDays(7),
                'status' => 'selesai',
            ],
            [
                'user_index' => 4,
                'alat_index' => 4,
                'jumlah_pinjam' => 3,
                'tanggal_pinjam' => $today->copy()->subDays(1),
                'tanggal_kembali' => null,
                'status' => 'ditolak',
            ],
            [
                'user_index' => 0,
                'alat_index' => 5,
                'jumlah_pinjam' => 1,
                'tanggal_pinjam' => $today->copy()->subDays(4),
                'tanggal_kembali' => $today->copy()->subDays(1),
                'status' => 'kembali',
            ],
            [
                'user_index' => 1,
                'alat_index' => 6,
                'jumlah_pinjam' => 2,
                'tanggal_pinjam' => $today->copy()->subDays(3),
                'tanggal_kembali' => $today->copy()->addDays(1),
                'status' => 'dipinjam',
            ],
            [
                'user_index' => 2,
                'alat_index' => 7,
                'jumlah_pinjam' => 1,
                'tanggal_pinjam' => $today->copy()->subDays(6),
                'tanggal_kembali' => $today->copy()->subDays(2),
                'status' => 'selesai',
            ],
            [
                'user_index' => 3,
                'alat_index' => 8,
                'jumlah_pinjam' => 1,
                'tanggal_pinjam' => $today->copy()->subDays(8),
                'tanggal_kembali' => $today->copy()->subDays(4),
                'status' => 'kembali',
            ],
            [
                'user_index' => 4,
                'alat_index' => 9,
                'jumlah_pinjam' => 2,
                'tanggal_pinjam' => $today->copy()->subDays(12),
                'tanggal_kembali' => $today->copy()->subDays(9),
                'status' => 'selesai',
            ],
        ];

        foreach ($data as $item) {
            $idUser = $users[$item['user_index'] % $userCount]->id_user;
            $idAlat = $alats[$item['alat_index'] % $alatCount]->id_alat;

            $tanggalPinjam = $item['tanggal_pinjam']->toDateString();
            $tanggalKembali = $item['tanggal_kembali']?->toDateString();

            Peminjaman::updateOrCreate(
                [
                    'id_user' => $idUser,
                    'id_alat' => $idAlat,
                    'tanggal_pinjam' => $tanggalPinjam,
                ],
                [
                    'jumlah_pinjam' => $item['jumlah_pinjam'],
                    'tanggal_kembali' => $tanggalKembali,
                    'status' => $item['status'],
                ]
            );
        }
    }
}
