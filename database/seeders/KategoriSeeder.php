<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Buku Kelas 10',
            'Buku Kelas 11',
            'Buku Kelas 12',
            
        ];

        foreach ($categories as $nama) {
            Kategori::updateOrCreate(
                ['nama_kategori' => $nama],
                ['nama_kategori' => $nama]
            );
        }
    }
}
