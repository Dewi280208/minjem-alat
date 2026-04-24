<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'username' => 'admin',
                'email' => 'admin@pinjamanalat.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
            [
                'username' => 'petugas1',
                'email' => 'petugas1@pinjamanalat.test',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ],
            [
                'username' => 'petugas2',
                'email' => 'petugas2@pinjamanalat.test',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ],
            [
                'username' => 'budi_santoso',
                'email' => 'budi@pinjamanalat.test',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
            ],
            [
                'username' => 'siti_rahayu',
                'email' => 'siti@pinjamanalat.test',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
            ],
            [
                'username' => 'andi_pratama',
                'email' => 'andi@pinjamanalat.test',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
            ],
            [
                'username' => 'dewi_lestari',
                'email' => 'dewi@pinjamanalat.test',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
            ],
            [
                'username' => 'riko_firmansyah',
                'email' => 'riko@pinjamanalat.test',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}
